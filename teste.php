<?php 
session_start();
require_once("db.php");
$msg = "Teste"; 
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

 	function teste() {
		Swal.fire({
		  icon: 'warning',
		  title: 'Oops...',
		  text: 'Something went wrong!',
			type: 'success',
		  footer: '<a href>Why do I have this issue?</a>'
		})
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
		<button class="button" onclick="teste()">Custom Modificado</button>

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
</body>
</html>