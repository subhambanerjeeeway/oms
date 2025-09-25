<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";
include "../includes/class/purchase_order.php";
include "../includes/class/material_receive.php";

$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));
$po=new purchase_order();
$batch=new batch_production();
//$batch->Debug = true;




	global $smarty;
	global $batch;
	global $gn;


	if($_REQUEST['mode']=="upload_pdf")
	{
		$batch->add_final_batch_document();
	}
	if($_REQUEST['mode']=="consumeMaterial")
	{
		$batch_id=$_REQUEST["batch_id"];
		$batch_code=$_REQUEST["batch_code"];
		$material_code=$_REQUEST["material_code"];
		$batch->consumeMaterial($material_code,$batch_id,$batch_code);
		header("location: completed_batch.php?batch_id=$batch_id&page_action=batch");
	}
	if($_REQUEST['mode']=="makematerial")
	{
	$batch_id=$_REQUEST["batch_id"];
	/**
	* get the batch basic info such as batch code,batch item,item qty
	*/
	$sql_basic_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im,$batch->COSTBASIS_MASTER cbm","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,pbbi.lot_no,pbbi.expiry_date,im.id as imid,im.*,cbm.name"," WHERE pbbi.id=$batch_id AND pbbi.item_id=im.id AND im.item_unit_id=cbm.id");
	$batch_id = $sql_basic_info['pbid'];

	if($sql_basic_info['batch_status_id']==5)
	{

	$sql_batch_material_info = $batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO pbmi","","WHERE pbmi.batch_id='".$batch_id."'","pbmi.*");

	$sql_basic_info['item_qty']=$batch->numberFormatIfDecimal($sql_basic_info['item_qty'],3);
	$sql_basic_info['bonus_qty']=$batch->numberFormatIfDecimal($sql_basic_info['bonus_qty']);
	$sql_basic_info['wastage_tolerance']=$batch->numberFormatIfDecimal($sql_basic_info['wastage_tolerance'],3);
	$week_leo_material_id = 0;


	$quantityTotal = $batch->numberFormatIfDecimal($sql_basic_info['final_item_size'],3);
	/*
	if(!$sql_basic_info['isbulk'])
	    $quantityTotal = $sql_basic_info['item_qty'];
	else
	    $quantityTotal = $sql_basic_info['item_size'] * $sql_basic_info['item_qty'];
	*/



	$batch_code = $sql_basic_info['batch_code'];
	$lot_no= $sql_basic_info['lot_no'];
	$expiry_date= str_replace("-","/", $sql_basic_info['expiry_date']);
	if(!empty($expiry_date))
	{
		$expiry_date=strtotime($expiry_date);
	}

	if($sql_basic_info['week_leo_material_id'] != 0)
	  $week_leo_material_id = $sql_basic_info['week_leo_material_id'];

	$batchUnit = $sql_basic_info["item_unit_id"];

	$gn->add_notes($batch_id);
	$gn->add_node_status($batch_id,"has converted this batch into a material ");

	$field_name=array("converted_to_material");
	$value=array("1");
	$where=" where id='".$batch_id."'";
	$batch->modRec("$batch->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);

	if($week_leo_material_id > 0){
	  $delivery_receiver_id = $po->save_batch_delivery_receiver_finish_batch($week_leo_material_id,$sql_basic_info['batch_code']);

	  $deliverInfo = $batch->select_single_rs("$batch->PO_DELIVERY_RECEIVER","*","where id='".$delivery_receiver_id."'");


	  /* Code for material receive entry starts here */
	  $table="$batch->MATERIAL_RECEIVE";
	 /*
	  $matCode = 'M'.date('y');
	  $matCode .= getLastThreeDigits();*/

	  //$matCode = str_replace('W','M',$sql_basic_info['batch_code']);
	  $matCode = $sql_basic_info['batch_code'];
	  $fieldname="material_code,material_master_id,delivery_receiver_id,po_id,date_received,form_when_received_id,descr,Product_conforms,manufacturer_id,vendor_id,qty_ordered,qty_rejected,qty_accepted,qty_received,inventory_qty,formula_no,specific_gravity,conversion_factor,date_of_mfg,wl_item_no,exp_date,bulk_expiration_date,lotno,add_certificate,qc_status,room_id,rack_id,shelf_id,slot_id,slot_column,modified_by,modified_on,received_by_id,remaining_qty,material_receive_status_id,supplier_item_number,mfg_date_not_specified";

	  $expiryDate = '';
	  $date = date("Y-m-d");
	  if(date('d') <= 23){
	      $expiryDate = strtotime(date("Y-m-d", strtotime($date)) . " +23 months");
	  } else {
	      $expiryDate = strtotime(date("Y-m-d", strtotime($date)) . " +24 months");
	  }

	  $values="'".$matCode."','".$week_leo_material_id."','".$delivery_receiver_id."','0','".time()."','4','".addslashes($sql_basic_info['descr'])."','Y','".$sql_basic_info['national_brand']."','".$deliverInfo['vendor_id']."','0','0','".$quantityTotal."','".$quantityTotal."','".$quantityTotal."','','1','0','".time()."','','".$expiry_date."','','".$lot_no."','','1','','','','','','0','".time()."','admin','0','2','','".time()."'";
	  /* Code for material receive entry ends here */
	  //print_r($deliverInfo);
	  //echo $values;

	  $did = $batch->insertRec("$batch->MATERIAL_RECEIVE",$fieldname,$values);

	  $table="$batch->MATERIAL_RECEIVE_QTY";
	  $fieldname="material_receive_id,total_box,no_pkgs_per_box,total_pkgs,qty_per_pkgs,total_qty,weight_unit,weight_per_pkgs,total_weight,rej_pkgs,reason,good_or_damage,full_or_partial";

	  $values1="'".$did."','1','1','1','".$sql_basic_info['item_qty']."','".$quantityTotal."','".$quantityTotal."','".$batchUnit."','".$quantityTotal."','0','','g','f'";
	  $insert_id=$batch->insertRec($table,$fieldname,$values1);
	}
	else
	{
	    // Logic for the SKU Batches after they are completed.
	    //Add it to the Item Inventory only if the batch has been accepted
		/*
		$quantityTotal;
		$batch_code;
		$batchUnit;
		$batch_id;
		$sql_basic_info['item_number'];
		$sql_basic_info['item'];
		$sql_basic_info['final_item_size'];
		$sql_basic_info['imid'];
		$sql_basic_info['name'];
		*/

		 $table="item_inventory";
		 $item_fieldname="item_id,item_number,item_name,batch_id,batch_code,final_item_size,batch_qty,unit_id,unit_name,created_by,modified_on";
		 $item_values="'{$sql_basic_info['imid']}','{$sql_basic_info['item_number']}','{$sql_basic_info['item']}','{$batch_id}','{$batch_code}','{$sql_basic_info['final_item_size']}','{$quantityTotal}','{$batchUnit}','{$sql_basic_info['name']}','{$_SESSION['loginname']}','".time()."'";
		 $item_insert_id=$batch->insertRec($table,$item_fieldname,$item_values);
	}

	/***** Adding Batch Cost ****/

	$batch_cost=$batch->getBatchMaterialCost($batch_code);
	$fieldname="batch_id,material_code,batch_cost";
	$values="'" . $batch_id ."','". $batch_code ."','" . $batch_cost . "'";
	$bcost = $batch->insertRec("batch_cost",$fieldname,$values);


	header("location: completed_batch.php?batch_id=$batch_id&page_action=batch");
	}
	else{
		echo "Batch that are not completed cannot be converted to material.";
	}

}

	/**
	* get all the user in the OMS
	*/
	$all_user_list=$batch->userInfo();
	$batch_id=$_REQUEST['batch_id'];



	/**
	* get the batch basic info such as batch code,batch item,item qty
	*/
	$sql_basic_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im,$batch->COSTBASIS_MASTER cbm","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,pbbi.converted_to_material,pbbi.lot_no,pbbi.expiry_date,im.id as imid,im.*,cbm.name"," WHERE pbbi.id=$batch_id AND pbbi.item_id=im.id AND im.item_unit_id=cbm.id");
	$sql_basic_info['item_qty']=$batch->numberFormatIfDecimal($sql_basic_info['item_qty'],5);
	$sql_basic_info['bonus_qty']=$batch->numberFormatIfDecimal($sql_basic_info['bonus_qty']);
	$sql_basic_info['wastage_tolerance']=$batch->numberFormatIfDecimal($sql_basic_info['wastage_tolerance'],5);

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
			//Calculate batch yeild after the material is depleted
			if($remaining_inventory<=0){
				//$sql_material_info[$i]['batch'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['qty_to_run_batch']/$sql_material_info[$i]['inventory_qty']);

				/*$sql_material_info[$i]['batch'] = $batch->numberFormatIfDecimal($qty_to_run_batch_converted/$sql_material_info[$i]['inventory_qty']) * 100;*/

				$sql_material_info[$i]['batch']=$batch->numberFormatIfDecimal($sql_material_info[$i]['good']/$sql_material_info[$i]['total']) * 100;

				$sql_material_info[$i]['overall'] = $batch->numberFormatIfDecimal((($sql_material_info[$i]['initial_actual_material_received']-$sql_material_info[$i]['inventory_qty'])+$qty_to_run_batch_converted)/$sql_material_info[$i]['initial_actual_material_received']) * 100;

				$bmu=$mt->select_result_set("plan_batch_basic_info bbi, batch_final_material_list bfml, batch_status_master bsm",""," WHERE bbi.id=bfml.batch_id AND bfml.mat_code='".trim($sql_material_info[$i]['mat_code'])."' AND bsm.id=bbi.batch_status_id AND (bbi.batch_status_id='1' OR bbi.batch_status_id='2' OR bbi.batch_status_id='3' OR bbi.batch_status_id='4' OR bbi.batch_status_id='7')","bbi.id,bbi.batch_code,bsm.status_name");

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

				$sql_material_info[$i]['price'] = number_format($sql_material_info[$i]['price'],3);

				$sql_material_info[$i]['total_converted'] = $batch->getConversion($sql_material_info[$i]['total'],$sql_material_info[$i]['inventory_unit_type'],$sql_material_info[$i]['inventory_qty_unit_name'],$sql_material_info[$i]['bom_unit_type'],$sql_material_info[$i]['material_use_unit_name'],$sql_material_info[$i]['sgcf']);

				$sql_material_info[$i]['total_converted'] = $batch->numberFormatIfDecimal($sql_material_info[$i]['total_converted']);

				$sql_material_info[$i]['actual_cost']= $sql_material_info[$i]['total_converted'] * $sql_material_info[$i]['price'] ;

				$total_cost_of_batch += $sql_material_info[$i]['actual_cost'];

				$sql_material_info[$i]['actual_cost'] = number_format($sql_material_info[$i]['actual_cost'],2);
	}

	$smarty->assign("total_cost_of_batch",number_format($total_cost_of_batch,2));



	//print_r($sql_material_info);
	/**
	* get all the batch room info
	*/
	$sql_batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM pbbi
						 left join $batch->INVENTORY_ROOM im on im.id=pbbi.room_id
						 left join processing_line as pl on pl.id=pbbi.processing_line_id","*,pl.name as plname","where pbbi.batch_id='".$_REQUEST['batch_id']."'");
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
	$sql_bom=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->MATERIAL_MASTER mm,$batch->MATERIAL_RECEIVE mr,$batch->ITEM_MASTER im","","
	WHERE pbmi.batch_id=pbbi.id
	AND mm.id=pbmi.mat_master_id
	AND mm.id=mr.material_master_id
	AND pbmi.mat_code=mr.material_code
	AND pbbi.item_id=im.id
	AND pbbi.id='".$batch_id."'
	ORDER BY pbmi.material_type","pbmi.id as pbmiid,pbmi.mat_master_id,pbmi.bom_qty_per_item,pbmi.bom_qty_per_item_unit,
	pbmi.qty_to_run_batch,pbmi.qty_to_run_batch_unit,pbmi.qty_to_run_batch_unit qtyRequiredUnitID,mr.qty_received,mr.inventory_qty,pbmi.inventory_qty_unit,pbmi.mat_code,pbmi.material_type,mm.material_name, pbmi.bom_unit_type, pbmi.inventory_unit_type, pbmi.sgcf, pbmi.used_qty, pbmi.wasted_qty, pbmi.total_used_qty, pbmi.id as pbiid,im.item_type,pbbi.item_qty,mr.po_id");

	for($i=0;$i<count($sql_bom);$i++)
	{
		$sql_location=$batch->select_single_rs("$batch->INVENTORY_CELL ic","ic.loc_id_num","where ic.material_code LIKE '%".$sql_bom[$i]['mat_code']."%'");
		$sql_bom[$i]['loc_id_num']=$sql_location['loc_id_num'];
		$sql_bom[$i]['bom_qty_per_item']=$batch->numberFormatIfDecimal($sql_bom[$i]['bom_qty_per_item']);
		$sql_bom[$i]['bom_qty_per_item_unit']=$batch->getUnitName($sql_bom[$i]['bom_qty_per_item_unit']);
		$sql_bom[$i]['qty_to_run_batch']=$batch->numberFormatIfDecimal($sql_bom[$i]['qty_to_run_batch']);
		$sql_bom[$i]['qty_to_run_batch_unit']=$batch->getUnitName($sql_bom[$i]['qty_to_run_batch_unit']);
		$sql_bom[$i]['inventory_qty']=$batch->numberFormatIfDecimal($sql_bom[$i]['inventory_qty']);
		$sql_bom[$i]['qty_received']=$batch->numberFormatIfDecimal($sql_bom[$i]['qty_received']);
		//$sql_bom[$i]['inventory_qty_unit']=$batch->getUnitName($sql_bom[$i]['inventory_qty_unit']);

		//echo $sql_bom[$i]['inventory_qty'];
		//echo $sql_bom[$i]['inventory_unit_type'];
		//echo $sql_bom[$i]['inventory_qty_unit'];
		//echo $sql_bom[$i]['bom_unit_type'];
		//echo $sql_bom[$i]['bom_qty_per_item_unit'];
		//echo $sql_bom[$i]['sgcf'];


		$sql_bom[$i]['inventory_qty_cu']=$batch->getConversion($sql_bom[$i]['inventory_qty'], $sql_bom[$i]['bom_unit_type'],$sql_bom[$i]['bom_qty_per_item_unit'],$sql_bom[$i]['inventory_unit_type'],$sql_bom[$i]['inventory_qty_unit'],$sql_bom[$i]['sgcf']);
		$sql_bom[$i]['inventory_qty_cu']=$batch->numberFormatIfDecimal($sql_bom[$i]['inventory_qty_cu']);

		$sql_bom[$i]['used_qty']=$batch->numberFormatIfDecimal($sql_bom[$i]['used_qty']);
		$sql_bom[$i]['wasted_qty']=$batch->numberFormatIfDecimal($sql_bom[$i]['wasted_qty']);
		$sql_bom[$i]['total_used_qty']=$batch->numberFormatIfDecimal($sql_bom[$i]['total_used_qty']);

		$table_location="$batch->INVENTORY_CELL as inc";
		$field_location="inc.material_code,inc.qcid,inc.roomid,inc.rackid,inc.rowid,inc.is_available,inc.loc_id_num,inc.id as incid";
		$where_location=" where inc.material_code LIKE '%".$sql_bom[$i]['mat_code']."%'";

		$sql_bom[$i]['location']=$batch->select_result_set($table_location,"",$where_location,$field_location);

		$backLabelArray=$batch->getBackLabel($sql_bom[$i]['mat_master_id']);
		$sql_bom[$i]['pdf_path']=$backLabelArray[0]['pdf_path'];
		$sql_bom[$i]['revision_no']=$backLabelArray[0]['revision_no'];
		$sql_bom[$i]['date']=date("m-d-Y",$backLabelArray[0]['date']);

		/*
		 *Calculating yelid(%) of depleted material
		 */

		if(round($sql_bom[$i]['inventory_qty']) <= 0){
			$bmu=$batch->select_result_set("plan_batch_basic_info bbi, plan_batch_material_info pbmi, batch_status_master bsm",""," WHERE bbi.id=pbmi.batch_id AND pbmi.mat_code='".trim($sql_bom[$i]['mat_code'])."' AND bsm.id=bbi.batch_status_id AND bbi.batch_status_id='5'","*");

			$total_used_batch_qty=0;
			for($j=0;$j<count($bmu);$j++)
			{
				$bmu[$j]['bom_qty_per_item_unit']=$batch->getUnitName($bmu[$j]['bom_qty_per_item_unit']);
				$bmu[$j]['total_used_qty']=$batch->numberFormatIfDecimal($bmu[$j]['total_used_qty']);
				$bmu[$j]['total_used_qty_iu']=$batch->getConversion($bmu[$j]['total_used_qty'],$bmu[$j]['inventory_unit_type'],$bmu[$j]['inventory_qty_unit'], $bmu[$j]['bom_unit_type'],$bmu[$j]['bom_qty_per_item_unit'],$bmu[$j]['sgcf']);
				$bmu[$j]['total_used_qty_iu']=$batch->numberFormatIfDecimal($bmu[$j]['total_used_qty_iu']);

				$total_used_batch_qty+=$bmu[$j]['total_used_qty_iu'];

			}
			$total_yeild=($total_used_batch_qty/$sql_bom[$i]['qty_received'])*100;
			$sql_bom[$i]['total_yeild']=round($total_yeild,2);
		}

	}

	/***
	 * Insert price information for cost calculation
	 * based on the last unit purchased cost.
	 * 				-By Abhishek
	 * ***/

	$total_cost_of_batch = 0;
	for($i=0;$i<count($sql_bom);$i++){

	$sqlLastPurchaseInfo="SELECT price,unit_amount FROM $batch->PO_MATERIALS_TEMP AS pm,$batch->VENDOR_MATERIALS AS vm,$batch->COSTBASIS_MASTER as cm,$batch->PURCHASE_ORDER AS po WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and  po.id=pm.po_id and pm.po_id='".$sql_bom[$i]['po_id']."' and pm.material_id='".$sql_bom[$i]['mat_master_id']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);

				$sql_bom[$i]['price']=(!empty($rowLastPurchaseInfo['price']) || !empty($sql_bom[$i]['po_id'])) ? ($rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount']) : ($batch->getBatchMaterialCost($sql_bom[$i]['mat_code']) / $sql_bom[$i]['qty_received']);

				//echo $sqlLastPurchaseInfo."<br/>";

				$sql_bom[$i]['price'] = number_format((float)$sql_bom[$i]['price'], 5, '.', '');

				$sql_bom[$i]['total_converted'] = $batch->getConversion($sql_bom[$i]['total_used_qty'],$sql_bom[$i]['inventory_unit_type'],$sql_bom[$i]['inventory_qty_unit'],$sql_bom[$i]['bom_unit_type'],$sql_bom[$i]['bom_qty_per_item_unit'],$sql_bom[$i]['sgcf']);

				$sql_bom[$i]['total_converted'] = $batch->numberFormatIfDecimal($sql_bom[$i]['total_converted']);

				$sql_bom[$i]['actual_cost']= $sql_bom[$i]['total_converted'] * $sql_bom[$i]['price'] ;

				$total_cost_of_batch += $sql_bom[$i]['actual_cost'];

				$sql_bom[$i]['actual_cost'] = number_format($sql_bom[$i]['actual_cost'],2);
	}

	$smarty->assign("total_cost_of_batch",number_format($total_cost_of_batch,2));


	/***************************For Back Label****************************/
	$smarty->assign("all_id_label",$batch->select_result_set("batch_document","order by date desc","where batch_id='".$_REQUEST['batch_id']."'"));
	/*********************************************************************/




	/**
	* get all the final batch basic info
	*/
	$sql_batch_finish=$batch->select_single_rs("$batch->BATCH_FINISH bf","*","where bf.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("batch_finish",$sql_batch_finish);


	/**
	* Assigning all the php variable to smarty variable
	*/
	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all_on_complete($_REQUEST['batch_id'])); //get general notes
	$smarty->assign("general_notes_completed",1);
	$smarty->assign("material_info",$sql_material_info);
	$smarty->assign("basic_info",$sql_basic_info);
	$smarty->assign("all_user_list",$all_user_list);
	//echo "<pre>";print_r($sql_bom);echo "</pre>";
	$smarty->assign("all_bom",$sql_bom);
	$smarty->assign("active_note","1");





	if($_REQUEST['mode']=='print')
	{
		$smarty->assign("title","Finished Batch");
		$smarty->display("batch_production/finish_batch_print.tpl");
	}
	elseif($_REQUEST['mode']=='canceled')
	{
		$smarty->assign("title","Cancelled Batch");
		$smarty->assign("main","batch_complete");
		$smarty->display("home.tpl");
	}
	elseif($_REQUEST['mode']=='accepted' || $sql_basic_info['batch_status_id'] == "5")
	{
		$smarty->assign("title","Finished Batch");
		$smarty->assign("main","batch_complete");
		$smarty->display("home.tpl");
	}
	else
	{
		$smarty->assign("title","Rejected Batch");
		$smarty->assign("main","batch_complete");
		$smarty->display("home.tpl");
	}

echo  ob_get_clean();
?>
