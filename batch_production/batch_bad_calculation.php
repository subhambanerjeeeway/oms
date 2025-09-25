<?
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";

$batch=new batch_production();

$sql_basic_info=$batch->select_single_rs("$batch->BATCH_MATERIAL_USAGE bmu","good,defective,dropped,other,bad,material_use_unit,initial_inventory,inventory_qty_unit,material_info_id,remaining_inventory,previous_bad_excess"," WHERE bmu.material_info_id='".$_REQUEST['material_info_id']."'");

$sql_basic_info['totalUsed'] = $sql_basic_info['good'] + $sql_basic_info['defective'] + $sql_basic_info['dropped'] + $sql_basic_info['other'];

$sql_basic_info['material_use_unit_name']=$batch->getUnitName($sql_basic_info['material_use_unit']);
$sql_basic_info['material_use_unit_type']=$batch->getUnitTypeName($sql_basic_info['material_use_unit']);

$sql_basic_info['inventory_qty_unit_name']=$batch->getUnitName($sql_basic_info['inventory_qty_unit']);
$sql_basic_info['inventory_qty_unit_type']=$batch->getUnitTypeName($sql_basic_info['inventory_qty_unit']);

$sql_scgf_info = $batch->select_single_rs("plan_batch_material_info", "sgcf,mat_master_id,batch_id,mat_code"," WHERE id='".$sql_basic_info['material_info_id']."'");

$sql_basic_info['scgf']=$sql_scgf_info['sgcf'];
$sql_basic_info['mat_master_id']=$sql_scgf_info['mat_master_id'];
$sql_basic_info['batch_id']=$sql_scgf_info['batch_id'];


$prev_remaining_inventory = $sql_basic_info['remaining_inventory'];

$sql_material_recieve = $batch->select_single_rs("$batch->MATERIAL_RECEIVE","*","WHERE material_code = '".$sql_scgf_info['mat_code']."'");
			
$initial_actual_material_received = $batch->numberFormatIfDecimal($sql_material_recieve['qty_received']);

$sql_basic_info['inventory_qty']=$batch->numberFormatIfDecimal($sql_material_recieve['inventory_qty']);

$sql_basic_info['initial_inventory']=$batch->numberFormatIfDecimal($sql_material_recieve['inventory_qty']); // here initial quanity is inventory qty

