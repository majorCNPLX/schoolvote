<div>
    <label for="title" class="label">Election title</label>
    <input id="title" name="title" type="text" value="{{ old('title', $election->title) }}" required maxlength="255"
           placeholder="e.g. Student Council Elections 2026" class="input">
    <x-field-error name="title" />
</div>
<div>
    <label for="description" class="label">Description <span class="font-normal text-slate-400">(optional)</span></label>
    <textarea id="description" name="description" rows="3" class="input" maxlength="2000"
              placeholder="Shown to voters above the ballot.">{{ old('description', $election->description) }}</textarea>
    <x-field-error name="description" />
</div>
<fieldset>
    <legend class="label">Status</legend>
    <div class="grid gap-3 sm:grid-cols-2">
        @foreach (['active' => ['Active', 'Open — students can vote now.'], 'completed' => ['Completed', 'Closed — results are final.']] as $value => [$label, $help])
            <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-4 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 has-[:checked]:ring-1 has-[:checked]:ring-indigo-500">
                <input type="radio" name="status" value="{{ $value }}" class="mt-1 text-indigo-600" @checked(old('status', $election->status) === $value)>
                <span>
                    <span class="block text-sm font-semibold text-slate-900">{{ $label }}</span>
                    <span class="block text-xs text-slate-500">{{ $help }}</span>
                </span>
            </label>
        @endforeach
    </div>
    <x-field-error name="status" />
</fieldset>
