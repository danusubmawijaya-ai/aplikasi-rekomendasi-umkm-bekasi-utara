<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/Product.php';
require_once 'classes/Rating.php';

$product_id = $_GET['id'] ?? 0;

if (!$product_id) {
    header("Location: index.php");
    exit();
}

$product = new Product($conn);
$product_data = $product->getProductById($product_id);

if (!$product_data) {
    header("Location: index.php");
    exit();
}

// Ambil seller yang menjual produk ini
$sellers_query = "SELECT us.* FROM umkm_sellers us 
                 INNER JOIN seller_products sp ON us.id = sp.seller_id 
                 WHERE sp.product_id = ? AND sp.tersedia = 1
                 ORDER BY us.nama_umkm ASC";
$stmt = $conn->prepare($sellers_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$sellers_result = $stmt->get_result();
$sellers = [];
while ($row = $sellers_result->fetch_assoc()) {
    $sellers[] = $row;
}

// Ambil rating user jika sudah login
$user_rating = null;
if (isLoggedIn()) {
    $rating = new Rating($conn);
    $user_rating = $rating->getUserRating($_SESSION['user_id'], $product_id);
}
?>
<?php require_once 'includes/header.php'; ?>

<style>
    .product-detail-hero {
        background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
        color: white;
        padding: 40px 0;
        margin-bottom: 40px;
    }

    .product-image-container {
        background: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image-container img {
        max-width: 100%;
        max-height: 400px;
        object-fit: contain;
        border-radius: 8px;
    }

    .product-image-placeholder {
        font-size: 100px;
        color: #ddd;
        opacity: 0.5;
    }

    .product-info {
        background: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .product-price {
        font-size: 2rem;
        font-weight: 700;
        color: #16a34a;
        margin: 20px 0;
    }

    .rating-section {
        margin: 30px 0;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
    }

    .rating-display {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .rating-score {
        font-size: 2.5rem;
        font-weight: 700;
        color: #16a34a;
    }

    .rating-stars {
        color: #ffc107;
        font-size: 1.3rem;
    }

    .rating-count {
        color: #999;
        font-size: 0.9rem;
    }

    .sellers-section {
        margin-top: 40px;
    }

    .seller-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 20px;
        border-left: 5px solid #16a34a;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }

    .seller-card:hover {
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.15);
        transform: translateY(-2px);
    }

    .seller-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .seller-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin: 15px 0;
    }

    .seller-info-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .seller-info-icon {
        color: #16a34a;
        font-size: 1.2rem;
        margin-top: 2px;
        min-width: 24px;
        text-align: center;
    }

    .seller-info-text {
        flex: 1;
    }

    .seller-info-label {
        font-size: 0.85rem;
        color: #999;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .seller-info-value {
        color: #333;
        font-weight: 500;
        line-height: 1.4;
    }

    .rating-input-section {
        background: white;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .rating-input-group {
        display: flex;
        gap: 10px;
        font-size: 2rem;
        margin: 20px 0;
    }

    .rating-input-group .star {
        cursor: pointer;
        color: #ddd;
        transition: all 0.2s;
    }

    .rating-input-group .star:hover,
    .rating-input-group .star.active {
        color: #ffc107;
        transform: scale(1.15);
    }

    .btn-submit-rating {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit-rating:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(22, 163, 74, 0.3);
    }

    .no-sellers {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .no-sellers-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .product-info {
            padding: 20px;
        }

        .seller-info {
            grid-template-columns: 1fr;
        }

        .product-price {
            font-size: 1.8rem;
        }

        .rating-score {
            font-size: 2rem;
        }

        .product-detail-hero {
            padding: 20px 0;
            margin-bottom: 20px;
        }
    }
</style>

<div class="product-detail-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <a href="index.php" class="text-white" style="text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Produk
                </a>
                <h1 class="mt-3 mb-0"><?php echo htmlspecialchars($product_data['nama_produk']); ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Gambar Produk -->
        <div class="col-md-5 mb-4">
            <div class="product-image-container">
                <?php if ($product_data['gambar'] && file_exists($product_data['gambar'])): ?>
                    <img src="<?php echo htmlspecialchars($product_data['gambar']); ?>" alt="<?php echo htmlspecialchars($product_data['nama_produk']); ?>">
                <?php else: ?>
                    <div class="product-image-placeholder">
                        <i class="fas fa-box"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Info Produk -->
        <div class="col-md-7">
            <div class="product-info">
                <h2><?php echo htmlspecialchars($product_data['nama_produk']); ?></h2>
                
                <p class="text-muted" style="margin-top: 15px; line-height: 1.6;">
                    <?php echo htmlspecialchars($product_data['deskripsi']); ?>
                </p>

                <?php if ($product_data['harga']): ?>
                    <div class="product-price">
                        Rp <?php echo number_format($product_data['harga'], 0, ',', '.'); ?>
                    </div>
                <?php endif; ?>

                <!-- Rating Section -->
                <div class="rating-section">
                    <div class="rating-display">
                        <div class="rating-score">
                            <?php echo $product_data['avg_rating'] ? number_format($product_data['avg_rating'], 1) : 'Belum'; ?>
                        </div>
                        <div>
                            <div class="rating-stars">
                                <?php 
                                $stars = round($product_data['avg_rating'] ?? 0);
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $stars ? '★' : '☆';
                                }
                                ?>
                            </div>
                            <div class="rating-count">
                                <?php echo ($product_data['rating_count'] ?? 0) . ' rating'; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rating Input (Jika sudah login) -->
                <?php if (isLoggedIn()): ?>
                    <div class="rating-input-section">
                        <h5 class="mb-3">Berikan Rating Anda</h5>
                        <?php if ($user_rating): ?>
                            <!-- Menampilkan rating yang sudah diberikan -->
                            <div style="padding: 15px; background: #e8f5e9; border-radius: 8px; border-left: 4px solid #16a34a;">
                                <p style="margin: 0; color: #16a34a; font-weight: 600;">
                                    <i class="fas fa-check-circle"></i> Anda sudah memberikan rating
                                </p>
                                <div class="rating-input-group" style="margin-top: 12px;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?php echo $user_rating['rating'] >= $i ? 'active' : ''; ?>" 
                                              style="cursor: default; opacity: <?php echo $user_rating['rating'] >= $i ? '1' : '0.3'; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                                <p style="margin: 12px 0 0 0; color: #666; font-size: 0.9rem;">
                                    <i class="fas fa-info-circle"></i> Satu user hanya bisa memberikan rating sekali per produk
                                </p>
                            </div>
                        <?php else: ?>
                            <!-- Form untuk memberikan rating -->
                            <form id="ratingForm" method="POST" action="submit_rating.php">
                                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                
                                <div class="rating-input-group">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star" 
                                              data-value="<?php echo $i; ?>" onclick="setRating(<?php echo $i; ?>)">★</span>
                                    <?php endfor; ?>
                                </div>

                                <input type="hidden" id="ratingValue" name="rating" value="0">
                                
                                <button type="submit" class="btn-submit-rating" id="submitRatingBtn" disabled>
                                    Pilih Rating Terlebih Dahulu
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; text-align: center; margin-top: 20px;">
                        <p class="text-muted mb-3">Silakan <a href="login.php">login</a> untuk memberikan rating</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sellers Section -->
    <div class="sellers-section">
        <h3 style="margin-bottom: 30px; font-weight: 700;">
            <i class="fas fa-map-marker-alt" style="color: #16a34a;"></i> 
            Alamat Penjual di Bekasi Utara
        </h3>

        <?php if (empty($sellers)): ?>
            <div class="no-sellers">
                <div class="no-sellers-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h5>Belum ada penjual yang tersedia</h5>
                <p>Produk ini sedang tidak tersedia di penjual manapun di Bekasi Utara</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($sellers as $seller): ?>
                    <div class="col-md-6 col-lg-12">
                        <div class="seller-card">
                            <div class="seller-name">
                                <i class="fas fa-store" style="color: #16a34a;"></i>
                                <?php echo htmlspecialchars($seller['nama_umkm']); ?>
                            </div>

                            <div class="seller-info">
                                <div class="seller-info-item">
                                    <div class="seller-info-icon">
                                        <i class="fas fa-map-pin"></i>
                                    </div>
                                    <div class="seller-info-text">
                                        <div class="seller-info-label">Alamat</div>
                                        <div class="seller-info-value">
                                            <?php echo htmlspecialchars($seller['alamat']); ?><br>
                                            <small style="color: #666;"><?php echo htmlspecialchars($seller['kelurahan']); ?>, <?php echo htmlspecialchars($seller['kecamatan']); ?></small>
                                        </div>
                                    </div>
                                </div>

                                <div class="seller-info-item">
                                    <div class="seller-info-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="seller-info-text">
                                        <div class="seller-info-label">No. Telp</div>
                                        <div class="seller-info-value">
                                            <a href="tel:<?php echo $seller['no_telp']; ?>" style="color: #16a34a; text-decoration: none;">
                                                <?php echo htmlspecialchars($seller['no_telp']); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="seller-info-item">
                                    <div class="seller-info-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="seller-info-text">
                                        <div class="seller-info-label">Jam Operasional</div>
                                        <div class="seller-info-value">
                                            <?php echo htmlspecialchars($seller['jam_operasional']); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="seller-info-item">
                                    <div class="seller-info-icon">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="seller-info-text">
                                        <div class="seller-info-label">Deskripsi</div>
                                        <div class="seller-info-value">
                                            <?php echo htmlspecialchars($seller['deskripsi']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function setRating(value) {
    document.getElementById('ratingValue').value = value;
    
    // Update visual
    const stars = document.querySelectorAll('.rating-input-group .star');
    stars.forEach((star, index) => {
        if (index < value) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });

    // Update button - enable button
    const btn = document.getElementById('submitRatingBtn');
    btn.disabled = false;
    btn.textContent = value + ' Star - Simpan Rating';
}
</script>

