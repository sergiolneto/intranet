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
			location.replace("logout.php");
		}
	})
}
</script>
<body>
<div class="menu-container">
 <ul class="menu clearfix">
	<li><a href="#">Home</a></li>
	<!--<li><a href="rh.php?rh=atv">Atendimento virtual</a></li>-->
	<li><a href="#">Finanças</a>
		<ul class="sub-menu">
			<li><a href="#">Solicitações</a>
				<ul class="sub-menu">
					<li><a href="financeiro.php?fin=esc">Escritório</a></li>
					<li><a href="financeiro.php?fin=lim">Limpeza</a></li>
					<li><a href="financeiro.php?fin=gra">Gráfica</a></li>
					<li><a href="financeiro.php?fin=dental">Dental</a></li>
					<li><a href="financeiro.php?fin=aprov">Aprovações</a></li>
				</ul>
			</li>
			<li><a href="financeiro.php?fin=ree">Reembolsos</a>
				<ul class="sub-menu">
					<li><a href="#">Relatorios</a></li>
					<li><a href="#">Aprovações</a></li>
				</ul>
			</li>
			<li><a href="#">Relatorio Geral</a></li>
			<li><a href="#">Relatorio Aprovados</a></li>
		</ul>
		

	</li>
	<li><a href="#">secretaria</a>
		<ul class="sub-menu">
			<li><a href="rh.php?rh=reu">Solicitação de reunião</a></li>
			<li><a href:"#">Unidades</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=manu">Manutenção</a></li>
					<li><a href="rh.php?rh=req">Solicitação de mateiral</a></li>
				</ul>
			</li>
		</ul>
	</li>
	<li><a href="#">Convênios</a>
		<ul class="sub-menu">
			<!--<li><a href="#">Glosas</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=conv">Lançamentos</a></li>
					<li><a href="rh.php?rh=hist"> Histórico</a></li>
				</ul>
			</li>-->
			<li><a href="faqconv.php">FAQ</a></li>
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
			<li><a href="chamados.php">abertura de chamado</a></li>
			<li><a href="Mostrar.php">status de chamado</a></li>
			<li><a href="#">Relatórios</a></li>
	<?php 
			if($perm == 5 or $perm == 0){?>
				<li><a href="cadastro.php">Cadastro</a></li>
	<?php   } ?>
		</ul>
	</li>
	 <?php if($perm == 1 or $perm == 2 or $perm == 0){ ?>
	 <li><a href="diretoria.php">diretoria</a>
	 	<ul class="sub-menu">
			<li><a href="#">Aprovações</a></li>
			<li><a href="#">Relatorio Geral</a></li>
		 </ul>
	 </li>
	 <?php }else{?>	 
	 <li><a href="rh.php?rh=dir">diretoria</a></li>
	 <?php } 
	 if($perm == 4 or $perm == 2 or $perm == 0){
		echo("<li><a href='Mostrarrh.php'>Talentos Humanos</a>");
	 }else{
	 ?>
	 <li><a href="#">Talentos humanos</a>
	<?php } ?>
		<ul class="sub-menu">
            <li><a href="rh.php?rh=fer" >Solicitação de férias</a>
				<ul class="sub-menu">
					<li><a href="#">Relatórios</a></li>
					<li><a href="#">Aprovações</a></li>
				</ul>
			</li>
			<!--<li><a href="rh.php?rh=banc">Solicitação de uso de banco de horas</a>
				<ul class="sub-menu">
					<li><a href="#">Aprovações</a></li>
				</ul></li>-->
			<li><a href="rh.php?rh=cont">Contratação de pessoal</a>
				<ul class="sub-menu">
					<li><a href="#">Aprovações</a></li>
				</ul></li>
			<li><a href="rh.php?rh=mov">substituição de pessoal</a>
				<ul class="sub-menu">
					<li><a href="#">Aprovações</a></li>
				</ul></li>
			<li><a href="rh.php?rh=emp">emprestimo de pessoal</a>
				<ul class="sub-menu">
					<li><a href="#">Aprovações</a></li>
				</ul></li>
			<li><a href="rh.php?rh=uni">uniformes</a>
				<ul class="sub-menu">
					<li><a href="rh.php?rh=uni">Solicitações</a></li>
					<li><a href="#">Aprovações</a></li>
				</ul>
			</li>
        </ul>	
	</li>
	  <li><a href="#">Aprovações</a>
	 <ul class="sub-menu">
		 <li><a href="#">Aprovações</a></li>
		 <li><a href="#">Relatorio Geral</a></li>
	 </ul>
	</li>
</div>
<div id="conteudo-left">
	</div>
<div id="conteudo-rigth">
  <h1>
    <?php if(date("H") < "12"){
					echo("Bom Dia");
				}else if(date("H") >= "12" and date("H") < "18"){
					echo("Boa Tarde");
				}else{
					echo("Boa Noite");
				}
				echo(", " . $nome . "!</h1> ");
		?>
  </h1>
</div>
<div id="conteudo-centro">
<iframe src="calendar.html" height="180" width="250"></iframe></div>
<footer class="pe">
	<a href="logout.php">logout</a>
</footer>
</body>
</html>