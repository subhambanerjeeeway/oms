<?php
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$batch=new batch_production();

	$mode=$_REQUEST['mode'];

		if($_POST)
		{
			
			if($_POST["mode"] == "assign")
			{
				
			
					        
			/******** Saving the Material to the Batch **********/
			
			
			$batch_id=$_REQUEST['batch_id'];
			$item_id=$_REQUEST['item_id'];
			$mat_code = $_REQUEST['material_code'];
			
			
			//***** Adjusting the inventory stock start ******//
			
			$totalConsumptionDiff = ((float) $_REQUEST['inventory_qty_final']) - ((float) $_REQUEST['balance_final']);
			
			$inProductionQuantity = ((float) $_REQUEST['in_production_qty_final']) + $totalConsumptionDiff;
			$inProductionQuantity = ($inProductionQuantity < 0) ? 0:$inProductionQuantity;
			$inProductionQuantity = $batch->numberFormatIfDecimal($inProductionQuantity);
	
			
			$field_name = array("in_production_qty");
			$value = array($inProductionQuantity);
			$where = " WHERE material_code='".trim($mat_code)."'";
			$batch->modRec("$batch->MATERIAL_RECEIVE", $field_name, $value, $where);
			
			//***** Adjusting the inventory stock ends ******//
			
			//************************Insert into batch_final_material_list**************************
			$field_final_material_list="batch_id,material_id,mat_code,inventory_required,material_receive_id,bom_qty,inventory_qty,used,balance";
			$value_final_material_list="'".$batch_id."','".$_REQUEST['mat_master_id_final']."','".$mat_code."','".$_REQUEST['used_final']."','".$_REQUEST['material_receive_id']."','".$_REQUEST['bom_qty_per_item']."','".$_REQUEST['inventory_qty_final']."','".$_REQUEST['used_final']."','".$_REQUEST['balance_final']."'";
			$batch->insertRec("$batch->BATCH_FINAL_MATERIAL_LIST",$field_final_material_list,$value_final_material_list);
			//***********************Insert into batch_final_material_list***************************//
			
			//**********************Insert into batch_inventory_qty**********************************//
			$field_inventory="item_id,batch_id,material_id,material_code,inventory_qty,production_qty,remaining_qty,modified_by,modified_on";
			$value_inventory="'".$item_id."','".$batch_id."','".$_REQUEST['mat_master_id_final']."','".$mat_code."','".$_REQUEST['inventory_qty_final']."','".$_REQUEST['used_final']."','".$_REQUEST['balance_final']."','".$_SESSION['logged_in_user_name']."','".time()."'";
			$batch->insertRec("$batch->BATCH_INVENTORY_QTY",$field_inventory,$value_inventory);
			//**********************Insert into batch_inventory_qty**********************************//
			
			/********************************Update plan_batch_material_info Table****************/
		
			$field_material="batch_id,mat_master_id,material_type,sgcf,mat_name,mat_code,inventory_qty,inventory_qty_unit,inventory_unit_type,qc_qty,pending_receive_qty,bom_qty_per_item,bom_qty_per_item_unit,bom_unit_type,qty_to_run_batch,qty_to_run_batch_unit,short_or_excess,short_or_excess_unit,modified_by,modified_on,reason";
			$value_material="'".$batch_id."','".$_REQUEST['mat_master_id_final']."','".$_REQUEST['material_type']."','".$_REQUEST['sgcf']."','".$_REQUEST['mat_name']."','".$mat_code."','".$_REQUEST['inventory_qty_final']."','".$_REQUEST['inventory_qty_unit']."','".$_REQUEST['inventory_unit_type']."','".$_REQUEST['qc_qty']."','".$_REQUEST['pending_receive_qty']."','".$_REQUEST['bom_qty_per_item']."','".$_REQUEST['bom_qty_per_item_unit']."','".$_REQUEST['bom_qty_per_item_unit_type']."','".$_REQUEST['used_final']."','".$_REQUEST['bom_qty_per_item_unit']."','".$_REQUEST['balance_final']."','".$_REQUEST['inventory_qty_unit']."','".$_SESSION['logged_in_user_name']."','".time()."','Added material at final stage for adjustment.'";
			$batch->insertRec("$batch->PLAN_BATCH_MATERIAL_INFO",$field_material,$value_material);
				
			/********************************Update plan_batch_material_info Table****************/
			
			$material_info_id=mysql_insert_id();
			
			/***************** Insert Into the Batch material Usage *******************/
			
			
			$field_material_usage="material_info_id,good,defective,dropped,other,bad,total,material_use_unit,previous_bad_excess,remaining_inventory,initial_inventory,inventory_qty_unit,batch,overall,is_active";
			$value_material_usage="'".$material_info_id."','".$_REQUEST['used_final']."','0.00000','0.00000','0.00000','0.00000','".$_REQUEST['used_final']."','".$_REQUEST['bom_qty_per_item_unit']."','0.00000','".$_REQUEST['balance_final']."','".$_REQUEST['inventory_qty_final']."','".$_REQUEST['inventory_qty_unit']."','100','N/A','Y'";
			$batch->insertRec("$batch->BATCH_MATERIAL_USAGE",$field_material_usage,$value_material_usage);
			
			
			/**************************************************************************/
			
			/********* Saving material to batch End ***********/
			header("location:../batch_production/finish_batch.php?batch_id=$_REQUEST[batch_id]&page_action=batch&mode=edit");
			}
			else
			{
				
				/******** Remove materials from the batch Batch **********/
				$batch_id=$_REQUEST['batch_id'];
				$batch_code=$_REQUEST['batch_code'];
				$mat_code = $_REQUEST['material_code'];
				$plan_material_id=$_REQUEST['plan_material_id'];
				
				$usedMaterial = $batch->select_single_rs("$batch->BATCH_MATERIAL_USAGE bmu, $batch->PLAN_BATCH_MATERIAL_INFO pbmi, $batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->MATERIAL_RECEIVE as mr","pbmi.id, pbmi.batch_id, pbbi.batch_code, pbmi.mat_master_id, pbmi.mat_code, bmu.total, bmu.material_use_unit , bmu.inventory_qty_unit, mr.*"," WHERE bmu.material_info_id =pbmi.id
	AND pbmi.batch_id=pbbi.id AND pbmi.batch_id='".$batch_id."' AND pbmi.mat_code=mr.material_code AND mr.material_code='".trim($mat_code)."' AND bmu.material_info_id='".$_REQUEST['plan_material_id']."'");
				
				//print_r($usedMaterial);
				//exit(0);

	    
	$changeQuantity=$batch->getConversion($usedMaterial['total'],$batch->getUnitTypeName($usedMaterial['inventory_qty_unit']),$batch->getUnitName($usedMaterial['inventory_qty_unit']),$batch->getUnitTypeName($usedMaterial['material_use_unit']),$batch->getUnitName($usedMaterial['material_use_unit']),$usedMaterial['specific_gravity']);
	 
	    
	$inProductionQuantity = $usedMaterial['in_production_qty'] - $changeQuantity; 
	$inProductionQuantity = ($inProductionQuantity < 0) ? 0:$inProductionQuantity;
	$inProductionQuantity = $batch->numberFormatIfDecimal($inProductionQuantity);
	
	   
	   // echo $usedMaterial['in_production_qty']." - ".$changeQuantity." = ".$inProductionQuantity;
	   // print_r($usedMaterial);
	   //	exit(0);
	
				
				//***** Adjusting the inventory stock start ******//
				$field_name = array("in_production_qty");
				$value = array($inProductionQuantity);
				$where = " WHERE material_code='".trim($mat_code)."'";
				$batch->modRec("$batch->MATERIAL_RECEIVE", $field_name, $value, $where);
				//***** Adjusting the inventory stock ends ******//
				
				$batch->deleteRec_updated("$batch->BATCH_FINAL_MATERIAL_LIST"," where batch_id='".$batch_id."' and mat_code='".$mat_code."'");
				$batch->deleteRec_updated("$batch->BATCH_INVENTORY_QTY"," where batch_id='".$batch_id."' and material_code='".$mat_code."'");
				$batch->deleteRec_updated("$batch->PLAN_BATCH_MATERIAL_INFO"," where id='".$plan_material_id."'");
				$batch->deleteRec_updated("$batch->BATCH_MATERIAL_USAGE"," where material_info_id='".$plan_material_id."'");
				
				/********* Return to batch screen ***********/
				header("location:../batch_production/finish_batch.php?batch_id=$_REQUEST[batch_id]&page_action=batch&mode=edit");
				
			}

		}


main();

function main()
{	
	global $smarty;
	global  $batch;
	
	
	if($_REQUEST['mode'] == "assign")
	{
	
		/******************** Assigning Material info **********/
		//mm.material_name,mr.material_master_id,mr.inventory_qty,mr.in_production_qty,mr.material_code as material_code,mr.id as material_receive_id,vm.vendor_name as vendor_name
		$mat_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO AS pbbi,$batch->BOM AS bom,$batch->MATERIAL_MASTER AS mm,$batch->MATERIAL_CATEGORY_MASTER AS mcm,$batch->MATERIAL_RECEIVE AS mr,$batch->VENDOR_MASTER as vm, $batch->VENDOR_MATERIALS vmm"," GROUP BY mr.material_code ORDER BY bom.material_type","WHERE mm.id=mr.material_master_id AND vm.id=mr.vendor_id AND bom.material_master_id=mm.id AND bom.item_master_id=pbbi.item_id AND mm.material_category_id=mcm.id AND mr.inventory_qty > 0 AND mr.material_code not in ( Select mat_code from $batch->PLAN_BATCH_MATERIAL_INFO where mat_master_id='".$_REQUEST['matid']."' AND batch_id='".$_REQUEST['batch_id']."') AND mr.material_master_id='".$_REQUEST['matid']."' AND pbbi.id='".$_REQUEST['batch_id']."' AND vmm.vendor_id=vm.id AND vmm.material_master_id=mm.id",
						 "mm.material_name,mr.vendor_id,mr.material_master_id,mr.inventory_qty,mr.in_production_qty,mr.material_code as material_code,mr.id as material_receive_id,vm.vendor_name as vendor_name,bom.qty as bom_qty_per_item,bom.unit_id as bom_qty_per_item_unit,bom.material_type,pbbi.id as batch_id,vmm.fix_costBasis_unit as inventory_qty_unit,mr.remaining_qty as pending_receive_qty");
		
		
		//Fetching the Pending QC information for each material
		
		for($i=0;$i<count($mat_info);$i++)
		{
			$material_receive_info=$batch->select_result_set("$batch->PO_DELIVERY_RECEIVER AS pdr ,$batch->MATERIAL_RECEIVE mr LEFT JOIN $batch->MATERIAL_MASTER mm ON  mr.material_master_id=mm.id",""," WHERE pdr.id=mr.delivery_receiver_id and pdr.material_receive='Y' and mm.id='".$_REQUEST['matid']."' and mr.material_code='".$mat_info[$i]['material_code']."'","mr.id as mrid,mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qty_accepted,mr.remaining_qty,mr.qc_status,mr.po_id,mr.sold_out,mr.inventory_qty,mr.exp_date,mr.delivery_receiver_id,mr.qc_material_or_not,mr.specific_gravity,mr.conversion_factor,mr.in_production_qty"); 
			
			//print_r($material_receive_info);
					
			foreach($material_receive_info as $result_info)
			{
	
				$inventory_qty=0;
				if($result_info['qc_status'] == 6)
				{
					$inventory_qty=$result_info['inventory_qty'];
				}
				$mat_info[$i]['inv_qty']=number_format($inventory_qty, 5, '.', '');
				
				$qc_qty=0;
				if($result_info['qc_material_or_not'] == "Y")
				{ 
					if($result_info['qc_status'] < 6)
					{
						$qc_qty=$result_info['inventory_qty'];
					}
					else
					{
						$qc_qty=0;
					}
				}
				$mat_info[$i]['qc_qty']=number_format($qc_qty, 5, '.', '');
				
				$mat_info[$i]['sgcf']=($result_info['specific_gravity'] > 0 ) ? $result_info['specific_gravity']:$result_info['conversion_factor'];
				
				$mat_info[$i]['qc_qty']=number_format($qc_qty, 5, '.', '');
	
			}
			
			
			
			
			$mat_info[$i]['bom_unit_type'] = $batch->getUnitTypeName($mat_info[$i]['inventory_qty_unit']);
			
			$mat_info[$i]['bom_unit_name'] = $batch->getUnitName($mat_info[$i]['inventory_qty_unit']);
			
			$mat_info[$i]['inventory_unit_type'] = $batch->getUnitTypeName($mat_info[$i]['inventory_qty_unit']);
			
			$mat_info[$i]['inventory_unit_name'] = $batch->getUnitName($mat_info[$i]['inventory_qty_unit']);
			
			$mat_info[$i]['mat_name'] = addslashes($mat_info[$i]['material_name']);
				
					
		}
		
		//echo "<pre>";
		//print_r($mat_info);
		//echo "</pre>";
		$smarty->assign('material_name',$mat_info[0]['material_name']);
		$smarty->assign('material_info',$mat_info);

		$smarty->assign('material_code',$_REQUEST['mate_code']);

		$smarty->assign('material_id',$_REQUEST['matid']);
		$smarty->assign('inv_unit',$_REQUEST['inv_unit']);
		$smarty->assign('return_url',$_REQUEST['return_url']);
		$smarty->assign("mode",$_REQUEST['mode']);

		$smarty->assign('page',$_REQUEST['page']);
		$smarty->assign('qcid',$_REQUEST['qcid']);
		if(isset($_REQUEST['batch_id'])){
		    $smarty->assign('batch_id',$_REQUEST['batch_id']);
		}
		$smarty->assign('batch_code',$_REQUEST['batch_code']);
		$smarty->assign('batch_item_qty',$_REQUEST['batch_item_qty']);
		$smarty->assign('item_id',$_REQUEST['item_id']);
		$smarty->assign("title","Add Material");
	}
	else
	{
		$batch_id=$_REQUEST['batch_id'];
		$mat_code = $_REQUEST['matid'];
		
		$usedMaterial = $batch->select_single_rs("$batch->BATCH_MATERIAL_USAGE bmu, $batch->PLAN_BATCH_MATERIAL_INFO pbmi, $batch->PLAN_BATCH_BASIC_INFO pbbi","count(bmu.usage_id) as material_count"," WHERE bmu.material_info_id =pbmi.id
	AND pbmi.batch_id=pbbi.id AND pbmi.batch_id='".$batch_id."' AND pbmi.mat_master_id='".trim($mat_code)."'");
		
		$smarty->assign('material_count',$usedMaterial['material_count']);
		$smarty->assign('material_code',$_REQUEST['mate_code']);
		$smarty->assign('plan_material_id',$_REQUEST['mate_id']);
		$smarty->assign('material_id',$_REQUEST['matid']);
		$smarty->assign("mode",$_REQUEST['mode']);
		$smarty->assign('batch_id',$_REQUEST['batch_id']);
		$smarty->assign('batch_code',$_REQUEST['batch_code']);
		$smarty->assign("title","Remove Material");
		
	}

	$smarty->display("batch_production/final_material_assign.tpl");
}
echo  ob_get_clean();
?>

