<?php
//session_start();

date_default_timezone_set("America/Sao_Paulo");
function dbgeral($sql){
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
	$result = $conn->query($sql);
	//print_r($result);

	return($result);
	$conn->close();
}
?>