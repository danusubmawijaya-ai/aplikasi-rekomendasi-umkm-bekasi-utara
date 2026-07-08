<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/Product.php';
require_once 'classes/Rating.php';

redirectIfNotLoggedIn();

$product = new Product($conn);
$rating = new Rating($conn);

// Get category filter
$selected_category = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Get products based on category filter and search
if ($search_query) {
    $products = $product->searchProducts($search_query);
    if ($selected_category && $selected_category !== 'semua') {
        $products = array_filter($products, function($p) use ($selected_category) {
            return $p['kategori'] === $selected_category;
        });
    }
} elseif ($selected_category && $selected_category !== 'semua') {
    $products = $product->getProductsByCategory($selected_category);
} else {
    $products = $product->getAllProducts();
}

// Get all categories
$categories = $product->getAllCategories();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'rate') {
    $product_id = $_POST['product_id'] ?? 0;
    $rating_value = $_POST['rating'] ?? 0;
    
    $result = $rating->addRating(getCurrentUserId(), $product_id, $rating_value);
    $message = $result['message'];
    $message_type = $result['success'] ? 'success' : 'danger';
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="container-main">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="section-title"><i class="fas fa-store"></i> Produk UMKM</h1>
            <p class="section-subtitle">Jelajahi koleksi produk UMKM terbaik dan berikan rating Anda</p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="search-section mb-4">
        <form method="GET" class="search-form">
            <div class="search-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="search-input" placeholder="Cari produk..." 
                       value="<?php echo htmlspecialchars($search_query); ?>">
                <?php if ($search_query): ?>
                    <a href="index.php" class="search-clear">
                        <i class="fas fa-times"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Category Filter -->
    <div class="category-filter mb-4">
        <div class="filter-header">
            <h5><i class="fas fa-filter"></i> Filter Kategori</h5>
        </div>
        <div class="category-buttons">
            <a href="index.php" class="category-btn <?php echo ($selected_category === '' || $selected_category === 'semua') ? 'active' : ''; ?>">
                <i class="fas fa-th"></i> Semua
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?kategori=<?php echo urlencode($cat); ?>" class="category-btn <?php echo ($selected_category === $cat) ? 'active' : ''; ?>">
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($cat); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="recommendation-section">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <p class="empty-state-text">Tidak ada produk ditemukan</p>
                <p style="color: #999; font-size: 0.9rem; margin-top: 10px;">Coba ubah filter atau cari dengan kata kunci lain</p>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($products as $prod): ?>
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="product-card">
                        <!-- Category Badge -->
                        <div class="product-category-badge">
                            <span class="badge-text"><?php echo htmlspecialchars($prod['kategori']); ?></span>
                        </div>
                        
                        <!-- Product Image -->
                        <div class="product-image">
                            <?php if (!empty($prod['gambar']) && file_exists($prod['gambar'])): ?>
                                <img src="<?php echo htmlspecialchars($prod['gambar']); ?>" alt="<?php echo htmlspecialchars($prod['nama_produk']); ?>" class="product-img">
                            <?php else: ?>
                                <div class="product-placeholder">
                                    <i class="fas fa-box"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Body -->
                        <div class="product-body">
                            <h5 class="product-name"><?php echo htmlspecialchars($prod['nama_produk']); ?></h5>
                            <p class="product-desc"><?php echo htmlspecialchars($prod['deskripsi']); ?></p>
                            
                            <!-- Rating Display -->
                            <div class="product-rating">
                                <?php if (isset($prod['avg_rating']) && $prod['avg_rating']): ?>
                                    <div class="star-rating">
                                        <?php 
                                        $rating_val = round($prod['avg_rating']);
                                        for ($i = 0; $i < 5; $i++): 
                                        ?>
                                            <i class="fas fa-star<?php echo $i < $rating_val ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="rating-count"><?php echo number_format($prod['avg_rating'], 1); ?> (<?php echo isset($prod['rating_count']) ? $prod['rating_count'] : 0; ?>)</span>
                                <?php else: ?>
                                    <span class="rating-count">Belum ada rating</span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Rating Input -->
                            <form method="POST" class="mt-auto">
                                <input type="hidden" name="action" value="rate">
                                <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                                
                                <div class="rating-input">
                                    <?php 
                                    $user_rating = $rating->getUserRating(getCurrentUserId(), $prod['id']);
                                    for ($i = 1; $i <= 5; $i++): 
                                    ?>
                                        <span class="star <?php echo $user_rating >= $i ? 'active' : ''; ?>" data-value="<?php echo $i; ?>">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    <?php endfor; ?>
                                    <input type="hidden" name="rating" value="<?php echo $user_rating ?? 0; ?>">
                                </div>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                    <a href="product_detail.php?id=<?php echo $prod['id']; ?>" class="btn-rate" style="background: linear-gradient(135deg, #84cc16, #16a34a); text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </a>
                                    <button type="submit" class="btn-rate">
                                        <i class="fas fa-check"></i> Rating
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
