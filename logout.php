<?php
session_start();
session_destroy();
unset($_COOKIE['senha']);
setcookie('senha', '', 1);
header("location: index.php");
?>