<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/item.php";
include "../includes/class/general_test.php";

$gn=new general_notes(basename($_SERVER['PHP_SELF']));

$item=new item();
if($_POST['mode']=="new")
{
global $item;
if($_POST['txtPack'])	{
$sql="INSERT INTO `$item->ITEM_PACKAGE_TYPE` (`name`) VALUES ('".$_POST['txtPack']."');";
//$sql="inser into $item->ITEM_PACKAGE_TYPE(name)values('".$_POST['txtPack']."')";
$item->query($sql);
}
header("location: item_package.php?page_action=item&color=Z3&sub_color=Z31");
}else{
main();
}
function main(){
	global $smarty;
	global $mode;
	global $item;
	global  $gn;
	$smarty->assign("arr",$item->select_result_set("$item->ITEM_PACKAGE_TYPE","order by name"));
	$smarty->assign("main","item_package");
	$smarty->display("home.tpl");
}
?>