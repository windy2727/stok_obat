<?php
session_start();
include("../config/database.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        header("Location: ../crud/index.php");
    } else {
        $error = "❌ Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Stok Obat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('../assets/images/bg login.jpg') no-repeat center center;
            background-size: cover;
        }
        .login-card {
            width: 380px;
            background: rgba(255,255,255,0.65);
            backdrop-filter: blur(6px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-in-out;
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1976d2; /* biru medium */
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #1976d2;
        }
        .btn-login {
            background: linear-gradient(90deg, #1976d2, #0d3b66); /* perpaduan biru medium + gelap */
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #0d3b66, #1976d2); /* reverse gradient saat hover */
        }
        .register-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #1976d2;
            text-decoration: none;
            font-weight: bold;
        }
        .register-link:hover {
            color: #0d3b66;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .alert-danger {
            border-radius: 10px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2><i class="bi bi-capsule"></i> Login</h2>
        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php } ?>
        <form method="post">
            <input type="text" name="username" class="form-control" placeholder="👤 Username" required>
            <input type="password" name="password" class="form-control" placeholder="🔑 Password" required>
            <button type="submit" name="login" class="btn-login">Masuk</button>
        </form>
        <a href="register.php" class="register-link">Belum punya akun? <b>Daftar</b></a>
    </div>
</body>
</html>
