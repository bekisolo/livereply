<?php

namespace App\Services;

use App\Jobs\SendReplyJob;
use App\Models\AutoReply;
use App\Models\Campaign;
use App\Models\Comment;
use App\Models\ReplyLog;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AutoReplyService
{
    private TikTokScraperService $scraper;
    private IntentScoringService $scoring;

    public function __construct(TikTokScraperService $scraper, IntentScoringService $scoring)
    {
        $this->scraper = $scraper;
        $this->scoring = $scoring;
    }

    public function processComments(Campaign $campaign): void
    {
        $connection = $campaign->platformConnection;

        if (!$connection || !$connection->is_active) {
            Log::warning('Campaign has no active platform connection', ['campaign_id' => $campaign->id]);

            return;
        }

        $lastCommentId = $campaign->settings['last_comment_id'] ?? null;
        $videoId = $campaign->target_id;

        $newComments = $this->scraper->fetchNewComments($videoId, $lastCommentId);

        $newestId = $lastCommentId;
        $processedCount = 0;

        foreach ($newComments as $commentData) {
            $comment = Comment::updateOrCreate(
                [
                    'campaign_id' => $campaign->id,
                    'external_id' => $commentData['external_id'],
                ],
                [
                    'platform_connection_id' => $connection->id,
                    'author_name' => $commentData['author_name'],
                    'author_id' => $commentData['author_id'],
                    'author_avatar' => $commentData['author_avatar'] ?? null,
                    'content' => $commentData['content'],
                    'raw_data' => $commentData['raw_data'] ?? null,
                ]
            );

            if (!$comment->wasRecentlyCreated) {
                continue;
            }

            $intent = $this->scoring->analyzeIntent($comment);

            $comment->update([
                'intent_score' => $intent['score'],
                'sentiment' => $intent['sentiment'],
                'language' => $intent['language'],
            ]);

            $this->processAutoReplies($comment, $campaign);

            $newestId = $commentData['external_id'];
            $processedCount++;
        }

        if ($newestId && $newestId !== $lastCommentId) {
            $settings = $campaign->settings ?? [];
            $settings['last_comment_id'] = $newestId;
            $campaign->update(['settings' => $settings]);
        }

        Log::info('Campaign comment scan completed', [
            'campaign_id' => $campaign->id,
            'new_comments' => $processedCount,
            'last_comment_id' => $newestId,
        ]);
    }

    public function shouldReply(Comment $comment, Campaign $campaign): bool
    {
        if ($comment->is_replied) {
            return false;
        }

        if (!$campaign->auto_reply_enabled) {
            return false;
        }

        if ($campaign->status !== 'active') {
            return false;
        }

        $tenant = $campaign->tenant;
        $activeRules = $campaign->autoReplies()->where('is_active', true)->get();

        foreach ($activeRules as $rule) {
            if (!$this->checkRateLimit($tenant, $rule)) {
                continue;
            }

            if ($this->matchesTrigger($comment, $rule)) {
                return true;
            }
        }

        return false;
    }

    public function selectTemplate(AutoReply $rule, Comment $comment): ?string
    {
        $templates = $rule->reply_templates ?? [];

        if (empty($templates)) {
            return null;
        }

        $triggerType = $rule->trigger_type;

        if ($triggerType === 'keyword') {
            $commentLower = mb_strtolower($comment->content);

            foreach ($templates as $template) {
                $keywords = $template['keywords'] ?? [];
                foreach ($keywords as $keyword) {
                    if (str_contains($commentLower, mb_strtolower($keyword))) {
                        return $this->fillTemplate($template['reply'] ?? $template['text'] ?? '', $comment);
                    }
                }
            }
        }

        if ($triggerType === 'sentiment') {
            $targetSentiment = $rule->trigger_value['sentiment'] ?? 'positive';

            if ($comment->sentiment === $targetSentiment) {
                $template = $templates[array_rand($templates)];

                return $this->fillTemplate($template['reply'] ?? $template['text'] ?? $template, $comment);
            }
        }

        if ($triggerType === 'intent') {
            $minScore = $rule->trigger_value['min_score'] ?? 70;

            if (($comment->intent_score ?? 0) >= $minScore) {
                $template = $this->selectBestTemplateByPriority($templates, $comment);

                return $template ? $this->fillTemplate($template, $comment) : null;
            }
        }

        if ($triggerType === 'all') {
            $template = $templates[array_rand($templates)];

            return $this->fillTemplate($template['reply'] ?? $template['text'] ?? $template, $comment);
        }

        $template = $templates[array_rand($templates)];

        return $this->fillTemplate($template['reply'] ?? $template['text'] ?? $template, $comment);
    }

    public function scheduleReply(Comment $comment, AutoReply $rule, string $reply, int $delay): void
    {
        $log = ReplyLog::create([
            'campaign_id' => $comment->campaign_id,
            'comment_id' => $comment->id,
            'auto_reply_id' => $rule->id,
            'platform_connection_id' => $comment->platform_connection_id,
            'content' => $reply,
            'status' => 'pending',
            'sent_at' => Carbon::now()->addSeconds($delay),
        ]);

        SendReplyJob::dispatch($log)
            ->delay(now()->addSeconds($delay));

        Log::info('Reply scheduled', [
            'reply_log_id' => $log->id,
            'comment_id' => $comment->id,
            'delay_seconds' => $delay,
        ]);
    }

    public function sendReply(ReplyLog $log): bool
    {
        try {
            $comment = $log->comment;
            $campaign = $log->campaign;
            $connection = $log->platformConnection;

            if (!$comment || !$campaign || !$connection) {
                $log->update([
                    'status' => 'failed',
                    'error_message' => 'Missing related models',
                ]);

                return false;
            }

            $result = $this->scraper->postReply(
                $campaign->target_id,
                $comment->external_id,
                $log->content,
                $connection->access_token
            );

            $log->update([
                'status' => 'sent',
                'external_reply_id' => $result['reply_id'] ?? null,
                'sent_at' => Carbon::now(),
            ]);

            $comment->update([
                'is_replied' => true,
                'replied_at' => Carbon::now(),
            ]);

            if ($log->auto_reply_id) {
                AutoReply::where('id', $log->auto_reply_id)
                    ->increment('total_replies_sent');
            }

            return true;
        } catch (\Exception $e) {
            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            Log::error('Failed to send reply', [
                'reply_log_id' => $log->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function checkRateLimit(Tenant $tenant, AutoReply $rule): bool
    {
        $repliesInLastHour = ReplyLog::where('campaign_id', $rule->campaign_id)
            ->where('auto_reply_id', $rule->id)
            ->where('sent_at', '>=', Carbon::now()->subHour())
            ->where('status', '!=', 'failed')
            ->count();

        return $repliesInLastHour < $rule->max_replies_per_hour;
    }

    private function processAutoReplies(Comment $comment, Campaign $campaign): void
    {
        if (!$this->shouldReply($comment, $campaign)) {
            return;
        }

        $rules = $campaign->autoReplies()
            ->where('is_active', true)
            ->orderByDesc('priority')
            ->get();

        foreach ($rules as $rule) {
            if (!$this->matchesTrigger($comment, $rule)) {
                continue;
            }

            if (!$this->checkRateLimit($campaign->tenant, $rule)) {
                continue;
            }

            $reply = $this->selectTemplate($rule, $comment);

            if ($reply) {
                $this->scheduleReply($comment, $rule, $reply, $rule->delay_seconds);

                break;
            }
        }
    }

    private function matchesTrigger(Comment $comment, AutoReply $rule): bool
    {
        $triggerType = $rule->trigger_type;
        $triggerValue = $rule->trigger_value ?? [];

        return match ($triggerType) {
            'keyword' => $this->scoring->matchKeywords(
                $comment->content,
                $triggerValue['keywords'] ?? []
            ),
            'sentiment' => $comment->sentiment === ($triggerValue['sentiment'] ?? 'positive'),
            'intent' => ($comment->intent_score ?? 0) >= ($triggerValue['min_score'] ?? 70),
            'all' => true,
            default => false,
        };
    }

    private function fillTemplate(string $template, Comment $comment): string
    {
        $replacements = [
            '{name}' => $comment->author_name,
            '{user}' => $comment->author_name,
            '{content}' => $comment->content,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    private function selectBestTemplateByPriority(array $templates, Comment $comment): ?string
    {
        $score = $comment->intent_score ?? 0;

        foreach ($templates as $template) {
            $minScore = $template['min_score'] ?? 0;
            $maxScore = $template['max_score'] ?? 100;

            if ($score >= $minScore && $score <= $maxScore) {
                return $template['reply'] ?? $template['text'] ?? $template;
            }
        }

        return $templates[0]['reply'] ?? $templates[0]['text'] ?? $templates[0] ?? null;
    }
}
