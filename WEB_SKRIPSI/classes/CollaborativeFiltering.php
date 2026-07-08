<?php
class CollaborativeFiltering {
    private $conn;
    private $similarity_threshold = 0.1; // Threshold minimum similarity
    private $debug_log = [];
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Set similarity threshold
     */
    public function setSimilarityThreshold($threshold) {
        $this->similarity_threshold = $threshold;
    }
    
    /**
     * Hitung Cosine Similarity antara dua user
     * Rumus: Sim(u,v) = Σ(r_u,i × r_v,i) / (√Σr_u,i² × √Σr_v,i²)
     * 
     * @param int $user1_id User pertama
     * @param int $user2_id User kedua
     * @param array $all_ratings Rating dari semua user (cache)
     * @return float Nilai similarity (0-1)
     */
    public function cosineSimilarity($user1_id, $user2_id, $all_ratings) {
        $ratings1 = isset($all_ratings[$user1_id]) ? $all_ratings[$user1_id] : [];
        $ratings2 = isset($all_ratings[$user2_id]) ? $all_ratings[$user2_id] : [];
        
        $common_products = array_intersect_key($ratings1, $ratings2);
        
        if (empty($common_products)) {
            return 0;
        }
        
        $dot_product = 0;
        $magnitude1 = 0;
        $magnitude2 = 0;
        
        foreach ($common_products as $product_id => $rating1) {
            $rating2 = $ratings2[$product_id];
            $dot_product += $rating1 * $rating2;
            $magnitude1 += $rating1 * $rating1;
            $magnitude2 += $rating2 * $rating2;
        }
        
        $magnitude1 = sqrt($magnitude1);
        $magnitude2 = sqrt($magnitude2);
        
        if ($magnitude1 == 0 || $magnitude2 == 0) {
            return 0;
        }
        
        return $dot_product / ($magnitude1 * $magnitude2);
    }
    
    /**
     * Load semua rating dari database ke memory (optimasi query)
     * @return array Rating dalam format [user_id => [product_id => rating]]
     */
    private function loadAllRatings() {
        $query = "SELECT user_id, product_id, rating FROM ratings ORDER BY user_id, product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $all_ratings = [];
        while ($row = $result->fetch_assoc()) {
            $user_id = $row['user_id'];
            $product_id = $row['product_id'];
            $rating = $row['rating'];
            
            if (!isset($all_ratings[$user_id])) {
                $all_ratings[$user_id] = [];
            }
            $all_ratings[$user_id][$product_id] = $rating;
        }
        
        return $all_ratings;
    }
    
    /**
     * Dapatkan user yang mirip dengan user tertentu
     * @param int $user_id User aktif
     * @param int $limit Jumlah similar user
     * @param array $all_ratings Cache rating dari semua user
     * @return array Similar users dengan similarity score
     */
    public function getSimilarUsers($user_id, $limit = 5, $all_ratings = null) {
        if ($all_ratings === null) {
            $all_ratings = $this->loadAllRatings();
        }
        
        $query = "SELECT id FROM users WHERE id != ? ORDER BY id";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $similarities = [];
        while ($row = $result->fetch_assoc()) {
            $other_user_id = $row['id'];
            $similarity = $this->cosineSimilarity($user_id, $other_user_id, $all_ratings);
            
            if ($similarity > $this->similarity_threshold) {
                $similarities[$other_user_id] = $similarity;
            }
        }
        
        arsort($similarities);
        return array_slice($similarities, 0, $limit, true);
    }
    
