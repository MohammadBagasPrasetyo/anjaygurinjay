<?php
include "../config.php";
if (!isset($_SESSION["user_id"])) {
  header("Location: ../auth.php");
  exit;
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CRUD Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 40px;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #3498db;
            color: white;
        }

        a {
            text-decoration: none;
            color: #3498db;
            margin: 0 5px;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            background: #3498db;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn:hover {
            background: #2980b9;
        }
    </style>
</head>

<body>

    <h2 style="text-align:center;">Daftar Produk</h2>
    <div style="text-align:center; margin-bottom:15px;">
        <a href="tambah.php" class="btn">Tambah Produk</a>
        <a href="../dashboard.php" class="btn" style="background:#95a5a6;">Kembali</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row["id"]; ?></td>
            <td><?= htmlspecialchars($row["nama"]); ?></td>
            <td>Rp<?= number_format($row["harga"],0,',','.'); ?></td>
            <td><?= $row["stok"]; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>

</html>