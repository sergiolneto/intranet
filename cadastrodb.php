<!doctype html>
<html>
<head>
<meta charset="utf-8">	
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
<?php
session_start();
require("db.php");
	$result = dbgeral("SELECT `id` FROM `login_intra`");
	while($row = $result->fetch_assoc()){
		$id = $row['id'];
	}
	//print_r($row);
	$id = $id + 1;
	//echo $id;
$sql = 0;
if(isset($_POST['username'])){
	$sql = "INSERT INTO `login_intra` (`id`, `userName`, `password`, `realName`, `id_Unidade`, `id_perm`, `ativo`) VALUES (" . $id . ", '" . $_POST['username'] . "', '" . $_POST['senha'] . "', '" . $_POST['log_name'] . "', " . $_POST['unidade'] . ", " . $_POST['permissao'] . ", 1) ";
}
	//echo "</br>" . $sql;
$result = dbgeral($sql);
//print_r($result);
?>


<?php
//var_dump($result > 0);
if ($result > 0) {
	echo "<script>
	function problema(){
    				swal({
					title: 'Cadastro', 
					text: 'Cadastrado com sucesso!', 
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('cadastro.php');
						}
					})
	}
	problema();
	</script>";
	//echo "<script type='text/javascript'>alert('Login cadastrado com sucesso');";
	//echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}else{
	echo "<script>
	function problema(){
    				swal({
					title: 'Cadastro', 
					text: 'Cadastrado não efetuado!', 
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