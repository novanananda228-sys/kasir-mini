<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$items = [];
$result = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kasir Mini</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff0000, #000000);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 420px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #13c01b;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #0f9e18;
        }

        .logout {
            display: block;
            text-align: right;
            margin-bottom: 10px;
            text-decoration: none;
            color: red;
            font-weight: bold;
        }

        .logout:hover {
            text-decoration: underline;
        }

        .info {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 10px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="logout.php" class="logout">Logout</a>
    <h2>💰 Kasir Mini</h2>

    <?php if (empty($items)) : ?>
        <div class="info">Tidak ada barang tersedia atau semua stok habis.</div>
    <?php else : ?>
        <form method="POST" action="transaksi.php">
            <label>Pilih Barang</label>
            <select name="item_id" id="item_id" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($items as $item) : ?>
                    <option value="<?= $item['id_barang'] ?>" data-harga="<?= $item['harga'] ?>" data-stok="<?= $item['stok'] ?>">
                        <?= htmlspecialchars($item['nama_barang']) ?> (Rp <?= number_format($item['harga']) ?>, Stok <?= $item['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Harga Satuan</label>
            <input type="number" name="harga" id="harga" readonly>

            <label>Stok Tersedia</label>
            <input type="number" id="stok" readonly>

            <label>Jumlah Beli</label>
            <input type="number" name="quantity" id="quantity" value="1" min="1" required>

            <label>Diskon (%)</label>
            <input type="number" name="diskon" id="diskon" value="0" min="0" required>

            <label>Bayar</label>
            <input type="number" name="bayar" id="bayar" required>

            <button type="submit">Proses Transaksi</button>
        </form>
    <?php endif; ?>
</div>

<script>
    const selector = document.getElementById('item_id');
    const hargaInput = document.getElementById('harga');
    const stokInput = document.getElementById('stok');
    const quantityInput = document.getElementById('quantity');

    selector.addEventListener('change', function () {
        const selectedOption = selector.options[selector.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga') || '';
        const stok = selectedOption.getAttribute('data-stok') || '';

        hargaInput.value = harga;
        stokInput.value = stok;
        quantityInput.max = stok || 1;
        if (Number(quantityInput.value) > Number(quantityInput.max)) {
            quantityInput.value = quantityInput.max;
        }
    });
</script>

</body>
</html>
