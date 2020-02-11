<?php
session_start();
print_r($_POST);
$descr = $_POST['descham'];
$assunto = $_POST['cham'];
if($descr == "" and $assunto == ""){
	echo "<script type='text/javascript'>alert('Descreva o problema.');";
	echo "javascript:window.location='chamados.php';</script>";
		exit();
}

	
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
	
$sql = "INSERT INTO `chamados_ti` (`id_cham`, `tecnico`, `data_abertura`, `data_fecham`, `assunto`, `descric`, `cliente`, `status`) VALUES (NULL, '', '" . date('d/m/Y H:i') . "', '', '" . $assunto . "', '" . $descr . "', '" . $_SESSION['nome'] . "', '')";
//$result = $conn->query($sql);
print_r($result);
if ($result > 0) {
	echo "<script type='text/javascript'>alert('Chamado aberto com sucesso');";
	echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}else{
	//echo "<script type='text/javascript'>alert('Chamado não enviado');";
	//echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}

$conn->close();
?>