@props([
    'title' => 'Tidak ada data',
    'description' => null,
])

<div {{ $attributes->class(['rounded-3xl border border-dashed border-slate-200 bg-slate-50/80 p-6 text-center dark:border-white/10 dark:bg-white/5']) }}>
    <p class="text-sm font-semibold text-slate-950 dark:text-white">{{ $title }}</p>

    @if($description)
        <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ $description }}</p>
    @endif
</div>
