<?php

namespace App\Console\Commands;

use App\Models\ReplyLog;
use App\Services\AutoReplyService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ProcessReplies extends Command
{
    protected $signature = 'live:reply {--due : Process only due replies}';
    protected $description = 'Process pending reply logs and send scheduled replies';

    public function handle(AutoReplyService $autoReplyService): int
    {
        $dueOnly = $this->option('due');

        $query = ReplyLog::where('status', 'pending');

        if ($dueOnly) {
            $query->where('sent_at', '<=', Carbon::now());
        }

        $pendingReplies = $query->orderBy('sent_at', 'asc')->get();

        if ($pendingReplies->isEmpty()) {
            $this->info('No pending replies to process.');

            return Command::SUCCESS;
        }

        $this->info("Processing {$pendingReplies->count()} pending reply(ies)...");
        $this->newLine();

        $sent = 0;
        $failed = 0;

        foreach ($pendingReplies as $log) {
            $comment = $log->comment;
            $campaign = $log->campaign;

            $commentPreview = $comment
                ? substr($comment->content, 0, 50)
                : 'N/A';

            $this->line("Reply #{$log->id} to comment #{$log->comment_id}");
            $this->line("  Comment: \"{$commentPreview}\"");
            $this->line("  Reply: \"{$log->content}\"");
            $this->line("  Scheduled: {$log->sent_at}");

            $success = $autoReplyService->sendReply($log);

            if ($success) {
                $this->info("  Status: SENT");
                $sent++;
            } else {
                $this->error("  Status: FAILED");
                $failed++;
            }

            $this->newLine();
        }

        $this->info("Summary:");
        $this->info("  Sent: {$sent}");
        $this->error("  Failed: {$failed}");

        return Command::SUCCESS;
    }
}
