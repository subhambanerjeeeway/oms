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
	
	
	$bmu=$mt->select_single_rs("$mt->MATERIAL_RECEIVE mr","mr.id,mr.material_code,mr.inventory_qty,mr.in_production_qty"," WHERE mr.material_code like '%".trim($_REQUEST['material_code'])."%'"); 
	
	$smarty->assign('bmu',$bmu);	
	/******************* For Assign Location*******************/
	$smarty->assign('material_code',$_REQUEST['material_code']);

	if(isset($_REQUEST['batch_id'])){
	    $smarty->assign('batch_id',$_REQUEST['batch_id']);
	}
	$smarty->assign('material_type',$_REQUEST['material_type']);
	$smarty->assign('batch_code',$_REQUEST['batch_code']);
	$smarty->assign("title","Material Status");
	/******************* For Re Assign Location*******************/
	$smarty->display("batch_production/material_usage.tpl");
}
echo  ob_get_clean();
?>

