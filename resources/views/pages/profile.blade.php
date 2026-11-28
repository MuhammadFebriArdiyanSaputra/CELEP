@extends('layouts.app')

@section('title', 'Dashboard & Profil Siswa - CELEP')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" x-data="{ activeTab: 'overview' }">

    <!-- HERO PROFILE HEADER -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-slate-950 border border-slate-800 shadow-2xl p-6 sm:p-8 lg:p-10 mb-8">
        {{-- Decorative glow --}}
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <!-- User Avatar & Identity -->
            <div class="flex items-center space-x-5">
                <div class="relative">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-tr from-amber-500 via-amber-400 to-yellow-300 p-1 shadow-xl shadow-amber-500/20">
                        <div class="w-full h-full rounded-[14px] bg-slate-950 flex items-center justify-center text-3xl sm:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-tr from-amber-300 to-yellow-100">
                            {{ strtoupper(substr($user->first_name ?: $user->name, 0, 1)) }}
                        </div>
                    </div>
                    @if($user->isPremium)
                    <div class="absolute -bottom-1 -right-1 bg-amber-500 text-slate-950 p-1 rounded-full shadow-lg" title="Akun Terverifikasi Premium">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path d="M10 1l2.928 6.088 6.572.955-4.75 4.63 1.121 6.547L10 16.12l-5.871 3.1 1.12-6.547-4.75-4.63 6.572-.955L10 1z"/>
                        </svg>
                    </div>
                    @endif
                </div>

                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                            {{ $user->first_name ? $user->first_name . ' ' . $user->last_name : $user->name }}
                        </h1>
                        @if($user->isPremium)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-gradient-to-r from-amber-500/20 to-yellow-400/20 text-amber-300 border border-amber-400/40 shadow-sm shadow-amber-500/10">
                                👑 PRO MEMBER
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                🌱 Siswa Gratis
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-400 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>{{ $user->email }}</span>
                        @if($user->mobile_phone)
                        <span>•</span>
                        <span>{{ $user->mobile_phone }}</span>
                        @endif
                    </p>
                    <p class="text-xs text-slate-500">
                        Bergabung sejak {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            <!-- Header Quick Action -->
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                @if(!$user->isPremium)
                <a href="{{ route('premium') }}" 
                   class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-lg shadow-amber-500/20 transition duration-200">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 1l2.928 6.088 6.572.955-4.75 4.63 1.121 6.547L10 16.12l-5.871 3.1 1.12-6.547-4.75-4.63 6.572-.955L10 1z"/></svg>
                    <span>Upgrade ke Pro (Rp 99rb)</span>
                </a>
                @else
                <a href="{{ route('materi.1.1') }}" 
                   class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-slate-800 hover:bg-slate-700 text-amber-300 border border-amber-500/30 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Lanjutkan Belajar</span>
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- STATS HIGHLIGHT GRID -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <!-- Stat 1: Progres Materi -->
        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Progres Belajar</span>
                <span class="p-2 rounded-xl bg-amber-500/10 text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </span>
            </div>
            <div class="flex items-baseline space-x-2">
                <span class="text-2xl font-black text-white">{{ $totalMateriRead }}</span>
                <span class="text-xs text-slate-500">/ {{ $totalMateri }} Sub-bab</span>
            </div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mt-3 overflow-hidden">
                <div class="bg-gradient-to-r from-amber-500 to-yellow-400 h-1.5 rounded-full" style="width: {{ $progressPersen }}%"></div>
            </div>
            <span class="text-[11px] text-amber-400 font-semibold mt-1.5 block">{{ $progressPersen }}% Terselesaikan</span>
        </div>

        <!-- Stat 2: Rata-Rata Kuis -->
        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Rata-Rata Kuis</span>
                <span class="p-2 rounded-xl bg-sky-500/10 text-sky-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
            </div>
            <div class="flex items-baseline space-x-2">
                <span class="text-2xl font-black text-white">{{ $rataRataSkor }}</span>
                <span class="text-xs text-slate-500">/ 100 Poin</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-3 block">
                Total kuis dikerjakan: {{ $riwayatSkor->count() }} kali
            </span>
        </div>

        <!-- Stat 3: Skor Ujian Akhir -->
        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Ujian Akhir</span>
                <span class="p-2 rounded-xl bg-indigo-500/10 text-indigo-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
            <div class="flex items-baseline space-x-2">
                <span class="text-2xl font-black text-white">{{ $nilaiUASTertinggi }}</span>
                <span class="text-xs text-slate-500">/ 100 Poin</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-3 block">
                Percobaan: {{ $attemptUjian }}x (Syarat lulus: &ge; 80)
            </span>
        </div>

        <!-- Stat 4: Sertifikat Resmi -->
        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Sertifikasi</span>
                <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </span>
            </div>
            <div>
                @if($lulusSertifikat)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300">
                        Lulus Terverifikasi
                    </span>
                    <a href="{{ route('sertifikat.download') }}" class="text-xs text-amber-400 hover:underline block mt-2 font-semibold">
                        Unduh PDF &rarr;
                    </a>
                @else
                    <span class="text-sm font-semibold text-slate-400">Belum Memenuhi</span>
                    <span class="text-[11px] text-slate-500 block mt-1">Ujian akhir &ge; 80</span>
                @endif
            </div>
        </div>
    </div>

    <!-- TABBED NAVIGATION -->
    <div class="border-b border-slate-800 mb-8">
        <nav class="flex space-x-2 sm:space-x-8 overflow-x-auto no-scrollbar">
            <button @click="activeTab = 'overview'" 
                    :class="activeTab === 'overview' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200'"
                    class="py-3 px-1 border-b-2 font-bold text-sm whitespace-nowrap transition">
                📜 Sertifikat Kelulusan
            </button>
            <button @click="activeTab = 'scores'" 
                    :class="activeTab === 'scores' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200'"
                    class="py-3 px-1 border-b-2 font-bold text-sm whitespace-nowrap transition">
                📊 Riwayat Nilai Kuis
            </button>
            <button @click="activeTab = 'transactions'" 
                    :class="activeTab === 'transactions' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200'"
                    class="py-3 px-1 border-b-2 font-bold text-sm whitespace-nowrap transition">
                💳 Riwayat Transaksi
            </button>
            <button @click="activeTab = 'edit'" 
                    :class="activeTab === 'edit' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200'"
                    class="py-3 px-1 border-b-2 font-bold text-sm whitespace-nowrap transition">
                ⚙️ Pengaturan Profil
            </button>
        </nav>
    </div>

    <!-- TAB 1: SERTIFIKAT KELULUSAN -->
    <div x-show="activeTab === 'overview'" x-transition class="space-y-6">
        @if($lulusSertifikat)
        <div class="bg-gradient-to-r from-amber-950/30 via-slate-900 to-slate-900 border border-amber-500/30 rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
            <div class="space-y-2 text-center md:text-left">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-400/10 text-amber-400 border border-amber-400/30">
                    🏆 Sertifikat Kelulusan Resmi
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-white">Selamat, {{ $user->name }}!</h3>
                <p class="text-sm text-slate-300 max-w-xl">
                    Anda telah menyelesaikan kurikulum C++ CELEP dan dinyatakan lulus Ujian Akhir dengan nilai <strong class="text-amber-400">{{ $nilaiUASTertinggi }}</strong>.
                </p>
                <p class="text-xs text-slate-500 font-mono">
                    Nomor Seri: <span class="text-slate-300">{{ $sertifikatSerial }}</span>
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <a href="{{ route('sertifikat.download') }}" 
                   class="inline-flex items-center justify-center space-x-2 px-6 py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-lg shadow-amber-500/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh PDF Sertifikat</span>
                </a>
                @if($sertifikatSerial)
                <a href="{{ route('sertifikat.verify', $sertifikatSerial) }}" target="_blank"
                   class="inline-flex items-center justify-center space-x-2 px-6 py-3 rounded-xl font-bold text-sm bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Cek Link Verifikasi</span>
                </a>
                @endif
            </div>
        </div>
        @else
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 text-center max-w-2xl mx-auto space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center mx-auto text-2xl">
                📜
            </div>
            <h3 class="text-xl font-bold text-white">Sertifikat Belum Terbuka</h3>
            <p class="text-sm text-slate-400 leading-relaxed">
                Untuk mendapatkan Sertifikat Kelulusan Resmi C++ CELEP, Anda harus menyelesaikan materi Level 1 sampai 6, kemudian meraih **nilai minimal 80** pada Ujian Akhir Proyek.
            </p>
            <div class="pt-2">
                @if(!$user->isPremium)
                <a href="{{ route('premium') }}" class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:opacity-90 transition">
                    <span>Upgrade ke Premium untuk Akses Ujian & Sertifikat</span>
                </a>
                @else
                <a href="{{ route('materi.ujianAkhir') }}" class="inline-flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-sm bg-amber-400 text-slate-950 hover:bg-amber-300 transition">
                    <span>Mulai Kerjakan Ujian Akhir &rarr;</span>
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- TAB 2: RIWAYAT NILAI KUIS -->
    <div x-show="activeTab === 'scores'" x-transition class="space-y-6" style="display: none;">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="font-bold text-white text-base">Riwayat Kuis Latihan</h3>
                <span class="text-xs text-slate-400">{{ $riwayatSkor->count() }} Percobaan Terdata</span>
            </div>

            @if($riwayatSkor->isEmpty())
                <div class="p-8 text-center text-slate-500 text-sm">
                    Belum ada riwayat pengerjaan kuis latihan. Mulai pelajari materi dan kerjakan latihan di akhir tiap level!
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-950/60 text-xs uppercase tracking-wider text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-6 py-3.5">Level</th>
                                <th class="px-6 py-3.5">Benar / Total</th>
                                <th class="px-6 py-3.5">Skor Akhir</th>
                                <th class="px-6 py-3.5">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach($riwayatSkor as $skor)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 font-semibold text-white">Level {{ $skor->level }}</td>
                                <td class="px-6 py-4">{{ $skor->jumlah_benar }} dari {{ $skor->jumlah_soal }} soal</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $skor->skor >= 80 ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($skor->skor >= 60 ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/30') }}">
                                        {{ $skor->skor }} Poin
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($skor->created_at)->translatedFormat('d M Y, H:i') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 3: RIWAYAT TRANSAKSI -->
    <div x-show="activeTab === 'transactions'" x-transition class="space-y-6" style="display: none;">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="font-bold text-white text-base">Riwayat Pembayaran Midtrans</h3>
                <span class="text-xs text-slate-400">{{ $transactions->count() }} Invoice</span>
            </div>

            @if($transactions->isEmpty())
                <div class="p-8 text-center text-slate-500 text-sm">
                    Belum ada riwayat transaksi pembayaran.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-950/60 text-xs uppercase tracking-wider text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-6 py-3.5">Order ID</th>
                                <th class="px-6 py-3.5">Paket</th>
                                <th class="px-6 py-3.5">Nominal</th>
                                <th class="px-6 py-3.5">Metode</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @foreach($transactions as $t)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 font-mono text-xs text-amber-400">{{ $t->order_id }}</td>
                                <td class="px-6 py-4 font-medium text-white">Akses Member Premium</td>
                                <td class="px-6 py-4 font-semibold text-white">Rp {{ number_format($t->gross_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-xs uppercase">{{ $t->payment_type ?? 'Midtrans' }}</td>
                                <td class="px-6 py-4">
                                    @if($t->status === 'success' || $t->status === 'settlement')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Lunas</span>
                                    @elseif($t->status === 'pending')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">Menunggu</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30">{{ ucfirst($t->status) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($t->created_at)->translatedFormat('d M Y, H:i') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 4: PENGATURAN PROFIL -->
    <div x-show="activeTab === 'edit'" x-transition class="space-y-6" style="display: none;">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 max-w-2xl mx-auto shadow-2xl">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-white">Perbarui Informasi Akun</h3>
                <p class="text-sm text-slate-400 mt-1">Data ini digunakan untuk pencetakan nama pada Sertifikat Kelulusan Resmi Anda.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nama Depan</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                               class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nama Belakang</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                               class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Nomor Handphone / WhatsApp</label>
                        <input type="text" name="mobile_phone" value="{{ old('mobile_phone', $user->mobile_phone) }}" placeholder="08xxxxxxxxxx"
                               class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date) }}"
                               class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition" />
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end space-x-3">
                    <button type="submit" 
                            class="px-6 py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-md shadow-amber-500/20 transition">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
