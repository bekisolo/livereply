<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\ReplyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = Auth::user()->tenant?->id;

        $totalComments = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))->count();
        $totalReplies = ReplyLog::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))->count();
        $activeCampaigns = Campaign::where('tenant_id', $tenantId)->where('status', 'active')->count();
        $totalContacts = Contact::where('tenant_id', $tenantId)->count();

        $recentComments = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->with('campaign')
            ->latest()
            ->take(10)
            ->get();

        $campaigns = Campaign::where('tenant_id', $tenantId)
            ->withCount('comments', 'replyLogs')
            ->latest()
            ->take(5)
            ->get();

        $commentsOverTime = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->take(30)
            ->get();

        return view('livereply.dashboard.index', compact(
            'totalComments', 'totalReplies', 'activeCampaigns', 'totalContacts',
            'recentComments', 'campaigns', 'commentsOverTime'
        ));
    }
}
