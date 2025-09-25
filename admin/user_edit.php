<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";

$register = new common_class_function;
if($_SERVER['REQUEST_METHOD']=="POST")
{
	
  $sql="update $register->USERS_MASTER set ";
  $sql=$sql."loginname='".$_POST["txtUserName"]."',";
  if(isset($_POST["txtUserpass"]) && !empty($_POST["txtUserpass"]))
 	 $sql=$sql."password='".$register->encrypt("kunal",$_POST["txtUserpass"])."',";
  $sql=$sql."full_name='".$_POST["txtName"]."',";
  $sql=$sql."email='".$_POST["email"]."',";
  $sql=$sql."designation='".addslashes($_POST["designation"])."',";
  $sql=$sql."permission_id='".$_POST["userType"]."',";
  $sql=$sql."phone='".$_POST["phone"]."',";
   $sql=$sql."last_update_on='".date("F j, Y, g:i a")."',";
if($_POST["userType"]==0)
    $sql=$sql."is_admin='y',";
    else
	$sql=$sql."is_admin='n',";

  //$sql=$sql."login_ip='".$_SERVER['REMOTE_ADDR']."',";
  $sql=$sql."is_active='1'";
  $sql=$sql." where id=".$_REQUEST["id"];
  $id=$register->query($sql);
  
  
  
  
  header("location: user_edit.php?id=".$_REQUEST["id"]);
}else{
	if($_REQUEST["id"]!=1)
		main();
	else
	    header("location: user_list.php");
}
function main(){
global $smarty;
global $register;

$smarty->assign("user_type",$register->select_result_set("$register->USER_TYPE","order by type"));

$smarty->assign("user",$register->select_single_rs("$register->USERS_MASTER","*","where id=".$_REQUEST["id"]));

$smarty->assign("title","User Edit");
$smarty->assign("main","users-edit");
$smarty->display("home.tpl");
//$smarty->display("admin/register.tpl");

}
?>