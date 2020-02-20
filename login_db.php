<?php
session_start();
$login = $_POST['login'];
$senha = $_POST['passw'];

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "intra_iso";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM login_intra WHERE userName = '" . $login . "' and password = '" . $senha . "'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
		$_SESSION['id_login'] = $row['id'];
        $_SESSION['nome'] = $row["realName"];
		$_SESSION['perm'] = $row['id_perm'];
		if($row['ativo'] == 1){
			header("Location: home.php");
			exit();
		}else{
			$_SESSION['tlog'] = "Login inativo";
    		header("Location: index.php");
			exit();
		}
	}
} else {
	$_SESSION['tlog'] = "Login incorreto";
    header("Location: index.php");
}
$conn->close();
?>