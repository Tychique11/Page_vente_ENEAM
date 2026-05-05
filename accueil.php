<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit();
    }
?> 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Style général pour éviter la fatigue visuelle */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #333;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        main {
            padding: 40px 20px;
        }

        /* Conteneur de navigation */
        nav ul {
            list-style: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        /* Style des liens (boutons transparents) */
        nav ul li a, footer a {
            text-decoration: none; /* Enlève le soulignement */
            color: #555;
            padding: 12px 25px;
            border: 1px solid rgba(0, 0, 0, 0.1); /* Contour léger et transparent */
            border-radius: 8px;
            background-color: #fcfcfc;
            transition: all 0.3s ease;
            display: inline-block;
        }

        /* Effet au survol discret */
        nav ul li a:hover, footer a:hover {
            background-color: #f0f0f0;
            border-color: rgba(0, 0, 0, 0.2);
            transform: translateY(-2px); /* Petit effet de levée */
        }

        /* Bouton déconnexion spécifique (centré en bas) */
        footer {
            margin-top: 20px;
            padding-bottom: 50px;
        }

        footer a {
            color: #a00; /* Une touche de rouge très discrète pour la déconnexion */
            border: 1px solid rgba(160, 0, 0, 0.1);
        }

        footer a:hover {
            background-color: #fff5f5;
            border-color: rgba(160, 0, 0, 0.3);
        }

        h2 {
            font-weight: 400;
            color: #222;
        }
        
        p {
            color: #777;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="petit-logo">
         <h1>Espace de Gestion</h1>
        <img src="images/logo_uac.jpg" alt="Logo UAC" class="petit-logo">
    </header>

    <main>
        <h2>Bonjour, <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong> !</h2>
        <p>Vous êtes maintenant connecté à votre espace de gestion.</p>
        
        <nav>
            <ul>
                <li><a href="voir_article.php">Articles</a></li>
                <li><a href="liste_ventes.php">Ventes</a></li>
                <li><a href="formulaire_vente.php">Effectuer vente</a></li>
                <li><a href="liste_clients.php">Liste clients</a></li>
            </ul>
        </nav>
    </main>

    <footer>
        <a href="logout.php">Se déconnecter</a>
    </footer>
</body>
</html>