<?php
session_start();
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

$sql = "SELECT * FROM `chamados_ti` WHERE cliente = '" . 
	$_SESSION['nome'] . "' ";
//echo($sql);
$result = $conn->query($sql);
function assumir($chamd){
	echo $chamd;
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">	
<title>INTRANET ISO</title>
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
			function assumir(idtest){
				//alert(idtest);
		 		location.replace("assumir_db.php?id=" + idtest);
			}	
			function fechar(idtest, tecn){
				//alert("assumir_db.php?id=" + idtest + "&tec='" +  tecn + "'");
		 		location.replace("assumir_db.php?id=" + idtest + "&tec='" +  tecn + "'");
			}
		</script>
	<div id="header"></div>
	<center><table>
			<tr>
				<th>Numero chamdo</th>
				<th>Data Abertura</th>
				<th>Assunto</th>
				<th>Técnico</th>
				<th>Status</th>
			</tr>
	<?php
		if ($result->num_rows != 0) {
    // output data of each row
	//print_r($result);
	    while($row = $result->fetch_assoc()) {
		//print_r($row);
		$idcham = $row['id_cham'];
        $tecnico = $row["tecnico"];
		$abert = $row["data_abertura"];
		$fech = $row["data_fecham"];
		$status = $row["status"];
			if($status == "Concluido"){continue;}
		$descr1 = $row["assunto"];
		$descr = $row["descric"];
		echo("<tr>
				<td>" . $idcham . "</td>
    			<td>" . $abert . "</td>
    			<td>" . $descr1 . "</td>
    			<td>" . $tecnico . "</td>
				<td>" . $status . "</td>" 
			);
			if($_SESSION['perm'] == 4 and $tecnico == ""){
				echo("<td><button value='Assumir' id=\"" .$idcham . "\" onclick='assumir(this.id)'>Assumir</button></td>
				
				</tr>");
			}else if($tecnico == $_SESSION['nome']){
				echo("<td><button value='Encerrar' id=\"" .$idcham . "\" onclick='fechar(this.id,\"". $tecnico ."\")'>Encerrar</button></td>
				
				</tr>");
			}else{
				echo("</tr>");
			}
	}
}else{
	
	echo "<tr><td>0(zero) Chamados!</td></tr>";
}

$sql2 = "";


	?>
	
	</table>
	</center>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>