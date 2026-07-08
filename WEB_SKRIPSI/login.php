<?php
require_once 'config/database.php';
require_once 'classes/User.php';
require_once 'config/session.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin/products.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$message = '';
$message_type = '';
$switch_mode = $_GET['switch_mode'] ?? $_POST['switch_mode'] ?? '0';
$prefilled_email = $_GET['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $switch_mode = $_POST['switch_mode'] ?? '0'; // Flag untuk mode switching dari admin
    
    $user = new User($conn);
    $result = $user->login($email, $password);
    
    if ($result['success']) {
        // Cek apakah user adalah admin dan bukan dalam mode switching
        if (isAdmin() && $switch_mode != '1') {
            // Admin harus login di admin panel (kecuali dalam mode switching)
            session_destroy();
            $message = 'Admin harus login di <a href="admin/login.php" style="color: #3498db;">Admin Panel</a>';
            $message_type = 'warning';
        } else {
            // Login berhasil sebagai user (atau admin dalam mode switching)
            header("Location: index.php");
            exit();
        }
    } else {
        $message = $result['message'];
        $message_type = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UMKM Recommend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #16a34a;
            --secondary-color: #22c55e;
            --dark-color: #15803d;
            --light-color: #f0fdf4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            max-width: 1000px;
            width: 100%;
        }

        .login-illustration {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .login-illustration-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .login-illustration h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .login-illustration p {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .login-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 48px;
            width: 100%;
        }

        .login-header {
            margin-bottom: 32px;
        }

        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .login-header p {
            color: #999;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e8e8e8;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #ccc;
        }

        .info-box {
            background: #ecfdf5;
            border-left: 4px solid var(--primary-color);
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: #333;
        }

        .info-box i {
            color: var(--primary-color);
            margin-right: 8px;
        }

        .info-box a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .info-box a:hover {
            text-decoration: underline;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 14px 24px;
            font-weight: 600;
            border-radius: 10px;
            width: 100%;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
            font-family: 'Poppins', sans-serif;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .alert-danger {
            background: #fee;
            color: #c33;
        }

        .alert-warning {
            background: #ffeaa7;
            color: #d63031;
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e8e8e8;
        }

        .login-footer p {
            color: #666;
            font-size: 0.9rem;
            margin: 8px 0;
        }

        .login-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .divider {
            text-align: center;
            margin: 24px 0;
            color: #ccc;
            font-size: 0.9rem;
        }

        /* Mobile Responsive - Extra Small (max-width: 375px) */
        @media (max-width: 375px) {
            body {
                padding: 12px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .login-illustration {
                display: none;
            }

            .login-container {
                padding: 24px 16px;
                border-radius: 14px;
            }

            .login-header h1 {
                font-size: 1.4rem;
                margin-bottom: 6px;
            }

            .login-header p {
                font-size: 0.85rem;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-label {
                font-size: 0.9rem;
                margin-bottom: 6px;
            }

            .form-control {
                padding: 11px 14px;
                font-size: 0.9rem;
                border-radius: 8px;
            }

            .info-box {
                padding: 12px;
                font-size: 0.85rem;
                margin-bottom: 20px;
            }

            .btn-login {
                padding: 12px 20px;
                font-size: 0.95rem;
                border-radius: 8px;
            }

            .login-footer {
                margin-top: 18px;
                padding-top: 18px;
            }

            .login-footer p {
                font-size: 0.85rem;
                margin: 6px 0;
            }
        }

        /* Mobile Responsive - Small (376px - 576px) */
        @media (min-width: 376px) and (max-width: 576px) {
            body {
                padding: 14px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .login-illustration {
                display: none;
            }

            .login-container {
                padding: 28px 18px;
                border-radius: 15px;
            }

            .login-header h1 {
                font-size: 1.5rem;
                margin-bottom: 8px;
            }

            .login-header p {
                font-size: 0.9rem;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-label {
                font-size: 0.92rem;
                margin-bottom: 7px;
            }

            .form-control {
                padding: 12px 15px;
                font-size: 0.92rem;
                border-radius: 9px;
            }

            .info-box {
                padding: 14px;
                font-size: 0.88rem;
                margin-bottom: 22px;
            }

            .btn-login {
                padding: 13px 22px;
                font-size: 0.96rem;
                border-radius: 9px;
            }

            .login-footer {
                margin-top: 20px;
                padding-top: 20px;
            }

            .login-footer p {
                font-size: 0.88rem;
                margin: 7px 0;
            }
        }

        /* Tablet Responsive (577px - 768px) */
        @media (min-width: 577px) and (max-width: 768px) {
            body {
                padding: 18px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .login-illustration {
                display: none;
            }

            .login-container {
                padding: 32px 24px;
                max-width: 500px;
                margin: 0 auto;
            }

            .login-header h1 {
                font-size: 1.6rem;
            }

            .form-control {
                padding: 13px 16px;
                font-size: 0.95rem;
            }
        }

        /* Desktop (1200px+) */
        @media (min-width: 1200px) {
            body {
                padding: 20px;
            }

            .login-wrapper {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }

            .login-illustration {
                display: flex;
            }

            .login-container {
                padding: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-illustration">
            <div class="login-illustration-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <h2>UMKM Recommend</h2>
            <p>Temukan makanan UMKM favoritmu dengan rekomendasi pintar berdasarkan selera kamu</p>
        </div>

        <div class="login-container">
            <div class="login-header">
                <h1><i class="fas fa-sign-in-alt"></i> Login</h1>
                <p>Masuk untuk mendapatkan rekomendasi terbaik</p>
            </div>

            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <strong>User Login</strong> - Jika Anda admin, gunakan <a href="admin/login.php">login admin</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <i class="fas fa-<?php echo $message_type === 'danger' ? 'exclamation-circle' : 'info-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo htmlspecialchars($prefilled_email); ?>" 
                           placeholder="Masukkan email Anda" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Masukkan password Anda" required>
                </div>

                <input type="hidden" name="switch_mode" value="<?php echo htmlspecialchars($switch_mode); ?>">

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="login-footer">
                <p>Belum punya akun? <a href="register.php"><i class="fas fa-user-plus"></i> Daftar di sini</a></p>
                <div class="divider">atau</div>
                <p>Anda admin? <a href="admin/login.php"><i class="fas fa-lock"></i> Login admin</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
