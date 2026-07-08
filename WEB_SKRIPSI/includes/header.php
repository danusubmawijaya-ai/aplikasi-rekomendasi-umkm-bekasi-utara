<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$base_path = dirname(dirname(__FILE__));
require_once $base_path . '/config/session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Rekomendasi UMKM Bekasi Utara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #16a34a;
            --secondary-color: #22c55e;
            --tertiary-color: #84cc16;
            --dark-color: #15803d;
            --light-color: #f0fdf4;
            --lighter-color: #dcfce7;
            --text-color: #1f2937;
            --border-color: #bbf7d0;
            --success-color: #059669;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --info-color: #0891b2;
            --accent1: #06b6d4;
            --accent2: #f59e0b;
            --accent3: #8b5cf6;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: var(--light-color);
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-color);
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
            padding: 14px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link {
            margin-left: 16px;
            transition: all 0.3s;
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .dropdown-menu {
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        .dropdown-item {
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .dropdown-item:hover {
            background-color: var(--light-color);
            color: var(--primary-color);
        }
        
        .container-main {
            margin-top: 40px;
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--dark-color);
        }
        
        .section-subtitle {
            font-size: 0.95rem;
            color: #999;
            margin-bottom: 32px;
        }
        
        .product-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        
        .product-card:hover {
            box-shadow: 0 12px 32px rgba(22, 163, 74, 0.15);
            transform: translateY(-6px);
            border-color: var(--primary-color);
        }
        
        .product-image {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            overflow: hidden;
            position: relative;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        .product-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            font-size: 3rem;
            opacity: 0.8;
        }
        
        .product-image i {
            opacity: 0.8;
        }
        
        .product-body {
            padding: 18px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            line-height: 1.4;
            min-height: 2.8em;
        }
        
        .product-desc {
            font-size: 0.85rem;
            color: #999;
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .star-rating {
            color: #ffc107;
            font-size: 0.9rem;
            display: flex;
            gap: 2px;
        }
        
        .rating-count {
            font-size: 0.85rem;
            color: #999;
        }
        
        .rating-input {
            display: flex;
            gap: 4px;
            font-size: 1.3rem;
            margin-bottom: 12px;
        }
        
        .rating-input .star {
            cursor: pointer;
            color: #ddd;
            transition: all 0.2s;
        }
        
        .rating-input .star:hover,
        .rating-input .star.active {
            color: #ffc107;
            transform: scale(1.1);
        }
        
        .btn-rate {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-rate:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
            color: white;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
            text-align: center;
        }
        
        .card {
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 12px;
        }
        
        .card-header {
            background-color: var(--light-color);
            border-bottom: 1px solid var(--border-color);
            padding: 16px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 16px;
        }
        
        .badge-rating {
            background-color: var(--success-color);
            font-size: 0.85rem;
            padding: 4px 8px;
            border-radius: 6px;
        }
        
        .recommendation-section {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }
        
        .recommendation-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .recommendation-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        
        .recommendation-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }
        
        .empty-state-icon {
            font-size: 3.5rem;
            color: #ddd;
            margin-bottom: 16px;
        }
        
        .empty-state-text {
            color: #999;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .table {
            border-collapse: collapse;
        }
        
        .table th {
            background-color: var(--light-color);
            font-weight: 600;
            border-bottom: 2px solid var(--border-color);
        }
        
        .table td {
            border-bottom: 1px solid var(--border-color);
        }
        
        /* Category Filter Styles */
        .category-filter {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 32px;
        }
        
        .filter-header {
            margin-bottom: 18px;
        }
        
        .filter-header h5 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }
        
        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .category-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            background-color: var(--light-color);
            border: 2px solid transparent;
            border-radius: 24px;
            color: var(--text-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }
        
        .category-btn:hover {
            background-color: #f0f0f0;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .category-btn.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-color: transparent;
        }
        
        .category-btn i {
            font-size: 0.85rem;
        }
        
        /* Product Category Badge */
        .product-category-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 10;
        }
        
        .badge-text {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Search Section */
        .search-section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-bottom: 32px;
        }

        .search-form {
            width: 100%;
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input-wrapper i {
            position: absolute;
            left: 16px;
            color: #999;
            font-size: 1rem;
        }

        .search-input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
        }

        .search-input::placeholder {
            color: #ccc;
        }

        .search-clear {
            position: absolute;
            right: 16px;
            color: #999;
            cursor: pointer;
            text-decoration: none;
            font-size: 1.1rem;
            transition: all 0.2s;
        }

        .search-clear:hover {
            color: var(--primary-color);
        }

        /* Mobile Responsive - Extra Small Devices */
        @media (max-width: 375px) {
            .navbar-brand {
                font-size: 1.1rem;
            }

            .nav-link {
                margin-left: 8px;
                font-size: 0.85rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .section-subtitle {
                font-size: 0.85rem;
            }

            .product-card {
                border-radius: 10px;
            }

            .product-image {
                height: 150px;
                font-size: 2.5rem;
            }

            .product-body {
                padding: 14px;
            }

            .product-name {
                font-size: 0.95rem;
                min-height: 2.5em;
            }

            .product-desc {
                font-size: 0.8rem;
            }

            .btn-rate {
                padding: 8px 12px;
                font-size: 0.85rem;
            }

            .rating-input {
                font-size: 1.1rem;
            }

            .search-section {
                padding: 16px;
                margin-bottom: 20px;
            }

            .search-input {
                padding: 12px 14px 12px 40px;
                font-size: 0.9rem;
            }

            .search-input-wrapper i {
                left: 12px;
            }

            .search-clear {
                right: 12px;
                font-size: 1rem;
            }

            .category-filter {
                padding: 16px;
                margin-bottom: 20px;
            }

            .filter-header h5 {
                font-size: 0.95rem;
            }

            .category-buttons {
                gap: 8px;
            }

            .category-btn {
                padding: 8px 14px;
                font-size: 0.85rem;
            }

            .badge-text {
                padding: 5px 10px;
                font-size: 0.7rem;
            }

            .container-main {
                margin-top: 20px;
                margin-bottom: 20px;
            }

            .recommendation-section {
                padding: 16px;
            }

            .empty-state {
                padding: 30px 16px;
            }

            .empty-state-icon {
                font-size: 3rem;
            }
        }

        /* Mobile Responsive - Small Devices (376px - 576px) */
        @media (min-width: 376px) and (max-width: 576px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .nav-link {
                margin-left: 10px;
                font-size: 0.9rem;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .section-subtitle {
                font-size: 0.9rem;
            }

            .product-image {
                height: 160px;
                font-size: 2.8rem;
            }

            .product-body {
                padding: 15px;
            }

            .product-name {
                font-size: 0.95rem;
            }

            .product-desc {
                font-size: 0.8rem;
            }

            .btn-rate {
                padding: 9px 14px;
                font-size: 0.88rem;
            }

            .search-section {
                padding: 18px;
                margin-bottom: 24px;
            }

            .search-input {
                padding: 12px 15px 12px 42px;
                font-size: 0.92rem;
            }

            .category-filter {
                padding: 18px;
                margin-bottom: 24px;
            }

            .category-buttons {
                gap: 9px;
            }

            .category-btn {
                padding: 9px 15px;
                font-size: 0.87rem;
            }

            .container-main {
                margin-top: 24px;
                margin-bottom: 24px;
            }
        }

        /* Tablet Responsive (577px - 768px) */
        @media (min-width: 577px) and (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .product-card {
                margin-bottom: 16px;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .search-section {
                padding: 20px;
                margin-bottom: 28px;
            }

            .category-filter {
                padding: 20px;
                margin-bottom: 28px;
            }

            .container-main {
                margin-top: 28px;
                margin-bottom: 28px;
            }
        }

        /* Large Desktop (1200px+) */
        @media (min-width: 1200px) {
            .container-main {
                margin-top: 40px;
                margin-bottom: 40px;
            }

            .section-title {
                font-size: 2rem;
            }

            .product-card {
                margin-bottom: 20px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-utensils"></i> UMKM Recommend
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="fas fa-home"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="rekomendasi.php">
                                <i class="fas fa-lightbulb"></i> Rekomendasi
                            </a>
                        </li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-cogs"></i> Admin
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                                    <li><a class="dropdown-item" href="products.php"><i class="fas fa-box"></i> Kelola Produk</a></li>
                                    <li><a class="dropdown-item" href="evaluasi_mae.php"><i class="fas fa-chart-bar"></i> Evaluasi MAE</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> 
                                <?php echo $_SESSION['user_name']; ?>
                                <?php if (isAdmin()): ?>
                                    <span style="background-color: #ffc107; color: #222; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; margin-left: 8px; font-weight: 600;">ADMIN</span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-cog"></i> Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php if (isAdmin()): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../login.php?switch_mode=1&email=' . urlencode($_SESSION['user_email']) : 'login.php?switch_mode=1&email=' . urlencode($_SESSION['user_email']); ?>">
                                            <i class="fas fa-exchange-alt"></i> Switch to User
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../logout.php' : 'logout.php'; ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="landing.php">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="fas fa-sign-in-alt"></i> User Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/login.php">
                                <i class="fas fa-lock"></i> Admin Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container container-main">
