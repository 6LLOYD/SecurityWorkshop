<link rel="stylesheet" href="../style.css">
<h2>Find the vulnerability !</h2>
<p>1. Trouvez la vulnérabilité (son type et sa correspondance dans l'OWASP)</p>
<p>2. Expliquez comment l'exploiter</p>
<p>3. Corrigez-là</p>

<?php
// A05 - Injection
// nous avons de l'injection xpath, meme principe que l'exo 1 avec l'injection sql "' OR 1=1 -- "
echo "Exercice 5 <br/> Un peu plus compliqué... <br/><br/>";
	if(isset($_GET['username']) && isset($_GET['password']) && !empty($_GET['username']) && !empty($_GET['password'])){
		$xml = simplexml_load_file('users.xml');
		$xpath = "//user[username='" . $_GET['username'] . "' and password='" . $_GET['password'] . "']";
		$element = $xml->xpath($xpath);

		if(count($element) > 0){
			print "<h1>You're authenticated</h1>";
		} else {
			print "<h1>You're not authenticated</h1><br />";
			?>
				<form action="" method="GET">
					<label for="username">Username</label>
					<input type="text" id="username" name="username" />
					<br />
					<label for="password">Password</label>
					<input type="password" id="password" name="password" />
					<br />
					<input type="submit" value="Login" />
				</form>
			<?php
		}
	} else {
		?>
			<form action="" method="GET">
				<label for="username">Username</label>
				<input type="text" id="username" name="username" />
				<br />
				<label for="password">Password</label>
				<input type="password" id="password" name="password" />
				<br />
				<input type="submit" value="Login" />
			</form>
		<?php
	}
?>

<div class="exo-actions" data-exo="5">
    <a class="btn-retour" href="../index.php">← Retour à l'accueil</a>
    <button type="button" class="btn-resolu">Marquer comme résolu</button>
</div>
<script src="../solved.js"></script>
