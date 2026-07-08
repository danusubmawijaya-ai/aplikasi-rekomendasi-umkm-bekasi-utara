-- Buat Database
CREATE DATABASE IF NOT EXISTS umkm_rekomendasi;
USE umkm_rekomendasi;

-- Tabel Users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Products
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga INT NOT NULL,
    kategori VARCHAR(50) NOT NULL DEFAULT 'Lainnya',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Ratings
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

-- Insert Data Dummy Users (20 users)
INSERT INTO users (name, email, password, is_admin) VALUES
('Admin User', 'admin@umkm.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 1),
('Budi Santoso', 'budi@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Siti Nurhaliza', 'siti@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Ahmad Wijaya', 'ahmad@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Dewi Lestari', 'dewi@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Rudi Hermawan', 'rudi@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Rina Kusuma', 'rina@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Hendra Gunawan', 'hendra@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Lina Wijaya', 'lina@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Bambang Irawan', 'bambang@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Citra Dewi', 'citra@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Doni Setiawan', 'doni@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Eka Putri', 'eka@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Fajar Rahman', 'fajar@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Gita Sari', 'gita@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Haris Munandar', 'haris@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Indah Kusuma', 'indah@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Joko Supriyanto', 'joko@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Karina Wijaya', 'karina@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0),
('Lukman Hakim', 'lukman@email.com', '$2y$10$YIjlrPNoS0E9IHZLulVCXOK3SVfIYWZVH8KISUgkAb7DdS3AqQHRm', 0);

-- Insert Data Dummy Products (25 produk UMKM Bekasi)
INSERT INTO products (nama_produk, deskripsi, harga, kategori) VALUES
-- Makanan Berat
('Nasi Uduk Bekasi', 'Nasi uduk dengan santan kental, telur, ikan asin, dan krupuk renyah', 0, 'Makanan Berat'),
('Nasi Goreng Gerobak', 'Nasi goreng dengan telur, sayuran, dan bumbu khas Bekasi', 0, 'Makanan Berat'),
('Sate Ayam Madura', 'Sate ayam dengan bumbu kacang kental dan rasa autentik Madura', 0, 'Makanan Berat'),
('Ayam Geprek Pedas', 'Ayam geprek dengan sambal pedas khas Bekasi, daging empuk dan renyah', 0, 'Makanan Berat'),
('Pecel Lele Gurih', 'Pecel lele dengan sambal kental dan lauk pauk lengkap', 0, 'Makanan Berat'),
('Soto Ayam Jamu', 'Soto ayam dengan rempah jamu tradisional dan kuning alami', 0, 'Makanan Berat'),
('Bakso Sapi Bekasi', 'Bakso sapi premium dengan kuah kaldu yang gurih dan daging empuk', 0, 'Makanan Berat'),
('Mie Ayam Kuah', 'Mie ayam dengan kuah kaldu ayam yang gurih dan topping ayam shredded', 0, 'Makanan Berat'),
-- Jajanan & Street Food
('Seblak Pedas Gurih', 'Seblak dengan krupuk, telur, dan bumbu pedas yang menggugah selera', 0, 'Jajanan & Street Food'),
('Cilok Goreng Isi', 'Cilok goreng dengan isi daging dan sayuran, gurih dan empuk', 0, 'Jajanan & Street Food'),
('Cireng Goreng Gurih', 'Cireng (aci goreng) dengan isi daging dan sayuran, gurih dan empuk', 0, 'Jajanan & Street Food'),
('Batagor Kuah Gurih', 'Batagor dengan kuah kental dan topping bawang goreng', 0, 'Jajanan & Street Food'),
('Siomay Rebus Lezat', 'Siomay dengan isi daging dan sayuran, disajikan dengan kuah kental', 0, 'Jajanan & Street Food'),
('Martabak Manis Terang Bulan', 'Martabak manis dengan berbagai pilihan isi coklat, keju, dan kacang', 0, 'Jajanan & Street Food'),
('Roti Bakar Bekasi', 'Roti bakar dengan topping coklat, keju, dan telur', 0, 'Jajanan & Street Food'),
('Pisang Goreng Coklat', 'Pisang goreng berlapis coklat dan keju, manis dan gurih', 0, 'Jajanan & Street Food'),
-- Minuman
('Es Teh Manis Segar', 'Es teh manis dengan teh pilihan, segar dan menyegarkan', 0, 'Minuman'),
('Es Jeruk Asam Segar', 'Es jeruk asam segar dengan jeruk pilihan dan gula merah', 0, 'Minuman'),
('Jus Buah Segar Alami', 'Jus buah segar dari buah-buahan pilihan tanpa pengawet', 0, 'Minuman'),
('Thai Tea Premium', 'Thai tea dengan susu kental manis dan rasa autentik Thailand', 0, 'Minuman'),
('Es Kopi Susu Gula Aren', 'Es kopi susu dengan gula aren dan kopi pilihan', 0, 'Minuman'),
('Boba Milk Tea Kenyal', 'Minuman boba dengan milk tea premium dan boba kenyal', 0, 'Minuman'),
-- Makanan Rumahan
('Rendang Rumahan Lezat', 'Rendang daging dengan bumbu tradisional dan rasa autentik', 0, 'Makanan Rumahan'),
('Ayam Balado Pedas', 'Ayam balado dengan sambal pedas dan rasa khas Minangkabau', 0, 'Makanan Rumahan'),
('Sambal Homemade Pedas', 'Sambal buatan tangan dengan bahan pilihan dan rasa pedas nikmat', 0, 'Makanan Rumahan'),
('Keripik Singkong Renyah', 'Keripik singkong goreng renyah dengan rasa original dan pedas', 0, 'Makanan Rumahan'),
('Keripik Pisang Goreng', 'Keripik pisang goreng renyah dengan rasa manis dan gurih', 0, 'Makanan Rumahan'),
('Kue Basah Harian Segar', 'Kue basah segar harian dengan berbagai pilihan rasa lezat', 0, 'Makanan Rumahan');

-- Insert Data Dummy Ratings (minimal 100 ratings untuk collaborative filtering)
INSERT INTO ratings (user_id, product_id, rating) VALUES
-- User 2 (Budi)
(2, 1, 5), (2, 2, 4), (2, 3, 5), (2, 4, 3), (2, 5, 4),
-- User 3 (Siti)
(3, 1, 4), (3, 2, 5), (3, 3, 4), (3, 6, 5), (3, 7, 3),
-- User 4 (Ahmad)
(4, 1, 3), (4, 4, 5), (4, 5, 4), (4, 8, 5), (4, 9, 4),
-- User 5 (Dewi)
(5, 2, 4), (5, 3, 5), (5, 6, 4), (5, 10, 5), (5, 11, 3),
-- User 6 (Rudi)
(6, 1, 5), (6, 5, 4), (6, 7, 5), (6, 12, 4), (6, 13, 5),
-- User 7 (Rina)
(7, 2, 3), (7, 4, 4), (7, 8, 5), (7, 14, 4), (7, 15, 5),
-- User 8 (Hendra)
(8, 3, 5), (8, 6, 4), (8, 9, 5), (8, 16, 3), (8, 17, 4),
-- User 9 (Lina)
(9, 1, 4), (9, 7, 5), (9, 10, 4), (9, 18, 5), (9, 19, 3),
-- User 10 (Bambang)
(10, 2, 5), (10, 5, 4), (10, 11, 5), (10, 20, 4), (10, 21, 5),
-- User 11 (Citra)
(11, 3, 4), (11, 8, 5), (11, 12, 4), (11, 22, 5), (11, 23, 3),
-- User 12 (Doni)
(12, 1, 5), (12, 4, 4), (12, 13, 5), (12, 24, 4), (12, 25, 5),
-- User 13 (Eka)
(13, 2, 3), (13, 6, 4), (13, 14, 5), (13, 1, 4), (13, 3, 5),
-- User 14 (Fajar)
(14, 3, 5), (14, 7, 4), (14, 15, 5), (14, 2, 3), (14, 4, 4),
-- User 15 (Gita)
(15, 1, 4), (15, 9, 5), (15, 16, 4), (15, 5, 5), (15, 6, 3),
-- User 16 (Haris)
(16, 2, 5), (16, 10, 4), (16, 17, 5), (16, 7, 4), (16, 8, 5),
-- User 17 (Indah)
(17, 4, 4), (17, 11, 5), (17, 18, 4), (17, 9, 5), (17, 10, 3),
-- User 18 (Joko)
(18, 5, 5), (18, 12, 4), (18, 19, 5), (18, 11, 4), (18, 12, 5),
-- User 19 (Karina)
(19, 6, 3), (19, 13, 4), (19, 20, 5), (19, 13, 4), (19, 14, 5),
-- User 20 (Lukman)
(20, 7, 5), (20, 14, 4), (20, 21, 5), (20, 15, 3), (20, 16, 4),
-- User 21 (Additional ratings)
(21, 8, 4), (21, 15, 5), (21, 22, 4), (21, 17, 5), (21, 18, 3);

-- Buat index untuk performa
CREATE INDEX idx_ratings_user ON ratings(user_id);
CREATE INDEX idx_ratings_product ON ratings(product_id);
CREATE INDEX idx_users_email ON users(email);
