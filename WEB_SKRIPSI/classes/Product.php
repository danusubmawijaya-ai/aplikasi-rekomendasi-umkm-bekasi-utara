<?php
class Product {
    private $conn;
    private $upload_dir = '../uploads/produk/';
    
    public function __construct($connection) {
        $this->conn = $connection;
        $this->createUploadDir();
    }
    
    private function createUploadDir() {
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }
    
    public function getAllProducts() {
        $query = "SELECT p.*, 
                  AVG(r.rating) as avg_rating, 
                  COUNT(r.id) as rating_count 
                  FROM products p 
                  LEFT JOIN ratings r ON p.id = r.product_id 
                  GROUP BY p.id 
                  ORDER BY p.id ASC";
        
        $result = $this->conn->query($query);
        $products = [];
        
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return $products;
    }
    
    public function getProductsByCategory($category) {
        $query = "SELECT p.*, 
                  AVG(r.rating) as avg_rating, 
                  COUNT(r.id) as rating_count 
                  FROM products p 
                  LEFT JOIN ratings r ON p.id = r.product_id 
                  WHERE p.kategori = ? 
                  GROUP BY p.id 
                  ORDER BY p.id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return $products;
    }
    
    public function getAllCategories() {
        $query = "SELECT DISTINCT kategori FROM products ORDER BY kategori ASC";
        $result = $this->conn->query($query);
        $categories = [];
        
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['kategori'];
        }
        
        return $categories;
    }
    
    public function searchProducts($search_query) {
        $search_term = "%{$search_query}%";
        $query = "SELECT p.*, 
                  AVG(r.rating) as avg_rating, 
                  COUNT(r.id) as rating_count 
                  FROM products p 
                  LEFT JOIN ratings r ON p.id = r.product_id 
                  WHERE p.nama_produk LIKE ? OR p.deskripsi LIKE ? 
                  GROUP BY p.id 
                  ORDER BY p.id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $search_term, $search_term);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return $products;
    }
    
    public function getProductById($product_id) {
        $query = "SELECT p.*, 
                  AVG(r.rating) as avg_rating, 
                  COUNT(r.id) as rating_count 
                  FROM products p 
                  LEFT JOIN ratings r ON p.id = r.product_id 
                  WHERE p.id = ? 
                  GROUP BY p.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
    
    public function addProduct($nama_produk, $deskripsi, $harga = 0, $gambar = null, $kategori = 'Lainnya', $lokasi = '') {
        $query = "INSERT INTO products (nama_produk, deskripsi, harga, gambar, kategori, lokasi) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $harga = (int)$harga;
        $stmt->bind_param("ssssss", $nama_produk, $deskripsi, $harga, $gambar, $kategori, $lokasi);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Produk berhasil ditambahkan', 'id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'message' => 'Gagal menambahkan produk'];
        }
    }
    
    public function updateProduct($product_id, $nama_produk, $deskripsi, $harga = 0, $gambar = null, $kategori = 'Lainnya', $lokasi = '') {
        // Jika gambar tidak dikirim, ambil gambar lama
        if ($gambar === null) {
            $current = $this->getProductById($product_id);
            $gambar = $current['gambar'] ?? null;
        }
        
        $query = "UPDATE products SET nama_produk = ?, deskripsi = ?, harga = ?, gambar = ?, kategori = ?, lokasi = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $harga = (int)$harga;
        $stmt->bind_param("ssisssi", $nama_produk, $deskripsi, $harga, $gambar, $kategori, $lokasi, $product_id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Produk berhasil diperbarui'];
        } else {
            return ['success' => false, 'message' => 'Gagal memperbarui produk'];
        }
    }
    
    public function deleteProduct($product_id) {
        // Ambil data produk untuk hapus gambar
        $product = $this->getProductById($product_id);
        if ($product && $product['gambar']) {
            $this->deleteImage($product['gambar']);
        }
        
        // Hapus rating terlebih dahulu
        $query = "DELETE FROM ratings WHERE product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        
        // Hapus produk
        $query = "DELETE FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $product_id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Produk berhasil dihapus'];
        } else {
            return ['success' => false, 'message' => 'Gagal menghapus produk'];
        }
    }
    
    // Upload image
    public function uploadImage($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Gagal upload file'];
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Tipe file tidak didukung. Gunakan JPG, PNG, GIF, atau WebP'];
        }

        $max_size = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'Ukuran file terlalu besar (max 5MB)'];
        }

        $filename = time() . '_' . basename($file['name']);
        $filepath = $this->upload_dir . $filename;
        $web_path = 'uploads/produk/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filepath' => $web_path];
        } else {
            return ['success' => false, 'message' => 'Gagal menyimpan file'];
        }
    }

    // Delete image
    public function deleteImage($filepath) {
        $fs_path = '../' . $filepath;
        if ($filepath && file_exists($fs_path)) {
            return unlink($fs_path);
        }
        return true;
    }
}
?>
