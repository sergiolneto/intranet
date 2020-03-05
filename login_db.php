<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>INTRANET</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
</head>
<?php
session_start();
require_once("db.php");
//print_r($_COOKIE);
date_default_timezone_set("America/Sao_Paulo");
$tempolimite = 300;
$_SESSION['registro'] = time();
$_SESSION['limite'] = $tempolimite;
if(isset($_COOKIE['senha'])){
	$senha = $_COOKIE["senha"];
	$login = $_SESSION['login'];
	unset($_COOKIE["senha"]);
	$res = dbgeral("UPDATE `login_intra` SET `password` = '" . $senha .  
				   "' WHERE `login_intra`.`id` = " . $_SESSION['id_login']);
	if($res > 0){
		echo ".<script>
	function problema(){
    				swal({
					title: 'Login', 
					text: 'Senha Alterada com sucesso', 
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
	}
	problema();
	</script>";
		exit();
	}
}else{
	$login = $_SESSION['login'] = $_POST['login'];
	$senha = $_POST['passw'];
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

$sql = "SELECT * FROM login_intra WHERE userName = '" . $login . "' and password = '" . $senha . "'";
$result = $conn->query($sql);
//echo "<BR>" . $sql . "<br>";
//print_r($result);
if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
		$_SESSION['id_login'] = $row['id'];
        $_SESSION['nome'] = $row["realName"];
		//var_dump($row['password'] == 1234);
		
		$_SESSION['perm'] = $row['id_perm'];
		$_SESSION['uni'] = $row['id_Unidade'];
		if($row['password'] == 1234){
			header("location: novasenha.php");
			exit();
		}
		if($row['ativo'] == 1){
			header("Location: home.php");
			exit();
		}else{
			$_SESSION['tlog'] = "Login inativo";
    		header("Location: index.php");
			exit();
		}
	}
} else {
	$_SESSION['tlog'] = "Login incorreto";
   header("Location: index.php");
}
$conn->close();
?>