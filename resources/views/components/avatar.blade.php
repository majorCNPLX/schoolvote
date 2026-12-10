@props(['candidate', 'size' => 'size-12'])
@if ($candidate->photo_url)
    <img src="{{ $candidate->photo_url }}" alt="Photo of {{ $candidate->full_name }}"
         {{ $attributes->merge(['class' => "$size shrink-0 rounded-full object-cover ring-2 ring-white"]) }}>
@else
    <span {{ $attributes->merge(['class' => "$size shrink-0 inline-flex items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700 ring-2 ring-white"]) }}>
        {{ $candidate->initials }}
    </span>
@endif
