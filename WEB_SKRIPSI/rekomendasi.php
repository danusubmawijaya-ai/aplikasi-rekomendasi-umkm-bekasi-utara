<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/CollaborativeFiltering.php';
require_once 'classes/Product.php';

redirectIfNotLoggedIn();

// ========== KONFIGURASI COLLABORATIVE FILTERING ==========
$TOP_K_NEIGHBORS = 10;  // Jumlah similar users yang digunakan
$TOP_N_RECOMMENDATIONS = 5;  // Jumlah produk rekomendasi yang ditampilkan

// Inisialisasi class
$cf = new CollaborativeFiltering($conn);
$cf->setSimilarityThreshold(0.1);  // Minimum similarity threshold
$product = new Product($conn);

// ========== STEP 1: CEK USER SUDAH MELAKUKAN RATING ==========
$check_rating_query = "SELECT COUNT(*) as total FROM ratings WHERE user_id = ?";
$stmt = $conn->prepare($check_rating_query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$rating_count = $result->fetch_assoc()['total'];

// ========== STEP 2: AMBIL REKOMENDASI MENGGUNAKAN USER-BASED CF ==========
// Hanya ambil rekomendasi jika user sudah melakukan rating
$recommendations = [];
$similar_users = [];

if ($rating_count > 0) {
    // Dapatkan Top-K Similar Users menggunakan Cosine Similarity
    $similar_users = $cf->getSimilarUsers(getCurrentUserId(), $TOP_K_NEIGHBORS);
    
    // ========== STEP 3: HITUNG PREDICTED RATING & AMBIL TOP-N RECOMMENDATION ==========
    // Fungsi getRecommendations() menggunakan rumus:
    // P(u,i) = Σ(Sim(u,v) × r(v,i)) / Σ|Sim(u,v)|
    // Produk diurutkan berdasarkan predicted rating tertinggi
    $recommendations = $cf->getRecommendations(getCurrentUserId(), $TOP_N_RECOMMENDATIONS);
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="container-main">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="section-title"><i class="fas fa-sparkles"></i> Rekomendasi untuk Kamu</h1>
            <p class="section-subtitle">Produk yang dipilih khusus berdasarkan preferensi dan rating Anda menggunakan User-Based Collaborative Filtering</p>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="recommendation-section mb-5">
        <div class="recommendation-header">
            <h2>Bagaimana Cara Kerjanya?</h2>
            <span class="recommendation-badge">User-Based Collaborative Filtering</span>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div style="text-align: center; padding: 20px; background: white; border-radius: 12px; border: 1px solid var(--border-color); height: 100%;">
                    <div style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 16px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5 style="font-weight: 600; margin-bottom: 8px;">Cosine Similarity</h5>
                    <p style="color: #999; font-size: 0.9rem; line-height: 1.6; margin-bottom: 12px;">Menghitung tingkat kemiripan preferensi pengguna berdasarkan data rating.</p>
                    <button class="btn btn-sm" style="background: var(--primary-color); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-size: 0.85rem;" data-bs-toggle="modal" data-bs-target="#modalCosineSimilarity">
                        <i class="fas fa-info-circle"></i> Lihat Rumus
                    </button>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div style="text-align: center; padding: 20px; background: white; border-radius: 12px; border: 1px solid var(--border-color); height: 100%;">
                    <div style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 16px;">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h5 style="font-weight: 600; margin-bottom: 8px;">Prediksi Rating</h5>
                    <p style="color: #999; font-size: 0.9rem; line-height: 1.6; margin-bottom: 12px;">Memperkirakan nilai rating produk berdasarkan preferensi pengguna yang mirip.</p>
                    <button class="btn btn-sm" style="background: var(--primary-color); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-size: 0.85rem;" data-bs-toggle="modal" data-bs-target="#modalPrediksiRating">
                        <i class="fas fa-info-circle"></i> Lihat Rumus
                    </button>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div style="text-align: center; padding: 20px; background: white; border-radius: 12px; border: 1px solid var(--border-color); height: 100%;">
                    <div style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 16px;">
                        <i class="fas fa-star"></i>
                    </div>
                    <h5 style="font-weight: 600; margin-bottom: 8px;">Top-N Recommendation</h5>
                    <p style="color: #999; font-size: 0.9rem; line-height: 1.6; margin-bottom: 12px;">Menampilkan daftar produk dengan nilai prediksi tertinggi.</p>
                    <button class="btn btn-sm" style="background: var(--primary-color); color: white; border: none; border-radius: 6px; padding: 6px 12px; font-size: 0.85rem;" data-bs-toggle="modal" data-bs-target="#modalTopNRecommendation">
                        <i class="fas fa-info-circle"></i> Lihat Proses
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    <?php if (empty($recommendations)): ?>
        <div class="recommendation-section">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <p class="empty-state-text">Belum ada rekomendasi yang dapat diberikan</p>
                <p style="color: #999; font-size: 0.9rem; margin-top: 10px;">Sistem membutuhkan data rating dari pengguna lain yang memiliki preferensi serupa agar dapat menghasilkan rekomendasi menggunakan metode User-Based Collaborative Filtering.</p>
                <a href="index.php" class="btn btn-primary mt-3">
                    <i class="fas fa-star"></i> Berikan Rating Sekarang
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row mb-4">
            <div class="col-md-12">
                <h2 class="section-title" style="margin-bottom: 20px;">
                    <i class="fas fa-fire"></i> Pilihan Terbaik untuk Kamu
                </h2>
            </div>
        </div>
        
        <!-- ========== STEP 4: TAMPILKAN TOP-N RECOMMENDATION ========== -->
        <div class="row mb-5">
            <?php foreach ($recommendations as $rec): ?>
                <?php 
                // Ambil seller yang menjual produk ini (optimasi: menggunakan query minimal)
                $sellers_query = "SELECT us.* FROM umkm_sellers us 
                                 INNER JOIN seller_products sp ON us.id = sp.seller_id 
                                 WHERE sp.product_id = ? AND sp.tersedia = 1
                                 ORDER BY us.nama_umkm ASC";
                $stmt = $conn->prepare($sellers_query);
                $stmt->bind_param("i", $rec['id']);
                $stmt->execute();
                $sellers_result = $stmt->get_result();
                $sellers = [];
                while ($row = $sellers_result->fetch_assoc()) {
                    $sellers[] = $row;
                }
                ?>
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="product-card">
                        <!-- Recommendation Badge -->
                        <div class="product-category-badge">
                            <span class="badge-text" style="background: linear-gradient(135deg, #ff6b35, #f7931e);">
                                <i class="fas fa-check"></i> Rekomendasi CF
                            </span>
                        </div>
                        
                        <!-- Product Image -->
                        <div class="product-image">
                            <?php if ($rec['gambar'] && file_exists($rec['gambar'])): ?>
                                <img src="<?php echo htmlspecialchars($rec['gambar']); ?>" alt="<?php echo htmlspecialchars($rec['nama_produk']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-box"></i>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Body -->
                        <div class="product-body">
                            <h5 class="product-name"><?php echo htmlspecialchars($rec['nama_produk']); ?></h5>
                            <p class="product-desc"><?php echo htmlspecialchars($rec['deskripsi']); ?></p>
                            
                            <!-- Rating Display -->
                            <div class="product-rating">
                                <?php if (isset($rec['avg_rating']) && $rec['avg_rating']): ?>
                                    <div class="star-rating">
                                        <?php 
                                        $rating_val = round($rec['avg_rating']);
                                        for ($i = 0; $i < 5; $i++): 
                                        ?>
                                            <i class="fas fa-star<?php echo $i < $rating_val ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="rating-count"><?php echo number_format($rec['avg_rating'], 1); ?> (<?php echo isset($rec['rating_count']) ? $rec['rating_count'] : 0; ?>)</span>
                                <?php else: ?>
                                    <span class="rating-count">Belum ada rating</span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Predicted Rating Score (Hasil CF) -->
                            <div style="background: linear-gradient(135deg, rgba(255, 107, 53, 0.1), rgba(247, 147, 30, 0.1)); padding: 12px; border-radius: 8px; margin-bottom: 12px; text-align: center; border-left: 4px solid var(--primary-color);">
                                <small style="color: var(--primary-color); font-weight: 600;">
                                    <i class="fas fa-chart-line"></i> Prediksi Rating: <?php echo isset($rec['score']) ? number_format($rec['score'], 2) : '0.00'; ?>
                                </small>
                            </div>

                            <!-- Sellers Location -->
                            <?php if (!empty($sellers)): ?>
                                <div style="background: #f0fdf4; padding: 12px; border-radius: 8px; margin-bottom: 12px; border-left: 4px solid #16a34a;">
                                    <small style="color: #16a34a; font-weight: 600; display: block; margin-bottom: 8px;">
                                        <i class="fas fa-map-marker-alt"></i> Tersedia di <?php echo count($sellers); ?> lokasi
                                    </small>
                                    <div style="max-height: 100px; overflow-y: auto;">
                                        <?php foreach ($sellers as $seller): ?>
                                            <div style="font-size: 0.8rem; color: #666; margin-bottom: 6px; padding: 6px; background: white; border-radius: 4px;">
                                                <strong><?php echo htmlspecialchars($seller['nama_umkm']); ?></strong><br>
                                                <i class="fas fa-location-dot" style="color: #16a34a; font-size: 0.7rem;"></i> 
                                                <?php echo htmlspecialchars($seller['kelurahan']); ?>, <?php echo htmlspecialchars($seller['kecamatan']); ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div style="background: #fef3c7; padding: 12px; border-radius: 8px; margin-bottom: 12px; border-left: 4px solid #f59e0b;">
                                    <small style="color: #92400e; font-weight: 600;">
                                        <i class="fas fa-info-circle"></i> Tidak tersedia di lokasi manapun
                                    </small>
                                </div>
                            <?php endif; ?>

                            <a href="product_detail.php?id=<?php echo $rec['id']; ?>" class="btn-rate" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-arrow-right"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Similar Users Section (Informasi Neighbor) -->
    <?php if (!empty($similar_users)): ?>
        <div class="recommendation-section mt-5">
            <div class="recommendation-header">
                <h2>Top-<?php echo count($similar_users); ?> Similar Users (Neighbors)</h2>
            </div>
            <p style="color: #999; margin-bottom: 24px; font-size: 0.95rem;">Pengguna dengan Cosine Similarity tertinggi terhadap Anda. Rekomendasi dihitung dari rating mereka terhadap produk yang belum Anda rating.</p>
            
            <div class="row">
                <?php foreach ($similar_users as $user_id => $similarity): ?>
                    <?php 
                    $query = "SELECT name FROM users WHERE id = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $user = $result->fetch_assoc();
                    ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div style="background: white; padding: 18px; border-radius: 12px; border: 1px solid var(--border-color); transition: all 0.3s;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                                <div style="width: 44px; height: 44px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.1rem;">
                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <h6 style="margin: 0; font-weight: 600; color: var(--dark-color);"><?php echo htmlspecialchars($user['name']); ?></h6>
                                    <small style="color: #999;">Cosine Similarity</small>
                                </div>
                            </div>
                            <div class="progress" style="height: 8px; background: #f0f0f0; border-radius: 4px; overflow: hidden;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: <?php echo $similarity * 100; ?>%; background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); border-radius: 4px;">
                                </div>
                            </div>
                            <small style="color: var(--primary-color); font-weight: 600; display: block; margin-top: 10px; text-align: center;">
                                <?php echo number_format($similarity, 4); ?> (<?php echo number_format($similarity * 100, 1); ?>%)
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal: Cosine Similarity -->
<div class="modal fade" id="modalCosineSimilarity" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border: none; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title" style="font-weight: 700;"><i class="fas fa-calculator"></i> Cosine Similarity</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Penjelasan:</h6>
                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">Metode ini digunakan untuk menghitung tingkat kemiripan antara pengguna aktif dengan pengguna lain berdasarkan data rating produk. Semakin tinggi nilai similarity, semakin mirip preferensi mereka.</p>
                
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Rumus:</h6>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; overflow-x: auto; margin-bottom: 20px;">
                    <div style="text-align: center; font-family: 'Courier New', monospace; color: var(--dark-color); line-height: 1.8;">
                        <div>Sim(u,v) = Σ(r(u,i) × r(v,i))</div>
                        <div style="border-top: 2px solid var(--primary-color); margin: 8px 0; padding-top: 8px;">√Σ(r(u,i)²) × √Σ(r(v,i)²)</div>
                    </div>
                </div>
                
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Keterangan:</h6>
                <ul style="color: #666; line-height: 1.8; margin: 0; padding-left: 20px;">
                    <li><strong>Sim(u,v)</strong> = nilai kemiripan antara pengguna u dan pengguna v (0-1)</li>
                    <li><strong>r(u,i)</strong> = rating pengguna u terhadap produk i</li>
                    <li><strong>r(v,i)</strong> = rating pengguna v terhadap produk i</li>
                    <li><strong>Σ</strong> = penjumlahan dari semua produk yang dinilai oleh kedua pengguna</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Prediksi Rating -->
<div class="modal fade" id="modalPrediksiRating" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border: none; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title" style="font-weight: 700;"><i class="fas fa-chart-line"></i> Prediksi Rating</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Penjelasan:</h6>
                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">Setelah diperoleh nilai similarity, sistem menghitung prediksi rating terhadap produk yang belum pernah diberi rating oleh pengguna aktif menggunakan User-Based Collaborative Filtering. Prediksi dihitung berdasarkan rata-rata tertimbang rating dari pengguna-pengguna yang mirip.</p>
                
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Rumus:</h6>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; overflow-x: auto; margin-bottom: 20px;">
                    <div style="text-align: center; font-family: 'Courier New', monospace; color: var(--dark-color); line-height: 1.8;">
                        <div>P(u,i) = Σ(Sim(u,v) × r(v,i))</div>
                        <div style="border-top: 2px solid var(--primary-color); margin: 8px 0; padding-top: 8px;">Σ|Sim(u,v)|</div>
                    </div>
                </div>
                
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Keterangan:</h6>
                <ul style="color: #666; line-height: 1.8; margin: 0; padding-left: 20px;">
                    <li><strong>P(u,i)</strong> = nilai prediksi rating pengguna u terhadap produk i</li>
                    <li><strong>Sim(u,v)</strong> = nilai kemiripan antara pengguna u dan pengguna v</li>
                    <li><strong>r(v,i)</strong> = rating pengguna v terhadap produk i</li>
                    <li><strong>Σ</strong> = penjumlahan dari semua similar users</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Top-N Recommendation -->
<div class="modal fade" id="modalTopNRecommendation" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border: none; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title" style="font-weight: 700;"><i class="fas fa-list-ol"></i> Top-N Recommendation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Penjelasan:</h6>
                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">Setelah seluruh nilai prediksi rating diperoleh, sistem mengurutkan produk berdasarkan nilai prediksi dari yang tertinggi ke terendah. Produk dengan nilai prediksi terbesar akan dipilih sebagai rekomendasi untuk pengguna.</p>
                
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 16px;">Ilustrasi Sederhana:</h6>
                <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <div style="color: #666; line-height: 1.8; font-family: 'Courier New', monospace;">
                        <div><strong>Predicted Ratings:</strong></div>
                        <div style="margin-top: 8px;">Produk A : 4.95 ⭐</div>
                        <div>Produk B : 4.82 ⭐</div>
                        <div>Produk C : 4.51 ⭐</div>
                        <div>Produk D : 3.98 ⭐</div>
                        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border-color);">↓ Ambil Top-3 Recommendation ↓</div>
                        <div style="margin-top: 12px; color: var(--primary-color); font-weight: 600;">
                            <div>1. Produk A (4.95)</div>
                            <div>2. Produk B (4.82)</div>
                            <div>3. Produk C (4.51)</div>
                        </div>
                    </div>
                </div>
                
                <h6 style="color: var(--dark-color); font-weight: 600; margin-bottom: 12px;">Catatan:</h6>
                <p style="color: #666; margin: 0; line-height: 1.6;">Sistem mengambil N produk dengan predicted rating tertinggi yang belum pernah diberi rating oleh pengguna aktif.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>



