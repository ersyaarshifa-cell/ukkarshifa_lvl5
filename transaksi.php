<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$sql = "SELECT t.*, b.nama AS nama_barang FROM transaksi t 
        JOIN barang b ON t.barang_id = b.id 
        ORDER BY t.tanggal DESC";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transaksi</title>

    <!-- ========== SOFT PINK LUXURY MODERN CSS ========== -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: #fde6ee;
            color: #6b4058;
        }

        .container {
            width: 90%;
            max-width: 950px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(255, 140, 180, 0.3);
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
            font-size: 30px;
            font-weight: 600;
            color: #d96b9a;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        a {
            text-decoration: none;
            font-weight: bold;
            padding: 10px 16px;
            border-radius: 10px;
            background: #e57aae;
            color: white;
            transition: 0.25s;
        }

        a:hover {
            background: #f195c3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            background: #fff7fb;
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background: #f3bfd2;
            padding: 12px;
            color: #5b2d42;
            font-size: 15px;
            text-align: left;
        }

        td {
            padding: 12px;
            font-size: 14px;
            color: #6b4058;
            border-bottom: 1px solid #f0d5e0;
        }

        tr:hover td {
            background: #f8e1ea;
            transition: 0.25s;
        }

        .jenis-pinjam {
            color: #d74f8a;
            font-weight: bold;
        }

        .jenis-kembali {
            color: #5a3d8e;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 700px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            th {
                display: none;
            }

            tr {
                margin-bottom: 12px;
                background: #ffeaf2;
                border-radius: 12px;
                padding: 10px;
                border: 1px solid #f5c7d7;
            }

            td {
                border: none;
                padding: 6px 0;
            }
        }
    </style>
    <!-- ================================================= -->

</head>

<body>

    <div class="container">

        <h2>Daftar Transaksi</h2>

        <p style="text-align:center;">
            <a href="index.php">Kembali</a>
        </p>

        <table>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>

            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['peminjam']) ?></td>
                    <td class="<?= $row['jenis'] === 'pinjam' ? 'jenis-pinjam' : 'jenis-kembali' ?>">
                        <?= $row['jenis'] ?>
                    </td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                </tr>
            <?php endwhile; ?>

        </table>

    </div>

</body>

</html>