@props([
    'header' => null,
])

<div {{ $attributes->class(['overflow-hidden rounded-3xl border border-slate-200 bg-white dark:border-white/10 dark:bg-white/5']) }}>
    @if($header)
        <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 dark:border-white/10 dark:bg-white/5">
            {{ $header }}
        </div>
    @endif

    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</div>
