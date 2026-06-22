<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Exercice 1 - Résultat</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>
    <h1>Exercice 1</h1>
    <div id="main">
        <p class="auth-result">
<?php

    // Pour cet exercice vous allez avoir besoin d'une base "formation_security", une table user avec un champ name (VARCHAR(50)) et un champ password (VARCHAR(50)).
    // Ce n'est pas obligatoire pour comprendre la faille mais vous allez en avoir besoin pour tester.



    // A05:2025-Injection
    // Il n y a pas de requete preparé les variables sont insérées directement dans la base de données donc utilisation de PDO ou stmt,
    // c'est de l'injection SQL -> bypass de login "' OR '1'='1' --"; suppression des tables "'; DROP TABLE user; --", etc.
    // il y a aussi de l'injection de script js -> "<script>alert('test')</script>"
    $login = $_POST["username"];
    $mdp = $_POST["password"];

    if ($login != "" && $mdp != "") {

        $db = mysqli_connect("mysql", "root", "root", "formation_security", "3306") or die("Impossible de se connecter à la base de données");
        // $sql = "SELECT * from user WHERE name='$login' AND password='$mdp'";
        $stmt = $db->prepare("SELECT * FROM user WHERE name = ? AND password = ?");
        $stmt->bind_param("ss", $login, $mdp);

        // Si besoin pour comprendre comment exploiter la faille, décommentez cette ligne.
         // var_dump($sql);
        $stmt->execute();
        $resultat = $stmt->get_result();

        // $resultat = $db->query($sql);

        if (isset($resultat) && $resultat && $resultat->num_rows > 0)
            echo "Authentification réussie.";
        else
            echo "Authentification échec.";
    }
    else {
        echo "Authentication failed, login & password are mandatory";
    }


             // ces href révèlent aussi des informations sur la structure du projet comme le Directory Traversal
             // un attaquant peut scanner la structure du projet lui facilitant sa phase de reconnaisance
            // nous pouvons utiliser un .htaccess avec .htpsswd au minimum du minimum pour se proteger
?>
        </p>
        <div class="exo-actions">
            <a class="btn-retour" href="index.php">← Retour à l'exercice 1</a>
            <a class="btn-retour" href="../index.php">Accueil</a>
        </div>
    </div>
</body>
</html>
