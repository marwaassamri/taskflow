<?php
session_start();
require "includes/config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - TaskFlow</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="auth">
    <form method="POST" class="form-card">
      <h1>Connexion</h1>
      <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
      <input type="email" name="email" placeholder="Email">
      <input type="password" name="password" placeholder="Mot de passe">
      <button type="submit">Se connecter</button>
      <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
    </form>
  </main>
</body>
</html>
