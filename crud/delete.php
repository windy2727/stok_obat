<?php
include("../config/database.php");
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM obat WHERE id=$id");
header("Location: index.php");
