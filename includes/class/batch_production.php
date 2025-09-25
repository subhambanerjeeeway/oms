<?php
class batch_production extends common_class_function
{
	var  $all_items=array();

	//*************************   CONSTRUCTOR  *****************
	function batch_production()
	{
		$this->all_items("item");
	}
	//************************   END OF CONSTRUCTOR***********

	function all_items($order_by)
	{
		$all_item_array=$this->select_result_set("$this->ITEM_MASTER im LEFT JOIN $this->COSTBASIS_MASTER cbm on cbm.id=im.item_unit_id","ORDER BY ".$order_by,"","im.id,im.item_size,im.item,im.item_number,cbm.name,cbm.unitType");

		return $all_item_array;
	}
	function get_all_BOM()
	{
		return($this->select_result_set("$this->BOM as bom,$this->MATERIAL_MASTER as mm,$this->MATERIAL_RECEIVE as mr",""," where bom.material_master_id=mm.id and mr.material_master_id=mm.id AND mr.qc_status=6"));
	}
	function get_all_material()
	{
		return($this->select_result_set("$this->MATERIAL_MASTER"));
	}
	function set_all_material_receive()
	{
		return($this->select_result_set("$this->MATERIAL_RECEIVE"));
	}


	//*******************  	ADD NEW PLAN BATCH *****//
	function add_batch()
	{
		$item_id=$_POST['item_id_hidden'];
		//*********************************Insert into plan_basic_info*********************************//
	        $field_basic="item_id,batch_code,bonus_qty,final_item_size,item_qty,wastage_tolerance,batch_status_id,lot_no,expiry_date,modified_by,modified_on,batch_suffix";

		$value_basic="'".$item_id."','".$_POST['batch_code']."','".$_POST['bonus_qty']."','".$_POST['final_item_size']."','".$_POST['item_qty']."','".$_POST['wastage_tolerance']."','1','".$_POST['lot_no']."','".$_POST['expiry_date']."','".$_SESSION['logged_in_user_name']."','".time()."', '".$_POST['batch_suffix']."'";

		$batch_id=$this->insertRec("$this->PLAN_BATCH_BASIC_INFO",$field_basic,$value_basic);
		//*********************************Insert into plan_basic_info*********************************//

		//************************Insert into plan_batch_material_info***************************//
		$field_material="batch_id,mat_master_id,material_type,sgcf,mat_name,mat_code,inventory_qty,inventory_qty_unit,inventory_unit_type,qc_qty,pending_receive_qty,bom_qty_per_item,bom_qty_per_item_unit,bom_unit_type,qty_to_run_batch,qty_to_run_batch_unit,short_or_excess,short_or_excess_unit,used_qty,wasted_qty,total_used_qty,modified_by,modified_on, reason";
		for($i=0;$i<$_REQUEST['number_of_row'];$i++)
		{
			$mat_id=$_POST['mat_master_id'.$i];
			if(isset($_POST['rad_button'.$i]))
			{
				$value_material="'".$batch_id."','".$mat_id."','".$_POST['material_type'.$i]."','".$_POST['scf'.$i]."','".addslashes($_POST['mat_name'.$i])."','".$_POST['mat_code'.$i]."','".$_POST['inventory_qty'.$i]."','".$_POST['inv_unit_type'.$i]."','".$_POST['inventory_unitType'.$i]."','".$_POST['qc_qty'.$i]."','".$_POST['pending_receive_qty'.$i]."','".$_POST['bom_qty_per_item'.$i]."','".$_POST['bom_qty_per_item_unit'.$i]."','".$_POST['bom_qty_per_item_unit_type'.$i]."','".$_POST['qty_to_run_batch'.$i]."','".$_POST['qty_to_run_batch_unit'.$i]."','".$_POST['short_or_excess'.$i]."','".$_POST['short_or_excess_unit'.$i]."','".$_POST['used_qty'.$i]."','".$_POST['wasted_qty'.$i]."','".$_POST['total_used_qty'.$i]."','".$_SESSION['logged_in_user_name']."','".time()."', '".$_POST['reasontoselect'.$i]."'";
				$this->insertRec("$this->PLAN_BATCH_MATERIAL_INFO",$field_material,$value_material);
			}
		}
		//************************Insert into plan_batch_material_info***************************//



		$field_final_material_list="batch_id,material_id,mat_code,inventory_required,material_receive_id,bom_qty,inventory_qty,used,balance";

		$mat_code_string=$_REQUEST['mat_code_string'];
		$mat_code_array=explode(",",$mat_code_string);

		for($i=0;$i<count($mat_code_array);$i++)
		{
			//************************Insert into batch_final_material_list**************************//
			$mat_code=$mat_code_array[$i];
			$value_final_material_list="'".$batch_id."','".$_REQUEST['mat_master_id_final'.$mat_code]."','".$mat_code."','".$_REQUEST['qty_to_run_batch_final'.$mat_code]."','".$_REQUEST['material_receive_id_final'.$mat_code]."','".$_REQUEST['bom_qty_per_item_final'.$mat_code]."','".$_REQUEST['inventory_qty_final'.$mat_code]."','".$_REQUEST['used_final'.$mat_code]."','".$_REQUEST['balance_final'.$mat_code]."'";
			$this->insertRec("$this->BATCH_FINAL_MATERIAL_LIST",$field_final_material_list,$value_final_material_list);
			//***********************Insert into batch_final_material_list***************************//


			//**********************Insert into batch_inventory_qty**********************************//
			$field_inventory="item_id,batch_id,material_id,material_code,inventory_qty,production_qty,remaining_qty,modified_by,modified_on";
			$value_inventory="'".$item_id."','".$batch_id."','".$_REQUEST['mat_master_id_final'.$mat_code]."','".$mat_code."','".$_REQUEST['inventory_qty_final'.$mat_code]."','".$_REQUEST['used_final'.$mat_code]."','".$_REQUEST['balance_final'.$mat_code]."','".$_SESSION['logged_in_user_name']."','".time()."'";
			$this->insertRec("$this->BATCH_INVENTORY_QTY",$field_inventory,$value_inventory);
			//**********************Insert into batch_inventory_qty**********************************//
		}


		//*********************************Insert into batch_production_room*****************//
		 $schedule_start_time_array=explode("-",$_POST['schedule_start_time']);
		 $schedule_end_time_array=explode("-",$_POST['schedule_end_time']);

		 $schedule_start_time=strtotime($schedule_start_time_array[0]."/".$schedule_start_time_array[1]."/".$schedule_start_time_array[2]);

		 $schedule_end_time=strtotime($schedule_end_time_array[0]."/".$schedule_end_time_array[1]."/".$schedule_end_time_array[2]);


		 $field="room_id,batch_id,schedule_start_time,schedule_end_time,processing_line_id,qty_per_pallet,no_of_tags,is_active";
		 $value="'".$_POST['room_id']."','".$batch_id."','".$schedule_start_time."','".$schedule_end_time."','".$_POST['processing_line_id']."','".$_POST['qty_per_pallet']."','".$_POST['no_of_tags']."','Y'";
		 $this->insertRec("$this->BATCH_PRODUCTION_ROOM",$field,$value);
		//*********************************Insert into batch_production_room*****************//

		return($batch_id);

	}

