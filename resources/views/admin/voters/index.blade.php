<x-layouts.admin title="Voters">
    <x-slot:header>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Voters</h1>
            <p class="text-sm text-slate-500">Register students and hand out their Voting IDs.</p>
        </div>
        <a href="{{ route('admin.voters.print') }}" target="_blank" class="btn-secondary">🖨️ Print ID slips</a>
    </x-slot:header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.voters.store') }}" class="card space-y-4 p-6">
                @csrf
                <div>
                    <h2 class="font-semibold text-slate-900">Register a voter</h2>
                    <p class="text-sm text-slate-500">A unique Voting ID is generated automatically.</p>
                </div>
                <div>
                    <label for="full_name" class="label">Full name</label>
                    <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required maxlength="150" class="input" placeholder="e.g. Jamie Rivera" autofocus>
                    <x-field-error name="full_name" />
                </div>
                <button class="btn-primary w-full">Add voter &amp; generate ID</button>
            </form>

            @if ($new = session('new_voter'))
                <div class="card border-emerald-200 bg-emerald-50 p-6 text-center">
                    <p class="text-sm text-emerald-800">Voting ID for <strong>{{ $new['name'] }}</strong></p>
                    <p class="my-3 font-mono text-3xl font-bold tracking-widest text-emerald-900">{{ $new['voting_id'] }}</p>
                    <x-copy-button :text="$new['voting_id']" />
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <div class="relative min-w-56 flex-1">
                    <svg class="pointer-events-none absolute top-2.5 left-3 size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Search name or Voting ID…" class="input pl-9">
                </div>
                <select name="status" class="input w-auto" onchange="this.form.submit()">
                    <option value="">All voters</option>
                    <option value="voted" @selected($status === 'voted')>Has voted</option>
                    <option value="not_voted" @selected($status === 'not_voted')>Not voted yet</option>
                </select>
                <button class="btn-secondary">Search</button>
                @if ($search || $status)
                    <a href="{{ route('admin.voters.index') }}" class="btn-ghost">Clear</a>
                @endif
            </form>

            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-500 uppercase">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Voting ID</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($voters as $voter)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $voter->full_name }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <code class="rounded bg-slate-100 px-2 py-0.5 font-mono font-semibold tracking-wider text-slate-800">{{ $voter->voting_id }}</code>
                                            <x-copy-button :text="$voter->voting_id" />
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($voter->elections_voted > 0)
                                            <span class="badge bg-emerald-100 text-emerald-700">✓ Voted ({{ $voter->elections_voted }} {{ Str::plural('election', $voter->elections_voted) }})</span>
                                        @else
                                            <span class="badge bg-slate-100 text-slate-600">Not voted</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if (! $voter->elections_voted)
                                            <form method="POST" action="{{ route('admin.voters.destroy', $voter) }}" onsubmit="return confirm(@js("Remove {$voter->full_name}?"))">
                                                @csrf @method('DELETE')
                                                <button class="text-xs font-medium text-rose-600 hover:underline">Remove</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No voters found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $voters->links() }}</div>
        </div>
    </div>
</x-layouts.admin>
