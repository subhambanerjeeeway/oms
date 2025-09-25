<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";

$preferences = new common_class_function;

if(isset($_POST['mode']) && 'edit' == $_POST['mode']){
    $field_name = array("result");
    $value = array("'".$_POST[$_POST['nozzle_number'].'Value']."'");
    $where=" WHERE preferences='".$_POST['nozzle_number']."'";
    $preferences->modRec("$preferences->ADMIN_PREFERENCES",$field_name,$value,$where);
}

main();
function main(){
global $smarty;
global $preferences;


$smarty->assign("preferences",$preferences->select_result_set("$preferences->ADMIN_PREFERENCES","","","*"));

//print_r($register->select_result_set("$register->USERS_MASTER"));

$smarty->assign("title","Other Preferences");
$smarty->assign("main","other_prefences");
$smarty->display("home.tpl");


}
?>