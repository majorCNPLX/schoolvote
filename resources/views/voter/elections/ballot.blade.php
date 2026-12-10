@php
    $ballotData = $election->positions->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'candidates' => $p->candidates->map(fn ($c) => [
            'id' => $c->id, 'name' => $c->full_name, 'party' => $c->party_name,
            'homeroom' => $c->homeroom, 'photo_url' => $c->photo_url, 'initials' => $c->initials,
        ])->values(),
    ])->values();
@endphp
<x-layouts.voter :title="$election->title">
    <form method="POST" action="{{ route('voter.elections.vote', $election) }}"
          x-data="ballot(@js($ballotData))" x-init="selections = @js((object) old('votes', []))"
          @submit="submitting = true">
        @csrf

        <div class="mb-6">
            <a href="{{ route('voter.elections.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← All elections</a>
            <h1 class="mt-1 text-2xl font-bold text-slate-900 sm:text-3xl">{{ $election->title }}</h1>
            @if ($election->description)
                <p class="mt-1 text-slate-600">{{ $election->description }}</p>
            @endif
            <p class="mt-3 text-sm text-slate-600">Choose <strong>one candidate</strong> for each position, then review your ballot before submitting. You can only vote once.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @if ($election->positions->isEmpty())
            <div class="card p-10 text-center text-slate-600">This ballot isn't ready yet — no candidates have been added.</div>
        @endif

        <div class="space-y-8">
            @foreach ($election->positions as $position)
                <fieldset id="position-{{ $position->id }}" class="scroll-mt-24">
                    <div class="mb-3 flex items-center justify-between">
                        <legend class="text-lg font-bold text-slate-900">
                            <span class="mr-2 inline-flex size-7 items-center justify-center rounded-full bg-indigo-600 text-sm text-white">{{ $loop->iteration }}</span>
                            {{ $position->name }}
                        </legend>
                        <span class="text-sm" :class="selections[{{ $position->id }}] ? 'text-emerald-600' : 'text-slate-400'"
                              x-text="selections[{{ $position->id }}] ? '✓ Selected' : 'Choose one'"></span>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($position->candidates as $candidate)
                            <label class="group relative flex cursor-pointer items-center gap-4 rounded-2xl border-2 border-slate-200 bg-white p-4 shadow-sm transition hover:border-indigo-300
                                          has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:shadow-md has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-indigo-500">
                                <input type="radio" class="sr-only" name="votes[{{ $position->id }}]" value="{{ $candidate->id }}"
                                       x-model="selections[{{ $position->id }}]" required>
                                <x-avatar :candidate="$candidate" size="size-16" class="text-lg" />
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-slate-900">{{ $candidate->full_name }}</p>
                                    <p class="text-sm text-slate-600">Homeroom {{ $candidate->homeroom }}</p>
                                    <span class="badge mt-1 bg-slate-100 text-slate-700">{{ $candidate->party_name }}</span>
                                </div>
                                <span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full border-2 border-slate-300 text-white group-has-[:checked]:border-indigo-600 group-has-[:checked]:bg-indigo-600">
                                    <svg class="size-4 opacity-0 group-has-[:checked]:opacity-100" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        @if ($election->positions->isNotEmpty())
            {{-- Sticky progress / review bar --}}
            <div class="sticky bottom-4 z-20 mt-10">
                <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-700"><span x-text="completed"></span> of <span x-text="positions.length"></span> positions selected</p>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-indigo-600 transition-all" :style="`width: ${completed / positions.length * 100}%`"></div>
                        </div>
                    </div>
                    <button type="button" class="btn-primary px-6 py-3 text-base" @click="review()"
                            x-text="allSelected ? 'Review ballot →' : 'Next unanswered ↓'"></button>
                </div>
            </div>
        @endif

        {{-- Review modal --}}
        <template x-teleport="body">
            <div x-show="reviewing" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" @keydown.escape.window="reviewing = false">
                <div x-show="reviewing" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="reviewing = false"></div>
                <div class="relative flex min-h-full items-center justify-center p-4">
                    <div x-show="reviewing" x-transition class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                        <h2 class="text-xl font-bold text-slate-900">Review your ballot</h2>
                        <p class="mt-1 text-sm text-slate-600">Please check your choices. <strong>Once submitted, your vote cannot be changed.</strong></p>
                        <ul class="mt-5 divide-y divide-slate-100 rounded-xl border border-slate-200">
                            <template x-for="position in positions" :key="position.id">
                                <li class="flex items-center gap-3 p-3">
                                    <template x-if="candidateFor(position)?.photo_url">
                                        <img :src="candidateFor(position).photo_url" alt="" class="size-10 rounded-full object-cover">
                                    </template>
                                    <template x-if="candidateFor(position) && !candidateFor(position).photo_url">
                                        <span class="inline-flex size-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700" x-text="candidateFor(position).initials"></span>
                                    </template>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase" x-text="position.name"></p>
                                        <p class="font-semibold text-slate-900" x-text="candidateFor(position)?.name"></p>
                                        <p class="text-xs text-slate-500" x-text="candidateFor(position)?.party"></p>
                                    </div>
                                    <button type="button" class="text-sm font-medium text-indigo-600 hover:underline"
                                            @click="reviewing = false; $nextTick(() => document.getElementById(`position-${position.id}`).scrollIntoView({ behavior: 'smooth' }))">Change</button>
                                </li>
                            </template>
                        </ul>
                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <button type="button" class="btn-secondary" @click="reviewing = false">Go back</button>
                            <button type="button" class="btn-primary px-6" :disabled="submitting"
                                    @click="submitting = true; $root.requestSubmit ? $root.requestSubmit() : $root.submit()">
                                <span x-text="submitting ? 'Submitting…' : 'Cast my vote'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </form>
</x-layouts.voter>
