<html>

<head>

    <link rel="stylesheet" href="../style.css">

    <div align="center">
        <h1>Exercice 1</h1>
    </div>

</head>

<h2>Exercice 1</h2>
<h3>Find the vulnerability !</h3>
<p>1. Trouvez la vulnérabilité (son type et sa correspondance dans l'OWASP)</p>
<p>2. Expliquez comment l'exploiter</p>
<p>3. Corrigez-là</p>

<body>

    <br><br>

    <div align="center">
    <form action="./auth.php" method="POST">
        <table>
            <tr>
                <td>Login</td>
                <td>
                    <input type="text" name="username" maxlength="30">
                </td>
            </tr>
            <tr>
                <td>Pass</td>
                <td>
                    <input type="password" name="password" maxlength="30">
                </td>
            </tr>
            <tr>
                <td colspan=2 align="center">
                    <input type="submit" name="login" value="Login">
                </td>
            </tr> </table> </form>
    </div>

    <div class="exo-actions" data-exo="1">
        <a class="btn-retour" href="../index.php">← Retour à l'accueil</a>
        <button type="button" class="btn-resolu">Marquer comme résolu</button>
    </div>
    <script src="../solved.js"></script>

</body>

</html>
