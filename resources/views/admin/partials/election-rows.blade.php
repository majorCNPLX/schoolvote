{{-- Expects $elections; must be rendered inside x-data="tallyModal" --}}
<div class="overflow-hidden card">
    <ul class="divide-y divide-slate-200">
        @forelse ($elections as $election)
            <li class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between hover:bg-slate-50/70">
                <button type="button" class="group min-w-0 flex-1 text-left"
                        @click="show(@js(route('admin.elections.tally', $election)))">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-semibold text-slate-900 group-hover:text-indigo-600">{{ $election->title }}</h3>
                        <x-status-badge :status="$election->status" />
                    </div>
                    @if ($election->description)
                        <p class="mt-1 line-clamp-1 text-sm text-slate-500">{{ $election->description }}</p>
                    @endif
                    <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                        <span>{{ $election->positions_count }} {{ Str::plural('position', $election->positions_count) }}</span>
                        <span>{{ $election->candidates_count }} {{ Str::plural('candidate', $election->candidates_count) }}</span>
                        <span>{{ $election->ballots_count }} {{ Str::plural('ballot', $election->ballots_count) }} cast</span>
                        <span>Created {{ $election->created_at->format('M j, Y') }}</span>
                        <span class="font-medium text-indigo-600">View tally →</span>
                    </p>
                </button>
                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('admin.elections.edit', $election) }}" class="btn-secondary">Manage</a>
                    <form method="POST" action="{{ route('admin.elections.toggle', $election) }}"
                          onsubmit="return confirm(@js($election->isActive() ? 'Close voting and mark this election as completed?' : 'Reopen this election for voting?'))">
                        @csrf @method('PATCH')
                        @if ($election->isActive())
                            <button class="btn bg-amber-500 text-white hover:bg-amber-400">Mark completed</button>
                        @else
                            <button class="btn bg-emerald-600 text-white hover:bg-emerald-500">Reopen</button>
                        @endif
                    </form>
                </div>
            </li>
        @empty
            <li class="p-10 text-center text-slate-500">
                No elections yet. <a href="{{ route('admin.elections.create') }}" class="font-medium text-indigo-600 hover:underline">Create the first one</a>.
            </li>
        @endforelse
    </ul>
</div>
