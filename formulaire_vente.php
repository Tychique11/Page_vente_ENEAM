<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'connexion_bdd.php';
$req_articles = $bdd->query("SELECT * FROM article ORDER BY design ASC");
$articles = $req_articles->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Effectuer une vente</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // pour ajouter une nouvelle ligne d'article
        function ajouterLigne() {
            var table = document.getElementById("table-articles").getElementsByTagName('tbody')[0];
            var newRow = table.insertRow();
            
            newRow.innerHTML = `
                <td>
                    <select name="articles[]" required>
                        <option value="">-- Choisir un article --</option>
                        <?php foreach($articles as $a): ?>
                            <option value="<?= $a['id_article'] ?>"><?= htmlspecialchars($a['design']) ?> (<?= $a['prix'] ?> FCFA)</option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input type="number" name="quantites[]" min="1" value="1" required></td>
                <td><button type="button" onclick="this.parentElement.parentElement.remove()" style="background-color: #ff4d4d; color: white; border: none; padding: 5px 10px; cursor: pointer;">Supprimer</button></td>
            `;
        }
    </script>
</head>
<body>
    <header class="top-bar">
        <img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="petit-logo">
        <h1>Effectuer une vente</h1>
        <img src="images/logo_uac.jpg" alt="Logo UAC" class="petit-logo">
    </header>

    <main style="padding: 20px;">
        <form action="traitement.php" method="POST">
            <fieldset style="margin-bottom: 20px; padding: 15px;">
                <legend><strong>Informations du Client</strong></legend>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <input type="text" name="nom" placeholder="Nom du client" required>
                    <input type="text" name="prenom" placeholder="Prénom du client" required>
                    <input type="number" name="age" placeholder="Âge" required>
                    <input type="text" name="adresse" placeholder="Adresse" required>
                    <input type="text" name="ville" placeholder="Ville" required>
                    <input type="email" name="mail" placeholder="Email (Identifiant unique)" required>
                </div>
            </fieldset>

            <fieldset style="margin-bottom: 20px; padding: 15px;">
                <legend><strong>Détails de la vente</strong></legend>
                <label>Date de vente : </label>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                
                <table id="table-articles" style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; background: #eee;">
                            <th>Article</th>
                            <th>Quantité</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="articles[]" required>
                                    <option value="">-- Choisir un article --</option>
                                    <?php foreach($articles as $a): ?>
                                        <option value="<?= $a['id_article'] ?>"><?= htmlspecialchars($a['design']) ?> (<?= $a['prix'] ?> FCFA)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="quantites[]" min="1" value="1" required></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <button type="button" onclick="ajouterLigne()" style="background-color: #4CAF50; color: white; border: none; padding: 8px 15px; cursor: pointer;">+ Ajouter un autre produit</button>
            </fieldset>

            <div style="text-align: center;">
                <button type="submit" name="btn_enregistrer_vente" style="padding: 10px 30px; font-size: 16px; background-color: #007bff; color: white; border: none; cursor: pointer; border-radius: 5px;">Enregistrer la vente</button>
                <br><br>
                <a href="accueil.php">Annuler et retourner à l'accueil</a>
            </div>
        </form>
    </main>
</body>
</html>