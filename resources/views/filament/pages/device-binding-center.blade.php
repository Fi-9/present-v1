<x-filament-panels::page>
    <x-sams-card
        heading="Permintaan binding perangkat"
        description="Data dummy untuk approval pergantian HP, reset UUID, dan pengecekan device mismatch."
    >
        <div class="grid gap-4 xl:grid-cols-3">
            @foreach($devices as $device)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-950 dark:text-white">{{ $device['name'] }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $device['role'] }}</p>
                        </div>

                        <x-sams-badge
                            :value="$device['status']"
                            :tone="$device['status'] === 'Disetujui' ? 'success' : 'warning'"
                        />
                    </div>

                    <div class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                        <p><span class="font-semibold">Device:</span> {{ $device['device'] }}</p>
                        <p><span class="font-semibold">Request:</span> {{ $device['request'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </x-sams-card>
</x-filament-panels::page>
