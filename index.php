<!DOCTYPE html>
<?php
	session_start();
$logEr = "";
if(isset($_SESSION['tlog'])){
	$logEr = $_SESSION['tlog'];
}
?>
<html lang="pt-br" xml:lang="pt-br">
<head>
	<title>INTRANET ISO</title>
	<style>
	</style>
	<link href="intro.css" rel="stylesheet" type="text/css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
	<link rel="manifest" href="img/site.webmanifest">
	<link rel="mask-icon" href="img/safari-pinned-tab.svg" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="theme-color" content="#ffffff">
</head>
<body>
	<center>
		<div>
			<p><?php echo $logEr; ?></p>
			<form action="login_db.php" method="POST" id="entrada">
				Login:
				<input type="text" name="login" ></br>
				Senha:
				<input type="password" name="passw">
				<br></br>
				<input type="submit" value="Entrar" class="button">
			</form>
		</div>
	</center>
</body>
</html>