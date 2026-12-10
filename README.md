# Andfi Library — Sistem Informasi Perpustakaan Berbasis Web

**Andfi Library** adalah aplikasi Sistem Informasi Perpustakaan berbasis web yang dibangun menggunakan **Laravel 12** dan **Bootstrap 5**. Aplikasi ini dikembangkan untuk memenuhi Tugas Projek Akhir Mata Kuliah **Pemrograman Web 2 (22TIF0433)**, Program Studi S1 Teknik Informatika, Universitas Pamulang.

---

## Identitas Pengembang

* **Nama:** Rio Dandi Mareto
* **NIM:** 231011401544
* **Program Studi:** S1 Teknik Informatika — Universitas Pamulang
* **Mata Kuliah:** Pemrograman Web 2 (22TIF0433)
* **Dosen Pengampu:** Jaka Sutresna, S.Kom., M.Kom.

---

## Deskripsi & Fitur Utama Aplikasi

Aplikasi ini mengotomatisasi pengelolaan perpustakaan dengan pembagian hak akses (*Role-Based Access Control*) menggunakan autentikasi dan middleware kustom (`RoleMiddleware`):

1. **Multi-Role Authentication & Authorization:**
   * **Admin:** Akses penuh ke seluruh modul (Dashboard, Kelola Anggota, Kategori Buku, Katalog Buku, Transaksi Peminjaman & Pengembalian, serta Cetak Laporan).
   * **Petugas:** Mengelola data anggota, kategori buku, katalog buku, memproses peminjaman & pengembalian, serta mencetak laporan transaksi.
   * **Anggota:** Melihat ringkasan aktivitas pribadi, mencari & memfilter katalog buku, melakukan registrasi mandiri, serta mengajukan peminjaman buku.
2. **Manajemen Master Data (CRUD):** Pengelolaan data anggota (`AG-001`), kategori buku, dan katalog koleksi buku (`BK-001`) lengkap dengan fitur pencarian dan filter kategori.
3. **Sirkulasi Peminjaman & Pengembalian Otomatis:**
   * Otomatis mengurangi stok buku saat peminjaman dibuat (`TRX-001`) dan menambah kembali stok saat buku dikembalikan.
   * Perhitungan **denda keterlambatan otomatis sebesar Rp 5.000 per hari** apabila pengembalian melewati tanggal jatuh tempo (`due_date`).
4. **Laporan Siap Cetak:** Rekapitulasi riwayat transaksi peminjaman, pengembalian, dan akumulasi denda yang dioptimalkan untuk pencetakan (*print-friendly*).
5. **Antarmuka Modern & Interaktif:** Menggunakan palet warna *Deep Teal*, *Sage*, *Warm Cream*, dan *Orange* pada halaman *split-screen* Login/Register, *sidebar* melengkung, kartu statistik bergaya *folder tab*, serta modal konfirmasi keluar aplikasi dua tahap (*slide-to-logout*).

---

## Teknologi yang Digunakan

* **Backend:** PHP 8.2, Laravel 12
* **Frontend:** Blade Template, Bootstrap 5.3, Bootstrap Icons
* **Database:** MySQL / MariaDB (`perpus1`)
* **Tools:** Composer, XAMPP, Git & GitHub

---

## Langkah Instalasi Lokal

Buat database baru di MySQL/phpMyAdmin bernama `perpus1`, lalu jalankan perintah berikut secara berurutan di terminal:

    # 1. Clone repositori
    git clone [https://github.com/USERNAME_KAMU/andfi-library-laravel.git](https://github.com/USERNAME_KAMU/andfi-library-laravel.git)
    cd andfi-library-laravel

    # 2. Install dependency PHP
    composer install

    # 3. Salin file .env dan generate key
    cp .env.example .env
    php artisan key:generate

    # 4. Atur DB_DATABASE=perpus1 di file .env, lalu jalankan migrasi & seeder
    php artisan migrate --seed

    # 5. Jalankan server lokal (akses di http://127.0.0.1:8000)
    php artisan serve

---

## Akun Login Contoh (Setiap Role)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@perpus.test` | `password123` |
| **Petugas** | `petugas@perpus.test` | `password123` |
| **Anggota** | `anggota@perpus.test` | `password123` |

---

## Struktur Database (`perpus1`)

* `users` — Menyimpan data akun pengguna dan kolom `role` (`admin`, `petugas`, `anggota`).
* `categories` — Menyimpan master kategori buku.
* `books` — Menyimpan data katalog buku (`code`, `title`, `author`, `publisher`, `publication_year`, `stock`, `category_id`).
* `borrowings` — Menyimpan catatan sirkulasi peminjaman, tanggal jatuh tempo, tanggal kembali, status, dan nominal denda (`fine`).