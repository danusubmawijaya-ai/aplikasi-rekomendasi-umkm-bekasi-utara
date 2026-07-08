<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/Product.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$product = new Product($conn);
$categories = $product->getAllCategories();
$popular_products = $product->getAllProducts();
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
            --primary-color: #10b981;
            --secondary-color: #34d399;
            --dark-color: #064e3b;
            --light-color: #ecfdf5;
            --text-color: #1f2937;
            --border-color: #d1fae5;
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
        .navbar-landing {
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand-landing {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link-landing {
            font-weight: 500;
            color: var(--text-color) !important;
            margin: 0 12px;
            transition: all 0.3s;
        }

        .nav-link-landing:hover {
            color: var(--primary-color) !important;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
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

        /* Category Cards */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

        .product-card-landing {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
        }

        .product-card-landing:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.1);
        }

        .product-image-landing {
            width: 100%;
            height: 160px;
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
        }

        .product-info-landing {
            padding: 16px;
        }

        .product-name-landing {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95rem;
            line-height: 1.3;
        }

        .product-category-landing {
            display: inline-block;
            background: var(--light-color);
            color: var(--primary-color);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .product-rating-landing {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }

        .stars {
            color: #ffc107;
        }

        /* Footer */
        .footer-landing {
            background: var(--dark-color);
            color: white;
            padding: 60px 0 20px;
            margin-top: 80px;
        }

        .footer-content {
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

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.6);
        }

        /* Responsive */
        @media (max-width: 375px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 0.95rem;
                margin-bottom: 24px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 12px;
            }

            .btn-hero {
                width: 100%;
                padding: 12px 24px;
            }

            .section-title {
                font-size: 1.5rem;
                margin-bottom: 40px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .category-card {
                padding: 20px 16px;
            }

            .category-icon {
                font-size: 2.5rem;
            }

            .category-name {
                font-size: 0.95rem;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .product-card-landing {
                border-radius: 10px;
            }

            .product-image-landing {
                height: 140px;
                font-size: 2rem;
            }

            .product-info-landing {
                padding: 12px;
            }

            .product-name-landing {
                font-size: 0.9rem;
            }

            .product-category-landing {
                padding: 3px 8px;
                font-size: 0.7rem;
            }

            .product-rating-landing {
                font-size: 0.85rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 24px;
                margin-bottom: 24px;
            }

            .footer-section h5 {
                font-size: 1rem;
                margin-bottom: 12px;
            }

            .footer-section p {
                font-size: 0.9rem;
                line-height: 1.6;
            }
        }

        @media (min-width: 376px) and (max-width: 576px) {
            .hero-title {
                font-size: 2.4rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                margin-bottom: 28px;
            }

            .hero-buttons {
                flex-direction: column;
                gap: 14px;
            }

            .btn-hero {
                width: 100%;
            }

            .section-title {
                font-size: 1.8rem;
                margin-bottom: 48px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }

            .category-card {
                padding: 24px 18px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }

            .product-image-landing {
                height: 150px;
            }

            .product-info-landing {
                padding: 14px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 28px;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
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

            .footer-content {
                grid-template-columns: repeat(2, 1fr);
                gap: 32px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .hero-title {
                font-size: 3rem;
            }

            .category-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .product-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .footer-content {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1025px) {
            .hero-title {
                font-size: 3.5rem;
            }

            .category-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }

            .footer-content {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-landing">
        <div class="container">
            <a class="navbar-brand navbar-brand-landing" href="landing.php">
                <i class="fas fa-utensils"></i> UMKM Recommend
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-landing" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-landing" href="#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-landing" href="#produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-landing" href="login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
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

    <!-- Category Section -->
    <section class="section" id="kategori">
        <div class="container">
            <h2 class="section-title">Jelajahi Kategori</h2>
            <div class="category-grid">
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

    <!-- Popular Products Section -->
    <section class="section" style="background: var(--light-color);" id="produk">
        <div class="container">
            <h2 class="section-title">Produk Populer</h2>
            <div class="product-grid">
                <?php 
                $count = 0;
                foreach ($popular_products as $prod): 
                    if ($count >= 8) break;
                    $count++;
                ?>
                    <div class="product-card-landing">
                        <div class="product-image-landing">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="product-info-landing">
                            <div class="product-category-landing">
                                <?php echo htmlspecialchars($prod['kategori']); ?>
                            </div>
                            <h5 class="product-name-landing"><?php echo htmlspecialchars($prod['nama_produk']); ?></h5>
                            <div class="product-rating-landing">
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
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-landing">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h5><i class="fas fa-utensils"></i> UMKM Recommend</h5>
                    <p>Platform rekomendasi produk UMKM yang menggunakan teknologi Collaborative Filtering untuk memberikan rekomendasi terbaik sesuai preferensi Anda.</p>
                </div>
                <div class="footer-section">
                    <h5>Fitur</h5>
                    <p>✓ Rekomendasi Personal<br>✓ Rating Produk<br>✓ Filter Kategori<br>✓ Teknologi AI</p>
                </div>
                <div class="footer-section">
                    <h5>Tentang</h5>
                    <p>Sistem ini dirancang untuk membantu Anda menemukan produk UMKM terbaik berdasarkan preferensi dan rating dari pengguna lain.</p>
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
