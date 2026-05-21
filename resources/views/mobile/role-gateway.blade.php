@php
    $toneClasses = [
        'cyan' => 'bg-cyan-100 text-cyan-800',
        'emerald' => 'bg-emerald-100 text-emerald-800',
        'sky' => 'bg-sky-100 text-sky-800',
        'rose' => 'bg-rose-100 text-rose-800',
        'amber' => 'bg-amber-100 text-amber-800',
    ];

    $iconComponents = [
        'building-library' => 'heroicon-o-building-library',
        'user-group' => 'heroicon-o-user-group',
        'heart' => 'heroicon-o-heart',
        'academic-cap' => 'heroicon-o-academic-cap',
        'briefcase' => 'heroicon-o-briefcase',
    ];
@endphp

<x-mobile.layout title="SAMS Role Gateway">
    <section class="relative min-h-screen px-6 pb-8 pt-16">
        <div class="absolute right-[-64px] top-[-76px] h-44 w-44 rounded-full bg-cyan-300"></div>
        <div class="absolute right-[-34px] top-[-36px] h-28 w-28 rounded-full bg-sky-400/70"></div>
        <div class="absolute bottom-[-78px] left-[-70px] h-44 w-44 rounded-full bg-rose-300"></div>
        <div class="absolute bottom-[-52px] left-[-28px] h-28 w-28 rounded-full bg-orange-300/80"></div>

        <div class="relative">
            <div class="flex items-center gap-2">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-cyan-500 text-lg font-black text-white">S</div>
                <div>
                    <p class="text-lg font-black leading-5 text-slate-900">SAMS</p>
                    <p class="text-xs font-semibold text-slate-400">School Attendance</p>
                </div>
            </div>

            <div class="mt-10">
                <h1 class="text-3xl font-black tracking-normal text-slate-900">Ayo Mulai!</h1>
                <p class="mt-4 text-sm leading-6 text-slate-500">Pilih akses preview sesuai role kamu.</p>
            </div>

            <div class="mt-6 space-y-4">
                @foreach($roles as $role)
                    @php($icon = $iconComponents[$role['icon']] ?? 'heroicon-o-squares-2x2')
                    <a
                        href="{{ $role['href'] }}"
                        class="group flex min-h-20 items-center justify-between rounded-3xl px-5 py-4 shadow-lg shadow-slate-200/80 transition hover:-translate-y-0.5 {{ $toneClasses[$role['tone']] ?? $toneClasses['cyan'] }}"
                    >
                        <div>
                            <p class="text-lg font-black">{{ $role['label'] }}</p>
                            <p class="mt-1 text-xs font-medium opacity-70">{{ $role['description'] }}</p>
                        </div>

                        <div class="grid h-14 w-14 place-items-center rounded-2xl bg-white/70 text-slate-700">
                            <x-dynamic-component :component="$icon" class="h-8 w-8" />
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8 grid grid-cols-2 gap-3">
                <a href="/app/student" class="rounded-2xl bg-white px-4 py-4 text-sm font-bold text-rose-600 shadow-lg shadow-slate-200/70">
                    Butuh Bantuan?
                </a>
                <a href="/admin" class="rounded-2xl bg-white px-4 py-4 text-sm font-bold text-slate-700 shadow-lg shadow-slate-200/70">
                    Masuk Admin
                </a>
            </div>
        </div>

        <footer class="relative mt-20 text-center text-sm font-medium text-slate-500">
            Prototype v0.2.0
        </footer>
    </section>
</x-mobile.layout>
