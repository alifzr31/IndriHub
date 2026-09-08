<div align="center">
  <h1>🚀 IndriHub</h1>
  <p>Sistem Manajemen Dashboard Terpusat untuk Produk, Penjualan, dan Laporan Pemasaran.</p>
</div>

---

## 📖 Tentang Aplikasi

**IndriHub** adalah aplikasi web berbasis _Dashboard Management System_ yang dirancang untuk mengelola berbagai entitas operasional dan pemasaran secara efisien. Sistem ini menyediakan antarmuka terpusat untuk memantau produk, pelanggan, riwayat penjualan (online & offline), integrasi marketplace, hingga kampanye pemasaran dan pelaporan (ads & social media).

Dibangun menggunakan framework modern **Laravel**, aplikasi ini mengutamakan performa, keamanan (melalui RBAC/Role-Based Access Control), serta pengalaman pengguna yang intuitif.

## ✨ Fitur Utama

- **🛡️ Manajemen Akses & Peran (Role & Permission)**: Kontrol penuh atas hak akses pengguna (Spatie Permission), mulai dari akses view, create, edit, delete, hingga hak akses granular seperti _Import_ dan _Export_ data.
- **🔍 Omnisearch (Global Search)**: Pencarian cepat dan cerdas di seluruh modul (Produk, Kategori, Pelanggan, Campaign, dan Penjualan) dalam satu bilah pencarian.
- **📦 Manajemen Produk & Kategori**: Kelola data master produk dan kategorinya, lengkap dengan fitur ekspor ke PDF (Katalog Produk).
- **👥 Manajemen Pelanggan (CRM)**: Basis data terpusat untuk menyimpan dan mencari riwayat profil pelanggan.
- **🛒 Manajemen Penjualan**:
    - **Offline Sales**: Pencatatan transaksi dari toko fisik.
    - **Online Sales**: Pelacakan pesanan dari platform E-commerce.
- **🏪 Integrasi Marketplace**: Pemetaan produk internal ke berbagai channel toko di berbagai marketplace (Shopee, Tokopedia, dll).
- **📢 Manajemen Campaign**: Perencanaan kampanye pemasaran lengkap dengan siklus _Approval_ (Persetujuan) dan penjadwalan.
- **📊 Pelaporan Digital Marketing**: Rekapitulasi performa dan metrik (Ads Report & Social Media Report).
- **📥 Ekspor & Impor Data (Excel/CSV)**: Dukungan mass-upload dan download data (laporan, produk, penjualan) berformat Excel/CSV ke dalam sistem.

## 💻 Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Blade Templating, Tailwind CSS, Alpine.js
- **Database**: MySQL / MariaDB
- **Icons**: MGC Icons (MingCute)
- **Packages Utama**:
    - `spatie/laravel-permission` (RBAC)
    - `maatwebsite/excel` (Import/Export Excel)
    - `barryvdh/laravel-dompdf` (Export PDF Katalog)

## 🛠️ Panduan Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan IndriHub di lingkungan lokal Anda.

### Prasyarat

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL / MariaDB Server

### Langkah Instalasi

1. **Clone repositori** (jika menggunakan git):

    ```bash
    git clone <url-repo-anda> indrihub
    cd indrihub
    ```

2. **Install dependensi PHP**:

    ```bash
    composer install
    ```

3. **Install dependensi Node (Frontend)**:

    ```bash
    npm install
    npm run build
    ```

4. **Konfigurasi Environment**:
   Salin file `.env.example` menjadi `.env`.

    ```bash
    cp .env.example .env
    ```

    Buka file `.env` dan sesuaikan konfigurasi database Anda:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_indrihub
    DB_USERNAME=root
    DB_PASSWORD=password
    ```

5. **Generate Application Key**:

    ```bash
    php artisan key:generate
    ```

6. **Migrasi Database & Seeder**:
   Jalankan migrasi untuk membangun struktur tabel beserta data dasar (seperti permissions, roles, dan user admin).

    ```bash
    php artisan migrate --seed
    ```

    _(Pastikan seeder telah memanggil `PermissionSeeder` untuk mengisi daftar hak akses)_

7. **Jalankan Aplikasi**:
    ```bash
    php artisan serve
    ```
    Aplikasi kini dapat diakses melalui `http://localhost:8000`.

## 🔒 Konfigurasi Peran (Role) & Akses

Aplikasi ini menggunakan perizinan (_permissions_) granular. Saat aplikasi baru diinstal, pastikan Anda menggunakan akun **Super Admin** untuk mengakses menu **Roles** dan mengalokasikan daftar _permissions_ secara tepat kepada peran lain (termasuk hak akses spesifik untuk _Import/Export_, _Approval Campaign_, dll).

---

<div align="center">
  Dibuat dengan ❤️ untuk operasional yang lebih baik.
</div>
