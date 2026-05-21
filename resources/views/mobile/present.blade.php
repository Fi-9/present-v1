<x-mobile.layout title="Presensi SAMS">
    <section 
        x-data="{
            inRadius: false,
            now: '',
            showCamera: false,
            capturing: false,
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
            }
        }"
        class="relative h-screen w-full bg-slate-100 overflow-hidden flex flex-col"
    >
        <!-- Map Background (Dummy Iframe for Prototype) -->
        <div class="absolute inset-0 z-0 pointer-events-none opacity-80 mix-blend-multiply" :class="inRadius ? 'grayscale-0' : 'grayscale'">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15830.401947262078!2d112.7275069!3d-7.3421714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fdb26a117b9b%3A0x6a10052733b1e35a!2sSurabaya%2C%20East%20Java!5e0!3m2!1sen!2sid!4v1716301234567!5m2!1sen!2sid" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            
            <!-- Map Overlay (Center Marker) -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 flex flex-col items-center pointer-events-auto cursor-pointer" @click="inRadius = !inRadius">
                <div class="relative flex items-center justify-center h-16 w-16">
                    <div class="absolute inset-0 rounded-full animate-ping opacity-50" :class="inRadius ? 'bg-emerald-500' : 'bg-rose-500'"></div>
                    <div class="relative rounded-full h-8 w-8 border-4 border-white shadow-lg" :class="inRadius ? 'bg-emerald-500' : 'bg-rose-500'"></div>
                </div>
                <div class="mt-1 bg-white/90 backdrop-blur px-3 py-1 rounded-full shadow-sm text-[10px] font-bold text-slate-700">
                    <span x-text="inRadius ? 'Dalam Radius (Klik ubah)' : 'Luar Radius (Klik ubah)'"></span>
                </div>
            </div>
        </div>

        <!-- Top Floating Status Card -->
        <div class="relative z-10 p-4">
            <div class="bg-white rounded-3xl shadow-lg p-4 flex justify-around items-center">
                <div class="flex items-center gap-3">
                    <div class="grid h-8 w-8 place-items-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Clock In</p>
                        <p class="text-sm font-black text-slate-900">--:--</p>
                    </div>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="flex items-center gap-3">
                    <div class="grid h-8 w-8 place-items-center rounded-full bg-rose-100 text-rose-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" /></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Clock Out</p>
                        <p class="text-sm font-black text-slate-900">--:--</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1"></div>

        <!-- Back Button Floating -->
        <a href="/app/student" class="absolute bottom-[280px] left-4 z-10 grid h-12 w-12 place-items-center rounded-full bg-white shadow-lg text-slate-700 hover:bg-slate-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
        </a>

        <!-- Target Button Floating -->
        <button type="button" class="absolute bottom-[280px] right-4 z-10 grid h-12 w-12 place-items-center rounded-full bg-white shadow-lg text-slate-700 hover:bg-slate-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
        </button>

        <!-- Bottom Sheet Information -->
        <div class="relative z-10 bg-white rounded-t-[2.5rem] shadow-[0_-10px_40px_-15px_rgba(0,0,0,0.1)] px-6 py-8">
            <div class="flex items-start gap-4">
                <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-slate-50 border border-slate-100 shadow-sm text-cyan-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6"><path fill-rule="evenodd" d="M3 2.25a.75.75 0 000 1.5v16.5h-.75a.75.75 0 000 1.5H15v-18a.75.75 0 000-1.5H3zM6.75 6.25a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v1.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75v-1.5zm0 3.75a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v1.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75v-1.5zm0 3.75a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v1.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75v-1.5zM16.5 6.25a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v1.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75v-1.5zm0 3.75a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v1.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75v-1.5zm0 3.75a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v1.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75v-1.5z" clip-rule="evenodd" /></svg>
                </div>
                <div>
                    <h3 class="text-sm font-black tracking-wide text-slate-900 uppercase">SMK Mustaqbal</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500 font-medium">Jl. Pendidikan No. 1, Lingkungan Sekolah, Kota Dummy, Jawa Timur 60123, Indonesia</p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
                <p class="text-[13px] font-black" :class="inRadius ? 'text-emerald-600' : 'text-rose-600'" x-text="inRadius ? 'Anda berada di area presensi' : 'Anda berada di luar lokasi presensi'"></p>
                <div class="flex items-center gap-1.5 text-slate-700">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd" /></svg>
                    <span class="text-[13px] font-black" x-text="now"></span>
                </div>
            </div>

            <div class="mt-5 flex gap-3">
                <button 
                    type="button" 
                    :disabled="!inRadius"
                    @click="showCamera = true"
                    class="flex-1 rounded-2xl py-4 text-sm font-black transition-all duration-300"
                    :class="inRadius ? 'bg-cyan-400 text-white shadow-lg shadow-cyan-200 hover:bg-cyan-500' : 'bg-slate-100 text-slate-400 shadow-none cursor-not-allowed'"
                >
                    REQUEST CLOCK IN
                </button>
                <button type="button" class="grid h-[52px] w-[52px] place-items-center rounded-2xl bg-white border-2 border-slate-100 text-slate-600 shadow-sm transition hover:bg-slate-50">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                </button>
            </div>
        </div>

        <!-- Camera Selfie Simulation Overlay -->
        <div 
            x-show="showCamera" 
            x-transition.opacity.duration.300ms
            class="fixed inset-0 z-50 bg-black flex flex-col"
            style="display: none;"
        >
            <!-- Camera Header -->
            <div class="px-4 py-6 flex items-center justify-between text-white bg-gradient-to-b from-black/80 to-transparent">
                <button type="button" @click="showCamera = false" class="p-2 rounded-full hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
                <span class="text-sm font-medium tracking-widest">AMBIL FOTO</span>
                <div class="w-10"></div> <!-- Spacer -->
            </div>

            <!-- Viewfinder Area -->
            <div class="flex-1 relative flex items-center justify-center overflow-hidden bg-slate-800">
                <!-- Dummy user silhouette or placeholder -->
                <div class="absolute inset-0 opacity-30 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-48 h-48 text-white"><path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" /></svg>
                </div>

                <!-- Frame -->
                <div class="relative w-64 h-80 border-2 border-white/20 rounded-3xl overflow-hidden shadow-[0_0_0_9999px_rgba(0,0,0,0.5)]">
                    <div class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-cyan-400 rounded-tl-3xl"></div>
                    <div class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-cyan-400 rounded-tr-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-cyan-400 rounded-bl-3xl"></div>
                    <div class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-cyan-400 rounded-br-3xl"></div>
                </div>

                <!-- Flash effect -->
                <div x-show="capturing" x-transition.opacity.duration.100ms class="absolute inset-0 bg-white z-10" style="display: none;"></div>
            </div>

            <!-- Camera Controls -->
            <div class="h-40 bg-black flex items-center justify-center pb-6">
                <!-- Capture Button -->
                <button 
                    type="button" 
                    @click="
                        capturing = true; 
                        setTimeout(() => { 
                            capturing = false; 
                            setTimeout(() => {
                                showCamera = false;
                                window.location.href = '/app/student';
                            }, 500);
                        }, 150);
                    "
                    class="h-20 w-20 rounded-full border-4 border-white/20 p-1 flex items-center justify-center transition-transform active:scale-95"
                >
                    <div class="h-full w-full bg-white rounded-full"></div>
                </button>
            </div>
        </div>
    </section>
</x-mobile.layout>
