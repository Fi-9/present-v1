<x-filament-panels::page>
    <x-sams-card
        heading="Realtime event feed"
        description="Contoh aliran log operasional yang nanti akan diisi dari Wi-Fi validation, NFC tap, dan override guru."
    >
        @if(empty($events))
            <x-sams-empty-state
                title="Belum ada event"
                description="Sistem belum menerima data presensi saat ini."
            />
        @else
            <div class="space-y-3">
                @foreach ($events as $event)
                    <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-white/5">
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-zinc-950 dark:text-white">
                                    {{ $event['actor'] }} · {{ $event['event'] }}
                                </p>
                                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                    Sumber: {{ $event['source'] }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <x-sams-badge
                                    :value="$event['time']"
                                    tone="neutral"
                                />
                                <x-sams-badge
                                    :value="$event['status']"
                                    tone="warning"
                                />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-sams-card>
</x-filament-panels::page>
