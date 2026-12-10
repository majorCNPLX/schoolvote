<x-layouts.guest title="Voter Login">
    <div class="card p-8">
        <div class="text-center">
            <div class="mx-auto mb-4 inline-flex size-14 items-center justify-center rounded-full bg-indigo-100 text-3xl">🗳️</div>
            <h1 class="text-2xl font-bold text-slate-900">Ready to vote?</h1>
            <p class="mt-1 text-sm text-slate-600">Enter the Voting ID printed on the slip from your homeroom teacher.</p>
        </div>

        <x-flash />

        <form method="POST" action="{{ url('/login/voter') }}" class="mt-6 space-y-4" x-data="{ code: @js(old('voting_id', '')) }">
            @csrf
            <div>
                <label for="voting_id" class="label">Voting ID</label>
                <input id="voting_id" name="voting_id" type="text" x-model="code"
                       @input="code = code.toUpperCase()"
                       autocomplete="off" autocapitalize="characters" spellcheck="false" autofocus required
                       placeholder="VOTE-XXXXX"
                       class="input py-3 text-center font-mono text-2xl tracking-widest uppercase @error('voting_id') border-rose-400 @enderror">
                <x-field-error name="voting_id" />
            </div>
            <button type="submit" class="btn-primary w-full py-3 text-base" :disabled="code.trim().length < 5">
                Start voting
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </button>
        </form>
        <p class="mt-6 text-center text-xs text-slate-500">Lost your ID? Ask your homeroom teacher or the election committee.</p>
    </div>
</x-layouts.guest>
