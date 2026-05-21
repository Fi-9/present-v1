<x-filament-panels::page>
    <x-sams-card
        heading="Ringkasan siswa"
        description="Dummy directory untuk menguji ritme tampilan tabel admin sebelum resource CRUD final dibuat."
    >
        <x-sams-table-container>
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-white/10">
                <thead class="bg-zinc-50 dark:bg-white/5">
                    <tr class="text-left text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">NISN</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Kehadiran</th>
                        <th class="px-4 py-3">Device</th>
                        <th class="px-4 py-3">Wali</th>
                    </tr>
                </thead>

                @if(empty($students))
                    <tbody class="bg-white dark:bg-transparent">
                        <tr>
                            <td colspan="6" class="px-4 py-10">
                                <x-sams-empty-state
                                    title="Tidak ada siswa"
                                    description="Belum ada data siswa yang ditampilkan."
                                />
                            </td>
                        </tr>
                    </tbody>
                @else
                    <tbody class="divide-y divide-zinc-100 bg-white dark:divide-white/5 dark:bg-transparent">
                        @foreach ($students as $student)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-white/5">
                                <td class="px-4 py-3 font-medium text-zinc-950 dark:text-white">{{ $student['name'] }}</td>
                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $student['nisn'] }}</td>
                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $student['class_name'] }}</td>
                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $student['attendance'] }}%</td>
                                <td class="px-4 py-3">
                                    <x-sams-badge
                                        :value="$student['device']"
                                        tone="warning"
                                    />
                                </td>
                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $student['guardian'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @endif
            </table>
        </x-sams-table-container>
    </x-sams-card>
</x-filament-panels::page>
