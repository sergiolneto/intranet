<?php
session_start();
date_default_timezone_set("America/Sao_Paulo");
require("db.php");
echo '.';	
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>INTRANET</title>
<link href="ISOIntra.css" rel="stylesheet" type="text/css">
<link href="sweetalert2.min.css" rel="stylesheet"/>
<script src="jquery.min.js"></script>
<script src="sweetalert2.min.js"></script>
</head>
<script type="application/javascript">
	function login(){
				swal.fire({
					title: "Digite uma nova senha",
					input: 'password',
					inputPlaceholder: 'Nova Senha',
					inputAttributes: {
    					autocapitalize: 'off'
  					},
  					showCancelButton: true,
					confirmButtonText: 'Alterar',
					cancelButtonText: 'Cancelar'
				}).then((result)=> {
					if(result.value){
						document.cookie = "senha=" + result.value;
						//swal('Encerrado','','success')
						location.replace("login_db.php" );
					}else{
						location.replace("index.php");
					}
				})
			}
	login();
</script>
<body>
</body>
</html>