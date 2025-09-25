<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/test_type.php";

if(isset($_REQUEST['id']))
{
	$test_type=new test_type($_REQUEST['id']);
	$smarty->assign("title","Edit Test Type ");
	$test_type_in_use=$test_type->select_single_rs("$test_type->TEST_MATERIAL tm","count(tm.id) as test_count"," where tm.test_category_id ='".$_REQUEST['id']."'","");
	$smarty->assign("test_type_in_use",$test_type_in_use);			
	$mode="edit";
}
else
{
	$test_type=new test_type();
	$smarty->assign("title","Add New Test Type");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$test_type->save_test_type($_POST['mode']);
		header("location: test_type_detail.php?id=".$test_type->test_type_id."&page_action=qc&color=A7&sub_color=Y71");
	}
	elseif($_POST['mode']=="edit")
	{
		$test_type->save_test_type($_POST['mode']);
		header("location: test_type_detail.php?id=".$test_type->test_type_id."&page_action=qc&color=A7&sub_color=Y71");
	}
	elseif($_POST['mode']=="delete")
	{
		$test_type->delete_test_type($_POST['mode']);
		header("location: test_type.php?page_action=qc&color=A7&sub_color=Y71");
	}
}

main();

function main(){
	global $smarty;
	global $mode;
	global $test_type;
	global  $db;
	$smarty->assign("test_type",$test_type->test_type_array);
	if (isset($mode) && !empty($mode)) 
		$smarty->assign("mode",$mode);
	$smarty->assign("mode_search",$_SESSION['mode_search']);
	$smarty->assign("main","test_type_detail");
	$smarty->display("home.tpl");
}
?>