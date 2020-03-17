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
if(isset($_SESSION['limite'])){
		$limite = $_SESSION['limite'];
}else{
		$limite = 300;
	}
if($registro){
 $segundos = time()- $registro;
}
	//echo $segundos . "</br>" . $limite;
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
			swal('','','error');
		}
	})
}
function voltar(){
	window.location='home.php';
}
</script>
<body>
<div id="header"></div>
</br>
<H2>AMIL DENTAL</H2>

&#8680;	Solicitação de Autorização: </br>
<a href="http://www.amildental.com.br">www.amildental.com.br</a></br>
Usuário:45396680 (padrão) / Senha:verificar no sistema (sempre é atualizada)</br>

1)	Plano de tratamento/ n° carteirinha</br>
2)	Verificar situação</br>
3)	Acessar plano de tratamento</br>
4)	Nova guia</br>
5)	Local de atendimento</br>
6)	Procedimentos disponíveis</br>
7)	Inserir</br>
8)	Solicitar liberação</br>
9)	Abrir a aba da guia</br>
10)	Data de realização</br>
11)	Não Confirmar, temos que anexar imagens (Pan e Arcos).</br>
12)	Imprimir guia</br>
</br>
&#8680;	Exigências: </br>
</br>
&#10003;	Receituário valido por 90 dias</br>
&#10003;	Nome do paciente tem que estar completo ou abreviado no receituário. </br>
&#10003;	Obrigatório receituário timbrado.</br>
&#10003;	Dentista que carimbar e assinar o receituário tem que ser o mesmo do timbre</br>
&#10003;	Documentação: se estiver especificado “documentação ortodôntica” é valido tanto para doc completa quanto para doc básica.</br>
&#8680;	Não pode estar divergente o receituário com a guia</br>
Exemplo: Receituário solicita documentação ortodôntica completa e a guia está documentação ortodôntica básica.</br>
&#8680;	Se o dentista solicitou no receituário documentação, mas o paciente não tem cobertura, pode usar o mesmo receituário para pedir a panorâmica.</br>
&#8680;	Carimbo com CRM é válido somente para Buco Maxilo.</br></br>

<H2>APO</H2></br>

&#8680;	Solicitação de Autorização: </br>
<a href="http://www.apoodonto.com.br">www.apoodonto.com.br</a></br>
Passar o mouse em dentistas>Login:5577 (padrão) / Senha: verificar no sistema (sempre é atualizada)</br>

1)	Passar o mouse em tratamento</br>
2)	Clicar em novo tratamento</br>
3)	Preencher os seguintes campos:</br>
4)	Código do associado (respeitando pontos e hífen )</br>
5)	Tipo de atendimento (exame radiológico)</br>
6)	Criar tratamento</br>
7)	Código do procedimento </br>
8)	Clicar no campo região para aparecer o procedimento</br>
9)	Gravar tratamento</br>
10)	No final da página tem a opção imprimir</br>

</br>
&#8680;	Exigências: </br>
&#10003;	Receituário valido por 90 dias</br>

</br>
	<button class="button" onClick="voltar()">Voltar</button>
<!--footer class="pe">
	<a href="home.php">Voltar</a>
</footer-->
</body>
</html>