<?php
session_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/phpmailer.php";
include "../includes/class/common_class_function.php";
include "../includes/class/shipments.php";
include "../includes/class/batch_production.php";
include "../includes/class/pagination/Paginated.php";
include "../includes/class/pagination/DoubleBarLayout.php";

/*
$batch=new batch_production();

main();

function main()
{
	global $smarty;
	global $batch;
		
	$porder=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO as pb,$batch->MATERIAL_RECEIVE mr","ORDER BY mr.date_received","where pb.batch_code=mr.material_code and pb.batch_status_id=5 AND pb.converted_to_material=1 and mr.material_code like 'W%'","pb.*,mr.material_code");
	
		if(is_array($porder))
		{
			echo "Total Batch Converted to Material ". count($porder)."<br/>";
			for($i=0;$i<count($porder);$i++)
			{
			$porder[$i]['actual_cost'] = $batch->getBatchMaterialCost($porder[$i]['material_code']);
			echo "Material Code : ". $porder[$i]['material_code'] . " Batch id :" . $porder[$i]['id']. " Batch cost :" . $porder[$i]['actual_cost']."<br/>";
			
			//$fieldname="batch_id,material_code,batch_cost";
			//$values="'" . $porder[$i]['id'] ."','". $porder[$i]['material_code'] ."','" . $porder[$i]['actual_cost'] . "'";
			
			//$did = $batch->insertRec("batch_cost",$fieldname,$values);
			}
		}
	
	$porder=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO as pb,$batch->MATERIAL_RECEIVE mr","ORDER BY mr.date_received","where pb.batch_code=mr.material_code and pb.batch_status_id=5 AND pb.converted_to_material=1 and mr.material_code like 'R%'","pb.*,mr.material_code");
	
		if(is_array($porder))
		{
			echo "Total Batch Converted to Material ". count($porder)."<br/>";
			for($i=0;$i<count($porder);$i++)
			{
			$porder[$i]['actual_cost'] = $batch->getBatchMaterialCost($porder[$i]['material_code']);
			echo "Material Code : ". $porder[$i]['material_code'] . " Batch id :" . $porder[$i]['id']. " Batch cost :" . $porder[$i]['actual_cost']."<br/>";
			
			//$fieldname="batch_id,material_code,batch_cost";
			//$values="'" . $porder[$i]['id'] ."','". $porder[$i]['material_code'] ."','" . $porder[$i]['actual_cost'] . "'";
			
			//$did = $batch->insertRec("batch_cost",$fieldname,$values);
			}
		}
		//$porder=$porderInfoArray;
		
		//print_r($porder);

}
ob_end_flush();
*/
?>
