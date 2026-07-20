<?php

namespace App\Jobs;

use App\Models\ReplyLog;
use App\Services\AutoReplyService;
use App\Services\TikTokScraperService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendReplyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;
    public int $timeout = 30;
    public string $queue = 'replies';

    public function __construct(
        public ReplyLog $replyLog
    ) {}

    public function handle(AutoReplyService $autoReplyService): void
    {
        $log = $this->replyLog->fresh();

        if (!$log) {
            Log::warning('ReplyLog not found, skipping job', ['id' => $this->replyLog->id]);

            return;
        }

        if ($log->status !== 'pending') {
            Log::info('ReplyLog already processed', [
                'id' => $log->id,
                'status' => $log->status,
            ]);

            return;
        }

        $success = $autoReplyService->sendReply($log);

        if ($success) {
            Log::info('Reply sent successfully', ['reply_log_id' => $log->id]);
        } else {
            Log::warning('Reply failed to send', ['reply_log_id' => $log->id]);

            throw new \Exception('Reply sending failed for log ID: ' . $log->id);
        }
    }

    public function failed(\Throwable $exception): void
    {
        $log = $this->replyLog->fresh();

        if ($log) {
            $log->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);
        }

        Log::error('SendReplyJob permanently failed', [
            'reply_log_id' => $this->replyLog->id,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts(),
        ]);
    }

    public function retryAfter(): int
    {
        return 60 * ($this->attempts() + 1);
    }
}
