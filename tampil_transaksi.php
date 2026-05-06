<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

$data = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id_transaksi DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            margin-right: 5px;
        }

        .kembali { background: gray; }
        .refresh { background: #667eea; }
        .tambah { background: green; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #667eea;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #e0e7ff;
        }

        .rupiah {
            font-weight: bold;
            color: green;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>📊 Data Transaksi</h2>

    <div class="top">
        <div>
            <a href="admin.php" class="btn kembali">⬅ Kembali</a>
            <a href="transaksi.php" class="btn tambah">➕ Transaksi Baru</a>
        </div>
        <a href="tampil_transaksi.php" class="btn refresh">🔄 Refresh</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Kembalian</th>
        </tr>

        <?php $no = 1; while($row = mysqli_fetch_assoc($data)){ ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td class="rupiah">Rp <?= number_format($row['total']); ?></td>
            <td>Rp <?= number_format($row['bayar']); ?></td>
            <td>Rp <?= number_format($row['kembalian']); ?></td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>