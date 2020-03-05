<!doctype html>
<html>
<head>
<meta charset="utf-8">	
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
<?php
session_start();
//print_r($_POST);
	echo ".";
if($_POST['descham'] == ""){
	echo "<script>
	function problema(){
    				swal({
					title: 'Chamado', 
					text: 'Descreva o problema', 
					type: 'warning'}).then((result) => {
						if(result.value){
							location.replace('chamados.php');
						}
					})
	};
	
	problema();
	</script>";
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
	}
}
if(empty($assunto)){
	$assunto = $_POST['descham'];
}
//echo "</br>" . $assunto . "</br>";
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
	echo "<script>
	function problema(){
    				swal({
					title: 'Chamado', 
					text: 'Aberto com sucesso', 
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('Mostrar.php');
						}
					})
	};
	
	problema();
	</script>";
		exit();
}else{
	echo "<script>
	function problema(){
    				swal({
					title: 'Chamado', 
					text: 'Não foi aberto', 
					type: 'error'}).then((result) => {
						if(result.value){
							location.replace('chamados.php');
						}
					})
	};
	
	problema();
	</script>";
		exit();
}

$conn->close();
?>