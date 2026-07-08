<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../classes/Product.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if (!isAdmin()) {
    header("Location: ../access_denied.php");
    exit();
}

$product = new Product($conn);
$products = $product->getAllProducts();
$categories = $product->getAllCategories();

// Lokasi default UMKM Bekasi
$default_locations = ['Bekasi Barat', 'Bekasi Timur', 'Bekasi Selatan', 'Bekasi Utara', 'Bekasi Tengah', 'Jatiasih', 'Pondok Gede'];

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $nama_produk = $_POST['nama_produk'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';
        $kategori = $_POST['kategori'] ?? 'Lainnya';
        $lokasi = $_POST['lokasi'] ?? '';
        
        $gambar = null;
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $upload_result = $product->uploadImage($_FILES['gambar']);
            if (!$upload_result['success']) {
                $message = $upload_result['message'];
                $message_type = 'danger';
            } else {
                $gambar = $upload_result['filepath'];
            }
        }
        
        if (!$message) {
            $result = $product->addProduct($nama_produk, $deskripsi, 0, $gambar, $kategori, $lokasi);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'danger';
            
            if ($result['success']) {
                $products = $product->getAllProducts();
            }
        }
    } elseif ($action == 'update') {
        $product_id = $_POST['product_id'] ?? 0;
        $nama_produk = $_POST['nama_produk'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';
        $kategori = $_POST['kategori'] ?? 'Lainnya';
        $lokasi = $_POST['lokasi'] ?? '';
        
        $current_product = $product->getProductById($product_id);
        $gambar = $current_product['gambar'];
        
        // Handle image upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $upload_result = $product->uploadImage($_FILES['gambar']);
            if (!$upload_result['success']) {
                $message = $upload_result['message'];
                $message_type = 'danger';
            } else {
                // Delete old image
                if ($gambar) {
                    $product->deleteImage($gambar);
                }
                $gambar = $upload_result['filepath'];
            }
        }
        
        if (!$message) {
            $result = $product->updateProduct($product_id, $nama_produk, $deskripsi, 0, $gambar, $kategori, $lokasi);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'danger';
            
            if ($result['success']) {
                $products = $product->getAllProducts();
            }
        }
    } elseif ($action == 'delete') {
        $product_id = $_POST['product_id'] ?? 0;
        
        $result = $product->deleteProduct($product_id);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'danger';
        
        if ($result['success']) {
            $products = $product->getAllProducts();
        }
    }
}

$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_product = $product->getProductById($edit_id);
}

$page_title = 'Kelola Produk';
require_once 'layout_header.php';
?>

<div class="page-header">
    <h1 class="page-title"><i class="fas fa-box"></i> Kelola Produk</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<style>
    .table-responsive {
        overflow-x: auto;
    }
    .badge-rating {
        background-color: #27ae60;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
    .img-preview {
        max-width: 200px;
        max-height: 200px;
        margin-top: 10px;
        border-radius: 4px;
        display: none;
    }
</style>

<div class="row mb-4">
    <div class="col-md-12">
        <h1><i class="fas fa-cogs"></i> Manajemen Produk</h1>
        <p class="text-muted">Tambah, edit, atau hapus produk UMKM</p>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fas fa-plus"></i> Tambah Produk
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Deskripsi</th>
                                <th>Rating</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $prod): ?>
                                <tr>
                                    <td><?php echo $prod['id']; ?></td>
                                    <td>
                                        <?php if ($prod['gambar'] && file_exists('../' . $prod['gambar'])): ?>
                                            <img src="../<?php echo htmlspecialchars($prod['gambar']); ?>" 
                                                 alt="<?php echo htmlspecialchars($prod['nama_produk']); ?>" 
                                                 style="max-width: 50px; height: auto; border-radius: 4px;">
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($prod['nama_produk']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['kategori'] ?? 'Lainnya'); ?></td>
                                    <td><?php echo htmlspecialchars($prod['lokasi'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars(substr($prod['deskripsi'], 0, 40)); ?>...</td>
                                    <td>
                                        <?php if (isset($prod['avg_rating']) && $prod['avg_rating']): ?>
                                            <span class="badge badge-rating">
                                                <?php echo number_format($prod['avg_rating'], 1); ?> (<?php echo isset($prod['rating_count']) ? $prod['rating_count'] : 0; ?>)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Belum ada rating</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $prod['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk *</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori *</label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makanan Berat">Makanan Berat</option>
                            <option value="Jajanan & Street Food">Jajanan & Street Food</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan Rumahan">Makanan Rumahan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi UMKM *</label>
                        <select class="form-select" id="lokasi" name="lokasi" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach ($default_locations as $loc): ?>
                                <option value="<?php echo htmlspecialchars($loc); ?>"><?php echo htmlspecialchars($loc); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar Produk</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*"
                               onchange="previewImage(this, 'addProdukImage')">
                        <small class="text-muted">Format: JPG, PNG, GIF, WebP (Max 5MB)</small>
                        <img id="addProdukImage" class="img-preview" alt="Preview">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Produk -->
<?php if ($edit_product): ?>
<div class="modal fade show" id="editProductModal" tabindex="-1" style="display: block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <a href="products.php" class="btn-close"></a>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                    
                    <div class="mb-3">
                        <label for="edit_nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="edit_nama_produk" name="nama_produk" 
                               value="<?php echo htmlspecialchars($edit_product['nama_produk']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" required><?php echo htmlspecialchars($edit_product['deskripsi']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="edit_kategori" name="kategori" required>
                            <option value="Makanan Berat" <?php echo ($edit_product['kategori'] == 'Makanan Berat') ? 'selected' : ''; ?>>Makanan Berat</option>
                            <option value="Jajanan & Street Food" <?php echo ($edit_product['kategori'] == 'Jajanan & Street Food') ? 'selected' : ''; ?>>Jajanan & Street Food</option>
                            <option value="Minuman" <?php echo ($edit_product['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                            <option value="Makanan Rumahan" <?php echo ($edit_product['kategori'] == 'Makanan Rumahan') ? 'selected' : ''; ?>>Makanan Rumahan</option>
                            <option value="Lainnya" <?php echo ($edit_product['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_lokasi" class="form-label">Lokasi UMKM</label>
                        <select class="form-select" id="edit_lokasi" name="lokasi" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach ($default_locations as $loc): ?>
                                <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo ($edit_product['lokasi'] == $loc) ? 'selected' : ''; ?>><?php echo htmlspecialchars($loc); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_gambar" class="form-label">Gambar Produk</label>
                        <?php if ($edit_product['gambar'] && file_exists('../' . $edit_product['gambar'])): ?>
                            <div class="mb-2">
                                <img src="../<?php echo htmlspecialchars($edit_product['gambar']); ?>" 
                                     alt="<?php echo htmlspecialchars($edit_product['nama_produk']); ?>" 
                                     style="max-width: 150px; border-radius: 4px;">
                                <p class="text-muted small">Gambar saat ini</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="edit_gambar" name="gambar" accept="image/*"
                               onchange="previewImage(this, 'editProdukImage')">
                        <small class="text-muted">Biarkan kosong untuk tidak mengubah gambar</small>
                        <img id="editProdukImage" class="img-preview" alt="Preview">
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="products.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .modal.show {
        display: block;
        background-color: rgba(0,0,0,0.5);
    }
</style>
<?php endif; ?>

<?php require_once 'layout_footer.php'; ?>

<script>
function previewImage(input, previewId) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById(previewId);
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// Auto-open edit modal if in edit mode
<?php if ($edit_product): ?>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
    editModal.show();
});
<?php endif; ?>
</script>
