<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LiveReply') }} - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex">
        <aside class="fixed left-0 top-0 h-full w-64 bg-white border-r border-gray-200 z-30 hidden lg:flex lg:flex-col">
            <div class="flex items-center gap-3 px-6 h-16 border-b border-gray-200">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900">LiveReply</span>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <x-livereply-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">Dashboard</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('campaigns.index')" :active="request()->routeIs('campaigns.*')" icon="campaign">Campaigns</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('contacts.index')" :active="request()->routeIs('contacts.*')" icon="contacts">Contacts</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('deals.index')" :active="request()->routeIs('deals.*')" icon="deals">Deals</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('analytics.index')" :active="request()->routeIs('analytics.*')" icon="analytics">Analytics</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('subscription.index')" :active="request()->routeIs('subscription.*')" icon="subscription">Subscription</x-livereply-nav-link>
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <x-livereply-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')" icon="settings">Settings</x-livereply-nav-link>
                </div>
            </nav>
        </aside>

        <div class="flex-1 lg:pl-64">
            <header class="bg-white border-b border-gray-200 sticky top-0 z-20">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                    <button id="sidebar-toggle" class="lg:hidden p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="flex-1"></div>
                    <div class="flex items-center gap-4">
                        <button class="p-2 rounded-full text-gray-400 hover:text-gray-500 hover:bg-gray-100 relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-gray-100 transition">
                                <img class="w-8 h-8 rounded-full bg-indigo-100" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff" alt="{{ Auth::user()->name }}">
                                <span class="hidden sm:block text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                                <a href="{{ route('settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Settings</a>
                                <div class="border-t border-gray-200"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Log Out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <main class="p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg" role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <div id="mobile-sidebar" class="fixed inset-0 z-40 hidden">
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
        <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-xl">
            <div class="flex items-center justify-between px-6 h-16 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900">LiveReply</span>
                </div>
                <button id="sidebar-close" class="p-2 rounded-md text-gray-400 hover:text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <nav class="px-3 py-4 space-y-1">
                <x-livereply-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">Dashboard</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('campaigns.index')" :active="request()->routeIs('campaigns.*')" icon="campaign">Campaigns</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('contacts.index')" :active="request()->routeIs('contacts.*')" icon="contacts">Contacts</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('deals.index')" :active="request()->routeIs('deals.*')" icon="deals">Deals</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('analytics.index')" :active="request()->routeIs('analytics.*')" icon="analytics">Analytics</x-livereply-nav-link>
                <x-livereply-nav-link :href="route('subscription.index')" :active="request()->routeIs('subscription.*')" icon="subscription">Subscription</x-livereply-nav-link>
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <x-livereply-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')" icon="settings">Settings</x-livereply-nav-link>
                </div>
            </nav>
        </div>
    </div>

    <script>
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.remove('hidden');
        });
        document.getElementById('sidebar-close')?.addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.add('hidden');
        });
        document.getElementById('mobile-sidebar')?.addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
