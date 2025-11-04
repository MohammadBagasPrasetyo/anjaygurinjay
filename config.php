<?php
$host = "localhost";
$user = "root";
$pass = ""; // kosongkan, karena default Laragon tidak ada password
$db   = "db_fufufafa";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

session_start();
?>