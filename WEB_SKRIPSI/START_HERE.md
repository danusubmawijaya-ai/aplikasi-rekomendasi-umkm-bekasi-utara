# Quick Start - Sistem Rekomendasi Produk UMKM

## Setup Database

1. Buka phpMyAdmin atau MySQL CLI
2. Import file `database.sql`:
   ```bash
   mysql -u root -p umkm_rekomendasi < database.sql
   ```

3. Edit `config/database.php` sesuaikan kredensial MySQL Anda:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Sesuaikan password Anda
   define('DB_NAME', 'umkm_rekomendasi');
   ```

## Akun Default

| Email | Password | Role |
|-------|----------|------|
| admin@umkm.com | password | Admin |
| budi@email.com | password | User |

## Struktur Folder

- `config/` - Konfigurasi database & session
- `classes/` - Business logic (User, Product, Rating, CollaborativeFiltering)
- `admin/` - Admin panel
- `includes/` - Template header & footer
- `uploads/` - User uploads (produk & menu)

## Halaman Utama

| URL | Deskripsi |
|-----|-----------|
| `index.php` | Daftar produk & rating |
| `rekomendasi.php` | Rekomendasi produk |
| `profile.php` | Profile user |
| `admin/dashboard.php` | Admin panel |

## Fitur

✅ User-Based Collaborative Filtering dengan Cosine Similarity
✅ Rating produk 1-5 bintang
✅ Sistem rekomendasi top 5 produk
✅ Admin panel untuk manajemen produk & user
✅ Search & filter kategori produk
