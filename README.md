# CRUD UAS Rekayasa Web P3 - AdVanta Data Campaign Iklan

Project ini dibuat untuk UAS Rekayasa Web menggunakan Laravel 12+ sesuai digit terakhir NIM `4`, yaitu kategori **Data Campaign Iklan**.

## Identitas Project

- Nama project: `crud_uas_241011750094`
- Nama database: `db_uas_241011750094`
- Nama aplikasi: **AdVanta**
- Kategori data: Data Campaign Iklan
- Kolom wajib: ID Campaign, Gambar, Nama Produk, Platform, Durasi, Biaya
- Login admin: menggunakan tabel `users` dengan kolom `username` dan `password`

## Akun Admin

```text
Username: admin
Password: admin123
```

Admin akan tetap login selama session masih aktif. Admin hanya keluar dari halaman backend jika menekan tombol **Logout**.

## Data Contoh

- Kopi Senja Premium - Instagram - 30 Hari - Rp 1.500.000
- Skincare GlowUp - TikTok - 14 Hari - Rp 2.000.000
- Sepatu UrbanStep - YouTube - 21 Hari - Rp 3.500.000
- Minuman FreshPop - Facebook - 10 Hari - Rp 850.000
- Kursus Desain Pro - Google Ads - 30 Hari - Rp 4.000.000

Semua data contoh sudah dilengkapi gambar produk di folder `storage/app/public/campaigns`.

## Cara Menjalankan di Laragon

1. Ekstrak folder `crud_uas_241011750094` ke:

```text
C:\laragon\www\
```

2. Buka Laragon, klik **Start All**. Pastikan MySQL aktif.

3. Buka terminal di dalam folder project:

```bash
cd C:\laragon\www\crud_uas_241011750094
```

4. Buat database MySQL. Bisa lewat HeidiSQL/phpMyAdmin, atau terminal:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_uas_241011750094;"
```

5. Pastikan file `.env` sudah sesuai:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_241011750094
DB_USERNAME=root
DB_PASSWORD=
```

6. Jalankan perintah berikut:

```bash
php artisan config:clear
php artisan cache:clear
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Jika muncul pesan `public/storage link already exists`, boleh diabaikan karena artinya link gambar sudah pernah dibuat.

7. Buka aplikasi:

```text
http://127.0.0.1:8000
```

8. Buka login admin:

```text
http://127.0.0.1:8000/login
```

## Fitur Wajib yang Tersedia

- Halaman publik tanpa login
- Login admin manual tanpa Breeze, Jetstream, Livewire, Filament, Nova, atau Voyager
- CRUD Data Campaign Iklan
- Upload gambar produk
- Validasi input
- DataTables untuk daftar data admin
- Export PDF laporan data campaign
- PDF menampilkan gambar dari storage
- Tampilan responsif menggunakan Bootstrap 5

## Revisi Tampilan yang Sudah Diterapkan

- Home dibuat lebih bersih dan hanya menonjolkan tombol **Lihat Campaign**.
- Bagian daftar campaign dipindahkan ke menu **Campaign**.
- Card campaign menampilkan gambar produk asli.
- Tambahan produk **Sepatu UrbanStep** sudah tersedia.
- Bagian About memakai **Keunggulan AdVanta**.
- Contact menampilkan No Admin dan Email Admin.
- Login admin tetap aktif sampai tombol **Logout** diklik.

## Alternatif Import SQL

Jika tidak ingin menggunakan migration, tersedia file SQL di:

```text
database/sql/db_uas_241011750094.sql
```

Namun cara yang disarankan tetap menggunakan:

```bash
php artisan migrate:fresh --seed
```

## Catatan Penting

File ZIP versi ini sudah menyertakan folder `vendor`, sehingga di Laragon biasanya bisa langsung dijalankan. Jika tetap muncul error dependency, jalankan:

```bash
composer install
```