    /**
     * Prediksi rating untuk produk tertentu menggunakan User-Based CF
     * Rumus: P(u,i) = Σ(Sim(u,v) × r(v,i)) / Σ|Sim(u,v)|
     * 
     * @param int $user_id User yang ingin diprediksi
     * @param int $product_id Produk yang akan diprediksi
     * @param array $similar_users User yang mirip dengan similarity score
     * @param array $all_ratings Cache rating dari semua user
     * @return float Predicted rating (0 jika tidak bisa diprediksi)
     */
    private function predictRating($user_id, $product_id, $similar_users, $all_ratings) {
        $numerator = 0;      // Σ(Sim(u,v) × r(v,i))
        $denominator = 0;    // Σ|Sim(u,v)|
        
        foreach ($similar_users as $similar_user_id => $similarity) {
            // Ambil rating produk ini dari user mirip
            if (isset($all_ratings[$similar_user_id][$product_id])) {
                $rating = $all_ratings[$similar_user_id][$product_id];
                $numerator += $similarity * $rating;
                $denominator += abs($similarity);
            }
        }
        
        // Hindari pembagian dengan nol
        if ($denominator == 0) {
            return 0;
        }
        
        return $numerator / $denominator;
    }
    
    /**
     * Dapatkan rekomendasi produk untuk user
     * Menggunakan User-Based Collaborative Filtering dengan Cosine Similarity
     */
    public function getRecommendations($user_id, $limit = 5) {
        // Load semua rating ke memory
        $all_ratings = $this->loadAllRatings();
        
        // Ambil produk yang sudah di-rating user
        $rated_products = isset($all_ratings[$user_id]) ? array_keys($all_ratings[$user_id]) : [];
        
        // Dapatkan user yang mirip
        $similar_users = $this->getSimilarUsers($user_id, 10, $all_ratings);
        
        if (empty($similar_users)) {
            return [];
        }
        
        // Dapatkan semua produk yang belum di-rating user
        $query = "SELECT id FROM products ORDER BY id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $candidate_products = [];
        while ($row = $result->fetch_assoc()) {
            if (!in_array($row['id'], $rated_products)) {
                $candidate_products[] = $row['id'];
            }
        }
        
        // Hitung predicted rating untuk setiap produk
        $product_predictions = [];
        
        foreach ($candidate_products as $product_id) {
            $predicted_rating = $this->predictRating($user_id, $product_id, $similar_users, $all_ratings);
            
            if ($predicted_rating > 0) {
                $product_predictions[$product_id] = $predicted_rating;
            }
        }
        
        // Sort by predicted rating descending
        arsort($product_predictions);
        
        // Ambil top N produk
        $recommended_product_ids = array_slice(array_keys($product_predictions), 0, $limit);
        
        // Ambil detail produk dengan rating info
        $recommendations = [];
        $product_ids_str = implode(',', $recommended_product_ids);
        
        if (!empty($product_ids_str)) {
            $query = "SELECT p.*, 
                      AVG(r.rating) as avg_rating, 
                      COUNT(r.id) as rating_count 
                      FROM products p 
                      LEFT JOIN ratings r ON p.id = r.product_id 
                      WHERE p.id IN ($product_ids_str)
                      GROUP BY p.id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                $row['score'] = $product_predictions[$row['id']];
                $row['avg_rating'] = $row['avg_rating'] ?? 0;
                $row['rating_count'] = $row['rating_count'] ?? 0;
                $recommendations[] = $row;
            }
        }
        
