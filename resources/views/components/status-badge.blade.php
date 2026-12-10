@props(['status'])
@if ($status === 'active')
    <span {{ $attributes->merge(['class' => 'badge bg-emerald-100 text-emerald-700']) }}>
        <span class="size-1.5 animate-pulse rounded-full bg-emerald-500"></span> Active
    </span>
@else
    <span {{ $attributes->merge(['class' => 'badge bg-slate-200 text-slate-700']) }}>
        <span class="size-1.5 rounded-full bg-slate-500"></span> Completed
    </span>
@endif
