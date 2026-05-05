<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: accueil.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-bar">
        <img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="petit-logo">
        <h1>Inscription</h1>
        <img src="images/logo_uac.jpg" alt="Logo UAC" class="petit-logo">
    </header>

    <div class="auth-container">
        <form action="traitement.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <h2>S'inscrire</h2>
            <input type="email" name="email" placeholder="Votre email" required>
            <input type="password" name="password" placeholder="Votre mot de passe" required>
            <input type="submit" name="btn_inscription" value="S'inscrire" class="auth-link" style="border: none; cursor: pointer;">
            <a href="index.php" style="text-align: center; font-size: 0.8em; text-decoration: none; color: #666;">Retour</a>
        </form>
    </div>
</body>
</html>