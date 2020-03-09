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
	<script>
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
	problema();
	</script>
	<?php
	$i = 0;
	//print_r($_POST);
		echo(".</br>");
	foreach($_POST as $key => $value){
		$sql = "SELECT * FROM `itens_fin` WHERE item LIKE '" . $key . "'";
		$res = dbgeral($sql);
		while($row = $res->fetch_assoc()){
			//echo($row['item'] . " = ");
			//echo($row['id'] . "=" . $key . "</br>");
		}
		}
	?>
</body>
</html>