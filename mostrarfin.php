<?php
require("db.php");
function data($data){
    return date("d/m/Y", strtotime($data));
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Financeiro</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
	<link rel="manifest" href="img/site.webmanifest">
	<link rel="mask-icon" href="img/safari-pinned-tab.svg" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="theme-color" content="#ffffff">
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body>
	<div id="header"></div>
	<table>
			<tr>
				<th>ID</th>
				<th>QUANTIDADE DE ITENS</th>
				<th>UNIDADE</th>
				<th>Data</th>
				<th>STATUS</th>
				<th>AÇÃO</th>
			</tr>
	<?php
		$result = dbgeral("SELECT id_itens FROM `pedidos_fin`");
		if(isset($result)){
			while($row = $result->fetch_assoc()){
				$itens = $row['id_itens'];
				$arr = explode(",", $itens);
				//print_r($arr);
			}
		}
		foreach($arr as $key => $value){
			
			//echo("arr = " . $arr);
			/*echo("</br> key= " . $key);
			echo("</br> value= " . $value);*/
		}
	?>
	</table>
</body>
</html>