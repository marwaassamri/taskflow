<?php
require "../includes/auth.php";
require "../includes/config.php";

$id = $_GET["id"] ?? null;

$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);

header("Location: ../dashboard.php");
exit();
?>
