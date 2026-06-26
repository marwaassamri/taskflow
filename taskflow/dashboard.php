<?php
require "includes/auth.php";
require "includes/config.php";

$search = $_GET["search"] ?? "";
$status = $_GET["status"] ?? "";

$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$_SESSION["user_id"]];

if ($search) {
    $sql .= " AND title LIKE ?";
    $params[] = "%" . $search . "%";
}

if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - TaskFlow</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <h2>TaskFlow</h2>
  <a href="logout.php">Déconnexion</a>
</header>

<main class="dashboard">
  <section class="welcome">
    <h1>Bonjour, <?= htmlspecialchars($_SESSION["user_name"]) ?> 👋</h1>
    <p>Ajoute, organise et suis tes tâches du jour.</p>
  </section>

  <section class="panel">
    <form action="actions/addTask.php" method="POST" class="task-form">
      <input type="text" name="title" placeholder="Titre de la tâche">
      <textarea name="description" placeholder="Description"></textarea>
      <button type="submit">Ajouter</button>
    </form>
  </section>

  <section class="filters">
    <form method="GET">
      <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
      <select name="status">
        <option value="">Toutes</option>
        <option value="todo" <?= $status === "todo" ? "selected" : "" ?>>À faire</option>
        <option value="done" <?= $status === "done" ? "selected" : "" ?>>Terminées</option>
      </select>
      <button type="submit">Filtrer</button>
    </form>
  </section>

  <section class="tasks">
    <?php foreach ($tasks as $task): ?>
      <article class="task <?= $task["status"] === "done" ? "done" : "" ?>">
        <div>
          <h3><?= htmlspecialchars($task["title"]) ?></h3>
          <p><?= htmlspecialchars($task["description"]) ?></p>
        </div>
        <div class="task-actions">
          <a href="actions/completeTask.php?id=<?= $task["id"] ?>">✓</a>
          <a href="editTask.php?id=<?= $task["id"] ?>">Modifier</a>
          <a href="actions/deleteTask.php?id=<?= $task["id"] ?>" onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
        </div>
      </article>
    <?php endforeach; ?>

    <?php if (count($tasks) === 0): ?>
      <p class="empty">Aucune tâche trouvée.</p>
    <?php endif; ?>
  </section>
</main>

<script src="js/script.js"></script>
</body>
</html>
