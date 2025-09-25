<?php
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$mt=new material_inventory_location();
function getUnitName($id)
{
	$unit=$mt->select_single_rs("$mt->COSTBASIS_MASTER as cbm","name","
	WHERE cbm.id='".$id."'ORDER BY cbm.id DESC","");
	return $unit[0];
}


main();

function main()
{	
	global $smarty;
	global  $mt;
	
	
	$bmu=$mt->select_result_set("plan_batch_basic_info bbi, batch_final_material_list bfml, batch_status_master bsm",""," WHERE bbi.id=bfml.batch_id AND bfml.mat_code='".trim($_REQUEST['material_code'])."' AND bsm.id=bbi.batch_status_id AND (bbi.batch_status_id='1' OR bbi.batch_status_id='2' OR bbi.batch_status_id='3' OR bbi.batch_status_id='4' OR bbi.batch_status_id='7')","bbi.id,bbi.batch_code,bsm.status_name");
	
	$material=$mt->select_single_rs("$mt->MATERIAL_RECEIVE mr","mr.po_id","
	WHERE mr.material_code='".$_REQUEST['material_code']."'","");
	
	$isFreeMaterial=(empty($material['po_id'])) ? 'Y':'N';
	
	$smarty->assign('isFreeMaterial',$isFreeMaterial);
	
	$smarty->assign('batch_material_usage',$bmu);	
	/******************* For Assign Location*******************/
	$smarty->assign('material_code',$_REQUEST['material_code']);

	if(isset($_REQUEST['batch_id'])){
	    $smarty->assign('batch_id',$_REQUEST['batch_id']);
	}
	$smarty->assign('material_type',$_REQUEST['material_type']);
	$smarty->assign('batch_code',$_REQUEST['batch_code']);
	$smarty->assign("title","Material Usage");
	/******************* For Re Assign Location*******************/
	$smarty->display("batch_production/batch_material_usage.tpl");
}
echo  ob_get_clean();
?>

