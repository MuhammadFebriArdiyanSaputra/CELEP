@extends('layouts.app')

@section('title', 'Ujian Akhir Kelulusan - CELEP')

@push('styles')
<style>
    .ujian-container {
        max-width: 860px;
        margin: 40px auto;
        padding: 30px;
        background-color: #121214;
        border-radius: 12px;
        border: 1px solid #2a2a2e;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    }

    .ujian-header {
        border-bottom: 2px solid #ffd700;
        padding-bottom: 15px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .ujian-header h2 {
        color: #ffd700;
        margin: 0;
        font-size: 1.8rem;
    }

    .badge-ujian {
        background-color: #ffd700;
        color: #000;
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .result-alert {
        background: linear-gradient(135deg, #1e3a1e 0%, #155724 100%);
        border: 1px solid #28a745;
        color: #d4edda;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
        text-align: center;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
    }

    .question-card {
        background-color: #1a1a1f;
        border: 1px solid #2d2d35;
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 24px;
        transition: border-color 0.2s ease;
    }

    .question-card:hover {
        border-color: #444;
    }

    .question-text {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 18px;
        line-height: 1.6;
    }

    .options-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .option-label {
        display: flex;
        align-items: center;
        padding: 12px 18px;
        background-color: #24242c;
        border: 1px solid #363642;
        border-radius: 8px;
        cursor: pointer;
        color: #e0e0e0;
        font-size: 0.98rem;
        transition: all 0.2s ease;
    }

    .option-label:hover {
        background-color: #2d2d38;
        border-color: #ffd700;
        color: #fff;
    }

    .option-label input[type="radio"] {
        margin-right: 14px;
        accent-color: #ffd700;
        width: 18px;
        height: 18px;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 35px;
        padding-top: 20px;
        border-top: 1px solid #2a2a2e;
        flex-wrap: wrap;
        gap: 15px;
    }

    .btn-submit-ujian {
        background: linear-gradient(135deg, #ffd700 0%, #ffc107 100%);
        color: #000;
        font-weight: bold;
        font-size: 1rem;
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-submit-ujian:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
    }

    .btn-back {
        background-color: #333;
        color: #ccc;
        padding: 12px 24px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .btn-back:hover {
        background-color: #444;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="ujian-container">
        <div class="ujian-header">
            <h2>Ujian Akhir Kelulusan</h2>
            <span class="badge-ujian">Passing Grade: 80</span>
        </div>

        @if(session('result'))
            <div class="result-alert">
                <div style="font-size: 1.5rem; margin-bottom: 8px;">🎓</div>
                <strong>{{ session('result') }}</strong>
                <p style="margin-top: 10px; font-size: 0.9rem; opacity: 0.9;">Otomatis kembali ke beranda materi dalam 3 detik...</p>
            </div>

            <script>
                setTimeout(function() {
                    window.location.href = "{{ route('profile') }}";
                }, 3000);
            </script>
        @endif

        @if($soal->isEmpty())
            <div style="text-align: center; padding: 50px 20px; color: #888;">
                <p style="font-size: 1.2rem; margin-bottom: 20px;">Bank soal Ujian Akhir belum tersedia. Silakan hubungi admin.</p>
                <a href="{{ route('welcome') }}" class="btn-kuning">Kembali ke Beranda</a>
            </div>
        @else
            <form method="POST" action="{{ route('materi.storeUjianAkhir') }}">
                @csrf
                @foreach ($soal as $index => $item)
                    <div class="question-card">
                        <div class="question-text">
                            {{ $index + 1 }}. {{ $item->soal }}
                        </div>
                        <div class="options-grid">
                            <label class="option-label">
                                <input type="radio" name="jawaban[{{ $item->id }}]" value="a"
                                    {{ old("jawaban.{$item->id}") == 'a' ? 'checked' : '' }} required>
                                <span><strong>A.</strong> {{ $item->opsi_a }}</span>
                            </label>
                            <label class="option-label">
                                <input type="radio" name="jawaban[{{ $item->id }}]" value="b"
                                    {{ old("jawaban.{$item->id}") == 'b' ? 'checked' : '' }} required>
                                <span><strong>B.</strong> {{ $item->opsi_b }}</span>
                            </label>
                            <label class="option-label">
                                <input type="radio" name="jawaban[{{ $item->id }}]" value="c"
                                    {{ old("jawaban.{$item->id}") == 'c' ? 'checked' : '' }} required>
                                <span><strong>C.</strong> {{ $item->opsi_c }}</span>
                            </label>
                            <label class="option-label">
                                <input type="radio" name="jawaban[{{ $item->id }}]" value="d"
                                    {{ old("jawaban.{$item->id}") == 'd' ? 'checked' : '' }} required>
                                <span><strong>D.</strong> {{ $item->opsi_d }}</span>
                            </label>
                        </div>
                    </div>
                @endforeach

                <div class="action-bar">
                    <a href="{{ route('welcome') }}" class="btn-back">← Kembali</a>
                    <button type="submit" class="btn-submit-ujian" onclick="return confirm('Apakah Anda yakin ingin menyelesaikan Ujian Akhir?')">
                        Selesaikan Ujian Akhir 🚀
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
