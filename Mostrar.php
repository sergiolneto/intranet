<?php
session_start();
require_once("db.php");
if(isset($_SESSION['nome']) and $_SESSION['perm'] != 0 or $_SESSION['perm'] != 4){
	$sql = "SELECT * FROM `chamados_ti` WHERE cliente = '" . 
	$_SESSION['nome'] . "' AND NOT `status` = 'Concluido' ";
	//echo($sql);
	$result = dbgeral($sql);
	
}else{
	$sql = "SELECT * FROM `chamados_ti` WHERE `status` != 'Concluido' ";
}
//print_r($_GET);
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">	
<title>INTRANET ISO</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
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
<style>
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
	<script type='text/javascript'>
			//function assumir(idtest){
				//alert(idtest);
		 		//location.replace("assumir_db.php?id=" + idtest);
			//}	
			function assumido(msg){
				swal('Sucesso',msg ,'success')
			}
			function assumir(idtest) {
				swal({
  				title: 'Assumir',
  				text: "Deseja assumir esse chamado",
  				type: 'info',
  				showCancelButton: true,
  				confirmButtonColor: '#28B463',
  				cancelButtonColor: '#d33',
  				confirmButtonText: 'Assumir',
  				cancelButtonText: 'Recusar'
			}).then((result) => {
				if (result.value) {
    				//swal('', '', 'success')
					location.replace("assumir_db.php?id=" + idtest);
  				}else{
	  				swal('Chamdo', 'Chamado recusado!', 'error')
  				}
			})
			};
			function fechar(idtest, tecn){
				swal.fire({
					title: "Descrever Solução do problema:",
					input: 'text',
					inputAttributes: {
    					autocapitalize: 'off'
  					},
  					showCancelButton: true,
					confirmButtonText: 'Encerrar',
					cancelButtonText: 'Cancelar'
				}).then((result)=> {
					if(result.value){
						//swal('Encerrado','','success')
						location.replace("assumir_db.php?id=" + idtest + "&tec='" +  tecn + "'&reso='" + result.value + "'" );
					}else{
						swal('Chamdo', 'Chamado não fechado', 'error')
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
		function voltar(){
			window.location='home.php';
		}
		</script>
	<div id="header"></div>
	<center><table>
			<tr>
				<th>Numero chamdo</th>
				<th>Data Abertura</th>
				<th>Tópico</th>
				<th>Assunto</th>
				<th>Técnico</th>
				<th>Status</th>
			</tr>
	<?php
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

		}else{
 			$_SESSION['registro'] = time();
		}
		$x = 0;
		//echo($result->num_rows);
		if (isset($result) and $result->num_rows != $x) {
	    while($row = $result->fetch_assoc()) {
		$idcham = $row['id_cham'];
        $tecnico = $row["tecnico"];
		$abert = $row["data_abertura"];
		$clie = $row['cliente'];
		$topic = $row["topico"];
		$status = $row["status"];
		$descri = $row["descric"];
			if($status == "Concluido"){
				$x = $x+1;
				continue;
			}
		$descr1 = $row["assunto"];
		$descr = $row["descric"];
		echo("<tr>
				<td>" . $idcham . "</td>
    			<td>" . $abert . "</td>
				<td>" . $topic . "</td>
    			<td>" . $descr1 . "</td>
    			<td>" . $tecnico . "</td>
				<td>" . $status . "</td>" 
			);
			if($_SESSION['perm'] == 4 and $tecnico == "" or $_SESSION['perm'] == 0){
				echo("<td><button value='Assumir' id=\"" .$idcham . "\" class='button' onclick='assumir(this.id)'>Assumir</button></td>
				
				</tr>");
			}
			if($tecnico == $_SESSION['nome'] or $_SESSION['perm'] == 0){
				echo("<td><button value='Encerrar' id=\"" .$idcham . "\" onclick='fechar(this.id,\"". $tecnico ."\")' class='button'>Encerrar</button>
				<button value='Detalhes' id=\"" . $idcham . "\" onclick='detalhes(this.id, \"" . $descr . "\", \"" . $clie ."\" )' class='button'>Detalhes</button></td>
				</tr>");
			}else{
				echo("</tr>");
			}
	}
}else{
	echo "<tr><td>0(zero) Chamados!</td></tr>";
}
		
if(isset($_GET['ch']) and $_GET['ch'] == 1){
	$msg = $_GET['msg'];
	echo("<script type=\"text/javascript\">
			assumido('". $msg ."')
		  </script>");
}
?>
	
	</table>
		<input type="button" onClick="voltar()" value="Voltar" class="button">
	</center>
<footer class="pe">
	<a href="home.php">Voltar</a>
</footer>
</body>
</html>