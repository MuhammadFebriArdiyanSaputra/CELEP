@extends('layouts.app')

@section('title', "Latihan Soal Level {$level} - CELEP")

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Header Latihan Soal -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-6 sm:p-8 mb-8 shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-400 mb-2">
                <a href="{{ route('welcome') }}" class="hover:text-amber-400 transition">Silabus</a>
                <span>/</span>
                <span class="text-amber-400">Level {{ $level }}</span>
                <span>/</span>
                <span class="text-slate-200">Kuis Latihan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                {{ $namaLevel }}
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Jawab seluruh pertanyaan pilihan ganda berikut untuk menguji pemahaman Anda.
            </p>
        </div>

        <div>
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-amber-400/10 text-amber-300 border border-amber-400/30">
                ⭐ LEVEL {{ $level }}
            </span>
        </div>
    </div>

    @if(session('result'))
        <div class="bg-gradient-to-r from-emerald-950/60 to-slate-900 border border-emerald-500/40 rounded-2xl p-6 text-center mb-8 shadow-2xl animate-fade-in">
            <div class="text-3xl mb-2">🎉</div>
            <h3 class="text-xl font-bold text-emerald-300 mb-1">{{ session('result') }}</h3>
            <p class="text-xs text-slate-400">Hasil nilai Anda telah otomatis disimpan di profil. Mengalihkan ke halaman silabus dalam 3 detik...</p>
        </div>

        <script>
            setTimeout(function() {
                window.location.href = "{{ route('welcome') }}";
            }, 3000);
        </script>
    @endif

    @if($soal->isEmpty())
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-12 text-center text-slate-500 space-y-4">
            <p class="text-base">Belum ada soal latihan untuk level ini.</p>
            <a href="{{ route('welcome') }}" 
               class="inline-flex items-center px-6 py-2.5 rounded-xl font-bold text-sm bg-amber-400 text-slate-950 hover:bg-amber-300 transition">
                Kembali ke Beranda Silabus
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('materi.storeQuizResult', ['level' => $level]) }}" class="space-y-6">
            @csrf
            
            @foreach ($soal as $index => $item)
                <div class="bg-slate-900/90 border border-slate-800/80 rounded-2xl p-6 sm:p-7 shadow-lg space-y-4">
                    <div class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-7 h-7 rounded-lg bg-amber-500/10 text-amber-400 font-bold text-xs flex items-center justify-center border border-amber-500/20">
                            {{ $index + 1 }}
                        </span>
                        <div class="text-base sm:text-lg font-semibold text-white leading-relaxed">
                            {{ $item->soal }}
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-2.5 pt-2">
                        @foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $key => $letter)
                            @php $opsiKey = 'opsi_' . $key; @endphp
                            <label class="flex items-center p-3.5 sm:p-4 rounded-xl border border-slate-800 bg-slate-950/60 hover:bg-slate-800/60 hover:border-amber-400/50 cursor-pointer transition text-sm text-slate-300 select-none group has-[:checked]:border-amber-400 has-[:checked]:bg-amber-500/10 has-[:checked]:text-white">
                                <input type="radio" name="jawaban[{{ $item->id }}]" value="{{ $letter }}"
                                       {{ old("jawaban.{$item->id}") == $letter ? 'checked' : '' }} required
                                       class="w-4 h-4 text-amber-400 bg-slate-900 border-slate-700 focus:ring-amber-400 focus:ring-offset-slate-950" />
                                <span class="ml-3 font-medium">
                                    <strong class="text-amber-400 mr-1">{{ $letter }}.</strong> {{ $item->$opsiKey }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Action Bar -->
            <div class="pt-6 border-t border-slate-800 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('welcome') }}" 
                   class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white bg-slate-900 border border-slate-800 hover:bg-slate-800 transition">
                    &larr; Kembali ke Materi
                </a>

                <button type="submit" 
                        class="inline-flex items-center space-x-2 px-8 py-3 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-xl shadow-amber-500/25 transition">
                    <span>Kumpulkan Jawaban Selesai ✓</span>
                </button>
            </div>
        </form>
    @endif

</div>
@endsection
