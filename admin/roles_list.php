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


$smarty->assign("user_type",$register->select_result_set("$register->USER_TYPE","","where id!=0"));

$smarty->assign("title","Roles");
$smarty->assign("main","roleslist");
$smarty->display("home.tpl");
//$smarty->display("admin/roles_list.tpl");

}
?>