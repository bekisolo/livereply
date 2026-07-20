<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class TikTokScraperService
{
    private const OEMBED_BASE = 'https://www.tiktok.com/oembed';
    private const COMMENT_API = 'https://www.tiktok.com/api/comment/list/';
    private const REPLY_API = 'https://www.tiktok.com/api/comment/list/reply/';
    private const POST_REPLY_API = 'https://open.tiktokapis.com/v2/comment/publish/';
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

    private int $maxRetries = 3;
    private int $baseDelay = 1000;

    public function connectToLive(string $videoUrl): array
    {
        $videoId = $this->parseVideoId($videoUrl);

        if (!$videoId) {
            throw new Exception("Could not parse video ID from URL: {$videoUrl}");
        }

        $videoInfo = $this->getVideoInfo($videoUrl);

        return [
            'video_id' => $videoId,
            'url' => $videoUrl,
            'title' => $videoInfo['title'] ?? '',
            'author' => $videoInfo['author'] ?? '',
            'author_id' => $videoInfo['author_id'] ?? '',
            'thumbnail' => $videoInfo['thumbnail'] ?? '',
            'is_live' => $videoInfo['is_live'] ?? false,
            'stats' => $videoInfo['stats'] ?? [],
        ];
    }

    public function fetchComments(string $videoId, int $limit = 50): Collection
    {
        $comments = collect();
        $cursor = 0;
        $remaining = $limit;

        while ($remaining > 0) {
            $batchSize = min($remaining, 20);
            $response = $this->requestWithBackoff(self::COMMENT_API, [
                'aweme_id' => $videoId,
                'cursor' => $cursor,
                'count' => $batchSize,
            ]);

            if (!$response || empty($response['comments'])) {
                break;
            }

            foreach ($response['comments'] as $comment) {
                $comments->push([
                    'external_id' => (string) $comment['cid'],
                    'author_name' => $comment['user']['nickname'] ?? 'Unknown',
                    'author_id' => (string) ($comment['user']['uid'] ?? ''),
                    'author_avatar' => $comment['user']['avatar_thumb']['url_list'][0] ?? null,
                    'content' => $comment['text'] ?? '',
                    'like_count' => $comment['digg_count'] ?? 0,
                    'reply_count' => $comment['reply_comment_total'] ?? 0,
                    'created_at' => $comment['create_time'] ?? null,
                    'raw_data' => $comment,
                ]);
            }

            $remaining -= count($response['comments']);
            $cursor = $response['cursor'] ?? 0;
            $hasMore = $response['has_more'] ?? false;

            if (!$hasMore || $cursor === 0) {
                break;
            }
        }

        return $comments;
    }

    public function fetchNewComments(string $videoId, string $lastCommentId): Collection
    {
        $comments = $this->fetchComments($videoId, 200);

        if ($lastCommentId) {
            $lastIndex = $comments->search(fn ($c) => $c['external_id'] === $lastCommentId);

            if ($lastIndex !== false) {
                $comments = $comments->slice($lastIndex + 1);
            }
        }

        return $comments->values();
    }

    public function postReply(string $videoId, string $commentId, string $reply, string $accessToken): array
    {
        $response = $this->requestWithBackoff(self::POST_REPLY_API, [
            'comment_id' => $commentId,
            'text' => $reply,
        ], $accessToken);

        if (!$response) {
            throw new Exception("Failed to post reply to comment {$commentId}");
        }

        return [
            'success' => true,
            'reply_id' => $response['data']['reply_id'] ?? null,
            'raw' => $response,
        ];
    }

    public function getVideoInfo(string $videoUrl): ?array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => self::USER_AGENT,
            ])->timeout(10)->get(self::OEMBED_BASE, [
                'url' => $videoUrl,
            ]);

            if (!$response->successful()) {
                Log::warning('TikTok oEmbed request failed', [
                    'url' => $videoUrl,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $data = $response->json();

            return [
                'title' => $data['title'] ?? '',
                'author' => $data['author']['nickname'] ?? $data['author_name'] ?? '',
                'author_id' => $data['author']['uid'] ?? '',
                'thumbnail' => $data['thumbnail_url'] ?? '',
                'is_live' => str_contains(strtolower($data['title'] ?? ''), 'live'),
                'stats' => [
                    'play_count' => $data['stats']['playCount'] ?? 0,
                    'like_count' => $data['stats']['diggCount'] ?? 0,
                    'comment_count' => $data['stats']['commentCount'] ?? 0,
                    'share_count' => $data['stats']['shareCount'] ?? 0,
                ],
                'raw' => $data,
            ];
        } catch (Exception $e) {
            Log::error('TikTok oEmbed error', [
                'url' => $videoUrl,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function parseVideoId(string $url): ?string
    {
        $patterns = [
            '/tiktok\.com\/@[^\/]+\/video\/(\d+)/',
            '/tiktok\.com\/@[^\/]+\/live\/(\d+)/',
            '/vm\.tiktok\.com\/([A-Za-z0-9]+)/',
            '/vt\.tiktok\.com\/([A-Za-z0-9]+)/',
            '/tiktok\.com\/t\/([A-Za-z0-9]+)/',
            '/tiktok\.com\/embed\/v2\/(\d+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        if (preg_match('/^(\d{10,})$/', trim($url))) {
            return trim($url);
        }

        return null;
    }

    private function requestWithBackoff(string $endpoint, array $params, ?string $accessToken = null): ?array
    {
        $attempt = 0;

        while ($attempt < $this->maxRetries) {
            try {
                $headers = [
                    'User-Agent' => self::USER_AGENT,
                    'Accept' => 'application/json',
                    'Referer' => 'https://www.tiktok.com/',
                ];

                if ($accessToken) {
                    $headers['Authorization'] = 'Bearer ' . $accessToken;
                }

                $response = Http::withHeaders($headers)
                    ->timeout(15)
                    ->get($endpoint, $params);

                if ($response->status() === 429) {
                    $retryAfter = (int) $response->header('Retry-After', 1);
                    $delay = max($retryAfter * 1000, $this->baseDelay * pow(2, $attempt));
                    usleep($delay * 1000);
                    $attempt++;
                    continue;
                }

                if ($response->successful()) {
                    return $response->json();
                }

                Log::warning('TikTok API request failed', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            } catch (Exception $e) {
                $attempt++;

                if ($attempt >= $this->maxRetries) {
                    Log::error('TikTok API request exception after retries', [
                        'endpoint' => $endpoint,
                        'error' => $e->getMessage(),
                    ]);

                    return null;
                }

                $delay = $this->baseDelay * pow(2, $attempt);
                usleep($delay * 1000);
            }
        }

        return null;
    }
}
