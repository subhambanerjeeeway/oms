<?php
session_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";


main();

function main(){
global $smarty;
global $register;

$smarty->assign("title","Reports");
$smarty->assign("main","reports");
$smarty->display("home.tpl");

//$smarty->display("admin/reports.tpl");

}
?>