<x-filament-panels::page>
    <x-sams-card
        heading="Jadwal pelajaran dummy"
        description="Preview tabel jadwal sebelum tersambung ke tabel schedules dan subjects."
    >
        <x-sams-table-container>
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-white/10">
                <thead class="bg-slate-50 dark:bg-white/5">
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        <th class="px-4 py-3">Hari</th>
                        <th class="px-4 py-3">Jam</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Mapel</th>
                        <th class="px-4 py-3">Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white dark:divide-white/5 dark:bg-transparent">
                    @foreach($schedules as $schedule)
                        <tr class="hover:bg-slate-50 dark:hover:bg-white/5">
                            <td class="px-4 py-3 font-semibold text-slate-950 dark:text-white">{{ $schedule['day'] }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $schedule['time'] }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $schedule['class_name'] }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $schedule['subject'] }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $schedule['teacher'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-sams-table-container>
    </x-sams-card>
</x-filament-panels::page>
