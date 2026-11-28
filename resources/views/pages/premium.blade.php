@extends('layouts.app')

@section('title', 'Akses Member Premium CELEP PRO - C++ Course')

@push('styles')
{{-- Include Midtrans Snap JS --}}
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endpush

@section('content')
<div class="relative overflow-hidden py-12 lg:py-20">

    <!-- Decorative Glow -->
    <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-tr from-amber-500/10 via-yellow-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Top Heading -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-14">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-gradient-to-r from-amber-500/20 to-yellow-400/20 text-amber-300 border border-amber-400/40 shadow-sm shadow-amber-500/10">
                <span>👑</span>
                <span>Investasi Terbaik Karier Pemrograman</span>
            </div>
            
            <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
                Tingkatkan Kemampuan Koding Anda ke Level <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-yellow-200">Profesional</span>.
            </h1>

            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                Dapatkan akses tanpa batas ke seluruh kurikulum C++ tingkat lanjut (Level 4-6), studi kasus proyek sistem kasir, dan sertifikat berstandar resmi.
            </p>
        </div>

        <!-- PRICING & BENEFIT GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-16">
            
            <!-- Left Column: Benefits (7 cols) -->
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-xl sm:text-2xl font-extrabold text-white mb-6">
                    Apa Saja yang Anda Dapatkan di Paket PRO?
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Benefit 1 -->
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-2">
                        <div class="text-2xl">📚</div>
                        <h3 class="font-bold text-white text-sm">Modul Lanjut Level 4 - 6</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Mempelajari konsep mendalam: Pointer, Alokasi Dinamis, File Handling, dan seluruh pilar OOP C++.
                        </p>
                    </div>

                    <!-- Benefit 2 -->
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-2">
                        <div class="text-2xl">🎬</div>
                        <h3 class="font-bold text-white text-sm">Video Penjelasan Eksklusif</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Akses video pembelajaran mendalam untuk memahami alur logika baris demi baris program.
                        </p>
                    </div>

                    <!-- Benefit 3 -->
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-2">
                        <div class="text-2xl">💻</div>
                        <h3 class="font-bold text-white text-sm">Online Compiler Tanpa Batas</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Uji coba seluruh kode program C++ Anda langsung di peramban tanpa limitasi eksekusi.
                        </p>
                    </div>

                    <!-- Benefit 4 -->
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-2">
                        <div class="text-2xl">📜</div>
                        <h3 class="font-bold text-white text-sm">Sertifikat Kelulusan Resmi</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Raih sertifikat kelulusan berstandar dengan nomor seri unik dan QR code yang dapat diverifikasi publik.
                        </p>
                    </div>

                    <!-- Benefit 5 -->
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-2">
                        <div class="text-2xl">🏗️</div>
                        <h3 class="font-bold text-white text-sm">Ujian Proyek Kasir Nyata</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Tantangan ujian akhir berbasis studi kasus nyata yang menguji kesiapan Anda sebagai programmer.
                        </p>
                    </div>

                    <!-- Benefit 6 -->
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-2">
                        <div class="text-2xl">🔒</div>
                        <h3 class="font-bold text-white text-sm">Tanpa Biaya Berlangganan</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Cukup sekali bayar (*one-time payment*), nikmati semua akses materi dan pembaruan selamanya.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Pricing Checkout Card (5 cols) -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 border-2 border-amber-400/50 shadow-2xl shadow-amber-500/10 p-6 sm:p-8 space-y-6 relative overflow-hidden">
                    
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-400 text-slate-950">
                            SEKALI BAYAR SEUMUR HIDUP
                        </span>
                        <span class="text-xs text-emerald-400 font-bold">Hemat 50%</span>
                    </div>

                    <div class="space-y-1">
                        <p class="text-xs text-slate-400 line-through">Rp 199.000</p>
                        <div class="flex items-baseline space-x-2">
                            <span class="text-4xl sm:text-5xl font-black text-white">Rp 99.000</span>
                            <span class="text-xs text-slate-400">/ selamanya</span>
                        </div>
                        <p class="text-xs text-slate-400 pt-1">Tidak ada biaya bulanan atau perpanjangan tersembunyi.</p>
                    </div>

                    <div class="border-t border-slate-800/80 pt-5 space-y-3 text-xs text-slate-300">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Akses Instan ke Materi Level 4, 5, dan 6</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Hak Penerbitan Sertifikat Resmi Ber-QR Code</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Dukungan Pembayaran QRIS, Bank VA & E-Wallet</span>
                        </div>
                    </div>

                    <!-- Payment Button -->
                    <div class="pt-2">
                        @auth
                            <button id="pay-button" 
                                    class="w-full py-4 rounded-2xl font-black text-base text-slate-950 bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 shadow-xl shadow-amber-500/25 transition duration-300 flex items-center justify-center space-x-2 cursor-pointer">
                                <span>Bayar Sekarang (Rp 99.000) &rarr;</span>
                            </button>
                        @else
                            <a href="{{ route('signin') }}" 
                               class="w-full py-4 rounded-2xl font-black text-base text-slate-950 bg-gradient-to-r from-amber-400 via-amber-300 to-yellow-400 hover:from-amber-300 hover:to-yellow-300 shadow-xl shadow-amber-500/25 transition duration-300 flex items-center justify-center space-x-2 text-center">
                                <span>Masuk Akun untuk Membayar &rarr;</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Trust Badge -->
                    <div class="pt-2 text-center space-y-2">
                        <p class="text-[11px] text-slate-400 flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Pembayaran Aman Didukung oleh <strong>Midtrans</strong></span>
                        </p>
                        <p class="text-[10px] text-slate-500">
                            QRIS (GoPay, DANA, OVO, ShopeePay), Transfer Bank (BCA, BNI, BRI, Mandiri), dan Kartu Kredit.
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

{{-- Midtrans Snap Script Handler --}}
@auth
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var payButton = document.getElementById('pay-button');
        if (payButton) {
            payButton.addEventListener('click', function () {
                var token = '{{ $snapToken ?? '' }}';
                if (!token) {
                    alert('Token pembayaran tidak valid. Silakan lengkapi profil terlebih dahulu.');
                    window.location.href = "{{ route('profile') }}";
                    return;
                }

                window.snap.pay(token, {
                    onSuccess: function (result) {
                        fetch("/payment/verify", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({ order_id: result.order_id })
                        }).then(response => {
                            window.location.href = "{{ route('payment.success') }}?order_id=" + result.order_id;
                        }).catch(error => {
                            window.location.href = "{{ route('payment.success') }}?order_id=" + result.order_id;
                        });
                    },
                    onPending: function (result) {
                        alert("Menunggu pembayaran Anda diselesaikan...");
                        console.log(result);
                    },
                    onError: function (result) {
                        alert("Pembayaran gagal atau dibatalkan. Silakan coba lagi.");
                        console.log(result);
                    },
                    onClose: function () {
                        // User menutup popup
                    }
                });
            });
        }
    });
</script>
@endauth
@endsection