	function save_batch_inventory_in_production(){
		for($i = 0; $i < $_REQUEST['number_of_row']; $i++)
		{
			if(!empty($_POST['rad_button'.$i]))
			{
				$inv_quantity = $this->select_single_rs("$this->MATERIAL_RECEIVE"," inventory_qty, in_production_qty", "WHERE material_code='".$_REQUEST['mat_code'.$i]."'");


				/*************************Update plan_basic_info Table***************/
				$scf = (isset($_REQUEST['scf'.$i]) && '' != $_REQUEST['scf'.$i]) ? $_REQUEST['scf'.$i]:1;

				$quantityToRunBatch = $this->getConversion($_REQUEST['qty_to_run_batch'.$i], $_REQUEST['inventory_unitType'.$i], $_REQUEST['inv_unit_type'.$i],$_REQUEST['bom_qty_per_item_unit_type'.$i], $_REQUEST['bom_qty_per_item_unit_name'.$i], $scf);

				//echo $_REQUEST['qty_to_run_batch'.$i].",". $_REQUEST['bom_qty_per_item_unit_type'.$i].",". $_REQUEST['bom_qty_per_item_unit_name'.$i].",". $_REQUEST['inventory_unitType'.$i].",". $_REQUEST['inv_unit_type'.$i].",". $scf." ( ".$quantityToRunBatch." ) ";
				//echo "<br/>";
				/**
				update material_receive set inventory_qty = inventory_qty-10, in_production_qty = in_production_qty + 10 where material_code='09398B'
				**/

				//echo "<br><b>update material_receive set inventory_qty = inventory_qty - $quantityToRunBatch, in_production_qty = in_production_qty + $quantityToRunBatch where material_code='".$_POST['mat_code'.$i]."'</b><br>";

				$quantity_required_for_bom 	= $_POST['bom_qty_per_item'.$i];
				$quantity_unit_required_for_bom = $_POST['bom_qty_per_item_unit'.$i];
				$quantity_unit_type_required_for_bom = $_POST['inventory_unitType'.$i];
				$new_production_qty=$inv_quantity['in_production_qty']+$quantityToRunBatch;



				/* $field_name = array("inventory_qty","in_production_qty");

				$value = array("inventory_qty - ".$quantityToRunBatch, "in_production_qty + ".$quantityToRunBatch);

				$where = " WHERE material_code='".$_POST['mat_code'.$i]."'";

				$this->modRec("$this->MATERIAL_RECEIVE", $field_name, $value, $where); */

				/**** According to the new batch calculation only in-process qty shall be deducted (R' = R+XM) -By Abhishek ****/

				$field_name = array("in_production_qty");

				$value = array($new_production_qty);

				$where = " WHERE material_code='".$_POST['mat_code'.$i]."'";

				$this->modRec("$this->MATERIAL_RECEIVE", $field_name, $value, $where);


				/*
				SELECT mm.id, mr.material_code, mm.material_name, vm.vendor_id FROM material_receive as mr, material_master as mm, vendor_materials as vm WHERE vm.material_master_id = mm.id AND mm.id = mr.material_master_id AND mr.material_code = '10409A'
				*/
				/*$material_deatils = $this->select_single_rs("material_receive as mr, material_master as mm, vendor_materials as vm","mm.id, mr.material_code, mm.material_name, mr.inventory_qty, vm.vendor_id","where vm.material_master_id = mm.id AND mm.id = mr.material_master_id AND mr.material_code = '".$_POST['mat_code'.$i]."'");

				$status = 'S';

				$sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`)
				values(null,'".$material_deatils['material_code']."','".$material_deatils['material_name']."','".$material_deatils['vendor_id']."', '".$_REQUEST['inv_unit_type'.$i]."', '".( $material_deatils['inventory_qty'] + $quantityToRunBatch)."', '".$material_deatils['inventory_qty']."','$status', '$quantityToRunBatch','1','".$_POST['batch_code']."','".$_SESSION['loginname']."', ".time().", 'Material quantity is locked for planned batch ".$_POST['batch_code']."','Y' )";
				$this->query($sql);*/
				/*************************Update plan_basic_info Table***************/
			}
		}
		return true;
	}

