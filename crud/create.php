<?php
include("../config/database.php");

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_obat'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];
    $harga = $_POST['harga'];
    $keterangan = $_POST['keterangan'];

    // handle upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $path = "uploads/" . $foto;

    if ($foto != "") {
        move_uploaded_file($tmp, $path);
    } else {
        $foto = "default.png";
    }

    $query = "INSERT INTO obat (nama_obat, foto, kategori, stok, satuan, harga, keterangan) 
              VALUES ('$nama','$foto','$kategori','$stok','$satuan','$harga','$keterangan')";
    mysqli_query($conn, $query);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Obat</title>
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
    /* background gambar tetap, overlay gradient biru lebih tipis */
    background: linear-gradient(rgba(25,118,210,0.2), rgba(13,59,102,0.3)),
                url('../assets/images/bg2.jpg') no-repeat center center;
    background-size: cover;


        }
        .card {
            background: rgba(255,255,255,0.85); /* semi-transparan */
            backdrop-filter: blur(6px);
            border-radius: 15px;
            padding: 30px;
            width: 480px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        h3 {
            color: #1976d2; /* biru medium */
        }
        .btn-success {
            background: linear-gradient(90deg, #1976d2, #0d3b66);
            border: none;
            border-radius: 10px;
            font-weight: bold;
            padding: 10px 0;
            transition: 0.3s;
        }
        .btn-success:hover {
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
    </style>
</head>
<body>
    <div class="card shadow-lg">
        <h3 class="text-center mb-4"><i class="bi bi-plus-circle"></i> Tambah Obat</h3>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <input type="text" name="nama_obat" class="form-control" placeholder="Nama Obat" required>
            </div>
            <div class="mb-3">
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Anak-anak">Anak-anak</option>
                    <option value="Dewasa">Dewasa</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="number" name="stok" class="form-control" placeholder="Jumlah Stok" required>
            </div>
            <div class="mb-3">
                <select name="satuan" class="form-select" required>
                    <option value="">Pilih Satuan</option>
                    <option value="ml">ml</option>
                    <option value="mg">mg</option>
                    <option value="tablet">Tablet</option>
                    <option value="kapsul">Kapsul</option>
                    <option value="botol">Botol</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="number" step="0.01" name="harga" class="form-control" placeholder="Harga" required>
            </div>
            <div class="mb-3">
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan"></textarea>
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label">Foto Obat</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <button type="submit" name="simpan" class="btn btn-success w-100">Simpan</button>
        </form>
        <a href="index.php" class="btn btn-link mt-3"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</body>
</html>
