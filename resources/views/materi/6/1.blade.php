@extends('layouts.app')

@section('title', 'Level 6 – Contoh Project: Sistem Kasir - CELEP')

@section('content')
<div class="container">
    <header class="judul">
        <h2>Level 6 – Contoh Project: Sistem Kasir Berbasis C++</h2>
    </header>

    <section class="box-tujuan">
        <h4>🎯 Tujuan Pembelajaran</h4>
        <ul>
            <li>Memahami penggunaan struktur data dan fungsi dalam C++.</li>
            <li>Mempraktikkan file handling untuk mencetak struk ke file teks.</li>
            <li>Membuat menu interaktif berbasis teks (CLI).</li>
            <li>Mensimulasikan proses transaksi dalam sistem kasir sederhana.</li>
        </ul>
    </section>

    <div class="video">
        <iframe width="100%" height="400" src="https://www.youtube.com/embed/MTqzK2tWVk0" title="Contoh Sistem Kasir Sederhana C++" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 8px;"></iframe>
    </div>

    <section>
        <h3>A. Deskripsi Singkat Project</h3>
        <p>Project ini merupakan simulasi sistem kasir berbasis terminal menggunakan C++. Program ini memungkinkan pengguna untuk:</p>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Melihat katalog daftar produk makanan / barang</li>
            <li>Memilih dan menambahkan produk ke keranjang belanja</li>
            <li>Menghitung subtotal, diskon, dan total pembayaran</li>
            <li>Mencetak struk transaksi ke dalam file teks (File Handling)</li>
        </ul>

        <h3>B. Struktur Data & Potongan Kode Penting</h3>
        <div class="code-block">
<span class="keyword">#include</span> <span class="string">&lt;iostream&gt;</span>
<span class="keyword">#include</span> <span class="string">&lt;vector&gt;</span>
<span class="keyword">#include</span> <span class="string">&lt;fstream&gt;</span>
<span class="keyword">using namespace</span> std;

<span class="comment">// Struktur Data Produk</span>
<span class="keyword">struct</span> Produk {
    string nama;
    <span class="keyword">double</span> harga;
};

<span class="comment">// Struktur Item Keranjang Belanja</span>
<span class="keyword">struct</span> ItemKeranjang {
    Produk produk;
    <span class="keyword">int</span> jumlah;
};

<span class="comment">// Fungsi Menambahkan produk ke keranjang</span>
<span class="keyword">void</span> tambahKeranjang(vector&lt;Produk&gt;&amp; katalog, vector&lt;ItemKeranjang&gt;&amp; keranjang) {
    <span class="keyword">int</span> pilihan, jumlah;
    cout &lt;&lt; <span class="string">"Pilih ID Produk: "</span>;
    cin &gt;&gt; pilihan;
    cout &lt;&lt; <span class="string">"Jumlah Beli: "</span>;
    cin &gt;&gt; jumlah;
    
    keranjang.push_back({katalog[pilihan - 1], jumlah});
    cout &lt;&lt; <span class="string">"Produk berhasil ditambahkan ke keranjang!\n"</span>;
}
        </div>

        <h3 style="margin-top: 25px;">C. Ide & Tantangan Pengembangan</h3>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Menambahkan fitur otentikasi login multi-kasir dengan file kredensial.</li>
            <li>Menyimpan dan memperbarui inventaris stok produk secara otomatis ke file CSV/TXT.</li>
            <li>Menambahkan fitur kalkulasi pajak PPN 11% dan kode promo diskon.</li>
        </ul>

        <div class="fun-fact">
            💡 <strong>Fun Fact:</strong> Sistem kasir CLI adalah studi kasus komprehensif yang menguji pemahaman seluruh materi dari Level 1 (Dasar & I/O), Level 2 (Percabangan & Perulangan), Level 3 (Array & Fungsi), Level 4 (Struct & File Handling), hingga Level 5 (Object-Oriented Programming)!
        </div>
    </section>

    <div class="tombol-aksi">
        <a href="{{ route('welcome') }}" class="btn-kuning">← Kembali ke Beranda</a>
        @if ($showLatihan ?? true)
            <a href="{{ route('materi.6.latihan') }}" class="btn-kuning">Mulai Latihan Level 6 →</a>
        @endif
        <a href="{{ route('materi.ujianAkhir') }}" class="btn-kuning" style="background-color: #00ff7f; color: #000;">
            🎓 Ikuti Ujian Akhir
        </a>
    </div>
</div>
@endsection
