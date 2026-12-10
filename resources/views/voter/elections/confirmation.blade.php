<x-layouts.voter title="Vote recorded">
    <div class="card mx-auto max-w-2xl overflow-hidden">
        <div class="bg-gradient-to-br from-emerald-500 to-teal-500 px-6 py-10 text-center text-white">
            <div class="mx-auto inline-flex size-16 items-center justify-center rounded-full bg-white/20 text-4xl">✓</div>
            <h1 class="mt-4 text-2xl font-bold">{{ session('just_voted') ? 'Thank you for voting!' : 'You have already voted' }}</h1>
            <p class="mt-1 text-emerald-50">Your ballot for <strong>{{ $election->title }}</strong> has been recorded.</p>
        </div>
        <div class="p-6">
            <h2 class="text-sm font-semibold tracking-wide text-slate-500 uppercase">Your choices</h2>
            <ul class="mt-3 divide-y divide-slate-100 rounded-xl border border-slate-200">
                @foreach ($votes as $vote)
                    <li class="flex items-center gap-3 p-3">
                        <x-avatar :candidate="$vote->candidate" size="size-10" class="text-sm" />
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">{{ $vote->position->name }}</p>
                            <p class="font-semibold text-slate-900">{{ $vote->candidate->full_name }}</p>
                            <p class="text-xs text-slate-500">{{ $vote->candidate->party_name }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 text-xs text-slate-500">Submitted {{ $votes->first()->created_at->format('M j, Y \a\t g:i A') }}</p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-between">
                <a href="{{ route('voter.elections.index') }}" class="btn-secondary">Back to elections</a>
                <form method="POST" action="{{ route('voter.logout') }}">
                    @csrf
                    <button class="btn-primary w-full">Finish &amp; sign out</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.voter>
