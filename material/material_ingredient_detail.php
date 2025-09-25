<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_ingredient.php";

if(isset($_REQUEST['id']))
{
	$material_ingredient=new material_ingredient($_REQUEST['id']);
	$smarty->assign("title","Edit Material's Ingredient");
	$mode="edit";
}
else
{
	$material_ingredient=new material_ingredient();
	$smarty->assign("title","Add New Material's Ingredient");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$material_ingredient->save_material_ingredient($_POST['mode']);
		header("location: material_ingredient_detail.php?id=".$material_ingredient->material_ingredient_id);
	}
	elseif($_POST['mode']=="edit")
	{
		$material_ingredient->save_material_ingredient($_POST['mode']);
		header("location: material_ingredient_detail.php?".$_SERVER['QUERY_STRING']);
	}
	elseif($_POST['mode']=="delete")
	{
		$material_ingredient->delete_material_ingredient($_POST['mode']);
		header("location: material_ingredient.php");
	}
}

main();

function main(){
	global $smarty;
	global $mode;
	global $material_ingredient;
	$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
	$smarty->assign("page",$_REQUEST['page']);
	$smarty->assign("materials",$material_ingredient->select_result_set("material_master","order by id","","*"));
	$smarty->assign("ingredients",$material_ingredient->select_result_set("ingredient_master","order by id","","*"));
	$smarty->assign("material_ingredient",$material_ingredient->material_ingredient_array);
	if (isset($mode) && !empty($mode)) $smarty->assign("mode",$mode);
	$smarty->assign("main","material_ingredient_detail");
	$smarty->display("home.tpl");
}
?>