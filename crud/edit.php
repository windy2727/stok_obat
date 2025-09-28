<?php
session_start();
include("../config/database.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM obat WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_obat'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];
    $harga = $_POST['harga'];
    $keterangan = $_POST['keterangan'];

    // cek apakah upload foto baru
    $fotoBaru = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if ($fotoBaru != "") {
        $path = "uploads/" . $fotoBaru;
        move_uploaded_file($tmp, $path);
        $foto = $fotoBaru;
    } else {
        $foto = $row['foto']; // pakai foto lama
    }

    $query = "UPDATE obat SET 
                nama_obat='$nama', 
                foto='$foto',
                kategori='$kategori', 
                stok='$stok', 
                satuan='$satuan', 
                harga='$harga', 
                keterangan='$keterangan' 
              WHERE id=$id";
    mysqli_query($conn, $query);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Obat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            /* background gambar tetap, overlay gradient biru tipis */
            background: linear-gradient(rgba(25,118,210,0.2), rgba(13,59,102,0.3)),
                        url('../assets/images/baground5.jpg') no-repeat center center;
            background-size: cover;
        }
        .card {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(6px);
            border-radius: 15px;
            padding: 30px;
            width: 480px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        h3 {
            color: #1976d2;
        }
        .btn-primary {
            background: linear-gradient(90deg, #1976d2, #0d3b66);
            border: none;
            border-radius: 10px;
            font-weight: bold;
            padding: 10px 0;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #0d3b66, #1976d2);
        }
        .btn-link {
            color: #1976d2;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-link:hover {
            color: #0d3b66;
        }
        .form-control, .form-select, textarea {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #1976d2;
        }
        label.form-label {
            font-weight: bold;
            color: #1976d2;
        }
        img.obat-thumb {
            width: 100px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="card shadow-lg">
        <h3 class="text-center mb-4"><i class="bi bi-pencil-square"></i> Edit Obat</h3>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <input type="text" name="nama_obat" class="form-control" value="<?= $row['nama_obat'] ?>" required>
            </div>
            <div class="mb-3">
                <select name="kategori" class="form-select" required>
                    <option value="Anak-anak" <?= $row['kategori']=="Anak-anak"?"selected":"" ?>>Anak-anak</option>
                    <option value="Dewasa" <?= $row['kategori']=="Dewasa"?"selected":"" ?>>Dewasa</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required>
            </div>
            <div class="mb-3">
                <select name="satuan" class="form-select" required>
                    <option value="ml" <?= $row['satuan']=="ml"?"selected":"" ?>>ml</option>
                    <option value="mg" <?= $row['satuan']=="mg"?"selected":"" ?>>mg</option>
                    <option value="tablet" <?= $row['satuan']=="tablet"?"selected":"" ?>>Tablet</option>
                    <option value="kapsul" <?= $row['satuan']=="kapsul"?"selected":"" ?>>Kapsul</option>
                    <option value="botol" <?= $row['satuan']=="botol"?"selected":"" ?>>Botol</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="number" step="0.01" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
            </div>
            <div class="mb-3">
                <textarea name="keterangan" class="form-control" rows="3"><?= $row['keterangan'] ?></textarea>
            </div>
            <div class="mb-3">
                <label>Foto Saat Ini:</label><br>
                <img src="uploads/<?= $row['foto'] ?>" class="obat-thumb"><br>
                <input type="file" name="foto" class="form-control">
            </div>
            <button type="submit" name="update" class="btn btn-primary w-100">Update</button>
        </form>
        <a href="index.php" class="btn btn-link mt-3">⬅️ Kembali</a>
    </div>
</body>
</html>
