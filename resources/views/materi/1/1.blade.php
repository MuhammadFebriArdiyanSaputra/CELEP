@extends('layouts.app')

@section('title', 'Level 1 – Apa itu C++? - CELEP')

@section('content')
<div class="container">
    <header class="judul">
        <h2>Level 1 – Pengenalan Dasar</h2>
        <p>Materi: Apa itu C++?</p>
    </header>

    <section class="box-tujuan">
        <h4>🎯 Tujuan Pembelajaran</h4>
        <ul>
            <li>Menyebutkan tools utama C++</li>
            <li>Menginstal dan mengatur IDE & compiler</li>
            <li>Menjalankan program C++ pertama</li>
        </ul>
    </section>

    <div class="video">
        <iframe width="100%" height="315" src="https://www.youtube.com/embed/WtBF_-pLrjE?si=pCByvT09TQNoSK05" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="border-radius: 8px;"></iframe>
    </div>

    <section>
        <h3>A. Pengantar C++</h3>
        <p>C++ adalah bahasa pemrograman multi-paradigma yang dikembangkan oleh Bjarne Stroustrup pada awal 1980-an. Bahasa ini merupakan pengembangan dari bahasa C dengan penambahan fitur-fitur pemrograman berorientasi objek dan kemampuan tingkat rendah yang kuat. C++ banyak digunakan untuk pengembangan perangkat lunak sistem, aplikasi desktop, game, dan embedded systems.</p>

        <h3>B. Sejarah Singkat</h3>
        <table>
            <thead>
                <tr>
                    <th>Tahun</th>
                    <th>Peristiwa</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1979</td>
                    <td>Bjarne Stroustrup memulai pengembangan “C with Classes”.</td>
                </tr>
                <tr>
                    <td>1983</td>
                    <td>Bahasa tersebut dinamai ulang menjadi C++.</td>
                </tr>
                <tr>
                    <td>1990</td>
                    <td>Standar pertama C++ mulai dikembangkan.</td>
                </tr>
                <tr>
                    <td>1998</td>
                    <td>ISO C++ Standard pertama mulai diterbitkan.</td>
                </tr>
                <tr>
                    <td>2020</td>
                    <td>Standar C++20 dengan banyak fitur baru dirilis.</td>
                </tr>
            </tbody>
        </table>

        <h3>C. Karakteristik Utama</h3>
        <ul>
            <li>Multi-paradigma: Mendukung pemrograman prosedural, berorientasi objek, dan generik.</li>
            <li>Performa tinggi: Mendekati bahasa mesin, cocok untuk aplikasi yang membutuhkan kecepatan.</li>
            <li>Kontrol memori: Pengelolaan memori manual dengan pointer dan dynamic allocation.</li>
            <li>Portabilitas: Dapat dijalankan di berbagai platform dan sistem operasi.</li>
        </ul>

        <div class="fun-fact">
            💡 Fun Fact: C++ sering digunakan dalam pengembangan game AAA, simulasi fisika, dan sistem embedded pesawat/mobil!
        </div>

        <h3>D. C++ Digunakan Di Mana?</h3>
        <ul>
            <li>Pengembangan sistem operasi (Windows, Linux, macOS) dan driver perangkat keras.</li>
            <li>Game development dan engine game populer (Unreal Engine).</li>
            <li>Aplikasi desktop performa tinggi (Adobe Photoshop, Blender).</li>
            <li>Embedded systems dan perangkat IoT.</li>
            <li>Perangkat lunak keuangan dan simulasi ilmiah.</li>
        </ul>

        <h3>E. Kenapa Belajar C++?</h3>
        <ul>
            <li>Meningkatkan pemahaman mendalam tentang konsep dasar memori dan cara kerja komputer.</li>
            <li>Membuka peluang karier di bidang software engineering dan systems programming.</li>
            <li>Memudahkan belajar bahasa pemrograman turunan C lainnya (C#, Java, JavaScript).</li>
            <li>Mengasah logika berpikir dan kemampuan problem solving tingkat tinggi.</li>
        </ul>
    </section>

    <div class="tombol-aksi">
        <a href="{{ route('welcome') }}" class="btn-kuning">← Kembali ke Beranda</a>
        <a href="{{ route('materi.1.2') }}" class="btn-kuning">Materi Selanjutnya (1.2) →</a>
    </div>
</div>
@endsection
