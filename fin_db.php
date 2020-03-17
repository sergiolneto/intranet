<?php
session_start();
require("db.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
</head>
<body>
	<script type="application/javascript">
	function problema(){
    				swal({
					title: 'Atenção', 
					text: 'Em desenvolvimento!', 
					type: 'warning'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
	}
	//problema();
	</script>  
	<?php
	$i = 0;
	$itens = "";
	//print_r($_SESSION);
		//echo("</br>");
	foreach($_POST as $key => $value){
		$sql = "SELECT * FROM `itens_fin` WHERE item LIKE '" . $key . "'";
		$res = dbgeral($sql);
		while($row = $res->fetch_assoc()){
			$itens = $row['id'] . "," . $itens;
		}
	}
	$sql = "select * from pedidos_fin where id_unidade = " . $_SESSION['uni'];
	//echo("</br>" . $sql . "</br>");
	$result = dbgeral($sql);
	if (isset($result) and $result->num_rows != 0) {
	    while($row = $result->fetch_assoc()) {
			//echo($row['data_solicitacao'] . " " . date("Y-m-d") . $_SESSION['uni'] . " == " . $row['id_unidade']);
			//echo($row['id_itens'] . "</br>");
			$itens = $itens . $row['id_itens'];
			if($row['data_solicitacao'] == date("Y-m-d") and $_SESSION['uni'] == $row['id_unidade']){
				$ress = dbgeral("UPDATE `pedidos_fin` SET `id_itens` = '$itens' WHERE `pedidos_fin`.`id` =" . $row['id']);
				//break;
			}
			//print_r($ress);
		if(isset($ress) and $ress > 0){
		echo "<script>
				function funciona(){
    				swal({
					title: 'Solicitação', 
					text: 'Enviada com sucesso', 
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
				};
				funciona();
				</script>";
		exit();
	}else{
		echo "<script>
				function funciona(){
    				swal({
					title: 'Solicitação', 
					text: 'Não enviada', 
					type: 'error'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
				};
				funciona();
				</script>";
		exit();
	}
			//print_r($row);
			//echo "</br>";
		}
	}else{
		//echo"oi";
		if(!empty($itens)){
			$sql = "INSERT INTO `pedidos_fin` (`id`, `id_itens`, `id_unidade`, `data_solicitacao`) VALUES (NULL, '$itens', '" . $_SESSION['uni'] . "', '" . date("Y-m-d") . "')";
		}else{
			$sql = "";
		}
	$result = dbgeral($sql);
	if($result > 0){
		echo "<script>
				function funciona(){
    				swal({
					title: 'Solicitação', 
					text: 'Enviada com sucesso', 
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
				};
	
				funciona();
				</script>";
		exit();
	}else{
		echo "<script>
				function funciona(){
    				swal({
					title: 'Solicitação', 
					text: 'Não enviada', 
					type: 'error'}).then((result) => {
						if(result.value){
							location.replace('home.php');
						}
					})
				};
	
				funciona();
				</script>";
		exit();
	}
	}

	?>
</body>
</html>