<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";
	
$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));

$batch=new batch_production();

if($_REQUEST['mode']=="request_label_add")
{
	$batch->add_new_label_info();
	$gn->add_notes($_REQUEST['batch_id']);
	header("location: batch_production.php?page_action=batch&color=D2&batch_id=".$_REQUEST['batch_id']);
}
elseif($_REQUEST['mode']=="request_label_edit")
{
	$batch->edit_new_label_info();
	$gn->add_notes($_REQUEST['batch_id']);
	header("location: request_labels.php?&color=D2&batch_id=".$_REQUEST['batch_id']);
}
else
{
	main();
}


function main()
{
	global $smarty;
	global $batch;
	global $gn;
	
	/**********************Get General Note Info******************/
	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['batch_id']));
	/**********************Get General Note Info******************/

	$smarty->assign("all_item",$batch->all_items); //fetching all item info

	$sql_batch_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi","*","where pbbi.id='".$_REQUEST['batch_id']."'");
	$smarty->assign("basic_info",$sql_batch_info); //fetching plan batch info

	$item_deatils=$batch->select_single_rs("$batch->ITEM_MASTER im LEFT JOIN $batch->COSTBASIS_MASTER cbm on cbm.id=im.item_unit_id","im.item,im.item_size,cbm.name,im.item_number","where im.id='".$sql_batch_info['item_id']."'"); 
	$smarty->assign("item_details",$item_deatils); //fetching plan batch item info

	$sql_batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM pbbi","*","where pbbi.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("sql_batch_room",$sql_batch_room); //fetching production room info

	$sql_batch_material=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO AS pbmi,$batch->BOM AS bom,$batch->PLAN_BATCH_BASIC_INFO AS pbbi,$batch->MATERIAL_MASTER AS mm,$batch->MATERIAL_CATEGORY_MASTER AS mcm,$batch->MATERIAL_RECEIVE AS mr"," GROUP BY pbmi.mat_code ORDER BY bom.material_type"," WHERE pbmi.batch_id=pbbi.id AND pbmi.mat_master_id=bom.material_master_id AND bom.item_master_id=pbbi.item_id AND bom.material_master_id=mm.id AND mm.material_category_id=mcm.id AND mr.material_master_id=mm.id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","pbmi.*,bom.material_type,mcm.id AS mcmid,mr.exp_date");

	$smarty->assign("batch_mat",$sql_batch_material); //fetching batch material info


	$sql_batch_label=$batch->select_single_rs("$batch->BATCH_LABEL_INFO bli","*","where bli.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("batch_label_info",$sql_batch_label); //fetching Batch Label info
	
	$smarty->assign("tot_received",$tot_received);
	$smarty->assign("material_name",$material_name);
	$smarty->assign("materials_total_info",$materials_total_info);
	$smarty->assign("material_qty_plan",$sql_qty_plan);
	
	$_SESSION['tab_menu'] = "batch";
	$smarty->assign("title","Request Labels");
	$smarty->assign("main","request_labels");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

