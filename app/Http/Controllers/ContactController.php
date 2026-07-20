<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\ContactNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = Auth::user()->tenant?->id;

        $contacts = Contact::where('tenant_id', $tenantId)
            ->withCount('notes', 'deals')
            ->when($request->search, fn($q, $v) => $q->where(function($q) use ($v) {
                $q->where('name', 'like', "%{$v}%")
                  ->orWhere('email', 'like', "%{$v}%")
                  ->orWhere('phone', 'like', "%{$v}%");
            }))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->score_min, fn($q, $v) => $q->where('score', '>=', $v))
            ->latest()
            ->paginate(20);

        return view('livereply.contacts.index', compact('contacts'));
    }

    public function create(): View
    {
        return view('livereply.contacts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = Auth::user()->tenant?->id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:lead,active,churned,archived'],
            'tags' => ['nullable', 'array'],
            'score' => ['integer', 'min:0', 'max:100'],
        ]);

        $validated['tenant_id'] = $tenantId;
        $contact = Contact::create($validated);

        return redirect()->route('contacts.show', $contact)->with('success', 'Contact created successfully.');
    }

    public function show(Contact $contact): View
    {
        $this->authorizeAccess($contact);
        $contact->load(['notes.user', 'deals', 'platformConnection.platform']);

        return view('livereply.contacts.show', compact('contact'));
    }

    public function edit(Contact $contact): View
    {
        $this->authorizeAccess($contact);
        return view('livereply.contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $this->authorizeAccess($contact);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:lead,active,churned,archived'],
            'tags' => ['nullable', 'array'],
            'score' => ['integer', 'min:0', 'max:100'],
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.show', $contact)->with('success', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $this->authorizeAccess($contact);
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully.');
    }

    public function addNote(Request $request, Contact $contact): RedirectResponse
    {
        $this->authorizeAccess($contact);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
            'type' => ['required', 'in:note,email,call,meeting'],
        ]);

        ContactNote::create([
            'contact_id' => $contact->id,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'type' => $validated['type'],
        ]);

        return redirect()->route('contacts.show', $contact)->with('success', 'Note added successfully.');
    }

    private function authorizeAccess(Contact $contact): void
    {
        $tenantId = Auth::user()->tenant?->id;
        abort_if($contact->tenant_id !== $tenantId, 403);
    }
}
