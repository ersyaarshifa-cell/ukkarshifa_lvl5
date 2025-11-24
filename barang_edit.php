<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    // Adjust stok tersedia jika jumlah berubah
    $selisih = $jumlah - $data['jumlah'];
    $tersedia = $data['tersedia'] + $selisih;
    if ($tersedia < 0) $tersedia = 0;

    $stmt = $mysqli->prepare("UPDATE barang SET nama=?, deskripsi=?, jumlah=?, tersedia=?, lokasi=?, kode=? WHERE id=?");
    $stmt->bind_param('ssiissi', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode, $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal update: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>

    <!-- ======= SOFT PINK MODERN UI CSS ======= -->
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
            width: 500px;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(255, 150, 180, 0.3);
            border: 2px solid #f8c6da;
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
            text-align: center;
            margin: 0 0 20px 0;
            font-size: 28px;
            color: #d96b9a;
            font-weight: 600;
        }

        .error {
            background: #ffb8c6;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ff9bb2;
            color: #7a3b4a;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #b3698b;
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

        textarea {
            height: 90px;
            resize: vertical;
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
            color: white;
            font-size: 15px;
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

        .back {
            text-align: center;
            margin-top: 12px;
        }
    </style>
    <!-- ========================================= -->
</head>

<body>

    <div class="container">
        <h2>Edit Barang</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Nama</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

            <label>Kode</label>
            <input type="text" name="kode" value="<?= htmlspecialchars($data['kode']) ?>">

            <label>Deskripsi</label>
            <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea>

            <label>Jumlah (total)</label>
            <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" min="0" required>

            <label>Lokasi</label>
            <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>">

            <button type="submit">Update</button>
        </form>

        <p class="back">
            <a href="index.php">← Kembali</a>
        </p>
    </div>

</body>

</html>