<?php

namespace App\Http\Controllers;

use App\Models\Analytics;
use App\Models\Campaign;
use App\Models\Comment;
use App\Models\ReplyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = Auth::user()->tenant?->id;

        $campaigns = Campaign::where('tenant_id', $tenantId)->get();
        $selectedCampaign = $request->campaign_id ? Campaign::find($request->campaign_id) : null;

        $commentsOverTime = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->take(30)
            ->get();

        $sentimentDistribution = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->selectRaw('sentiment, COUNT(*) as count')
            ->groupBy('sentiment')
            ->get();

        $repliesOverTime = ReplyLog::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, status')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->take(30)
            ->get();

        $totalComments = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->count();

        $totalReplies = ReplyLog::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->count();

        $unrepliedCount = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->where('is_replied', false)
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->count();

        $avgIntentScore = Comment::whereHas('campaign', fn($q) => $q->where('tenant_id', $tenantId))
            ->when($selectedCampaign, fn($q) => $q->where('campaign_id', $selectedCampaign->id))
            ->avg('intent_score');

        return view('livereply.analytics.index', compact(
            'campaigns', 'selectedCampaign',
            'commentsOverTime', 'sentimentDistribution', 'repliesOverTime',
            'totalComments', 'totalReplies', 'unrepliedCount', 'avgIntentScore'
        ));
    }
}
