<?php
session_start();
date_default_timezone_set("America/Sao_Paulo");
require("db.php");
//print_r($_SESSION);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Financeiro</title>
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
	<style type="text/css">
.body {
  position: absolute;
  top: 50px;
  right: 0;
  bottom: 0;
  left: 0;
  
  display: flex;
}
.column {
  padding: 20px;
  border-right: 0px solid #999;
  font-size: 20px;
}
.content {
  flex: 1;
  
  display: flex;
}		
.page-header {
  padding: 6px 20px;
	  font-weight: bold;
}	
.main {
  flex: 1;
  display: flex;
  flex-direction: column;
}
label{
	background: rgba(255, 255, 255, 0.5);
	/*background: rgba(3, 7, 139, 0.5);*/
}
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
<script>
function voltar(){
	window.location='home.php';
}
function clicked(id){
	Swal.fire({
		title: "Solicitação",
		text: "Deseja enviar?",
		type: "question",
		allowEscapeKey: false,
		allowOutsideClick: false,
		allowEnterKey: true,
		showCancelButton: true,
		confirmButtonColor: '#28B463',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Enviar',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if(result.value){
			document.getElementById(id).submit();
		}else{
			swal('Solicitação','cancelada','error');
		}
	})
	};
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
function detalhes(id, desc, clie){
				var detalhes = "Detalhes: " + desc + " Aberto por: " + clie;
				swal({
					title: 'Descrição',
					text: detalhes,
					type: 'info',
					showCancelButton: false,
					confirmButtonColor: '#28B463',
					confirmButtonText: 'OK'
				})
				//
				//alert(detalhes);
			}
</script>
<body>	
	
<div id="header">
<?php 
	//print_r($_GET);
$registro = $_SESSION['registro'];
$limite = $_SESSION['limite'];
$nome = $_SESSION['nome'];	
if($registro){
	//echo (time() - $registro);
 $segundos = time()- $registro;
}
	//echo $segundos;
