<?php
require_once '../config/database.php';
require_once '../config/session.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if (!isAdmin()) {
    header("Location: ../access_denied.php");
    exit();
}

// Hitung statistik
$popular_products = $conn->query("SELECT id, avg_rating, rating_count FROM products LEFT JOIN (SELECT product_id, AVG(rating) as avg_rating, COUNT(id) as rating_count FROM ratings GROUP BY product_id) r ON products.id = r.product_id")->fetch_all(MYSQLI_ASSOC);
$total_products = count($popular_products);

// Hitung jumlah pengguna yang pernah memberi rating
$users_query = "SELECT COUNT(DISTINCT user_id) as total_users FROM ratings";
$users_result = $conn->query($users_query);
$users_data = $users_result->fetch_assoc();
$total_active_users = $users_data['total_users'];

// Hitung total ratings
$total_ratings_result = $conn->query("SELECT COUNT(*) as count FROM ratings");
$total_ratings = $total_ratings_result->fetch_assoc()['count'];

// Hitung rating rata-rata keseluruhan
$avg_rating_result = $conn->query("SELECT AVG(rating) as avg_rating FROM ratings");
$avg_rating_data = $avg_rating_result->fetch_assoc();
$overall_avg_rating = $avg_rating_data['avg_rating'] ? round($avg_rating_data['avg_rating'], 1) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UMKM Recommend</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: var(--text-color);
        }

        .sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding: 20px 0;
            position: fixed;
            left: 0;
            width: 250px;
            color: white;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 30px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }

        .nav-link-admin {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-link-admin:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-left-color: white;
        }

        .nav-link-admin.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
            border-left-color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 5px solid var(--primary-color);
            transition: all 0.3s;
        }

        .stat-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            transform: translateY(-3px);
        }

        .stat-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #999;
            font-weight: 500;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
        }

        .menu-card:hover {
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            transform: translateY(-5px);
            border-color: var(--primary-color);
        }

        .menu-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .menu-title {
            font-weight: 600;
            font-size: 1rem;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .menu-desc {
            font-size: 0.8rem;
            color: #999;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-divider {
            margin: 40px 0 30px 0;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                padding: 20px;
            }

            .dashboard-title {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 150px;
                padding: 10px 0;
            }

            .sidebar-brand {
                font-size: 1rem;
                padding: 15px;
            }

            .nav-link-admin {
                padding: 10px 15px;
                font-size: 0.85rem;
            }

            .main-content {
                margin-left: 150px;
                padding: 15px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-leaf"></i> UMKM Recommend
        </div>
        <a href="dashboard.php" class="nav-link-admin active">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="products.php" class="nav-link-admin">
            <i class="fas fa-box"></i> Kelola Produk
        </a>
        <a href="evaluasi_mae.php" class="nav-link-admin">
            <i class="fas fa-chart-bar"></i> Evaluasi MAE
        </a>
        <a href="users.php" class="nav-link-admin">
            <i class="fas fa-users"></i> Kelola Pengguna
        </a>
        <hr style="border-color: rgba(255,255,255,0.2); margin: 20px 0;">
        <a href="<?php echo strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? '../profile.php' : 'profile.php'; ?>" class="nav-link-admin">
            <i class="fas fa-user-cog"></i> Profil Saya
        </a>
        <a href="../logout.php" class="nav-link-admin">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="dashboard-header">
            <div>
                <h1 class="dashboard-title"><i class="fas fa-chart-line"></i> Dashboard</h1>
                <p style="color: #999; margin: 5px 0 0 0;">Selamat datang kembali, Admin!</p>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-weight: 600; color: var(--dark-color);"><?php echo $_SESSION['user_name']; ?></div>
                    <small style="color: #999;">Administrator</small>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-value"><?php echo $total_products; ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo $total_active_users; ?></div>
                <div class="stat-label">Pengguna Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-star"></i></div>
                <div class="stat-value"><?php echo $total_ratings; ?></div>
                <div class="stat-label">Total Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-heart"></i></div>
                <div class="stat-value"><?php echo $overall_avg_rating; ?>★</div>
                <div class="stat-label">Rating Rata-rata</div>
            </div>
        </div>

        <!-- Management Section -->
        <div class="section-divider">
            <h2 class="section-title"><i class="fas fa-cogs"></i> Manajemen Sistem</h2>
        </div>

        <div class="menu-grid">
            <a href="products.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-box"></i></div>
                <div class="menu-title">Kelola Produk</div>
                <div class="menu-desc">Tambah, edit, atau hapus produk</div>
            </a>
            <a href="evaluasi_mae.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-chart-bar"></i></div>
                <div class="menu-title">Evaluasi MAE</div>
                <div class="menu-desc">Hitung akurasi rekomendasi</div>
            </a>
            <a href="users.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-users"></i></div>
                <div class="menu-title">Kelola Pengguna</div>
                <div class="menu-desc">Lihat dan hapus pengguna</div>
            </a>
            <a href="../profile.php" class="menu-card">
                <div class="menu-icon"><i class="fas fa-user-cog"></i></div>
                <div class="menu-title">Profil Admin</div>
                <div class="menu-desc">Edit data dan password</div>
            </a>
        </div>

        <!-- Info Section -->
        <div class="section-divider">
            <h2 class="section-title"><i class="fas fa-info-circle"></i> Informasi</h2>
        </div>

        <div style="background: white; padding: 20px; border-radius: 12px; border-left: 5px solid var(--primary-color);">
            <p style="margin: 0; color: var(--text-color); line-height: 1.6;">
                <strong>Sistem UMKM Recommend</strong> menggunakan metode <strong>User-Based Collaborative Filtering</strong> dengan <strong>Cosine Similarity</strong> untuk memberikan rekomendasi produk yang dipersonalisasi. 
                <br><br>
                Setiap interaksi pengguna dengan produk membantu sistem belajar dan memberikan rekomendasi yang semakin akurat.
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
