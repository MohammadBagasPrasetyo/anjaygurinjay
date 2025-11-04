<?php
include "../config.php";
if (!isset($_SESSION["user_id"])) {
  header("Location: ../auth.php");
  exit;
}

$id = $_GET["id"];
$conn->query("DELETE FROM products WHERE id=$id");
header("Location: index.php");
exit;