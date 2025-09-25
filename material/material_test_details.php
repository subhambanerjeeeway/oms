<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_test.php";

if(isset($_REQUEST['id']))
{
	$material_test=new material_test($_REQUEST['id']);
	$smarty->assign("title","Edit Material Test");
	$mode="edit";
}
else
{
	$material_test=new material_test();
	$smarty->assign("title","Add New Material Test");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$material_test->save_material_test($_POST['mode']);
		header("location: material_test_details.php?id=".$material_test->material_test_id);
	}
	elseif($_POST['mode']=="edit")
	{
		$material_test->save_material_test($_POST['mode']);
		header("location: material_test_details.php?id=".$material_test->material_test_id);
	}
	elseif($_POST['mode']=="delete")
	{
		$material_test->delete_material_test($_POST['mode']);
		header("location: material_test_details.php");
	}
}

main();

function main(){
	global $smarty;
	global $mode;
	global $material_test;
	$smarty->assign("test",$material_test->material_test_array);
	$smarty->assign("test_name",$material_test->select_result_set("test_master"));
	$smarty->assign("test_type",$material_test->select_result_set("test_type_master"));
	if (isset($mode) && !empty($mode)) 
		$smarty->assign("mode",$mode);
	//$smarty->assign("mode_search",$_SESSION['mode_search']);
	$smarty->assign("title","Material Test Details");
	$smarty->assign("main","materialtestdetails");
	$smarty->display("home.tpl");
}
?>