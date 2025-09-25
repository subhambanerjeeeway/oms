<?php	
//ini_set('display_errors', 1);
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";
include "../includes/class/purchase_order.php";
include "../includes/class/material_receive.php";

$po=new purchase_order();

$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));

$batch=new batch_production();

$sql_batch_status = $batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbb","batch_status_id"," WHERE id=".$_REQUEST["batch_id"]);
$smarty->assign("batch_status_completed",$sql_batch_status["batch_status_id"]);

if($_POST['mode']=="saveActManQty" && isset($_POST['actQtyManu']) && is_numeric($_POST['actQtyManu']))
{
    //print_r($_POST);die();

    /*Updating `plan_batch_basic_info`*/
    $field_name = array("item_qty");
    $value = array($_POST['actQtyManu']);
    $where = " WHERE id='".$_POST['batch_id']."'";
    $batch->modRec("plan_batch_basic_info", $field_name, $value, $where);
  
    for($i=1;$i<=$_POST['rows_count'];$i++){

	$stock_adj_hist = $batch->select_single_rs("$batch->MATERIAL_RECEIVE as mr","mr.inventory_qty, mr.in_production_qty"," WHERE mr.material_code='".trim($_POST['mat_code'.$i])."'");

	$inProductionQuantity = $stock_adj_hist['in_production_qty'];

	$x1 = $_POST['item_qty'];
	$x2 = $_POST['actQtyManu'];
	$y = $_POST['bom_qty_per_item'.$i];
	$xDiff = $x2 - $x1;
	$totalConsumptionDiff = $xDiff * $y;

	$totalConsumptionDiff = $batch->getConversion($totalConsumptionDiff, $_POST['inventory_qty_unit_type'.$i], $_POST['inventory_qty_unit'.$i],$_POST['qty_to_run_batch_unit_type'.$i], $_POST['qty_to_run_batch_unit'.$i],  $_POST['spgt'.$i]);
	$totalConsumptionDiff = round($totalConsumptionDiff, 5);

	$inProductionQuantity = $inProductionQuantity + ($totalConsumptionDiff);
	

	$field_name = array("in_production_qty");
	$value = array($inProductionQuantity);
	$where = " WHERE material_code='".trim($_POST['mat_code'.$i])."'";
	$batch->modRec("$batch->MATERIAL_RECEIVE", $field_name, $value, $where);
	
	$material_deatils = $batch->select_single_rs("material_receive as mr, material_master as mm, vendor_materials as vm","mm.id, mr.material_code, mm.material_name, mr.inventory_qty, vm.vendor_id","where vm.material_master_id = mm.id AND mm.id = mr.material_master_id AND mr.material_code = '".trim($_POST['mat_code'.$i])."'"); 

	/*$status = 'A';
	if($totalConsumptionDiff > 0)
	    $status = 'S';
	$sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`) 
	values(null,'".trim($_POST['mat_code'.$i])."','".$material_deatils['material_name']."','".$material_deatils['vendor_id']."', '".$_REQUEST['qty_to_run_batch_unit'.$i]."', '".( $material_deatils['inventory_qty'] + $totalConsumptionDiff)."', '".$material_deatils['inventory_qty']."','$status', '".abs($totalConsumptionDiff)."','1','".trim($_POST['batch_code'])."','".$_SESSION['loginname']."', ".time().", 'Material quantity updated due to Actual Quantity Manufactured ".trim($_POST['batch_code'])."','Y' )";
	$batch->query($sql);*/


	/*Updating `plan_batch_material_info`*/
	$field_name = array("qty_to_run_batch");
	$value = array($_POST['qty_to_run_batch'.$i]);
	$where = " WHERE batch_id='".$_POST['batch_id']."' and mat_master_id='".$_POST['mat_master_id'.$i]."'";
	$batch->modRec("plan_batch_material_info ", $field_name, $value, $where);

	/*Updating `batch_final_material_list`*/
	$field_name = array("used", "balance");
	$value = array($_POST['qty_to_run_batch'.$i], $_POST['remaining_inventory'.$_POST['matID'.$_POST['mat_master_id'.$i]]] );
	$where = " WHERE batch_id='".$_POST['batch_id']."' and material_id='".$_POST['mat_master_id'.$i]."'";
	$batch->modRec("batch_final_material_list ", $field_name, $value, $where);

	/*Updating `batch_inventory_qty`*/
	$field_name = array("production_qty", "remaining_qty");
	$value = array($_POST['qty_to_run_batch'.$i], $_POST['remaining_inventory'.$_POST['matID'.$_POST['mat_master_id'.$i]]]);
	$where = " WHERE batch_id='".$_POST['batch_id']."' and material_id='".$_POST['mat_master_id'.$i]."'";
	$batch->modRec("batch_inventory_qty ", $field_name, $value, $where);

	/*Updating `batch_inventory_qty`*/
	$field_name = array("good", "remaining_inventory", "total");
	$value = array($_POST['qty_to_run_batch'.$i], $_POST['remaining_inventory'.$_POST['matID'.$_POST['mat_master_id'.$i]]], $_POST['total'.$_POST['matID'.$_POST['mat_master_id'.$i]]]);
	$where = " WHERE material_info_id='".$_POST['matID'.$_POST['mat_master_id'.$i]]."'";
	$batch->modRec("batch_material_usage ", $field_name, $value, $where);

    }
    header("location: finish_batch.php?batch_id=".$_POST['batch_id']."&mode=edit&color=D5&sub_color=D51");
}
elseif($_REQUEST['mode']=="consumeMaterial")
{
		$batch_id=$_REQUEST["batch_id"];
		$batch_code=$_REQUEST["batch_code"];
		$material_code=$_REQUEST["material_code"];
		
		if($batch_id !="" && $batch_code != "" && $material_code!="")
		{
		
			$stock_adj_hist = $batch->select_single_rs("$batch->STOCK_HISTORY_MASTER as shm, $batch->MATERIAL_RECEIVE as mr","mr.inventory_qty, mr.in_production_qty, shm.*"," WHERE mr.material_code = shm.material_code AND shm.batch_code='".trim($_REQUEST["batch_code"])."' AND shm.material_code='".trim($_REQUEST["material_code"])."'");
			if($stock_adj_hist)
			{
			       $inventoryQuantity = $stock_adj_hist['inventory_qty'];
			       $inProductionQuantity = $stock_adj_hist['in_production_qty'];
			       
			       /****** Clear the inventory table ******/
			      $field_name = array("inventory_qty","in_production_qty");
			       $value = array('0.00000', '0.00000');
			       $where = " WHERE material_code='".trim($stock_adj_hist["material_code"])."'";
			       $batch->modRec("$batch->MATERIAL_RECEIVE", $field_name, $value, $where);
			       
			       /******* Clear the batch usage table - remaining-inventory *****/
			      $usage_info=$batch->select_single_rs("$batch->BATCH_MATERIAL_USAGE bmu,$batch->PLAN_BATCH_MATERIAL_INFO pbmi","bmu.usage_id","WHERE bmu.material_info_id=pbmi.id AND pbmi.batch_id='".$batch_id."' AND pbmi.mat_code='".$material_code."'");
			      if($usage_info){
			       $field_name1 = array("remaining_inventory");
			       $value1 = array('0');
			       $where1 = " WHERE usage_id='".trim($usage_info["usage_id"])."'";
			       $batch->modRec("$batch->BATCH_MATERIAL_USAGE", $field_name1, $value1, $where1);
			      }
			       
			       /******** Add a entery to stock Adjustment table *****/
			       $status = 'S';
			       $sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`) 
			       values(null,'".trim($stock_adj_hist['material_code'])."','".$stock_adj_hist['material_name']."','".$stock_adj_hist['vendor_id']."', '".$stock_adj_hist['unit_type']."', '".$stock_adj_hist['inventory_qty']."', '0.00000','$status', '".$stock_adj_hist['inventory_qty']."','1','".trim($stock_adj_hist['batch_code'])."','".$_SESSION['loginname']."', ".time().", 'Material depleted after production after batch ".trim($stock_adj_hist['batch_code'])."','Y' )";
			       $batch->query($sql);
			      
			     

			}	
			header("location: finish_batch.php?batch_id=$batch_id&mode=edit&color=D5&sub_color=D51");
		}
		else
		{
	           echo "Invalid parameter list supplied.";
		   exit(0);   
		}
		
}
elseif($_POST['mode']=="add" || $_POST['mode']=="edit")
{
	$batch_id=$_REQUEST["batch_id"];
	$gn->add_notes($batch_id);
	$gn->add_node_status($batch_id,"has ".$_POST['mode']."ed");

	$last_id=$batch->finish_batch();//die();
	header("location: finish_batch.php?batch_id=$batch_id&mode=edit&color=D5&sub_color=D51");
}
elseif($_REQUEST['mode']=="acceptreject")
{
	$batch_id=$_REQUEST["batch_id"];
	/**
	* get the batch basic info such as batch code,batch item,item qty
	*/
	$sql_basic_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im,$batch->COSTBASIS_MASTER cbm","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,pbbi.lot_no,pbbi.expiry_date,im.id as imid,im.*,cbm.name"," WHERE pbbi.id=$batch_id AND pbbi.item_id=im.id AND im.item_unit_id=cbm.id");
	$batchId = $sql_basic_info['pbid'];
	
	/*
	SELECT 
	pbmi.id, pbmi.batch_id, pbmi.mat_master_id, pbmi.mat_code, bmu.total, bmu.material_use_unit , bmu.remaining_inventory, bmu.initial_inventory, bmu.inventory_qty_unit
	FROM batch_material_usage bmu, plan_batch_material_info pbmi
	WHERE
	bmu.material_info_id =pbmi.id
	AND
	pbmi.batch_id=1
	*/
	$sql_batch_material_info = $batch->select_result_set("$batch->BATCH_MATERIAL_USAGE bmu, $batch->PLAN_BATCH_MATERIAL_INFO pbmi","","WHERE bmu.material_info_id =pbmi.id
	AND pbmi.batch_id='".$batchId."'","pbmi.id, pbmi.batch_id, pbmi.mat_master_id, pbmi.mat_code, bmu.total, bmu.material_use_unit , bmu.remaining_inventory, bmu.initial_inventory, bmu.inventory_qty_unit");

	/*
	 *This adjustment is commented as the final adjustment is done in submitted stage , Accept and Reject only does the inventory operations.
	 *
	 *foreach($sql_batch_material_info as $usedMaterial){
	    //$field_name	=	array("inventory_qty");
	    //$value	=	array("'".$usedMaterial['remaining_inventory']."'");
	    $field_name	=	array("in_production_qty");
	    $value	=	array("'in_production_qty - ".$usedMaterial['total']."'");
	    $where	=	" WHERE material_code='".$usedMaterial['mat_code']."' AND material_master_id='".$usedMaterial['mat_master_id']."'";

	    $batch->modRec("$batch->MATERIAL_RECEIVE",$field_name,$value,$where);

	}
	*/
 
	//print_r($sql_batch_material_info);

	$sql_basic_info['item_qty']=$batch->numberFormatIfDecimal($sql_basic_info['item_qty'],5);
	$sql_basic_info['bonus_qty']=$batch->numberFormatIfDecimal($sql_basic_info['bonus_qty']);
	$sql_basic_info['wastage_tolerance']=$batch->numberFormatIfDecimal($sql_basic_info['wastage_tolerance'],5);
	$week_leo_material_id = 0;


	$quantityTotal = 0;
	if(!$sql_basic_info['isbulk'])
	    $quantityTotal = $sql_basic_info['item_qty'];
	else
	    $quantityTotal = $sql_basic_info['final_item_size'] * $sql_basic_info['item_qty'];


	$batch_code = $sql_basic_info['batch_code'];

	if($sql_basic_info['week_leo_material_id'] != 0)
	  $week_leo_material_id = $sql_basic_info['week_leo_material_id'];
	
	$batchUnit = $sql_basic_info["item_unit_id"];






	$sql_material_info = $batch->select_result_set("$batch->BATCH_MATERIAL_USAGE bmu,$batch->PLAN_BATCH_MATERIAL_INFO pbmi"," ORDER BY bmu.usage_id","WHERE bmu.material_info_id=pbmi.id AND pbmi.batch_id='".$batch_id."'","*,bmu.usage_id as pbmiid");

	
	for($i=0;$i<count($sql_material_info);$i++){
		$sql_material_info[$i]['good'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['good']);
		$sql_material_info[$i]['bad'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['bad']);
		$sql_material_info[$i]['total'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['total']);
		$sql_material_info[$i]['material_use_unit_name'] = $batch->getUnitName($sql_material_info[$i]['material_use_unit']);
		$sql_material_info[$i]['remaining_inventory'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['remaining_inventory']);
		$sql_material_info[$i]['initial_inventory'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['initial_inventory']);
		$sql_material_info[$i]['batch'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['batch']);
		$sql_material_info[$i]['inventory_qty_unit_name']=$batch->getUnitName($sql_material_info[$i]['inventory_qty_unit']);
	}
	

	$gn->add_notes($batch_id);
	$gn->add_node_status($batch_id,"has converted this batch into a material ");

	$field_name=array("finish_status_id");
	$value=array("3");
	$where=" where batch_id='".$_REQUEST['batch_id']."'";
	$batch->modRec("$batch->BATCH_FINISH",$field_name,$value,$where);
	
	if($_REQUEST['btnFinish']=="Reject")
	{
	$field_name=array("batch_status_id");
	$value=array("8");
	$where=" where id='".$_REQUEST['batch_id']."'";
	$batch->modRec("$batch->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);
	}
	else
	{
	$batch->modRec("$batch->PLAN_BATCH_BASIC_INFO",array("batch_status_id"),array("5")," where id='".$_REQUEST['batch_id']."'");
	}

	if($week_leo_material_id > 0){
	  $delivery_receiver_id = $po->save_batch_delivery_receiver_finish_batch($week_leo_material_id);
	  
	  
	  $deliverInfo = $batch->select_single_rs("$batch->PO_DELIVERY_RECEIVER","*","where id='".$delivery_receiver_id."'");


	  /* Code for material receive entry starts here */
	  $table="$batch->MATERIAL_RECEIVE";
	 /*
	  $matCode = 'M'.date('y');
	  $matCode .= getLastThreeDigits();*/

	  $matCode = str_replace('W','M',$sql_basic_info['batch_code']);
	  $fieldname="material_code,material_master_id,delivery_receiver_id,po_id,date_received,form_when_received_id,descr,Product_conforms,manufacturer_id,vendor_id,qty_ordered,qty_rejected,qty_accepted,qty_received,inventory_qty,formula_no,specific_gravity,conversion_factor,date_of_mfg,wl_item_no,exp_date,bulk_expiration_date,lotno,add_certificate,qc_status,room_id,rack_id,shelf_id,slot_id,slot_column,modified_by,modified_on,received_by_id,remaining_qty,material_receive_status_id,supplier_item_number,mfg_date_not_specified";

	  $expiryDate = '';
	  $date = date("Y-m-d");
	  if(date('d') <= 23){
	      $expiryDate = strtotime(date("Y-m-d", strtotime($date)) . " +23 months");
	  } else {
	      $expiryDate = strtotime(date("Y-m-d", strtotime($date)) . " +24 months");
	  }

	  $values="'".$matCode."','".$week_leo_material_id."','".$delivery_receiver_id."','0','".time()."','4','".addslashes($_POST['descr'])."','N','".$_POST['manf_name']."','".$deliverInfo['vendor_id']."','0','0','".$quantityTotal."','".$quantityTotal."','".$quantityTotal."','','1','0','".time()."','','".$expiryDate."','','".$batch_code."','','1','','','','','','0','".time()."','admin','0','2','','".time()."'";
	  /* Code for material receive entry ends here */
	  //print_r($deliverInfo);
	  //echo $values;
	  $did = $batch->insertRec("$batch->MATERIAL_RECEIVE",$fieldname,$values);


	  $table="$batch->MATERIAL_RECEIVE_QTY";
	  $fieldname="material_receive_id,total_box,no_pkgs_per_box,total_pkgs,qty_per_pkgs,total_qty,weight_unit,weight_per_pkgs,total_weight,rej_pkgs,reason,good_or_damage,full_or_partial";
	  
	  $values1="'".$did."','1','1','1','".$quantityTotal."','".$quantityTotal."','".$quantityTotal."','".$batchUnit."','".$quantityTotal."','0','','g','f'";

	  $insert_id=$batch->insertRec($table,$fieldname,$values1);


	}
	else
	{
	    // Logic for the SKU Batches after they are completed.
	    //Add it to the Item Inventory only if the batch has been accepted    
	    if($_REQUEST['btnFinish']=="Accept")
	    {
		$quantityTotal;
		$batch_code;
		$batchUnit;
		$batch_id;
		$sql_basic_info['item_number'];
		$sql_basic_info['item'];
		$sql_basic_info['final_item_size'];
		$sql_basic_info['imid'];
		$sql_basic_info['name'];
		
		 $table="item_inventory";
		 $item_fieldname="item_id,item_number,item_name,batch_id,batch_code,final_item_size,batch_qty,unit_id,unit_name,created_by,modified_on";
		 $item_values="'{$sql_basic_info['imid']}','{$sql_basic_info['item_number']}','{$sql_basic_info['item']}','{$batch_id}','{$batch_code}','{$sql_basic_info['final_item_size']}','{$quantityTotal}','{$batchUnit}','{$sql_basic_info['name']}','{$_SESSION['loginname']}','".time()."'";
		 $item_insert_id=$batch->insertRec($table,$item_fieldname,$item_values);
	    } 
	}


	header("location: completed_batch.php?batch_id=$batch_id&page_action=batch&mode=".strtolower($_REQUEST['btnFinish'])."ed");

}
else
{
	global $smarty;
	global $batch;
	global $gn;

	/**
	* get all the user in the OMS
	*/
	$all_user_list=$batch->userInfo(); 
	$batch_id=$_REQUEST['batch_id'];
	


	/**
	* get the batch basic info such as batch code,batch item,item qty
	*/
	$sql_basic_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im,$batch->COSTBASIS_MASTER cbm","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.*,cbm.name"," WHERE pbbi.id=$batch_id AND pbbi.item_id=im.id AND im.item_unit_id=cbm.id");
	$sql_basic_info['item_qty']=$batch->numberFormatIfDecimal($sql_basic_info['item_qty'],5);
	$sql_basic_info['bonus_qty']=$batch->numberFormatIfDecimal($sql_basic_info['bonus_qty']);
	$sql_basic_info['wastage_tolerance']=$batch->numberFormatIfDecimal($sql_basic_info['wastage_tolerance'],5);
	$week_leo_material_id = 0;
	if($sql_basic_info['week_leo_material_id'] != 0)
	  $week_leo_material_id = $sql_basic_info['week_leo_material_id'];
	
	/**
	* get all the batch material info
	*/
	if($sql_basic_info['batch_status_id']==4){
	    
	  
	    
		$sql_material_info=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->MATERIAL_RECEIVE mr"," ORDER BY pbmi.id","WHERE pbmi.mat_code=mr.material_code AND pbmi.batch_id='".$batch_id."'","pbmi.id as pbmiid,mr.inventory_qty,pbmi.inventory_qty_unit,pbmi.qty_to_run_batch,pbmi.qty_to_run_batch_unit,pbmi.bom_qty_per_item_unit,pbmi.mat_name,pbmi.mat_code, pbmi.sgcf, pbmi.inventory_unit_type, pbmi.bom_unit_type");

		for($i=0;$i<count($sql_material_info);$i++){


			$inventory_unit_details = $batch->select_single_rs("$batch->COSTBASIS_MASTER","name","where id='".$sql_material_info[$i]['inventory_qty_unit']."'");

			$bom_unit_details = $batch->select_single_rs("$batch->COSTBASIS_MASTER","name","where id='".$sql_material_info[$i]['qty_to_run_batch_unit']."'");
	
 
			//$remaining_inventory = $sql_material_info[$i]['inventory_qty'] - $sql_material_info[$i]['qty_to_run_batch'];
	/** *******/
			$sql_qty_used = $batch->select_single_rs("$batch->BATCH_INVENTORY_QTY biq, $batch->BATCH_MATERIAL_USAGE bmu, $batch->PLAN_BATCH_MATERIAL_INFO pbmi","biq.production_qty, biq.remaining_qty, bmu.bad","WHERE pbmi.id=bmu.material_info_id AND biq.batch_id=pbmi.batch_id AND biq.material_code = pbmi.mat_code AND biq.batch_id ='$batch_id' AND biq.material_code = '".$sql_material_info[$i]['mat_code']."'");
			
			
			//$sql_qty_used = $batch->select_single_rs("$batch->BATCH_INVENTORY_QTY","production_qty, remaining_qty ","WHERE batch_id ='$batch_id' AND material_code = '".$sql_material_info[$i]['mat_code']."'");
			
			$sql_material_info[$i]['good'] = $batch->numberFormatIfDecimal($sql_qty_used['production_qty']);
			
			$sql_material_info[$i]['bad'] = $batch->numberFormatIfDecimal($sql_qty_used['bad']);

			$sql_material_info[$i]['material_use_unit']=$sql_material_info[$i]['qty_to_run_batch_unit'];

			$sql_material_info[$i]['material_use_unit_name']=$batch->getUnitName($sql_material_info[$i]['qty_to_run_batch_unit']);

			$sql_material_info[$i]['total']=$batch->numberFormatIfDecimal(($sql_qty_used['production_qty']+$sql_qty_used['bad']));


			$qty_to_run_batch_converted = $batch->getConversion($sql_material_info[$i]['total'],$sql_material_info[$i]['bom_unit_type'],$bom_unit_details['name'],$sql_material_info[$i]['inventory_unit_type'],$inventory_unit_details['name'],$sql_material_info[$i]['sgcf']);

			$remaining_inventory = $sql_material_info[$i]['inventory_qty'] - $qty_to_run_batch_converted;
			
	
			if($remaining_inventory>0)
				$sql_material_info[$i]['remaining_inventory']=$batch->numberFormatIfDecimal($remaining_inventory);
			else
				$sql_material_info[$i]['remaining_inventory']=0;
			

			$sql_material_recieve = $batch->select_single_rs("$batch->MATERIAL_RECEIVE","*","WHERE material_code = '".$sql_material_info[$i]['mat_code']."'");
			
			$sql_material_info[$i]['initial_actual_material_received']=$batch->numberFormatIfDecimal($sql_material_recieve['qty_received']);

			if($remaining_inventory<=0){
				//$sql_material_info[$i]['batch'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['qty_to_run_batch']/$sql_material_info[$i]['inventory_qty']);

				/*$sql_material_info[$i]['batch'] = $batch->numberFormatIfDecimal($qty_to_run_batch_converted/$sql_material_info[$i]['inventory_qty']) * 100;*/

				$sql_material_info[$i]['batch']=$batch->numberFormatIfDecimal($sql_material_info[$i]['good']/$sql_material_info[$i]['total']) * 100; 
	
				$sql_material_info[$i]['overall'] = $batch->numberFormatIfDecimal((($sql_material_info[$i]['initial_actual_material_received']-$sql_material_info[$i]['inventory_qty'])+$qty_to_run_batch_converted)/$sql_material_info[$i]['initial_actual_material_received']) * 100;
			}
			else{
				$sql_material_info[$i]['batch']=$batch->numberFormatIfDecimal($sql_material_info[$i]['good']/$sql_material_info[$i]['total']) * 100; 
				$sql_material_info[$i]['overall']="N/A";
			}
			
			$sql_material_info[$i]['inprocess_inventory']=$batch->numberFormatIfDecimal($sql_material_recieve['in_production_qty']);
			
			$sql_material_info[$i]['initial_inventory']=$batch->numberFormatIfDecimal($sql_material_info[$i]['inventory_qty']);

			$sql_material_info[$i]['inventory_qty_unit']=$sql_material_info[$i]['inventory_qty_unit'];

			$sql_material_info[$i]['inventory_qty_unit_name']=$batch->getUnitName($sql_material_info[$i]['inventory_qty_unit']);
			
			$sql_material_info[$i]['mat_master_id']=$sql_material_recieve['material_master_id'];
			
		}
	}
	else{
		$sql_material_info=$batch->select_result_set("$batch->BATCH_MATERIAL_USAGE bmu,$batch->PLAN_BATCH_MATERIAL_INFO pbmi"," ORDER BY bmu.usage_id","WHERE bmu.material_info_id=pbmi.id AND pbmi.batch_id='".$batch_id."'","*,bmu.material_info_id as pbmiid");

		for($i=0;$i<count($sql_material_info);$i++){
			$sql_material_info[$i]['good']=$batch->numberFormatIfDecimal($sql_material_info[$i]['good']);
			$sql_material_info[$i]['bad']=$batch->numberFormatIfDecimal($sql_material_info[$i]['bad']);
			$sql_material_info[$i]['total']=$batch->numberFormatIfDecimal($sql_material_info[$i]['total']);
			$sql_material_info[$i]['material_use_unit_name']=$batch->getUnitName($sql_material_info[$i]['material_use_unit']);
			//$sql_material_info[$i]['remaining_inventory']=$batch->numberFormatIfDecimal($sql_material_info[$i]['remaining_inventory']);
			$sql_material_info[$i]['initial_inventory']=$batch->numberFormatIfDecimal($sql_material_info[$i]['initial_inventory']);
			$sql_material_info[$i]['batch']=$batch->numberFormatIfDecimal($sql_material_info[$i]['batch']);
			$sql_material_info[$i]['inventory_qty_unit_name']=$batch->getUnitName($sql_material_info[$i]['inventory_qty_unit']);
			
			$sql_material_recieve = $batch->select_single_rs("$batch->MATERIAL_RECEIVE","*","WHERE material_code = '".$sql_material_info[$i]['mat_code']."'");
			
			$sql_material_info[$i]['initial_actual_material_received']=$batch->numberFormatIfDecimal($sql_material_recieve['qty_received']);
			$sql_material_info[$i]['inprocess_inventory']=$batch->numberFormatIfDecimal($sql_material_recieve['in_production_qty']);
			$sql_material_info[$i]['inventory_qty']=$batch->numberFormatIfDecimal($sql_material_recieve['inventory_qty']);
			$sql_material_info[$i]['mat_master_id']=$sql_material_recieve['material_master_id'];
			
			$qty_to_run_batch_converted = $batch->getConversion($sql_material_info[$i]['total'],$sql_material_info[$i]['bom_unit_type'],$bom_unit_details['name'],$sql_material_info[$i]['inventory_unit_type'],$inventory_unit_details['name'],$sql_material_info[$i]['sgcf']);
			
			$remaining_inventory = $sql_material_info[$i]['inventory_qty'] - $qty_to_run_batch_converted;
			if($remaining_inventory>0)
				$sql_material_info[$i]['remaining_inventory']=$batch->numberFormatIfDecimal($remaining_inventory);
			else
				$sql_material_info[$i]['remaining_inventory']=0;
				
		}
	}
	
	/***
	 * Insert price information for cost calculation
	 * based on the last unit purchased cost.
	 * 				-By Abhishek
	 * ***/
	
	$total_cost_of_batch = 0;
	for($i=0;$i<count($sql_material_info);$i++){
	    
	$sqlLastPurchaseInfo="SELECT price,unit_amount FROM $batch->PO_MATERIALS AS pm,$batch->VENDOR_MATERIALS AS vm,$batch->COSTBASIS_MASTER as cm WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and pm.material_id='".$sql_material_info[$i]['mat_master_id']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				
				$sql_material_info[$i]['price']=(!empty($rowLastPurchaseInfo['price'])) ? ($rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount']):0;
				
				$sql_material_info[$i]['price'] = number_format($sql_material_info[$i]['price'],5);
				
				$sql_material_info[$i]['total_converted'] = $batch->getConversion($sql_material_info[$i]['total'],$sql_material_info[$i]['inventory_unit_type'],$sql_material_info[$i]['inventory_qty_unit_name'],$sql_material_info[$i]['bom_unit_type'],$sql_material_info[$i]['material_use_unit_name'],$sql_material_info[$i]['sgcf']);

				$sql_material_info[$i]['total_converted'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['total_converted']);
				
				$sql_material_info[$i]['actual_cost']= $sql_material_info[$i]['total_converted'] * $sql_material_info[$i]['price'] ;
				
				$total_cost_of_batch += $sql_material_info[$i]['actual_cost'];
				
				$sql_material_info[$i]['actual_cost'] = number_format($sql_material_info[$i]['actual_cost'],2);

	}
	
	$smarty->assign("total_cost_of_batch",number_format($total_cost_of_batch,2)); 
	
	//print_r($sql_material_info);
	
	/***
	 * Check if the material is being currently used
	 * in preporduction,verification,final doc,quarantine batches or not.
	 * 				-By Abhishek
	 * ***/
	
	for($i=0;$i<count($sql_material_info);$i++){
		
		$bbr=$batch->select_result_set("plan_batch_basic_info bbi, batch_final_material_list bfml, batch_status_master bsm",""," WHERE bbi.id=bfml.batch_id AND bfml.mat_code='".$sql_material_info[$i]['mat_code']."' AND bsm.id=bbi.batch_status_id AND (bbi.batch_status_id='1' OR bbi.batch_status_id='2' OR bbi.batch_status_id='3' OR bbi.batch_status_id='4')","bbi.id,bbi.batch_code,bsm.status_name"); 
		if($bbr)
		{
		    $other_batch_codes=array();
		    foreach($bbr as $other_batch)
		    {
		      $other_batch_codes[] = $other_batch['batch_code'];
		    }
		    
		    $sql_material_info[$i]['other_batch_usage']=implode(",",$other_batch_codes);
		}
		else
		{
		    $sql_material_info[$i]['other_batch_usage']="";
		}
		
		
	}
	
	
	

	/**
	* get all the batch room info
	*/
	$sql_batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM pbbi","*","where pbbi.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("sql_batch_room",$sql_batch_room); 



	/**
	* get all the bom info of the batch material
	*/
	
	/*$sql_bom=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->MATERIAL_MASTER mm","","
	WHERE pbmi.batch_id=pbbi.id
	AND mm.id=pbmi.mat_master_id
	AND pbbi.id='".$batch_id."'
	ORDER BY pbmi.material_type","pbmi.id as pbmiid,pbmi.mat_master_id,pbmi.bom_qty_per_item,pbmi.bom_qty_per_item_unit,
	pbmi.qty_to_run_batch,pbmi.qty_to_run_batch_unit,pbmi.qty_to_run_batch_unit qtyRequiredUnitID,pbmi.inventory_qty,pbmi.inventory_qty_unit,pbmi.inventory_qty_unit invUnitID,pbmi.mat_code,pbmi.material_type,mm.material_name, pbmi.bom_unit_type, pbmi.inventory_unit_type, pbmi.sgcf, pbmi.id as pbiid");
	*/
	
	/*** Changing the Query to fetch live inventory stock from material recive  - By Abhishek ******/
	$sql_bom=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->MATERIAL_MASTER mm,$batch->MATERIAL_RECEIVE mr","","
	WHERE pbmi.batch_id=pbbi.id
	AND mm.id=pbmi.mat_master_id
	AND mm.id=mr.material_master_id
	AND pbmi.mat_code=mr.material_code
	AND pbbi.id='".$batch_id."'
	ORDER BY pbmi.material_type","pbmi.id as pbmiid,pbmi.mat_master_id,pbmi.bom_qty_per_item,pbmi.bom_qty_per_item_unit,
	pbmi.qty_to_run_batch,pbmi.qty_to_run_batch_unit,pbmi.qty_to_run_batch_unit qtyRequiredUnitID,mr.inventory_qty,pbmi.inventory_qty_unit,pbmi.inventory_qty_unit invUnitID,pbmi.mat_code,pbmi.material_type,mm.material_name, pbmi.bom_unit_type, pbmi.inventory_unit_type, pbmi.sgcf, pbmi.id as pbiid");
	
	for($i=0;$i<count($sql_bom);$i++)
	{
		$sql_location=$batch->select_single_rs("$batch->INVENTORY_CELL ic","ic.loc_id_num","where ic.material_code LIKE '%".$sql_bom[$i]['mat_code']."%'");
		$sql_bom[$i]['loc_id_num']=$sql_location['loc_id_num'];
		$sql_bom[$i]['bom_qty_per_item']=$batch->numberFormatIfDecimal($sql_bom[$i]['bom_qty_per_item']);
		$sql_bom[$i]['bom_qty_per_item_unit']=$batch->getUnitName($sql_bom[$i]['bom_qty_per_item_unit']);
		$sql_bom[$i]['qty_to_run_batch']=$batch->numberFormatIfDecimal($sql_bom[$i]['qty_to_run_batch']);
		$sql_bom[$i]['qty_to_run_batch_unit']=$batch->getUnitName($sql_bom[$i]['qty_to_run_batch_unit']);
		$sql_bom[$i]['inventory_qty']=$batch->numberFormatIfDecimal($sql_bom[$i]['inventory_qty']);
		$sql_bom[$i]['inventory_qty_unit']=$batch->getUnitName($sql_bom[$i]['inventory_qty_unit']);
		
		
		
		$sql_bom[$i]['inventory_qty_cu']=$batch->getConversion($sql_bom[$i]['inventory_qty'],$sql_bom[$i]['bom_unit_type'],$sql_bom[$i]['bom_qty_per_item_unit'],$sql_bom[$i]['inventory_unit_type'],$sql_bom[$i]['inventory_qty_unit'],$sql_bom[$i]['sgcf']);
		

		$table_location="$batch->INVENTORY_CELL as inc";
		$field_location="inc.material_code,inc.qcid,inc.roomid,inc.rackid,inc.rowid,inc.is_available,inc.loc_id_num,inc.id as incid";
		$where_location=" where inc.material_code LIKE '%".$sql_bom[$i]['mat_code']."%'";

		$sql_bom[$i]['location']=$batch->select_result_set($table_location,"",$where_location,$field_location);	

	}


	/**
	* get all the final batch basic info
	*/
	$sql_batch_finish=$batch->select_single_rs("$batch->BATCH_FINISH bf","*","where bf.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("batch_finish",$sql_batch_finish); 


	/**
	* Assigning all the php variable to smarty variable
	*/
	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['batch_id'])); //get general notes
	$smarty->assign("material_info",$sql_material_info);//echo "<pre>";print_r($sql_material_info);
	$smarty->assign("basic_info",$sql_basic_info);//echo "<pre>";print_r($sql_basic_info);
	$smarty->assign("all_user_list",$all_user_list);
	//echo "<pre>";print_r($sql_bom);echo "</pre>";
 
	$smarty->assign("all_bom_count",count($sql_bom));
	$smarty->assign("all_bom",$sql_bom);
	$smarty->assign("active_note","1");
	
	
	 if($sql_basic_info['batch_status_id']==7)
	{
	$title="Submitted (Quarantine)";
	}
	else
	{
	$title="Final Documentation";  
	}

	if($_REQUEST['mode']=='print')
	{
	    $smarty->assign("title",$title);
	    $smarty->display("batch_production/finish_batch_print.tpl");
	}
	else
	{
	    $smarty->assign("title",$title);
	    $smarty->assign("main","batch_finish");
	    $smarty->display("home.tpl");
	}
}
function getLastThreeDigits(){
    $db=new common_class_function();
    $field_name="MAX(material_code) as material_code";
    $table_name="material_receive";
    $where="where material_code like 'M%'";
    $orderBy="order by material_code";
    //$batch_code_res = $db->select_result_set($table_name,$orderBy,$where,$field_name);
    $batch_code_res = $db->select_single_rs($table_name,"MAX(material_code) as material_code","where material_code like 'M%' order by material_code");

    $lastMaterialCode = $batch_code_res['material_code'];
    $lastthree = substr($lastMaterialCode, -3);
    $lastthree = $lastthree + 1;
    if(count($lastthree) == 1){
	$lastthree = '00'.$lastthree;
    }elseif(count($lastthree) == 2){
	$lastthree = '0'.$lastthree;
    }

    return $lastthree;
}
echo  ob_get_clean();
?>