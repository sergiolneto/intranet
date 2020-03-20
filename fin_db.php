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
//print_r($_GET);
	//var_dump($_GET['fin'] == "rep");
	if(isset($_POST)){
	foreach($_POST as $key => $value){
		
		if(is_int($key)){
			$qtd =  $value;
			$sql = "INSERT INTO `pedidos_fin` 
			(`id`, `id_item`, `quantidade`, `id_unidade`, `data_solicitacao`, `status`) 
			VALUES (NULL, '$itens', '$qtd','" . $_SESSION['uni'] . "', '" . date("Y-m-d") . "', 'Pendente')";
			//echo("</br>qtd = $qtd  itens = $itens");
			$result = dbgeral($sql);
		}else{
			$sql = "SELECT * FROM `itens_fin` WHERE item LIKE '" . $key . "'";
			$res = dbgeral($sql);
			while($row = $res->fetch_assoc()){
				$itens = $row['id'];
			}
			}
	}
	
		if(!empty($itens)){
			$sql = "INSERT INTO `pedidos_fin` 
			(`id`, `id_item`, `quantidade`, `id_unidade`, `data_solicitacao`, `status`) 
			VALUES (NULL, '$itens', '$qtd','" . $_SESSION['uni'] . "', '" . date("Y-m-d") . "', 'Pendente')";
			//echo $sql;
		}else{
			$sql = "";
		}
	}
	if(isset($_GET) and $_GET['fin'] != 0){
		//print_r($_GET);
		$query = "UPDATE `pedidos_fin` SET `quantidade` = " . $_GET['fin'] . "  WHERE `pedidos_fin`.`id` =" . $_GET['id'];
		$result = dbgeral($query);
		//echo("</br>$query");
	}
	if(isset($_GET) and $_GET['fin'] == "rep"){
		$query = "UPDATE `pedidos_fin` SET `status` = 'Reprovado' WHERE `pedidos_fin`.`id` =" . $_GET['id'];
		//echo("</br>$query");
		$result = dbgeral($query);
	}
	if(isset($_GET) and $_GET['aprov'] > 0){
		$query = "UPDATE `pedidos_fin` SET `status` = 'Aprovado' WHERE `pedidos_fin`.`id` = " . $_GET['aprov'];
		//echo $query;
		$result = dbgeral($query);
	}
	if(isset($result) && $result > 0){
		echo "<script>
				function funciona(){
    				swal({
					title: 'Solicitação', 
					text: 'Enviada com sucesso',
					allowEscapeKey: false,
					allowOutsideClick: false,
					allowEnterKey: true,
					type: 'success'}).then((result) => {
						if(result.value){
							location.replace('financeiro.php?fin=aprov');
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
					allowEscapeKey: false,
					allowOutsideClick: false,
					allowEnterKey: true,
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


	?>
</body>
</html>