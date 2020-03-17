<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Talentos Humanos</title>
<!--<link href="ISOIntra.css" rel="stylesheet" type="text/css">-->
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
	<script>
		function problema(msg){
						swal({
						title: 'Talentos Humanos', 
						text: msg, 
						type: 'success'}).then((result) => {
							if(result.value){
								location.replace('Mostrarrh.php');
							}
						})
		}
		</script>
<?php
session_start();
require('db.php');
print_r($_GET);
echo "</br>";
//print_r($_POST);
$msg = " ";
function data($data){
    return date("d/m/Y", strtotime($data));
}
$solc13 = 0;
if(isset($_POST['feiras']) and $_POST['ferias'] == "com 13"){
	$solc13 = 1;
}
$abonopec = 0;
if(isset($_POST['abono']) and $_POST['abono'] == "com abono"){
	$abonopec = 1;
}
if($solc13 == 1){
	$decm = "Desejo receber meu 13º, junto com as férias.</br>";
}else{
	$decm = "Não desejo receber meu 13º, junto com as férias.</br>";
}
if($abonopec == 1){
	$decm = $decm . "</br> Desejo meu abono pecuniario de 10 dias.";
}else{
	$decm = $decm . "</br> Não desejo meu abono pecuniario.";
}
if(isset($_POST['msg'])){
		$_SESSION['msg'] = $_POST['msg'] . "</br>" .$decm;
}
if(isset($_GET['aprov']) and $_GET['aprov'] == ""){
	$arr = explode(",", $_GET['aprov']);
	//print_r($arr);
	echo "</br>";
	$data1 = explode("/",$arr[0]);
	$dataini = (date("Y-m-d", gmmktime(0,0,0,$data1[1],$data1[0],$data1[2])));
	$data2 = explode("/", $arr[1]);
	$datafin = (date("Y-m-d", gmmktime(0,0,0,$data2[1],$data2[0],$data2[2])));
//var_dump(strtotime($dataini) > strtotime(date('Y-m-d', strtotime('-1 day'))));
	if(strtotime($dataini) < strtotime(date('Y-m-d', strtotime('-1 day')))){
		echo "	<script>
					problema('Data inválida');
				</script>";
	}	
}
	

if(isset($_GET['id']) and isset($_GET['status'])){
	$status = $_GET['status'];
	//echo $status . "==" . $_GET['status'];
	if($status == "Aprovado"){
		$sql = "UPDATE `ferias_rh` SET `data_inc` = '$dataini', `data_fim` = '$datafin', `status` = 'Aprovado' WHERE `ferias_rh`.`id_fer` = " . $_GET['id'];
		$msg = "Férias aprovada com sucesso";
	}elseif($status == "Reprovado"){
		$sql = "UPDATE `ferias_rh` SET `data_inc` = '$dataini', `data_fim` = '$datafin', `status` = 'Reprovado' WHERE `id_fer` =" . $_GET['id'];
		$msg = "Férias rejeitada";
	}
}
//echo "</br>" . $sql;
$result = dbgeral($sql);
if ($result > 0) {
	echo "<script>
	function problema(){
    				swal({
					title: 'Talentos Humanos', 
					text: '$msg', 
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('rh.php?rh=fer');
						}
					})
	}
	problema();
	</script>";
	/*echo "<script type='text/javascript'>alert('" . $msg . "');";
	echo "javascript:window.location='home.php';</script>";
	header("Location: home.php");*/
		exit();
}else{
	echo "<script>
	//function problema(){
    				swal({
					title: 'Talentos Humanos', 
					text: '$msg', 
					type: 'error'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
	}
	problema();
	</script>";
	//echo "<script type='text/javascript'>alert('Solicitação não enviada');";
	//echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}
?>