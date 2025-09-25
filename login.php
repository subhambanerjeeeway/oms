<?php
session_start();
include "includes/libs.inc.php";
include "includes/db_mysql.php";
include "includes/class/common_class_function.php";

$login = new common_class_function;
if($_SERVER['REQUEST_METHOD']=="POST")
{
	global $smarty;
	
	
	$cond=0;
	if(!isset($_POST["username"]) || $_POST["username"]=="")
	{
	  $smarty->assign("name","Please enter user name.");
	  $cond=1;
	}
	if(!isset($_POST["pass"]) || $_POST["pass"]=="")
	{
	  $smarty->assign("pass","Please enter password.");
	  $cond=1;
	}
	if($cond==1)
	{
	 $smarty->display("login.tpl");
	 die();
	}
	$return=$login->validate_login();
	
	if($return==0)
	{
		$smarty->assign("name","Please enter correct user name.");
		$smarty->assign("pass","Please enter correct password.");
		$smarty->display("login.tpl");
		die();
	}
	if($return==1)
	{
		$_SESSION['is-login']=$_POST["username"];
		$_SESSION['loginname']=$_POST["username"];
		header("location: index.php");
	}
	
}else{
	main();
}
function main(){
global $smarty;
if(isset($_SESSION['is-login']) && $_SESSION['is-login']!="")
{
	$smarty->assign("logout","1");
	header("location: index.php");
	
}
$smarty->display("login.tpl");

}
?>
