<?php
session_start();
require("db.php");
function data($data){
    return date("d/m/Y", strtotime($data));
}
//print_r($result);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Diretoria</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
<style>
ul.a {
  list-style-type: upper-roman;
}
table, th, td {
  border: 1px solid black;
}
</style>
</head>
<body>
<p>Próximas Férias:</p>
	<?php
	$result = dbgeral("SELECT * FROM `ferias_rh`, `login_intra`, `unidades`,`perm_intra` WHERE `unidades`.`id` = `login_intra`.`id_Unidade` AND `perm_intra`.`id_perm` = `login_intra`.`id_perm` AND `login_intra`.`id` = `ferias_rh`.`id_colab` AND `ferias_rh`.`data_inc` > CURRENT_DATE");
	while($row = $result->fetch_assoc()) {
		echo("<li>" . $row['realName'] . "- Data inicial: "
			 . data($row['data_inc']) . "- Unidade:" . $row['Unidade'] . "- Setor: " . $row['setor'] . "</li>");
	}
	?>
	
<p>Chamados em aberto:</p>
	<?php
	$res = dbgeral("SELECT * FROM `chamados_ti` WHERE `status` NOT LIKE 'Concluido'");
	while($row = $res->fetch_assoc()) {
		//var_dump(strtotime($row['data_inc']) < strtotime(date('Y-m-d')));
		//echo "</br> " . strtotime($row['data_inc']) . " < " . strtotime(date('Y-m-d'));

		echo("<li>" . $row['cliente'] . "- Data Abertura: "
			 . data($row['data_abertura']) . "- Status:" . $row['status'] . "- Setor: " . $row['setor'] . "</li>");
	}
	?>
<ul class="a">
</ul>

<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>