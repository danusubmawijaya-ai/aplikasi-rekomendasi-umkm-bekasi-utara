<?php
require_once '../config/database.php';
require_once '../config/session.php';
require_once '../classes/User.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../access_denied.php");
    exit();
}

$user = new User($conn);
$users = $user->getAllUsers();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'delete') {
        $user_id = $_POST['user_id'] ?? 0;
        
        if ($user_id == $_SESSION['user_id']) {
            $message = 'Anda tidak dapat menghapus akun sendiri';
            $message_type = 'danger';
        } else {
            $result = $user->deleteUser($user_id);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'danger';
            
            if ($result['success']) {
                $users = $user->getAllUsers();
            }
        }
    }
}

$page_title = 'Kelola Pengguna';
require_once 'layout_header.php';
?>

<div class="page-header">
    <h1 class="page-title"><i class="fas fa-users"></i> Kelola Pengguna</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Pengguna</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td>
                                        <?php echo ($u['is_admin'] == 1) ? '<span class="badge bg-danger">Admin</span>' : '<span class="badge bg-secondary">User</span>'; ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                                    <td>
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">Akun Anda</span>
                                        <?php endif; ?>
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

<?php require_once 'layout_footer.php'; ?>
