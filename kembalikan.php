<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

// Ambil ID barang dari parameter GET dan validasi
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

// Jika barang tidak ditemukan, hentikan eksekusi
if (!$data) die('Barang tidak ditemukan.');

$error = '';

// Proses form ketika ada data POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan input
    $peminjam = trim($_POST['peminjam']);
    $jumlah = (int)$_POST['jumlah'];
    $catatan = trim($_POST['catatan']);

    // Validasi input
    if ($peminjam === '' || $jumlah <= 0) {
        $error = 'Isi nama pengembali dan jumlah yang dikembalikan dengan benar.';
    } else {
        // 1. Insert transaksi 'kembali'
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'kembali', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);
        
        if ($stmt->execute()) {
            // 2. Update jumlah 'tersedia' pada tabel barang
            // Menggunakan LEAST(jumlah, tersedia + ?) untuk memastikan 'tersedia' tidak melebihi 'jumlah' total
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = LEAST(jumlah, tersedia + ?) WHERE id = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            
            // Redirect ke halaman utama
            header('Location: index.php');
            exit;
        } else {
            // Tangani error database
            $error = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Kembalikan Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* CSS Bertema Pink Soft */
        
        :root {
            --soft-pink: #f8c0d8;
            --light-pink: #ffeef2;
            --dark-pink: #d896b0;
            --text-color: #4a4a4a;
            --error-color: #ff6961;
            --shadow-light: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-pink); /* Latar belakang pink yang sangat muda */
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            width: 100%;
            max-width: 450px; /* Ukuran kontainer yang pas untuk formulir */
            margin-top: 50px;
        }

        h2 {
            color: var(--dark-pink);
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--soft-pink);
            padding-bottom: 10px;
        }

        /* Gaya untuk pesan error */
        .error {
            background-color: var(--error-color);
            color: white;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }

        form label {
            display: block;
            margin-bottom: 5px;
            margin-top: 15px;
            font-weight: 600;
            color: var(--dark-pink);
        }

        form input[type="text"],
        form input[type="number"],
        form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid var(--soft-pink);
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        form input:focus,
        form textarea:focus {
            border-color: var(--dark-pink);
            outline: none;
            box-shadow: 0 0 5px rgba(216, 150, 176, 0.5);
        }
        
        form textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Gaya Tombol */
        button[type="submit"] {
            background-color: var(--soft-pink);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: 700;
            margin-top: 20px;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        button[type="submit"]:hover {
            background-color: var(--dark-pink);
            transform: translateY(-2px);
        }
        
        button[type="submit"]:active {
            transform: translateY(0);
        }

        /* Gaya Link Kembali */
        .container p:last-child {
            text-align: center;
            margin-top: 20px;
        }
        
        .container a {
            color: var(--dark-pink);
            text-decoration: none;
            font-weight: 600;
            padding: 5px 10px;
            border: 1px solid var(--soft-pink);
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        
        .container a:hover {
            background-color: var(--light-pink);
        }

    </style>
</head>

<body>
    <div class="container">
        <h2>Kembalikan: <?= htmlspecialchars($data['nama']) ?></h2>
        
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        
        <form method="post">
            <label for="peminjam">Nama Pengembali (atau nama peminjam)</label>
            <input type="text" id="peminjam" name="peminjam" required>
            
            <label for="jumlah">Jumlah yang Dikembalikan</label>
            <input type="number" id="jumlah" name="jumlah" value="1" min="1" required>
            
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan"></textarea>
            
            <button type="submit">Kembalikan</button>
        </form>
        
        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>