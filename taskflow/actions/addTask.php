<?php
require "../includes/auth.php";
require "../includes/config.php";

$title = trim($_POST["title"]);
$description = trim($_POST["description"]);

if ($title) {
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION["user_id"], $title, $description]);
}

header("Location: ../dashboard.php");
exit();
?>
