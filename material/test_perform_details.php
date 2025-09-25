<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/test.php";

if(isset($_REQUEST['id']))
{
	$test=new test($_REQUEST['id']);
	$smarty->assign("title","Edit Ingredient");
	$mode="edit";
}
else
{
	$test=new test();
	$smarty->assign("title","Add New Ingredient");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$test->save_test($_POST['mode']);
		header("location: test_perform_details.php?id=".$test->test_id);
	}
	elseif($_POST['mode']=="edit")
	{
		$test->save_test($_POST['mode']);
		header("location: test_perform_details.php?id=".$test->test_id);
	}
	elseif($_POST['mode']=="delete")
	{
		$test->delete_test($_POST['mode']);
		header("location: test_perform_details.php");
	}
}

main();

function main(){
	global $smarty;
	global $mode;
	global $test;
	$smarty->assign("test",$test->test_array);
	$smarty->assign("test_type",$test->select_result_set("$test->TEST_TYPE_MASTER"));
	if (isset($mode) && !empty($mode)) 
		$smarty->assign("mode",$mode);
	$smarty->assign("mode_search",$_SESSION['mode_search']);
	$smarty->assign("title","Test Details");
	$smarty->assign("main","performtestdetail");
	$smarty->display("home.tpl");
}
?>