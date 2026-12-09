# Fresh Consultant

Website pelatihan K3 (Keselamatan dan Kesehatan Kerja) untuk konstruksi dan industri, dibangun dengan WordPress dan custom theme.

## Fitur Utama

- Katalog pelatihan dengan pencarian, filter, dan pengurutan.
- Pemisahan katalog Sertifikasi dan Non Sertifikasi.
- Pagination pada masing-masing bagian katalog.
- Halaman detail pelatihan: ringkasan, modul, persyaratan, fasilitas, jadwal, dan FAQ.
- Formulir pendaftaran tiga tahap dengan validasi dan penyimpanan ke database.
- Pengelolaan data pelatihan dan pendaftaran melalui Dashboard WordPress.
- Informasi kontak footer yang dapat diubah lewat Customizer.

## Struktur Tema

| File | Keterangan |
|---|---|
| `functions.php` | Pengaturan tema, katalog, filter, jadwal, dan kontak |
| `front-page.php` | Halaman beranda (hero, pencarian, filter, katalog) |
| `single-pelatihan.php` | Halaman detail pelatihan |
| `page-pendaftaran.php` | Halaman formulir pendaftaran |
| `page.php` | Template halaman statis (mis. Tentang Kami) |
| `header.php` | Header, menu, dan pencarian |
| `footer.php` | Footer, kontak, dan navigasi |
| `index.php` | Template dasar |
| `inc/post-types.php` | Custom Post Type Pelatihan dan meta box |
| `assets/css/main.css` | Seluruh tampilan antarmuka |
| `assets/js/main.js` | Filter, pagination, navigasi, dan formulir |
| `assets/js/admin.js` | Tambah/hapus baris jadwal di admin |

## Progress Hari ke-1

- Membuat custom theme Fresh Consultant.
- Membuat katalog dan detail pelatihan.
- Membuat formulir pendaftaran tiga tahap.
- Menambahkan validasi formulir menggunakan JavaScript.
- Menghubungkan formulir dengan WordPress AJAX.
- Menyimpan data pendaftaran ke database.
- Menampilkan data pendaftaran pada Dashboard WordPress.
- Membuat tampilan detail informasi pendaftaran.

## Progress Hari ke-2

- Mengembangkan Custom Post Type (CPT) Pelatihan untuk pengelolaan data program pelatihan.
- Menambahkan meta box untuk mengelola informasi detail pelatihan, meliputi tanggal, lokasi, biaya, dan kuota peserta.
- Mengintegrasikan informasi pelatihan secara dinamis pada halaman katalog.
- Menampilkan informasi detail pelatihan pada halaman detail program.
- Menghubungkan tombol pendaftaran dengan formulir berdasarkan program pelatihan yang dipilih.
- Mengembangkan fitur pemilihan program pelatihan secara otomatis melalui URL parameter.
- Menambahkan validasi kuota peserta pada proses pendaftaran.
- Menghitung jumlah peserta yang telah terdaftar untuk setiap program pelatihan.
- Memperhitungkan pendaftaran yang masih menunggu konfirmasi sebagai kuota terpakai.
- Menyempurnakan struktur tampilan informasi pelatihan pada halaman katalog.
- Melakukan pengujian terhadap penyimpanan informasi pelatihan, integrasi formulir, dan validasi kuota.

## Progress Hari ke-3

- Mendesain ulang halaman beranda: hero, pencarian, filter, dan urutan pelatihan.
- Memisahkan katalog menjadi bagian Sertifikasi dan Non Sertifikasi.
- Menambahkan pagination pada masing-masing bagian katalog.
- Mendesain ulang header: menu sticky, dropdown Pelatihan, panel pencarian, tombol CTA, dan menu mobile.
- Mendesain ulang footer: profil perusahaan, navigasi, kontak, badge, dan media sosial.
- Mendesain ulang halaman detail pelatihan: breadcrumb, hero, ringkasan cepat, tab, akordeon modul, persyaratan, fasilitas, metode, tabel jadwal, FAQ, dan pelatihan terkait.
- Membuat template halaman statis dan menghias halaman Tentang Kami.
- Menggabungkan input jadwal yang sebelumnya ganda menjadi satu meta box Jadwal Pelatihan berulang.
- Menambahkan input tanggal, lokasi, dan harga per baris, beserta tombol tambah dan hapus baris.
- Menyinkronkan jadwal terdekat untuk kartu katalog, filter lokasi, dan pengurutan.
- Menambahkan field level, durasi, lembaga sertifikasi, modul, persyaratan, fasilitas, metode, dan FAQ.
- Menambahkan penanganan khusus untuk pelatihan Non Sertifikasi.
- Menambahkan filter dan pagination AJAX tanpa reload halaman.
- Menambahkan nonce untuk keamanan permintaan AJAX.
- Menyembunyikan section katalog yang kosong.
- Menambahkan pesan saat hasil filter tidak ditemukan.
- Menambahkan halaman Tentang Kami beserta template halaman.
- Memindahkan informasi kontak footer ke Customizer (Tampilan → Sesuaikan → Footer & Kontak).
- Menambahkan meta description dan Open Graph.
- Mengubah bahasa situs ke Indonesia dan menetapkan tagline.
- Merapikan menu yang mengarah ke halaman kosong.
- Memperbaiki cache CSS/JS dengan versi otomatis berdasarkan waktu file diubah.
- Pemeriksaan sintaks PHP pada file yang diubah.
- Pengujian status HTTP beranda, detail pelatihan, pendaftaran, dan Tentang Kami.
- Pengujian simpan jadwal berulang dan sinkronisasi jadwal terdekat.
- Pengujian filter dan pagination AJAX.
- Pembersihan data contoh dan data uji.

