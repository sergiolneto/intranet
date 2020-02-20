<?php
session_start();
//print_r($_POST);
if($_POST['descham'] == ""){
	echo "<script type='text/javascript'>alert('Descreva o problemas.');";
	echo "javascript:window.location='chamados.php';</script>";
		exit();
}
//print_r($_POST);

date_default_timezone_set("America/Sao_Paulo");

foreach($_POST as $x => $x_val){
	switch($x){
		case "ew":
			$assunto = $x_val;
			break;
		case "ep":
			$assunto = $x_val;
			break;
		case "ec":
			$assunto = $x_val;
			break;
		case "monitor":
			$assunto = $x_val;
			break;
		case "mouse":
			$assunto = $x_val;
			break;
		case "telado":
			$assunto = $x_val;
			break;
		case "impressora":
			$assunto = $x_val;
			break;
		case "rx":
			$assunto = $x_val;
			break;
		default:
			$assunto = $_POST['descham'];
			break;
	}
}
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
	
$sql = "INSERT INTO `chamados_ti` (`id_cham`, `tecnico`, `data_abertura`, `topico`, `assunto`, `descric`, `cliente`, `status`) VALUES (NULL, '', '" . date('d/m/Y H:i') . "', '" . $_POST['topicos'] . "', '" . $assunto . "', '" . $_POST['descham'] . "', '" . $_SESSION['nome'] . "', '')";
$result = $conn->query($sql);
$_SESSION['msg'] = $_POST['topicos'] . "<br>" . $assunto . "<br>" . $_POST['descham'] .
	"</br>";
//echo $_SESSION['msg'];
//echo $sql;
if ($result > 0) {
	echo "<script type='text/javascript'>alert('Chamado aberto com sucesso');";
	echo "javascript:window.location='email.php?mail=ti';</script>";
	//header("Location: home.php");
		exit();
}else{
	echo "<script type='text/javascript'>alert('Chamado não enviado');";
	echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}

$conn->close();
?>