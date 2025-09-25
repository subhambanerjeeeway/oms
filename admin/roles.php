<?php
session_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";

$register = new common_class_function;
if($_SERVER['REQUEST_METHOD']=="POST")
{
  
$val=$register->select_num_rows($register->USER_TYPE,"","where type='".$_POST["txtRole"]."'");
  if($val>0)
  {
	$_SESSION["err"]="7";
  	main();
	die();
  }	
	
  if($_POST["txtRole"])	
  {
  	 $last_id=$register->insertRec("$register->USER_TYPE","type","'".$_POST["txtRole"]."'");
  	
  }

  $fieldname="type_id,section_id,add_op,edit_op,delete_op,view";
  for($i=1;$i<=$_POST["totRow"];$i++)
  {
  	$id=$_POST['id'.$i];
  	if($_POST['add'.$id])
  		$add="1";
  	else
  		$add="0";
  	if($_POST['edit'.$id])
  		$edit="1";
  	else
  		$edit="0";
  	if($_POST['edit'.$id])
  		$delete="1";
  	else
  		$delete="0";
  	if($_POST['view'.$id])
  		$view="1";
  	else
  		$view="0";
  	$value="'".$last_id."','".$id."','".$add."','".$edit."','".$delete."','".$view."'";
  	
	$register->insertRec("$register->USER_TYPE_PERMISSION",$fieldname,$value);
  	
  }
 
  header("location: roles_edit.php?err=3&id=".$last_id);
}else{
	main();
}
function main(){
global $smarty;
global $register;
//die($_SESSION["err"]);

if(isset($_SESSION["err"]))
	{
		$smarty->assign("err_case",$register->generate_error($_SESSION["err"]));
		$_SESSION["err"]="";
		
	}
$smarty->assign("user_type",$register->select_result_set("$register->USER_TYPE","order by type"));
$smarty->assign("pages",$register->select_result_set("$register->USER_PAGE_SECTION","order by fieldset"));

$smarty->assign("pages_set",$register->select_result_set("$register->USER_PAGE_SECTION","order by fieldset","","distinct fieldset"));


$smarty->assign("title","Roles");
$smarty->assign("main","rolesadd");
$smarty->display("home.tpl");

//$smarty->display("admin/roles.tpl");

}
?>