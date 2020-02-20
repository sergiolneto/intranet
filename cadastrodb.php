<?php
session_start();
require("db.php");
//print_r($_POST);
/*foreach($_POST as $x => $val) {
  echo "$x = $val<br>";
}
//$result = dbgeral($sql);*/
$sql = 0;
if(isset($_POST['username'])){
	$sql = "INSERT INTO `login_intra` (`id`, `userName`, `password`, `realName`, `id_Unidade`, `id_perm`) VALUES (NULL, '" . $_POST['username'] . "', '" . $_POST['senha'] . "', '" . $_POST['log_name'] . "', " . $_POST['unidade'] . ", " . $_POST['permissao'] . ") ";
}
$result = dbgeral($sql);
/*echo($result . "</br>");
echo $sql;*/

if ($result > 0) {
	echo "<script type='text/javascript'>alert('Login cadastrado com sucesso');";
	echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}else{
	echo "<script type='text/javascript'>alert('Solicitação não enviada');";
	echo "javascript:window.location='home.php';</script>";
	//header("Location: home.php");
		exit();
}
?>