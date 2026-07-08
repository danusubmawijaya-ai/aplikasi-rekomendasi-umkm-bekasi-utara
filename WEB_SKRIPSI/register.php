<?php
require_once 'config/database.php';
require_once 'classes/User.php';
require_once 'config/session.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    if ($password !== $password_confirm) {
        $message = 'Password tidak cocok';
        $message_type = 'danger';
    } else {
        $user = new User($conn);
        $result = $user->register($name, $email, $password);
        
        if ($result['success']) {
            $message = 'Registrasi berhasil! Silakan login.';
            $message_type = 'success';
            header("refresh:2;url=login.php");
        } else {
            $message = $result['message'];
            $message_type = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - UMKM Recommend</title>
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

        .register-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            max-width: 1000px;
            width: 100%;
        }

        .register-illustration {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .register-illustration-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .register-illustration h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .register-illustration p {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .register-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 48px;
            width: 100%;
        }

        .register-header {
            margin-bottom: 32px;
        }

        .register-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .register-header p {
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

        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
        }

        .strength-bar {
            height: 4px;
            background: #e8e8e8;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 6px;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .btn-register {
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

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
            color: white;
        }

        .btn-register:active {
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

        .alert-success {
            background: #efe;
            color: #3c3;
        }

        .register-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e8e8e8;
        }

        .register-footer p {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        .register-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        /* Mobile Responsive - Extra Small (max-width: 375px) */
        @media (max-width: 375px) {
            body {
                padding: 12px;
            }

            .register-wrapper {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .register-illustration {
                display: none;
            }

            .register-container {
                padding: 20px 14px;
                border-radius: 14px;
            }

            .register-header h1 {
                font-size: 1.3rem;
                margin-bottom: 6px;
            }

            .register-header p {
                font-size: 0.85rem;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .form-label {
                font-size: 0.88rem;
                margin-bottom: 6px;
            }

            .form-control {
                padding: 10px 12px;
                font-size: 0.9rem;
                border-radius: 8px;
            }

            .password-strength {
                font-size: 0.8rem;
            }

            .btn-register {
                padding: 11px 18px;
                font-size: 0.93rem;
                border-radius: 8px;
            }

            .register-footer {
                margin-top: 16px;
                padding-top: 16px;
            }

            .register-footer p {
                font-size: 0.82rem;
            }
        }

        /* Mobile Responsive - Small (376px - 576px) */
        @media (min-width: 376px) and (max-width: 576px) {
            body {
                padding: 14px;
            }

            .register-wrapper {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .register-illustration {
                display: none;
            }

            .register-container {
                padding: 24px 16px;
                border-radius: 15px;
            }

            .register-header h1 {
                font-size: 1.4rem;
                margin-bottom: 8px;
            }

            .register-header p {
                font-size: 0.9rem;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-label {
                font-size: 0.9rem;
                margin-bottom: 7px;
            }

            .form-control {
                padding: 11px 14px;
                font-size: 0.92rem;
                border-radius: 8px;
            }

            .password-strength {
                font-size: 0.82rem;
            }

            .btn-register {
                padding: 12px 20px;
                font-size: 0.94rem;
                border-radius: 8px;
            }

            .register-footer {
                margin-top: 18px;
                padding-top: 18px;
            }

            .register-footer p {
                font-size: 0.85rem;
            }
        }

        /* Tablet Responsive (577px - 768px) */
        @media (min-width: 577px) and (max-width: 768px) {
            body {
                padding: 18px;
            }

            .register-wrapper {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .register-illustration {
                display: none;
            }

            .register-container {
                padding: 32px 24px;
                max-width: 500px;
                margin: 0 auto;
            }

            .register-header h1 {
                font-size: 1.6rem;
            }

            .form-control {
                padding: 12px 15px;
                font-size: 0.95rem;
            }
        }

        /* Desktop (1200px+) */
        @media (min-width: 1200px) {
            body {
                padding: 20px;
            }

            .register-wrapper {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }

            .register-illustration {
                display: flex;
            }

            .register-container {
                padding: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-illustration">
            <div class="register-illustration-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Bergabunglah dengan Kami</h2>
            <p>Daftar sekarang dan temukan makanan UMKM favorit dengan rekomendasi personal</p>
        </div>

        <div class="register-container">
            <div class="register-header">
                <h1><i class="fas fa-user-plus"></i> Daftar Akun</h1>
                <p>Buat akun baru untuk memulai</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <i class="fas fa-<?php echo $message_type === 'danger' ? 'exclamation-circle' : 'check-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="Masukkan email Anda" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Masukkan password (minimal 6 karakter)" required>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-bar-fill" id="strengthBar"></div>
                        </div>
                        <small id="strengthText" style="color: #999;"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                           placeholder="Ulangi password Anda" required>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>

            <div class="register-footer">
                <p>Sudah punya akun? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login di sini</a></p>
            </div>
        </div>
    </div>

    <script>
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let text = '';
            let color = '';

            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            if (strength === 0) {
                text = '';
                color = '#e8e8e8';
            } else if (strength <= 2) {
                text = 'Lemah';
                color = '#e74c3c';
            } else if (strength <= 3) {
                text = 'Sedang';
                color = '#f39c12';
            } else {
                text = 'Kuat';
                color = '#27ae60';
            }

            strengthBar.style.width = (strength * 20) + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
