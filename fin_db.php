<?php
session_start();
require("db.php");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sem título</title>
</head>
<body>
	<?php
	echo("<br>");
	//print_r($_POST);
	$res = dbgeral("SELECT * FROM `itens_fin`");
	//echo($res->num_rows);
	$j = 0;
	while($row = $res->fetch_assoc()){
		$arr1[$j] = $row['item'];
		
		$j += 1;
	}
	$i = 0;
	foreach($_POST as $key => $value){
		$arr[$i] = $key;
		echo($key . " = " . $arr1[$i] . "</br>");
		$i += 1;
		}	
	?>
</body>
</html>