	function edit_plan_batch()
	{

		$batch_id=$_REQUEST['batch_id'];
		$item_id=$_POST['item_id_hidden'];
		
		
		if($_POST['bonus_qty']==''){
			$_POST['bonus_qty']='0.00';
		}
		if($_POST['wastage_tolerance']==''){
			$_POST['wastage_tolerance']='0.00';
		}

		/********************************Update plan_basic_info Table****************/
		$field_name=array("item_id","batch_code","bonus_qty","final_item_size","item_qty","wastage_tolerance","lot_no","expiry_date","modified_by","modified_on");

		$value=array("'".$_POST['item_id_hidden']."'","'".$_POST['batch_code']."'","'".$_POST['bonus_qty']."'","'".$_POST['final_item_size']."'","'".$_POST['item_qty']."'","'".$_POST['wastage_tolerance']."'","'".$_POST['lot_no']."'","'".$_POST['expiry_date']."'","'".$_SESSION['logged_in_user_name']."'","'".time()."'");

		$where=" WHERE id='".$batch_id."'";
		$this->modRec("$this->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);
		/********************************Update plan_basic_info Table****************/



		$this->deleteRec_updated("$this->BATCH_FINAL_MATERIAL_LIST"," where batch_id='".$_REQUEST['batch_id']."'");
		$field_final_material_list="batch_id,material_id,mat_code,inventory_required,material_receive_id,bom_qty,inventory_qty,used,balance";
		$this->deleteRec_updated("$this->BATCH_INVENTORY_QTY"," where batch_id='".$_REQUEST['batch_id']."'");

		$mat_code_string=$_REQUEST['mat_code_string'];
		$mat_code_array=explode(",",$mat_code_string);

		for($i=0;$i<count($mat_code_array);$i++)
		{
			//************************Insert into batch_final_material_list**************************
			$mat_code=$mat_code_array[$i];
			$value_final_material_list="'".$batch_id."','".$_REQUEST['mat_master_id_final'.$mat_code]."','".$mat_code."','".$_REQUEST['qty_to_run_batch_final'.$mat_code]."','".$_REQUEST['material_receive_id_final'.$mat_code]."','".$_REQUEST['bom_qty_per_item_final'.$mat_code]."','".$_REQUEST['inventory_qty_final'.$mat_code]."','".$_REQUEST['used_final'.$mat_code]."','".$_REQUEST['balance_final'.$mat_code]."'";

			$this->insertRec("$this->BATCH_FINAL_MATERIAL_LIST",$field_final_material_list,$value_final_material_list);
			//***********************Insert into batch_final_material_list***************************


			//**********************Insert into batch_inventory_qty**********************************//
			$field_inventory="item_id,batch_id,material_id,material_code,inventory_qty,production_qty,remaining_qty,modified_by,modified_on";
			$value_inventory="'".$item_id."','".$batch_id."','".$_REQUEST['mat_master_id_final'.$mat_code]."','".$mat_code."','".$_REQUEST['inventory_qty_final'.$mat_code]."','".$_REQUEST['used_final'.$mat_code]."','".$_REQUEST['balance_final'.$mat_code]."','".$_SESSION['logged_in_user_name']."','".time()."'";
			$this->insertRec("$this->BATCH_INVENTORY_QTY",$field_inventory,$value_inventory);
			//**********************Insert into batch_inventory_qty**********************************//
		}

		/********************************Update plan_batch_material_info Table****************/
		$this->deleteRec_updated("$this->PLAN_BATCH_MATERIAL_INFO"," where batch_id='".$_REQUEST['batch_id']."'");

		/*	$field_basic="batch_id,mat_master_id,material_type,mat_name,mat_code,inventory_qty,inventory_qty_unit,qc_qty,pending_receive_qty,bom_qty_per_item,bom_qty_per_item_unit,qty_to_run_batch,qty_to_run_batch_unit,short_or_excess,short_or_excess_unit,modified_by,modified_on";


		for($i=0;$i<$_REQUEST['number_of_row'];$i++)
		{
			$mat_id=$_POST['mat_master_id'.$i];
			if(isset($_POST['rad_button'.$i]))
			{
				$value_basic="'".$_REQUEST['batch_id']."','".$mat_id."','".$_POST['material_type'.$i]."','".addslashes($_POST['mat_name'.$i])."','".$_POST['mat_code'.$i]."','".$_POST['inventory_qty'.$i]."','".$_POST['inventory_qty_unit'.$i]."','".$_POST['qc_qty'.$i]."','".$_POST['pending_receive_qty'.$i]."','".$_POST['bom_qty_per_item'.$i]."','".$_POST['bom_qty_per_item_unit'.$i]."','".$_POST['qty_to_run_batch'.$i]."','".$_POST['qty_to_run_batch_unit'.$i]."','".$_POST['short_or_excess'.$i]."','".$_POST['short_or_excess_unit'.$i]."','".$_SESSION['logged_in_user_name']."','".time()."'";
				$this->insertRec("$this->PLAN_BATCH_MATERIAL_INFO",$field_basic,$value_basic);
			}
		}*/
		$field_material="batch_id,mat_master_id,material_type,sgcf,mat_name,mat_code,inventory_qty,inventory_qty_unit,inventory_unit_type,qc_qty,pending_receive_qty,bom_qty_per_item,bom_qty_per_item_unit,bom_unit_type,qty_to_run_batch,qty_to_run_batch_unit,short_or_excess,short_or_excess_unit,used_qty,wasted_qty,total_used_qty,modified_by,modified_on,reason";
		for($i=0;$i<$_REQUEST['number_of_row'];$i++)
		{
			$mat_id=$_POST['mat_master_id'.$i];
			if(isset($_POST['rad_button'.$i]))
			{
				$value_material="'".$batch_id."','".$mat_id."','".$_POST['material_type'.$i]."','".$_POST['scf'.$i]."','".addslashes($_POST['mat_name'.$i])."','".$_POST['mat_code'.$i]."','".$_POST['inventory_qty'.$i]."','".$_POST['inv_unit_type'.$i]."','".$_POST['inventory_unitType'.$i]."','".$_POST['qc_qty'.$i]."','".$_POST['pending_receive_qty'.$i]."','".$_POST['bom_qty_per_item'.$i]."','".$_POST['bom_qty_per_item_unit'.$i]."','".$_POST['bom_qty_per_item_unit_type'.$i]."','".$_POST['qty_to_run_batch'.$i]."','".$_POST['qty_to_run_batch_unit'.$i]."','".$_POST['short_or_excess'.$i]."','".$_POST['short_or_excess_unit'.$i]."','".$_POST['used_qty'.$i]."','".$_POST['wasted_qty'.$i]."','".$_POST['total_used_qty'.$i]."','".$_SESSION['logged_in_user_name']."','".time()."','".$_POST['reasontoselect'.$i]."'";
				$this->insertRec("$this->PLAN_BATCH_MATERIAL_INFO",$field_material,$value_material);
			}
		}

		/********************************Update plan_batch_material_info Table****************/


		/*******************************Update production room table*************************/
		 $schedule_start_time_array=explode("-",$_POST['schedule_start_time']);
		 $schedule_end_time_array=explode("-",$_POST['schedule_end_time']);

		 $schedule_start_time=strtotime($schedule_start_time_array[0]."/".$schedule_start_time_array[1]."/".$schedule_start_time_array[2]);

		 $schedule_end_time=strtotime($schedule_end_time_array[0]."/".$schedule_end_time_array[1]."/".$schedule_end_time_array[2]);


		 $field_name=array("room_id","schedule_start_time","schedule_end_time","processing_line_id","qty_per_pallet","no_of_tags","is_active");
		 $value=array("'".$_POST['room_id']."'","'".$schedule_start_time."'","'".$schedule_end_time."'","'".$_POST['processing_line_id']."'","'".$_POST['qty_per_pallet']."'","'".$_POST['no_of_tags']."'","'Y'");

		 $where=" WHERE batch_id='".$batch_id."'";
		 $this->modRec("$this->BATCH_PRODUCTION_ROOM",$field_name,$value,$where);
		/*******************************Update production room table*************************/
		return $batch_id;
	}


	function plan_batch_check()
	{
		$error_str='';
		for($i=0;$i<$_REQUEST['number_of_row'];$i++)
		{
			if(!empty($_POST['rad_button'.$i]))
			{
				//SELECT SUM(inventory_qty) FROM `material_receive` WHERE `material_master_id` = 127
				$inv_quantity = $this->select_single_rs("$this->MATERIAL_RECEIVE"," SUM(inventory_qty) as inv ", "WHERE material_master_id='".$_REQUEST['mat_master_id'.$i]."'");

				//commented by Indranil Basu
				//echo 'SELECT SUM(inventory_qty) FROM `material_receive` WHERE `material_master_id` = '.$_REQUEST['mat_master_id'.$i].'<br>';
				//echo $_REQUEST['qty_to_run_batch'.$i].'>'.$inv_quantity['inv'].'<br>';
				//if($_REQUEST['qty_to_run_batch'.$i]>$inv_quantity['inv'])
				//{
				if($_REQUEST['short_or_excess'.$i]<0){
					$sql_material_info=$this->select_single_rs("$this->MATERIAL_MASTER mm,$this->MATERIAL_RECEIVE mr","*","WHERE mm.id=mr.material_master_id AND mr.material_code='".$_REQUEST['mat_code'.$i]."'");

					$error_str .='<li>Insufficient Inventory for the Material "'.stripslashes($sql_material_info['material_name']).'" (#'.$_REQUEST['mat_code'.$i].').</li>';
				}
			}else{
				$isAlreadySelected = false;
				for($j=0;$j<$_REQUEST['number_of_row'];$j++){
					if($_REQUEST['mat_master_id'.$i] == $_REQUEST['mat_master_id'.$j] && !empty($_POST['rad_button'.$j])){
					    $isAlreadySelected = true;
					}
				}
				if(!$isAlreadySelected){
					$sql_material_info=$this->select_single_rs("$this->MATERIAL_MASTER mm","*","WHERE mm.id='".$_REQUEST['mat_master_id'.$i]."'");
					$error_str .='<li>All the required materials should be selected '.stripslashes($sql_material_info['material_name']).'</li>';
				}
			}
		}
		if(!empty($_REQUEST['rad_button']))
		{
			foreach($_REQUEST['rad_button'] as $value)
			{
				$sql_material_info=$this->select_single_rs("$this->MATERIAL_MASTER mm,$this->MATERIAL_RECEIVE mr","*","WHERE mm.id=mr.material_master_id AND mr.material_code='".$value."'");

				$error_str .='<li>Bom Material "'.stripslashes($sql_material_info['material_name']).'" (#'.$value.') has not yet received for the item #'.$_REQUEST['item_id_hidden'].'.</li>';
			}
		}
		return $error_str;
	}


	function cancel_batch()
	{
		$batch_id = $_REQUEST['batch_id'];
		$field_name = array("batch_status_id");
		$value = array("'6'");
		$where = " WHERE id='".$batch_id."'";
		$this->modRec("$this->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);


		$this->deleteRec_updated("$this->PLAN_BATCH_MATERIAL_INFO"," where batch_id='".$_REQUEST['batch_id']."'");
		$this->deleteRec_updated("$this->BATCH_FINAL_MATERIAL_LIST"," where batch_id='".$_REQUEST['batch_id']."'");
		$this->deleteRec_updated("$this->BATCH_INVENTORY_QTY"," where batch_id='".$_REQUEST['batch_id']."'");


		$sql_batch = $this->select_single_rs("$this->PLAN_BATCH_BASIC_INFO","*","WHERE id='".$batch_id."'");

		$batch_code = $sql_batch['batch_code'];


		/*$sql_stock_history = $this->select_result_set("$this->STOCK_HISTORY_MASTER"," ","WHERE  batch_code='".$batch_code."' and change_status='S'", "stock_history_id, material_code, material_name, vendor_id, unit_type, new_qty_in_stock, change_status, `change`");

		foreach($sql_stock_history as $stockHistory){
		    $field_name = array("inventory_qty","in_production_qty");
		    if($stockHistory['change_status'] == 'S'){
			$value = array("inventory_qty + ".$stockHistory['change'], "in_production_qty - ".$stockHistory['change']);
		    }
		    $where = " WHERE material_code='".$stockHistory['material_code']."'";
		    $this->modRec("$this->MATERIAL_RECEIVE", $field_name, $value, $where);

		    $sql = "insert into stock_history_master (
			  `stock_history_id`,
			  `material_code`,
			  `material_name`,
			  `vendor_id`,
			  `unit_type`,
			  `last_qty_in_stock`,
			  `new_qty_in_stock`,
			  `change_status`,
			  `change`,
			  `reason_id`,
			  `batch_code`,
			  `reason_by`,
			  `reason_date`,
			  `comment`,
			  `is_active`)
			  values(
			  null,
			  '".$stockHistory['material_code']."',
			  '".$stockHistory['material_name']."',
			  '".$stockHistory['vendor_id']."',
			  '".$stockHistory['unit_type']."',
			  '".$stockHistory['new_qty_in_stock']."',";
		    if($stockHistory['change_status'] == 'S'){
		      $sql .= "'".($stockHistory['new_qty_in_stock'] + $stockHistory['change'])."',
			  'A',
			  '".$stockHistory['change']."',";
		    }
		    $sql .= "'1',
			  '".$batch_code."',
			  '".$_SESSION['loginname']."',
			  ".time().",
			  'Material quantity is released because batch ".$_POST['batch_code']." is cancelled',
			  'Y' )";

		    $this->query($sql);
		}*/
		return $batch_id;
	}

	function finish_batch()
	{
		/**
		* get batch status
		*/
		$batch_status=$this->select_single_rs("$this->PLAN_BATCH_BASIC_INFO as pbbi","batch_status_id","
		WHERE pbbi.id='".$_REQUEST['batch_id']."'","");


		$effective_date_array=explode("-",$_POST['effective_date']);
		$effective_date=strtotime($effective_date_array[0]."/".$effective_date_array[1]."/".$effective_date_array[2]);

		if($batch_status['batch_status_id'] <= 4){

			$sql_material_info=$this->select_result_set("$this->BATCH_MATERIAL_USAGE bmu,$this->PLAN_BATCH_MATERIAL_INFO pbmi"," ORDER BY usage_id","WHERE  pbmi.id=bmu.material_info_id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","bmu.usage_id");



			if(empty($sql_material_info)){


				/**
				* Insert basic info into batch finish table
				*/
				$field1="batch_id,finish_status_id,modified_by,modified_on";
				$value1="'".$_POST['batch_id']."',1,'".$_SESSION['logged_in_user_name']."','".time()."'";
				$table1="$this->BATCH_FINISH";
				$this->insertRec($table1,$field1,$value1);


				/**
				* Insert basic info into material usage table
				*/
				$sql_material_info=$this->select_result_set("$this->PLAN_BATCH_MATERIAL_INFO pbmi, $this->MATERIAL_RECEIVE mr"," ORDER BY pbmi.id","WHERE pbmi.mat_code=mr.material_code AND pbmi.mat_master_id=mr.material_master_id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","pbmi.batch_id, pbmi.qty_to_run_batch, pbmi.qty_to_run_batch_unit, pbmi.inventory_qty_unit ,pbmi.id as pbmiid, mr.qty_received, mr.inventory_qty, mr.in_production_qty");

				$i=1;
				foreach($sql_material_info as $material_info){
					$id=$material_info['pbmiid'];
					$converted_qty_to_run_batch = $this->getConversion($material_info['qty_to_run_batch'],$_POST['qty_to_run_batch_unit_type'.$i],$_POST['qty_to_run_batch_unit'.$i],$_POST['inventory_qty_unit_type'.$i],$_POST['inventory_qty_unit'.$i],$_POST['spgt'.$i]);
					$remaining_inventory = $material_info['inventory_qty'] - $converted_qty_to_run_batch;


					$field2="material_info_id,good,bad,total,material_use_unit,remaining_inventory,initial_inventory,inventory_qty_unit,batch,overall";
					$value2="'".$id."','".$material_info['qty_to_run_batch']."','0.00000','".$material_info['qty_to_run_batch']."','".$material_info['qty_to_run_batch_unit']."','".$remaining_inventory."','".$material_info['qty_received']."','".$material_info['inventory_qty_unit']."','".$material_info['batch_id']."','N/A'";
					$table2="$this->BATCH_MATERIAL_USAGE";
					$this->insertRec($table2,$field2,$value2);
					$i++;
				}
			}
			else
			{
				/**
				* update material usage table table
				*/
				$sql_material_info=$this->select_result_set("$this->BATCH_MATERIAL_USAGE bmu,$this->PLAN_BATCH_MATERIAL_INFO pbmi"," ORDER BY usage_id","WHERE  pbmi.id=bmu.material_info_id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","bmu.material_info_id");

				foreach($sql_material_info as $material_info){
					$id=$material_info['material_info_id'];
					$field2=array("good","bad","total","material_use_unit","remaining_inventory","initial_inventory","inventory_qty_unit","batch","overall");
					$value2=array("'".$_POST['good'.$id]."'","'".$_POST['bad'.$id]."'","'".$_POST['total'.$id]."'","'".$_POST['material_use_unit'.$id]."'","'".$_POST['remaining_inventory'.$id]."'","'".$_POST['initial_inventory'.$id]."'","'".$_POST['inventory_qty_unit_usage'.$id]."'","'".$_POST['batch'.$id]."'","'".$_POST['overall'.$id]."'");

					$where2=" WHERE material_info_id ='".$id."'";
					$table2="$this->BATCH_MATERIAL_USAGE";
					$this->modRec($table2,$field2,$value2,$where2);
				}

			}
			/**
			* Update the batch status
			*/
			$field3=array("batch_status_id");
			$value3=array("4");
			$where3=" where id='".$_REQUEST['batch_id']."'";
			$this->modRec("$this->PLAN_BATCH_BASIC_INFO",$field3,$value3,$where3);
		}
		/**
		* Update basic info of batch finish table
		*/
		$field1=array("batch_id","finish_status_id","modified_by","modified_on");
		$value1=array("'".$_REQUEST['batch_id']."'",1,"'".$_SESSION['logged_in_user_name']."'","'".time()."'");

		$where1=" WHERE batch_id='".$_REQUEST['batch_id']."'";
		$this->modRec("$this->BATCH_FINISH",$field1,$value1,$where1);
	}

	/*************************************ADD PRODUCTION TEST QUESTION**********/
	function production_question()
	{
		$table="$this->PRE_PRODUCTION_TEST";

		for($i=1;$i<=$_POST['maxrow'];$i++)
		{
			if($_POST['txtLabel'.$i])
			{
				$sql="insert into ".$table."  (`batch_id` ,`question`, `type`  ,`modified_on`)VALUES ('".$_POST['batCode']."','".$_POST['txtLabel'.$i]."','".$_POST['txtDoc']."','".time()."')";
				$this->query($sql);
			}
		}
		header("location: pre_production_chk.php");
	}

	/*************************************END PRODUCTION TEST****************/
	function edit_finish_test()
	{
		$table="$this->PRODUCTION_TEST_SIGNATURE";


		for($i=1;$i<$_REQUEST['number_of_row'];$i++)
		{
			$test_id=$_REQUEST['test_id'.$i];
			$batch_id=$_REQUEST['batch_id'];
			$id=$_REQUEST['id'.$i];

			$where="WHERE test_id='".$test_id."'
				AND batch_id='".$batch_id."'";
			$record_count=$this->select_num_rows("$this->PRODUCTION_TEST_SIGNATURE","",$where,"*");

			if($record_count==0)
			{
				$fields="test_id,batch_id,a_value";
				$values="'".$test_id."','".$batch_id."','".$_REQUEST['a_value'.$i]."'";
				$table="$this->PRODUCTION_TEST_SIGNATURE";
				$this->insertRec($table,$fields,$values);
			}
			else
			{
				$field_name=array("a_value");
				$value=array("'".$_REQUEST['a_value'.$i]."'");
				$where=" WHERE id='".$id."'";
				$this->modRec("$this->PRODUCTION_TEST_SIGNATURE",$field_name,$value,$where);
			}
		}

		$field_name=array("batch_status_id");
		$value=array("2");
		$where=" where id='".$_REQUEST['batch_id']."'";
		$this->modRec("$this->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);
	}

	function getBackLabel($mat_id)
	{
		$sqlBacklabel=$this->select_result_set("$this->BACK_LABEL"," order by date asc"," WHERE material_id='".$mat_id."' AND `status`='1'");

		return $sqlBacklabel;
	}
	function userInfo()
	{
		$sql_user=$this->select_result_set("$this->USERS_MASTER"," ORDER BY id asc","","*");
		return $sql_user;
	}

	private function strToTime($tmestring)
	{
		$tmestring = preg_split("/[\s]/", $tmestring);
		$strdate = preg_split("/[-]/", $tmestring[0]);
		$mm = $strdate[0];
		$dd = $strdate[1];
		$yyyy = $strdate[2];
		$strTime = preg_split("/[:]/", $tmestring[1]);
		$hr = $strTime[0];
		$min = $strTime[1];
		$ampm = $tmestring[2];

		if($ampm == "PM")
		$hr = $hr+12;

		$time = mktime($hr,$min,0,$mm,$dd,$yyyy);
		return $time;
	}

	function numberFormatIfDecimal($number, $decimals = 3)
	{
		$number = (float)$number;

		if(preg_match("/\./", $number))
		{
			$number= number_format($number,$decimals,".","");
			$number = (float)$number;
			return $number;
		}
		else
		{
			return $number;
		}
	}
	function getAllPendingReceive($material_code)
	{
		$partial_receive=$this->select_single_rs("$this->MATERIAL_RECEIVE as mr","remaining_qty","
		WHERE mr.material_code='".$material_code."'
		ORDER BY mr.id DESC",""); //get all qty from partial receive

		$total_pending_receive=$partial_receive['remaining_qty'];
		return $total_pending_receive;
	}
	function getCategory($category_id)
	{
		$sqlCategory="select category_name from $this->MATERIAL_CATEGORY_MASTER where id='".$category_id."'";

		$rsCategory=mysql_query($sqlCategory) or die("Error in getting category info ".mysql_error());
		$rowCategory=mysql_fetch_assoc($rsCategory);

		return $rowCategory['category_name'];
	}
	function getMaterialDetails($material_type)
	{
		$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm,$this->COSTBASIS_MASTER as cm";
		$field_name="bom.material_master_id as mid,mm.material_name,bom.qty as bomqty,bom.unit_id,mm.material_category_id as material_category,cm.name";

		$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and cm.id=bom.unit_id and bom.material_type='".$material_type."' and im.id='".$_REQUEST['item_id']."'";
		$materialArray=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);
		return $materialArray;
	}

	function finalMaterialList($batch_id=0)
	{
		$sql_final_batch_materials = $this->select_result_set("$this->BATCH_FINAL_MATERIAL_LIST AS bfml, $this->MATERIAL_MASTER AS mm, $this->MATERIAL_RECEIVE AS mr LEFT JOIN $this->INVENTORY_CELL as ic"," ORDER BY bfml.final_list_id"," ON ic.material_code=mr.material_code WHERE bfml.material_id = mm.id AND mr.material_master_id=mm.id AND mr.material_code=bfml.mat_code AND bfml.batch_id='".$batch_id."'"," ic.loc_id_num, mm.material_name, mr.material_code, bfml.*");

		$final_batch_material_list = array();
		foreach($sql_final_batch_materials as $final_batch_materials)
		{
			$final_batch_materials["bom_qty"] = $this->numberFormatIfDecimal($final_batch_materials["bom_qty"]);
			$final_batch_materials["inventory_required"] = $this->numberFormatIfDecimal($final_batch_materials["inventory_required"]);
			$final_batch_materials["inventory_qty"] = $this->numberFormatIfDecimal($final_batch_materials["inventory_qty"]);
			$final_batch_materials["used"] = $this->numberFormatIfDecimal($final_batch_materials["used"]);
			$final_batch_materials["balance"] = $this->numberFormatIfDecimal($final_batch_materials["balance"]);
			$insertflag=false;
			for($i=0; $i< count($final_batch_material_list); $i++)
			{
				for($j=0; $j< count($final_batch_material_list[$i]); $j++)
				{
					if ($final_batch_materials["material_id"] == $final_batch_material_list[$i][$j]["material_id"])
					{
						$insertflag=true;
						$final_batch_material_list[$i][($j+1)] = $final_batch_materials;
						break;
					}
				}
			}
			if($insertflag === false)
			{
				$cou = count($final_batch_material_list);
				$final_batch_material_list[$cou][count($final_batch_material_list[$cou])] = $final_batch_materials;
			}
		}

		return $final_batch_material_list;
	}

	function consumeMaterial($material_code,$batch_id,$batch_code)
	{

	if($batch_id !="" && $batch_code != "" && $material_code!="")
	{

		$batch_status=$this->select_single_rs("$this->PLAN_BATCH_BASIC_INFO as pbbi","batch_status_id","
		WHERE pbbi.id='".$batch_id."'","");


		$stock_adj_hist = $this->select_single_rs("$this->STOCK_HISTORY_MASTER as shm, $this->MATERIAL_RECEIVE as mr","mr.inventory_qty, mr.in_production_qty, shm.*"," WHERE mr.material_code = shm.material_code AND shm.material_code='".trim($material_code)."' order by shm.stock_history_id desc");

			if($stock_adj_hist)
			{
			       $inventoryQuantity = $stock_adj_hist['inventory_qty'];
			       $inProductionQuantity = $stock_adj_hist['in_production_qty'];

			       /****** Clear the inventory table ******/
			       $field_name = array("inventory_qty","in_production_qty");
			       $value = array('0.00000', '0.00000');
			       $where = " WHERE material_code='".trim($stock_adj_hist["material_code"])."'";
			       $this->modRec("$this->MATERIAL_RECEIVE", $field_name, $value, $where);

			       if($batch_status <= 1)
			       {
                                /***** Remove Materials from plan_batch_material_info ************/
		                $sql="Delete from plan_batch_material_info where batch_id='".trim($batch_id)."' and mat_code='".trim($material_code)."'";
			       }

			       /******** Add a entery to stock Adjustment table *****/
			       $status = 'S';
			       $sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`)
			       values(null,'".trim($stock_adj_hist['material_code'])."','".$stock_adj_hist['material_name']."','".$stock_adj_hist['vendor_id']."', '".$stock_adj_hist['unit_type']."', '".$stock_adj_hist['inventory_qty']."', '0.00000','$status', '".$stock_adj_hist['inventory_qty']."','1','".trim($batch_code)."','".$_SESSION['loginname']."', ".time().", 'Material depleted before batch ".trim($batch_code)." processing','Y' )";
			       $this->query($sql);
			}
			else{
			       $stock_adj_hist = $this->select_single_rs("$this->MATERIAL_RECEIVE as mr
							left join $this->PURCHASE_ORDER AS po ON mr.po_id=po.id
							left join $this->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
							left join $this->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
							left join $this->PO_MATERIALS AS pom ON pom.po_id = po.id
							left join $this->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$this->COSTBASIS_MASTER AS cbm","distinct mr.id,mm.material_name,cbm.id as unit_type,mr.*"," WHERE (cbm.id=pom.cost_basis_id OR cbm.id=vmm.fix_costBasis_unit) AND mr.material_code='".trim($material_code)."' order by mr.id desc");

			       $inventoryQuantity = $stock_adj_hist['inventory_qty'];
			       $inProductionQuantity = $stock_adj_hist['in_production_qty'];

			       /****** Clear the inventory table ******/
			       $field_name = array("inventory_qty","in_production_qty");
			       $value = array('0.00000', '0.00000');
			       $where = " WHERE material_code='".trim($stock_adj_hist["material_code"])."'";
			       $this->modRec("$this->MATERIAL_RECEIVE", $field_name, $value, $where);

                                if($batch_status <= 1)
				{
                                /***** Remove Materials from plan_batch_material_info ************/
		                $sql="Delete from plan_batch_material_info where batch_id='".trim($batch_id)."' and mat_code='".trim($material_code)."'";
			        }
			       /******** Add a entery to stock Adjustment table *****/
			       $status = 'S';
			       $sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`)
			       values(null,'".trim($stock_adj_hist['material_code'])."','".$stock_adj_hist['material_name']."','".$stock_adj_hist['vendor_id']."', '".$this->getUnitName($stock_adj_hist['unit_type'])."', '".$stock_adj_hist['inventory_qty']."', '0.00000','$status', '".$stock_adj_hist['inventory_qty']."','1','".trim($batch_code)."','".$_SESSION['loginname']."', ".time().", 'Material depleted before batch ".trim($batch_code)." processing','Y' )";
			       $this->query($sql);
			}

	}
	else
	{
	   echo "Invalid parameter list supplied.";
	}
	}

	function add_final_batch_document()
	{

		$batch_id = $_POST['batch_id'];
		$filename = $_FILES['pdf_path']['name'];
		$size     = $_FILES['pdf_path']['size'];
		$tmpname  = $_FILES['pdf_path']['tmp_name'];

		if(!empty($filename))
		{
			$ext = strtolower(end(explode('.', $filename)));
			if($ext=="pdf" || $ext=="gif" || $ext=="jpeg" || $ext=="jpg")
			{
				$filename1="batch".time().".".$ext;
				$dest="../uploads/files/batch_document/$filename1";

				if(!move_uploaded_file($tmpname,$dest))
				{
					$this->generate_error(17);
					header("location: completed_batch.php?err=17&batch_id=".$batch_id."&page_action=batch&mode=accepted");
				}
				else
				{
					chmod("$dest",0777);
					$fieldname="batch_id,pdf_path,date,modified_by,descr,revision_no";
					$value="'".$batch_id."','".$filename1."','".time()."','admin','".$_POST['descr']."','".$_POST['revision_no']."'";
					$this->insertRec("batch_document",$fieldname,$value);
					$this->generate_error(19);
					header("location: completed_batch.php?err=19&batch_id=".$batch_id."&page_action=batch&mode=accepted");
				}
			}
			else
			{
				$this->generate_error(18);
				header("location: completed_batch.php?err=18&batch_id=".$batch_id."&page_action=batch&mode=accepted");
			}
		}
		else
		{
			$filename1 = '';
		}
	}

	function getBatchMaterialCost($batch_code){


		$total_cost_of_batch = $this->getCompletedBatchCost($batch_code);
		if(!empty($total_cost_of_batch))
		{
			return $total_cost_of_batch;
		}
		$total_cost_of_batch = 0;


		$sql_bom=$this->select_result_set("$this->PLAN_BATCH_BASIC_INFO pbbi,$this->PLAN_BATCH_MATERIAL_INFO pbmi,$this->MATERIAL_MASTER mm,$this->MATERIAL_RECEIVE mr","","
		WHERE pbmi.batch_id=pbbi.id
		AND mm.id=pbmi.mat_master_id
		AND mm.id=mr.material_master_id
		AND pbmi.mat_code=mr.material_code
		AND pbbi.batch_code='".$batch_code."'
		ORDER BY mr.date_received","pbmi.id as pbmiid,pbmi.mat_master_id,pbmi.bom_qty_per_item,pbmi.bom_qty_per_item_unit,
		pbmi.qty_to_run_batch,pbmi.qty_to_run_batch_unit,pbmi.qty_to_run_batch_unit qtyRequiredUnitID,mr.qty_received,mr.inventory_qty,mr.po_id,pbmi.inventory_qty_unit,pbmi.mat_code,pbmi.material_type,mm.material_name, pbmi.bom_unit_type, pbmi.inventory_unit_type, pbmi.sgcf, pbmi.used_qty, pbmi.wasted_qty, pbmi.total_used_qty, pbmi.id as pbiid");



		for($i=0;$i<count($sql_bom);$i++){

			$sqlLastPurchaseInfo="SELECT price,unit_amount,pm.* FROM $this->PO_MATERIALS AS pm,$this->VENDOR_MATERIALS AS vm,$this->COSTBASIS_MASTER as cm,$this->PURCHASE_ORDER AS po WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and po.id=pm.po_id and pm.po_id='".$sql_bom[$i]['po_id']."' and pm.material_id='".$sql_bom[$i]['mat_master_id']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

			$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
			$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);

			$price=0;
			if(!empty($rowLastPurchaseInfo['price']) || !empty($sql_bom[$i]['po_id']))
			{
				$price=($rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount']);
			}
			else{
				$price=$this->getCompletedBatchCost($sql_bom[$i]['mat_code']);
			        $price=( $price > 0 )  ? ($price / $sql_bom[$i]['qty_received']):0;
			}
			$sql_bom[$i]['price'] = $price;

			$sql_bom[$i]['bom_qty_per_item_unit']=$this->getUnitName($sql_bom[$i]['bom_qty_per_item_unit']);

			$sql_bom[$i]['total_converted'] = $this->getConversion($sql_bom[$i]['total_used_qty'],$sql_bom[$i]['inventory_unit_type'],$sql_bom[$i]['inventory_qty_unit'],$sql_bom[$i]['bom_unit_type'],$sql_bom[$i]['bom_qty_per_item_unit'],$sql_bom[$i]['sgcf']);

			$sql_bom[$i]['total_converted'] = (double) $sql_bom[$i]['total_converted'];

			$sql_bom[$i]['actual_cost']= $sql_bom[$i]['total_converted'] * $sql_bom[$i]['price'] ;

			$total_cost_of_batch += $sql_bom[$i]['actual_cost'];


		}

	return $total_cost_of_batch;

	}

	function getCompletedBatchCost($material_code){
		$material_cost=$this->select_single_rs("batch_cost","batch_cost","WHERE material_code='".trim($material_code)."'","");
		return $material_cost['batch_cost'];
	}

}

?>
