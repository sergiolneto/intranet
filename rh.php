<?php
	session_start();
function data($data){
    return date("d/m/Y", strtotime($data));
}
?>
<html>
<head>
	<title>INTRANET ISO</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="ISOIntra.css" rel="stylesheet" type="text/css">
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
<script>
function clicked() {
	/* swal({
					title: 'Envio de Solicitação', 
					text: 'Confirma envio?', 
					type: 'question',
					showCancelButton: true,
					cancelButtonColor: '#ff0000',
					confirmButtonColor: '#28B463',
					confirmButtonText: 'OK'}).then((result) => {
						if(result.value){
							yourformelement.submit();
						}else{
							return false;
						}
					})*/
      if (confirm('Confirma envio?')) {
           yourformelement.submit();
       } else {
           return false;
       }
    }
	
function voltar(){
	window.location='home.php';
}
</script>
<div id="header">
<?php
	require("db.php");
	$registro = $_SESSION['registro'];
$limite = $_SESSION['limite'];
if($registro){
 $segundos = time()- $registro;
}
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
}
	$result = dbgeral("SELECT * FROM `ferias_rh`,`login_intra` WHERE `ferias_rh`.`id_colab` LIKE `login_intra`.`id` AND NOT `ferias_rh`.`status` = 'Reprovado' AND NOT `ferias_rh`.`status` = 'Histórico'  AND `login_intra`.`id` = " . $_SESSION['id_login']);
	$linha = $result->num_rows;
	if(isset($_GET['rh']) && $_GET['rh'] != ""){
        switch($_GET['rh']){
            case 'fer': 
                echo("<h2>Solicitação de Férias</h2>");	
                break;
            case 'banc' : 
                echo("<h2>Solicitação de Banco de Horas</h2>");	
                break;
            case 'mov': 
               echo("<h2>Solicitação de Substituição de Pessoal</h2>");	
                break;
			case 'emp':
				echo("<h2>Solicitação de Pessoal Temporário</h2>");
				break;
			case 'fin':
				echo("<h2>Solicitações Financeiras</h2>");
				break;
			case 'cont':
				echo("<h2>Solicitação de Pessoal</h2>");
				break;
			case 'atv':
				echo("<h2>Solicitação para Atendimento Virtual</h2>");
				break;
			case 'reu':
				echo("<h2>Solicitação para Reunião </h2>");
				break;
			case 'manu':
				echo("<h2>Solicitação Manutenção </h2>");
				break;
			case 'req':
				echo("<h2>Solicitação de Materiais</h2>");
				break;
			case 'admw':
				echo("<h2>Informações para Administração</h2>");
				break;
			case 'conv':
				echo("<h2>Lançamento de Convenios</h2>");
				break;
			case 'hist':
				echo("<h2>Histórico de Convenios</h2>");
				break;
			case 'tomo':
				echo("<h2>Status de Tomografias</h2>");
				break;
			case 'itero':
				echo("<h2>Status de Itero</h2>");
				break;
			case 'dir':
				echo("<h2>Solicitação para Diretoria</h2>");
				break;
			
        }
    }
