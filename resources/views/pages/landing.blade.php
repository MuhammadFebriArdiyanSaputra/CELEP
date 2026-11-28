@extends('layouts.app')

@section('title', 'CELEP - Platform Interaktif Belajar Pemrograman C++')

@section('content')
<div class="relative overflow-hidden">

    <!-- HERO SECTION -->
    <section class="relative pt-12 pb-20 lg:pt-20 lg:pb-32 overflow-hidden">
        {{-- Glow effect --}}
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-tr from-amber-500/15 via-yellow-500/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                
                <!-- Left Column: Copywriting -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-400/10 text-amber-300 border border-amber-400/30 shadow-sm shadow-amber-500/10">
                        <span class="flex h-2 w-2 rounded-full bg-amber-400 animate-ping"></span>
                        <span>Platform Belajar C++ Interaktif Terlengkap</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[1.15]">
                        Kuasai <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-200">C++ Modern</span> Langsung dari Browser.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Mulai dari logika dasar, manipulasi memori tingkat rendah (*pointer*), hingga *Object-Oriented Programming* (OOP) dengan kurikulum terstruktur, editor interaktif, dan sertifikasi resmi.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        @auth
                            <a href="{{ route('welcome') }}" 
                               class="w-full sm:w-auto inline-flex items-center justify-center space-x-2.5 px-8 py-4 rounded-2xl font-bold text-base text-slate-950 bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 shadow-xl shadow-amber-500/25 transition duration-300">
                                <span>Buka Silabus Belajar</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('signup') }}" 
                               class="w-full sm:w-auto inline-flex items-center justify-center space-x-2.5 px-8 py-4 rounded-2xl font-bold text-base text-slate-950 bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 shadow-xl shadow-amber-500/25 transition duration-300">
                                <span>Mulai Belajar Gratis</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @endauth
                        <a href="{{ route('premium') }}" 
                           class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-7 py-4 rounded-2xl font-bold text-base text-slate-300 bg-slate-900 hover:bg-slate-800 border border-slate-700/80 hover:text-white transition duration-200">
                            <span>Lihat Paket Premium (Rp 99rb)</span>
                        </a>
                    </div>

                    <!-- Social Proof / Highlights -->
                    <div class="pt-6 grid grid-cols-3 gap-4 border-t border-slate-800/80 max-w-lg mx-auto lg:mx-0 text-left">
                        <div>
                            <p class="text-xl sm:text-2xl font-black text-white">6 Level</p>
                            <p class="text-xs text-slate-400">Kurikulum Lengkap</p>
                        </div>
                        <div>
                            <p class="text-xl sm:text-2xl font-black text-amber-400">100%</p>
                            <p class="text-xs text-slate-400">Online Compiler</p>
                        </div>
                        <div>
                            <p class="text-xl sm:text-2xl font-black text-emerald-400">Resmi</p>
                            <p class="text-xs text-slate-400">Ber-QR Code</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Code Editor Mockup -->
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-2xl bg-slate-950/90 border border-slate-800 shadow-2xl overflow-hidden font-mono text-xs sm:text-sm">
                        <!-- macOS Window Header -->
                        <div class="px-4 py-3 bg-slate-900 border-b border-slate-800 flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="w-3 h-3 rounded-full bg-rose-500/80 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-500/80 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-500/80 inline-block"></span>
                                <span class="ml-2 text-xs font-semibold text-slate-400 font-sans">main.cpp — CELEP Online Compiler</span>
                            </div>
                            <span class="text-[10px] uppercase tracking-wider text-amber-400 font-bold px-2 py-0.5 rounded bg-amber-500/10">C++20</span>
                        </div>

                        <!-- Code Content Area -->
                        <div class="p-5 text-slate-300 space-y-1.5 overflow-x-auto leading-relaxed">
                            <p class="text-purple-400">#include &lt;iostream&gt;</p>
                            <p class="text-purple-400">#include &lt;string&gt;</p>
                            <p class="text-slate-500">// Program Pertama di CELEP</p>
                            <p><span class="text-sky-400 font-bold">int</span> <span class="text-amber-300">main</span>() {</p>
                            <p class="pl-4"><span class="text-slate-400">std::string</span> nama = <span class="text-yellow-300">"Future C++ Engineer"</span>;</p>
                            <p class="pl-4">std::cout &lt;&lt; <span class="text-yellow-300">"Selamat Datang di CELEP, "</span> &lt;&lt; nama &lt;&lt; <span class="text-yellow-300">"!\n"</span>;</p>
                            <p class="pl-4 text-emerald-400">// Kuasai memori, pointer, dan OOP!</p>
                            <p class="pl-4"><span class="text-sky-400 font-bold">return</span> <span class="text-purple-400">0</span>;</p>
                            <p>}</p>
                        </div>

                        <!-- Output Terminal Panel -->
                        <div class="p-4 bg-slate-900/90 border-t border-slate-800 space-y-1">
                            <div class="flex items-center justify-between text-[11px] text-slate-400 pb-1">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    Console Output
                                </span>
                                <span class="text-slate-500">Execution: 0.04s</span>
                            </div>
                            <p class="text-emerald-400 font-semibold text-xs">
                                Selamat Datang di CELEP, Future C++ Engineer!
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3 FITUR UNGGULAN SECTION -->
    <section class="py-16 bg-slate-950/60 border-y border-slate-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Mengapa Belajar di CELEP?</h2>
                <p class="text-sm text-slate-400">Didesain khusus untuk mahasiswa, programmer pemula, dan profesional yang ingin fondasi logika kuat.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <!-- Feature 1 -->
                <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-8 hover:border-amber-500/40 transition duration-300 shadow-xl space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-2xl">
                        💻
                    </div>
                    <h3 class="text-lg font-bold text-white">Online Compiler Terintegrasi</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Tidak perlu pusing menginstal MinGW, GCC, atau konfigurasi path sistem operasi. Tulis kode C++ dan jalankan langsung di browser Anda.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-8 hover:border-amber-500/40 transition duration-300 shadow-xl space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-400 flex items-center justify-center text-2xl">
                        🏗️
                    </div>
                    <h3 class="text-lg font-bold text-white">Studi Kasus Proyek Nyata</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Di Level 6, Anda ditantang mengimplementasikan seluruh konsep (Array, Struct, Pointer, OOP) ke dalam aplikasi Sistem Kasir fungsional.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-8 hover:border-amber-500/40 transition duration-300 shadow-xl space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-2xl">
                        📜
                    </div>
                    <h3 class="text-lg font-bold text-white">Sertifikat Resmi Ber-QR Code</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Luluskan ujian akhir dengan nilai minimal 80 dan raih sertifikat digital berstandar dengan nomor seri unik yang bisa diverifikasi secara publik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="py-16 sm:py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-r from-amber-950/40 via-slate-900 to-slate-900 border border-amber-500/30 p-8 sm:p-12 text-center space-y-6 shadow-2xl relative overflow-hidden">
                <div class="relative z-10 max-w-2xl mx-auto space-y-3">
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                        Siap Memulai Perjalanan Koding Anda?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Akses modul gratis Level 1 sampai 3 hari ini juga, dan buka seluruh fitur profesional hanya dengan sekali bayar seumur hidup.
                    </p>
                    <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                        @auth
                            <a href="{{ route('welcome') }}" class="px-8 py-3.5 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 shadow-lg shadow-amber-500/20 transition">
                                Lanjutkan Belajar &rarr;
                            </a>
                        @else
                            <a href="{{ route('signup') }}" class="px-8 py-3.5 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 shadow-lg shadow-amber-500/20 transition">
                                Daftar Gratis Sekarang &rarr;
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
