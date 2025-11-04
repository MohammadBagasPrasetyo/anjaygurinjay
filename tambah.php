<?php
include "../config.php";
if (!isset($_SESSION["user_id"])) {
  header("Location: ../auth.php");
  exit;
}

$message = "";
if (isset($_POST["submit"])) {
    $nama = trim($_POST["nama"]);
    $harga = (int)$_POST["harga"];
    $stok = (int)$_POST["stok"];

    if ($nama && $harga && $stok) {
        $stmt = $conn->prepare("INSERT INTO products (nama, harga, stok) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $nama, $harga, $stok);
        $stmt->execute();
        header("Location: index.php");
        exit;
    } else {
        $message = "Semua field wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            text-align: center;
            margin-top: 60px;
        }

        input {
            padding: 10px;
            width: 250px;
            margin: 8px;
        }

        button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a {
            color: #3498db;
            text-decoration: none;
            display: block;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <h2>Tambah Produk</h2>
    <p style="color:red;"><?= $message; ?></p>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Produk" required><br>
        <input type="number" name="harga" placeholder="Harga" required><br>
        <input type="number" name="stok" placeholder="Stok" required><br>
        <button type="submit" name="submit">Simpan</button>
    </form>
    <a href="index.php">Kembali</a>
</body>

</html>