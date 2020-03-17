<!DOCTYPE html>
<html>
<head>
	<title>INTRANET ISO</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="ISOIntra.css" rel="stylesheet" type="text/css"> 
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
	<style>
		ul.a
		list-style-type: upper-roman;
		}
		table, th, td {
			border: 1px solid black;
		}
	</style>
</head>
<?php
session_start();
date_default_timezone_set("America/Sao_Paulo");
require("db.php");
function data($data){
    return date("d/m/Y", strtotime($data));
}
if(isset($_SESSION['nome'])){
	$nome = $_SESSION['nome'];
	$login = $_SESSION['login'];
}else{
	$nome = "Teste";
}
if(isset($_SESSION['perm'])){
	$perm = $_SESSION['perm'];
}else{
	$perm = 0;
}
$registro = $_SESSION['registro'];
$limite = $_SESSION['limite'];
if($registro){
 $segundos = time()- $registro;
}
//	echo $segundos;
if($segundos>$limite){
 echo '<script>
    window.onload = function(){ inativo(); };
    </script>';
}
else{
 $_SESSION['registro'] = time();
}
	$query = "SELECT password FROM `login_intra`  WHERE `realName` = '" . $nome . "'";
		//echo $query;
?>
<script type="application/javascript">
function inativo(){
	swal.fire({
		title: "Insira sua senha:",
		input: 'password',
		inputPlaceholder: 'dige sua senha',
		type: 'warning',
		inputAttributes: {
			autocapitalize: 'off'
		},
		allowOutsideClick: false,
		showCancelButton: true,
		confirmButtonText: 'OK',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if(result.value){
			var sql = <?php 
			$result = dbgeral($query);
			if ($result->num_rows > 0) {
				while($row = $result->fetch_assoc()) {
					$sql = $row['password'];
				}
			}
			$_SESSION['registro'] = time();
			echo json_encode($sql);
			?>;
			if(sql == result.value){
				swal('Liberado','Continue as atividades','success');
			}else{
				swal('Senha incorreta','logue novamente','error').then((result) =>{
					if(result.value){
						location.replace("logout.php");
					}
				})
				
			}
		}else{
			swal('','','error');
		}
	})
}
</script>
<body>
<p>Próximas Férias:</p>
	<?php
	$result = dbgeral("SELECT * FROM `ferias_rh`, `login_intra`, `unidades`,`perm_intra` WHERE `unidades`.`id` = `login_intra`.`id_Unidade` AND `perm_intra`.`id_perm` = `login_intra`.`id_perm` AND `login_intra`.`id` = `ferias_rh`.`id_colab` AND `ferias_rh`.`data_inc` > CURRENT_DATE");
	while($row = $result->fetch_assoc()) {
		echo("<li>" . $row['realName'] . "- Data inicial: "
			 . data($row['data_inc']) . "- Unidade:" . $row['Unidade'] . "- Setor: " . $row['setor'] . "</li>");
	}
	?>
	
<p>Chamados em aberto:</p>
	<?php
	$res = dbgeral("SELECT * FROM `chamados_ti` WHERE `status` NOT LIKE 'Concluido'");
	while($row = $res->fetch_assoc()) {
		//var_dump(strtotime($row['data_inc']) < strtotime(date('Y-m-d')));
		//echo "</br> " . strtotime($row['data_inc']) . " < " . strtotime(date('Y-m-d'));

		echo("<li>" . $row['cliente'] . "- Data Abertura: "
			 . data($row['data_abertura']) . "- Status:" . $row['status'] . "- Setor: " . $row['setor'] . "</li>");
	}
	?>
<ul class="a">
</ul>

<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>