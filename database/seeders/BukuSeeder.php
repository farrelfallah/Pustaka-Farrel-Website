<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $bukus = [

            [
                'id' => 1,
                'kategori_id' => 1,
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 5,
                'gambar' => 'buku1.jpg',
                'genre' => 'Novel, Pendidikan, Persahabatan',
                'deskripsi' => 'Laskar Pelangi menceritakan perjuangan sepuluh anak dari keluarga sederhana di Belitung dalam memperoleh pendidikan. Bersama guru mereka, Bu Muslimah dan Pak Harfan, anak-anak tersebut menghadapi keterbatasan fasilitas sekolah, kemiskinan, serta berbagai tantangan hidup. Kisah ini menggambarkan arti persahabatan, pendidikan, kerja keras, dan keberanian dalam mengejar cita-cita.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - SEKOLAH YANG PENUH PERJUANGAN

Cerita dimulai dari sebuah sekolah Muhammadiyah sederhana di Belitung. Sekolah tersebut menghadapi ancaman ditutup karena jumlah murid yang sangat sedikit. Harapan sekolah muncul ketika seorang murid terakhir datang sehingga kegiatan belajar dapat dimulai.

BAB 2 - PERSAHABATAN SEPULUH ANAK

Sepuluh anak dengan latar belakang keluarga dan karakter berbeda mulai membangun persahabatan. Mereka menghadapi kehidupan yang penuh keterbatasan, tetapi tetap mempunyai semangat untuk belajar dan bermain bersama.

BAB 3 - GURU DAN PENDIDIKAN

Bu Muslimah dan Pak Harfan menjadi sosok penting dalam kehidupan para murid. Keduanya mengajarkan bahwa pendidikan bukan sekadar mendapatkan nilai, melainkan membangun karakter, keberanian, dan harapan.

BAB 4 - BAKAT DAN IMPIAN

Setiap anak mempunyai kelebihan masing-masing. Lintang dikenal memiliki kecerdasan luar biasa, Mahar mempunyai kreativitas seni, sedangkan Ikal memiliki rasa ingin tahu dan impian yang besar.

BAB 5 - MENGHADAPI TANTANGAN

Para murid menghadapi berbagai kesulitan, mulai dari masalah ekonomi keluarga hingga persaingan dengan sekolah yang lebih lengkap fasilitasnya. Namun, persahabatan dan semangat belajar membuat mereka terus bertahan.

BAB 6 - MAKNA PERJUANGAN

Kisah Laskar Pelangi mengajarkan bahwa kondisi ekonomi bukan alasan untuk berhenti bermimpi. Pendidikan, persahabatan, dan ketekunan menjadi kekuatan untuk mengubah masa depan.

PESAN MORAL:
Jangan menyerah pada keadaan. Pendidikan dan impian dapat menjadi jalan untuk menciptakan kehidupan yang lebih baik.
TEXT,
            ],

            [
                'id' => 2,
                'kategori_id' => 1,
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'stok' => 5,
                'gambar' => 'buku2.jpg',
                'genre' => 'Novel, Sejarah, Sastra',
                'deskripsi' => 'Bumi Manusia mengisahkan kehidupan Minke, seorang pemuda pribumi terpelajar pada masa kolonial Belanda. Melalui pertemuannya dengan Annelies dan keluarga Mellema, Minke mulai memahami ketidakadilan hukum, diskriminasi rasial, serta ketimpangan sosial dalam masyarakat kolonial.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - KEHIDUPAN MINKE

Minke merupakan seorang pemuda pribumi yang memperoleh pendidikan di sekolah Belanda. Pendidikan tersebut membuatnya memiliki wawasan luas dan kemampuan berpikir kritis. Ia mulai melihat perbedaan perlakuan antara masyarakat Eropa dan masyarakat pribumi.

BAB 2 - PERTEMUAN DENGAN KELUARGA MELLEMA

Minke mengenal keluarga Mellema, khususnya Nyai Ontosoroh dan putrinya, Annelies. Pertemuan ini mengubah cara pandangnya terhadap masyarakat dan hubungan sosial pada masa kolonial.

BAB 3 - NYAI ONTOSOROH

Nyai Ontosoroh merupakan perempuan yang kuat, cerdas, dan mandiri. Meskipun kedudukannya dipandang rendah oleh masyarakat kolonial, ia mempunyai kemampuan mengelola usaha dan memahami kehidupan dengan sangat baik.

BAB 4 - CINTA DAN KETIDAKADILAN

Hubungan Minke dan Annelies menghadapi berbagai masalah karena perbedaan status sosial dan aturan hukum kolonial. Persoalan keluarga Mellema memperlihatkan bagaimana hukum dapat digunakan untuk mempertahankan kepentingan golongan tertentu.

BAB 5 - PERJUANGAN HAK

Minke mulai memahami bahwa pendidikan dan kecerdasan saja tidak selalu cukup untuk melawan ketidakadilan. Ia harus berhadapan dengan sistem hukum dan kekuasaan kolonial.

BAB 6 - MAKNA KEMANUSIAAN

Novel ini menggambarkan perjuangan mempertahankan martabat manusia, kebebasan, cinta, dan keadilan dalam masyarakat yang diskriminatif.

PESAN MORAL:
Setiap manusia mempunyai martabat dan hak yang harus dihormati tanpa memandang asal-usul maupun status sosial.
TEXT,
            ],

            [
                'id' => 3,
                'kategori_id' => 1,
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2009,
                'stok' => 4,
                'gambar' => 'buku3.jpg',
                'genre' => 'Novel, Pendidikan, Motivasi',
                'deskripsi' => 'Negeri 5 Menara menceritakan perjalanan Alif Fikri yang melanjutkan pendidikan di Pondok Madani. Bersama lima sahabatnya yang dikenal sebagai Sahibul Menara, Alif belajar tentang persahabatan, kedisiplinan, pengorbanan, dan kekuatan cita-cita.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - PERJALANAN ALIF

Alif Fikri mempunyai impian untuk melanjutkan pendidikan ke sekolah yang diinginkannya. Namun, keinginan keluarga membawanya ke Pondok Madani, sebuah pesantren modern di Jawa Timur.

BAB 2 - KEHIDUPAN PONDOK

Alif mulai beradaptasi dengan kehidupan pesantren yang memiliki aturan ketat. Kegiatan sehari-hari dipenuhi dengan belajar, beribadah, latihan bahasa, dan kedisiplinan.

BAB 3 - SAHIBUL MENARA

Alif bertemu lima sahabat, yaitu Raja, Said, Dulmajid, Atang, dan Baso. Mereka sering berkumpul di bawah menara masjid untuk membicarakan masa depan dan cita-cita.

BAB 4 - MAN JADDA WAJADA

Para santri memperoleh pelajaran penting tentang kesungguhan dalam berusaha. Ungkapan Man Jadda Wajada menjadi motivasi utama mereka untuk terus belajar dan bekerja keras.

BAB 5 - MENGEJAR CITA-CITA

Setiap anggota Sahibul Menara mempunyai impian yang berbeda. Mereka saling memberikan semangat meskipun harus menghadapi berbagai ujian dan pengorbanan.

BAB 6 - PERSAHABATAN DAN MASA DEPAN

Pengalaman di pesantren membentuk karakter Alif dan sahabat-sahabatnya. Mereka belajar bahwa cita-cita memerlukan usaha, kesabaran, dan keyakinan.

PESAN MORAL:
Man Jadda Wajada: siapa yang bersungguh-sungguh akan berhasil.
TEXT,
            ],

            [
                'id' => 4,
                'kategori_id' => 4,
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2018,
                'stok' => 5,
                'gambar' => 'buku4.jpg',
                'genre' => 'Pengembangan Diri, Produktivitas',
                'deskripsi' => 'Atomic Habits membahas bagaimana perubahan kecil yang dilakukan secara konsisten dapat menghasilkan perubahan besar dalam kehidupan. James Clear menjelaskan cara membangun kebiasaan baik, mengurangi kebiasaan buruk, serta menciptakan sistem yang mendukung perkembangan diri.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - KEKUATAN PERUBAHAN KECIL

Perubahan besar tidak selalu dimulai dari tindakan besar. Kebiasaan kecil yang dilakukan setiap hari dapat memberikan dampak yang signifikan dalam jangka panjang.

BAB 2 - IDENTITAS DAN KEBIASAAN

Perubahan perilaku akan lebih kuat jika seseorang menghubungkannya dengan identitas dirinya. Bukan hanya berusaha mencapai hasil, tetapi juga membangun karakter sebagai orang yang ingin dicapai.

BAB 3 - EMPAT TAHAP KEBIASAAN

Kebiasaan terbentuk melalui empat tahap, yaitu isyarat, keinginan, respons, dan penghargaan. Memahami proses ini membantu seseorang mengelola perilakunya.

BAB 4 - MEMBANGUN KEBIASAAN BAIK

Kebiasaan baik dapat dibangun dengan membuatnya terlihat, menarik, mudah dilakukan, dan memuaskan.

BAB 5 - MENGHILANGKAN KEBIASAAN BURUK

Sebaliknya, kebiasaan buruk dapat dikurangi dengan membuatnya tidak terlihat, tidak menarik, sulit dilakukan, dan tidak memuaskan.

BAB 6 - KONSISTENSI

Keberhasilan bukan hanya ditentukan oleh motivasi sesaat. Sistem dan rutinitas yang konsisten lebih penting untuk menjaga perubahan jangka panjang.

PESAN MORAL:
Mulailah dari perubahan kecil dan lakukan secara konsisten.
TEXT,
            ],

            [
                'id' => 5,
                'kategori_id' => 4,
                'judul' => 'Rich Dad Poor Dad',
                'penulis' => 'Robert T. Kiyosaki',
                'penerbit' => 'Plata Publishing',
                'tahun_terbit' => 1997,
                'stok' => 5,
                'gambar' => 'buku5.jpg',
                'genre' => 'Keuangan, Bisnis, Pengembangan Diri',
                'deskripsi' => 'Rich Dad Poor Dad memperkenalkan konsep literasi keuangan melalui perbandingan dua pola pikir mengenai uang, pekerjaan, aset, dan kewajiban. Buku ini mengajak pembaca memahami pentingnya pendidikan keuangan dan pengelolaan aset.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - DUA POLA PIKIR

Penulis menceritakan pengalaman belajar dari dua sosok ayah dengan pandangan berbeda mengenai pendidikan, pekerjaan, dan uang.

BAB 2 - PENTINGNYA LITERASI KEUANGAN

Memahami cara uang bekerja merupakan bagian penting dalam kehidupan. Seseorang perlu mengetahui perbedaan antara pendapatan, pengeluaran, aset, dan kewajiban.

BAB 3 - ASET DAN KEWAJIBAN

Buku ini menekankan pentingnya memahami perbedaan aset dan kewajiban dalam pengelolaan keuangan pribadi.

BAB 4 - BEKERJA UNTUK BELAJAR

Pekerjaan tidak hanya dipandang sebagai sumber penghasilan, tetapi juga sebagai kesempatan mengembangkan keterampilan dan pengetahuan.

BAB 5 - MENGEMBANGKAN KEMAMPUAN

Kemampuan mengelola keuangan, memahami bisnis, dan mengambil keputusan merupakan keterampilan yang perlu dikembangkan.

BAB 6 - KESADARAN FINANSIAL

Pembaca diajak untuk lebih sadar terhadap keputusan keuangan dan tidak hanya bergantung pada penghasilan dari pekerjaan.

PESAN MORAL:
Pendidikan keuangan membantu seseorang mengambil keputusan yang lebih bijak mengenai uang dan masa depan.
TEXT,
            ],

            [
                'id' => 6,
                'kategori_id' => 4,
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2018,
                'stok' => 5,
                'gambar' => 'buku6.jpg',
                'genre' => 'Filsafat, Pengembangan Diri',
                'deskripsi' => 'Filosofi Teras mengenalkan filsafat Stoisisme sebagai cara menghadapi kehidupan dengan lebih tenang. Buku ini membahas pengendalian diri, pengelolaan emosi, serta kemampuan membedakan hal-hal yang dapat dan tidak dapat dikendalikan.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - MENGENAL STOISISME

Stoisisme merupakan filsafat yang mengajarkan manusia untuk menggunakan akal sehat dalam menghadapi berbagai keadaan kehidupan.

BAB 2 - DI BAWAH KENDALI KITA

Tidak semua hal dapat dikendalikan. Tindakan, penilaian, dan keputusan pribadi merupakan hal yang dapat diusahakan, sedangkan pendapat orang lain dan banyak peristiwa eksternal berada di luar kendali.

BAB 3 - MENGELOLA EMOSI

Emosi sering muncul dari penilaian seseorang terhadap suatu peristiwa. Dengan mengubah cara pandang, seseorang dapat memberikan respons yang lebih bijak.

BAB 4 - MENGHADAPI MASALAH

Masalah tidak selalu dapat dihindari. Namun, seseorang dapat memilih sikap dan tindakan yang tepat ketika menghadapinya.

BAB 5 - HUBUNGAN SOSIAL

Filosofi Stoisisme juga mengajarkan pentingnya memperlakukan orang lain secara adil dan memahami bahwa setiap orang memiliki keterbatasan.

BAB 6 - HIDUP DENGAN BIJAKSANA

Ketenangan bukan berarti tidak mempunyai masalah. Ketenangan muncul ketika seseorang mampu mengendalikan responsnya terhadap masalah.

PESAN MORAL:
Fokuslah pada hal yang bisa kamu kendalikan dan terimalah hal yang berada di luar kendalimu.
TEXT,
            ],

            [
                'id' => 7,
                'kategori_id' => 2,
                'judul' => 'Clean Code',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2008,
                'stok' => 5,
                'gambar' => 'buku7.jpg',
                'genre' => 'Pemrograman, Teknologi',
                'deskripsi' => 'Clean Code membahas prinsip penulisan kode program yang bersih, mudah dibaca, mudah dipahami, dan mudah dipelihara. Buku ini memberikan panduan mengenai penamaan variabel, fungsi, struktur program, pengujian, serta refactoring.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - KODE YANG BAIK

Kode program bukan hanya harus berjalan, tetapi juga harus mudah dipahami oleh programmer lain. Kualitas kode berpengaruh terhadap pemeliharaan perangkat lunak.

BAB 2 - PENAMAAN

Nama variabel, fungsi, dan kelas harus menggambarkan tujuan penggunaannya. Penamaan yang jelas mengurangi kesalahpahaman.

BAB 3 - FUNGSI

Fungsi sebaiknya mempunyai tanggung jawab yang jelas. Fungsi yang terlalu panjang dan melakukan banyak hal akan lebih sulit dipahami dan diuji.

BAB 4 - KOMENTAR

Komentar digunakan untuk memberikan penjelasan tambahan ketika diperlukan. Kode yang jelas sebaiknya tidak bergantung pada terlalu banyak komentar.

BAB 5 - STRUKTUR PROGRAM

Program sebaiknya dibagi menjadi bagian-bagian kecil dengan tanggung jawab yang terorganisasi.

BAB 6 - TESTING DAN REFACTORING

Pengujian membantu memastikan program bekerja sebagaimana mestinya. Refactoring membantu memperbaiki struktur kode tanpa mengubah perilaku yang diharapkan.

PESAN MORAL:
Tulislah kode yang bukan hanya dapat dijalankan, tetapi juga dapat dibaca dan dipelihara.
TEXT,
            ],

            [
                'id' => 8,
                'kategori_id' => 2,
                'judul' => 'The Pragmatic Programmer',
                'penulis' => 'David Thomas',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 1999,
                'stok' => 5,
                'gambar' => 'buku8.jpg',
                'genre' => 'Pemrograman, Teknologi',
                'deskripsi' => 'The Pragmatic Programmer membahas pola pikir dan praktik profesional dalam pengembangan perangkat lunak. Pembaca diajak menjadi programmer yang mandiri, adaptif, bertanggung jawab, dan terus mengembangkan keterampilan.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - SIKAP SEORANG PROGRAMMER

Seorang programmer perlu mempunyai rasa tanggung jawab terhadap kualitas pekerjaan. Sikap profesional dimulai dari kepedulian terhadap hasil yang dibuat.

BAB 2 - MENGHINDARI DUPLIKASI

Kode dan informasi yang berulang dapat menyebabkan masalah ketika sistem dikembangkan. Prinsip DRY (Don't Repeat Yourself) mendorong pengelolaan informasi secara terpusat.

BAB 3 - MEMBANGUN SISTEM YANG FLEKSIBEL

Programmer harus membuat perangkat lunak yang mudah disesuaikan ketika kebutuhan berubah.

BAB 4 - OTOMATISASI

Pekerjaan berulang dapat dibantu melalui otomatisasi agar proses pengembangan menjadi lebih efisien dan konsisten.

BAB 5 - PENGUJIAN

Pengujian diperlukan untuk menemukan kesalahan dan memastikan perangkat lunak memenuhi kebutuhan.

BAB 6 - BELAJAR SEPANJANG WAKTU

Dunia teknologi terus berkembang. Programmer perlu terus mempelajari bahasa, alat, dan pendekatan baru.

PESAN MORAL:
Jadilah programmer yang bertanggung jawab, terus belajar, dan mampu menyesuaikan diri terhadap perubahan.
TEXT,
            ],

            [
                'id' => 9,
                'kategori_id' => 2,
                'judul' => 'Python Crash Course',
                'penulis' => 'Eric Matthes',
                'penerbit' => 'No Starch Press',
                'tahun_terbit' => 2015,
                'stok' => 5,
                'gambar' => 'buku9.jpg',
                'genre' => 'Pemrograman, Python',
                'deskripsi' => 'Python Crash Course merupakan buku pengantar pemrograman Python yang membahas dasar bahasa pemrograman, struktur data, fungsi, kelas, pengujian, dan pembuatan proyek aplikasi.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - PENGENALAN PYTHON

Pembaca diperkenalkan dengan Python sebagai bahasa pemrograman yang dapat digunakan untuk membuat berbagai jenis aplikasi.

BAB 2 - VARIABEL DAN TIPE DATA

Materi menjelaskan variabel, string, angka, serta cara menyimpan dan mengolah data.

BAB 3 - LIST DAN PERULANGAN

Pembaca mempelajari penggunaan list, pengaksesan elemen, serta perulangan untuk menjalankan instruksi berulang kali.

BAB 4 - PERCABANGAN DAN FUNGSI

Materi mencakup penggunaan if, elif, else, serta pembuatan fungsi agar program lebih terorganisasi.

BAB 5 - DICTIONARY DAN KELAS

Pembaca belajar mengelola data dengan dictionary dan mengenal pemrograman berorientasi objek melalui class.

BAB 6 - MEMBUAT PROYEK

Buku mengajak pembaca menerapkan konsep pemrograman melalui proyek seperti permainan sederhana, visualisasi data, dan aplikasi web.

PESAN MORAL:
Kemampuan pemrograman berkembang melalui latihan dan pembuatan proyek secara langsung.
TEXT,
            ],

            [
                'id' => 10,
                'kategori_id' => 2,
                'judul' => 'Dasar-Dasar Pemrograman',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Andi',
                'tahun_terbit' => 2018,
                'stok' => 5,
                'gambar' => 'buku10.jpg',
                'genre' => 'Pemrograman, Pendidikan',
                'deskripsi' => 'Buku ini membahas konsep dasar pemrograman, algoritma, variabel, tipe data, operator, percabangan, perulangan, dan fungsi sebagai fondasi untuk mempelajari bahasa pemrograman.',
                'isi' => <<<'TEXT'
RINGKASAN MATERI BUKU

BAB 1 - PENGENALAN PEMROGRAMAN

Pemrograman merupakan proses menyusun instruksi agar komputer dapat menjalankan tugas tertentu.

BAB 2 - ALGORITMA

Algoritma adalah urutan langkah logis dan sistematis untuk menyelesaikan masalah. Algoritma dapat disajikan melalui deskripsi, pseudocode, atau flowchart.

BAB 3 - VARIABEL DAN TIPE DATA

Variabel digunakan untuk menyimpan informasi. Tipe data menentukan jenis nilai yang dapat disimpan, seperti bilangan bulat, desimal, karakter, dan teks.

BAB 4 - OPERATOR

Operator digunakan untuk melakukan perhitungan, perbandingan, dan operasi logika dalam program.

BAB 5 - PERCABANGAN

Percabangan memungkinkan program memilih tindakan berdasarkan kondisi tertentu.

BAB 6 - PERULANGAN

Perulangan digunakan untuk menjalankan instruksi berulang kali selama kondisi yang ditentukan terpenuhi.

BAB 7 - FUNGSI

Fungsi membantu membagi program menjadi bagian yang lebih kecil dan dapat digunakan kembali.

BAB 8 - PEMECAHAN MASALAH

Kemampuan membuat program berkembang dengan memahami masalah, menyusun algoritma, menulis kode, dan melakukan pengujian.

PESAN MORAL:
Kuasai dasar algoritma dan logika sebelum mempelajari pemrograman yang lebih kompleks.
TEXT,
            ],

            [
                'id' => 11,
                'kategori_id' => 5,
                'judul' => 'Sejarah Dunia',
                'penulis' => 'E. H. Gombrich',
                'penerbit' => 'Pustaka Pelajar',
                'tahun_terbit' => 2005,
                'stok' => 5,
                'gambar' => 'buku11.jpg',
                'genre' => 'Sejarah, Pengetahuan',
                'deskripsi' => 'Buku Sejarah Dunia menyajikan perjalanan sejarah manusia dari peradaban kuno hingga perkembangan dunia modern. Pembaca diajak mengenal berbagai peristiwa, kebudayaan, dan perubahan masyarakat.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - AWAL PERADABAN

Manusia mulai membangun kehidupan berkelompok, mengembangkan pertanian, dan membentuk permukiman yang menjadi dasar perkembangan peradaban.

BAB 2 - PERADABAN KUNO

Berbagai peradaban berkembang di Mesopotamia, Mesir, Yunani, dan wilayah lainnya. Setiap peradaban memberikan sumbangan terhadap ilmu pengetahuan, budaya, dan pemerintahan.

BAB 3 - DUNIA KLASIK

Perkembangan pemikiran, perdagangan, politik, dan kebudayaan membentuk masyarakat di berbagai wilayah.

BAB 4 - ABAD PERTENGAHAN

Perubahan politik, penyebaran agama, perdagangan, serta perkembangan ilmu pengetahuan membentuk sejarah berbagai bangsa.

BAB 5 - PENJELAJAHAN DAN PERUBAHAN

Perjalanan penjelajahan, perdagangan, dan hubungan antarwilayah memperluas interaksi masyarakat dunia.

BAB 6 - DUNIA MODERN

Revolusi ilmu pengetahuan, industri, dan perubahan politik mengubah kehidupan masyarakat secara besar-besaran.

PESAN MORAL:
Memahami sejarah membantu manusia belajar dari pengalaman masa lalu untuk menghadapi masa depan.
TEXT,
            ],

            [
                'id' => 12,
                'kategori_id' => 5,
                'judul' => 'Sapiens',
                'penulis' => 'Yuval Noah Harari',
                'penerbit' => 'Harper',
                'tahun_terbit' => 2011,
                'stok' => 5,
                'gambar' => 'buku12.jpg',
                'genre' => 'Sejarah, Antropologi, Sains',
                'deskripsi' => 'Sapiens membahas sejarah perkembangan manusia dari masa pemburu-pengumpul hingga terbentuknya masyarakat modern. Buku ini mengulas revolusi kognitif, revolusi pertanian, perkembangan peradaban, dan revolusi ilmiah.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - REVOLUSI KOGNITIF

Kemampuan manusia untuk berkomunikasi, bekerja sama, dan membangun gagasan bersama menjadi faktor penting dalam perkembangan Homo sapiens.

BAB 2 - MASA PEMBURU DAN PENGUMPUL

Pada masa awal, manusia hidup dengan berburu hewan dan mengumpulkan tumbuhan. Pola hidup mereka sangat bergantung pada lingkungan.

BAB 3 - REVOLUSI PERTANIAN

Perkembangan pertanian mengubah pola kehidupan manusia. Permukiman permanen dan produksi makanan memungkinkan terbentuknya masyarakat yang lebih besar.

BAB 4 - PEMBENTUKAN PERADABAN

Masyarakat mulai membangun sistem perdagangan, pemerintahan, kepercayaan, dan aturan bersama.

BAB 5 - REVOLUSI ILMIAH

Perkembangan ilmu pengetahuan dan metode penelitian mengubah cara manusia memahami alam dan dunia.

BAB 6 - MANUSIA MODERN

Teknologi, ekonomi, dan perubahan sosial membentuk kehidupan manusia modern dengan berbagai kemungkinan sekaligus tantangan.

PESAN MORAL:
Perjalanan manusia menunjukkan bahwa kerja sama, pengetahuan, dan perubahan sosial mempunyai peran besar dalam membentuk peradaban.
TEXT,
            ],

            [
                'id' => 13,
                'kategori_id' => 1,
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2014,
                'stok' => 5,
                'gambar' => 'buku13.jpg',
                'genre' => 'Novel, Fantasi, Petualangan',
                'deskripsi' => 'Bumi merupakan kisah petualangan fantasi tentang Raib, seorang remaja yang mempunyai kemampuan menghilang. Bersama Seli dan Ali, ia menemukan dunia paralel dan menghadapi berbagai petualangan yang mengubah kehidupannya.',
                'isi' => <<<'TEXT'
RINGKASAN ISI BUKU

BAB 1 - KEHIDUPAN RAIB

Raib merupakan seorang remaja yang menjalani kehidupan sehari-hari seperti anak sekolah pada umumnya. Namun, ia memiliki kemampuan khusus untuk menghilangkan dirinya.

BAB 2 - PERTEMUAN DENGAN SAHABAT

Raib berteman dengan Seli dan Ali. Ketiganya mempunyai karakter dan kemampuan yang berbeda, tetapi hubungan persahabatan mereka menjadi bagian penting dalam perjalanan cerita.

BAB 3 - DUNIA PARALEL

Raib mulai mengetahui bahwa terdapat dunia lain di luar dunia manusia yang selama ini dikenalnya.

BAB 4 - PETUALANGAN BARU

Bersama kedua sahabatnya, Raib menghadapi berbagai peristiwa yang memperkenalkan mereka pada kekuatan dan rahasia dunia paralel.

BAB 5 - KEKUATAN DAN TANGGUNG JAWAB

Kemampuan khusus yang dimiliki para tokoh bukan hanya menjadi kelebihan, tetapi juga membawa tanggung jawab dan tantangan.

BAB 6 - PERSAHABATAN

Perjalanan mereka menunjukkan pentingnya kerja sama, keberanian, dan kepercayaan ketika menghadapi keadaan yang sulit.

PESAN MORAL:
Keberanian, persahabatan, dan rasa percaya dapat membantu seseorang menghadapi tantangan yang tidak terduga.
TEXT,
            ],

            [
                'id' => 14,
                'kategori_id' => 3,
                'judul' => 'Matematika Dasar',
                'penulis' => 'Sukino',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2017,
                'stok' => 5,
                'gambar' => 'buku14.jpg',
                'genre' => 'Matematika, Pendidikan',
                'deskripsi' => 'Buku ini membahas materi dasar matematika sebagai fondasi untuk memahami perhitungan, bilangan, aljabar, persamaan, fungsi, geometri, dan pemecahan masalah.',
                'isi' => <<<'TEXT'
RINGKASAN MATERI BUKU

BAB 1 - BILANGAN

Mempelajari jenis bilangan, operasi penjumlahan, pengurangan, perkalian, dan pembagian. Materi ini menjadi dasar untuk menyelesaikan perhitungan matematika.

BAB 2 - PECAHAN DAN PERSENTASE

Pembaca mempelajari bentuk pecahan, desimal, dan persentase serta hubungan di antara ketiganya.

BAB 3 - ALJABAR

Aljabar menggunakan simbol dan variabel untuk mewakili bilangan. Materi mencakup bentuk aljabar dan operasi dasarnya.

BAB 4 - PERSAMAAN

Persamaan digunakan untuk menemukan nilai variabel yang memenuhi suatu hubungan matematika.

BAB 5 - FUNGSI

Fungsi menjelaskan hubungan antara suatu masukan dan keluaran. Materi mencakup konsep dasar fungsi dan penyajiannya.

BAB 6 - GEOMETRI

Geometri membahas bentuk, ukuran, sudut, luas, keliling, dan volume bangun.

BAB 7 - PENERAPAN MATEMATIKA

Konsep matematika diterapkan untuk menyelesaikan persoalan sehari-hari melalui perhitungan dan penalaran logis.

PESAN MORAL:
Matematika melatih ketelitian, kesabaran, dan kemampuan berpikir sistematis.
TEXT,
            ],

            [
                'id' => 15,
                'kategori_id' => 2,
                'judul' => 'Belajar Laravel untuk Pemula',
                'penulis' => 'Tim PustakaFarrel',
                'penerbit' => 'PustakaFarrel',
                'tahun_terbit' => 2026,
                'stok' => 5,
                'gambar' => 'buku15.jpg',
                'genre' => 'Pemrograman, Web Development',
                'deskripsi' => 'Buku pengantar Laravel yang membahas routing, controller, model, migration, database, Blade, autentikasi, dan pembuatan aplikasi web sederhana menggunakan framework Laravel.',
                'isi' => <<<'TEXT'
RINGKASAN MATERI BUKU

BAB 1 - PENGENALAN LARAVEL

Laravel merupakan framework PHP yang membantu pengembang membangun aplikasi web dengan struktur yang terorganisasi.

BAB 2 - INSTALASI DAN PERSIAPAN

Pembaca mempelajari persiapan PHP, Composer, database, dan instalasi Laravel untuk memulai proyek.

BAB 3 - ROUTING

Routing digunakan untuk menentukan alamat URL dan menghubungkannya dengan fungsi atau controller tertentu.

BAB 4 - CONTROLLER

Controller bertugas mengatur proses aplikasi dan menjadi penghubung antara permintaan pengguna, model, serta tampilan.

BAB 5 - MODEL DAN DATABASE

Model digunakan untuk berinteraksi dengan tabel database melalui Eloquent ORM. Materi juga mencakup migration untuk mengelola struktur database.

BAB 6 - BLADE TEMPLATE

Blade merupakan sistem template Laravel yang digunakan untuk membuat halaman dinamis dengan layout, section, include, dan perulangan.

BAB 7 - CRUD

Pembaca mempelajari proses Create, Read, Update, dan Delete untuk mengelola data aplikasi.

BAB 8 - AUTENTIKASI

Autentikasi digunakan untuk mengelola proses registrasi, login, logout, serta perlindungan halaman menggunakan middleware.

BAB 9 - MEMBANGUN APLIKASI

Seluruh materi diterapkan dalam pembuatan aplikasi web sederhana yang terhubung dengan database.

PESAN MORAL:
Belajar framework akan lebih mudah jika memahami dasar PHP, database, routing, dan pola MVC terlebih dahulu.
TEXT,
            ],

        ];

        foreach ($bukus as $data) {

            $id = $data['id'];

            // Pisahkan stok agar stok buku yang sudah ada
            // tidak kembali ke stok awal setiap seeder dijalankan.
            $stok = $data['stok'];

            unset($data['stok']);

            $data['updated_at'] = now();

            $bukuAda = DB::table('buku')
                ->where('id', $id)
                ->exists();

            if ($bukuAda) {

                // Memperbarui informasi dan isi buku saja.
                // Stok dan kategori yang sudah ada tetap dipertahankan.
                DB::table('buku')
                    ->where('id', $id)
                    ->update($data);

            } else {

                // Menambahkan buku jika belum ada.
                $data['stok'] = $stok;
                $data['created_at'] = now();

                DB::table('buku')->insert([
                    ...$data,
                    'kategori_id' => $data['kategori_id'],
                ]);
            }
        }
    }
}