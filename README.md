# Surya Cipta Solution — Sistem Informasi Layanan Perbaikan Elektronik (Laravel 11)

Aplikasi web Laravel 11 lengkap hasil implementasi desain Figma **WEB-LER** (*Surya Cipta Solution — Elektronik & Repair*), mencakup:
- **Halaman Publik & Pelanggan:** Beranda (`/`), Profil Usaha (`/profil-usaha`), Katalog & Tarif (`/katalog-tarif`), Garansi & Alur Antar-Jemput (`/garansi-antar-jemput`), Gerbang & Formulir Booking Servis (`/booking`), Lacak Status Servis Real-Time (`/lacak-servis`), Lokasi & Kontak (`/lokasi-kontak`), Login/Daftar (`/login`), dan Portal Pelanggan (`/portal`).
- **Dashboard Admin Workshop (`/admin`):** Ringkasan KPI & Grafik Bulanan, Pengelolaan Data Booking, Pembaruan Status Servis + Log Audit Kronologis, Pencatatan Kondisi Awal Perangkat + Upload Foto, Pencatatan Biaya/DP/Tempo, Sparepart Pre-Order (PO), Kelola Katalog & Garansi, serta Laporan Stok & Penjualan.

## Prasyarat di Laptop (Windows)
1. **PHP 8.2+** (direkomendasikan install **Laragon** atau **XAMPP** versi PHP 8.2/8.3)
2. **Composer** (`https://getcomposer.org/download/`)
3. **MySQL / MariaDB** (sudah termasuk di Laragon / XAMPP) — *atau bisa pakai SQLite bawaan PHP*.

## Cara Menjalankan di Laptop Anda

### 1. Ekstrak File ZIP
Ekstrak `surya-cipta-solution.zip` ke folder project Anda (misal: `C:\laragon\www\surya-cipta-solution` atau `C:\xampp\htdocs\surya-cipta-solution`).

### 2. Install Dependency Laravel
Buka **Terminal / Command Prompt / Laragon Terminal** di dalam folder `surya-cipta-solution`, lalu jalankan:
```bash
composer install
```

### 2b. Build CSS (Tailwind)
CSS sudah tersedia di `public/assets/css/app.css`. Jika Anda mengubah tampilan/class di view, build ulang dengan:
```bash
npm install
npm run build:css
```

### 3. Siapkan Database MySQL
1. Nyalakan **MySQL** di Laragon / XAMPP.
2. Buat database baru bernama **`surya_cipta_solution`** di phpMyAdmin / HeidiSQL.
3. Cek file `.env` (sudah tersedia) dan pastikan konfigurasi sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=surya_cipta_solution
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Opsional: tersedia juga file `database/surya_cipta_solution.sql` jika ingin melihat/mengimpor struktur SQL secara manual, namun disarankan menjalankan migrasi + seeder Laravel di langkah 4 agar password Bcrypt & relasi data terbuat otomatis).*

### 4. Generate Key, Migrasi, Seeder & Storage Link
Jalankan perintah berikut secara berurutan:
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 5. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser dan kunjungi: **http://127.0.0.1:8000**

## Akun Admin
- **Admin / Pemilik:** `suryaciptasolution80@gmail.com` (atau No. WA `0857-2362-1482`)
- Kata sandi admin diberikan saat instalasi. Segera ganti kata sandi setelah login pertama.
- Pelanggan mendaftar sendiri melalui halaman `/login` → tab **Daftar Pelanggan Baru**.
- `DatabaseSeeder` hanya berisi data contoh untuk pengembangan; jangan dijalankan pada database produksi.
