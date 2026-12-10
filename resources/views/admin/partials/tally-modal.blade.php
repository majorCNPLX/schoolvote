{{-- Requires an ancestor with x-data="tallyModal" --}}
<template x-teleport="body">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true"
         @keydown.escape.window="close()">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="close()"></div>

        <div class="relative flex min-h-full items-start justify-center p-4 sm:items-center sm:p-8">
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">

                <div class="flex items-start justify-between gap-4 border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-indigo-600 uppercase">Vote tally</p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900" x-text="data?.title ?? 'Loading…'"></h2>
                        <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-slate-500" x-show="data">
                            <span class="badge" :class="data?.status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700'"
                                  x-text="data?.status === 'active' ? 'Live · Active' : 'Final · Completed'"></span>
                            <span><strong class="text-slate-700" x-text="data?.ballots"></strong> ballots cast</span>
                            <span class="text-xs">Updated <span x-text="data?.updated_at"></span></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" class="btn-ghost px-2" @click="load()" title="Refresh">
                            <svg class="size-5" :class="loading && 'animate-spin'" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                        </button>
                        <button type="button" class="btn-ghost px-2" @click="close()" aria-label="Close">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="max-h-[70vh] overflow-y-auto px-6 py-5">
                    <div x-show="loading && !data" class="py-16 text-center text-slate-500">Loading results…</div>
                    <div x-show="error" class="rounded-lg bg-rose-50 p-4 text-sm text-rose-700" x-text="error"></div>
                    <p x-show="data && data.positions.length === 0" class="py-10 text-center text-slate-500">This election has no positions yet.</p>

                    <div class="space-y-8">
                        <template x-for="position in data?.positions ?? []" :key="position.id">
                            <section>
                                <div class="mb-3 flex items-baseline justify-between">
                                    <h3 class="text-lg font-semibold text-slate-900" x-text="position.name"></h3>
                                    <span class="text-sm text-slate-500"><span x-text="position.total_votes"></span> votes</span>
                                </div>
                                <p x-show="position.candidates.length === 0" class="text-sm text-slate-500">No candidates.</p>
                                <ul class="space-y-3">
                                    <template x-for="c in position.candidates" :key="c.id">
                                        <li class="flex items-center gap-4 rounded-xl border p-3"
                                            :class="c.leading ? 'border-indigo-200 bg-indigo-50/50' : 'border-slate-200'">
                                            <template x-if="c.photo_url">
                                                <img :src="c.photo_url" :alt="c.name" class="size-12 shrink-0 rounded-full object-cover">
                                            </template>
                                            <template x-if="!c.photo_url">
                                                <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700" x-text="c.initials"></span>
                                            </template>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="truncate font-semibold text-slate-900">
                                                        <span x-text="c.name"></span>
                                                        <span x-show="c.leading && data.status === 'completed'" class="badge ml-1 bg-amber-100 text-amber-800">🏆 Winner</span>
                                                        <span x-show="c.leading && data.status === 'active'" class="badge ml-1 bg-indigo-100 text-indigo-700">Leading</span>
                                                    </p>
                                                    <p class="shrink-0 text-sm font-semibold text-slate-900">
                                                        <span x-text="c.votes"></span> <span class="font-normal text-slate-500">(<span x-text="c.percentage"></span>%)</span>
                                                    </p>
                                                </div>
                                                <p class="text-xs text-slate-500"><span x-text="c.party"></span> · Homeroom <span x-text="c.homeroom"></span></p>
                                                <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                                    <div class="h-full rounded-full transition-all duration-700"
                                                         :class="c.leading ? 'bg-indigo-600' : 'bg-slate-400'"
                                                         :style="`width: ${c.percentage}%`"></div>
                                                </div>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                            </section>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
