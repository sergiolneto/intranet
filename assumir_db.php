	<?php
session_start();

date_default_timezone_set("America/Sao_Paulo");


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
if(isset($_GET['id']) xor isset($_GET['tec'])){
	$sql = "UPDATE `chamados_ti` SET `tecnico` = '".$_SESSION['nome'].
	"', `status` = 'Andamento', `data_assumir` = '" . date('d/m/Y H:i') . "'  WHERE `chamados_ti`.`id_cham` = " . $_GET['id'];	
	$msg = 'Chamado assumido';
	//echo $sql;
}
if(isset($_GET['id']) and isset($_GET['tec'])){
	$sql = "UPDATE `chamados_ti` SET `tecnico` = '".$_SESSION['nome'].
	"', `status` = 'Concluido', `data_enc` = '" . date('d/m/Y H:i') . "', `resolucao` = " . $_GET['reso'] . " WHERE `chamados_ti`.`id_cham` = " . $_GET['id'];
	$msg = 'Chamdo encerrado';
	//echo $sql;
}
$result = $conn->query($sql);
//echo $sql;
if ($result > 0) {
	//echo "<script type='text/javascript'>alert(\"" . $msg . "\");";
	//echo "javascript:window.location='Mostrar.php';</script>";
	header("Location: Mostrar.php?ch=1&msg=" . $msg);
		exit();
}else{
	echo "<script type='text/javascript'>alert('Falha.');";
	echo "javascript:window.location='Mostrar.php';</script>";
	//header("Location: home.php");
		exit();
}

$conn->close();
?>