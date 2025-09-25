<?php
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$mt=new batch_production();

main();

function main()
{	
	global $smarty;
	global  $mt;
	
	$mr = $mt->select_single_rs("$mt->MATERIAL_MASTER mm,$mt->MATERIAL_RECEIVE mr","mm.id as mat_id,mm.material_name,mr.*","WHERE mm.id=mr.material_master_id and mr.material_code = '".trim($_REQUEST['material_code'])."'");
	$mr['qty_received']=$mt->numberFormatIfDecimal($mr['qty_received']);
	$bmu=$mt->select_result_set("plan_batch_basic_info bbi, plan_batch_material_info pbmi, batch_status_master bsm",""," WHERE bbi.id=pbmi.batch_id AND pbmi.mat_code='".trim($_REQUEST['material_code'])."' AND bsm.id=bbi.batch_status_id AND bbi.batch_status_id='5'","*"); 
	
	$total_used_batch_qty=0;
	$inventory_unit="";
	for($i=0;$i<count($bmu);$i++)
	{
		$bmu[$i]['bom_qty_per_item_unit']=$mt->getUnitName($bmu[$i]['bom_qty_per_item_unit']);
		$bmu[$i]['total_used_qty']=$mt->numberFormatIfDecimal($bmu[$i]['total_used_qty']);
		$bmu[$i]['total_used_qty_iu']=$mt->getConversion($bmu[$i]['total_used_qty'],$bmu[$i]['inventory_unit_type'],$bmu[$i]['inventory_qty_unit'], $bmu[$i]['bom_unit_type'],$bmu[$i]['bom_qty_per_item_unit'],$bmu[$i]['sgcf']);
		$bmu[$i]['total_used_qty_iu']=$mt->numberFormatIfDecimal($bmu[$i]['total_used_qty_iu']);
		
		$total_used_batch_qty+=$bmu[$i]['total_used_qty_iu'];
		$inventory_unit=$bmu[$i]['inventory_qty_unit'];
		
	}
	$total_yeild=($total_used_batch_qty/$mr['qty_received'])*100;
	$total_yeild=round($total_yeild,2);
	
	$smarty->assign('batch_material_usage',$bmu);
	$smarty->assign('mr',$mr);
	$smarty->assign('total_used_batch_qty',$total_used_batch_qty);
	$smarty->assign('inventory_unit',$inventory_unit);
	$smarty->assign('total_yeild',$total_yeild);
	
	/******************* For Assign Location*******************/
	$smarty->assign('material_code',$_REQUEST['material_code']);

	if(isset($_REQUEST['batch_id'])){
	    $smarty->assign('batch_id',$_REQUEST['batch_id']);
	}
	$smarty->assign('material_type',$_REQUEST['material_type']);
	$smarty->assign('batch_code',$_REQUEST['batch_code']);
	$smarty->assign("title","Material Yield");
	/******************* For Re Assign Location*******************/
	$smarty->display("batch_production/material_yield.tpl");
}
echo  ob_get_clean();
?>

