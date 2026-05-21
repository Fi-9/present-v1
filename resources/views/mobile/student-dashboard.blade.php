@php
    $profile = $dashboard['profile'];
    $clock = $dashboard['clock'];
    $banner = $dashboard['banner'];
@endphp

<x-mobile.layout title="Dashboard Siswa SAMS">
    <section
        x-data="{
            showClockModal: false,
            inRadius: false,
            now: '',
            init() {
                const tick = () => {
                    this.now = new Intl.DateTimeFormat('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                    }).format(new Date());
                };

                tick();
                setInterval(tick, 1000);
            },
        }"
        class="min-h-screen bg-white pb-24"
    >
        <header class="relative overflow-hidden rounded-b-[2rem] bg-gradient-to-br from-cyan-500 via-sky-500 to-rose-500 px-5 pb-12 pt-10 text-white">
            <div class="absolute left-[-80px] top-[-90px] h-48 w-48 rounded-full bg-white/10"></div>
            <div class="absolute right-[-60px] top-10 h-44 w-44 rounded-full bg-white/10"></div>

            <div class="relative flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="grid h-9 w-9 place-items-center rounded-xl bg-white text-lg font-black text-cyan-600">S</div>
                    <p class="text-lg font-black">SAMS</p>
                </div>

                <div class="flex items-center gap-3">
                    <x-heroicon-o-bell class="h-6 w-6" />
                    <x-heroicon-o-cog-6-tooth class="h-6 w-6" />
                </div>
            </div>

            <div class="relative mt-8 flex items-center gap-4">
                <div class="grid h-16 w-16 place-items-center rounded-full bg-white/85 text-2xl font-black text-slate-300">
                    {{ mb_substr($profile['name'], 0, 1) }}
                </div>
                <div>
                    <p class="text-lg font-medium text-white/80">Hai siswa,</p>
                    <h1 class="text-2xl font-black leading-7">{{ $profile['name'] }}</h1>
                    <p class="mt-1 text-sm font-semibold text-white/80">{{ $profile['class_name'] }} · {{ $profile['nisn'] }}</p>
                </div>
            </div>

            <div class="relative mt-5 flex flex-wrap items-center justify-between gap-3">
                <x-sams-badge :value="$profile['device_status']" tone="success" class="bg-white/90 text-emerald-700" />
                <p class="text-sm font-bold">{{ $clock['date'] }}</p>
            </div>
        </header>

        <div class="-mt-8 px-5">
            <x-sams-card class="relative border-0 bg-white shadow-xl shadow-slate-200">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Jam realtime</p>
                        <p class="mt-1 text-3xl font-black text-slate-950" x-text="now">--:--:--</p>
                        
                        <button 
                            type="button"
                            @click="inRadius = !inRadius"
                            class="mt-2 flex items-center gap-1 rounded-lg px-2 py-1 text-xs font-semibold transition-colors"
                            :class="inRadius ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'"
                        >
                            <svg x-show="inRadius" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" /></svg>
                            <svg x-show="!inRadius" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M10 1a.75.75 0 01.75.75v6.5a.75.75 0 01-1.5 0v-6.5A.75.75 0 0110 1zM5.05 3.05a.75.75 0 011.06 0 7.966 7.966 0 00-2.316 2.316.75.75 0 11-1.288-.732A9.466 9.466 0 015.05 3.05zM14.95 3.05a.75.75 0 010 1.06 7.966 7.966 0 00-2.316-2.316.75.75 0 111.288-.732A9.466 9.466 0 0114.95 3.05z" clip-rule="evenodd" /><path d="M10 10a2.25 2.25 0 100 4.5 2.25 2.25 0 000-4.5z" /><path fill-rule="evenodd" d="M10 19c-3.492 0-5.988-1.698-7.584-3.355A13.731 13.731 0 01.65 13.372a.75.75 0 011.36-.662c.48.986 1.134 1.884 1.935 2.684C5.302 16.988 7 17.5 10 17.5c3 0 4.698-.512 6.055-1.935.8-.8 1.455-1.698 1.935-2.684a.75.75 0 011.36.662 13.73 13.73 0 01-1.766 2.273C15.988 17.302 13.492 19 10 19z" clip-rule="evenodd" /></svg>
                            <span x-text="inRadius ? '{{ $clock['location'] }} (Radius 15m)' : 'Luar Radius (± 1.2km)'"></span>
                        </button>
                    </div>
                    <x-sams-badge :value="$profile['attendance_status']" tone="warning" />
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button
                        type="button"
                        x-on:click="showClockModal = true"
                        class="rounded-2xl px-4 py-3 text-sm font-black text-white shadow-lg transition-colors"
                        :class="inRadius ? 'bg-emerald-500 shadow-emerald-200' : 'bg-slate-300 shadow-slate-200'"
                    >
                        Clock In
                    </button>
                    <button
                        type="button"
                        class="rounded-2xl bg-rose-500 px-4 py-3 text-sm font-black text-white shadow-lg shadow-rose-200"
                    >
                        Clock Out
                    </button>
                </div>
            </x-sams-card>
        </div>

        <div class="mt-5 px-5">
            <div class="rounded-3xl bg-cyan-50 p-4 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="grid h-20 w-20 shrink-0 place-items-center rounded-3xl bg-white text-cyan-600">
                        <x-heroicon-o-play-circle class="h-10 w-10" />
                    </div>
                    <div>
                        <h2 class="text-base font-black text-slate-900">{{ $banner['title'] }}</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">{{ $banner['subtitle'] }}</p>
                        <button class="mt-3 rounded-full bg-cyan-500 px-4 py-2 text-xs font-black text-white">{{ $banner['action'] }}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 px-5">
            <div class="grid grid-cols-4 gap-4">
                @foreach($dashboard['menus'] as $menu)
                    @php($icon = 'heroicon-o-' . $menu['icon'])
                    <button type="button" class="relative flex flex-col items-center gap-2 rounded-2xl bg-white py-3 text-center shadow-sm shadow-slate-200">
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-cyan-50 text-cyan-600">
                            <x-dynamic-component :component="$icon" class="h-6 w-6" />
                        </span>
                        <span class="text-xs font-bold leading-4 text-slate-700">{{ $menu['label'] }}</span>
                        @if($menu['locked'])
                            <span class="absolute right-2 top-2 grid h-4 w-4 place-items-center rounded-full bg-slate-900 text-[9px] font-black text-white">L</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-6 px-5">
            <x-sams-card heading="Jadwal hari ini" description="Preview timeline mapel siswa.">
                <div class="space-y-3">
                    @foreach($dashboard['schedule'] as $schedule)
                        <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                            <div class="w-12 text-sm font-black text-cyan-600">{{ $schedule['time'] }}</div>
                            <div class="flex-1">
                                <p class="text-sm font-black text-slate-900">{{ $schedule['subject'] }}</p>
                                <p class="text-xs text-slate-500">{{ $schedule['teacher'] }}</p>
                            </div>
                            <x-sams-badge :value="$schedule['status']" tone="neutral" />
                        </div>
                    @endforeach
                </div>
            </x-sams-card>
        </div>

        <div class="mt-5 px-5">
            <x-sams-card heading="Aktivitas presensi" description="Dummy event untuk validasi flow presensi.">
                <div class="space-y-3">
                    @foreach($dashboard['history'] as $event)
                        <div class="flex gap-3">
                            <div class="w-12 text-xs font-black text-slate-400">{{ $event['time'] }}</div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $event['label'] }}</p>
                                <p class="text-xs leading-5 text-slate-500">{{ $event['detail'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-sams-card>
        </div>

        <nav class="fixed bottom-0 left-1/2 z-20 grid w-full max-w-[450px] -translate-x-1/2 grid-cols-5 border-t border-slate-200 bg-white/95 px-4 py-3 text-xs font-bold text-slate-400 backdrop-blur">
            <a href="/app/student" class="flex flex-col items-center gap-1 text-rose-500"><x-heroicon-o-home class="h-6 w-6" />Beranda</a>
            <a href="/app/student" class="flex flex-col items-center gap-1"><x-heroicon-o-play-circle class="h-6 w-6" />Materi</a>
            <a href="/app" class="flex flex-col items-center gap-1"><x-heroicon-o-squares-2x2 class="h-6 w-6" />Semua</a>
            <a href="/app/student" class="flex flex-col items-center gap-1"><x-heroicon-o-chat-bubble-left-right class="h-6 w-6" />Pesan</a>
            <a href="/app/student" class="flex flex-col items-center gap-1"><x-heroicon-o-user-circle class="h-6 w-6" />Profil</a>
        </nav>

        <div
            x-cloak
            x-show="showClockModal"
            x-transition.opacity
            class="fixed inset-0 z-30 grid place-items-end bg-slate-950/45 px-4 pb-4"
        >
            <div
                x-show="showClockModal"
                x-transition
                x-on:click.outside="showClockModal = false"
                class="w-full max-w-[418px] rounded-3xl bg-white p-5 shadow-2xl"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-black text-slate-950">Pilih tipe hadir</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Dummy modal untuk validasi alur clock-in mobile.</p>
                    </div>
                    <button type="button" x-on:click="showClockModal = false" class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" /></svg>
                    </button>
                </div>

                <div class="mt-5 space-y-3">
                    <button 
                        :disabled="!inRadius"
                        @click="if(inRadius) window.location.href = '/app/student/present'"
                        class="w-full rounded-2xl p-4 text-left transition-colors block"
                        :class="inRadius ? 'bg-emerald-50 hover:bg-emerald-100' : 'bg-slate-50 opacity-60 cursor-not-allowed'"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-black" :class="inRadius ? 'text-emerald-700' : 'text-slate-600'">Present at School</p>
                                <p class="mt-1 text-sm text-slate-500" x-text="inRadius ? 'GPS berada dalam radius sekolah.' : 'Terkunci. Kamu berada di luar radius.'"></p>
                            </div>
                            <div x-show="!inRadius" class="grid h-8 w-8 place-items-center rounded-full bg-slate-200 text-slate-500">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" /></svg>
                            </div>
                            <div x-show="inRadius" class="grid h-8 w-8 place-items-center rounded-full bg-emerald-200 text-emerald-700">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                            </div>
                        </div>
                    </button>
                    <button class="w-full rounded-2xl bg-cyan-50 p-4 text-left hover:bg-cyan-100 transition-colors">
                        <p class="font-black text-cyan-700">SFH / Tugas luar</p>
                        <p class="mt-1 text-sm text-slate-500">Butuh unggah bukti kegiatan.</p>
                    </button>
                    <button class="w-full rounded-2xl bg-rose-50 p-4 text-left hover:bg-rose-100 transition-colors">
                        <p class="font-black text-rose-700">Sakit / Izin</p>
                        <p class="mt-1 text-sm text-slate-500">Siapkan surat dokter atau izin orang tua.</p>
                    </button>
                </div>
            </div>
        </div>
    </section>
</x-mobile.layout>
