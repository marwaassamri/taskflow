<?php
session_start();
require "includes/config.php";
require "includes/functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = clean($_POST["name"]);
    $email = clean($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    if ($name && $email && $_POST["password"]) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $password]);
            header("Location: login.php");
            exit();
        } catch (PDOException $e) {
            $error = "Cet email est déjà utilisé.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription - TaskFlow</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="auth">
    <form method="POST" class="form-card">
      <h1>Créer un compte</h1>
      <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
      <input type="text" name="name" placeholder="Nom complet">
      <input type="email" name="email" placeholder="Email">
      <input type="password" name="password" placeholder="Mot de passe">
      <button type="submit">S'inscrire</button>
      <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
    </form>
  </main>
</body>
</html>
