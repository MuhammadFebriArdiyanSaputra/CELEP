<footer class="bg-slate-950 border-t border-slate-800/80 text-slate-400 mt-auto transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 lg:gap-12">
            <!-- Brand & Mission -->
            <div class="space-y-4 md:col-span-1">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-amber-500 to-yellow-300 p-0.5 flex items-center justify-center">
                        <div class="w-full h-full bg-slate-950 rounded-[6px] flex items-center justify-center">
                            <span class="font-black text-amber-400 text-xs">C++</span>
                        </div>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white">CELEP</span>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Platform pembelajaran interaktif pemrograman C++ modern dari dasar hingga mahir dengan compiler terintegrasi dan sertifikasi resmi.
                </p>
                <div class="pt-2 flex items-center space-x-3 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Compiler Online Aktif
                    </span>
                </div>
            </div>

            <!-- Silabus & Materi -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Silabus Kursus</h4>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('materi.1.1') }}" class="hover:text-amber-400 transition flex items-center justify-between">
                            <span>Level 1-3: Dasar C++</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-300">Gratis</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('premium') }}" class="hover:text-amber-400 transition flex items-center justify-between">
                            <span>Level 4: Struktur & OOP</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400">PRO</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('premium') }}" class="hover:text-amber-400 transition flex items-center justify-between">
                            <span>Level 5: File Stream & Pointer</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400">PRO</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('premium') }}" class="hover:text-amber-400 transition flex items-center justify-between">
                            <span>Level 6: Proyek Kasir</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400">PRO</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Fitur Unggulan -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Fitur Utama</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('welcome') }}" class="hover:text-amber-400 transition">Online Code Runner (C++ GCC 9)</a></li>
                    <li><a href="{{ route('premium') }}" class="hover:text-amber-400 transition">Kuis Interaktif per Bab</a></li>
                    <li><a href="{{ route('premium') }}" class="hover:text-amber-400 transition">Ujian Akhir Proyek Nyata</a></li>
                    <li><a href="{{ route('welcome') }}" class="hover:text-amber-400 transition">Sertifikat Kelulusan Resmi</a></li>
                    <li><a href="{{ route('premium') }}" class="hover:text-amber-400 transition">Akses Seumur Hidup (Rp 99.000)</a></li>
                </ul>
            </div>

            <!-- Bantuan & Kontak -->
            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Hubungi Kami</h4>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:support@celep.com" class="hover:text-amber-400 transition">support@celep.com</a>
                    </li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="pt-2 text-xs text-slate-500">
                        Pembayaran didukung oleh <strong>Midtrans Payment Gateway</strong> (QRIS, VA Bank, E-Wallet).
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>&copy; {{ date('Y') }} CELEP Platform. All rights reserved.</p>
            <p class="flex items-center space-x-1">
                <span>Didesain untuk masa depan C++ Developer di Indonesia 🇮🇩</span>
            </p>
        </div>
    </div>
</footer>
