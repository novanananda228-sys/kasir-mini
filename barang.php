<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil data barang
$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #667eea;
            color: white;
        }
        a {
            text-decoration: none;
            padding: 5px 10px;
            background: #667eea;
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>Data Barang</h2>

<br>
<a href="admin.php">⬅ Kembali</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama_barang']; ?></td>
        <td>Rp <?php echo number_format($row['harga']); ?></td>
        <td><?php echo $row['stok']; ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>