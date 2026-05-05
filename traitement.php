<?php
session_start();
require_once 'connexion_bdd.php'; //connexion à la bd
$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// INSCRIPTION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_inscription'])) {
    
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // mes exigences pour le mot de passe 6 carac min, 1 Majuscule, 2 Chiffres, 1 Caractère spécial
    $regex_mdp = '/^(?=.*[A-Z])(?=.*\d.*\d)(?=.*[\W_]).{6,}$/';

    if (!preg_match($regex_mdp, $password)) {
        die("Erreur : Le mot de passe ne respecte pas les critères de sécurité.");
    }

    // voir si l'email existe déjà
    $check = $bdd->prepare("SELECT id_user FROM user WHERE email = ?");
    $check->execute([$email]);
    
    if ($check->fetch()) {
        die("Erreur : Un compte existe déjà avec cet email.");
    } else {
        $pass_hache = password_hash($password, PASSWORD_DEFAULT);
        
        // Insertion dans la bd
        $insert = $bdd->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
        $insert->execute([$email, $pass_hache]);

        $_SESSION['user_id'] = $bdd->lastInsertId();
        $_SESSION['email'] = $email;
        header('Location: accueil.php');
        exit();
    }
}

// CONNEXION
elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_connexion'])) {
    
    // vérifier si l'utilisateur est encore bloqué par les 30s
    if (isset($_SESSION['fin_blocage']) && time() < $_SESSION['fin_blocage']) {
        header('Location: connexion.php');
        exit();
    }

    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // recherche de l'utilisateur dans la bd
    $req = $bdd->prepare("SELECT * FROM user WHERE email = ?");
    $req->execute([$email]);
    $user = $req->fetch();

    // On va voir si il existe et que le mot de passe correspond
    if ($user && password_verify($password, $user['password'])) {
        
        // si ça marche
        $_SESSION['tentatives'] = 0;
        unset($_SESSION['fin_blocage']);
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['email'] = $user['email'];
        header('Location: accueil.php');
        exit();

    } else {
        
        // sinon
        if (!isset($_SESSION['tentatives'])) {
            $_SESSION['tentatives'] = 1;
        } else {
            $_SESSION['tentatives']++;
        }

        // Si il fait 3 fois l'erreur il attend 30 sec
        if ($_SESSION['tentatives'] >= 3) {
            $_SESSION['fin_blocage'] = time() + 30; 
            $_SESSION['tentatives'] = 0;
            header('Location: connexion.php');
        } else {
            // Sinon, on renvoie vers la page avec une erreur
            header('Location: connexion.php?error=1');
        }
        exit();
    }
}
// ajout d'article
elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_ajouter_article'])) {
    $design = htmlspecialchars($_POST['design']);
    $prix = $_POST['prix'];
    $categorie = htmlspecialchars($_POST['categorie']);
    $insert = $bdd->prepare("INSERT INTO article (design, prix, categorie) VALUES (?, ?, ?)");
    
    if ($insert->execute([$design, $prix, $categorie])) {
        // Redirection vers la liste pour voir le résultat
        header('Location: voir_article.php');
        exit();
    } else {
        die("Erreur technique : Impossible d'enregistrer l'article dans la base de données.");
    }
}
elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_enregistrer_vente'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $age = $_POST['age'];
    $adresse = htmlspecialchars($_POST['adresse']);
    $ville = htmlspecialchars($_POST['ville']);
    $mail = htmlspecialchars($_POST['mail']);
    $date = $_POST['date'];
    
    $articles = $_POST['articles'];
    $quantites = $_POST['quantites'];

    try {
        $bdd->beginTransaction();

        // 1. Vérifier si le client existe déjà par son mail
        $checkClient = $bdd->prepare("SELECT id_client FROM client WHERE mail = ?");
        $checkClient->execute([$mail]);
        $clientExist = $checkClient->fetch();

        if ($clientExist) {
            $id_client = $clientExist['id_client'];
        } else {
            // Création du nouveau client
            $insClient = $bdd->prepare("INSERT INTO client (nom, prenom, age, adresse, ville, mail) VALUES (?, ?, ?, ?, ?, ?)");
            $insClient->execute([$nom, $prenom, $age, $adresse, $ville, $mail]);
            $id_client = $bdd->lastInsertId();
        }

        // 2. Créer la commande
        $insComm = $bdd->prepare("INSERT INTO commande (id_client, date) VALUES (?, ?)");
        $insComm->execute([$id_client, $date]);
        $id_comm = $bdd->lastInsertId();

        // 3. Insérer des produits dans'ligne'
        $insLigne = $bdd->prepare("INSERT INTO ligne (id_comm, id_article, quantite, prix_unit) VALUES (?, ?, ?, ?)");
        
        for ($i = 0; $i < count($articles); $i++) {
            // On récupère 'prix_unit'
            $getPr = $bdd->prepare("SELECT prix FROM article WHERE id_article = ?");
            $getPr->execute([$articles[$i]]);
            $articleData = $getPr->fetch();
            
            $insLigne->execute([
                $id_comm, 
                $articles[$i], 
                $quantites[$i], 
                $articleData['prix']
            ]);
        }

        $bdd->commit();
        header('Location: liste_ventes.php');
        exit();

    } catch (Exception $e) {
        $bdd->rollBack();
        die("Erreur lors de la vente : " . $e->getMessage());
    }
}
// Si quelqu'un tente d'accéder au fichier directement sans formulaire
else {
    header('Location: index.php');
    exit();
}
?>