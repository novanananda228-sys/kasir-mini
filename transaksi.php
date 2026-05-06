<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "kasir_mini");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$message = '';
$success = false;
$transaction = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses'])) {
    $item_id = (int) ($_POST['item_id'] ?? 0);
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $diskon = max(0, (float) ($_POST['diskon'] ?? 0));
    $bayar = max(0, (float) ($_POST['bayar'] ?? 0));

    $itemResult = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$item_id'");
    $item = mysqli_fetch_assoc($itemResult);

    if (!$item) {
        $message = 'Barang tidak ditemukan.';
    } elseif ($item['stok'] < $quantity) {
        $message = 'Stok tidak cukup. Stok tersedia: ' . $item['stok'];
    } else {
        $harga = (float) $item['harga'];
        $subtotal = $harga * $quantity;
        $potongan = ($subtotal * $diskon) / 100;
        $total = $subtotal - $potongan;
        $kembali = $bayar - $total;

        if ($bayar < $total) {
            $message = 'Uang bayar tidak cukup.';
        } else {
            $newStock = $item['stok'] - $quantity;
            $updateStock = mysqli_query($conn, "UPDATE barang SET stok = '$newStock' WHERE id_barang = '$item_id'");

            $insertTransaksi = mysqli_query($conn, "INSERT INTO transaksi (total, bayar, kembalian) VALUES ('$total', '$bayar', '$kembali')");

            if ($updateStock && $insertTransaksi) {
                $success = true;
                $transaction = [
                    'item' => $item['nama_barang'],
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'total' => $total,
                    'bayar' => $bayar,
                    'kembali' => $kembali,
                    'sisa_stok' => $newStock,
                ];
            } else {
                $message = 'Gagal menyimpan transaksi: ' . mysqli_error($conn);
            }
        }
    }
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
    <title>Transaksi</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 380px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #43cea2;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 12px;
        }

        button:hover {
            background: #31b48e;
        }

        .message {
            margin-top: 15px;
            padding: 12px;
            background: #f2f2f2;
            border-radius: 8px;
            line-height: 1.5;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #185a9d;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>💰 Transaksi</h2>

    <?php if ($message) : ?>
        <div class="message error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($success && $transaction) : ?>
        <div class="message success">
            <strong>Transaksi berhasil!</strong><br>
            Barang: <?= htmlspecialchars($transaction['item']) ?><br>
            Jumlah: <?= $transaction['quantity'] ?><br>
            Total: Rp <?= number_format($transaction['total']) ?><br>
            Bayar: Rp <?= number_format($transaction['bayar']) ?><br>
            Kembalian: Rp <?= number_format($transaction['kembali']) ?><br>
            Sisa stok: <?= $transaction['sisa_stok'] ?>
        </div>
    <?php endif; ?>

    <?php if (empty($items)) : ?>
        <div class="message error">Tidak ada barang tersedia untuk dijual.</div>
    <?php else : ?>
        <form method="POST">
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

            <button type="submit" name="proses">Proses</button>
        </form>
    <?php endif; ?>

    <a href="kasir.php" class="back">⬅ Kembali ke Kasir</a>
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
