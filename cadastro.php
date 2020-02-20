<?php
session_start();
require("db.php");

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sem título</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
</head>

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
	<input type="submit" name="enviar" value="Enviar">
</form>
</center>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>	
</body>
</html>