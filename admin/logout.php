<?php 
session_start();
session_unset();
$_SESSION['is-login']="";
header("location: ../index.php");
?>