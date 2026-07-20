<?php

namespace App\Http\Controllers;

use App\Models\AutoReply;
use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutoReplyController extends Controller
{
    public function index(Campaign $campaign): View
    {
        $this->authorizeAccess($campaign);
        $rules = $campaign->autoReplies()->latest()->paginate(15);

        return view('livereply.auto-replies.index', compact('campaign', 'rules'));
    }

    public function create(Campaign $campaign): View
    {
        $this->authorizeAccess($campaign);
        return view('livereply.auto-replies.create', compact('campaign'));
    }

    public function store(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->authorizeAccess($campaign);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'trigger_type' => ['required', 'in:keyword,sentiment,intent,all'],
            'trigger_value' => ['nullable', 'array'],
            'reply_templates' => ['required', 'array', 'min:1'],
            'reply_templates.*' => ['string', 'max:2000'],
            'delay_seconds' => ['integer', 'min:0', 'max:3600'],
            'priority' => ['integer', 'min:0', 'max:999'],
            'max_replies_per_hour' => ['integer', 'min:1', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $validated['campaign_id'] = $campaign->id;
        $validated['is_active'] = $request->boolean('is_active');

        AutoReply::create($validated);

        return redirect()->route('campaigns.auto-replies.index', $campaign)
            ->with('success', 'Auto-reply rule created successfully.');
    }

    public function edit(Campaign $campaign, AutoReply $autoReply): View
    {
        $this->authorizeAccess($campaign);
        return view('livereply.auto-replies.edit', compact('campaign', 'autoReply'));
    }

    public function update(Request $request, Campaign $campaign, AutoReply $autoReply): RedirectResponse
    {
        $this->authorizeAccess($campaign);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'trigger_type' => ['required', 'in:keyword,sentiment,intent,all'],
            'trigger_value' => ['nullable', 'array'],
            'reply_templates' => ['required', 'array', 'min:1'],
            'reply_templates.*' => ['string', 'max:2000'],
            'delay_seconds' => ['integer', 'min:0', 'max:3600'],
            'priority' => ['integer', 'min:0', 'max:999'],
            'max_replies_per_hour' => ['integer', 'min:1', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $autoReply->update($validated);

        return redirect()->route('campaigns.auto-replies.index', $campaign)
            ->with('success', 'Auto-reply rule updated successfully.');
    }

    public function destroy(Campaign $campaign, AutoReply $autoReply): RedirectResponse
    {
        $this->authorizeAccess($campaign);
        $autoReply->delete();

        return redirect()->route('campaigns.auto-replies.index', $campaign)
            ->with('success', 'Auto-reply rule deleted successfully.');
    }

    public function toggle(Campaign $campaign, AutoReply $autoReply): RedirectResponse
    {
        $this->authorizeAccess($campaign);
        $autoReply->update(['is_active' => !$autoReply->is_active]);

        return redirect()->route('campaigns.auto-replies.index', $campaign)
            ->with('success', 'Auto-reply rule ' . ($autoReply->is_active ? 'activated' : 'deactivated') . ' successfully.');
    }

    private function authorizeAccess(Campaign $campaign): void
    {
        $tenantId = auth()->user()->tenant?->id;
        abort_if($campaign->tenant_id !== $tenantId, 403);
    }
}
