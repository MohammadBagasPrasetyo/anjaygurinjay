<?php
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: auth.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            width: 360px;
            padding: 40px 30px;
            text-align: center;
            animation: fadeIn 0.7s ease;
        }

        h2 {
            color: #2d3436;
            margin-bottom: 10px;
        }

        p {
            color: #636e72;
            margin-bottom: 25px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .btn-primary {
            background: #0984e3;
            color: white;
        }

        .btn-primary:hover {
            background: #74b9ff;
            color: #2d3436;
        }

        .btn-secondary {
            background: #dfe6e9;
            color: #2d3436;
        }

        .btn-secondary:hover {
            background: #b2bec3;
        }

        footer {
            margin-top: 25px;
            font-size: 13px;
            color: #636e72;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Halo, <?= htmlspecialchars($_SESSION["username"]); ?></h2>
        <p>Selamat datang di dashboard aplikasi sederhana.</p>

        <button class="btn btn-primary" onclick="window.location.href='crud/index.php'">
            🧾 Kelola Produk
        </button>

        <button class="btn btn-secondary" onclick="window.location.href='logout.php'">
            🚪 Logout
        </button>

        <footer>© <?= date('Y'); ?> Aduh Gantengnya | Dashboard Sederhana</footer>
    </div>
</body>

</html>
