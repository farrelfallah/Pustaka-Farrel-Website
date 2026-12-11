<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Buku;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // DATA KATEGORI
        // =====================================

        $kategori = [
            'Novel',
            'Teknologi',
            'Pendidikan',
            'Pengembangan Diri',
            'Sejarah'
        ];

        $kategoriId = [];

        foreach ($kategori as $nama) {
            $data = Kategori::firstOrCreate([
                'nama_kategori' => $nama
            ]);

            $kategoriId[$nama] = $data->id;
        }

        // =====================================
        // DATA 15 BUKU
        // =====================================

        $buku = [

            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'kategori_id' => $kategoriId['Novel'],
                'stok' => 5,
                'gambar' => 'buku1.jpg',
                'deskripsi' => 'Laskar Pelangi menceritakan perjuangan sepuluh anak Belitung dalam memperoleh pendidikan. Kisah ini menggambarkan persahabatan, semangat belajar, keterbatasan ekonomi, dan perjuangan meraih cita-cita.'
            ],

            [
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'kategori_id' => $kategoriId['Novel'],
                'stok' => 5,
                'gambar' => 'buku2.jpg',
                'deskripsi' => 'Bumi Manusia mengisahkan kehidupan Minke, seorang pemuda pribumi terpelajar pada masa kolonial Belanda. Cerita ini mengangkat pendidikan, ketidakadilan sosial, diskriminasi, dan perjuangan memperoleh kebebasan.'
            ],

            [
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2009,
                'kategori_id' => $kategoriId['Novel'],
                'stok' => 4,
                'gambar' => 'buku3.jpg',
                'deskripsi' => 'Negeri 5 Menara menceritakan perjalanan Alif dan lima sahabatnya di Pondok Madani. Mereka memiliki impian besar dan saling menguatkan dengan semboyan Man Jadda Wajada, yang berarti siapa yang bersungguh-sungguh akan berhasil.'
            ],

            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2018,
                'kategori_id' => $kategoriId['Pengembangan Diri'],
                'stok' => 5,
                'gambar' => 'buku4.jpg',
                'deskripsi' => 'Atomic Habits membahas cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk melalui perubahan kecil yang dilakukan secara konsisten. Buku ini memperkenalkan empat hukum perubahan perilaku untuk membantu seseorang mencapai perkembangan jangka panjang.'
            ],

            [
                'judul' => 'Rich Dad Poor Dad',
                'penulis' => 'Robert T. Kiyosaki',
                'penerbit' => 'Plata Publishing',
                'tahun_terbit' => 1997,
                'kategori_id' => $kategoriId['Pengembangan Diri'],
                'stok' => 5,
                'gambar' => 'buku5.jpg',
                'deskripsi' => 'Rich Dad Poor Dad membahas perbedaan pola pikir keuangan antara dua figur ayah. Buku ini memperkenalkan konsep aset, kewajiban, investasi, pendidikan finansial, dan pentingnya memahami cara kerja uang.'
            ],

            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2018,
                'kategori_id' => $kategoriId['Pengembangan Diri'],
                'stok' => 5,
                'gambar' => 'buku6.jpg',
                'deskripsi' => 'Filosofi Teras memperkenalkan filsafat Stoisisme sebagai panduan menghadapi kehidupan modern. Pembahasannya meliputi pengendalian emosi, membedakan hal yang dapat dan tidak dapat dikendalikan, serta membangun ketenangan pikiran.'
            ],

            [
                'judul' => 'Clean Code',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2008,
                'kategori_id' => $kategoriId['Teknologi'],
                'stok' => 5,
                'gambar' => 'buku7.jpg',
                'deskripsi' => 'Clean Code membahas prinsip dan praktik penulisan kode program yang bersih, mudah dibaca, dan mudah dipelihara. Materinya mencakup penamaan variabel, fungsi, komentar, struktur kode, pengujian, serta perbaikan kode.'
            ],

            [
                'judul' => 'The Pragmatic Programmer',
                'penulis' => 'David Thomas',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 1999,
                'kategori_id' => $kategoriId['Teknologi'],
                'stok' => 5,
                'gambar' => 'buku8.jpg',
                'deskripsi' => 'The Pragmatic Programmer membahas pola pikir dan praktik profesional dalam pengembangan perangkat lunak. Topiknya meliputi tanggung jawab programmer, otomatisasi, penggunaan alat pengembangan, pengelolaan perubahan, dan peningkatan kualitas perangkat lunak.'
            ],

            [
                'judul' => 'Python Crash Course',
                'penulis' => 'Eric Matthes',
                'penerbit' => 'No Starch Press',
                'tahun_terbit' => 2015,
                'kategori_id' => $kategoriId['Teknologi'],
                'stok' => 5,
                'gambar' => 'buku9.jpg',
                'deskripsi' => 'Python Crash Course merupakan buku pengantar pemrograman Python. Materinya mencakup variabel, tipe data, list, percabangan, perulangan, fungsi, class, pengujian kode, serta pembuatan proyek pemrograman.'
            ],

            [
                'judul' => 'Dasar-Dasar Pemrograman',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Andi',
                'tahun_terbit' => 2018,
                'kategori_id' => $kategoriId['Teknologi'],
                'stok' => 5,
                'gambar' => 'buku10.jpg',
                'deskripsi' => 'Buku ini membahas konsep dasar pemrograman, algoritma, variabel, tipe data, operator, percabangan, perulangan, dan fungsi sebagai dasar untuk memahami pengembangan program komputer.'
            ],

            [
                'judul' => 'Sejarah Dunia',
                'penulis' => 'E. H. Gombrich',
                'penerbit' => 'Pustaka Pelajar',
                'tahun_terbit' => 2005,
                'kategori_id' => $kategoriId['Sejarah'],
                'stok' => 5,
                'gambar' => 'buku11.jpg',
                'deskripsi' => 'Sejarah Dunia menyajikan perjalanan sejarah manusia dari peradaban kuno hingga perkembangan masyarakat modern. Buku ini membahas berbagai peristiwa, tokoh, kebudayaan, dan perubahan peradaban.'
            ],

            [
                'judul' => 'Sapiens',
                'penulis' => 'Yuval Noah Harari',
                'penerbit' => 'Harper',
                'tahun_terbit' => 2011,
                'kategori_id' => $kategoriId['Sejarah'],
                'stok' => 5,
                'gambar' => 'buku12.jpg',
                'deskripsi' => 'Sapiens membahas sejarah perkembangan manusia sejak kemunculan Homo sapiens. Pembahasannya meliputi Revolusi Kognitif, Revolusi Pertanian, pembentukan masyarakat, perkembangan ekonomi, ilmu pengetahuan, dan dunia modern.'
            ],

            [
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2014,
                'kategori_id' => $kategoriId['Novel'],
                'stok' => 5,
                'gambar' => 'buku13.jpg',
                'deskripsi' => 'Bumi merupakan novel fantasi yang menceritakan petualangan Raib, Seli, dan Ali. Mereka menemukan rahasia dunia paralel dan menghadapi berbagai petualangan yang menguji persahabatan serta keberanian.'
            ],

            [
                'judul' => 'Matematika Dasar',
                'penulis' => 'Sukino',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2017,
                'kategori_id' => $kategoriId['Pendidikan'],
                'stok' => 5,
                'gambar' => 'buku14.jpg',
                'deskripsi' => 'Buku ini membahas materi matematika dasar, mulai dari operasi bilangan, aljabar, persamaan, fungsi, geometri, hingga penerapan matematika untuk membantu menyelesaikan permasalahan sehari-hari.'
            ],

            [
                'judul' => 'Belajar Laravel untuk Pemula',
                'penulis' => 'Tim PustakaFarrel',
                'penerbit' => 'PustakaFarrel',
                'tahun_terbit' => 2026,
                'kategori_id' => $kategoriId['Teknologi'],
                'stok' => 5,
                'gambar' => 'buku15.jpg',
                'deskripsi' => 'Buku pengantar Laravel untuk pemula yang membahas instalasi framework, routing, controller, model, migration, database, autentikasi, Blade Template, dan pengembangan aplikasi web.'
            ],

        ];

        // =====================================
        // SIMPAN DATA BUKU
        // =====================================

        foreach ($buku as $item) {

            Buku::updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );

        }
    }
}