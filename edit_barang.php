<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

// CEK KONEKSI
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// CEK ID DARI URL
if (!isset($_GET['id']) || $_GET['id'] == '') {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

// AMBIL DATA BERDASARKAN ID
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$data  = mysqli_fetch_assoc($query);

// CEK DATA ADA ATAU TIDAK
if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

// PROSES UPDATE
if (isset($_POST['update'])) {
    $nama  = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, "UPDATE barang SET 
        nama_barang='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id_barang='$id'
    ");

    header("Location: tampil_barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .box {
            width: 300px;
            margin: 100px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: orange;
            color: white;
            border: none;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Edit Barang</h3>

    <form method="POST">
        <input type="text" name="nama_barang" value="<?php echo $data['nama_barang']; ?>" required>
        <input type="number" name="harga" value="<?php echo $data['harga']; ?>" required>
        <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required>

        <button type="submit" name="update">Update</button>
    </form>

    <a href="tampil_barang.php">⬅ Kembali</a>
</div>

</body>
</html>