<?php
include("../config/database.php");

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        header("Location: login.php");
        exit;
    } else {
        echo "<script>alert('Gagal daftar: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Stok Obat</title>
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
        .register-card {
            width: 380px;
            background: rgba(255,255,255,0.65);
            backdrop-filter: blur(6px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease-in-out;
        }
        .register-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1976d2;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #1976d2;
        }
        .btn-register {
            background: linear-gradient(90deg, #1976d2, #0d3b66);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }
        .btn-register:hover {
            background: linear-gradient(90deg, #0d3b66, #1976d2);
        }
        .login-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #1976d2;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link:hover {
            color: #0d3b66;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="register-card">
        <h2><i class="bi bi-person-plus"></i> Register</h2>
        <form method="post">
            <input type="text" name="username" class="form-control" placeholder="👤 Username" required>
            <input type="password" name="password" class="form-control" placeholder="🔑 Password" required>
            <button type="submit" name="register" class="btn-register">Daftar</button>
        </form>
        <a href="login.php" class="login-link">Sudah punya akun? <b>Login</b></a>
    </div>
</body>
</html>
