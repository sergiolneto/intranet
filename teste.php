<?php 
session_start();
require_once("db.php");
$msg = "Teste"; 
	$login = 'sneto';


?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>INTRANET ISO</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
<script src="sweetalert2.min.js"></script>
<link rel="stylesheet" href="sweetalert2.min.css">
<style type="text/css">
.header {
  height: 50px;
}

.body {
  position: absolute;
  top: 50px;
  right: 0;
  bottom: 0;
  left: 0;
  
  display: flex;
}

.sidebar {
  width: 140px;
}

.main {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.content {
  flex: 1;
  
  display: flex;
}

.column {
  padding: 20px;
  border-right: 1px solid #999;
}

.column > div {
  background: red;
}
.page-header {
  padding: 6px 20px;
  background: #004141;
  color: #fff;
  font-size: .8em;
}
.header {
  text-align: center;
  color: #fff;
  background: #444;
}

.sidebar {
  background: #666;
  padding: 4px 20px;
  color: #fff;
}
.main {
  flex: 1;
  display: flex;
  flex-direction: column;
}
</style>
<script type="text/JavaScript">
function dbjs(){
	var sql = <?php 
		$result = dbgeral("SELECT password FROM `login_intra`  WHERE `UserName` = 'sneto'");
		if ($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				$sql = $row['password'];
			}
		}
		echo($sql);
		?>;
	document.getElementById("demo").innerHTML = "oi";
	if(sql == 4321){
		
		//swal('senha','','success');
	}
}

function teste() {
	swal('','','info');
}
function inativo(){
				swal.fire({
					title: "Insira sua senha:",
					input: 'password',
					inputPlaceholder: 'dige sua senha',
					type: 'warning',
					inputAttributes: {
    					autocapitalize: 'off'
  					},
					allowOutsideClick: false,
  					showCancelButton: true,
					confirmButtonText: 'OK',
					cancelButtonText: 'Cancelar'
				}).then((result)=> {
					if(result.value){
						
						var sql = <?php 
						$result = dbgeral("SELECT password FROM `login_intra`  WHERE `UserName` = 'gsilva'");
						if ($result->num_rows > 0) {
							while($row = $result->fetch_assoc()) {
								$sql = $row['password'];
								//echo("alert(". $sql .")");
							}
						}
						echo($sql);
						?>;
						if(result.value == sql){
							swal('','','success');
						}else{
							swal('','','error');
						}
					}else{
						swal({
							title: 'Tempo de invatividade',
							text: 'Você esta sendo deslogado!',
							allowEscapeKey: false,
							allowOutsideClick: false,
							showCancelButton: false,
							confirmButtonText: 'OK',
						}).then((result) => {
						if(result.value){
							location.replace('logout.php');
						}
					});
					}
				});
	}
</script>
</head>
<body>
<div id="dialogoverlay"></div>
<div id="dialogbox">
  <div>
    <div id="dialogboxhead"></div>
    <div id="dialogboxbody"></div>
    <div id="dialogboxfoot"></div>
  </div>
</div>
<button class="button" onclick="inativo()">Problema</button>
<button class="button" onClick="teste()">Teste</button>
<button class="button" onClick="dbjs()">banco</button>
	<p id="demo"></p>
<!--
<div class='body'>
	<div class="sidebar"></div>
	<div class="main">
	<div class='page-header'>
	<H1>SELECIONE AS OPÇÕES DESEJADAS</H1></div>
	
	<div class='content'>
	<div class="column">
	<form id="esc" name="esc" method="post" action="fin_db.php">
		<input type="checkbox" id="sulfite" name="sulfite">
			<label for="sulfite"> Folha Sulite</label><br>
		<input type="checkbox" id="caneta" name="caneta">
			<label for="caneta"> Canetas Esferografica</label><br>
		<input type="checkbox" id="piloto" name="piloto">
			<label for="piloto"> Caneta Piloto</label><br>
		<input type="checkbox" id="grampeador" name="grampeador">
			<label for="grampeador"> Grampeador</label><br>
		<input type="checkbox" id="grampo" name="grampo">
			<label for="grampo"> Grampo para Grampeador</label><br>
		<input type="checkbox" id="clips" name="clips">
			<label for="clips"> Clips</label><br>
		<input type="checkbox" id="elastico" name="elastico">
			<label for="elastico"> Elastico</label><br>
		<input type="submit" class="button" value="Enviar" onClick="clicked()">
		<input type="button" class="button" value="Voltar" onClick="voltar()">
	</form>
	</div>
	</div>
	</div>
	</div>
-->
</body>
</html>