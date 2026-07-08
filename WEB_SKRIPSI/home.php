<?php
require_once 'config/database.php';
require_once 'classes/Product.php';

$product = new Product($conn);
$categories = $product->getAllCategories();
$popular_products = $product->getAllProducts();

// Get top products by rating
usort($popular_products, function($a, $b) {
    $rating_a = isset($a['avg_rating']) ? $a['avg_rating'] : 0;
    $rating_b = isset($b['avg_rating']) ? $b['avg_rating'] : 0;
    return $rating_b <=> $rating_a;
});
$top_products = array_slice($popular_products, 0, 12);

// Hitung statistik
$total_products = count($popular_products);

// Hitung jumlah pengguna yang pernah memberi rating
$users_query = "SELECT COUNT(DISTINCT user_id) as total_users FROM ratings";
$users_result = $conn->query($users_query);
$users_data = $users_result->fetch_assoc();
$total_active_users = $users_data['total_users'];

// Hitung rating rata-rata keseluruhan
$avg_rating_query = "SELECT AVG(rating) as avg_rating FROM ratings";
$avg_rating_result = $conn->query($avg_rating_query);
$avg_rating_data = $avg_rating_result->fetch_assoc();
$overall_avg_rating = $avg_rating_data['avg_rating'] ? round($avg_rating_data['avg_rating'], 1) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Recommend - Temukan Makanan UMKM Favoritmu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #228B22;
            --secondary-color: #2d5016;
            --dark-color: #1a3a1a;
            --light-color: #e8f5e9;
            --text-color: #1f2937;
            --border-color: #c8e6c9;
            --accent1: #6366f1;
            --accent2: #f59e0b;
            --accent3: #ec4899;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: #fff;
        }

        /* Navbar */
        .navbar-home {
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand-home {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link-home {
            font-weight: 500;
            color: var(--text-color) !important;
            margin: 0 12px;
            transition: all 0.3s;
        }

        .nav-link-home:hover {
            color: var(--primary-color) !important;
        }

        .btn-nav-login {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-nav-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
            color: white;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #228B22 0%, #2d5016 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.95;
            font-weight: 300;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 14px 32px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero-primary {
            background: white;
            color: var(--primary-color);
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-hero-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-hero-secondary:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        /* Section */
        .section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 60px;
            color: var(--dark-color);
        }

        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .stat-card {
            text-align: center;
            padding: 24px;
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 6px;
        }

        .stat-label {
            color: #999;
            font-size: 1rem;
        }

        /* Category Cards */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .category-card {
            background: white;
            border-radius: 16px;
            padding: 32px 24px;
            text-align: center;
            border: 2px solid var(--border-color);
            transition: all 0.3s;
            cursor: pointer;
        }

        .category-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(16, 185, 129, 0.15);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 16px;
        }

        .category-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-color);
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 24px;
        }

        .product-card-home {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
        }

        .product-card-home:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.1);
        }

        .product-image-home {
            width: 100%;
            height: 160px;
            background: linear-gradient(135deg, #228B22 0%, #2d5016 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
        }

        .product-info-home {
            padding: 16px;
        }

        .product-name-home {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95rem;
            line-height: 1.3;
        }

        .product-category-home {
            display: inline-block;
            background: var(--light-color);
            color: var(--primary-color);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .product-rating-home {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }

        .stars {
            color: #ffc107;
        }

        /* Features Section */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 32px;
        }

        .feature-card {
            text-align: center;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 20px;
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 12px;
            color: var(--dark-color);
        }

        .feature-desc {
            color: #999;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* Footer */
        .footer-home {
            background: var(--dark-color);
            color: white;
            padding: 60px 0 20px;
            margin-top: 80px;
        }

        .footer-content-home {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h5 {
            font-weight: 700;
            margin-bottom: 16px;
            font-size: 1.1rem;
        }

        .footer-section p {
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer-section ul li a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.6);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 60px 30px;
            border-radius: 16px;
            text-align: center;
            margin: 60px 0;
        }

        .cta-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .cta-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 24px;
        }

        .cta-button {
            background: white;
            color: var(--primary-color);
            padding: 14px 32px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        /* Responsive */
        @media (max-width: 375px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 0.95rem;
            }

            .section-title {
                font-size: 1.5rem;
                margin-bottom: 40px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 12px;
            }

            .btn-hero {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .cta-section {
                padding: 40px 20px;
                margin: 40px 0;
            }

            .cta-title {
                font-size: 1.4rem;
            }

            .cta-subtitle {
                font-size: 0.95rem;
            }
        }

        @media (min-width: 376px) and (max-width: 576px) {
            .hero-title {
                font-size: 2.4rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.8rem;
                margin-bottom: 48px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 14px;
            }

            .btn-hero {
                width: 100%;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .category-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }

            .product-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }
        }

        @media (min-width: 1025px) {
            .hero-title {
                font-size: 3.5rem;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .category-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-home">
        <div class="container-lg">
            <a class="navbar-brand navbar-brand-home" href="home.php">
                <i class="fas fa-utensils"></i> UMKM Recommend
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-home" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-home" href="#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-home" href="#produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php" class="btn-nav-login">
                            <i class="fas fa-sign-in-alt"></i> Login / Daftar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container-lg">
            <div class="hero-content">
                <h1 class="hero-title">Temukan Makanan UMKM Favoritmu</h1>
                <p class="hero-subtitle">Rekomendasi pintar berdasarkan selera kamu dengan teknologi Collaborative Filtering</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn-hero btn-hero-primary">
                        <i class="fas fa-arrow-right"></i> Mulai Sekarang
                    </a>
                    <a href="#produk" class="btn-hero btn-hero-secondary">
                        <i class="fas fa-eye"></i> Lihat Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section">
        <div class="container-lg">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_products; ?>+</div>
                    <div class="stat-label">Produk UMKM</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_active_users; ?>+</div>
                    <div class="stat-label">Pengguna Aktif</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number"><?php echo $overall_avg_rating; ?>★</div>
                    <div class="stat-label">Rating Rata-rata</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <div class="stat-number">CF</div>
                    <div class="stat-label">User-Based CF</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" style="background: var(--light-color);">
        <div class="container-lg">
            <h2 class="section-title">Mengapa Memilih UMKM Recommend?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="feature-title">AI Recommendation</h3>
                    <p class="feature-desc">Teknologi Collaborative Filtering untuk rekomendasi yang dipersonalisasi sesuai preferensi Anda</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="feature-title">UMKM Lokal</h3>
                    <p class="feature-desc">Mendukung produk UMKM lokal berkualitas dari berbagai daerah di Indonesia</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="feature-title">Rating Jujur</h3>
                    <p class="feature-desc">Sistem rating dari pengguna nyata untuk membantu Anda membuat keputusan terbaik</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="feature-title">Mobile Friendly</h3>
                    <p class="feature-desc">Akses mudah dari perangkat apapun dengan antarmuka yang responsif dan user-friendly</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightning"></i>
                    </div>
                    <h3 class="feature-title">Cepat & Efisien</h3>
                    <p class="feature-desc">Rekomendasi tercepat dengan teknologi kalkulasi cosine similarity yang optimal</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="feature-title">Aman & Terpercaya</h3>
                    <p class="feature-desc">Data Anda aman dengan sistem keamanan modern dan enkripsi yang terjamin</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Section -->
    <section class="section">
        <div class="container-lg">
            <h2 class="section-title">Jelajahi Kategori</h2>
            <div class="category-grid" id="kategori">
                <div class="category-card">
                    <div class="category-icon">🍜</div>
                    <div class="category-name">Makanan Berat</div>
                </div>
                <div class="category-card">
                    <div class="category-icon">🍢</div>
                    <div class="category-name">Street Food</div>
                </div>
                <div class="category-card">
                    <div class="category-icon">🧋</div>
                    <div class="category-name">Minuman</div>
                </div>
                <div class="category-card">
                    <div class="category-icon">🏠</div>
                    <div class="category-name">Rumahan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Products Section -->
    <section class="section" style="background: var(--light-color);" id="produk">
        <div class="container-lg">
            <h2 class="section-title">Produk Terpopuler</h2>
            <div class="product-grid">
                <?php 
                foreach ($top_products as $prod): 
                ?>
                    <a href="product_detail.php?id=<?php echo $prod['id']; ?>" style="text-decoration: none; color: inherit;">
                        <div class="product-card-home">
                            <div class="product-image-home">
                                <?php if ($prod['gambar'] && file_exists($prod['gambar'])): ?>
                                    <img src="<?php echo htmlspecialchars($prod['gambar']); ?>" alt="<?php echo htmlspecialchars($prod['nama_produk']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-box"></i>
                                <?php endif; ?>
                            </div>
                            <div class="product-info-home">
                                <div class="product-category-home">
                                    <?php echo htmlspecialchars($prod['kategori']); ?>
                                </div>
                                <h5 class="product-name-home"><?php echo htmlspecialchars($prod['nama_produk']); ?></h5>
                                <div class="product-rating-home">
                                    <span class="stars">
                                        <?php 
                                        $rating = isset($prod['avg_rating']) ? round($prod['avg_rating']) : 0;
                                        for ($i = 0; $i < 5; $i++) {
                                            echo $i < $rating ? '⭐' : '☆';
                                        }
                                        ?>
                                    </span>
                                    <span><?php echo isset($prod['avg_rating']) ? number_format($prod['avg_rating'], 1) : '0'; ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="container-lg">
        <div class="cta-section">
            <h2 class="cta-title">Siap Menemukan Produk UMKM Terbaik?</h2>
            <p class="cta-subtitle">Login sekarang dan dapatkan rekomendasi personal yang disesuaikan dengan preferensi Anda</p>
            <a href="login.php" class="cta-button">
                <i class="fas fa-sign-in-alt"></i> Login Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-home">
        <div class="container-lg">
            <div class="footer-content-home">
                <div class="footer-section">
                    <h5><i class="fas fa-utensils"></i> UMKM Recommend</h5>
                    <p>Platform rekomendasi produk UMKM yang menggunakan teknologi Collaborative Filtering untuk memberikan rekomendasi terbaik sesuai preferensi Anda.</p>
                </div>
                <div class="footer-section">
                    <h5>Navigasi</h5>
                    <ul>
                        <li><a href="home.php">Home</a></li>
                        <li><a href="#kategori">Kategori</a></li>
                        <li><a href="#produk">Produk</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Fitur</h5>
                    <ul>
                        <li><a href="#">Rekomendasi Personal</a></li>
                        <li><a href="#">Rating Produk</a></li>
                        <li><a href="#">Filter Kategori</a></li>
                        <li><a href="#">Teknologi AI</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Tentang</h5>
                    <p>Sistem ini dirancang untuk membantu Anda menemukan produk UMKM terbaik berdasarkan preferensi dan rating dari pengguna lain yang memiliki selera mirip dengan Anda.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 UMKM Recommend. Semua hak dilindungi. | Collaborative Filtering Technology</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
