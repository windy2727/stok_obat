<?php
include("../config/database.php");

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM obat WHERE nama_obat LIKE '%$search%'";
} else {
    $query = "SELECT * FROM obat";
}
$result = mysqli_query($conn, $query);

echo "<table>
<tr>
    <th>No</th>
    <th>Foto</th>
    <th>Nama Obat</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Satuan</th>
    <th>Harga</th>
    <th>Keterangan</th>
    <th>Aksi</th>
</tr>";
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>".$no++."</td>
        <td>";
    if (!empty($row['foto']) && file_exists("uploads/" . $row['foto'])) {
        echo "<img src='uploads/".$row['foto']."' class='obat-thumb'>";
    } else {
        echo "<img src='uploads/default.png' class='obat-thumb'>";
    }
    echo "</td>
        <td>".$row['nama_obat']."</td>
        <td>".$row['kategori']."</td>
        <td>".$row['stok']."</td>
        <td>".$row['satuan']."</td>
        <td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>
        <td>".$row['keterangan']."</td>
        <td>
            <a href='edit.php?id=".$row['id']."' class='btn-edit'>✏️ Edit</a>
            <a href='delete.php?id=".$row['id']."' class='btn-delete' onclick='return confirm(\"Yakin hapus?\")'>🗑 Hapus</a>
        </td>
    </tr>";
}
echo "</table>";
?>
