<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php"; 

$material=new material();
 
if($_SERVER['REQUEST_METHOD']=="POST")
{
  $vendor->save_vendor($_POST['mode']);
}
 main();

function main(){
global $smarty;
$smarty->assign("title","Add New Vendor");
$smarty->assign("main","addvendor");
$smarty->display("home.tpl");
}
?>


