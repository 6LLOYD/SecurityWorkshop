<?php

$language = "";

if(isset($_GET["language"]))
{
    $language = $_GET["language"];
}

?>
<!DOCTYPE html>
<html>

<head>

<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

<title>Exercice 3</title>
<link rel="stylesheet" href="../style.css">
<h3>Find the vulnerability !</h3>
<p>1. Trouvez la vulnérabilité (son type et sa correspondance dans l'OWASP)</p>
<p>2. Expliquez comment l'exploiter</p>
<p>3. Corrigez-là</p>
</head>

<body>

<header>

<h2>Exercice 3</h2>

</header>

<div id="main">

    <h1>Exercice 3</h1>

    <form action="<?php echo($_SERVER["SCRIPT_NAME"]);?>" method="GET">

        Select a language:

        <select name="language">
            <option value="lang_en.php">English</option>
            <option value="lang_fr.php">Français</option>
            <option value="lang_nl.php">Nederlands</option>
        </select>

        <button type="submit" name="action" value="go">Go</button>

    </form>

    <br />
<?php
// A01:2025 - Broken Access Control / A05:2025 - injection
// Nous pouvons visualiser n'importe quelle fichier du projet grace a l'URL ex: exercice3/index.php?language=../index.php
// Nouc pouvons injecter du code php aussi ex: <?php echo phpinfo();? >

$file_allowed=['lang_en.php', 'lang_fr.php', 'lang_nl.php'];
if(isset($_GET["language"]) && in_array($_GET["language"], $file_allowed))
{
    include($_GET["language"]);
}else {
    echo "Langue non supportée.";
}

?>

    <div class="exo-actions" data-exo="3">
        <a class="btn-retour" href="../index.php">← Retour à l'accueil</a>
        <button type="button" class="btn-resolu">Marquer comme résolu</button>
    </div>
    <script src="../solved.js"></script>

</div>

</body>

</html>
