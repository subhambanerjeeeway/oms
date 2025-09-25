<?php
session_start();
include "includes/libs.inc.php";
main();
function main(){
global $smarty;
$smarty->assign("title","");
$smarty->assign("main","notAuth");
$smarty->display("home.tpl");
}
?>

