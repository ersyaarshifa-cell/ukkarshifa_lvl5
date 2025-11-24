<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die('Barang tidak ditemukan.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah = (int)$_POST['jumlah'];
    $catatan = trim($_POST['catatan']);

    if ($peminjam === '' || $jumlah <= 0) {
        $error = 'Isi peminjam dan jumlah dengan benar.';
    } elseif ($jumlah > $data['tersedia']) {
        $error = 'Jumlah melebihi stok tersedia.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'pinjam', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();

            header('Location: index.php');
            exit;
        } else {
            $error = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pinjam Barang</title>

    <!-- ====== PINK SOFT MODERN THEME CSS ====== -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: #fde6ee;
            color: #6b4058;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            width: 420px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(255, 150, 180, 0.3);
            border: 2px solid #f3c2d5;
            animation: fadeDown 0.5s ease-out;
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            margin-top: 0;
            color: #d96b9a;
            font-size: 26px;
            font-weight: 600;
            text-align: center;
        }

        p {
            color: #7c4e63;
            text-align: center;
            margin-top: 5px;
            font-size: 14px;
        }

        .error {
            background: #ffb8c6;
            padding: 10px;
            border-radius: 6px;
            color: #7a3b4a;
            margin-bottom: 15px;
            border: 1px solid #ff9bb2;
            text-align: center;
            font-size: 14px;
        }

        label {
            font-size: 14px;
            color: #b3698b;
            font-weight: 500;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            background: #ffedf3;
            border: 1px solid #f3b6ca;
            border-radius: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #7b4b5e;
            outline: none;
            transition: 0.25s;
        }

        input:focus,
        textarea:focus {
            border-color: #e48fb1;
            background: #ffe7ef;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #e57aae;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.25s;
            letter-spacing: 0.5px;
        }

        button:hover {
            background: #f191bf;
        }

        a {
            color: #d96b9a;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        a:hover {
            color: #f2a5c9;
        }

        .back-link {
            text-align: center;
            margin-top: 10px;
        }
    </style>
    <!-- ======================================== -->
</head>

<body>

    <div class="container">
        <h2>Pinjam: <?= htmlspecialchars($data['nama']) ?></h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Stok tersedia: <strong><?= $data['tersedia'] ?></strong></p>

        <form method="post">
            <label>Nama Peminjam</label>
            <input type="text" name="peminjam" required>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="1" min="1" max="<?= $data['tersedia'] ?>" required>

            <label>Catatan</label>
            <textarea name="catatan"></textarea>

            <button type="submit">Pinjam</button>
        </form>

        <p class="back-link">
            <a href="index.php">← Kembali</a>
        </p>
    </div>

</body>

</html>