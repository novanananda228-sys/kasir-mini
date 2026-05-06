<?php
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");

header("Location: tampil_barang.php");
?>