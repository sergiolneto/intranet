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
	background: rgba(253, 185, 24, 0.5);
	/*background: rgba(3, 7, 139, 0.5);*/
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
</script>
<body>	
	
<div id="header">
<?php 
/*	$registro = $_SESSION['registro'];
$limite = $_SESSION['limite'];
if($registro){
 $segundos = time()- $registro;
}
	var_dump($segundos>$limite);
if($segundos>$limite){
echo "<script>
	function problema(){
    				swal({
					title: 'Tempo de Uso', 
					text: 'Excedido o tempo de invatividade', 
					type: 'warning'}).then((result) => {
						if(result.value){
							location.replace('logout.php');
						}
					})
	}
	problema();
	</script>";

}
else{
 $_SESSION['registro'] = time();
}*/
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
				echo("<H2>MATERIAS DA GRÁFICA");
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
				echo("<h2>Materias Dental");
				$dental = $_GET['fin'];
				break;
		}
		
	}
	echo("<div class='body'>
		<div class='main'>
		<div class='page-header'>
	SELECIONE AS OPÇÕES DESEJADAS</div>
	<div class='content'>");
	if(isset($esc)){
	?>	
	<div class="column">
	<form id="esc" name="esc" method="post" action="fin_db.php">
		<input type="checkbox" id="ffoto" name="ffoto">
			<label for="ffoto">Folha de foto</label><br>
		<input type="checkbox" id="fvegetal">
			<label for"fvegetal">Folha vegetal</label><br>
		<input type="checkbox" id="cmtext" name"cmtext">
			<label for="cmtext">Caneta marca texto</label><br>
		<input type="checkbox" id="etqm" name="etqm">
			<label for="etqm">Etiqueta Impressora Matricial</label><br>
		<input type="checkbox" id="Regua" name="Regua">
			<label for="Regua">Regua</label><br>
		<input type="checkbox" id="Grampo" name="Grampo">
			<label for="Grampo">Grampo</label><br>
		<input type="checkbox" id="Extrator" name="Extrator">
			<label for="Extrator">Extrator</label><br>
		<input type="checkbox" id="Durex" name="Durex">
			<label for="Durex">Durex Grande</label><br>
		<input type="checkbox" id="crepe" name="crepe">
			<label for="crepe">Fita de crepe</label><br>
		<input type="checkbox" id="senha" name="senha">
			<label for="senha">Rolo de senha</label><br>
		<input type="checkbox" id="Tesoura" name="Tesoura">
			<label for="Tesoura">Tesoura</label><br>
		<input type="checkbox" id="csenha" name="csenha">
			<label for="csenha">Controle Senha</label><br>
		</div>
		<div class="column">
		<input type="checkbox" id="cd" name="cd">
			<label for="cd">Torre de cd</label><br>
		<input type="checkbox" id="Lapis" name="Lapis">
			<label for="Lapis">Lapis</label><br>
		<input type="checkbox" id="etqcd" name="etqcd">
			<label for="etqcd">Etiqueta para CD</label><br>
		<input type="checkbox" id="Toner" name="Toner">
			<label for="Toner">Toner</label><br>
		<input type="checkbox" id="sulfite" name="sulfite">
			<label for="sulfite"> Folha Sulite</label><br>
		<input type="checkbox" id="caneta" name="caneta">
			<label for="caneta"> Canetas Azul</label><br>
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
		<input type="button" id="esc" class="button" value="Enviar" onClick="clicked(this.id)">
		<input type="button" class="button" value="Voltar" onClick="voltar()">
	</form>
			</div>
	<?php 
	} 
	if(isset($lim)){	
	?>
	<div class="column">
		<form id="lim" name="lim" method="post" action="fin_db.php">
			<input type="checkbox" id="sanitaria" name="sanitaria">
			<label for="sanitaria"> Água Sanitária</label><br>
			<input type="checkbox" id="liquido" name="liquido">
			<label for="liquido"> Sabonete Liquido</label><br>
			<input type="checkbox" id="gel" name="gel">
			<label for="gel"> Alcool em gel (5 litros)</label><br>
			<input type="checkbox" id="slp1" name="slp1">
			<label for="slp1">Saco de lixo preto (60 litros)</label></br>
			<input type="checkbox" id="slp2" name="slp2">
			<label for="slp2">Saco de lixo preto (110 litros)</label></br>
			<input type="checkbox" id="slb1" name="slb1">
			<label for="slb1">Saco de lixo branco (50 litros)</label></br>
			<input type="checkbox" id="slb2" name="slb2">
			<label for="slb2">Saco de lixo branco (100 litros)</label></br>
			<input type="checkbox" id="phig" name="phig">
			<label for="phig">Papel higiênico (8 rolos)</label></br>
			<input type="checkbox" id="desin" name="desin">
			<label for="desin">Desinfetante (5 litros)</label></br>
			<input type="checkbox" id="deter5" name="deter5">
			<label for="deter5">Detergente (5 litros)</label></br>
			<input type="checkbox" id="papelt" name="papelt">
			<label for="papelt">Papel toalha</label></br>
			<input type="checkbox" id="alc90" name="alc90">
			<label for="alc90">Alcool 90</label></br>
			<input type="checkbox" id="veja" name="veja">
			<label for="veja">Veja</label></br>
			<input type="checkbox" id="liso5" name="liso5">
			<label for="liso5">Lisoform (5 litros)</label></br>
			<input type="checkbox" id="lvbor" name="lvbor">
			<label for="lvbor">Luva de borracha</label></br>
			<input type="checkbox" id="batalc" name="batalc">
			<label for="batalc">Bom ar (aroma talco)</label></br>
			</div>
		<div class="column">
			<input type="checkbox" id="pcazul" name="pcazul">
			<label for="pcazul">Pano de chão (azul quadriculado)</label></br>
			<input type="checkbox" id="scoco" name="scoco">
			<label for="scoco">Sabão de coco (5 litros)</label></br>
			<input type="checkbox" id="sapol" name="sapol">
			<label for="sapol">Sapólio</label></br>
			<input type="checkbox" id="esppac" name="esppac">
			<label for="esppac">Esponja (pacote)</label></br>
			<input type="checkbox" id="sabs" name="sabs">
			<label for="sabs">Saquinho para absorvente</label></br>
			<input type="checkbox" id="cdesc" name="cdesc">
			<label for="cdesc">Copo descartável</label></br>
			<input type="checkbox" id="vass" name="vass">
			<label for="vass">Vassoura</label></br>
			<input type="checkbox" id="acuc" name="acuc">
			<label for="acuc">Açucar</label></br>
			<input type="checkbox" id="cafe" name="cafe">
			<label for="cafe">Café</label></br>
			<input type="checkbox" id="ppban" name="ppban">
			<label for="ppban">Pedra sanitária</label></br>
			<input type="checkbox" id="sablq5" name="sablq5">
			<label for="sablq5">Sabonete liquido (5 litros)</label></br>
			<input type="checkbox" id="spo" name="spo">
			<label for="spo">Sabão em pó</label></br>
			<input type="checkbox" id="rodo" name="rodo">
			<label for="rodo">Rodo</label></br>
			<input type="checkbox" id="plpq" name="plpq">
			<label for="plpq">Pano de limpeza pequeno</label></br>
			<input type="checkbox" id="lumov" name="lumov">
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
	<div class="column">
		<form id="gra" name="gra" method="post" action="fin_db.php">
			<input type="checkbox" id="sacolinha" name="sacolinha">
			<label for="sacolinha">Sacolinha</label></br>
			<input type="checkbox" id="saqpan" name="saqpan">
			<label for="saqpan">Saquinho panoramica</label></br>
			<input type="checkbox" id="req" name="Folder">
			<label for="Folder">Folder</label></br>
			<input type="checkbox" id="saqper" name="saqper">
			<label for="saqper">Saquinho periapical</label></br>
			<input type="checkbox" id="fdoc" name="fdoc">
			<label for="fdoc">Folhas Iso de documentação</label></br>
			<input type="checkbox" id="past" name="past">
			<label for="past">Pasta de documentação</label></br>
			<input type="checkbox" id="cxd" name="cxd">
			<label for="cxd">Caixinha de modelo dupla</label></br>
		<center>
			<input type="button" id="lim" class="button" value="Enviar" onClick="clicked(this.id)">
			<input type="button" class="button" value="Voltar" onClick="voltar()">
			</form>
		</center>
		</form>
	</div>
	<?php 
	} 
	if(isset($past)){	
	?>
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
<div class="column">
<form id="dental" name="dental" method="post" action="fin_db.php">
	<input type="checkbox" id="Alginato" name="Alginato">
	<label for="Alginato">Alginato</label></br>
	<input type="checkbox" id="pcirur" name="pcirur">
	<label for="pcirur">Papel Grau Cirurgico</label></br>
	<input type="checkbox" id="cverm" name="cverm">
	<label for="cverm">Cera vermelha odontologica</label></br>
	<input type="checkbox" id="indacl" name="indacl">
	<label for="indacl">Indicador quimico para autoclave</label></br>
	<input type="checkbox" id="bioind" name="bioind">
	<label for="bioind">Biotest Indicador</label></br>
	<input type="checkbox" id="Hipoclorito" name="Hipoclorito">
	<label for="Hipoclorito">Hipoclorito</label></br>
	<input type="checkbox" id="lpsp" name="lpsp">
	<label for="lpsp">Luva P (sem pó) caixa</label></br>
	<input type="checkbox" id="lpcp" name="lpcp">
	<label for="lpcp">Luva P (com po) caixa</label></br>
	<input type="checkbox" id="lmcp" name="lmcp">
	<label for="lmcp">Luva M (com pó) caixa</label></br>
	<input type="checkbox" id="luvag" name="luvag">
	<label for="luvag">Luva G</label></br>
	<input type="checkbox" id="sacester" name="sacester">
	<label for="sacester">Saco esterelização (5 kilos 15x20)</label></br>
	<input type="checkbox" id="alc70" name="alc70">
	<label for="alc70">Alcool 70 %</label></br>
	<input type="checkbox" id="palitosv" name="palitosv">
	<label for="palitosv">Palito de sorvete (pacote)</label></br>
	<input type="checkbox" id="rolete" name="rolete">
	<label for="rolete">Rolete de Algodão</label></br>
	<input type="checkbox" id="mcirur" name="mcirur">
	<label for="mcirur">Mascara Cirurgica</label></br>
	<input type="checkbox" id="babador" name="babador">
	<label for="babador">Babador descartável</label></br>
	<input type="checkbox" id="fpvc" name="fpvc">
	<label for="fpvc">Filme de PVC esticavel</label></br>
</div>
<div class="column">
	<input type="checkbox" id="tdesc" name="tdesc">
	<label for="tdesc">Touca descartável</label></br>
	<input type="checkbox" id="pfper" name="pfper">
	<label for="pfper">Protetor para filme Periapical</label></br>
	<input type="checkbox" id="Listerine" name="Listerine">
	<label for="Listerine">Listerine</label></br>
	<input type="checkbox" id="georto" name="georto">
	<label for="georto">Gesso pasom ortodontico</label></br>
	<input type="checkbox" id="deped" name="deped">
	<label for="deped">Gesso em pedra</label></br>
	<input type="checkbox" id="dissge" name="dissge">
	<label for="dissge">Dissolvente de gesso (5 litros)</label></br>
	<input type="checkbox" id="Sensor" name="Sensor">
	<label for="Sensor">Sensor</label></br>
	<input type="checkbox" id="pbolha" name="pbolha">
	<label for="pbolha">Plastico Bolha</label></br>
	<input type="checkbox" id="esftoP" name="esftoP">
	<label for="esftoP">Espelho para foto oclusal (P)</label></br>
	<input type="checkbox" id="esftoM" name="esftoP">
	<label for="esftoP">Espelho para foto oclusal (M)</label></br>
	<input type="checkbox" id="esftoG" name="esftoP">
	<label for="esftoP">Espelho para foto oclusal (G)</label></br>
	<input type="checkbox" id="fa2025" name="fa2025">
	<label for="fa2025">Filme Agfa 20x25</label></br>
	<input type="checkbox" id="fa2530" name="fa2530">
	<label for="fa2530">Filme Agfa 25x30</label></br>
	<input type="checkbox" id="ffuji" name="ffuji">
	<label for="ffuji">Filme Fuji</label></br>
	<input type="checkbox" id="Gaze" name="Gaze">
	<label for="Gaze">Gaze</label></br>
	<input type="checkbox" id="adesti" name="adesti">
	<label for="adesti">Agua destilada</label></br>	
	<input type="button" id="lim" class="button" value="Enviar" onClick="clicked(this.id)">
	<input type="button" class="button" value="Voltar" onClick="voltar()">
</form>
</div>
<?php
	}	
?>
	</center>
</div>
		</div>
	</div>
</div>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</div>
</body>
</html>