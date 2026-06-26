<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>TaskFlow</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="hero">
    <div class="card">
      <h1>TaskFlow</h1>
      <p>Organise tes tâches simplement et efficacement.</p>
      <div class="buttons">
        <a href="login.php">Se connecter</a>
        <a href="register.php" class="secondary">Créer un compte</a>
      </div>
    </div>
  </main>
</body>
</html>
