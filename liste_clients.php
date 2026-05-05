<?php
session_start();
// Vérification
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
require_once 'connexion_bdd.php';
$query = $bdd->query("SELECT * FROM client ORDER BY nom ASC");
$clients = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-bar">
        <img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="petit-logo">
        <h1>Liste des clients</h1>
        <img src="images/logo_uac.jpg" alt="Logo UAC" class="petit-logo">
    </header>

    <main>
        <table border="1" style="width:100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Âge</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($clients) > 0): ?>
                    <?php foreach ($clients as $c): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($c['nom']); ?></td>
                            <td><?php echo htmlspecialchars($c['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($c['age']); ?></td>
                            <td><?php echo htmlspecialchars($c['adresse']); ?></td>
                            <td><?php echo htmlspecialchars($c['ville']); ?></td>
                            <td><?php echo htmlspecialchars($c['mail']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Aucun client enregistré.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <br>
        <a href="accueil.php" style="text-decoration: none; color: blue;">← Retour à l'accueil</a>
    </main>
</body>
</html>