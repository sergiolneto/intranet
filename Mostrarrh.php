<?php
session_start();
require('db.php');
//print_r($result);
function data($data){
    return date("d/m/Y", strtotime($data));
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Talentos Humanos</title>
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
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<script type="application/javascript">
function inativo(){
	swal.fire({
		title: "Insira sua senha:",
		input: 'password',
		inputPlaceholder: 'digite sua senha',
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
			location.replace("logout.php");
		}
	})
}
</script>
<body>
<script type='text/javascript'>
function solferias(id, status, inifer){	
	if(status == "Aprovado"){
		swal.setDefaults({
		title: 'Aprovação de férias'
	  });

	var steps = [
	  {
		title: 'Inicio das férias',
		text: 'Data incial:',
		input: 'text',
		inputPlaceholder: 'Digite aqui a data'
	  },
		{
			title: 'Fim das férias',
			text: 'Data final:',
			input: 'text',
			inputPlaceholder: 'Digite aqui a data'
		}
	];
	swal.queue(steps).then(function(result) {
		location.replace("rh_db.php?aprov=" + result.value + "&id=" + id + "&status=" + status);
	}).finally(function() {
		swal.resetDefaults();
	})
	}else{
		swal({
			title: status,
			type: 'error',
			allowEscapeKey: false,
			allowOutsideClick: false,
			showCancelButton: false,
			confirmButtonColor: '#D33'
		}).then(function(result){
			location.replace("rh_db.php?aprov=" + result.value + "&id=" + id + "&status=" + status);
		})
	}
}
function voltar(){
	window.location='home.php';
}
</script>
		<div id="header"></div>
	<center><table>
			<tr>
				<th>ID</th>
				<th>Colaborador</th>
				<th>Solicitação de 13º</th>
				<th>Abono</th>
				<th>Data Inicial</th>
				<th>Data Final</th>
				<th>Status</th>
				<th>Ação</th>
			</tr>
<?php
		$registro = $_SESSION['registro'];
		if(isset($_SESSION['limite'])){
			$limite = $_SESSION['limite'];
		}else{
			$limite = 300;
		}
		if($registro){
 			$segundos = time()- $registro;
		}
		if($segundos>$limite){
			echo "";

		}else{
 			$_SESSION['registro'] = time();
		}
		$i=0;
		$sql = "SELECT * FROM `ferias_rh`,`login_intra` WHERE `ferias_rh`.`id_colab` LIKE `login_intra`.`id` AND `ferias_rh`.`status` NOT LIKE 'Histórico'";
$result = dbgeral($sql);
	while($row = $result->fetch_assoc()) {
		//print_r($row);
		$idfer = $row['id_fer'];
        $nomecolab = $row["realName"];
		if($row['data_inc'] > 0){
			$inifer = data($row["data_inc"]);
		}else{
			$inifer = "";
		}
		if($row['status'] == "Aprovado"){
			if(strtotime($row["data_fim"]) <= strtotime(date('Y-m-d', strtotime('-3 month')))){
				$res = dbgeral("UPDATE `ferias_rh` SET `status` = 'Histórico' WHERE `id_fer` =" . 	$idfer);
			}
		}
		if($row['data_fim']>0){
			$fimfer = data($row["data_fim"]);
		}else{
			$fimfer = "";
		}
		if($row['solc_13'] == 0){$solc13 = "Não";}else{$solc13 = "Sim";}
		if($row['abono'] == 0){$abono = "Não";}else{$abono="Sim";}
		//$solc13 = $row['solc_13'];
		$status = $row["status"];
		echo("<tr>
				<td>$idfer</td>
    			<td>$nomecolab</td>
				<td>$solc13</td>
				<td>$abono</td>
				<td>$inifer</td>
    			<td>$fimfer</td>
				<td>$status</td>" 
			);
		
		if(isset($row['status']) and $row['status'] == "Pendente"){
				echo("<td><button class='button' value='Aprovado' id=\"$idfer\" onclick='solferias(this.id, \"Aprovado\",$inifer)'>Aprovado</button>
				<button value='Reprovado' class='button' id=\"$idfer\" onclick='solferias(this.id, \"Reprovado\",$inifer)'>Reprovado</button>
				</td>				
				</tr>");
			}else{
				echo("</tr>");
			}

	}
	?>
		
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>