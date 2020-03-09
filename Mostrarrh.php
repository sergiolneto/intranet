<?php
session_start();
//require_once("db.php");
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "intra_iso";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM `ferias_rh`,`login_intra` WHERE `ferias_rh`.`id_colab` LIKE `login_intra`.`id`  AND `ferias_rh`.`data_fim` > '" . date("Y-m-d", strtotime("-3 month", strtotime(date("Y-m-d")))) . "'";
//echo($sql);
$result = $conn->query($sql);
//print_r($result);
function data($data){
    return date("d/m/Y", strtotime($data));
}
require("db.php");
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
<body>
	<script type='text/javascript'>
			function solferias(x, status){				
		 		//alert(status);
				location.replace("rh_db.php?id=" + x + "&status=" + status);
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
				<th>Data Inicial</th>
				<th>Data Final</th>
				<th>Status</th>
				<th>Ação</th>
			</tr>
<?php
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

		}else{
 			$_SESSION['registro'] = time();
		}
		//echo 'Next Week: '. date('d-m-Y', strtotime('+3 month')) ."<br>";
		//$intervalo = new DateInterval('P1Y3M');
  		//print_r($intervalo);	
		//echo $intervalo->format('%y ano e %m meses');	
		$i=0;
	while($row = $result->fetch_assoc()) {
		//print_r($row);
		$idfer = $row['id_fer'];
        $nomecolab = $row["realName"];
		$inifer = data($row["data_inc"]);
		$dateT = date("d/m/Y");
		if($row['status'] == "Aprovado"){
			if(strtotime($row["data_fim"]) <= strtotime(date('Y-m-d', strtotime('-3 month')))){
				$res = dbgeral("UPDATE `ferias_rh` SET `status` = 'Histórico' WHERE `id_fer` =" . 	$idfer);
			}
		}
		$fimfer = data($row["data_fim"]);
		if($row['solc_13'] == 0){$solc13 = "Não";}else{$solc13 = "Sim";}
		//$solc13 = $row['solc_13'];
		$status = $row["status"];
		echo("<tr>
				<td>" . $idfer . "</td>
    			<td>" . $nomecolab . "</td>
				<td>" . $solc13 ."</td>
				<td>" . $inifer . "</td>
    			<td>" . $fimfer . "</td>
				<td>" . $status . "</td>" 
			);
		
		if(isset($row['status']) and $row['status'] == "Pendente"){
				echo("<td><button value='Aprovado' id=\"" .$idfer . "\" onclick='solferias(this.id, \"Aprovado\")'>Aprovado</button>
				<button value='Reprovado' id=\"" .$idfer . "\" onclick='solferias(this.id, \"Reprovado\")'>Reprovado</button>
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

<?php
$conn->close();
?>