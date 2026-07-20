<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Services\AutoReplyService;
use App\Services\IntentScoringService;
use App\Services\TikTokScraperService;
use Illuminate\Console\Command;

class ScanComments extends Command
{
    protected $signature = 'live:scan {--campaign= : Specific campaign ID} {--all : Scan all active campaigns}';
    protected $description = 'Scan TikTok comments for active campaigns and score intent';

    public function handle(
        TikTokScraperService $scraper,
        IntentScoringService $scoring,
        AutoReplyService $autoReplyService
    ): int {
        $campaignId = $this->option('campaign');
        $scanAll = $this->option('all');

        if (!$campaignId && !$scanAll) {
            $this->error('Please specify --campaign=<id> or --all');

            return Command::FAILURE;
        }

        $query = Campaign::where('status', 'active');

        if ($campaignId) {
            $query->where('id', $campaignId);
        }

        $campaigns = $query->get();

        if ($campaigns->isEmpty()) {
            $this->warn('No active campaigns found.');

            return Command::SUCCESS;
        }

        $this->info("Processing {$campaigns->count()} campaign(s)...");
        $this->newLine();

        $totalNew = 0;
        $totalReplies = 0;

        foreach ($campaigns as $campaign) {
            $this->info("Campaign: {$campaign->name} (ID: {$campaign->id})");
            $this->line("  Target: {$campaign->target_url}");

            try {
                $commentsBefore = $campaign->comments()->count();

                $autoReplyService->processComments($campaign);

                $commentsAfter = $campaign->comments()->count();
                $newComments = $commentsAfter - $commentsBefore;

                $pendingReplies = $campaign->replyLogs()
                    ->where('status', 'pending')
                    ->count();

                $totalNew += $newComments;
                $totalReplies += $pendingReplies;

                $this->info("  New comments: {$newComments}");
                $this->info("  Pending replies: {$pendingReplies}");

                $highIntent = $campaign->comments()
                    ->where('is_replied', false)
                    ->where('intent_score', '>=', 70)
                    ->count();

                if ($highIntent > 0) {
                    $this->line("  High intent comments: {$highIntent}", 'comment');
                }
            } catch (\Exception $e) {
                $this->error("  Error: {$e->getMessage()}");
            }

            $this->newLine();
        }

        $this->info("Summary:");
        $this->info("  Total new comments: {$totalNew}");
        $this->info("  Total pending replies: {$totalReplies}");

        return Command::SUCCESS;
    }
}
