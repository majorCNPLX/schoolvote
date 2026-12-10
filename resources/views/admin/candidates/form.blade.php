@php($editing = $candidate->exists)
<x-layouts.admin :title="$editing ? 'Edit candidate' : 'Add candidate'">
    <x-slot:header>
        <div>
            <a href="{{ route('admin.elections.edit', $election) }}" class="text-sm text-slate-500 hover:text-slate-700">← {{ $election->title }}</a>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $editing ? "Edit {$candidate->full_name}" : 'Add candidate' }}</h1>
        </div>
    </x-slot:header>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.candidates.update', $candidate) : route('admin.candidates.store', $election) }}"
          class="card grid gap-8 p-6 md:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        {{-- Photo with live preview --}}
        <div x-data="photoPicker(@js($candidate->photo_url))" class="flex flex-col items-center gap-3">
            <span class="label self-start">Photo</span>
            <div class="relative">
                <template x-if="preview">
                    <img :src="preview" alt="Candidate photo preview" class="size-40 rounded-2xl object-cover shadow ring-1 ring-slate-200">
                </template>
                <div x-show="!preview" class="flex size-40 flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 text-slate-400">
                    <svg class="size-10" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z"/></svg>
                    <span class="mt-1 text-xs">No photo</span>
                </div>
            </div>
            <input x-ref="input" type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event)">
            <input type="hidden" name="remove_photo" :value="removed ? 1 : 0">
            <div class="flex gap-2">
                <label for="photo" class="btn-secondary cursor-pointer py-1.5">Choose image</label>
                <button type="button" x-show="preview" class="btn-ghost py-1.5 text-rose-600" @click="clear()">Remove</button>
            </div>
            <p class="text-center text-xs text-slate-500">JPG, PNG or WEBP · max 2 MB · at least 100×100 px</p>
            <p x-show="error" x-text="error" class="text-sm text-rose-600"></p>
            <x-field-error name="photo" />
        </div>

        <div class="grid content-start gap-5 sm:grid-cols-2 md:col-span-2">
            <div>
                <label for="first_name" class="label">First name</label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $candidate->first_name) }}" required maxlength="100" class="input" autofocus>
                <x-field-error name="first_name" />
            </div>
            <div>
                <label for="last_name" class="label">Last name</label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $candidate->last_name) }}" required maxlength="100" class="input">
                <x-field-error name="last_name" />
            </div>
            <div>
                <label for="homeroom" class="label">Homeroom</label>
                <input id="homeroom" name="homeroom" type="text" value="{{ old('homeroom', $candidate->homeroom) }}" required maxlength="50" placeholder="e.g. 10-B" class="input">
                <x-field-error name="homeroom" />
            </div>
            <div>
                <label for="party_name" class="label">Group / Party name</label>
                <input id="party_name" name="party_name" type="text" value="{{ old('party_name', $candidate->party_name) }}" required maxlength="100" placeholder="e.g. Unity Party" class="input" list="party-suggestions">
                <datalist id="party-suggestions">
                    @foreach ($election->candidates()->distinct()->orderBy('party_name')->pluck('party_name') as $party)
                        <option value="{{ $party }}">
                    @endforeach
                </datalist>
                <x-field-error name="party_name" />
            </div>
            <div class="sm:col-span-2">
                <label for="position_id" class="label">Position</label>
                <select id="position_id" name="position_id" required class="input">
                    <option value="" disabled @selected(! old('position_id', $candidate->position_id))>Select a position…</option>
                    @foreach ($election->positions as $position)
                        <option value="{{ $position->id }}" @selected((int) old('position_id', $candidate->position_id) === $position->id)>{{ $position->name }}</option>
                    @endforeach
                </select>
                <x-field-error name="position_id" />
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5 sm:col-span-2">
                <a href="{{ route('admin.elections.edit', $election) }}" class="btn-secondary">Cancel</a>
                @unless ($editing)
                    <button type="submit" name="add_another" value="1" class="btn-secondary">Save &amp; add another</button>
                @endunless
                <button type="submit" class="btn-primary">{{ $editing ? 'Save changes' : 'Add candidate' }}</button>
            </div>
        </div>
    </form>
</x-layouts.admin>
