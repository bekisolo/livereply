<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\PlatformConnection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = Auth::user()->tenant?->id;
        $campaigns = Campaign::where('tenant_id', $tenantId)
            ->with('platformConnection.platform')
            ->withCount('comments', 'autoReplies')
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(15);

        return view('livereply.campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        $tenantId = Auth::user()->tenant?->id;
        $platformConnections = PlatformConnection::where('tenant_id', $tenantId)
            ->with('platform')
            ->get();

        return view('livereply.campaigns.create', compact('platformConnections'));
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = Auth::user()->tenant?->id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'platform_connection_id' => ['required', 'exists:platform_connections,id'],
            'target_url' => ['nullable', 'url', 'max:2048'],
            'target_type' => ['required', 'string', 'max:255'],
            'target_id' => ['nullable', 'string', 'max:255'],
            'auto_reply_enabled' => ['boolean'],
            'reply_delay_seconds' => ['integer', 'min:0', 'max:3600'],
        ]);

        $validated['tenant_id'] = $tenantId;
        $validated['status'] = 'active';
        $validated['auto_reply_enabled'] = $request->boolean('auto_reply_enabled');

        Campaign::create($validated);

        return redirect()->route('campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function show(Campaign $campaign): View
    {
        $this->authorizeAccess($campaign);
        $campaign->load('platformConnection.platform', 'comments.replyLogs', 'autoReplies');

        return view('livereply.campaigns.show', compact('campaign'));
    }

    public function edit(Campaign $campaign): View
    {
        $this->authorizeAccess($campaign);
        $tenantId = Auth::user()->tenant?->id;
        $platformConnections = PlatformConnection::where('tenant_id', $tenantId)
            ->with('platform')
            ->get();

        return view('livereply.campaigns.edit', compact('campaign', 'platformConnections'));
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->authorizeAccess($campaign);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'platform_connection_id' => ['required', 'exists:platform_connections,id'],
            'target_url' => ['nullable', 'url', 'max:2048'],
            'target_type' => ['required', 'string', 'max:255'],
            'target_id' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,paused,completed,archived'],
            'auto_reply_enabled' => ['boolean'],
            'reply_delay_seconds' => ['integer', 'min:0', 'max:3600'],
        ]);

        $validated['auto_reply_enabled'] = $request->boolean('auto_reply_enabled');
        $campaign->update($validated);

        return redirect()->route('campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->authorizeAccess($campaign);
        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted successfully.');
    }

    private function authorizeAccess(Campaign $campaign): void
    {
        $tenantId = Auth::user()->tenant?->id;
        abort_if($campaign->tenant_id !== $tenantId, 403);
    }
}
