<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";

$register = new common_class_function;


if($_SERVER['REQUEST_METHOD']=="POST")
{
  
  $val=$register->select_num_rows($register->USERS_MASTER,"","where loginname='".$_POST["txtUserName"]."'");
  if($val>0)
  {
	main(7);
	die();
  }
  $sql="Insert into $register->USERS_MASTER set ";
  $sql=$sql."loginname='".$_POST["txtUserName"]."',";
  $sql=$sql."password='".$register->encrypt("kunal",$_POST["txtUserpass"])."',";
  $sql=$sql."full_name='".$_POST["txtName"]."',";
  $sql=$sql."email='".$_POST["email"]."',";
  $sql=$sql."designation='".addslashes($_POST["designation"])."',";
  $sql=$sql."phone='".$_POST["phone"]."',";
  $sql=$sql."permission_id='".$_POST["userType"]."',";
if($_POST["userType"]==0)
    $sql=$sql."is_admin='y',";
  $sql=$sql."login_ip='".$_SERVER['REMOTE_ADDR']."',";
  $sql=$sql."last_update_on='".date("F j, Y, g:i a")."',";
  $sql=$sql."is_active='1'";
  $id=$register->query($sql);
  
  $rs=$register->select_single_rs("$register->USERS_MASTER","*","where loginname='".$_POST["txtUserName"]."'");
  
  
  header("location: user_edit.php?id=".$rs["id"]);
}else{
	main("-1");
}
function main($err){
global $smarty;
global $register;
if(isset($err))
	{
		$smarty->assign("err_case",$register->generate_error($err));
		
	}
$smarty->assign("user_type",$register->select_result_set("$register->USER_TYPE","order by type"));
$smarty->assign("title","Registration");
$smarty->assign("main","users-registration");
$smarty->display("home.tpl");
//$smarty->display("admin/register.tpl");

}
?>