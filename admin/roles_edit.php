<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";

$register = new common_class_function;
if(isset($_REQUEST["id"]) && $_REQUEST["id"] == 0){
header("location: roles_list.php");	
}
if($_SERVER['REQUEST_METHOD']=="POST")
{
  if($_POST["txtRole"])	
  {
  	 $sql="update $register->USER_TYPE set type='".$_POST["txtRole"]."' where id='".$_REQUEST["id"]."'";
  	 $register->query($sql);
  }
  	$sql="delete from $register->USER_TYPE_PERMISSION where type_id='".$_REQUEST["id"]."'";
  	$register->query($sql);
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
  	if($_POST['delete'.$id])
  		$delete="1";
  	else
  		$delete="0";
  	if($_POST['view'.$id])
  		$view="1";
  	else
  		$view="0";
  	$value="'".$_REQUEST["id"]."','".$id."','".$add."','".$edit."','".$delete."','".$view."'";
  	
	$register->insertRec("$register->USER_TYPE_PERMISSION",$fieldname,$value);
  	
  }
 
  header("location: roles_edit.php?err=1&id=".$_REQUEST["id"]);
}else{
	main();
}
function main(){
global $smarty;
global $register;
if(isset($_REQUEST["err"]))
	$smarty->assign("error",$register->generate_error($_REQUEST["err"]));
$smarty->assign("user_type",$register->select_single_rs("$register->USER_TYPE","*","where id=".$_REQUEST["id"]));
//$rs=$register->select_single_rs("$register->USER_TYPE","*","where id=".$_REQUEST["id"]);

$smarty->assign("pages",$register->select_result_set("$register->USER_PAGE_SECTION","order by section_name"));
$smarty->assign("pages_set",$register->select_result_set("$register->USER_PAGE_SECTION","order by fieldset","","distinct fieldset"));
$smarty->assign("user_permission",$register->select_result_set("$register->USER_TYPE_PERMISSION","","where type_id=".$_REQUEST["id"]));


$smarty->assign("title","Roles");
$smarty->assign("main","rolesedit");
$smarty->display("home.tpl");
//$smarty->display("admin/roles_edit.tpl");

}
?>