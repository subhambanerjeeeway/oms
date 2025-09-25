<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "includes/auth.php";
include "includes/libs.inc.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

main();
function main(){
global $smarty;
$smarty->assign("title","");
$smarty->assign("main","index");
$smarty->display("home.tpl");
}
?>
