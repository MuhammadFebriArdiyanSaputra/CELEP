@extends('layouts.app')

@section('title', 'Level 1 – Program Pertama - CELEP')

@push('styles')
<style>
    .materi-content pre {
        background-color: #0f172a;
        color: #f1f5f9;
        padding: 16px;
        border-radius: 8px;
        overflow-x: auto;
    }
    /* Perbaikan bullet alignment: rata dengan teks di atas */
    .materi-content ul {
        padding-left: 1.5em;
        margin-left: 0;
        list-style-position: outside;
        line-height: 1.8;
    }
</style>
@endpush

@section('content')
<div class="container">
    <header class="judul">
        <h2>Level 1 – Pengenalan Dasar</h2>
        <p>Menulis dan Menjalankan Program Pertama</p>
    </header>

    <section class="box-tujuan">
        <h4>🎯 Tujuan Pembelajaran</h4>
        <ul>
            <li>Menulis program C++ sederhana dari awal</li>
            <li>Memahami urutan penulisan dan eksekusi kode</li>
            <li>Menjalankan program C++ menggunakan IDE dan compiler</li>
        </ul>
    </section>

    <div class="video">
        <iframe width="100%" height="315" src="https://www.youtube.com/embed/v9X2Y_w3S5g?si=3KDXRplmbm3rBY5n" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>

    <!-- MATERI -->
    <section class="materi-content">
        <h3 style="color: #FFD700;">Program Pertama: "Kalkulator Penjumlahan Dua Bilangan!"</h3>
        <p>Program ini akan:</p>
        <ul>
            <li>Meminta pengguna memasukkan dua angka</li>
            <li>Menjumlahkan angka tersebut</li>
            <li>Menampilkan hasilnya</li>
        </ul>

        <pre>
#include &lt;iostream&gt;
using namespace std;

int main()
{
    int angka1, angka2, hasil;

    //Input dari pengguna
    cout &lt;&lt; "Masukkan angka pertama: ";
    cin &gt;&gt; angka1;

    cout &lt;&lt; "Masukkan angka kedua: ";
    cin &gt;&gt; angka2;

    //Proses penjumlahan
    hasil = angka1 + angka2;

    //Output hasil
    cout &lt;&lt; "Hasil penjumlahan: " &lt;&lt; hasil &lt;&lt; endl;

    return 0;
}
        </pre>

        <h4 style="color: #22c55e;">Penjelasan Singkat</h4>
        <ul>
            <li><strong>int angka1, angka2, hasil;</strong> → Mendeklarasikan tiga variabel bertipe integer</li>
            <li><strong>cin &gt;&gt; angka1;</strong> → Mengambil input dari pengguna</li>
            <li><strong>hasil = angka1 + angka2;</strong> → Menghitung total</li>
            <li><strong>cout &lt;&lt; ...</strong> → Mencetak hasil ke layar</li>
        </ul>
    </section>

    {{-- Code Runner Interaktif --}}
    <section class="materi-content">
        <h3 style="color:#ffd700;">🚀 Coba Langsung di Browser!</h3>
        <p>Modifikasi kode kalkulator di bawah ini dan jalankan langsung. Gunakan kolom "+ Input" untuk memasukkan angka.</p>
        @include('components.code-runner', [
            'runnerId' => 'runner-1-4',
            'defaultCode' => '#include <iostream>
using namespace std;

int main() {
    int angka1, angka2, hasil;

    cout << "Masukkan angka pertama: ";
    cin >> angka1;

    cout << "Masukkan angka kedua: ";
    cin >> angka2;

    hasil = angka1 + angka2;
    cout << "Hasil penjumlahan: " << hasil << endl;

    return 0;
}',
        ])
    </section>

    <div class="tombol-aksi">
        <a href="{{ route('materi.1.3') }}" class="btn-kuning">Materi Sebelumnya</a>

        @if ($showLatihan)
            <a href="{{ route('materi.1.latihan') }}" class="btn-kuning">Mulai Latihan</a>
        @else
            <span class="btn-kuning">📘 Selesaikan semua materi sebelum latihan</span>
        @endif
    </div>

</div>
@endsection
