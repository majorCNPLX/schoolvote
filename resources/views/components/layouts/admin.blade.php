@props(['title' => null, 'header' => null])
<x-layouts.base :title="$title">
    <div x-data="{ mobileNav: false }" class="min-h-full">
        <nav class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-8">
                    <a href="{{ route('admin.dashboard') }}"><x-logo /></a>
                    @php
                        $links = [
                            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                            ['Elections', 'admin.elections.index', 'admin.elections.*|admin.candidates.*'],
                            ['Voters', 'admin.voters.index', 'admin.voters.*'],
                        ];
                    @endphp
                    <div class="hidden gap-1 md:flex">
                        @foreach ($links as [$label, $route, $pattern])
                            <a href="{{ route($route) }}"
                               @class(['rounded-lg px-3 py-2 text-sm font-medium transition',
                                       'bg-indigo-50 text-indigo-700' => request()->routeIs(...explode('|', $pattern)),
                                       'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs(...explode('|', $pattern))])>
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="hidden items-center gap-3 md:flex">
                    <span class="text-sm text-slate-500">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn-secondary">Sign out</button>
                    </form>
                </div>
                <button class="btn-ghost md:hidden" @click="mobileNav = !mobileNav" aria-label="Toggle menu">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
            </div>
            <div x-show="mobileNav" x-cloak class="space-y-1 border-t border-slate-200 px-4 py-3 md:hidden">
                @foreach ($links as [$label, $route])
                    <a href="{{ route($route) }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">{{ $label }}</a>
                @endforeach
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-100">Sign out</button>
                </form>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if ($header)
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    {{ $header }}
                </div>
            @endif
            <x-flash />
            {{ $slot }}
        </main>
    </div>
</x-layouts.base>
