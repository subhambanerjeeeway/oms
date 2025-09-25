<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";

$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));
$_SESSION['tab_menu'] = "batch";

$batch=new batch_production();
if($_POST['mode']=="edit_save")
{
	$last_id=$batch->add_finish_batch("edit");
	$gn->add_notes($_REQUEST['batch_id']);
	header("location: package_batch.php?mode=edit&color=D2&batch_id=".$_REQUEST['batch_id']);
}
elseif($_POST['mode']=="add_new")
{
	
	$last_id=$batch->add_finish_batch_pack("add");
	$gn->add_notes($_REQUEST['batch_id']);
	
}
else
{
	if($_REQUEST['batch_id'])
	{
		main();
	}
	else
	{
		header("location: plan_batch.php");
	}
}



function main()
{
	global $smarty;
	global $batch;
	global $gn;
	$batch_id=$_REQUEST['batch_id'];
	$batch_status_chk=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi","pbbi.batch_status_id","where pbbi.id=$batch_id");
	if($batch_status_chk['batch_status_id'] > 6 && $_REQUEST['mode']!="edit")
	{
		header("location: package_batch.php?batch_id=$batch_id&page_action=batch&color=D2&mode=edit");
	}
	
	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['batch_id']));
	
	$_SESSION['batch_status_chk']=$batch_status_chk['batch_status_id'];
	
	
	$sql_basic_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im","","where pbbi.id=$batch_id and pbbi.item_id=im.id","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.item,im.item_number,im.item_size"); //get batch basic info
	
	$sql_material_info=$batch->select_result_set("$batch->PLAN_BATCH_PACKING_MASTER pbpm,$batch->PLAN_BATCH_PACKED_MATERIAL_INFO pbpmi","order by pbpm.bom_id","where pbpm.batch_id='$batch_id' and pbpm.id=pbpmi.	batch_packing_master_id","pbpmi.mat_master_id,pbpmi.mat_name,pbpmi.mat_code,pbpmi.inventory_qty,pbpmi.qc_qty,pbpmi.pending_receive_qty,pbpmi.bom_qty_per_item,pbpmi.qty_to_run_batch,pbpmi.short_or_excess,pbpmi.converted_qty,pbpmi.inventory_qty_unit,pbpmi.inv_unit_type,pbpmi.run_batch_unit,pbpm.bom_id ");
	foreach($sql_basic_info as $item_info)
	{
		$item_id=$item_info['imid'];
	}
	
	$receive_material_info_qcd=$batch->select_result_set("$batch->MATERIAL_RECEIVE mr","order by mr.material_master_id desc","","mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qc_status,mr.po_id,mr.inventory_qty");
	
	$po_material_qty=$batch->select_result_set("$batch->PURCHASE_ORDER po,$batch->PO_MATERIALS pm","","where po.id=pm.po_id and po.po_status_id='2'","po.id as poid,pm.material_id,pm.qty_ordered");
	
	
	$label_info=$batch->select_result_set("$batch->BATCH_LABEL_INFO vm,$batch->MATERIAL_CATEGORY_MASTER mcm","","where mcm.id=vm.label_category and vm.batch_id ='".$_REQUEST['batch_id']."'","mcm.category_name,vm.label_id,vm.label_name,vm.label_category,vm.Label_code,vm.label_pdf_id,vm.requested_amt,vm.label_tolerance,vm.inventory_qty");

	$back_label=$batch->select_result_set("$batch->BACK_LABEL ","","");
	
	$batch_roll_info=$batch->select_single_rs("$batch->BATCH_LABEL_ROLL_INFO","*"," where batch_id='$batch_id'");
	
	$batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM","*"," where batch_id='$batch_id'");
	

	$sql_room=$batch->select_result_set("$batch->LOCATION_ROOM","order by number"," where room_category_id='1'","id,number");
	
	$sql_carry_qty=$batch->select_result_set("$batch->BATCH_PACKAGE_INVENTORY_QTY","","","inventory_qty,material_code,batch_id");
	$sql_batch_material=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO AS pbmi,$batch->BOM AS bom,$batch->PLAN_BATCH_BASIC_INFO AS pbbi,$batch->MATERIAL_MASTER AS mm,$batch->MATERIAL_CATEGORY_MASTER AS mcm,$batch->MATERIAL_RECEIVE AS mr"," GROUP BY pbmi.mat_code ORDER BY bom.material_type"," WHERE pbmi.batch_id=pbbi.id AND pbmi.mat_master_id=bom.material_master_id AND bom.item_master_id=pbbi.item_id AND bom.material_master_id=mm.id AND mm.material_category_id=mcm.id AND mr.material_master_id=mm.id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","pbmi.*,bom.material_type,mcm.id AS mcmid,mr.exp_date");


	$smarty->assign("batch_mat",$sql_batch_material);
	$smarty->assign("master_id",$_REQUEST['batch_id']);
	$smarty->assign("sql_carry_qty",$sql_carry_qty);
	$smarty->assign("batch_room",$batch_room);
	$smarty->assign("room_id",$batch_room['room_id']);
	$smarty->assign("production_room",$sql_room);
	$smarty->assign("batch_roll_info",$batch_roll_info);
	$smarty->assign("back_label",$back_label);
	$smarty->assign("po_materials",$po_material_qty);
	$smarty->assign("batch_status_chk",$batch_status_chk);
	$smarty->assign("receive_material_info",$receive_material_info_qcd);
	$smarty->assign("project_path",base64_encode(PROJECT_PATH));
	$smarty->assign("label_info1",$label_info);
	$smarty->assign("material_info",$sql_material_info);
	$smarty->assign("basic_info",$sql_basic_info);
	$smarty->assign("title","Packaged Material Quantity Check");
	$smarty->assign("main","pack_qty_check");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>







