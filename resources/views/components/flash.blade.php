@foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'status' => 'border-sky-200 bg-sky-50 text-sky-800', 'error' => 'border-rose-200 bg-rose-50 text-rose-800'] as $key => $classes)
    @if (session($key))
        <div x-data="{ show: true }" x-show="show" x-transition
             class="mb-6 flex items-start justify-between gap-4 rounded-xl border px-4 py-3 text-sm {{ $classes }}" role="alert">
            <span>{{ session($key) }}</span>
            <button type="button" @click="show = false" class="opacity-60 hover:opacity-100" aria-label="Dismiss">&times;</button>
        </div>
    @endif
@endforeach
