<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    if ($nama === '' || $jumlah < 0) {
        $error = 'Nama dan jumlah harus diisi dengan benar.';
    } else {
        $tersedia = $jumlah;
        $stmt = $mysqli->prepare("INSERT INTO barang (nama, deskripsi, jumlah, tersedia, lokasi, kode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssiiss', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode);
        if ($stmt->execute()) {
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
    <title>Tambah Barang</title>

    <!-- ======== SOFT PINK MODERN LUXURY CSS ======== -->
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
            box-shadow: 0 0 25px rgba(255, 150, 180, 0.25);
            border: 2px solid #f8c6da;
            animation: fadeDown 0.45s ease-out;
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
            font-size: 28px;
            color: #d96b9a;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .error {
            background: #ffb8c6;
            padding: 10px;
            border-radius: 6px;
            color: #7a3b4a;
            border: 1px solid #ff9bb6;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #b3698b;
            margin-bottom: 6px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            background: #ffedf3;
            border: 1px solid #f3b6ca;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 15px;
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
            background: #ffe7ef;
            border-color: #e48fb5;
        }

        button {
            width: 48%;
            padding: 12px;
            background: #e57aae;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            background: #f095c1;
        }

        .btn-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .back {
            background: #cfa4b7;
        }

        .back:hover {
            background: #dbb6c5;
        }
    </style>
    <!-- ============================================= -->

</head>

<body>

    <div class="container">
        <h2>Tambah Barang</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Nama Barang</label>
            <input type="text" name="nama" required>

            <label>Kode (unik)</label>
            <input type="text" name="kode">

            <label>Deskripsi</label>
            <textarea name="deskripsi"></textarea>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="1" min="0" required>

            <label>Lokasi</label>
            <input type="text" name="lokasi">

            <div class="btn-row">
                <button type="submit">Simpan</button>
                <button type="button" class="back" onclick="window.location.href='index.php'">Kembali</button>
            </div>

        </form>
    </div>

</body>

</html>