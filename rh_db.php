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
//print_r($_GET);
//echo "</br>";
//print_r($_POST);
function data($data){
    return date("d/m/Y", strtotime($data));
}
$solc13 = 0;
if(isset($_POST['feiras']) and $_POST['ferias'] == "com 13"){
	$solc13 = 1;
}
if(isset($_POST['ferias'])){
	if($_POST['ferias'] == "com 13"){
		$decm = "Desejo receber meu 13º, junto com as férias.</br>
				 Apartir do dia: " . data($_POST['dataini']) . 
				".<br> Até dia: " . data($_POST['datafim']) . ".";
	}else{
		$decm = "Não desejo receber meu 13º, junto com as férias.</br>
				 Apartir do dia: " . data($_POST['dataini']) . 
				".<br> Até dia: " . data($_POST['datafim']) . ".";
	}
	$_SESSION['msg'] = $_POST['msg'] . "</br>" .$decm;
	$sql = "INSERT INTO `ferias_rh` (`id_fer`, `id_colab`, `solc_13`, `data_inc`, `data_fim`, `status`) VALUES (NULL, " . $_SESSION['id_login'] .", " . $solc13 . ", '" . $_POST['dataini'] . "', '" . $_POST['datafim'] . "', 'Pendente')";
	$msg = "Solicitação de férias enviada com sucesso";
}
if(isset($_GET['id']) and isset($_GET['status'])){
	$status = $_GET['status'];
	//echo $status . "==" . $_GET['status'];
	if($status == "Aprovado"){
		$sql = "UPDATE `ferias_rh` SET `status` = 'Aprovado' WHERE `id_fer` =" . $_GET['id'];
		$msg = "Férias aprovada com sucesso";
	}elseif($status == "Reprovado"){
		$sql = "UPDATE `ferias_rh` SET `status` = 'Reprovado' WHERE `id_fer` =" . $_GET['id'];
		$msg = "Férias rejeitada";
	}
	
}
//echo "</br>" . $sql;
$result = $conn->query($sql);
if ($result > 0) {
	echo "<script type='text/javascript'>alert('" . $msg . "');";
	echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}else{
	echo "<script type='text/javascript'>alert('Solicitação não enviada');";
	echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}

$conn->close();
?>