?>
</div>
<center>
	<p><?php
	if(isset($_GET['rh'])){
		switch($_GET['rh']){
            case 'fer': 
                echo("<h2>Informe periodo desejado</h2>");	
                break;
            case 'banc' : 
                echo("<h2>Informe data desejada</h2>");	
                break;
            case 'mov': 
               echo("<h2>Informe funcionario e periodo</h2>");	
                break;
			case 'cont':
				echo("<h2>Informe a necessidade da contratação</h2>
				</br><h5 style=\"color:red\"><i>*Será necessário aprovação</i></h5>");
				break;
			case 'emp':
				echo("<h2>Informe periodo e cargo desejados</h2>");
				break;
			case 'fin':
				echo("<h2>Solicitações Financeiras</h2>");
				break;
			case 'atv':
				echo("<h2>Solicitação para Atendimento Virtual</h2>");
				break;
			case 'reu':
				echo("<h2>Informe data e motivo</h2>");
				break;
			case 'manu':
				echo("<h2>Solicitação Manutenção </h2>");
				break;
			case 'req':
				echo("<h2>Solicitação de Materiais</h2>");
				break;
			case 'admw':
				echo("<h2>Informações para Administração</h2>");
				break;
			case 'conv':
				echo("<h2>Lançamento de Convenios</h2>");
				break;
			case 'hist':
				echo("<h2>Histórico de Convenios</h2>");
				break;
			case 'tomo':
				echo("<h2>Status de Tomografias</h2>");
				break;
			case 'itero':
				echo("<h2>Status de Itero</h2>");
				break;
			case 'dir':
				echo("<h2>Solicitação para Diretoria</h2>");
				break;			
        }
	}
			//print_r($result);
			//if(empty($result->num_rows)){echo "Oi";}
			if(isset($_GET['rh']) and $_GET['rh'] == 'fer'){
				//echo("<script>alert('get ferias');</script>");
				while($row = $result->fetch_assoc()) {
					if($row['status'] == "Aprovado" or $row['status'] == "Pendente"){
								$idfer = $row['id_fer'];
        						$nomecolab = $row["realName"];
								$inifer = data($row["data_inc"]);
								$dateT = date("d/m/Y", strtotime("+13 month"));
								//echo $inifer . " " . $dateT;
								if($inifer > $dateT){
									//echo "teste";
									$res = dbgeral("UPDATE `ferias_rh` 
									SET `status` = 'Histórico' WHERE `id_fer` =" . $idfer);
									//header("Location: rh.php?rh=fer");	
								}
								$fimfer = data($row["data_fim"]);
								if($row['solc_13'] == 0){
									$solc13 = "Não";
								}else{
									$solc13 = "Sim";
								}
								$status = $row["status"];
								echo("	<center><table>
									<tr>
									<th>ID</th>
									<th>Colaborador</th>
									<th>Solicitação de 13º</th>
									<th>Data Inicial</th>
									<th>Data Final</th>
									<th>Status</th>
								</tr>
								<tr>
									<td>" . $idfer . "</td>
    								<td>" . $nomecolab . "</td>
									<td>" . $solc13 ."</td>
									<td>" . $inifer . "</td>
    								<td>" . $fimfer . "</td>	
									<td>" . $status . "</td>
								</tr>" 
								);
					}
				}
				if($linha != 0){
				echo("</table></br><input type=\"button\" onClick=\"voltar()\" value=\"Voltar\" class=\"button\">");
				}
					if($linha == 0){
		?>
		</p>
		<form action="rh_db.php?mail=<?php echo $_GET['rh']; ?>" method="post">
		<?php
				
					echo "<input type='radio' name='ferias' value='com 13'> Com 13&ordm;</br>
  					<input type='radio' name='ferias' value='sem 13'> Sem 13&ordm;</br>
					Selecione data do inicio das férias  
					<input id='dataini' name='dataini' min= '" . date("Y-m-d") . "' type='date' required='required'></br>
					Selecione data para o fim das férias
					<input  type='date' id='datafim' name='datafim' min='" . date("Y-m-d") . "' required='required'></br>";
		?>
			<textarea name="msg"></textarea></br></br>
			<input type="button" onclick="return clicked();" value="Enviar" class="button">
			<input type="button" onClick="voltar()" value="Voltar" class="button">
		</form>
	</center>
<?php
						}
			}else{
				//echo("<script>alert('Else');</script>");
?>
		</p>
		<form action="email.php?mail=<?php echo $_GET['rh']; ?>" method="post">
		<textarea name="msg"></textarea></br></br>
			<input type="submit" onclick="return clicked();" value="Enviar" class="button">
			<input type="button" onClick="voltar()" value="Voltar" class="button">
		</form>
			
	</center>
<?php
			}
?>

<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>