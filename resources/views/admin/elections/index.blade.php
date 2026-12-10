<x-layouts.admin title="Elections">
    <x-slot:header>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Elections</h1>
            <p class="text-sm text-slate-500">Create elections, then add positions and candidates.</p>
        </div>
        <a href="{{ route('admin.elections.create') }}" class="btn-primary">+ New election</a>
    </x-slot:header>

    <div x-data="tallyModal">
        @include('admin.partials.election-rows', ['elections' => $elections])
        @include('admin.partials.tally-modal')
    </div>
    <div class="mt-6">{{ $elections->links() }}</div>
</x-layouts.admin>
