<!DOCTYPE html>
<?php
	session_start();
date_default_timezone_set("America/Sao_Paulo");
?>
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
</head>
<body>

<div class="menu-container">
 <ul class="menu clearfix">
	<li><a href="#">Home</a></li>
	<li><a href="rh.php?rh=atv">Atendimento virtual</a></li>
	<li><a href="#">Finanças</a>
		<ul class="sub-menu">
			<li><a href="rh.php?rh=fin">Solicitações diversas</a></li>
		</ul>
	</li>
	<li><a href="#">secretaria</a>
		<ul class="sub-menu">
			<li><a href="rh.php?rh=reu">Solicitação de reunião</a></li>
			<li><a href:"#">Unidades</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=manu">Manutenção</a></li>
					<li><a href="rh.php?rh=req">Requisição de mateiral</a></li>
					<li><a href="rh.php?rh=admw">Avisos</a></li>
				</ul>
			</li>
		</ul>
	</li>
	<li><a href="#">Convênios</a>
		<ul class="sub-menu">
			<li><a href="#">Glosas</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=conv">Lançamentos</a></li>
					<li><a href="rh.php?rh=hist"> Histórico</a></li>
				</ul>
			</li>
			<li><a href="#">FAQ</a></li>
		</ul>
	</li>
	<li><a href="#">imagens</a>
		<ul class="sub-menu">
			<li><a href="#">Tomografia</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=tomo">Status</a></li>
				</ul>
			</li>
			<li><a href="#">ITERO</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=itero">Status</a></li>
				</ul>
			</li>
		</ul>
	<li><a href="#">service desk</a>
		<ul class="sub-menu">
			<li><a href="chamados.php">abertura de chamado</a>
			<li><a href="Mostrar.php">status de chamado</a>
			<li><a href="#">Avisos</a>
	<?php 
			if(isset($_SESSION['perm']) and $_SESSION['perm'] == 4){?>
				<li><a href="cadastro.php">Cadastro</a></li>
	<?php   } ?>
		</ul>
	</li>
	 <?php if(isset($_SESSION['perm']) and $_SESSION['perm'] == 1){ ?>
	 <li><a href="diretoria.php">diretoria</a></li>
	 <?php }else{?>	 
	 <li><a href="rh.php?rh=dir">diretoria</a></li>
	 <?php } 
	 if(isset($_SESSION['perm']) and $_SESSION['perm'] == 3){
		echo("<li><a href='Mostrarrh.php'>Talentos Humanos</a></li>");
	 }else{
	 ?>
	 <li><a href="#">Talentos humanos</a>
	<?php } ?>
		<ul class="sub-menu">
            <li><a href="rh.php?rh=fer" >Solicitação de férias</a></li>
			<li><a href="rh.php?rh=banc">Solicitação de uso de banco de horas</a></li>
			<li><a href="rh.php?rh=cont">Contratação de pessoal</a></li>
			<li><a href="rh.php?rh=mov">substituição de pessoal</a></li>
			<li><a href="rh.php?rh=emp">emprestimo de pessoal</a></li>
        </ul>	
	</li>
</div>

<div id="conteudo-centro">
  <h1>
    <?php if(date("H") < "12"){
					echo("Bom Dia</h1>");
				}else if(date("H") >= "12" and date("H") < "18"){
					echo("Boa Tarde</h1>");
				}else{
					echo("Boa Noite</h1>");
				}
				echo(" " . $_SESSION['nome'] . " ");
		?>
  </h1>
</div>
<div id="conteudo-left">
<iframe src="calendar.html" height="180" width="250"></iframe></div>
<footer class="pe">
	<a href="logout.php">logout</a>
</footer>
</body>
</html>