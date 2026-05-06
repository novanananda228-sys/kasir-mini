<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// DATA DASHBOARD
$jml_barang = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM barang"));
$jml_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi"));
$total_uang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM transaksi"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            background: #f4f6f9;
            color: #333;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #ffffff;
            padding: 20px;
            border-right: 1px solid #ddd;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #667eea;
        }

        .menu a {
            display: block;
            padding: 12px;
            margin: 8px 0;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .menu a:hover {
            background: #667eea;
            color: white;
        }

        .logout {
            margin-top: 20px;
            display: block;
            background: red;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            color: white;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        .header {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 5px 10px rgba(0,0,0,0.05);
        }

        .header h2 {
            color: #667eea;
        }

        /* CARDS */
        .cards {
            display: flex;
            gap: 20px;
        }

        .card {
            flex: 1;
            padding: 20px;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .barang { background: #667eea; }
        .transaksi { background: #28a745; }
        .uang { background: #ff9800; }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🛒 Kasir POS</h2>

    <div class="menu">
        <a href="admin.php">🏠 Dashboard</a>
        <a href="tampil_barang.php">📦 Data Barang</a>
        <a href="tambah_barang.php">➕ Tambah Barang</a>
        <a href="transaksi.php">💰 Transaksi</a>
        <a href="tampil_transaksi.php">📊 Data Transaksi</a>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="header">
        <h2>Halo, <?= $_SESSION['username']; ?> 👋</h2>
        <p>Dashboard kasir modern (Light Mode)</p>
    </div>

    <div class="cards">

        <a href="tampil_barang.php" class="card barang">
            
            <h3>📦 Barang</h3>
            <p><?= $jml_barang ?> Item</p>
        </a>

        <a href="tampil_transaksi.php" class="card transaksi">
            <h3>💰 Transaksi</h3>
            <p><?= $jml_transaksi ?> Data</p>
        </a>

        <a href="transaksi.php" class="card uang">
            <h3>💵 Total Uang</h3>
            <p>Rp <?= number_format($total_uang ?? 0); ?></p>
        </a>

    </div>

</div>

</body>
</html>