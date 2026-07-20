@php
$classes = match($status ?? '') {
    'active' => 'bg-emerald-100 text-emerald-800',
    'paused' => 'bg-amber-100 text-amber-800',
    'completed' => 'bg-blue-100 text-blue-800',
    'archived' => 'bg-gray-100 text-gray-800',
    default => 'bg-gray-100 text-gray-800',
};
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classes }}">
    {{ ucfirst($status ?? 'unknown') }}
</span>
