<?php
session_start();
require_once 'connexion_bdd.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$requete = $bdd->query("SELECT * FROM article");
$articles = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Articles</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-bar">
        <h1>Nos Articles en Stock</h1>
        <button onclick="window.location.href='accueil.php'" class="btn-quitter">Quitter</button>
    </header>

    <div class="container">
        <div style="margin-bottom: 20px;">
            <button onclick="window.location.href='ajout_article.php'" style="background-color: #28a745; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                + Ajouter un nouvel article au stock
            </button>
        </div>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Désignation</th>
                    <th>Prix (FCFA)</th>
                    <th>Catégorie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($article['id_article']); ?></td>
                        <td><?php echo htmlspecialchars($article['design']); ?></td>
                        <td><?php echo htmlspecialchars($article['prix']); ?></td>
                        <td><?php echo htmlspecialchars($article['categorie']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>