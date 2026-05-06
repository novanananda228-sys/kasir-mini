<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }

        .edit { background: orange; }
        .hapus { background: red; }
        .tambah { background: green; }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Barang</h2>

    <a href="tambah_barang.php" class="btn tambah">+ Tambah Barang</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama_barang']; ?></td>
            <td>Rp <?php echo number_format($row['harga']); ?></td>
            <td><?php echo $row['stok']; ?></td>
<td>
    <a href="edit_barang.php?id=<?php echo $row['id_barang']; ?>">Edit</a> |
    <a href="hapus_barang.php?id=<?php echo $row['id_barang']; ?>" 
       onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>