if($segundos>$limite){
 echo '<script>
    window.onload = function(){ inativo(); };
    </script>';
}
else{
 $_SESSION['registro'] = time();
}
	$query = "SELECT password FROM `login_intra`  WHERE `realName` = '" . $nome . "'";
	if(isset($_GET['fin']) && $_GET['fin'] != ""){
        switch($_GET['fin']){
            case 'esc': 
                echo("<h2>MATERIAIS PARA ESCRITÓRIO</h2>");	
				$esc = $_GET['fin'];
                break;
			case 'lim':
				echo("<h2>MATERIAIS DE LIMPEZA</h2>");
				$lim = $_GET['fin'];
				break;
			case 'gra':
				echo("<H2>MATERIAS DA GRÁFICA</h2>");
				$gra  = $_GET['fin'];
				break;
			case 'past':
				echo("<H2>PASTAS E CAIXAS</H2>");
				$past = $_GET['fin'];
				break;
			case 'ree':
				echo("<H2>Reembolso Paciente</H2>");
				$ree = $_GET['fin'];
				break;
			case 'dental':
				echo("<h2>Materias Dental</h2>");
				$dental = $_GET['fin'];
				break;
			case 'aprov':
				echo("<h2>Aprovações</h2>");
				$aprov = $_GET['fin'];
				break;
		}
		
	}
	echo("<div class='body'>
		<div class='main'>
		<div class='page-header'>");
	if(isset($esc)){
	?>	
	SELECIONE AS OPÇÕES DESEJADAS</div>
	<div class='content'>
	<div class="column">
	<form id="esc" name="esc" method="post" action="fin_db.php">
		<input type="checkbox" id="ffoto" name="Folha de foto">
			<label for="ffoto">Folha de foto</label><br>
		<input type="checkbox" id="fvegetal" name="Folha vegetal">
			<label for"fvegetal">Folha vegetal</label><br>
		<input type="checkbox" id="cmtext" name"Caneta marca texto">
			<label for="cmtext">Caneta marca texto</label><br>
		<input type="checkbox" id="etqm" name="Etiqueta Impressora Matricial">
			<label for="etqm">Etiqueta Impressora Matricial</label><br>
		<input type="checkbox" id="Regua" name="Regua">
			<label for="Regua">Regua</label><br>
		<input type="checkbox" id="Extrator" name="Extrator">
			<label for="Extrator">Extrator</label><br>
		<input type="checkbox" id="Durex" name="Durex Grande">
			<label for="Durex">Durex Grande</label><br>
		<input type="checkbox" id="crepe" name="Fita crepe">
			<label for="crepe">Fita crepe</label><br>
		<input type="checkbox" id="senha" name="Rolo de senha">
			<label for="senha">Rolo de senha</label><br>
		<input type="checkbox" id="Tesoura" name="Tesoura">
			<label for="Tesoura">Tesoura</label><br>
		<input type="checkbox" id="csenha" name="Controle Senha">
			<label for="csenha">Controle Senha</label><br>
		</div>
		<div class="column">
		<input type="checkbox" id="cd" name="Torre de cd">
			<label for="cd">Torre de cd</label><br>
		<input type="checkbox" id="Lapis" name="Lapis">
			<label for="Lapis">Lapis</label><br>
		<input type="checkbox" id="etqcd" name="Etiqueta para CD">
			<label for="etqcd">Etiqueta para CD</label><br>
		<input type="checkbox" id="Toner" name="Toner">
			<label for="Toner">Toner</label><br>
		<input type="checkbox" id="sulfite" name="Folha Sulfite">
			<label for="sulfite"> Folha Sulfite</label><br>
		<input type="checkbox" id="caneta" name="Caneta Azul">
			<label for="caneta"> Caneta Azul</label><br>
		<input type="checkbox" id="piloto" name="Caneta Marca Texto">
			<label for="piloto"> Caneta Marca Texto</label><br>
		<input type="checkbox" id="grampeador" name="grampeador">
			<label for="grampeador"> Grampeador</label><br>
		<input type="checkbox" id="grampo" name="grampo">
			<label for="grampo"> Grampo para Grampeador</label><br>
		<input type="checkbox" id="clips" name="Clips pequeno">
			<label for="clips"> Clips Pequeno</label><br>
		<input type="checkbox" id="elastico" name="elastico">
			<label for="elastico"> Elastico</label><br>
		<input type="button" id="esc" class="button" value="Enviar" onClick="clicked(this.id)">
		<input type="button" class="button" value="Voltar" onClick="voltar()">
	</form>
			</div>
	<?php 
	} 
	if(isset($lim)){	
	?>
	SELECIONE AS OPÇÕES DESEJADAS</div>
	<div class='content'>
	<div class="column">
		<form id="lim" name="lim" method="post" action="fin_db.php">
			<input type="checkbox" id="sanitaria" name="agua sanitaria">
			<label for="sanitaria"> Água Sanitária</label><br>
			<input type="checkbox" id="liquido" name="sabonete liquido">
			<label for="liquido"> Sabonete Liquido</label><br>
			<input type="checkbox" id="gel" name="alcool em gel (5 litros)">
			<label for="gel"> Alcool em gel (5 litros)</label><br>
			<input type="checkbox" id="slp1" name="Saco de lixo preto (60 litros)">
			<label for="slp1">Saco de lixo preto (60 litros)</label></br>
			<input type="checkbox" id="slp2" name="Saco de lixo preto (110 litros)">
			<label for="slp2">Saco de lixo preto (110 litros)</label></br>
			<input type="checkbox" id="slb1" name="Saco de lixo branco (50 litros)">
			<label for="slb1">Saco de lixo branco (50 litros)</label></br>
			<input type="checkbox" id="slb2" name="Saco de lixo branco (100 litros)">
			<label for="slb2">Saco de lixo branco (100 litros)</label></br>
			<input type="checkbox" id="phig" name="Papel higiênico (8 rolos)">
			<label for="phig">Papel higiênico (8 rolos)</label></br>
			<input type="checkbox" id="desin" name="Desinfetante (5 litros)">
			<label for="desin">Desinfetante (5 litros)</label></br>
			<input type="checkbox" id="deter5" name="Detergente (5 litros)">
			<label for="deter5">Detergente (5 litros)</label></br>
			<input type="checkbox" id="papelt" name="Papel toalha">
			<label for="papelt">Papel toalha</label></br>
			<input type="checkbox" id="alc90" name="Alcool 90">
			<label for="alc90">Alcool 90</label></br>
			<input type="checkbox" id="veja" name="veja">
			<label for="veja">Veja</label></br>
			<input type="checkbox" id="liso5" name="Lisoform (5 litros)">
			<label for="liso5">Lisoform (5 litros)</label></br>
			<input type="checkbox" id="lvbor" name="Luva de borracha">
			<label for="lvbor">Luva de borracha</label></br>
			<input type="checkbox" id="batalc" name="Bom ar (aroma talco)">
			<label for="batalc">Bom ar (aroma talco)</label></br>
			</div>
		<div class="column">
			<input type="checkbox" id="pcazul" name="Pano de chão (azul quadriculado)">
			<label for="pcazul">Pano de chão (azul quadriculado)</label></br>
			<input type="checkbox" id="scoco" name="Sabão de coco (5 litros)">
			<label for="scoco">Sabão de coco (5 litros)</label></br>
			<input type="checkbox" id="sapol" name="Sapolio">
			<label for="sapol">Sapólio</label></br>
			<input type="checkbox" id="esppac" name="Esponja (pacote)">
			<label for="esppac">Esponja (pacote)</label></br>
			<input type="checkbox" id="sabs" name="Saquinho para absorvente">
			<label for="sabs">Saquinho para absorvente</label></br>
			<input type="checkbox" id="cdesc" name="Copo descartável">
			<label for="cdesc">Copo descartável</label></br>
			<input type="checkbox" id="vass" name="Vassoura">
			<label for="vass">Vassoura</label></br>
			<input type="checkbox" id="acuc" name="acucar">
			<label for="acuc">Açucar</label></br>
			<input type="checkbox" id="cafe" name="cafe">
			<label for="cafe">Café</label></br>
			<input type="checkbox" id="ppban" name="Pedra sanitária">
			<label for="ppban">Pedra sanitária</label></br>
			<input type="checkbox" id="sablq5" name="Sabonete liquido (5 litros)">
			<label for="sablq5">Sabonete liquido (5 litros)</label></br>
			<input type="checkbox" id="spo" name="sabao em po">
			<label for="spo">Sabão em pó</label></br>
			<input type="checkbox" id="rodo" name="rodo">
			<label for="rodo">Rodo</label></br>
			<input type="checkbox" id="plpq" name="Pano de limpeza pequeno">
			<label for="plpq">Pano de limpeza pequeno</label></br>
			<input type="checkbox" id="lumov" name="lustra moveis">
			<label for="lumov">Lustra móveis</label></br>
		</div>
		<center>
			<input type="button" id="lim" class="button" value="Enviar" onClick="clicked(this.id)">
			<input type="button" class="button" value="Voltar" onClick="voltar()">
			</form>
		</center>
	<?php 
	}
	if(isset($gra)){	
	?>
	SELECIONE AS OPÇÕES DESEJADAS</div>
	<div class='content'>
	<div class="column">
		<form id="gra" name="gra" method="post" action="fin_db.php">
			<input type="checkbox" id="sacolinha" name="sacolinha">
			<label for="sacolinha">Sacolinha</label></br>
			<input type="checkbox" id="saqpan" name="Saquinho panoramica">
			<label for="saqpan">Saquinho panoramica</label></br>
			<input type="checkbox" id="req" name="Folder">
			<label for="Folder">Folder</label></br>
			<input type="checkbox" id="saqper" name="Saquinho periapical">
			<label for="saqper">Saquinho periapical</label></br>
			<input type="checkbox" id="fdoc" name="Folhas Iso de documentação">
			<label for="fdoc">Folhas Iso de documentação</label></br>
			<input type="checkbox" id="past" name="Pasta de documentação">
			<label for="past">Pasta de documentação</label></br>
			<input type="checkbox" id="cxd" name="Caixinha de modelo dupla">
			<label for="cxd">Caixinha de modelo dupla</label></br>
		<center>
			<input type="button" id="gra" class="button" value="Enviar" onClick="clicked(this.id)">
			<input type="button" class="button" value="Voltar" onClick="voltar()">
			</form>
		</center>
		</form>
	</div>
	<?php 
	} 
	if(isset($past)){	
	?>
	SELECIONE AS OPÇÕES DESEJADAS</div>
	<div class='content'>
		<form id="past" name="past" method="post" action="fin_db.php">
			<input type="checkbox" id="past" name="past">
			<label for="past">Pastas</label></br>
			<input type="checkbox" id="caixa1" name="caixa1">
			<label for="caixa1">Caixa Simples</label></br>
			<input type="checkbox" id="caixa2" name="caixa2">
			<label for="caixa2">Caixa Dupla</label></br>
			<input type="button" id="past" class="button" value="Enviar" onClick="clicked(this.id)">
			<input type="button" class="button" value="Voltar" onClick="voltar()">
		</form>
	<?php 
	}
	if(isset($dental)){
	?>
	SELECIONE AS OPÇÕES DESEJADAS</div>
	<div class='content'>
<div class="column">
<form id="dental" name="dental" method="post" action="fin_db.php">
	<input type="checkbox" id="Alginato" name="Alginato">
	<label for="Alginato">Alginato</label></br>
	<input type="checkbox" id="pcirur" name="Papel Grau Cirurgico">
	<label for="pcirur">Papel Grau Cirurgico</label></br>
	<input type="checkbox" id="cverm" name="Cera vermelha odontologica">
	<label for="cverm">Cera vermelha odontologica</label></br>
	<input type="checkbox" id="indacl" name="Indicador quimico para autoclave">
	<label for="indacl">Indicador quimico para autoclave</label></br>
	<input type="checkbox" id="bioind" name="Biotest Indicador">
	<label for="bioind">Biotest Indicador</label></br>
	<input type="checkbox" id="Hipoclorito" name="Hipoclorito">
	<label for="Hipoclorito">Hipoclorito</label></br>
	<input type="checkbox" id="lpsp" name="Luva P (sem pó) caixa">
	<label for="lpsp">Luva P (sem pó) caixa</label></br>
	<input type="checkbox" id="lpcp" name="Luva P (com po) caixa">
	<label for="lpcp">Luva P (com po) caixa</label></br>
	<input type="checkbox" id="lmcp" name="Luva M (com pó) caixa">
	<label for="lmcp">Luva M (com pó) caixa</label></br>
	<input type="checkbox" id="luvag" name="Luva G">
	<label for="luvag">Luva G</label></br>
	<input type="checkbox" id="sacester" name="Saco esterelização (5 kilos 15x20)">
	<label for="sacester">Saco esterelização (5 kilos 15x20)</label></br>
	<input type="checkbox" id="alc70" name="Alcool 70 %">
	<label for="alc70">Alcool 70%</label></br>
	<input type="checkbox" id="palitosv" name="Palito de sorvete (pacote)">
	<label for="palitosv">Palito de sorvete (pacote)</label></br>
	<input type="checkbox" id="rolete" name="Rolete de Algodão">
	<label for="rolete">Rolete de Algodão</label></br>
	<input type="checkbox" id="mcirur" name="Mascara Cirurgica">
	<label for="mcirur">Mascara Cirurgica</label></br>
	<input type="checkbox" id="babador" name="Babador descartável">
	<label for="babador">Babador descartável</label></br>
	<input type="checkbox" id="fpvc" name="Filme de PVC esticavel">
	<label for="fpvc">Filme de PVC esticavel</label></br>
</div>
<div class="column">
	<input type="checkbox" id="tdesc" name="Touca descartável">
	<label for="tdesc">Touca descartável</label></br>
	<input type="checkbox" id="pfper" name="Protetor para filme Periapical">
	<label for="pfper">Protetor para filme Periapical</label></br>
	<input type="checkbox" id="Listerine" name="Listerine">
	<label for="Listerine">Listerine</label></br>
	<input type="checkbox" id="georto" name="Gesso pasom ortodontico">
	<label for="georto">Gesso pasom ortodontico</label></br>
	<input type="checkbox" id="deped" name="Gesso em pedra">
	<label for="deped">Gesso em pedra</label></br>
	<input type="checkbox" id="dissge" name="Dissolvente de gesso (5 litros)">
	<label for="dissge">Dissolvente de gesso (5 litros)</label></br>
	<input type="checkbox" id="Sensor" name="Sensor">
	<label for="Sensor">Sensor</label></br>
	<input type="checkbox" id="pbolha" name="Plastico Bolha">
	<label for="pbolha">Plastico Bolha</label></br>
	<input type="checkbox" id="esftoP" name="Espelho para foto oclusal (P)">
	<label for="esftoP">Espelho para foto oclusal (P)</label></br>
	<input type="checkbox" id="esftoM" name="Espelho para foto oclusal (M)">
	<label for="esftoM">Espelho para foto oclusal (M)</label></br>
	<input type="checkbox" id="esftoG" name="Espelho para foto oclusal (G)">
	<label for="esftoG">Espelho para foto oclusal (G)</label></br>
	<input type="checkbox" id="fa2025" name="Filme Agfa 20x25">
	<label for="fa2025">Filme Agfa 20x25</label></br>
	<input type="checkbox" id="fa2530" name="Filme Agfa 25x30">
	<label for="fa2530">Filme Agfa 25x30</label></br>
	<input type="checkbox" id="ffuji" name="Filme Fuji">
	<label for="ffuji">Filme Fuji</label></br>
	<input type="checkbox" id="Gaze" name="Gaze">
	<label for="Gaze">Gaze</label></br>
	<input type="checkbox" id="adesti" name="Agua destilada">
	<label for="adesti">Agua destilada</label></br>	
	<input type="button" id="dental" class="button" value="Enviar" onClick="clicked(this.id)">
	<input type="button" class="button" value="Voltar" onClick="voltar()">
</form>
</div>
	</center>
</div>
		</div>
	</div>
</div>
<?php
	}
	if(isset($ree)){
	?>
<div class="column">
<form id="ree" name="ree" action="fin_db.php">
	<label for="idpac">ID Paciente: </label>
	<input type="text" name="idpac"></br>
	<label for="motivo">Motivo: </label>
	<input type="text" name="motivo"></br>
	<label for="valor">Valor: </label>
	<input type="text" name="valor"></br>
	<label>Dados Bancarios:</label></br>
	<label for="ag">Agência:</label>
	<input type="text" name="ag"></br>
	<label for="cc">Conta-Corrente/Poupança:</label>
	<input type="text" name="cc"></br>
	<input type="button" id="ree" class="button" value="Enviar" onClick="clicked(this.id)">
	<input type="button" class="button" value="Voltar" onClick="voltar()">
</form>
</div>
<?php
	}
	if(isset($aprov)){
?>
<table>
			<tr>
				<th>Numero Pedido</th>
				<th>Data Solicitação</th>
				<th>Quantidade de Itens</th>
				<th>Status</th>
				<th>Ação</th>
			</tr>
	<?php 
		$x = 0;
		$result = dbgeral("SELECT * FROM `pedidos_fin`");
		if (isset($result) and $result->num_rows != $x) {
	    while($row = $result->fetch_assoc()) {
		$idped = $row['id'];
        $iditens = $row["id_itens"];
		$arr = explode(",", $iditens);
		//print_r($arr);
			//echo(count($arr)-1 . "</br>");
			$qtditens = count($arr)-1;
		$iduni = $row["id_unidade"];
		$datasol = $row['data_solicitacao'];
		$status = $row["status"];
			if($status == "Concluido"){
				$x = $x+1;
				continue;
			}
		echo("<tr>
				<td>" . $idped . "</td>
    			<td>" . $datasol . "</td>
				<td>" . $qtditens . "</td>
				<td>" . $status . "</td>
				<td><button class='button'>Aprovar</button>
				<button class='button'>Reprovar</button>
				<button class='button'>Detalhes</button></td>" 
			 	
			);
			
	}
}
		//$arr = explode(",", $itens);
		//print_r($arr);
					 
					 
					 
					 }
	//print_r($_SESSION);
	?>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>