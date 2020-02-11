<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Abertura de Chamados</title>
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
<div id="header"><center><h2>Abertura de chamados</h2></center></div>
</br>
<center>
<div class="select">
<form action="cham_db.php" method="POST">
  <select name="cham" id="chamados">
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
	</br></br>
	<select id='e_work' name="ew" style='display:none'>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Licenca">Licença</option>
    	<option value="Travando">Travando</option>
    	<option value="Lentidao">Lentidão</option>
	</select>
	</br></br>
	<select id='e_print' name="ep" style='display:none'>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Licenca">Licença</option>
    	<option value="Travando">Travando</option>
    	<option value="Lentidao">Lentidão</option>
	</select>
	</br></br>
	<select id='e_ceph' name="ec" style='display:none'>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Licenca">Licença</option>
    	<option value="Travando">Travando</option>
    	<option value="Lentidao">Lentidão</option>
	</select>
	</br></br>
	<select id='monitor' name="monitor" style='display:none'>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Piscando">Piscando</option>
    	<option value="Não Funciona">Não Funciona</option>
    	<option value="Mudando Cor">Mudando Cor</option>
	</select>
	</br></br>
	<select id='mouse' name="mouse" style='display:none'>
		<option value="" selected disabled hidden>Selecione</option>
    	<option value="Quebrado">Quebrado</option>
    	<option value="Cabo Curto">Cabo Curto</option>
    	<option value="Mal Contato">Mal Contato</option>
	</select>
	</br></br>
</div>
	<textarea id='outros' name="descham" style="display: none"></textarea>
  <br><br>
  <input type="submit" name="Enviar" value="Enviar">
</form>
</div>
</center>
<script type="text/javascript">
let chamados = document.getElementById("chamados");
const value_elem_id = { 
	'Easy Work':'e_work',
/// ^ value   :  ^ id do select cidade
	'Easy Print':'e_print', 
	'Easy Ceph':'e_ceph',
	'Monitor':'monitor',
	'Mouse':'mouse',
	'Outros' : 'outros'
};

/// ; Define o evento onchange no select#estado
chamados.onchange = function(){
    /// ; this aqui dentro é o select#estado
    let valor = this.value;                     /// ; <- valor selecionado
    let selects = Array.from(                   /// ; <- transforma o resultado em array
      document.getElementsByTagName('select')   /// ; <- pega todos os selects 
    );
    
    selects.forEach(function(el){
        if(el.id != 'chamados')  /// ; <- se o select não for o de estado display=none
            el.style.display='none';
        if(el.id == value_elem_id[valor] )  /// ; <- se o select é o da cidade display=block;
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