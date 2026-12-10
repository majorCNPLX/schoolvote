@props(['title' => null])
<x-layouts.base :title="$title">
    <div class="flex min-h-full flex-col items-center justify-center bg-gradient-to-br from-indigo-600 via-indigo-500 to-sky-500 px-4 py-12">
        <a href="{{ route('home') }}" class="mb-8 rounded-2xl bg-white/95 px-4 py-2 shadow-lg"><x-logo class="text-lg" /></a>
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </div>
</x-layouts.base>
