<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'Article - Gestion de Stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-bar">
        <h1>Nouvel Article</h1>
        <button onclick="window.location.href='voir_article.php'" class="btn-quitter">Annuler</button>
    </header>

    <div class="container">
        <form action="traitement.php" method="POST">
            <h2>Détails du produit</h2>
            
            <label>Désignation (Nom du produit) :</label>
            <input type="text" name="design" placeholder="Ex: Clavier USB" required>

            <label>Prix unitaire (FCFA) :</label>
            <input type="number" name="prix" step="0.01" placeholder="Ex: 5000" required>

            <label>Catégorie :</label>
            <select name="categorie" required>
                <option value="">-- Sélectionner une catégorie --</option>
                <option value="Informatique">Informatique</option>
                <option value="Bureautique">Bureautique</option>
                <option value="Accessoires">Accessoires</option>
            </select>

            <input type="submit" name="btn_ajouter_article" value="Enregistrer l'article">
        </form>
    </div>
</body>
</html>