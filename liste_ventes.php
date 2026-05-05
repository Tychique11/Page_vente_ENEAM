<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'connexion_bdd.php';
$sql = "SELECT cl.nom, cl.prenom, c.date, a.design, l.quantite, l.prix_unit, (l.quantite * l.prix_unit) as total_ligne
        FROM ligne l
        JOIN commande c ON l.id_comm = c.id_comm
        JOIN client cl ON c.id_client = cl.id_client
        JOIN article a ON l.id_article = a.id_article
        ORDER BY c.date DESC";

try {
    $res = $bdd->query($sql)->fetchAll();
} catch (Exception $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des ventes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top-bar">
        <img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="petit-logo">
        <h1>Liste des ventes</h1>
        <img src="images/logo_uac.jpg" alt="Logo UAC" class="petit-logo">
    </header>

    <main style="padding: 20px;">
        <h2 style="text-align: center;">Historique des Ventes</h2>
        
        <table border="1" style="width:100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>Date</th>
                    <th>Client</th>
                    <th>Article</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($res) > 0): ?>
                    <?php foreach($res as $v): ?>
                    <tr>
                        <td style="padding: 8px;"><?= htmlspecialchars($v['date']) ?></td>
                        <td style="padding: 8px;"><?= htmlspecialchars($v['nom']) ?> <?= htmlspecialchars($v['prenom']) ?></td>
                        <td style="padding: 8px;"><?= htmlspecialchars($v['design']) ?></td>
                        <td style="padding: 8px; text-align: center;"><?= htmlspecialchars($v['quantite']) ?></td>
                        <td style="padding: 8px; text-align: right;"><?= number_format($v['prix_unit'], 0, ',', ' ') ?> FCFA</td>
                        <td style="padding: 8px; text-align: right;"><strong><?= number_format($v['total_ligne'], 0, ',', ' ') ?> FCFA</strong></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 20px;">Aucune vente enregistrée pour le moment.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: center;">
            <a href="accueil.php" style="text-decoration: none; color: #007bff;">← Retour au menu principal</a>
        </div>
    </main>
</body>
</html>