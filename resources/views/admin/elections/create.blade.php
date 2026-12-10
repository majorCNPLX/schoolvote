<x-layouts.admin title="New election">
    <x-slot:header>
        <div>
            <a href="{{ route('admin.elections.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Elections</a>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">New election</h1>
            <p class="text-sm text-slate-500">Step 1: details and positions. You'll add candidates on the next screen.</p>
        </div>
    </x-slot:header>

    @php
        $initialPositions = old('positions', ['President', 'Vice President', 'Secretary']);
    @endphp

    <form method="POST" action="{{ route('admin.elections.store') }}" class="grid gap-6 lg:grid-cols-5"
          x-data="{ positions: @js(array_values($initialPositions)).map((name, i) => ({ key: i, name })), next: 100 }">
        @csrf
        <div class="card space-y-5 p-6 lg:col-span-3">
            <h2 class="font-semibold text-slate-900">Election details</h2>
            @include('admin.elections._details-fields')
        </div>

        <div class="card p-6 lg:col-span-2">
            <h2 class="font-semibold text-slate-900">Positions</h2>
            <p class="mb-4 text-sm text-slate-500">Listed on the ballot in this order. Voters pick one candidate per position.</p>

            <ol class="space-y-2">
                <template x-for="(position, index) in positions" :key="position.key">
                    <li class="flex items-center gap-2">
                        <span class="w-6 text-right text-sm font-semibold text-slate-400" x-text="index + 1"></span>
                        <input type="text" name="positions[]" x-model="position.name" class="input" placeholder="Position name" maxlength="100">
                        <div class="flex">
                            <button type="button" class="btn-ghost px-2" :disabled="index === 0" title="Move up"
                                    @click="[positions[index - 1], positions[index]] = [positions[index], positions[index - 1]]">↑</button>
                            <button type="button" class="btn-ghost px-2" :disabled="index === positions.length - 1" title="Move down"
                                    @click="[positions[index + 1], positions[index]] = [positions[index], positions[index + 1]]">↓</button>
                            <button type="button" class="btn-ghost px-2 text-rose-600" title="Remove" @click="positions.splice(index, 1)">✕</button>
                        </div>
                    </li>
                </template>
            </ol>
            <p x-show="positions.length === 0" class="rounded-lg border border-dashed border-slate-300 p-4 text-center text-sm text-slate-500">No positions yet.</p>
            @foreach ($errors->get('positions*') as $messages)
                @foreach ($messages as $message)<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@endforeach
            @endforeach
            <button type="button" class="btn-secondary mt-4 w-full" @click="positions.push({ key: next++, name: '' }); $nextTick(() => $el.parentElement.querySelector('ol li:last-child input').focus())">
                + Add position
            </button>
        </div>

        <div class="flex justify-end gap-3 lg:col-span-5">
            <a href="{{ route('admin.elections.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Create election &amp; add candidates →</button>
        </div>
    </form>
</x-layouts.admin>
