<x-layouts.admin :title="$election->title">
    <x-slot:header>
        <div>
            <a href="{{ route('admin.elections.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Elections</a>
            <div class="mt-1 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-slate-900">{{ $election->title }}</h1>
                <x-status-badge :status="$election->status" />
            </div>
            <p class="text-sm text-slate-500">@php($candidateTotal = $election->positions->sum(fn ($p) => $p->candidates->count()))
                {{ $election->positions->count() }} {{ Str::plural('position', $election->positions->count()) }} · {{ $candidateTotal }} {{ Str::plural('candidate', $candidateTotal) }} · {{ $ballots }} {{ Str::plural('ballot', $ballots) }} cast</p>
        </div>
        <div class="flex gap-2" x-data="tallyModal">
            <button type="button" class="btn-secondary" @click="show(@js(route('admin.elections.tally', $election)))">View tally</button>
            <form method="POST" action="{{ route('admin.elections.toggle', $election) }}">
                @csrf @method('PATCH')
                <button class="btn-secondary">{{ $election->isActive() ? 'Mark completed' : 'Reopen' }}</button>
            </form>
            @include('admin.partials.tally-modal')
        </div>
    </x-slot:header>

    @if ($ballots > 0)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Ballots have already been cast. Positions and candidates with votes can't be deleted or moved, to protect the results.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Election details --}}
        <form method="POST" action="{{ route('admin.elections.update', $election) }}" class="card h-fit space-y-5 p-6">
            @csrf @method('PUT')
            <h2 class="font-semibold text-slate-900">Election details</h2>
            @include('admin.elections._details-fields')
            <button class="btn-primary w-full">Save details</button>
        </form>

        {{-- Positions & candidates --}}
        <div id="positions" class="space-y-6 lg:col-span-2">
            @foreach ($election->positions as $position)
                <section id="position-{{ $position->id }}" class="card scroll-mt-6" x-data="{ editing: false }">
                    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                        <div x-show="!editing" class="flex items-center gap-3">
                            <span class="inline-flex size-7 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600">{{ $position->sort_order }}</span>
                            <h3 class="text-lg font-semibold text-slate-900">{{ $position->name }}</h3>
                            <span class="text-xs text-slate-500">{{ $position->candidates->count() }} {{ Str::plural('candidate', $position->candidates->count()) }}</span>
                        </div>
                        <form x-show="editing" x-cloak method="POST" action="{{ route('admin.positions.update', $position) }}" class="flex flex-1 flex-wrap items-center gap-2">
                            @csrf @method('PUT')
                            <input type="number" name="sort_order" value="{{ $position->sort_order }}" min="0" class="input w-20" title="Ballot order">
                            <input type="text" name="name" value="{{ $position->name }}" required maxlength="100" class="input min-w-40 flex-1">
                            <button class="btn-primary">Save</button>
                            <button type="button" class="btn-ghost" @click="editing = false">Cancel</button>
                        </form>
                        <div x-show="!editing" class="flex items-center gap-1">
                            <a href="{{ route('admin.candidates.create', [$election, 'position' => $position->id]) }}" class="btn-primary py-1.5">+ Candidate</a>
                            <button type="button" class="btn-ghost py-1.5" @click="editing = true">Rename</button>
                            @if (! $position->votes_count)
                                <form method="POST" action="{{ route('admin.positions.destroy', $position) }}"
                                      onsubmit="return confirm(@js("Delete the position \"{$position->name}\" and all of its candidates?"))">
                                    @csrf @method('DELETE')
                                    <button class="btn-ghost py-1.5 text-rose-600 hover:bg-rose-50">Delete</button>
                                </form>
                            @endif
                        </div>
                    </header>

                    <ul class="divide-y divide-slate-100">
                        @forelse ($position->candidates as $candidate)
                            <li class="flex items-center gap-4 px-5 py-3">
                                <x-avatar :candidate="$candidate" />
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-slate-900">{{ $candidate->full_name }}</p>
                                    <p class="text-sm text-slate-500">{{ $candidate->party_name }} · Homeroom {{ $candidate->homeroom }}</p>
                                </div>
                                <span class="hidden text-xs text-slate-500 sm:inline">{{ $candidate->votes_count }} {{ Str::plural('vote', $candidate->votes_count) }}</span>
                                <a href="{{ route('admin.candidates.edit', $candidate) }}" class="btn-ghost py-1.5">Edit</a>
                                @if (! $candidate->votes_count)
                                    <form method="POST" action="{{ route('admin.candidates.destroy', $candidate) }}"
                                          onsubmit="return confirm(@js("Remove {$candidate->full_name}?"))">
                                        @csrf @method('DELETE')
                                        <button class="btn-ghost py-1.5 text-rose-600 hover:bg-rose-50">Remove</button>
                                    </form>
                                @endif
                            </li>
                        @empty
                            <li class="px-5 py-8 text-center text-sm text-slate-500">
                                No candidates yet.
                                <a href="{{ route('admin.candidates.create', [$election, 'position' => $position->id]) }}" class="font-medium text-indigo-600 hover:underline">Add one</a>.
                                Positions without candidates are hidden from the ballot.
                            </li>
                        @endforelse
                    </ul>
                </section>
            @endforeach

            {{-- Add a position --}}
            <form method="POST" action="{{ route('admin.positions.store', $election) }}" class="card border-dashed p-5">
                @csrf
                <h3 class="font-semibold text-slate-900">Add a position</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="e.g. Treasurer" class="input min-w-48 flex-1">
                    <button class="btn-primary">Add position</button>
                </div>
                <x-field-error name="name" bag="position" />
            </form>
        </div>
    </div>

    <div class="mt-10 border-t border-slate-200 pt-6">
        <form method="POST" action="{{ route('admin.elections.destroy', $election) }}"
              onsubmit="return confirm('Permanently delete this election, including all positions, candidates and votes? This cannot be undone.')">
            @csrf @method('DELETE')
            <button class="btn-ghost text-rose-600 hover:bg-rose-50">Delete this election</button>
        </form>
    </div>
</x-layouts.admin>
