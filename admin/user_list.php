<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";

$register = new common_class_function;

main();
function main(){
global $smarty;
global $register;


$smarty->assign("users",$register->select_result_set("$register->USERS_MASTER um,$register->USER_TYPE ut","order by um.loginname","where um.permission_id=ut.id","um.id,um.loginname,um.full_name,um.email,ut.type"));

//print_r($register->select_result_set("$register->USERS_MASTER"));

$smarty->assign("title","Users");
$smarty->assign("main","userslist");
$smarty->display("home.tpl");


}
?>