@props([
    'heading' => null,
    'description' => null,
])

<section {{ $attributes->class(['rounded-3xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/70 dark:border-white/10 dark:bg-white/5 dark:shadow-none']) }}>
    @if($heading || $description)
        <div class="mb-4">
            @if($heading)
                <h2 class="text-base font-semibold text-slate-950 dark:text-white">{{ $heading }}</h2>
            @endif

            @if($description)
                <p class="mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{ $slot }}
</section>