        return $recommendations;
    }
    
    /**
     * Evaluasi Mean Absolute Error (MAE) - Menghindari Data Leakage
     * Untuk setiap rating yang diuji, rating tersebut dihapus sementara dari cache
     * sebelum menghitung similarity dan predicted rating.
     * 
     * Prosedur:
     * 1. Ambil satu data rating (user_id, product_id, actual_rating)
     * 2. Hapus sementara rating tersebut dari cache
     * 3. Hitung similar users tanpa rating yang sedang diuji
     * 4. Hitung predicted rating: P(u,i) = Σ(Sim(u,v) × r(v,i)) / Σ|Sim(u,v)|
     * 5. Hitung error: |Predicted Rating - Actual Rating|
     * 6. Kembalikan rating ke cache
     * 7. Lanjutkan ke rating berikutnya
     * 
     * Rumus MAE: MAE = (1/n) × Σ|p_i - r_i|
     * p_i = predicted rating, r_i = actual rating, n = total rating
     */
    public function calculateMAE() {
        // Load semua rating dari database ke memory
        $all_ratings = $this->loadAllRatings();
        $all_errors = [];
        
        // Iterasi setiap rating untuk evaluasi
        foreach ($all_ratings as $user_id => $products) {
            foreach ($products as $product_id => $actual_rating) {
                // STEP 1: Simpan rating yang sedang diuji
                $test_rating = $actual_rating;
                
                // STEP 2: Hapus sementara rating dari cache untuk menghindari data leakage
                unset($all_ratings[$user_id][$product_id]);
                
                // STEP 3: Hitung similar users menggunakan dataset yang sudah dikurangi
                $similar_users = $this->getSimilarUsers($user_id, 10, $all_ratings);
                
                // Jika tidak ada similar user, skip rating ini
                if (empty($similar_users)) {
                    // Kembalikan rating ke cache sebelum lanjut
                    $all_ratings[$user_id][$product_id] = $test_rating;
                    continue;
                }
                
                // STEP 4: Hitung predicted rating menggunakan dataset tanpa rating yang diuji
                $predicted_rating = $this->predictRating($user_id, $product_id, $similar_users, $all_ratings);
                
                // STEP 5: Hitung absolute error jika ada prediksi
                if ($predicted_rating > 0) {
                    $error = abs($predicted_rating - $test_rating);
                    $all_errors[] = $error;
                }
                
                // STEP 6: Kembalikan rating ke cache untuk evaluasi rating berikutnya
                $all_ratings[$user_id][$product_id] = $test_rating;
            }
        }
        
        // STEP 7: Hitung MAE akhir
        if (empty($all_errors)) {
            return 0;
        }
        
        return array_sum($all_errors) / count($all_errors);
    }
    
    /**
     * Debug function untuk menampilkan detail perhitungan
     * Menampilkan similar users, similarity scores, numerator, denominator, predicted rating
     * Digunakan untuk validasi perhitungan saat sidang skripsi
     */
    public function getDebugInfo($user_id, $product_id) {
        $all_ratings = $this->loadAllRatings();
        $rated_products = isset($all_ratings[$user_id]) ? array_keys($all_ratings[$user_id]) : [];
        
        // Hanya debug untuk produk yang belum di-rating
        if (in_array($product_id, $rated_products)) {
            return ['error' => 'Product sudah di-rating oleh user ini'];
        }
        
        // Ambil similar users
        $similar_users = $this->getSimilarUsers($user_id, 10, $all_ratings);
        
        if (empty($similar_users)) {
            return ['error' => 'Tidak ada similar user ditemukan'];
        }
        
        // Debug info
        $debug = [
            'user_id' => $user_id,
            'product_id' => $product_id,
            'similar_users' => $similar_users,
            'threshold' => $this->similarity_threshold,
            'details' => []
        ];
        
        // Detail untuk setiap similar user
        $numerator = 0;
        $denominator = 0;
        
        foreach ($similar_users as $similar_user_id => $similarity) {
            $similarity_score = $similarity;
            $rating = isset($all_ratings[$similar_user_id][$product_id]) ? $all_ratings[$similar_user_id][$product_id] : null;
            
            if ($rating !== null) {
                $weighted = $similarity_score * $rating;
                $numerator += $weighted;
                $denominator += abs($similarity_score);
                
                $debug['details'][] = [
                    'similar_user_id' => $similar_user_id,
                    'similarity' => round($similarity_score, 4),
                    'rating' => $rating,
                    'similarity_x_rating' => round($weighted, 4)
                ];
            }
        }
        
        $predicted_rating = ($denominator > 0) ? $numerator / $denominator : 0;
        
        $debug['numerator'] = round($numerator, 4);
        $debug['denominator'] = round($denominator, 4);
        $debug['predicted_rating'] = round($predicted_rating, 4);
        
        return $debug;
    }
}
?>
