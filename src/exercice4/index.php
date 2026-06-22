<?php
session_start();
$_SESSION['amount'] = 1000;
$ticket_price = 15;

?>
<!DOCTYPE html>
<html>

<head>

<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

<title>Exercice 4</title>
<link rel="stylesheet" href="../style.css">

</head>

<body>

<header>

<h2>Exercice 4</h2>
<h3>Find the vulnerability !</h3>
<p>1. Trouvez la vulnérabilité (son type et sa correspondance dans l'OWASP)</p>
<p>2. Expliquez comment l'exploiter</p>
<p>3. Corrigez-là</p>
</header>

<div id="main">

    <form action="<?php echo($_SERVER["SCRIPT_NAME"]);?>" method="POST">

        <p>Combien de places voulez vous ? (<?php echo $ticket_price ?>€ par ticket</p>

        <p>Je prends <input type="text" name="ticket_quantity" value="1" size="2"> tickets.</p>

        // et supprimer le input hidden
        <input type="hidden" name="ticket_price" value="<?php echo $ticket_price ?>">

        <button type="submit" name="action" value="order">Confirm</button>

    </form>

<br />

<?php
// A06:2025 - Insecure Design
// Le prix du ticket et dans le formulaire, nous pouvons la modifier a la main et il n'est pas controlé coté serveur
// dans le input hidden nous pouvons très bien écrire "-15" et gagner de l'argent au lieu d'etre debité

if (isset($_POST["ticket_quantity"])) {

    $ticket_quantity = filter_input(INPUT_POST, 'ticket_quantity', FILTER_VALIDATE_INT);

    if ($ticket_quantity === false || $ticket_quantity <= 0 || $ticket_quantity > 100) {
        echo "Quantité invalide.";
        exit;
    }

    $total_amount = $ticket_quantity * $ticket_price;

    echo "<p>Vous avez commandé <b>" . $ticket_quantity . "</b> tickets.</p>";
    echo "<p>Prix total: <b>" . $total_amount . "€</b>.</p>";
    echo "<p>Merci pour votre commande !</p>";

    $_SESSION["amount"] = $_SESSION["amount"] - $total_amount;
}
?>
    Les points clés
    Problème	Correction
    $_REQUEST au lieu de $_POST	$_REQUEST accepte GET, POST et cookies → toujours préférer $_POST
    abs() sur valeur brute	Remplacé par filter_input avec FILTER_VALIDATE_INT
    Prix depuis le client	Supprimé, $ticket_price reste celui du serveur
    isset($_REQUEST["ticket_price"])	Supprimé complètement




    <div class="exo-actions" data-exo="4">
        <a class="btn-retour" href="../index.php">← Retour à l'accueil</a>
        <button type="button" class="btn-resolu">Marquer comme résolu</button>
    </div>
    <script src="../solved.js"></script>

</div>

</body>

</html>
