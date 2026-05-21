<x-filament-widgets::widget>
    <div class="grid gap-4 xl:grid-cols-[1.15fr_0.85fr]">
        <x-sams-card
            heading="Pusat perhatian admin"
            description="Titik-titik yang paling butuh tindakan cepat dari operator sekolah."
        >
            @if(empty($alerts))
                <x-sams-empty-state
                    title="Tidak ada alert"
                    description="Tidak ada kebutuhan override atau validasi perangkat saat ini."
                />
            @else
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach ($alerts as $alert)
                        <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-white/5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">
                                    {{ $alert['label'] }}
                                </p>

                                <x-sams-badge
                                    :value="$alert['value']"
                                    :tone="$alert['tone']"
                                />
                            </div>

                            <p class="mt-3 text-2xl font-semibold text-zinc-950 dark:text-white">
                                {{ $alert['value'] }}
                            </p>

                            <p class="mt-2 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                                {{ $alert['detail'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-sams-card>

        <x-sams-card
            heading="Jadwal aktif berikutnya"
            description="Dummy timeline untuk memvalidasi pola informasi per slot belajar."
        >
            @if(empty($schedules))
                <x-sams-empty-state
                    title="Jadwal belum tersedia"
                    description="Belum ada jadwal aktif yang ditampilkan."
                />
            @else
                <div class="space-y-3">
                    @foreach ($schedules as $schedule)
                        <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-white/5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-zinc-950 dark:text-white">
                                        {{ $schedule['subject'] }} · {{ $schedule['class_name'] }}
                                    </p>
                                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $schedule['teacher'] }}
                                    </p>
                                </div>

                                <x-sams-badge
                                    :value="$schedule['time']"
                                    tone="neutral"
                                    class="bg-zinc-100 text-zinc-700 dark:bg-white/10 dark:text-zinc-200"
                                />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-sams-card>
    </div>
</x-filament-widgets::widget>
