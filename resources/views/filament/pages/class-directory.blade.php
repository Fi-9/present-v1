<x-filament-panels::page>
    <div class="grid gap-4 xl:grid-cols-2">
        @foreach ($classes as $class)
            <x-filament::section>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-lg font-semibold text-zinc-950 dark:text-white">{{ $class['name'] }}</p>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $class['students'] }} siswa</p>
                    </div>

                    <span class="rounded-full bg-sky-100 px-2.5 py-1 text-xs font-medium text-sky-700 dark:bg-sky-500/15 dark:text-sky-300">
                        Aktif
                    </span>
                </div>

                <div class="mt-4 space-y-3 text-sm">
                    <div class="rounded-2xl bg-zinc-50 p-3 dark:bg-white/5">
                        <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Wali Kelas</p>
                        <p class="mt-1 font-medium text-zinc-900 dark:text-white">{{ $class['homeroom'] }}</p>
                    </div>
                    <div class="grid gap-3 md:grid-cols-2">
                        <div class="rounded-2xl bg-zinc-50 p-3 dark:bg-white/5">
                            <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">Wi-Fi AP</p>
                            <p class="mt-1 font-medium text-zinc-900 dark:text-white">{{ $class['wifi'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-zinc-50 p-3 dark:bg-white/5">
                            <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">NFC Tag</p>
                            <p class="mt-1 font-medium text-zinc-900 dark:text-white">{{ $class['nfc'] }}</p>
                        </div>
                    </div>
                </div>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
