<?php
session_start();
include "api/koneksi.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']); // HARUS SAMA DENGAN DB

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM users 
         WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) == 1) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id'];     // PENTING
        $_SESSION['username'] = $data['username'];
        $_SESSION['level'] = $data['level'];

        // 🔀 REDIRECT SESUAI LEVEL
        if ($data['level'] == 'admin') {
            header("Location: ./admin/dashboard_admin.php");
        } else {
            header("Location: ./user/dashboard_user.php");
        }
        exit;

    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIPASKA</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/styledashboard.css" rel="stylesheet">
    
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(rgba(26, 42, 128, 0.2), rgba(59, 56, 160, 0.2)), url('assets/img/unnur.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(8px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }
        .login-header {
            background: linear-gradient(135deg, rgba(26, 42, 128, 0.7) 0%, rgba(59, 56, 160, 0.7) 100%);
            color: white;
            padding: 40px;
            text-align: center;
            backdrop-filter: blur(8px);
        }
        .login-header h2 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .login-body {
            padding: 40px;
            background: rgba(255, 255, 255, 0.3);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: #7A85C1;
            box-shadow: 0 0 0 0.2rem rgba(122, 133, 193, 0.25);
        }
        .form-label {
            color: #333;
            font-weight: 500;
        }
        .btn-login {
            background: linear-gradient(135deg, #1A2A80 0%, #3B38A0 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #3B38A0 0%, #1A2A80 100%);
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h2><i class="bi bi-building"></i> SIPASKA</h2>
        <p class="mb-0">Universitas Nurtanio Bandung</p>
    </div>
    
    <div class="login-body">
        <p class="text-center text-muted mb-4">Silakan login untuk mengakses layanan kampus</p>

        <?php if (isset($error)) { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?= $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label"><i class="bi bi-person"></i> Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            
            <div class="mb-4">
                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" name="login" class="btn btn-login w-100 mb-3">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
        
        <div class="text-center mt-4">
            <small class="text-muted">
                © <?= date('Y') ?> Sistem Informasi Peminjaman Sarana Kampus
            </small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
