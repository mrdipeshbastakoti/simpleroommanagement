<?php
require_once "includes/auth.php";
require_once "includes/db.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
$stmt->execute([$id]);

header("Location: admin.php");
exit;
?>
