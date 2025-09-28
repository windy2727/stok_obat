<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}
include("../config/database.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Stok Obat</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 40px;
            /* background foto tetap terlihat, overlay gradient biru tipis */
            background: linear-gradient(rgba(25,118,210,0.2), rgba(13,59,102,0.3)),
                        url('../assets/images/bg2.jpg') no-repeat center center;
            background-size: cover;
        }

        .container {
            max-width: 1100px;
            width: 95%;
            background: rgba(255, 255, 255, 0.85); /* semi-transparan agar teks jelas */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
        }

        h2 {
            color: #1976d2; /* biru medium */
        }

        .search-box input {
            width: 100%;
            padding: 12px;
            border: 1px solid #1976d2;
            border-radius: 6px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 15px;
        }

        table th, table td {
            padding: 14px 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            word-wrap: break-word;
        }

        table th {
            background: #1976d2;
            color: white;
        }

        img.obat-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn-add {
            display: inline-block;
            margin: 15px 0;
            padding: 10px 20px;
            background: linear-gradient(90deg, #1976d2, #0d3b66);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            align-self: flex-start;
        }

        .btn-add:hover {
            background: linear-gradient(90deg, #0d3b66, #1976d2);
        }

        .logout-container {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .logout-btn {
            color: #1976d2;
            text-decoration: none;
            font-weight: bold;
            padding: 8px 15px;
            border: 2px solid #1976d2;
            border-radius: 10px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: linear-gradient(90deg, #1976d2, #0d3b66);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📦 Data Stok Obat</h2>
        <p>Halo, <b><?= $_SESSION['username'] ?></b></p>

        <div class="search-box">
            <input type="text" id="search" placeholder="Cari obat...">
        </div>

        <a href="create.php" class="btn-add">➕ Tambah Obat</a>

        <div class="table-wrapper" id="table-data">
            <!-- tabel akan diload di sini -->
        </div>

        <div class="logout-container">
            <a href="../auth/logout.php" class="logout-btn">🚪 Logout</a>
        </div>
    </div>

    <script>
        function loadData(query = "") {
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search.php?search=" + query, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById("table-data").innerHTML = this.responseText;
                }
            }
            xhr.send();
        }

        loadData();

        document.getElementById("search").addEventListener("keyup", function() {
            loadData(this.value);
        });
    </script>
</body>
</html>
