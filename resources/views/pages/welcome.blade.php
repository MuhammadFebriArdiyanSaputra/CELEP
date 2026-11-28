@extends('layouts.app')

@section('title', 'Silabus Kursus C++ - CELEP Platform')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- WELCOME HERO BANNER -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-slate-950 border border-slate-800 shadow-2xl p-6 sm:p-10 mb-10">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-400/10 text-amber-400 border border-amber-400/30">
                    <span>🚀</span>
                    <span>Roadmap Belajar C++ Interaktif</span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                    @auth
                        Halo, {{ Auth::user()->first_name ?? Auth::user()->name }}! Siap Belajar Hari Ini?
                    @else
                        Kuasai Pemrograman C++ Modern dari Dasar hingga Mahir
                    @endauth
                </h1>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                    Pelajari sintaks, algoritma, memori tingkat rendah, hingga pemrograman berorientasi objek (OOP) C++ dengan editor interaktif dan sertifikasi berstandar.
                </p>
            </div>

            @auth
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <a href="{{ route('profile') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-5 py-3 rounded-xl font-bold text-sm bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Dashboard Siswa</span>
                </a>
                <a href="{{ route('materi.1.1') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-lg shadow-amber-500/20 transition">
                    <span>Mulai Level 1 &rarr;</span>
                </a>
            </div>
            @else
            <div class="flex items-center gap-3">
                <a href="{{ route('signup') }}" 
                   class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-lg shadow-amber-500/20 transition">
                    <span>Daftar Gratis Sekarang</span>
                </a>
            </div>
            @endauth
        </div>
    </div>

    <!-- SILABUS KURIKULUM GRID -->
    <div class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-slate-800">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-white">Silabus & Materi Kursus</h2>
                <p class="text-xs sm:text-sm text-slate-400">Total 6 Level Pembelajaran Terstruktur</p>
            </div>
            <div class="flex items-center space-x-3 text-xs">
                <span class="flex items-center gap-1.5 text-slate-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-700"></span> Level 1-3 Gratis
                </span>
                <span class="flex items-center gap-1.5 text-amber-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Level 4-6 PRO
                </span>
            </div>
        </div>

        @auth
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- LEVEL 1 -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 hover:border-slate-700 transition shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300 border border-slate-700">
                            LEVEL 1
                        </span>
                        <span class="text-xs font-semibold {{ ($progress[1]['read'] ?? 0) >= ($progress[1]['total'] ?? 4) ? 'text-emerald-400' : 'text-amber-400' }}">
                            {{ ($progress[1]['read'] ?? 0) >= ($progress[1]['total'] ?? 4) ? '✓ Selesai' : ($progress[1]['read'] ?? 0).'/'.($progress[1]['total'] ?? 4).' Sub-bab' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Pengenalan Dasar C++</h3>
                    <p class="text-xs text-slate-400 mb-4">Mengenal sejarah, compiler, setup IDE, dan struktur syntax dasar.</p>
                    
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('materi.1.1') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>1.1 Apa Itu C++?</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.1.2') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>1.2 Tools & Instalasi IDE</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.1.3') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>1.3 Struktur Program C++</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.1.4') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>1.4 Program Kalkulator Pertama</span> <span class="text-amber-400">&rarr;</span></a></li>
                    </ul>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-800/80">
                    <a href="{{ route('materi.1.latihan') }}" class="w-full flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 transition">
                        Kuis Latihan Level 1 &rarr;
                    </a>
                </div>
            </div>

            <!-- LEVEL 2 -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 hover:border-slate-700 transition shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300 border border-slate-700">
                            LEVEL 2
                        </span>
                        <span class="text-xs font-semibold {{ ($progress[2]['read'] ?? 0) >= ($progress[2]['total'] ?? 5) ? 'text-emerald-400' : 'text-amber-400' }}">
                            {{ ($progress[2]['read'] ?? 0) >= ($progress[2]['total'] ?? 5) ? '✓ Selesai' : ($progress[2]['read'] ?? 0).'/'.($progress[2]['total'] ?? 5).' Sub-bab' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Dasar Pemrograman</h3>
                    <p class="text-xs text-slate-400 mb-4">Tipe data, variabel, operator, percabangan if-else, dan looping.</p>
                    
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('materi.2.1') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>2.1 Variabel & Tipe Data</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.2.2') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>2.2 Input & Output (Cin, Cout)</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.2.3') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>2.3 Operator Logika & Aritmatika</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.2.4') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>2.4 Percabangan (If-Else, Switch)</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.2.5') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>2.5 Perulangan (For, While)</span> <span class="text-amber-400">&rarr;</span></a></li>
                    </ul>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-800/80">
                    <a href="{{ route('materi.2.latihan') }}" class="w-full flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 transition">
                        Kuis Latihan Level 2 &rarr;
                    </a>
                </div>
            </div>

            <!-- LEVEL 3 -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 hover:border-slate-700 transition shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300 border border-slate-700">
                            LEVEL 3
                        </span>
                        <span class="text-xs font-semibold {{ ($progress[3]['read'] ?? 0) >= ($progress[3]['total'] ?? 3) ? 'text-emerald-400' : 'text-amber-400' }}">
                            {{ ($progress[3]['read'] ?? 0) >= ($progress[3]['total'] ?? 3) ? '✓ Selesai' : ($progress[3]['read'] ?? 0).'/'.($progress[3]['total'] ?? 3).' Sub-bab' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Struktur Data Dasar</h3>
                    <p class="text-xs text-slate-400 mb-4">Pengorganisasian data larik, teks string, serta fungsi modular & rekursi.</p>
                    
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('materi.3.1') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>3.1 Array 1D & 2D</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.3.2') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>3.2 Operasi String C++</span> <span class="text-amber-400">&rarr;</span></a></li>
                        <li><a href="{{ route('materi.3.3') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60 hover:bg-slate-800"><span>3.3 Fungsi & Rekursi</span> <span class="text-amber-400">&rarr;</span></a></li>
                    </ul>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-800/80">
                    <a href="{{ route('materi.3.latihan') }}" class="w-full flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 transition">
                        Kuis Latihan Level 3 &rarr;
                    </a>
                </div>
            </div>

            <!-- LEVEL 4 (PRO) -->
            <div class="bg-slate-900/90 border {{ Auth::user()->isPremium ? 'border-amber-500/30' : 'border-slate-800' }} rounded-3xl p-6 shadow-xl flex flex-col justify-between relative overflow-hidden">
                @if(!Auth::user()->isPremium)
                <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px] z-10 flex flex-col items-center justify-center p-6 text-center">
                    <span class="text-2xl mb-2">🔒</span>
                    <h4 class="text-base font-bold text-white mb-1">Level 4: Konsep Lanjut</h4>
                    <p class="text-xs text-slate-400 mb-4 max-w-xs">Pointer, Struct, File Handling & Manajemen Memori Dinamis.</p>
                    <a href="{{ route('premium') }}" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:opacity-90 transition shadow-md shadow-amber-500/20">
                        Buka Akses Pro (Rp 99rb)
                    </a>
                </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                            LEVEL 4 · PRO
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Konsep Lanjutan & Memori</h3>
                    <p class="text-xs text-slate-400 mb-4">Pointer tingkat rendah, alokasi memori dinamis, dan file stream I/O.</p>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('materi.4.1') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>4.1 Konsep Pointer C++</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.4.2') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>4.2 Struct & Union</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.4.3') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>4.3 File Handling Stream</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.4.4') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>4.4 Dynamic Memory (New/Delete)</span> &rarr;</a></li>
                    </ul>
                </div>
                @if(Auth::user()->isPremium)
                <div class="pt-4 mt-4 border-t border-slate-800/80">
                    <a href="{{ route('materi.4.latihan') }}" class="w-full flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 transition">
                        Kuis Latihan Level 4 &rarr;
                    </a>
                </div>
                @endif
            </div>

            <!-- LEVEL 5 (PRO) -->
            <div class="bg-slate-900/90 border {{ Auth::user()->isPremium ? 'border-amber-500/30' : 'border-slate-800' }} rounded-3xl p-6 shadow-xl flex flex-col justify-between relative overflow-hidden">
                @if(!Auth::user()->isPremium)
                <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px] z-10 flex flex-col items-center justify-center p-6 text-center">
                    <span class="text-2xl mb-2">🔒</span>
                    <h4 class="text-base font-bold text-white mb-1">Level 5: Pemrograman OOP</h4>
                    <p class="text-xs text-slate-400 mb-4 max-w-xs">Class, Object, Inheritance, Polymorphism & Encapsulation.</p>
                    <a href="{{ route('premium') }}" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:opacity-90 transition shadow-md shadow-amber-500/20">
                        Buka Akses Pro (Rp 99rb)
                    </a>
                </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                            LEVEL 5 · PRO
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Object-Oriented Programming</h3>
                    <p class="text-xs text-slate-400 mb-4">Pilar utama OOP C++ untuk arsitektur software profesional.</p>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('materi.5.1') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>5.1 Class & Object</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.5.2') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>5.2 Constructor & Destructor</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.5.3') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>5.3 Inheritance (Pewarisan)</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.5.4') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>5.4 Polymorphism & Overloading</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.5.5') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>5.5 Encapsulation</span> &rarr;</a></li>
                    </ul>
                </div>
                @if(Auth::user()->isPremium)
                <div class="pt-4 mt-4 border-t border-slate-800/80">
                    <a href="{{ route('materi.5.latihan') }}" class="w-full flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 transition">
                        Kuis Latihan Level 5 &rarr;
                    </a>
                </div>
                @endif
            </div>

            <!-- LEVEL 6 (PRO) & UJIAN AKHIR -->
            <div class="bg-gradient-to-br from-slate-900 to-amber-950/30 border {{ Auth::user()->isPremium ? 'border-amber-400/50' : 'border-slate-800' }} rounded-3xl p-6 shadow-xl flex flex-col justify-between relative overflow-hidden">
                @if(!Auth::user()->isPremium)
                <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px] z-10 flex flex-col items-center justify-center p-6 text-center">
                    <span class="text-2xl mb-2">🎓</span>
                    <h4 class="text-base font-bold text-white mb-1">Level 6 & Sertifikasi</h4>
                    <p class="text-xs text-slate-400 mb-4 max-w-xs">Proyek Sistem Kasir Nyata & Ujian Akhir Bersertifikat Resmi.</p>
                    <a href="{{ route('premium') }}" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:opacity-90 transition shadow-md shadow-amber-500/20">
                        Buka Akses Pro (Rp 99rb)
                    </a>
                </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-950">
                            LEVEL 6 · FINAL
                        </span>
                        <span class="text-xs text-amber-400 font-bold">SERTIFIKASI</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Proyek Nyata & Ujian Kelulusan</h3>
                    <p class="text-xs text-slate-400 mb-4">Implementasi kode sistem kasir terintegrasi dan tes sertifikasi.</p>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('materi.6.1') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>6.1 Proyek Kasir C++</span> &rarr;</a></li>
                        <li><a href="{{ route('materi.6.latihan') }}" class="hover:text-amber-400 transition flex items-center justify-between p-2 rounded-lg bg-slate-950/60"><span>6.2 Latihan Review Proyek</span> &rarr;</a></li>
                    </ul>
                </div>
                @if(Auth::user()->isPremium)
                <div class="pt-4 mt-4 border-t border-slate-800/80">
                    <a href="{{ route('materi.ujianAkhir') }}" class="w-full flex items-center justify-center space-x-1.5 px-4 py-2.5 rounded-xl text-xs font-black bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-lg shadow-amber-500/25 transition">
                        <span>🎓 Mulai Ujian Akhir Kelulusan &rarr;</span>
                    </a>
                </div>
                @endif
            </div>

        </div>
        @else
        <!-- Guest View of Syllabus -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 text-center space-y-4">
            <h3 class="text-xl font-bold text-white">Masuk untuk Melihat Progres Belajar Anda</h3>
            <p class="text-sm text-slate-400 max-w-lg mx-auto">
                Daftar akun gratis sekarang untuk mulai belajar C++ dari Level 1 sampai 3 secara cuma-cuma tanpa pungutan biaya!
            </p>
            <div class="flex items-center justify-center gap-3 pt-2">
                <a href="{{ route('signin') }}" class="px-5 py-2.5 rounded-xl font-semibold text-sm bg-slate-800 text-slate-300 hover:bg-slate-700 transition">
                    Masuk Akun
                </a>
                <a href="{{ route('signup') }}" class="px-6 py-2.5 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 transition shadow-lg shadow-amber-500/20">
                    Daftar Akun Gratis &rarr;
                </a>
            </div>
        </div>
        @endauth
    </div>

</div>
@endsection