## Dokumentasi penggunaan AI

Dalam proyek ini saya menggunakan ChatGPT dan Opencode sebagai alat bantu pengembangan.

1. Bagian yang Dibantu AI
- PHP dan WordPress: Membantu memberikan contoh kode Custom Post Type, Meta Box, penyimpanan data, dan fungsi pendukung.
- Sistem pendaftaran: Membantu menyusun logika formulir bertahap, pengiriman AJAX, dan validasi kuota.
- CSS dan JavaScript: Membantu memberikan saran desain antarmuka dan implementasi interaksi.
- Debugging: Membantu menganalisis error dan memberikan alternatif perbaikan.
- Dokumentasi: Membantu menyusun dan merapikan dokumentasi proyek.

2. Bagian yang Saya Kerjakan dan Sesuaikan
- Menentukan kebutuhan dan alur kerja website berdasarkan kebutuhan perusahaan.
- Menentukan struktur informasi pelatihan dan data yang dikelola admin.
- Menyesuaikan kode yang diberikan AI dengan struktur tema WordPress.
- Menentukan aturan bisnis, termasuk status pendaftaran dan perhitungan kuota.
- Mengintegrasikan file PHP, CSS, dan JavaScript.
- Melakukan pengujian fitur pendaftaran, penyimpanan data, validasi kuota, dan pengelolaan data melalui dashboard WordPress.
- Mengevaluasi hasil implementasi dan melakukan penyesuaian ketika fitur belum sesuai kebutuhan.

3. Bentuk Kolaborasi

AI digunakan sebagai alat bantu untuk mempercepat proses pengembangan, memberikan referensi teknis, dan membantu menyelesaikan kendala. Keputusan implementasi, penyesuaian kebutuhan sistem, integrasi, dan pengujian hasil dilakukan oleh saya.

## Cara Mengelola Konten

- **Menambah pelatihan:** Pelatihan → Tambah Baru. Isi jadwal lewat tombol **+ Tambah Jadwal**.
- **Mengubah kontak footer:** Tampilan → Sesuaikan → Footer & Kontak.
- **Mengubah Tentang Kami:** Halaman → Tentang Kami.

## Catatan Teknis

- Jadwal berulang disimpan di meta `training_schedule` dalam bentuk array.
- Jadwal terdekat disalin ke `training_date`, `training_location`, dan `training_price` untuk kebutuhan kartu, filter, dan pengurutan.
- Format modul: Judul Modul | item 1; item 2; item 3.
- Persyaratan, fasilitas, metode: satu item per baris.
- FAQ: Pertanyaan | Jawaban, satu pasang per baris.
- Versi CSS/JS mengikuti filemtime agar browser tidak memakai file lama.
- Jika field detail pelatihan dikosongkan, halaman memakai nilai default dari theme.

## Lingkungan Pengembangan

- WordPress
- PHP, HTML, CSS, JavaScript
- MySQL
- XAMPP
- Visual Studio Code
- Database: `fresh_consultant`
- Local URL: `http://localhost/fresh-consultant/`

## Cara menjalankan

1. Aktifkan Apache dan MySQL di XAMPP.
2. Salin folder tema ke `wp-content/themes/fresh-consultant`.
3. Aktifkan theme di **Tampilan → Tema**.
4. Pastikan permalink memakai `/%postname%/`.
5. Buka `http://localhost/fresh-consultant/`.