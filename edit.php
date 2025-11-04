<?php
include "../config.php";
if (!isset($_SESSION["user_id"])) {
  header("Location: ../auth.php");
  exit;
}

$id = $_GET["id"];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST["update"])) {
    $nama = trim($_POST["nama"]);
    $harga = (int)$_POST["harga"];
    $stok = (int)$_POST["stok"];

    $stmt = $conn->prepare("UPDATE products SET nama=?, harga=?, stok=? WHERE id=?");
    $stmt->bind_param("siii", $nama, $harga, $stok, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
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
    <h2>Edit Produk</h2>
    <form method="POST">
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required><br>
        <input type="number" name="harga" value="<?= $row['harga']; ?>" required><br>
        <input type="number" name="stok" value="<?= $row['stok']; ?>" required><br>
        <button type="submit" name="update">Update</button>
    </form>
    <a href="index.php">Kembali</a>
</body>

</html>