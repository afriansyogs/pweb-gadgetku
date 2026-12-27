# GadgetKu — Website Katalog Aksesoris Gadget

Website katalog aksesoris gadget (*casing, charger, earphone, mouse, keyboard*, dan lainnya) berbasis **PHP Native (PDO)**, **MySQL/MariaDB**, dan **Bootstrap 5.3**, dilengkapi **Panel Manajemen Admin** untuk mengelola produk, kategori, gallery, dan pengguna secara dinamis.

## Fitur Utama

### Website User
- **Hero & Navigasi Responsif:** Navbar `fixed-top` 3 kolom (logo kiri, menu tengah, aksi kanan) dengan tombol Dark/Light mode dan akun pengguna.
- **Katalog Produk (`index.php#products`):** Pencarian berdasarkan nama/merek/deskripsi/kompatibilitas, filter kategori, filter rentang harga, serta pengurutan produk.
- **Detail Produk (`product_detail.php`):** Menampilkan foto produk, harga, status stok, deskripsi, highlight kompatibilitas & garansi, grid spesifikasi teknis ber-ikon, dan daftar produk terkait.
- **Gallery (`index.php#gallery`):** Showcase foto produk bergaya Bento Grid lengkap dengan Modal Lightbox (navigasi sebelumnya/berikutnya).
- **About (`index.php#about`):** Profil tim pengembang.
- **Autentikasi (`login.php`, `register.php`, `logout.php`):** Login satu pintu yang mengarahkan otomatis sesuai role (`admin` ke Dashboard Admin, `user` ke halaman katalog utama) serta hashing password dengan `password_hash` / `password_verify`.
- **Dark / Light Mode:** Tema tersimpan di `localStorage` dengan palet warna yang selaras di kedua mode.

### Panel Admin (`/admin/`)
- **Proteksi Role & Session:** Seluruh halaman di `/admin/` hanya dapat diakses oleh akun dengan role `admin`.
- **Sidebar Responsif + Top Header:** Sidebar tetap di desktop dan drawer geser (`offcanvas-lg`) di tablet/HP tanpa menggeser konten.
- **Dashboard (`admin/index.php`):** Ringkasan total produk, kategori, gallery, user, tabel produk terbaru, dan daftar peringatan stok menipis (`<= 5`).
- **Kelola Produk (`admin/products.php`):** Pencarian, filter kategori, filter status (*Unggulan* / *Reguler*), serta popup modal untuk **Detail**, **Tambah**, **Edit**, dan **Konfirmasi Hapus** dilengkapi upload & preview gambar.
- **Kelola Kategori (`admin/categories.php`):** CRUD kategori via popup modal dengan proteksi agar kategori yang masih dipakai produk tidak dapat dihapus.
- **Kelola Gallery (`admin/gallery.php`):** CRUD foto showcase via popup modal **Detail**, **Tambah**, **Edit**, dan **Konfirmasi Hapus**.
- **Kelola User (`admin/users.php`):** CRUD akun `admin` dan `user` via popup modal dengan proteksi agar admin tidak dapat menghapus atau menurunkan role akunnya sendiri.

## Teknologi

- **Backend:** PHP 8+ (PDO)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 minimal, JavaScript, Bootstrap 5.3, Bootstrap Icons

## Struktur Direktori

```text
gadget/
├── database.sql
├── seed.php
├── db.php
├── helpers.php
├── header.php
├── footer.php
├── index.php
├── product_detail.php
├── login.php
├── register.php
├── logout.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── img/
│       ├── logo.png
│       ├── hero-accessories.jpg
│       ├── placeholder.svg
│       ├── products/
│       └── team/
├── uploads/
│   ├── .htaccess
│   ├── products/
│   └── gallery/
└── admin/
    ├── auth_check.php
    ├── header.php
    ├── footer.php
    ├── index.php
    ├── products.php
    ├── categories.php
    ├── gallery.php
    └── users.php
```

## Skema Database (`gadgetku`)

Relasi utama: **1 Kategori memiliki banyak Produk (`1:N`)**.

| Tabel | Kolom |
| :--- | :--- |
| `users` | `id`, `name`, `email` (UNIQUE), `password`, `role` (`admin` / `user`), `created_at` |
| `categories` | `id`, `name` (UNIQUE), `created_at` |
| `products` | `id`, `name`, `category_id` (FK → `categories.id`), `brand`, `price`, `stock`, `description`, `specifications`, `compatibility`, `warranty`, `image`, `is_featured`, `created_at` |
| `gallery` | `id`, `title`, `image`, `caption`, `created_at` |

## Cara Menjalankan di Lokal

1. Pastikan layanan **MariaDB / MySQL** aktif:
   ```bash
   sudo systemctl start mariadb
   ```

2. Sesuaikan konfigurasi koneksi database di `db.php` bila berbeda dari default (`host: 127.0.0.1`, `dbname: gadgetku`, `user: root`, `pass: ''`).

3. Import skema database:
   ```bash
   mariadb -u root < database.sql
   ```

4. Isi data awal (*seed*) menggunakan file `seed.php`:
   ```bash
   php seed.php
   ```

5. Buka browser dan akses:
   ```text
   http://127.0.0.1:8000
   ```

## Deploy Production dengan Docker

Khusus untuk Docker, seluruh kredensial database dan akun seed dibaca dari `.env` melalui `docker/db.php` (file `db.php` di root tetap khusus development lokal dan tidak terpengaruh).

1. Salin template environment dan isi kredensial production (pastikan `DB_NAME=gadgetku` agar cocok dengan `database.sql`):
   ```bash
   cp .env.example .env
   ```

2. Build dan jalankan container aplikasi + MariaDB:
   ```bash
   docker compose up -d --build
   ```

3. Jalankan seed data awal (menggunakan `SEED_ADMIN_EMAIL` & `SEED_ADMIN_PASS` dari `.env`):
   ```bash
   docker compose exec app php seed.php
   ```

4. Akses aplikasi di port sesuai `APP_PORT` pada `.env` (default `http://localhost:8000`, disarankan dipasang di belakang reverse proxy HTTPS seperti Nginx/Caddy/Cloudflare Tunnel).

## Akun Demo (Hasil `seed.php`)

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@gadgetku.test` | `admin123` |
| User | `user@gadgetku.test` | `user123` |

## Validasi Upload Gambar

Semua upload foto produk dan gallery diproses melalui fungsi `uploadImage()` di `helpers.php`:
- Maksimal ukuran file **2 MB**.
- Hanya menerima format **JPG, JPEG, PNG, dan WEBP**.
- Validasi tipe MIME asli (`finfo_file`) serta verifikasi isi gambar (`getimagesize`).
- Nama file diacak (`uniqid`) dan disimpan di `uploads/products/` atau `uploads/gallery/` (dilindungi `uploads/.htaccess`).
- File upload lama otomatis dihapus saat foto diganti atau data dihapus.
