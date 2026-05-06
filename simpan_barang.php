<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "kasir_mini");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama_barang'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $stok  = (int) ($_POST['stok'] ?? 0);

    if ($nama !== '' && $harga > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO barang (nama_barang, harga, stok) VALUES (?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sii", $nama, $harga, $stok);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            die("Gagal menyiapkan query: " . mysqli_error($conn));
        }
    }
}

header("Location: tampil_barang.php");
exit;
?>
