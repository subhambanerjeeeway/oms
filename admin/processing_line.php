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

$_SESSION['tab_menu']="admin";

if($_REQUEST['mode']=="add")
{
    if($_REQUEST["line_name"])
    {
        $sql="insert into processing_line (name,created_at) values ('".$_REQUEST["line_name"]."','".time()."')";
        $id=$register->query($sql);
    }
    header("location: processing_line.php");
}
else if($_REQUEST['mode']=="update")
{
    if($_REQUEST["line_name"] && $_REQUEST["id"])
    {
        $sql="update processing_line set name='".$_REQUEST["line_name"]."' where id='".$_REQUEST["id"]."'";
        $id=$register->query($sql);
    }
    header("location: processing_line.php");
}
else if($_REQUEST['mode']=="delete")
{
    if($_REQUEST["id"])
    {
        $sql="delete from processing_line where id='".$_REQUEST["id"]  ."'";
        $id=$register->query($sql);
    }
    header("location: processing_line.php");

}

$smarty->assign("processing_line",$register->select_result_set("processing_line","order by id","","*"));

//print_r($register->select_result_set("$register->USERS_MASTER"));

$smarty->assign("title","Processing List");
$smarty->assign("main","processing_line");
$smarty->display("home.tpl");


}
?>
