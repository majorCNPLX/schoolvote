<x-layouts.base title="Voting ID slips">
    <div class="mx-auto max-w-5xl p-6 print:p-0">
        <div class="mb-6 flex items-center justify-between print:hidden">
            <div>
                <h1 class="text-xl font-bold">Voting ID slips</h1>
                <p class="text-sm text-slate-500">{{ $voters->count() }} voters · cut along the dashed lines.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.voters.index') }}" class="btn-secondary">Back</a>
                <button onclick="window.print()" class="btn-primary">Print</button>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-0 sm:grid-cols-3">
            @foreach ($voters as $voter)
                <div class="break-inside-avoid border border-dashed border-slate-400 p-5 text-center">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">{{ config('app.name') }}</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $voter->full_name }}</p>
                    <p class="mt-2 rounded-lg bg-slate-100 py-2 font-mono text-xl font-bold tracking-widest">{{ $voter->voting_id }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Sign in at {{ url('/login/voter') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.base>
