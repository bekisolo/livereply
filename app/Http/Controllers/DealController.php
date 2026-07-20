<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\Deal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DealController extends Controller
{
    const STAGES = ['lead_inbox', 'qualified', 'demo_scheduled', 'proposal', 'negotiation', 'won', 'lost'];

    public function index(Request $request): View
    {
        $tenantId = Auth::user()->tenant?->id;

        $deals = Deal::where('tenant_id', $tenantId)
            ->with('contact')
            ->when($request->stage, fn($q, $v) => $q->where('stage', $v))
            ->when($request->search, fn($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->latest()
            ->paginate(20);

        $stages = self::STAGES;
        $dealsByStage = Deal::where('tenant_id', $tenantId)
            ->selectRaw('stage, COUNT(*) as count, SUM(value) as total_value')
            ->groupBy('stage')
            ->get()
            ->keyBy('stage');

        return view('livereply.deals.index', compact('deals', 'stages', 'dealsByStage'));
    }

    public function create(Request $request): View
    {
        $tenantId = Auth::user()->tenant?->id;
        $contacts = Contact::where('tenant_id', $tenantId)->whereIn('status', ['lead', 'active'])->get();
        $campaigns = Campaign::where('tenant_id', $tenantId)->where('status', 'active')->get();
        $stages = self::STAGES;
        $selectedContact = $request->contact_id ? Contact::find($request->contact_id) : null;

        return view('livereply.deals.create', compact('contacts', 'campaigns', 'stages', 'selectedContact'));
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = Auth::user()->tenant?->id;

        $validated = $request->validate([
            'contact_id' => ['required', 'exists:contacts,id'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'title' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'stage' => ['required', 'in:' . implode(',', self::STAGES)],
            'probability' => ['integer', 'min:0', 'max:100'],
            'expected_close_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $validated['tenant_id'] = $tenantId;
        Deal::create($validated);

        return redirect()->route('deals.index')->with('success', 'Deal created successfully.');
    }

    public function show(Deal $deal): View
    {
        $this->authorizeAccess($deal);
        $deal->load('contact', 'campaign');
        $stages = self::STAGES;

        return view('livereply.deals.show', compact('deal', 'stages'));
    }

    public function edit(Deal $deal): View
    {
        $this->authorizeAccess($deal);
        $tenantId = Auth::user()->tenant?->id;
        $contacts = Contact::where('tenant_id', $tenantId)->get();
        $campaigns = Campaign::where('tenant_id', $tenantId)->get();
        $stages = self::STAGES;

        return view('livereply.deals.edit', compact('deal', 'contacts', 'campaigns', 'stages'));
    }

    public function update(Request $request, Deal $deal): RedirectResponse
    {
        $this->authorizeAccess($deal);

        $validated = $request->validate([
            'contact_id' => ['required', 'exists:contacts,id'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'title' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'stage' => ['required', 'in:' . implode(',', self::STAGES)],
            'probability' => ['integer', 'min:0', 'max:100'],
            'expected_close_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($validated['stage'] === 'won') {
            $validated['closed_at'] = now();
            $validated['probability'] = 100;
        } elseif ($validated['stage'] === 'lost') {
            $validated['closed_at'] = now();
            $validated['probability'] = 0;
        }

        $deal->update($validated);

        return redirect()->route('deals.index')->with('success', 'Deal updated successfully.');
    }

    public function destroy(Deal $deal): RedirectResponse
    {
        $this->authorizeAccess($deal);
        $deal->delete();

        return redirect()->route('deals.index')->with('success', 'Deal deleted successfully.');
    }

    public function updateStage(Request $request, Deal $deal): RedirectResponse
    {
        $this->authorizeAccess($deal);

        $validated = $request->validate([
            'stage' => ['required', 'in:' . implode(',', self::STAGES)],
        ]);

        $data = ['stage' => $validated['stage']];
        if ($validated['stage'] === 'won') {
            $data['closed_at'] = now();
            $data['probability'] = 100;
        } elseif ($validated['stage'] === 'lost') {
            $data['closed_at'] = now();
            $data['probability'] = 0;
        }

        $deal->update($data);

        return redirect()->route('deals.index')->with('success', 'Deal stage updated.');
    }

    private function authorizeAccess(Deal $deal): void
    {
        $tenantId = Auth::user()->tenant?->id;
        abort_if($deal->tenant_id !== $tenantId, 403);
    }
}
