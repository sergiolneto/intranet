<!DOCTYPE html>
<html>
<head>
	<title>INTRANET ISO</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="ISOIntra.css" rel="stylesheet" type="text/css"> 
	<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
	<link rel="manifest" href="img/site.webmanifest">
	<link rel="mask-icon" href="img/safari-pinned-tab.svg" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="theme-color" content="#ffffff">
	<link href="sweetalert2.min.css" rel="stylesheet"/>
	<script src="jquery.min.js"></script>
	<script src="sweetalert2.min.js"></script>
</head>
<?php
session_start();
date_default_timezone_set("America/Sao_Paulo");
require("db.php");
//print_r(($_COOKIE));
//var_dump(isset($_SESSION['nome']));
if(isset($_SESSION['nome'])){
	$nome = $_SESSION['nome'];
	$login = $_SESSION['login'];
}else{
	$nome = "Teste";
}
if(isset($_SESSION['perm'])){
	$perm = $_SESSION['perm'];
}else{
	$perm = 0;
}
$registro = $_SESSION['registro'];
$limite = $_SESSION['limite'];
if($registro){
 $segundos = time()- $registro;
}
if($segundos>$limite){
 echo '<script>
    window.onload = function(){ inativo(); };
    </script>';
}
else{
 $_SESSION['registro'] = time();
}
	$query = "SELECT password FROM `login_intra`  WHERE `realName` = '" . $nome . "'";
		//echo $query;
?>
<script type="application/javascript">
function inativo(){
	swal.fire({
		title: "Insira sua senha:",
		input: 'password',
		inputPlaceholder: 'digite sua senha',
		type: 'warning',
		inputAttributes: {
			autocapitalize: 'off'
		},
		allowOutsideClick: false,
		showCancelButton: true,
		confirmButtonText: 'OK',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if(result.value){
			var sql = <?php 
			$result = dbgeral($query);
			if ($result->num_rows > 0) {
				while($row = $result->fetch_assoc()) {
					$sql = $row['password'];
				}
			}
			$_SESSION['registro'] = time();
			echo json_encode($sql);
			?>;
			if(sql == result.value){
				swal('Liberado','Continue as atividades','success');
			}else{
				swal('Senha incorreta','logue novamente','error').then((result) =>{
					if(result.value){
						location.replace("logout.php");
					}
				})
				
			}
		}else{
			swal('','','error');
		}
	})
}
function voltar(){
		window.location='home.php';
}
</script>
<body>
<div id="header"><center><h2>Abertura de chamados</h2></center></div>
</br>
<center>
<form action="cham_db.php" method="POST">
  <select name="topicos" id="topicos" class="select">
	<option value="" selected disabled hidden>Selecione</option>
    <option value="Easy Work">Easy Work</option>
    <option value="Easy Print">Easy Print</option>
	<option value="Easy Ceph">Easy Ceph</option>
    <option value="Monitor">Monitor</option>
    <option value="Mouse">Mouse</option>
	<option value="Teclado">Teclado</option>
	<option value="Impressora">Impressora</option>
	<option value="RX">RX</option>
	<option value="Outros">Outros</option>
  </select>
	</br>
	<select id='e_work' name="ew" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Licenca">Licença</option>
    	<option value="Travando">Travando</option>
    	<option value="Lentidao">Lentidão</option>
		<option value="Não armazena fichas">Não armazenas fichas</option>
		<option value="Outros">Outros</option>
	</select>
	<select id='e_print' name="ep" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Licença">Licença</option>
    	<option value="Travando">Travando</option>
    	<option value="Lentidao">Lentidão</option>
    	<option value="Não salva no banco">Não salva no banco</option>
		<option value="Trocar Impressora">Trocar Impressora</option>
		<option value="Outros">Outros</option>
	</select>

	<select id='e_ceph' name="ec" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Licenca">Licença</option>
    	<option value="Travando">Travando</option>
    	<option value="Lentidao">Lentidão</option>
		<option value="Outros">Outros</option>
	</select>

	<select id='monitor' name="monitor" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Piscando">Piscando</option>
    	<option value="Não Funciona">Não Funciona</option>
    	<option value="Mudando Cor">Mudando Cor</option>
		<option value="Outros">Outros</option>
	</select>

	<select id='mouse' name="mouse" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Quebrado">Quebrado</option>
    	<option value="Cabo Curto">Cabo Curto</option>
    	<option value="Mal Contato">Mal Contato</option>
		<option value="Outros">Outros</option>
	</select>

	<select id='teclado' name="teclado" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Quebrado">Quebrado</option>
    	<option value="Cabo Curto">Cabo Curto</option>
    	<option value="Mal Contato">Mal Contato</option>
		<option value="Outros">Outros</option>
	</select>

	<select id='impressora' name="impressora" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Não Imprime">Não Imprime</option>
    	<option value="Tavando">Travando</option>
    	<option value="Folha em branco">Folha em branco</option>
		<option value="Outros">Outros</option>
	</select>

	<select id='rx' name="rx" style='display:none' class="select">>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Digitando paciente">Digitando paciente</option>
    	<option value="Tavando">Travando</option>
		<option value="Problemas Software">Problemas Software</option>
		<option value="Outros">Outros</option>
	</select>
	<br>
	<textarea id='outros' name="descham" style="display:block" placeholder="Descreva o problema aqui..."></textarea>
  <br><br>
  <input type="submit" name="Enviar" value="Enviar" class="button">
  <input type="button" onClick="voltar()" value="Voltar" class="button">
</form>

</center>
<script type="text/javascript">
let chamados = document.getElementById("topicos");
const value_elem_id = { 
	'Easy Work':'e_work',
/// ^ value   :  ^ id do select
	'Easy Print':'e_print', 
	'Easy Ceph':'e_ceph',
	'Monitor':'monitor',
	'Mouse':'mouse',
	'Teclado':'teclado',
	'Impressora':'impressora',
	'RX':'rx',
	'outros':'outros'
};

/// ; Define o evento onchange no select#
chamados.onchange = function(){
    /// ; this aqui dentro é o select#
    let valor = this.value;                     /// ; <- valor selecionado
    let selects = Array.from(                   /// ; <- transforma o resultado em array
      document.getElementsByTagName('select')   /// ; <- pega todos os selects 
    );
    
    selects.forEach(function(el){
        if(el.id != 'topicos')  /// ; <- se o select não for o de estado display=none
            el.style.display='none';
        if(el.id == value_elem_id[valor] )  /// ; <- se o select é o principal display=block;
            el.style.display='block';
            
    });
	/// document.getElementById( value_elem_id[valor] ).style.display='block';
    /// ; outra forma de dar display block
}
</script>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>