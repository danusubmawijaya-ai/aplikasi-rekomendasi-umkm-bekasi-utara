<?php
class Rating {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    public function addRating($user_id, $product_id, $rating) {
        // Validasi rating
        if ($rating < 1 || $rating > 5) {
            return ['success' => false, 'message' => 'Rating harus antara 1-5'];
        }
        
        // Cek apakah user sudah memberi rating untuk produk ini
        $query = "SELECT id FROM ratings WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update rating
            $query = "UPDATE ratings SET rating = ? WHERE user_id = ? AND product_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("iii", $rating, $user_id, $product_id);
        } else {
            // Insert rating baru
            $query = "INSERT INTO ratings (user_id, product_id, rating) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("iii", $user_id, $product_id, $rating);
        }
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Rating berhasil disimpan'];
        } else {
            return ['success' => false, 'message' => 'Gagal menyimpan rating'];
        }
    }
    
    public function rateProduct($user_id, $product_id, $rating) {
        // Validasi rating
        if ($rating < 1 || $rating > 5) {
            return ['success' => false, 'message' => 'Rating harus antara 1-5'];
        }
        
        // Cek apakah user sudah memberi rating untuk produk ini
        $query = "SELECT id FROM ratings WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // User sudah pernah rating, tidak boleh ubah
            return ['success' => false, 'message' => 'Anda sudah memberikan rating untuk produk ini. Satu user hanya bisa rating sekali per produk'];
        }
        
        // Insert rating baru
        $query = "INSERT INTO ratings (user_id, product_id, rating) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iii", $user_id, $product_id, $rating);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Rating berhasil disimpan'];
        } else {
            return ['success' => false, 'message' => 'Gagal menyimpan rating'];
        }
    }
    
    public function getUserRating($user_id, $product_id) {
        $query = "SELECT * FROM ratings WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
    
    public function getProductRatings($product_id) {
        $query = "SELECT r.*, u.name FROM ratings r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id = ? 
                  ORDER BY r.id DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $ratings = [];
        while ($row = $result->fetch_assoc()) {
            $ratings[] = $row;
        }
        
        return $ratings;
    }
}
?>
