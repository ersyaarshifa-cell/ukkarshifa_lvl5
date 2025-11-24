<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

// ambil list barang
$result = $mysqli->query("SELECT * FROM barang ORDER BY created_at DESC");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventaris Barang</title>

    <!-- ======== PINK SOFT MODERN THEME CSS ======== -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: #fde6ee;
            color: #73485d;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 0 20px rgba(255, 150, 180, 0.3);
            border: 2px solid #f9c8da;
        }

        h1 {
            text-align: center;
            margin-bottom: 15px;
            color: #d96b9a;
            font-size: 32px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        a {
            color: #e574a6;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #ffb3ce;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #ffeef5;
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background: #f7bfd6;
            color: #6b4058;
            padding: 12px;
            text-align: left;
            font-size: 15px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #f3b7cd;
            font-size: 14px;
            color: #6b4058;
        }

        tr:hover td {
            background: #ffe1ec;
            transition: 0.25s;
        }

        .btn {
            padding: 6px 12px;
            background: #e97fb2;
            border-radius: 6px;
            color: white !important;
            margin-right: 3px;
            font-weight: 500;
            font-size: 13px;
            transition: 0.25s;
            display: inline-block;
        }

        .btn:hover {
            background: #f2a5c9;
        }

        .badge-gray {
            color: #bba3ae;
            font-style: italic;
        }

        @media (max-width: 700px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #f3b7cd;
                border-radius: 10px;
                padding: 10px;
                background: #fffafb;
            }

            td {
                border: none;
                padding: 5px 0;
            }

            th {
                display: none;
            }
        }
    </style>
    <!-- =========================================== -->

</head>

<body>
    <div class="container">
        <h1>Inventaris Barang</h1>
        <p>
            Selamat datang, <?= htmlspecialchars($_SESSION['user_name']) ?>
        </p>

        <p>
            <a class="btn" href="barang_add.php">Tambah Barang</a>
            <a class="btn" href="transaksi.php">Lihat Transaksi</a>
            <a class="btn" href="logout.php">Logout</a>
        </p>

        <table>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
                <th>Tersedia</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['kode']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['tersedia'] ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td>
                        <a class="btn" href="barang_edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="btn" href="barang_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus barang?')">Hapus</a>

                        <?php if ($row['tersedia'] > 0): ?>
                            <a class="btn" href="pinjam.php?id=<?= $row['id'] ?>">Pinjam</a>
                        <?php else: ?>
                            <span class="badge-gray">Kosong</span>
                        <?php endif; ?>

                        <?php if ($row['jumlah'] > $row['tersedia']): ?>
                            <a class="btn" href="kembalikan.php?id=<?= $row['id'] ?>">Kembalikan</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>
    </div>
</body>

</html>