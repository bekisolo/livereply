@extends('livereply.layouts.app')
@section('title', $contact->name)

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('contacts.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Contacts</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-start gap-4">
            <img class="w-16 h-16 rounded-full" src="{{ $contact->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($contact->name).'&size=64&background=6366f1&color=fff' }}" alt="">
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $contact->name }}</h1>
                        <div class="flex items-center gap-3 mt-1">
                            @if($contact->email)<span class="text-sm text-gray-500">{{ $contact->email }}</span>@endif
                            @if($contact->phone)<span class="text-sm text-gray-500">{{ $contact->phone }}</span>@endif
                        </div>
                    </div>
                    <a href="{{ route('contacts.edit', $contact) }}" class="px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition">Edit</a>
                </div>
                <div class="flex items-center gap-3 mt-4">
                    @php
                        $statusClasses = ['lead' => 'bg-blue-100 text-blue-800', 'active' => 'bg-emerald-100 text-emerald-800', 'churned' => 'bg-red-100 text-red-800', 'archived' => 'bg-gray-100 text-gray-800'];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$contact->status] ?? 'bg-gray-100 text-gray-800' }}">{{ ucfirst($contact->status) }}</span>
                    <div class="flex items-center gap-1">
                        <span class="text-sm text-gray-500">Score:</span>
                        <div class="w-20 bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $contact->score ?? 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ $contact->score ?? 0 }}</span>
                    </div>
                    @if($contact->last_contacted_at)
                        <span class="text-sm text-gray-500">Last contacted: {{ $contact->last_contacted_at->diffForHumans() }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Activity Timeline</h2>
            <div class="space-y-4">
                @forelse($contact->notes->sortByDesc('created_at') as $note)
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-2 h-2 rounded-full bg-indigo-500 mt-2"></div>
                            <div class="w-px flex-1 bg-gray-200"></div>
                        </div>
                        <div class="flex-1 pb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-gray-900">{{ $note->user?->name ?? 'System' }}</span>
                                <span class="text-xs text-gray-500">{{ $note->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 mt-1">{{ $note->content }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-xs font-medium bg-gray-100 text-gray-700">{{ ucfirst($note->type) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">No activity yet.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Deals</h2>
                <div class="space-y-3">
                    @forelse($contact->deals as $deal)
                        <a href="{{ route('deals.show', $deal) }}" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-900">{{ $deal->title }}</span>
                                <span class="text-sm font-semibold text-gray-900">{{ number_format($deal->value, 2) }} {{ $deal->currency }}</span>
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $deal->stage)) }}</span>
                                <span class="text-xs text-gray-400">|</span>
                                <span class="text-xs text-gray-500">{{ $deal->probability }}% probability</span>
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-3">No deals for this contact.</p>
                    @endforelse
                    <a href="{{ route('deals.create', ['contact_id' => $contact->id]) }}" class="block text-center text-sm font-medium text-indigo-600 hover:text-indigo-500 pt-2">+ Create Deal</a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Add Note</h2>
                <form action="{{ route('contacts.notes.store', $contact) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="content" rows="3" required placeholder="Write a note..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="flex items-center gap-3">
                        <select name="type" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="note">Note</option>
                            <option value="email">Email</option>
                            <option value="call">Call</option>
                            <option value="meeting">Meeting</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">Add Note</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
