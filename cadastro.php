<?php
session_start();
require("db.php");
$registro = $_SESSION['registro'];
$limite = $_SESSION['limite'];
if($registro){
 $segundos = time()- $registro;
}
if($segundos>$limite){
echo "<script>
	function problema(){
    				swal({
					title: 'Tempo de Uso', 
					text: 'Excedido o tempo de invatividade', 
					type: 'warning'}).then((result) => {
						if(result.value){
							location.replace('logout.php');
						}
					})
	}
	problema();
	</script>";

}
else{
 $_SESSION['registro'] = time();
}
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
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="theme-color" content="#ffffff">
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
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
	<input type="submit" name="enviar" class='button' value="Enviar">
</form>
</center>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>	
</body>
</html>