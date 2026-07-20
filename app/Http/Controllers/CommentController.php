<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Comment;
use App\Models\ReplyLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request, Campaign $campaign): View
    {
        $this->authorizeAccess($campaign);

        $comments = $campaign->comments()
            ->with('replyLogs')
            ->when($request->sentiment, fn($q, $v) => $q->where('sentiment', $v))
            ->when($request->intent, fn($q, $v) => $q->where('intent_score', '>=', $v))
            ->when($request->replied !== null, fn($q) => $q->where('is_replied', $request->boolean('replied')))
            ->when($request->search, fn($q, $v) => $q->where(function($q) use ($v) {
                $q->where('author_name', 'like', "%{$v}%")
                  ->orWhere('content', 'like', "%{$v}%");
            }))
            ->latest()
            ->paginate(20);

        return view('livereply.comments.index', compact('campaign', 'comments'));
    }

    public function show(Campaign $campaign, Comment $comment): View
    {
        $this->authorizeAccess($campaign);
        $comment->load('replyLogs.autoReply');

        return view('livereply.comments.show', compact('campaign', 'comment'));
    }

    public function bulkReply(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->authorizeAccess($campaign);

        $validated = $request->validate([
            'comment_ids' => ['required', 'array'],
            'comment_ids.*' => ['exists:comments,id'],
            'reply_content' => ['required', 'string', 'max:5000'],
        ]);

        $comments = $campaign->comments()->whereIn('id', $validated['comment_ids'])->where('is_replied', false)->get();

        foreach ($comments as $comment) {
            ReplyLog::create([
                'campaign_id' => $campaign->id,
                'comment_id' => $comment->id,
                'platform_connection_id' => $campaign->platform_connection_id,
                'content' => $validated['reply_content'],
                'status' => 'pending',
            ]);

            $comment->update(['is_replied' => true, 'replied_at' => now()]);
        }

        return redirect()->route('campaigns.comments.index', $campaign)
            ->with('success', 'Bulk reply queued for ' . count($comments) . ' comments.');
    }

    private function authorizeAccess(Campaign $campaign): void
    {
        $tenantId = auth()->user()->tenant?->id;
        abort_if($campaign->tenant_id !== $tenantId, 403);
    }
}
