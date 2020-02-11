<?php
	session_start();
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
       if (confirm('Confirma envio?')) {
           yourformelement.submit();
       } else {
           return false;
       }
    }

</script>
<div id="header">
<?php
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
	<center	>
		<p><?php
		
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
				</br><h6><i>*Sera necessário aprovação</i></h6>");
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
			
        }?></p>
		<form action="email.php?mail=<?php echo $_GET['rh']; ?>" method="post">
			<?php
				if($_GET['rh'] == 'fer'){
					echo "<input type='radio' name='ferias' value='com 13'> Com 13&ordm;<br>
  					<input type='radio' name='ferias' value='sem 13'> Sem 13&ordm;<br>";
				}
			?>
			<textarea name="msg"></textarea></br></br>
			<input type="submit" onclick="return clicked();" value="Enviar">
		</form>
	</center>
	
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>