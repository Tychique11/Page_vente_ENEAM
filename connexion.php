<?php
session_start();
require_once 'connexion_bdd.php';

$est_bloque = false;
$temps_restant = 0;

if (isset($_SESSION['fin_blocage']) && $_SESSION['fin_blocage'] > time()) {
    $est_bloque = true;
    $temps_restant = $_SESSION['fin_blocage'] - time();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-bar">
        <img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="petit-logo">
        <h1>Connexion</h1>
        <img src="images/logo_uac.jpg" alt="Logo UAC" class="petit-logo">
    </header>

    <div class="auth-container">
        <div style="width: 100%;">
            <?php if ($est_bloque): ?>
                <div id="message-blocage" style="color: red; padding: 10px; text-align: center; font-weight: bold;">
                    Trop de tentatives. Réessayez dans <span id="timer"><?php echo $temps_restant; ?></span> secondes.
                </div>
            <?php endif; ?>

            <form action="traitement.php" method="POST" id="form-login" style="display: flex; flex-direction: column; gap: 15px;">
                <h2 style="text-align: center;">Connectez-vous</h2>
                <input type="email" name="email" placeholder="Votre email" required <?php if($est_bloque) echo 'disabled'; ?>>
                <input type="password" name="password" placeholder="Mot de passe" required <?php if($est_bloque) echo 'disabled'; ?>>
                
                <input type="submit" name="btn_connexion" value="Se connecter" id="btn-submit" class="auth-link" 
                       style="border: none; cursor: pointer;" <?php if($est_bloque) echo 'disabled'; ?>>
                
                <a href="index.php" style="text-align: center; font-size: 0.8em; text-decoration: none; color: #666;">Retour</a>
            </form>
        </div>
    </div>

    <script>
        let timeLeft = <?php echo $temps_restant; ?>;
        if (timeLeft > 0) {
            const timerDisplay = document.getElementById('timer');
            const btnSubmit = document.getElementById('btn-submit');
            const inputs = document.querySelectorAll('#form-login input');

            const countdown = setInterval(() => {
                timeLeft--;
                if(timerDisplay) timerDisplay.textContent = timeLeft;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    if(document.getElementById('message-blocage')) document.getElementById('message-blocage').style.display = 'none';
                    btnSubmit.disabled = false;
                    inputs.forEach(input => input.disabled = false);
                }
            }, 1000);
        }
    </script>
</body>
</html>