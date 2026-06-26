<?php
require "includes/auth.php";
require "includes/config.php";

$id = $_GET["id"] ?? null;

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);
$task = $stmt->fetch();

if (!$task) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $description, $id, $_SESSION["user_id"]]);
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier - TaskFlow</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="auth">
  <form method="POST" class="form-card">
    <h1>Modifier la tâche</h1>
    <input type="text" name="title" value="<?= htmlspecialchars($task["title"]) ?>">
    <textarea name="description"><?= htmlspecialchars($task["description"]) ?></textarea>
    <button type="submit">Enregistrer</button>
    <p><a href="dashboard.php">Retour</a></p>
  </form>
</main>
</body>
</html>
