<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/ingredient.php";

if(isset($_REQUEST['id']))
{
	$ingredient=new ingredient($_REQUEST['id']);
	$smarty->assign("title","Edit Ingredient");
	$mode="edit";
}
else
{
	$ingredient=new ingredient();
	$smarty->assign("title","Add New Ingredient");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$ingredient->save_ingredient($_POST['mode']);
		header("location: ingredient_detail.php?id=".$ingredient->ingredient_id."&row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']."&page_action=admin&color=T1&sub_color=T11");
	}
	elseif($_POST['mode']=="edit")
	{
		$ingredient->save_ingredient($_POST['mode']);
		header("location: ingredient_detail.php?id=".$ingredient->ingredient_id."&row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']."&page_action=admin&color=T1&sub_color=T11");
	}
	elseif($_POST['mode']=="delete")
	{
		$ingredient->delete_ingredient($_POST['mode']);
		header("location: ingredient.php?row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']."&page_action=admin&color=T1&sub_color=T11");
	}
}

main();

function main(){
	global $smarty;
	global $mode;
	global $ingredient;
	$smarty->assign("ingredient",$ingredient->ingredient_array);
	if (isset($mode) && !empty($mode)) 
		$smarty->assign("mode",$mode);

	$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
	$smarty->assign("page",$_REQUEST['page']);
	$smarty->assign("mode_search",$_SESSION['mode_search']);
	$smarty->assign("main","ingredient_detail");
	$smarty->display("home.tpl");
}
?>