<x-filament-panels::page>
    <div class="grid gap-4 xl:grid-cols-2">
        @foreach ($teachers as $teacher)
            <x-filament::section>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-base font-semibold text-zinc-950 dark:text-white">{{ $teacher['name'] }}</p>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $teacher['nip'] }}</p>
                    </div>

                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                        {{ $teacher['status'] }}
                    </span>
                </div>

                <div class="mt-4 grid gap-3 text-sm md:grid-cols-2">
                    <div class="rounded-2xl bg-zinc-50 p-3 dark:bg-white/5">
                        <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Mapel</p>
                        <p class="mt-1 font-medium text-zinc-900 dark:text-white">{{ $teacher['subject'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-zinc-50 p-3 dark:bg-white/5">
                        <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Wali Kelas</p>
                        <p class="mt-1 font-medium text-zinc-900 dark:text-white">{{ $teacher['homeroom'] }}</p>
                    </div>
                </div>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
