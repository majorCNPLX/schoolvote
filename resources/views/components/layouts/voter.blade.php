@props(['title' => null])
<x-layouts.base :title="$title">
    <div class="min-h-full bg-gradient-to-b from-indigo-50 via-slate-50 to-slate-50">
        <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-4xl items-center justify-between px-4 sm:px-6">
                <a href="{{ route('voter.elections.index') }}"><x-logo /></a>
                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-slate-800">{{ auth('voter')->user()->full_name }}</p>
                        <p class="font-mono text-xs text-slate-500">{{ auth('voter')->user()->voting_id }}</p>
                    </div>
                    <form method="POST" action="{{ route('voter.logout') }}">
                        @csrf
                        <button class="btn-secondary">Sign out</button>
                    </form>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
            <x-flash />
            {{ $slot }}
        </main>
    </div>
</x-layouts.base>
