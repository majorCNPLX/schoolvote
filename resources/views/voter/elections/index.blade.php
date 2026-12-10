<x-layouts.voter title="Elections">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Hi, {{ Str::before($voter->full_name, ' ') }}! 👋</h1>
        <p class="mt-1 text-slate-600">Here are the elections open for voting right now.</p>
    </div>

    <div class="grid gap-4">
        @forelse ($elections as $election)
            <div @class(['card flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between',
                         'border-emerald-200 bg-emerald-50/40' => $election->has_voted])>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $election->title }}</h2>
                        @if ($election->has_voted)
                            <span class="badge bg-emerald-100 text-emerald-700">✓ You voted</span>
                        @else
                            <span class="badge bg-amber-100 text-amber-800">Awaiting your vote</span>
                        @endif
                    </div>
                    @if ($election->description)
                        <p class="mt-1 text-sm text-slate-600">{{ $election->description }}</p>
                    @endif
                    <p class="mt-2 text-xs text-slate-500">{{ $election->positions_count }} {{ Str::plural('position', $election->positions_count) }} on the ballot</p>
                </div>
                @if ($election->has_voted)
                    <a href="{{ route('voter.elections.confirmation', $election) }}" class="btn-secondary shrink-0">View my ballot</a>
                @else
                    <a href="{{ route('voter.elections.show', $election) }}" class="btn-primary shrink-0 px-6 py-3 text-base">Vote now →</a>
                @endif
            </div>
        @empty
            <div class="card p-12 text-center">
                <div class="text-4xl">📭</div>
                <h2 class="mt-3 text-lg font-semibold text-slate-900">No elections are open right now</h2>
                <p class="mt-1 text-slate-600">Check back later or ask your teacher when voting begins.</p>
            </div>
        @endforelse
    </div>
</x-layouts.voter>
