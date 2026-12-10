<x-layouts.admin title="Dashboard">
    <x-slot:header>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
            <p class="text-sm text-slate-500">Overview of elections, candidates and voter turnout.</p>
        </div>
        <a href="{{ route('admin.elections.create') }}" class="btn-primary">+ New election</a>
    </x-slot:header>

    @php
        $cards = [
            ['Positions', $stats['positions'], "{$stats['active_positions']} in active elections", 'bg-indigo-100 text-indigo-600', 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z'],
            ['Candidates', $stats['candidates'], "{$stats['active_candidates']} in active elections", 'bg-sky-100 text-sky-600', 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
            ['Registered voters', $stats['voters'], 'Students with a Voting ID', 'bg-amber-100 text-amber-600', 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z'],
            ['Total voted', $stats['voted'], "{$stats['turnout']}% turnout", 'bg-emerald-100 text-emerald-600', 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($cards as [$label, $value, $sub, $color, $icon])
            <div class="card flex items-center gap-4 p-5">
                <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl {{ $color }}">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
                <div>
                    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                    <p class="text-3xl font-bold text-slate-900">{{ number_format($value) }}</p>
                    <p class="text-xs text-slate-500">{{ $sub }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div x-data="tallyModal" class="mt-10">
        <div class="mb-4 flex items-end justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Elections</h2>
                <p class="text-sm text-slate-500">Click an election to see its live or final vote tally.</p>
            </div>
            <a href="{{ route('admin.elections.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">Manage all →</a>
        </div>
        @include('admin.partials.election-rows', ['elections' => $elections])
        @include('admin.partials.tally-modal')
    </div>
</x-layouts.admin>