if($_REQUEST['mode']=="update")
{
	$total=($_REQUEST['good']+$_REQUEST['bad']);


	$converted_total = $batch->getConversion($total,$sql_basic_info['material_use_unit_type'],$sql_basic_info['material_use_unit_name'],$sql_basic_info['inventory_qty_unit_type'],$sql_basic_info['inventory_qty_unit_name'],$sql_basic_info['scgf']);
	$converted_total = $batch->numberFormatIfDecimal($converted_total);

	//$remaining_inventory = $sql_basic_info['initial_inventory'] - $converted_total - $sql_basic_info['previous_bad_excess'];

	$remaining_inventory = $sql_basic_info['initial_inventory'] - $converted_total;

	$batchYeild = 0;
	$overallYeild = 0;
	if($remaining_inventory <= 0){
		/*$batchYeild = $batch->numberFormatIfDecimal($converted_total / $sql_basic_info['initial_inventory']) * 100; */

		$batchYeild=$batch->numberFormatIfDecimal($_REQUEST['good']/$total) * 100;

		//$sql_material_info[$i]['overall']=$batch->numberFormatIfDecimal((($sql_material_info[$i]['inventory_qty']-0)+$sql_material_info[$i]['qty_to_run_batch'])/$sql_material_info[$i]['inventory_qty']);
	
		$overallYeild = $batch->numberFormatIfDecimal((($initial_actual_material_received-$sql_basic_info['initial_inventory'])+$converted_total)/$initial_actual_material_received) * 100;
	}
	else{
		$batchYeild=$batch->numberFormatIfDecimal($_REQUEST['good']/$total) * 100;
		$overallYeild = 'N/A';
	}
	
	/****** Updating the inprocess inventory ***** if there is any changes in the inventory********/
	
	/**** According to the new batch calculation only in-process qty shall be deducted (N = (R' - XM) + T) -By Abhishek ****/
	
	$prev_total_converted = $batch->getConversion($sql_basic_info['totalUsed'],$sql_basic_info['material_use_unit_type'],$sql_basic_info['material_use_unit_name'],$sql_basic_info['inventory_qty_unit_type'],$sql_basic_info['inventory_qty_unit_name'],$sql_basic_info['scgf']);
	$prev_total_converted = $batch->numberFormatIfDecimal($prev_total_converted);
	
	$new_inproc_qty = (($sql_material_recieve['in_production_qty']-$prev_total_converted)+ $converted_total);
	$new_inproc_qty = $batch->numberFormatIfDecimal($new_inproc_qty);
				
	$field_name = array("in_production_qty");

	$value = array($new_inproc_qty);

	$where = " WHERE material_code='".$sql_material_recieve['material_code']."'";

	$batch->modRec("$batch->MATERIAL_RECEIVE", $field_name, $value, $where);
	
	//$sql_basic_info['totalUsed']

        //echo "($initial_actual_material_received-".$sql_basic_info['initial_inventory'].")+$converted_total/$initial_actual_material_received)) * 100";


	$field=array("defective","dropped","other","bad","total","remaining_inventory", "batch", "overall");

	$value=array("'".$_REQUEST['defective']."'","'".$_REQUEST['dropped']."'","'".$_REQUEST['other']."'","'".$_REQUEST['bad']."'","'".$total."'","'".$remaining_inventory."'","'".$batchYeild."'","'".$overallYeild."'");

	$where=" WHERE material_info_id='".$_REQUEST['material_info_id']."'";

	$batch->modRec("$batch->BATCH_MATERIAL_USAGE",$field,$value,$where);


	



	/*
	// not require to affect the next material of same material id
	if($remaining_inventory < 0){
	    $sql_last_batch_material_info = $batch->select_single_rs("plan_batch_material_info", "MAX(id) material_info_id"," WHERE mat_master_id='".$sql_basic_info['mat_master_id']."' and batch_id='".$sql_basic_info['batch_id']."' and id NOT IN('".$sql_basic_info['material_info_id']."') ");

	    $sql_next_basic_info = $batch->select_single_rs("$batch->BATCH_MATERIAL_USAGE bmu","good,defective,dropped,other,bad,material_use_unit,initial_inventory,inventory_qty_unit,material_info_id,remaining_inventory,previous_bad_excess,usage_id"," WHERE bmu.material_info_id='".$sql_last_batch_material_info['material_info_id']."'");


	    $sql_next_basic_info['remaining_inventory'] = $sql_next_basic_info['remaining_inventory'] - (abs($remaining_inventory)-$sql_next_basic_info['previous_bad_excess']);

	    $sql_next_basic_info['previous_bad_excess'] = $sql_next_basic_info['previous_bad_excess'] + abs($remaining_inventory);

	    

	    $batch->modRec("$batch->BATCH_MATERIAL_USAGE",array("previous_bad_excess", "remaining_inventory"),array("'".$sql_next_basic_info['previous_bad_excess']."'", "'".$sql_next_basic_info['remaining_inventory']."'")," WHERE usage_id='".$sql_next_basic_info['usage_id']."'");


	    
	} elseif($prev_remaining_inventory < $remaining_inventory){
	    $sql_last_batch_material_info = $batch->select_single_rs("plan_batch_material_info", "MAX(id) material_info_id"," WHERE mat_master_id='".$sql_basic_info['mat_master_id']."' and batch_id='".$sql_basic_info['batch_id']."' and id NOT IN('".$sql_basic_info['material_info_id']."') ");

	    $sql_next_basic_info = $batch->select_single_rs("$batch->BATCH_MATERIAL_USAGE bmu","good,defective,dropped,other,bad,material_use_unit,initial_inventory,inventory_qty_unit,material_info_id,remaining_inventory,previous_bad_excess,usage_id"," WHERE bmu.material_info_id='".$sql_last_batch_material_info['material_info_id']."'");

	    $sql_next_basic_info['remaining_inventory'] = $sql_next_basic_info['remaining_inventory'] + abs(abs($prev_remaining_inventory)-abs($remaining_inventory));

	    $sql_next_basic_info['previous_bad_excess'] = $sql_next_basic_info['previous_bad_excess'] - abs(abs($prev_remaining_inventory)-abs($remaining_inventory));

	    $batch->modRec("$batch->BATCH_MATERIAL_USAGE",array("previous_bad_excess", "remaining_inventory"),array("'".$sql_next_basic_info['previous_bad_excess']."'", "'".$sql_next_basic_info['remaining_inventory']."'")," WHERE usage_id='".$sql_next_basic_info['usage_id']."'");
	}*/




//die();
	header("location: finish_batch.php?batch_id=".$_REQUEST['batch_id']."&mode=edit&color=D5&sub_color=D51");
}
$save = (isset($_GET['save']))?$_GET['save']:1;
$smarty->assign("save",$save);
$smarty->assign("basic_info",$sql_basic_info);
$smarty->assign("title","Batch Finish Bad Material Calculation");
$smarty->display("batch_production/batch_bad_calculation.tpl");
?>