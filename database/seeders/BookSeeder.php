<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $novels = [
            ['judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka'],
            ['judul' => 'Sang Pemimpi', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka'],
            ['judul' => 'Edensor', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka'],
            ['judul' => 'Maryamah Karpov', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka'],
            ['judul' => 'Bumi Manusia', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra'],
            ['judul' => 'Anak Semua Bangsa', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra'],
            ['judul' => 'Jejak Langkah', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra'],
            ['judul' => 'Rumah Kaca', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra'],
            ['judul' => 'Saman', 'pengarang' => 'Ayu Utami', 'penerbit' => 'Kepustakaan Populer Gramedia'],
            ['judul' => 'Larung', 'pengarang' => 'Ayu Utami', 'penerbit' => 'Kepustakaan Populer Gramedia'],
            ['judul' => 'Pulang', 'pengarang' => 'Leila S. Chudori', 'penerbit' => 'Kepustakaan Populer Gramedia'],
            ['judul' => 'Lelaki Tiga Warna', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra'],
            ['judul' => 'Cantik Itu Luka', 'pengarang' => 'Eka Kurniawan', 'penerbit' => 'Gramedia'],
            ['judul' => 'Man Tiger', 'pengarang' => 'Eka Kurniawan', 'penerbit' => 'Verso'],
            ['judul' => 'Seperti Dendam, Rindu Harus Dibayar Tuntas', 'pengarang' => 'Eka Kurniawan', 'penerbit' => 'Gramedia'],
            ['judul' => 'Dilan 1990', 'pengarang' => 'Pidi Baiq', 'penerbit' => 'Pastel Books'],
            ['judul' => 'Dilan 1991', 'pengarang' => 'Pidi Baiq', 'penerbit' => 'Pastel Books'],
            ['judul' => 'Milea', 'pengarang' => 'Pidi Baiq', 'penerbit' => 'Pastel Books'],
            ['judul' => 'Pernikahan Dini', 'pengarang' => 'Pidi Baiq', 'penerbit' => 'Pastel Books'],
            ['judul' => 'Rumah Lebah', 'pengarang' => 'Pidi Baiq', 'penerbit' => 'Pastel Books'],
            ['judul' => 'Negeri 5 Menara', 'pengarang' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia'],
            ['judul' => 'Ranah 3 Warna', 'pengarang' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia'],
            ['judul' => 'Rantau 1 Muara', 'pengarang' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia'],
            ['judul' => 'Pulang ke Pelabuhan', 'pengarang' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia'],
            ['judul' => 'Ayat-Ayat Cinta', 'pengarang' => 'Habiburrahman El Shirazy', 'penerbit' => 'Republika'],
            ['judul' => 'Ketika Cinta Bertasbih', 'pengarang' => 'Habiburrahman El Shirazy', 'penerbit' => 'Republika'],
            ['judul' => 'Dalam Mihrab Cinta', 'pengarang' => 'Habiburrahman El Shirazy', 'penerbit' => 'Republika'],
            ['judul' => 'Pudarnya Pesona Cleopatra', 'pengarang' => 'Habiburrahman El Shirazy', 'penerbit' => 'Republika'],
            ['judul' => 'Cinta Suci Zahrana', 'pengarang' => 'Habiburrahman El Shirazy', 'penerbit' => 'Republika'],
            ['judul' => 'Bumi', 'pengarang' => 'Tere Liye', 'penerbit' => 'Gramedia'],
            ['judul' => 'Bulan', 'pengarang' => 'Tere Liye', 'penerbit' => 'Gramedia'],
            ['judul' => 'Matahari', 'pengarang' => 'Tere Liye', 'penerbit' => 'Gramedia'],
            ['judul' => 'Bintang', 'pengarang' => 'Tere Liye', 'penerbit' => 'Gramedia'],
            ['judul' => 'Ceros dan Batozar', 'pengarang' => 'Tere Liye', 'penerbit' => 'Gramedia'],
            ['judul' => 'Burlian', 'pengarang' => 'Tere Liye', 'penerbit' => 'Gramedia'],
            ['judul' => 'Misteri Desa Penari', 'pengarang' => 'SimpleMan', 'penerbit' => 'Bukune'],
            ['judul' => 'Badai Pasti Berlalu', 'pengarang' => 'Marga T', 'penerbit' => 'Gramedia'],
            ['judul' => 'Layar Terkembang', 'pengarang' => 'Sutan Takdir Alisjahbana', 'penerbit' => 'Balai Pustaka'],
            ['judul' => 'Siti Nurbaya', 'pengarang' => 'Marah Rusli', 'penerbit' => 'Balai Pustaka'],
            ['judul' => 'Salah Asuhan', 'pengarang' => 'Abdul Muis', 'penerbit' => 'Balai Pustaka'],
            ['judul' => 'Tenggelamnya Kapal Van Der Wijck', 'pengarang' => 'Hamka', 'penerbit' => 'Gramedia'],
            ['judul' => 'Di Bawah Lindungan Kaabah', 'pengarang' => 'Hamka', 'penerbit' => 'Gramedia'],
            ['judul' => 'Merantau', 'pengarang' => 'Hamka', 'penerbit' => 'Gramedia'],
            ['judul' => 'Robohnya Surau Kami', 'pengarang' => 'Ali Akbar Navis', 'penerbit' => 'Gramedia'],
            ['judul' => 'Saman', 'pengarang' => 'Ayu Utami', 'penerbit' => 'KPG'],
            ['judul' => 'Suplemen', 'pengarang' => 'Djenar Maesa Ayu', 'penerbit' => 'Gramedia'],
            ['judul' => 'Jangan Main-Main dengan Kelaminmu', 'pengarang' => 'Djenar Maesa Ayu', 'penerbit' => 'Gramedia']
        ];

        $pelajaran = [
            ['judul' => 'Matematika untuk SMA Kelas X', 'pengarang' => 'Tim Guru Matematika', 'penerbit' => 'Erlangga'],
            ['judul' => 'Matematika untuk SMA Kelas XI', 'pengarang' => 'Tim Guru Matematika', 'penerbit' => 'Erlangga'],
            ['judul' => 'Matematika untuk SMA Kelas XII', 'pengarang' => 'Tim Guru Matematika', 'penerbit' => 'Erlangga'],
            ['judul' => 'Fisika untuk SMA Kelas X', 'pengarang' => 'Tim Guru Fisika', 'penerbit' => 'Erlangga'],
            ['judul' => 'Fisika untuk SMA Kelas XI', 'pengarang' => 'Tim Guru Fisika', 'penerbit' => 'Erlangga'],
            ['judul' => 'Fisika untuk SMA Kelas XII', 'pengarang' => 'Tim Guru Fisika', 'penerbit' => 'Erlangga'],
            ['judul' => 'Kimia untuk SMA Kelas X', 'pengarang' => 'Tim Guru Kimia', 'penerbit' => 'Erlangga'],
            ['judul' => 'Kimia untuk SMA Kelas XI', 'pengarang' => 'Tim Guru Kimia', 'penerbit' => 'Erlangga'],
            ['judul' => 'Kimia untuk SMA Kelas XII', 'pengarang' => 'Tim Guru Kimia', 'penerbit' => 'Erlangga'],
            ['judul' => 'Biologi untuk SMA Kelas X', 'pengarang' => 'Tim Guru Biologi', 'penerbit' => 'Erlangga'],
            ['judul' => 'Biologi untuk SMA Kelas XI', 'pengarang' => 'Tim Guru Biologi', 'penerbit' => 'Erlangga'],
            ['judul' => 'Biologi untuk SMA Kelas XII', 'pengarang' => 'Tim Guru Biologi', 'penerbit' => 'Erlangga'],
            ['judul' => 'Bahasa Indonesia Kelas X', 'pengarang' => 'Tim Guru Bahasa', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Bahasa Indonesia Kelas XI', 'pengarang' => 'Tim Guru Bahasa', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Bahasa Indonesia Kelas XII', 'pengarang' => 'Tim Guru Bahasa', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Bahasa Inggris Kelas X', 'pengarang' => 'Tim Guru Bahasa', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Bahasa Inggris Kelas XI', 'pengarang' => 'Tim Guru Bahasa', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Bahasa Inggris Kelas XII', 'pengarang' => 'Tim Guru Bahasa', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Sejarah Indonesia Kelas X', 'pengarang' => 'Tim Guru Sejarah', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Sejarah Indonesia Kelas XI', 'pengarang' => 'Tim Guru Sejarah', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Sejarah Indonesia Kelas XII', 'pengarang' => 'Tim Guru Sejarah', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Geografi Kelas X', 'pengarang' => 'Tim Guru Geografi', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Geografi Kelas XI', 'pengarang' => 'Tim Guru Geografi', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Geografi Kelas XII', 'pengarang' => 'Tim Guru Geografi', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Ekonomi Kelas X', 'pengarang' => 'Tim Guru Ekonomi', 'penerbit' => 'Erlangga'],
            ['judul' => 'Ekonomi Kelas XI', 'pengarang' => 'Tim Guru Ekonomi', 'penerbit' => 'Erlangga'],
            ['judul' => 'Ekonomi Kelas XII', 'pengarang' => 'Tim Guru Ekonomi', 'penerbit' => 'Erlangga'],
            ['judul' => 'Sosiologi Kelas X', 'pengarang' => 'Tim Guru Sosiologi', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Sosiologi Kelas XI', 'pengarang' => 'Tim Guru Sosiologi', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Sosiologi Kelas XII', 'pengarang' => 'Tim Guru Sosiologi', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Pendidikan Kewarganegaraan Kelas X', 'pengarang' => 'Tim Guru PKn', 'penerbit' => 'Erlangga'],
            ['judul' => 'Pendidikan Kewarganegaraan Kelas XI', 'pengarang' => 'Tim Guru PKn', 'penerbit' => 'Erlangga'],
            ['judul' => 'Pendidikan Kewarganegaraan Kelas XII', 'pengarang' => 'Tim Guru PKn', 'penerbit' => 'Erlangga'],
            ['judul' => 'Pendidikan Agama Islam Kelas X', 'pengarang' => 'Tim Guru Agama', 'penerbit' => 'Erlangga'],
            ['judul' => 'Pendidikan Agama Islam Kelas XI', 'pengarang' => 'Tim Guru Agama', 'penerbit' => 'Erlangga'],
            ['judul' => 'Pendidikan Agama Islam Kelas XII', 'pengarang' => 'Tim Guru Agama', 'penerbit' => 'Erlangga'],
            ['judul' => 'Seni Budaya Kelas X', 'pengarang' => 'Tim Guru Seni', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Seni Budaya Kelas XI', 'pengarang' => 'Tim Guru Seni', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Seni Budaya Kelas XII', 'pengarang' => 'Tim Guru Seni', 'penerbit' => 'Yudhistira'],
            ['judul' => 'Penjaskes Kelas X', 'pengarang' => 'Tim Guru Penjaskes', 'penerbit' => 'Erlangga'],
            ['judul' => 'Penjaskes Kelas XI', 'pengarang' => 'Tim Guru Penjaskes', 'penerbit' => 'Erlangga'],
            ['judul' => 'Penjaskes Kelas XII', 'pengarang' => 'Tim Guru Penjaskes', 'penerbit' => 'Erlangga'],
            ['judul' => 'TIK Kelas X', 'pengarang' => 'Tim Guru TIK', 'penerbit' => 'Erlangga'],
            ['judul' => 'TIK Kelas XI', 'pengarang' => 'Tim Guru TIK', 'penerbit' => 'Erlangga'],
            ['judul' => 'TIK Kelas XII', 'pengarang' => 'Tim Guru TIK', 'penerbit' => 'Erlangga']
        ];

        $referensi = [
            ['judul' => 'Kamus Besar Bahasa Indonesia', 'pengarang' => 'Tim KBBI', 'penerbit' => 'Balai Pustaka'],
            ['judul' => 'Kamus Inggris Indonesia', 'pengarang' => 'John M. Echols', 'penerbit' => 'Gramedia'],
            ['judul' => 'Kamus Indonesia Inggris', 'pengarang' => 'John M. Echols', 'penerbit' => 'Gramedia'],
            ['judul' => 'Atlas Dunia', 'pengarang' => 'Tim Kartografi', 'penerbit' => 'Gramedia'],
            ['judul' => 'Atlas Indonesia', 'pengarang' => 'Tim Kartografi', 'penerbit' => 'Gramedia'],
            ['judul' => 'Ensiklopedia IPA', 'pengarang' => 'Tim Ilmuwan', 'penerbit' => 'Erlangga'],
            ['judul' => 'Ensiklopedia IPS', 'pengarang' => 'Tim Sejarawan', 'penerbit' => 'Erlangga'],
            ['judul' => 'Ensiklopedia Umum', 'pengarang' => 'Tim Ensiklopedia', 'penerbit' => 'Gramedia']
        ];

        $availableImages = [
            '1771991955_covFL-12.jpg',
            '1771991968_Sang_Pemimpi_ofLeeOG.jpg',
            '1771992048_mtk-sma-kelas-10.png',
            '1771992058_BLK_FUSKX2021670148.jpg',
            '1771992092_Sejarah-Indonesia-Masa-awal-kemerdekaan-sampai-demokrasi-terpimpin.jpg',
            '1771992170_LiT-Planet-Luna-1.jpg',
            '1771992222_BLK_PK2020632608.jpg',
            '1771992261_C0045100110.png',
            '1771992412_96479_f.jpg',
            '1772002420_C0045100110.png'
        ];

        $allBooks = array_merge($novels, $pelajaran, $referensi);
        $books = [];

        foreach ($allBooks as $index => $bookData) {
            $randomImage = $availableImages[array_rand($availableImages)];
            
            $books[] = [
                'kode_buku' => 'BK' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'judul' => $bookData['judul'],
                'pengarang' => $bookData['pengarang'],
                'penerbit' => $bookData['penerbit'],
                'tahun_terbit' => rand(1990, 2023),
                'isbn' => '978' . rand(1000000000, 9999999999),
                'deskripsi' => 'Buku ' . $bookData['judul'] . ' karya ' . $bookData['pengarang'] . '. Penerbit ' . $bookData['penerbit'] . '.',
                'stok' => rand(1, 15),
                'kategori' => $index < count($novels) ? 'Novel' : ($index < count($novels) + count($pelajaran) ? 'Pelajaran' : 'Referensi'),
                'lokasi_rak' => chr(65 + floor($index / 10)) . (($index % 10) + 1),
                'status' => 'tersedia',
                'cover_image' => $randomImage
            ];
        }

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
