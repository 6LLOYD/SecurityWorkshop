<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>Evaluation Securité</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" href="../style.css" />
    </head>
    <body>
        <h1>Exercice 2</h1>
        <h3>Find the vulnerability !</h3>
        <p>1. Trouvez la vulnérabilité (son type et sa correspondance dans l'OWASP)</p>
        <p>2. Expliquez comment l'exploiter</p>
        <p>3. Corrigez-là</p>
        <form action="index.php" method="GET">
            Prenom : <input required type="text" id="prenom" name="prenom"><br/>
            Nom : <input required type="text" id="nom" name="nom"><br/>
            <button type="submit" name="form" value="submit">OK</button>
        </form>

        <?php
         // A05:2025-Injection
        // Les variables venant de $_GET sont affichées directement sans aucun échappement.
        // nous pouvons injecter du code js ex: <script>alert('test')</script> qui serait exécuté par la suite
        // nous devons utiliser htmlspecialchars
        if(isset($_GET["nom"]) && isset($_GET["prenom"]))
        {
            // $firstname = $_GET["prenom"];
            // $lastname = $_GET["nom"];
            $firstname = htmlspecialchars($_GET["prenom"]);
            $lastname  = htmlspecialchars($_GET["nom"]);

            if(empty($firstname) || empty($lastname))
                echo "<font color=\"red\">Veuillez entrer les informations dans les deux champs...</font>";
            else
                echo "Bienvenu $firstname $lastname";
        }
        ?>
        <div class="exo-actions" data-exo="2">
            <a class="btn-retour" href="../index.php">← Retour à l'accueil</a>
            <button type="button" class="btn-resolu">Marquer comme résolu</button>
        </div>
        <script src="../solved.js"></script>
    </body>
</html>
