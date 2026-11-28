<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Level1QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan semua level tersedia di tabel levels
        $levels = [
            1 => 'Level 1 – Pengenalan Dasar C++',
            2 => 'Level 2 – Percabangan & Perulangan',
            3 => 'Level 3 – Fungsi & Array',
            4 => 'Level 4 – Pointer & Struct',
            5 => 'Level 5 – OOP (Class & Object)',
            6 => 'Level 6 – Proyek Studi Kasus',
        ];

        foreach ($levels as $id => $nama) {
            DB::table('levels')->updateOrInsert(
                ['id' => $id],
                ['nama_level' => $nama, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Hapus soal Level 1 yang sudah ada sebelumnya agar tidak duplikat
        DB::table('questions')->where('level_id', 1)->delete();

        $soal = [
            [
                'soal'          => 'Apa kepanjangan dari "C++"?',
                'opsi_a'        => 'C language dengan tambahan fitur Plus Plus',
                'opsi_b'        => 'C dengan peningkatan berorientasi objek (C with increment)',
                'opsi_c'        => 'Competitive Plus Plus Language',
                'opsi_d'        => 'Computer Programming Language 2',
                'jawaban_benar' => 'b',
            ],
            [
                'soal'          => 'Siapa yang mengembangkan bahasa pemrograman C++?',
                'opsi_a'        => 'Dennis Ritchie',
                'opsi_b'        => 'Linus Torvalds',
                'opsi_c'        => 'Bjarne Stroustrup',
                'opsi_d'        => 'James Gosling',
                'jawaban_benar' => 'c',
            ],
            [
                'soal'          => 'Fungsi utama dari baris kode "#include <iostream>" dalam program C++ adalah...',
                'opsi_a'        => 'Mendeklarasikan fungsi main()',
                'opsi_b'        => 'Menyertakan library standar untuk input/output (seperti cout dan cin)',
                'opsi_c'        => 'Mendefinisikan tipe data integer',
                'opsi_d'        => 'Mengakhiri program',
                'jawaban_benar' => 'b',
            ],
            [
                'soal'          => 'Perintah apa yang digunakan untuk menampilkan teks ke layar di C++?',
                'opsi_a'        => 'print()',
                'opsi_b'        => 'printf()',
                'opsi_c'        => 'cout <<',
                'opsi_d'        => 'display()',
                'jawaban_benar' => 'c',
            ],
            [
                'soal'          => 'Perintah apa yang digunakan untuk mengambil input dari pengguna di C++?',
                'opsi_a'        => 'input()',
                'opsi_b'        => 'cin >>',
                'opsi_c'        => 'read()',
                'opsi_d'        => 'scanf()',
                'jawaban_benar' => 'b',
            ],
            [
                'soal'          => 'Apa kegunaan dari "endl" dalam pernyataan "cout << \"Halo\" << endl;"?',
                'opsi_a'        => 'Mengakhiri program',
                'opsi_b'        => 'Menambahkan spasi',
                'opsi_c'        => 'Memindahkan kursor ke baris baru (newline)',
                'opsi_d'        => 'Mengosongkan variabel',
                'jawaban_benar' => 'c',
            ],
            [
                'soal'          => 'Tipe data apa yang digunakan untuk menyimpan bilangan bulat di C++?',
                'opsi_a'        => 'float',
                'opsi_b'        => 'string',
                'opsi_c'        => 'bool',
                'opsi_d'        => 'int',
                'jawaban_benar' => 'd',
            ],
            [
                'soal'          => 'Apa yang akan dihasilkan oleh program berikut?\n\nint x = 5;\nint y = 3;\ncout << x + y;',
                'opsi_a'        => '53',
                'opsi_b'        => '8',
                'opsi_c'        => 'x + y',
                'opsi_d'        => 'Error kompilasi',
                'jawaban_benar' => 'b',
            ],
            [
                'soal'          => 'Pernyataan mana yang benar tentang fungsi main() di C++?',
                'opsi_a'        => 'Program C++ bisa berjalan tanpa fungsi main()',
                'opsi_b'        => 'Fungsi main() adalah titik awal eksekusi program C++',
                'opsi_c'        => 'Fungsi main() harus selalu mengembalikan nilai string',
                'opsi_d'        => 'Nama fungsi main() bisa diganti sesuka hati',
                'jawaban_benar' => 'b',
            ],
            [
                'soal'          => 'Apa arti dari "using namespace std;" dalam program C++?',
                'opsi_a'        => 'Membuat program berjalan lebih cepat',
                'opsi_b'        => 'Mendeklarasikan variabel baru bernama std',
                'opsi_c'        => 'Memungkinkan penggunaan elemen standar C++ (seperti cout, cin) tanpa awalan "std::"',
                'opsi_d'        => 'Mengimpor semua library eksternal',
                'jawaban_benar' => 'c',
            ],
        ];

        foreach ($soal as $item) {
            DB::table('questions')->insert(array_merge($item, [
                'level_id'   => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $this->command->info('✅ 10 soal latihan Level 1 berhasil ditambahkan!');
    }
}
