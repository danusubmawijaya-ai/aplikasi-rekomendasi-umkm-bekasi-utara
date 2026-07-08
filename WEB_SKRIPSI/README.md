# Sistem Rekomendasi Produk UMKM dengan Collaborative Filtering

Aplikasi web untuk merekomendasikan produk UMKM menggunakan metode **User-Based Collaborative Filtering** dengan perhitungan **Cosine Similarity**.

## Fitur Utama

✅ **Autentikasi User**
- Login & Register
- Session management
- Admin panel

✅ **Manajemen Produk**
- Daftar produk UMKM (30+ produk dummy)
- CRUD produk (admin)
- Rating produk (1-5 bintang)

✅ **Sistem Rekomendasi**
- User-Based Collaborative Filtering
- Cosine Similarity untuk menghitung kesamaan user
- Rekomendasi produk berdasarkan user mirip
- Menampilkan skor rekomendasi

✅ **Interface**
- Responsive design dengan Bootstrap 5
- Clean dan user-friendly
- Real-time rating dengan star system

## Struktur Folder

```
umkm-rekomendasi/
├── config/
│   ├── database.php          # Konfigurasi database
│   └── session.php           # Session management
├── classes/
│   ├── CollaborativeFiltering.php  # Algoritma CF
│   ├── User.php              # User management
│   ├── Product.php           # Product management
│   └── Rating.php            # Rating management
├── includes/
│   ├── header.php            # Header template
│   └── footer.php            # Footer template
├── admin/
│   └── products.php          # Admin panel
├── index.php                 # Halaman daftar produk
├── login.php                 # Halaman login
├── register.php              # Halaman register
├── logout.php                # Logout
├── rekomendasi.php           # Halaman rekomendasi
├── database.sql              # SQL database
└── README.md                 # Dokumentasi
```

## Instalasi

### 1. Persiapan Database

```bash
# Buka MySQL command line atau phpMyAdmin
mysql -u root -p

# Jalankan script SQL
source database.sql;
```

Atau copy-paste isi `database.sql` ke phpMyAdmin.

### 2. Konfigurasi Database

Edit file `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Sesuaikan password MySQL Anda
define('DB_NAME', 'umkm_rekomendasi');
```

### 3. Setup Web Server

Letakkan folder project di:
- **XAMPP**: `C:\xampp\htdocs\umkm-rekomendasi`
- **WAMP**: `C:\wamp\www\umkm-rekomendasi`
- **LAMP**: `/var/www/html/umkm-rekomendasi`

### 4. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/umkm-rekomendasi
```

## Akun Default

### Admin
- Email: `admin@umkm.com`
- Password: `password`

### User Biasa
- Email: `budi@email.com`
- Password: `password`

(Semua user dummy menggunakan password yang sama: `password`)

## Cara Menggunakan

### 1. Login
- Masuk dengan email dan password
- Atau daftar akun baru

### 2. Berikan Rating
- Di halaman "Beranda", lihat daftar produk
- Klik bintang untuk memberikan rating (1-5)
- Klik "Simpan Rating"

### 3. Lihat Rekomendasi
- Klik menu "Rekomendasi"
- Sistem akan menampilkan produk yang direkomendasikan
- Lihat pengguna mirip dengan Anda

### 4. Admin Panel (Khusus Admin)
- Klik menu "Admin"
- Tambah, edit, atau hapus produk
- Lihat statistik rating

## Algoritma Collaborative Filtering

### User-Based Collaborative Filtering

Sistem menggunakan pendekatan **User-Based** yang bekerja sebagai berikut:

#### 1. Hitung Cosine Similarity

Kesamaan antara dua user dihitung menggunakan rumus:

```
similarity(user1, user2) = (r1 · r2) / (||r1|| × ||r2||)
```

Dimana:
- `r1` dan `r2` adalah vektor rating dari kedua user
- Hanya produk yang sama-sama di-rating yang digunakan
- Hasil berkisar 0-1 (1 = sangat mirip, 0 = tidak mirip)

#### 2. Cari User Mirip

Sistem mencari 10 user teratas yang paling mirip dengan user saat ini berdasarkan similarity score.

#### 3. Hitung Skor Rekomendasi

Untuk setiap produk yang belum di-rating user:

```
score(product) = Σ(similarity × rating_dari_user_mirip)
```

#### 4. Rekomendasikan Top 5

Produk dengan skor tertinggi ditampilkan sebagai rekomendasi.

### Contoh Perhitungan

**User A ratings**: {Produk 1: 5, Produk 2: 4, Produk 3: 3}
**User B ratings**: {Produk 1: 5, Produk 2: 3, Produk 3: 4}

Cosine Similarity:
```
dot_product = (5×5) + (4×3) + (3×4) = 25 + 12 + 12 = 49
magnitude_A = √(5² + 4² + 3²) = √50 ≈ 7.07
magnitude_B = √(5² + 3² + 4²) = √50 ≈ 7.07
similarity = 49 / (7.07 × 7.07) ≈ 0.98
```

User A dan B sangat mirip (similarity = 0.98)!

## Database Schema

### Tabel Users
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Products
```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Ratings
```sql
CREATE TABLE ratings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
);
```

## Data Dummy

Aplikasi dilengkapi dengan:
- **20 User** dengan berbagai preferensi
- **30 Produk UMKM** dari berbagai kategori
- **100+ Ratings** untuk testing collaborative filtering

## Fitur Keamanan

✅ Password hashing dengan `password_hash()`
✅ SQL Injection prevention dengan prepared statements
✅ Session management
✅ Admin authentication
✅ CSRF protection (basic)

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **JavaScript**: Vanilla JS (tanpa library berat)

## Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL running
- Cek konfigurasi di `config/database.php`
- Pastikan database sudah dibuat

### Error: "Email sudah terdaftar"
- Email sudah digunakan, gunakan email lain

### Rekomendasi tidak muncul
- Pastikan sudah memberikan rating minimal 1 produk
- Pastikan ada user lain dengan rating yang mirip

### Admin panel tidak bisa diakses
- Pastikan login dengan akun admin
- Cek nilai `is_admin` di database

## Pengembangan Lebih Lanjut

Ide untuk enhancement:
1. Item-Based Collaborative Filtering
2. Hybrid recommendation system
3. User profile dan preference
4. Product categories dan tags
5. Review dan comment system
6. Wishlist feature
7. Purchase history tracking
8. Advanced analytics dashboard

## Lisensi

Bebas digunakan untuk keperluan akademik dan komersial.

## Kontak & Support

Untuk pertanyaan atau bug report, silakan hubungi developer.

---

**Dibuat untuk**: Sistem Rekomendasi Produk UMKM
**Metode**: User-Based Collaborative Filtering dengan Cosine Similarity
**Status**: Production Ready
