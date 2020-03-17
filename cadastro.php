<?php
session_start();
require("db.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>INTRANET - Cadastro</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
<link rel="manifest" href="img/site.webmanifest">
<link rel="mask-icon" href="img/safari-pinned-tab.svg" color="#5bbad5">
<meta name="msapplication-TileColor" content="#000000">
<meta name="theme-color" content="#000000">
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
</head>
<script type="application/javascript">
	function voltar(){
			window.location='home.php';
		}
	</script>
<body>
<div id="header"><center><h2></h2></center></div>
	<center>
<form method="post" action="cadastrodb.php">
	</br>
	Login:
	<input type="text" name="username" ></br>
	Senha:
	<input type="password" name="senha" ></br>
	Nome:
	<input type="text" name="log_name" ></br>
	Unidade:
	<select name="unidade" class="select">
		<option value="" selected disabled hidden>Selecione</option>
<?php  
		//$rows = $result->fetch_assoc();
		//print_r($rows);
		$result = dbgeral("SELECT * FROM `unidades`");
		while($rows = $result->fetch_assoc()) {
        	echo '<option value="'.$rows['id'] .'" >' . $rows['Unidade'] . '</option>'; 
        }        
 ?>
	</select>
Permissão:
	<select name="permissao" class="select">
		<option value="" selected disabled hidden>Selecione</option>
<?php  
		//$rows = $result->fetch_assoc();
		//print_r($rows);
		$result = dbgeral("SELECT * FROM `perm_intra`");
		while($rows = $result->fetch_assoc()) {
        	echo '<option value="'.$rows['id_perm'] .'" >' . $rows['setor'] . '</option>'; 
        }        
 ?>
	</select>
</br>
	<input type="submit" name="enviar" class='button' value="Enviar"/>
<input type="button" onClick="voltar()" value="Voltar" class="button">
</form>
</center>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>	
</body>
</html>