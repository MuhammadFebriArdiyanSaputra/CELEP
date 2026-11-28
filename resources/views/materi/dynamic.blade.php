{{-- resources/views/materi/dynamic.blade.php --}}
@extends('layouts.app')

@section('title', 'Level '.$materi->level.' – '.$materi->judul.' - CELEP')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Top Breadcrumb & Level Badge -->
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-800">
        <div class="flex items-center space-x-2 text-xs font-semibold text-slate-400">
            <a href="{{ route('welcome') }}" class="hover:text-amber-400 transition">Silabus</a>
            <span>/</span>
            <span class="text-amber-400 font-bold">Level {{ $materi->level }}</span>
            <span>/</span>
            <span class="text-slate-200">Sub-bab {{ $materi->sub_bab }}</span>
        </div>

        @if($materi->level <= 3)
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-800 text-slate-300 border border-slate-700">
                Materi Gratis
            </span>
        @else
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30">
                ⭐ Materi PRO
            </span>
        @endif
    </div>

    <!-- Container Konten Materi Utama -->
    <article class="bg-slate-900/90 border border-slate-800/80 rounded-3xl p-6 sm:p-10 shadow-2xl relative overflow-hidden">
        
        <header class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-2">
                {{ $materi->judul }}
            </h1>
            <p class="text-sm font-semibold text-amber-400">
                Modul Pembelajaran Level {{ $materi->level }} · Bab {{ $materi->sub_bab }}
            </p>
        </header>

        {{-- Video Pembelajaran jika ada --}}
        @if($materi->video_url)
        <div class="relative w-full rounded-2xl overflow-hidden mb-8 shadow-2xl border border-slate-800 bg-black aspect-video">
            <iframe class="w-full h-full" src="{{ $materi->video_url }}"
                title="Video Pembelajaran" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
        </div>
        @endif

        {{-- Konten HTML dari CMS --}}
        @if($materi->konten_html)
        <div class="dynamic-prose text-slate-300 leading-relaxed text-sm sm:text-base space-y-5">
            {!! $materi->konten_html !!}
        </div>
        @else
        <div class="text-center py-12 text-slate-500 text-sm">
            <p>Konten materi sedang disiapkan. Silakan cek kembali nanti.</p>
        </div>
        @endif

        {{-- Navigasi Tombol Prev / Next --}}
        <div class="mt-12 pt-6 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-4">
            <div>
                @if($prev)
                    <a href="{{ route('materi.'.$materi->level.'.'.$prev) }}" 
                       class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-slate-800 text-slate-200 hover:bg-slate-700 transition">
                        <span>&larr; Sub-bab Sebelumnya</span>
                    </a>
                @elseif($materi->sub_bab == 1 && $materi->level > 1)
                    <a href="{{ route('materi.'.($materi->level - 1).'.latihan') }}" 
                       class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-slate-800 text-slate-200 hover:bg-slate-700 transition">
                        <span>&larr; Level {{ $materi->level - 1 }}</span>
                    </a>
                @endif
            </div>

            <div>
                @if($next)
                    <a href="{{ route('materi.'.$materi->level.'.'.$next) }}" 
                       class="inline-flex items-center space-x-2 px-6 py-2.5 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-400 to-yellow-400 text-slate-950 hover:from-amber-300 hover:to-yellow-300 shadow-md shadow-amber-500/20 transition">
                        <span>Sub-bab Selanjutnya &rarr;</span>
                    </a>
                @elseif($isLastSub)
                    <a href="{{ route('materi.'.$materi->level.'.latihan') }}" 
                       class="inline-flex items-center space-x-2 px-6 py-2.5 rounded-xl font-bold text-sm bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-md shadow-emerald-500/20 transition">
                        <span>Mulai Latihan Kuis Level {{ $materi->level }} &rarr;</span>
                    </a>
                @endif
            </div>
        </div>

    </article>

</div>
@endsection

@push('styles')
<style>
    .dynamic-prose h1, .dynamic-prose h2, .dynamic-prose h3 {
        color: #ffffff;
        font-weight: 700;
        margin-top: 1.75rem;
        margin-bottom: 0.75rem;
    }
    .dynamic-prose pre, .dynamic-prose code {
        background: #090d16;
        color: #f8fafc;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        font-family: 'JetBrains Mono', Consolas, monospace;
        font-size: 0.875rem;
        overflow-x: auto;
        border: 1px solid #1e293b;
    }
    .dynamic-prose blockquote {
        border-left: 4px solid #f59e0b;
        background: rgba(30, 41, 59, 0.4);
        padding: 0.75rem 1.25rem;
        border-radius: 0 0.75rem 0.75rem 0;
        color: #cbd5e1;
        font-style: italic;
    }
    .dynamic-prose a {
        color: #fbbf24;
        text-decoration: underline;
    }
</style>
@endpush
