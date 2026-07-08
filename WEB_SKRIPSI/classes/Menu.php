<?php

class Menu {
    private $conn;
    private $table = 'menu';
    private $categories_table = 'menu_categories';
    private $upload_dir = '../uploads/menu/';

    public function __construct($conn) {
        $this->conn = $conn;
        $this->createUploadDir();
    }

    private function createUploadDir() {
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }

    // Get all menu items with category info
    public function getAllMenu() {
        $query = "SELECT m.*, mc.nama_kategori 
                 FROM {$this->table} m
                 LEFT JOIN {$this->categories_table} mc ON m.kategori_id = mc.id
                 ORDER BY mc.nama_kategori, m.nama_menu";
        
        $result = $this->conn->query($query);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get menu by ID
    public function getMenuById($id) {
        $query = "SELECT m.*, mc.nama_kategori 
                 FROM {$this->table} m
                 LEFT JOIN {$this->categories_table} mc ON m.kategori_id = mc.id
                 WHERE m.id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Get all categories
    public function getCategories() {
        $query = "SELECT * FROM {$this->categories_table} ORDER BY nama_kategori";
        $result = $this->conn->query($query);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Add new menu
    public function addMenu($nama_menu, $deskripsi, $harga, $kategori_id, $gambar = null) {
        $query = "INSERT INTO {$this->table} (nama_menu, deskripsi, harga, kategori_id, gambar) 
                 VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error prepare: ' . $this->conn->error];
        }

        $stmt->bind_param("ssiis", $nama_menu, $deskripsi, $harga, $kategori_id, $gambar);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Menu berhasil ditambahkan', 'id' => $this->conn->insert_id];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error: ' . $this->conn->error];
        }
    }

    // Update menu
    public function updateMenu($id, $nama_menu, $deskripsi, $harga, $kategori_id, $gambar = null) {
        $currentMenu = $this->getMenuById($id);
        
        if (!$currentMenu) {
            return ['success' => false, 'message' => 'Menu tidak ditemukan'];
        }

        if ($gambar === null) {
            $gambar = $currentMenu['gambar'];
        }

        $query = "UPDATE {$this->table} 
                 SET nama_menu = ?, deskripsi = ?, harga = ?, kategori_id = ?, gambar = ?
                 WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error prepare: ' . $this->conn->error];
        }

        $stmt->bind_param("ssiiis", $nama_menu, $deskripsi, $harga, $kategori_id, $gambar, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Menu berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error: ' . $this->conn->error];
        }
    }

    // Delete menu
    public function deleteMenu($id) {
        $menu = $this->getMenuById($id);
        
        if (!$menu) {
            return ['success' => false, 'message' => 'Menu tidak ditemukan'];
        }

        // Delete image if exists
        if ($menu['gambar'] && file_exists($menu['gambar'])) {
            unlink($menu['gambar']);
        }

        $query = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Menu berhasil dihapus'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error: ' . $this->conn->error];
        }
    }

    // Handle file upload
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
        $web_path = 'uploads/menu/' . $filename; // path untuk disimpan ke DB dan ditampilkan di browser

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filepath' => $web_path];
        } else {
            return ['success' => false, 'message' => 'Gagal menyimpan file'];
        }
    }

    // Delete image
    public function deleteImage($filepath) {
        // filepath dari DB berupa web path, konversi ke filesystem path
        $fs_path = '../' . $filepath;
        if ($filepath && file_exists($fs_path)) {
            return unlink($fs_path);
        }
        return true;
    }

    // Add category
    public function addCategory($nama_kategori, $deskripsi = '') {
        $query = "INSERT INTO {$this->categories_table} (nama_kategori, deskripsi) 
                 VALUES (?, ?)";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error prepare: ' . $this->conn->error];
        }

        $stmt->bind_param("ss", $nama_kategori, $deskripsi);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Kategori berhasil ditambahkan', 'id' => $this->conn->insert_id];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error: ' . $this->conn->error];
        }
    }

    // Update category
    public function updateCategory($id, $nama_kategori, $deskripsi = '') {
        $query = "UPDATE {$this->categories_table} 
                 SET nama_kategori = ?, deskripsi = ?
                 WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            return ['success' => false, 'message' => 'Error prepare: ' . $this->conn->error];
        }

        $stmt->bind_param("ssi", $nama_kategori, $deskripsi, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Kategori berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error: ' . $this->conn->error];
        }
    }

    // Delete category
    public function deleteCategory($id) {
        // Check if category has menu items
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE kategori_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($result['count'] > 0) {
            return ['success' => false, 'message' => 'Tidak bisa menghapus kategori yang memiliki menu'];
        }

        $query = "DELETE FROM {$this->categories_table} WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Kategori berhasil dihapus'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error: ' . $this->conn->error];
        }
    }

    // Get menu by category
    public function getMenuByCategory($kategori_id) {
        $query = "SELECT m.*, mc.nama_kategori 
                 FROM {$this->table} m
                 LEFT JOIN {$this->categories_table} mc ON m.kategori_id = mc.id
                 WHERE m.kategori_id = ?
                 ORDER BY m.nama_menu";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $kategori_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
