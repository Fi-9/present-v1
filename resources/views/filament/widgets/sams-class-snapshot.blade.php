<x-filament-widgets::widget>
    <x-filament::section
        heading="Snapshot kelas aktif"
        description="Simulasi kelas yang sedang berlangsung untuk membantu validasi layout dashboard."
    >
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($classes as $class)
                <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-white/5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-zinc-950 dark:text-white">{{ $class['class_name'] }}</p>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $class['homeroom_teacher'] }}</p>
                        </div>

                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">
                            {{ $class['room_status'] }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-2 text-sm text-zinc-600 dark:text-zinc-300">
                        <div class="flex items-center justify-between gap-2">
                            <span>Mata pelajaran aktif</span>
                            <span class="font-medium text-zinc-900 dark:text-white">{{ $class['active_subject'] }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <span>Kehadiran</span>
                            <span class="font-medium text-zinc-900 dark:text-white">
                                {{ $class['present_count'] }}/{{ $class['student_count'] }} siswa
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
