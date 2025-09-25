<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/unit.php";
include "../includes/class/general_test.php";

$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));
$batch=new batch_production();
$unit=new unit();



if(isset($_REQUEST["batch_id"]) && is_numeric($_REQUEST["batch_id"])){
$sql_batch_status = $batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbb","batch_status_id"," WHERE id=".$_REQUEST["batch_id"]);
$smarty->assign("batch_status_completed",$sql_batch_status["batch_status_id"]);
	//Redirect if the batch is finished
	if($sql_batch_status["batch_status_id"] > 1)
	{
	header("location: completed_batch.php?batch_id=".$_REQUEST["batch_id"]."&page_action=batch&mode=accepted");
	}

}else{
$smarty->assign("batch_status_completed","0");
}

if($_REQUEST['mode']=="add")
{
	$batch_id=$batch->add_batch();
	$gn->add_notes($batch_id);
	$gn->add_node_status($batch_id,"has planned new batch #{$_REQUEST['batch_code']} for item id #{$_REQUEST['item_id_hidden']}");
	$batch->generate_error(14);
	header("location: plan_batch.php?batch_id=$batch_id&mode=edit");
}
elseif($_REQUEST['mode']=="edit" || $_REQUEST['mode']=="plan_batch_check")
{
	global $smarty;
	global $batch;
	global $gn;

	/**********************Get General Note Info******************/
	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['batch_id']));
	/**********************Get General Note Info******************/

	$smarty->assign("all_item",$batch->all_items("item")); //fetching all item info

	$sql_batch_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi","*","where pbbi.id='".$_REQUEST['batch_id']."'");
	$sql_batch_info['item_qty']=$batch->numberFormatIfDecimal($sql_batch_info['item_qty'],5);
	$sql_batch_info['bonus_qty']=$batch->numberFormatIfDecimal($sql_batch_info['bonus_qty'],5);
	$sql_batch_info['wastage_tolerance']=$batch->numberFormatIfDecimal($sql_batch_info['wastage_tolerance'],5);
	$smarty->assign("basic_info",$sql_batch_info); //fetching plan batch info

	$item_deatils=$batch->select_single_rs("$batch->ITEM_MASTER im LEFT JOIN $batch->COSTBASIS_MASTER cbm on cbm.id=im.item_unit_id","im.id,im.item_size,cbm.name,im.item_number,im.item_type","where im.id='".$sql_batch_info['item_id']."'");
	$smarty->assign("item_details",$item_deatils); //fetching plan batch item info

	$sql_batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM pbbi","*","where pbbi.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("sql_batch_room",$sql_batch_room); //fetching production room info

	$item_id=$sql_batch_info['item_id'];

	//echo $item_id;
	//print_r($batch->select_single_rs("item_document","*","where item_id=".$item_deatils['id']." and status=1"));
	//exit(0);

	/***************************For Item Document****************************/
	$smarty->assign("item_document",$batch->select_single_rs("item_document","*","where item_id='".$item_id."' and status='1'"));
	/*********************************************************************/


	$sql_bom_material=$batch->select_result_set("$batch->MATERIAL_MASTER mm,$batch->MATERIAL_CATEGORY_MASTER mcm,$batch->ITEM_MASTER im,$batch->BOM bm left join $batch->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by bm.material_type ASC","where mcm.id=mm.material_category_id and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$item_id."'","bm.id as bomid,mm.material_name,bm.qty,bm.unit_id,bm.material_master_id,material_type,cbm.name,cbm.unitType");


	$inventory_room = $batch->select_result_set("$batch->INVENTORY_ROOM","","WHERE is_active=1","*");
	$smarty->assign('inventory_room',$inventory_room);

	$processing_line = $batch->select_result_set("processing_line","","","*");
	$smarty->assign('processing_line',$processing_line);


	/**********************Set BG color************************/
	$sql_material_array=$batch->select_result_set("$batch->MATERIAL_MASTER mm,$batch->MATERIAL_CATEGORY_MASTER mcm,$batch->ITEM_MASTER im,$batch->BOM bm left join $batch->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by bm.material_type ASC","where mcm.id=mm.material_category_id and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$item_id."'","bm.material_master_id");

	for($p=0;$p<count($sql_material_array);$p++)
	{
		$material_id=$sql_material_array[$p]['material_master_id'];
		$remainder=($p%2);
		if($remainder==0)
		{
			$bgcolor="#edeceb";	//RED
		}
		elseif($remainder==1)
		{
			$bgcolor="#d3d3d3";
		}
		$sql_bgcolor_array[$material_id]['bgcolor']=$bgcolor;
	}
	/***********************Set BG color*************************/

	/*====== Section By Abhishek for clinet requirement (The consensus is to arrange them in alphabetical order within their category) =======*/
		/****** Extracting raw materials from array **********/

		$rawMatArr=array();
		foreach($sql_bom_material as $mat)
		{
		    if($mat['material_type']=='R')
		    {
			$rawMatArr[] = $mat;
		    }
		}

		/****** Extracting package materials from array **********/

		$pakMatArr=array();
		foreach($sql_bom_material as $mat)
		{
		    if($mat['material_type']=='P')
		    {
			$pakMatArr[] = $mat;
		    }
		}

		/****** Extracting label materials from array **********/

		$lblMatArr=array();
		foreach($sql_bom_material as $mat)
		{
		    if($mat['material_type']=='L')
		    {
			$lblMatArr[] = $mat;
		    }
		}

		/***** Ordering them by there name in asc order for each of their type ****/
		function sort_mat_name($a, $b)
		{
		    return strnatcmp($a['material_name'], $b['material_name']);
		}

		usort($rawMatArr,"sort_mat_name");
		usort($pakMatArr,"sort_mat_name");
		usort($lblMatArr,"sort_mat_name");


		//pack them up again
		$sql_bom_material=array();

		foreach($rawMatArr as $mat)
		    $sql_bom_material[] = $mat;

		foreach($pakMatArr as $mat)
		    $sql_bom_material[] = $mat;

		foreach($lblMatArr as $mat)
		    $sql_bom_material[] = $mat;

        /*====== Section End By Abhishek for clinet requirement (The consensus is to arrange them in alphabetical order within their category) =======*/


	$count=0;
	foreach($sql_bom_material as $bom_material)
	{
		$material_master_id=$bom_material['material_master_id'];
		$material_Basic_info=$batch->select_single_rs("$batch->MATERIAL_MASTER mm,$batch->MATERIAL_CATEGORY_MASTER mcm","*","where mcm.id=mm.material_category_id and mm.id='".$material_master_id."' ","mm.id as mmid,mm.material_name,mm.material_category_id,mcm.category_name");

		$material_category_id=$material_Basic_info['material_category_id'];

		if($material_category_id!='8' && $material_category_id!='9')
		{

			$material_receive_info=$batch->select_result_set("$batch->PO_DELIVERY_RECEIVER AS pdr ,$batch->MATERIAL_RECEIVE mr LEFT JOIN $batch->MATERIAL_MASTER mm ON  mr.material_master_id=mm.id",""," WHERE pdr.id=mr.delivery_receiver_id and pdr.material_receive='Y' and mm.id='$material_master_id' and mr.qc_status NOT IN(7) and mr.inventory_qty > 0","mr.id as mrid,mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qty_accepted,mr.remaining_qty,mr.qc_status,mr.po_id,mr.sold_out,mr.inventory_qty,mr.exp_date,mr.delivery_receiver_id,mr.qc_material_or_not,mr.specific_gravity,mr.conversion_factor,mr.in_production_qty,mr.vendor_id");//Get The Material Receive Info

			if($material_receive_info)
			{
				foreach($material_receive_info as $result_info)
				{
					$backLabelArray=$batch->getBackLabel($material_master_id);
					$pending_receive=$batch->getAllPendingReceive($result_info['material_code']);
					$batch_material[$count]['mat_code']=$result_info['material_code'];
					$batch_material[$count]['mat_master_id']=$material_master_id;
					$batch_material[$count]['mat_name']=$material_Basic_info['material_name'];
					$batch_material[$count]['vendor_id']=$result_info['vendor_id'];

					$batch_material[$count]['pdf_path']=$backLabelArray[0]['pdf_path'];
					$batch_material[$count]['revision_no']=$backLabelArray[0]['revision_no'];
					$batch_material[$count]['date']=date("m-d-Y",$backLabelArray[0]['date']);

					$batch_material[$count]['specific_gravity']=$result_info['specific_gravity'];
					$batch_material[$count]['conversion_factor']=$result_info['conversion_factor'];

					$loc_info_array=$batch->select_single_rs("$batch->INVENTORY_CELL ic","*","where ic.material_code='".$result_info['material_code']."' ","ic.material_code");
					$batch_material[$count]['loc_id_num']=$loc_info_array['loc_id_num'];

					/*****************For material receive link****************/
					$batch_material[$count]['ponumber']=$result_info['po_id'];
					$batch_material[$count]['mrid']=$result_info['mrid'];
					$batch_material[$count]['material_master_id']=$result_info['material_master_id'];
					$batch_material[$count]['delivery_receiver_id']=$result_info['delivery_receiver_id'];
					/*****************For material receive link****************/



					$batch_material[$count]['in_production_qty'] = $batch->numberFormatIfDecimal($result_info['in_production_qty'],5);
					$batch_material[$count]['in_production_qty_disp']= (float)$batch_material[$count]['in_production_qty'];
					$in_prod_qty = (float)$batch_material[$count]['in_production_qty'];
					$batch_material[$count]['in_production_qty_disp']=$in_prod_qty;
					/** Quantity in Production */
					$sql_qty_invent=$batch->select_single_rs("$batch->BATCH_INVENTORY_QTY ","sum(production_qty)as production_qty"," where material_code ='".$result_info['material_code']."'");
					//echo $result_info['material_code']."<pre>";print_r($sql_qty_invent);echo "</pre>";
					/** Quantity in Production */


					$po_material_unit=$batch->select_single_rs("$batch->PO_MATERIALS pm,$batch->COSTBASIS_MASTER cbm","cbm.id,cbm.name,cbm.unitType","where pm.material_id='$material_master_id' AND pm.po_id='$result_info[po_id]' and pm.cost_basis_id=cbm.id");

					$batch_material[$count]['qc_status']=$result_info['qc_status'];
					$batch_material[$count]['material_qc_pending']="";

					if(!isset($po_material_unit['id'])){
					    $po_material_unit=$batch->select_single_rs("$batch->VENDOR_MATERIALS vm,$batch->COSTBASIS_MASTER cbm","cbm.id,cbm.name,cbm.unitType","where cbm.id=vm.fix_costBasis_unit and vm.vendor_id='".$batch_material[$count]['vendor_id']."' and vm.material_master_id='$material_master_id'");
					}

					if(in_array($batch_material[$count]['qc_status'],array(1,3,4,6)))
					{
						$batch_material[$count]['inventory_qty']=$batch->numberFormatIfDecimal($result_info['inventory_qty'],5);
					}
					else
					{
						$batch_material[$count]['inventory_qty']=0;
					}

					/*
					if($result_info['qc_material_or_not'] == "Y")
					{
						if($result_info['qc_status'] < 6)
						{
							$batch_material[$count]['qc_qty']=$batch->numberFormatIfDecimal($result_info['qty_received'],5);
						}
						else
						{
							$batch_material[$count]['qc_qty']=0;
						}
					}
					else
					{
						$batch_material[$count]['qc_qty']=0;
					}
					*/

					$batch_material[$count]['inventory_qty_unit']=$po_material_unit['name'];
					$batch_material[$count]['pending_receive_qty']=$batch->numberFormatIfDecimal($pending_receive);
					$batch_material[$count]['bom_qty_per_item']=$batch->numberFormatIfDecimal($bom_material['qty']);
					$batch_material[$count]['bom_qty_per_item_hidden']=$batch->numberFormatIfDecimal($bom_material['qty']);
					$batch_material[$count]['bom_qty_per_item_unit']=$bom_material['unit_id'];
					$batch_material[$count]['inventory_qty_unit']=$po_material_unit['id'];
					$batch_material[$count]['qty_to_run_batch_unit']=$po_material_unit['name'];
					$batch_material[$count]['short_or_excess_unit']=$po_material_unit['id'];
					$batch_material[$count]['bom_qty_per_item_unit_name']=$bom_material['name'];
					$batch_material[$count]['bom_qty_per_item_unit_type']=$bom_material['unitType'];
					$batch_material[$count]['inv_unit_type']=$po_material_unit['name'];
					$batch_material[$count]['inventory_unitType']=$po_material_unit['unitType'];

					//print_r($result_info);

					$qc_status_lable=array(1 => "QC Pending",3 => "QC Submitted",4 => "QC In-Process",6 => "QC Released");
					$batch_material[$count]['qc_status_lable']=$qc_status_lable[$batch_material[$count]['qc_status']];

					if(in_array($batch_material[$count]['qc_status'],array(1,3,4)))
					{
					    $batch_material[$count]['material_qc_pending']="disabled='true'";
					}


					if($batch_material[$count]['inventory_qty']>0 || $batch_material[$count]['pending_receive_qty']>0)
					{
						/***********************Get From material basic info*************/
						$sql_batch_material=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO AS pbmi,$batch->BOM AS bom,$batch->PLAN_BATCH_BASIC_INFO AS pbbi,$batch->MATERIAL_MASTER AS mm,$batch->MATERIAL_CATEGORY_MASTER AS mcm,$batch->MATERIAL_RECEIVE AS mr"," GROUP BY pbmi.mat_code ORDER BY bom.material_type"," WHERE pbmi.batch_id=pbbi.id AND pbmi.mat_master_id=bom.material_master_id AND bom.item_master_id=pbbi.item_id AND bom.material_master_id=mm.id AND mm.material_category_id=mcm.id AND mr.material_master_id=mm.id AND pbmi.batch_id='".$_REQUEST['batch_id']."' AND  pbmi.mat_code='".$result_info['material_code']."'","pbmi.*,bom.material_type,mcm.id AS mcmid");

						//print_r($sql_batch_material);

						$sql_plan_qty_sum=$batch->select_single_rs("$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->PLAN_BATCH_BASIC_INFO pbbi","sum(qty_to_run_batch) as plan_qty_sum","WHERE
						pbmi.batch_id=pbbi.id
						AND pbmi.mat_code='".$result_info['material_code']."'
						AND pbbi.batch_status_id=1");

						$batch_material[$count]['plan_qty_sum']=$batch->numberFormatIfDecimal($sql_plan_qty_sum['plan_qty_sum']);
						$batch_material[$count]['record_exist']='N';

						if(!empty($sql_batch_material))
						{

							$batch_material[$count]['record_exist']='Y';
							$loc_info_array=$batch->select_single_rs("$batch->INVENTORY_CELL ic","*","where ic.material_code LIKE '%".$result_info['material_code']."%' ","ic.material_code");
							$batch_material[$count]['loc_id_num']=$loc_info_array['loc_id_num'];
							//$batch_material[$count]['inventory_qty']=$batch->numberFormatIfDecimal($sql_batch_material[0]['inventory_qty']);
							$batch_material[$count]['inventory_qty']=$batch->numberFormatIfDecimal($result_info['inventory_qty']);
							//$batch_material[$count]['inventory_qty_unit']=$sql_batch_material[0]['inventory_qty_unit'];
							//$batch_material[$count]['qc_qty']=$batch->numberFormatIfDecimal($sql_batch_material[0]['qc_qty']);
							//$batch_material[$count]['pending_receive_qty']=$batch->numberFormatIfDecimal($sql_batch_material[0]['pending_receive_qty']);
							//$batch_material[$count]['bom_qty_per_item']=$batch->numberFormatIfDecimal($sql_batch_material[0]['bom_qty_per_item']);
							//$batch_material[$count]['bom_qty_per_item_unit']=$sql_batch_material[0]['bom_qty_per_item_unit'];
							$batch_material[$count]['qty_to_run_batch']=$batch->numberFormatIfDecimal($sql_batch_material[0]['qty_to_run_batch']);
							$batch_material[$count]['qty_to_run_batch_unit']=$po_material_unit['name'];
							$batch_material[$count]['short_or_excess']=$sql_batch_material[0]['short_or_excess'];
							$batch_material[$count]['short_or_excess_unit']=$sql_batch_material[0]['short_or_excess_unit'];
							$batch_material[$count]['used_qty']=$sql_batch_material[0]['used_qty'];
							$batch_material[$count]['wasted_qty']=$sql_batch_material[0]['wasted_qty'];
							$batch_material[$count]['total_used_qty']=$sql_batch_material[0]['total_used_qty'];
							//$batch_material[$count]['plan_qty_sum']=$batch->numberFormatIfDecimal($sql_plan_qty_sum['plan_qty_sum']);
							$batch_material[$count]['reason']=$sql_batch_material[0]['reason'];
							$inv_quantity = $batch->select_single_rs("$batch->MATERIAL_RECEIVE"," SUM(inventory_qty) as inv ", "WHERE material_master_id='".$batch_material[$count]['mat_master_id']."'");
							//echo "<pre>";print_r($batch_material);echo "</pre>".$inv_quantity['inv'];
							/*$batch_material[$count]['short_or_excess']=($batch_material[$count]['inventory_qty']-$batch_material[$count]['qty_to_run_batch']);*/
							$batch_material[$count]['short_or_excess']=($inv_quantity['inv']-$batch_material[$count]['qty_to_run_batch']);
						}

						/* This logic is not required by clinet as on 04/10/2012 as now $total_available = inventory_qty-in_production_qty
						$total_available_without_plan=($batch_material[$count]['inventory_qty']+$batch_material[$count]['qc_qty']+$batch_material[$count]['pending_receive_qty']);
						if($result_info['specific_gravity'] > 0){
												$total_available_without_plan=$batch->getConversion($total_available_without_plan,$po_material_unit['unitType'],$po_material_unit['name'],$bom_material['unitType'],$bom_material['name'],$result_info['specific_gravity']);
						} elseif($result_info['conversion_factor'] > 0){
												$total_available_without_plan=$batch->getConversion($total_available_without_plan,$po_material_unit['unitType'],$po_material_unit['name'],$bom_material['unitType'],$bom_material['name'],$result_info['conversion_factor']);
						}*/

						/*
						if($batch_material[$count]['material_master_id']=='6017'){
					print_r($batch_material[$count]);
					print_r($po_material_unit);
					echo $batch->getConversion($batch_material[$count]['inventory_qty'],$bom_material['unitType'],$bom_material['name'],$po_material_unit['unitType'],$po_material_unit['name'],$result_info['specific_gravity']);
				}
				*/


						$total_available = $batch->getConversion($batch_material[$count]['inventory_qty'],$bom_material['unitType'],$bom_material['name'],$po_material_unit['unitType'],$po_material_unit['name'],$result_info['specific_gravity']);
            //echo $batch_material[$count]['inventory_qty'],$bom_material['unitType'],$bom_material['name'],$po_material_unit['unitType'],$po_material_unit['name'],$result_info['specific_gravity']."<br/>";
						//$total_available=$batch->numberFormatIfDecimal($batch_material[$count]['inventory_qty']-$batch_material[$count]['in_production_qty']);
						$total_available=$batch->numberFormatIfDecimal($total_available);



						if($total_available<0)
						$batch_material[$count]['total_available']=0;
						else
						$batch_material[$count]['total_available']=$total_available;

						$batch_material[$count]['total_remaining_qty']= $total_available - $batch_material[$count]['total_used_qty'];
						$batch_material[$count]['total_remaining_qty']= ($batch_material[$count]['total_remaining_qty']<0) ? 0:$batch_material[$count]['total_remaining_qty'];

						/********************************Get From material basic info*************/
						$batch_material[$count]['material_type']=$bom_material['material_type'];

						if($mat_mast_new != $material_master_id || $batch_material[$count-1]['record_exist']=="Y")
						{
							$mat_mast_new = $material_master_id;
							$batch_material[$count]['mat_code_display']='style="display:block"';
						}
						else
						{
							$batch_material[$count]['mat_code_display']='style="display:none"';
						}

						$batch_material[$count]['bgcolor']=$sql_bgcolor_array[$material_master_id]['bgcolor'];
						$count++;
					}
				}
			}
			else
			{


				$backLabelArray=$batch->getBackLabel($material_master_id);
				$batch_material[$count]['pdf_path']=$backLabelArray[0]['pdf_path'];
				$batch_material[$count]['revision_no']=$backLabelArray[0]['revision_no'];
				$batch_material[$count]['material_type']=$bom_material['material_type'];
				$batch_material[$count]['bom_qty_per_item_unit']=$bom_material['unit_id'];
				$batch_material[$count]['mat_code']="N/A";
				$batch_material[$count]['mat_master_id']=$material_master_id;
				$batch_material[$count]['mat_name']=$material_Basic_info['material_name'];
				$batch_material[$count]['bom_qty_per_item']=$batch->numberFormatIfDecimal($bom_material['qty']);
				$batch_material[$count]['bgcolor']=$sql_bgcolor_array[$material_master_id]['bgcolor'];
				$count++;
			}

			$all_po_info=$batch->select_result_set("$batch->PURCHASE_ORDER AS po ,$batch->PO_MATERIALS pm,$batch->MATERIAL_MASTER mm",""," WHERE po.id = pm.po_id AND mm.id=pm.material_id AND pm.material_id='".$material_master_id."' AND po.delivery_receive_id =0 AND po.`po_status_id` NOT IN ('5','6')","po.po_number,pm.po_id,po.vendor_id,pm.qty_ordered,po.po_status_id");
			//Get The All the PO which has been raised but not been delivered yet

			if($all_po_info) //For the material which has PO Raised
			{
				foreach($all_po_info as $po_info)
				{
					$qc_status_lable=array(1 => "PO Open",2 => "PO Sent",3 => "PO Partially Received",4 => "PO Received",7=> "PO Completed",8=> "PO Confirmed(NP)",9 => "PO Confirmed");
					$batch_material[$count]['qc_status_lable']=$qc_status_lable[$po_info['po_status_id']];

					$batch_material[$count]['material_type']=$bom_material['material_type'];
					$batch_material[$count]['mat_code']="N/A";
					$batch_material[$count]['po_number']=$po_info['po_number'];
					$batch_material[$count]['bom_qty_per_item_unit']=$bom_material['unit_id'];
					$batch_material[$count]['po_material_unit']=$po_material_unit['id'];
					$batch_material[$count]['po_id']=$po_info['$po_info'];
					$batch_material[$count]['vendor_id']=$po_info['vendor_id'];
					$batch_material[$count]['mat_master_id']=$material_master_id;
					$batch_material[$count]['mat_name']=$material_Basic_info['material_name'];
					$batch_material[$count]['bom_qty_per_item']=$batch->numberFormatIfDecimal($bom_material['qty']);
					$batch_material[$count]['qty_ordered']=$batch->numberFormatIfDecimal($po_info['qty_ordered']);
					$batch_material[$count]['bgcolor']=$sql_bgcolor_array[$material_master_id]['bgcolor'];
					$count++;
				}
			}
		}
	}

	/** Commented on 2012 - January - 09
	$error_str=$batch->plan_batch_check();
	if(!empty($error_str))
	    $smarty->assign("error_str",$error_str);
	elseif($_REQUEST['mode']=="plan_batch_check" && empty($error_str))
	    header("location: pre_production.php?batch_id=$_REQUEST[batch_id]&mode=edit&color=D2");
	**/
	if($_REQUEST['mode']=="plan_batch_check"){
	    $batch->edit_plan_batch();
	    //$gn->add_notes($_REQUEST['batch_id']);
	    //$gn->add_node_status($_REQUEST['batch_id'],"has saved plan batch #{$_REQUEST['batch_code']} for item id #{$_REQUEST['item_id_hidden']}");


	    $sql_batch = $batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO","*","WHERE batch_code='".$_REQUEST['batch_code']."'");
	    //print_r($sql_batch);echo "<b>".$_REQUEST['batch_code'];die();
	    if($sql_batch['batch_status_id'] == 1)
		$batch->save_batch_inventory_in_production();

	    header("location: pre_production.php?batch_id=$_REQUEST[batch_id]&mode=edit&color=D2");
	}

	//echo "<pre>";print_r($batch_material);echo "</pre>";
	$smarty->assign("batch_mat",$batch_material); //fetching batch material info
	$sql_batch_label=$batch->select_single_rs("$batch->BATCH_LABEL_INFO bli","*","where bli.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("batch_label_info",$sql_batch_label); //fetching Batch Label info
	$smarty->assign('item_id',$item_id);
	$smarty->assign("title","Planned Batch");
	$sql_Units=$batch->select_result_set("$batch->COSTBASIS_MASTER cbm","","","*");
	$smarty->assign("units",$sql_Units);
}
elseif($_REQUEST['mode']=="update")
{
	//print_r($_POST);exit(0);
	 if(!isset($_POST['number_of_row']) && isset($_POST['back_number_of_row'])){
		echo "AA".$_POST['number_of_row']=$_POST['back_number_of_row'];
	 }
	 if(!isset($_POST['room_id']) && isset($_POST['back_room'])){
		$_POST['room_id']=$_POST['back_room'];
	 }
	 if(!isset($_POST['schedule_start_time']) && isset($_POST['back_from_date'])){
		$_POST['schedule_start_time']=$_POST['back_from_date'];
	 }
	  if(!isset($_POST['schedule_end_time']) && isset($_POST['back_to_date'])){
		$_POST['schedule_end_time']=$_POST['back_to_date'];
	 }
	  if(!isset($_POST['processing_line_id']) && isset($_POST['back_processing_line_id'])){
		$_POST['processing_line_id']=$_POST['back_processing_line_id'];
	 }
	 if(!isset($_POST['qty_per_pallet']) && isset($_POST['back_qty_per_pallet'])){
		$_POST['qty_per_pallet']=$_POST['back_qty_per_pallet'];
	 }
	 if(!isset($_POST['generalNote']) && isset($_POST['back_generalNote'])){
		$_POST['generalNote']=$_POST['back_generalNote'];
	 }
	$batch->generate_error(15);
	//Check for consumed material and then update the batch
	if(isset($_POST['consumed_material'])){
		foreach($_POST['consumed_material'] as $material_code){
		    $batch->consumeMaterial($material_code,$_REQUEST['batch_id'],$_REQUEST['batch_code']);
		}
	}
	$batch->edit_plan_batch();
	$gn->add_notes($_REQUEST['batch_id']);
	$gn->add_node_status($_REQUEST['batch_id'],"has updated planned batch #{$_REQUEST['batch_code']} for item id #{$_REQUEST['item_id_hidden']}");
	header("location: plan_batch.php?batch_id=".$_REQUEST['batch_id']."&mode=edit");
}
elseif($_REQUEST['mode']=="cancel")
{
	$batch->generate_error(16);
	$batch_id=$batch->cancel_batch();
	$gn->add_notes($_REQUEST['batch_id']);
	$gn->add_node_status($_REQUEST['batch_id'],"has cancelled batch #{$_REQUEST['batch_code']} for item id #{$_REQUEST['item_id_hidden']}");
	header("location: common_batch.php?mode=all&batch_status=6&page_action=batch&color=D6&sub_color=D61");
}
elseif($_REQUEST['mode']=="finish")
{
	//print_r($_POST);exit(0);
	$batch_id=$batch->edit_plan_batch();
	$gn->add_notes($batch_id);
	$gn->add_node_status($batch_id,"has finished the batch");

	$field_name=array("batch_status_id");
	$value=array("5");
	$where=" where id='".$_REQUEST['batch_id']."'";
	$batch->modRec("$batch->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);

	$sql_batch_material_info = $batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO pbmi, $batch->PLAN_BATCH_BASIC_INFO pbbi","","WHERE pbmi.batch_id=pbbi.id AND pbmi.batch_id='".$batch_id."'",
				"pbmi.id, pbmi.batch_id, pbbi.batch_code, pbmi.*");

	foreach($sql_batch_material_info as $usedMaterial){

		for($i=0;$i<100;$i++)
		{
			if(isset($_POST['inventory_unitType'.$i]) && $_POST['mat_code'.$i] == $usedMaterial['mat_code'])
			{
				$current_stocks = $batch->select_single_rs("material_receive","inventory_qty,material_code","where material_code = '".$usedMaterial['mat_code']."'");
				$usedMaterial['total']=$batch->getConversion($usedMaterial['total_used_qty'],$_POST['inventory_unitType'.$i],$_POST['inv_unit_type'.$i],$_POST['bom_qty_per_item_unit_type'.$i],$_POST['bom_qty_per_item_unit_name'.$i],$_POST['scf'.$i]);

				$current_inventory = $current_stocks['inventory_qty'] - $usedMaterial['total'];
				$current_inventory = ($current_inventory < 0) ? 0:$current_inventory;
				$current_inventory = $batch->numberFormatIfDecimal($current_inventory);

				$field_name	=	array("inventory_qty");
				$value	=	array($current_inventory);
				$where	=	" WHERE material_code='".$usedMaterial['mat_code']."' AND material_master_id='".$usedMaterial['mat_master_id']."'";

				$batch->modRec("$batch->MATERIAL_RECEIVE",$field_name,$value,$where);

		       	$material_deatils = $batch->select_single_rs("$batch->MATERIAL_RECEIVE as mr","mr.*"," WHERE mr.material_code='".trim($usedMaterial['mat_code'])."' order by mr.id desc");

			       $status = 'S';
			       $sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`)
			       values(null,'".$material_deatils['material_code']."','".$_POST['mat_name'.$i]."','".$material_deatils['vendor_id']."', '".$_POST['inv_unit_type'.$i]."', '".$current_stocks['inventory_qty']."', '".$material_deatils['inventory_qty']."','$status', '".$usedMaterial['total']."','1','".$usedMaterial['batch_code']."','".$_SESSION['loginname']."', ".time().", 'Material quantity is consumed for batch ".$usedMaterial['batch_code']."','Y' )";
			       $batch->query($sql);
			}
		}
	}
	header("location: completed_batch.php?batch_id=$batch_id&&page_action=batch");
}
elseif($_REQUEST['mode']=="print")
{
  	global $smarty;

	$current_page=basename($_SERVER['PHP_SELF']);

	$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['batch_id']));
	$sql_batch_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi","*","where pbbi.id='".$_REQUEST['batch_id']."'");

	$sql_batch_info["item_qty"]=$batch->numberFormatIfDecimal($sql_batch_info["item_qty"],5);
	$sql_batch_info["bonus_qty"]=$batch->numberFormatIfDecimal($sql_batch_info["bonus_qty"],5);
	$sql_batch_info["wastage_tolerance"]=$batch->numberFormatIfDecimal($sql_batch_info["wastage_tolerance"],5);

	$smarty->assign("basic_info",$sql_batch_info); //fetching plan batch info


	$item_deatils=$batch->select_single_rs("$batch->ITEM_MASTER im LEFT JOIN $batch->COSTBASIS_MASTER cbm on cbm.id=im.item_unit_id","im.item,im.item_size,cbm.name,im.item_number,im.item_type","where im.id='".$sql_batch_info['item_id']."'");
	$smarty->assign("item_details",$item_deatils); //fetching plan batch item info

	$sql_batch_material=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO AS pbmi,$batch->BOM AS bom,$batch->PLAN_BATCH_BASIC_INFO AS pbbi,$batch->MATERIAL_MASTER AS mm,$batch->MATERIAL_CATEGORY_MASTER AS mcm,$batch->MATERIAL_RECEIVE AS mr"," GROUP BY pbmi.mat_code ORDER BY bom.material_type"," WHERE pbmi.batch_id=pbbi.id AND pbmi.mat_master_id=bom.material_master_id AND bom.item_master_id=pbbi.item_id AND bom.material_master_id=mm.id AND mm.material_category_id=mcm.id AND mr.material_master_id=mm.id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","pbmi.*,bom.material_type,mcm.id AS mcmid,mr.exp_date");
	$smarty->assign("batch_mat",$sql_batch_material); //fetching batch material info



	$sql_batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM pbbi, $batch->INVENTORY_ROOM im","*","where im.id=pbbi.room_id and pbbi.batch_id='".$_REQUEST['batch_id']."'");
	$smarty->assign("sql_batch_room",$sql_batch_room); //fetching production room info



/*
	$final_batch_material_list = $batch->finalMaterialList($_REQUEST['batch_id']);
*/
/*SELECT ic.loc_id_num, mm.material_name, mr.material_code, bfml . *, pbmi.*
FROM plan_batch_material_info AS pbmi, batch_final_material_list AS bfml, material_master AS mm, material_receive AS mr
LEFT JOIN inventory_cell AS ic ON ic.material_code = mr.material_code
WHERE bfml.material_id = mm.id
AND mr.material_master_id = mm.id
AND mr.material_code = bfml.mat_code
AND pbmi.batch_id ='35'
AND pbmi.mat_master_id = bfml.material_id
AND bfml.batch_id = '35'
ORDER BY bfml.final_list_id*/

	$final_batch_material_list = $batch->select_result_set("plan_batch_material_info AS pbmi, $batch->BATCH_FINAL_MATERIAL_LIST AS bfml, $batch->MATERIAL_MASTER AS mm, $batch->MATERIAL_RECEIVE AS mr LEFT JOIN $batch->INVENTORY_CELL as ic"," ORDER BY bfml.final_list_id"," ON ic.material_code=mr.material_code WHERE bfml.material_id = mm.id AND mr.material_master_id=mm.id AND mr.material_code=bfml.mat_code AND pbmi.batch_id ='".$_REQUEST['batch_id']."' AND pbmi.mat_master_id = bfml.material_id AND bfml.batch_id='".$_REQUEST['batch_id']."'"," ic.loc_id_num, mm.material_name, mr.material_code, bfml.*, pbmi.*");

	foreach($final_batch_material_list as &$matList){
	      $matList['inventory_UnitName'] = $batch->getUnitName($matList['inventory_qty_unit']);
	      $matList['bom_UnitName'] = $batch->getUnitName($matList['bom_qty_per_item_unit']);
	}

	$smarty->assign("final_batch_material_list",$final_batch_material_list);


	$smarty->display("batch_production/final_mat_list_print.tpl");
	die();
}
else
{
	main();
}

function main()
{
	global $smarty;
	global $batch;
	global $unit;
	global $gn;

	$smarty->assign("all_item_bom",$batch->all_items("item"));
	$smarty->assign("all_item",$batch->all_items("item"));
	$smarty->assign("all_item_code",$batch->all_items("item_number"));

	$sql_room=$batch->select_result_set("$batch->LOCATION_ROOM","order by number"," where room_category_id='1'","id,number");

	$sql_production_room=$batch->select_result_set("$batch->BATCH_PRODUCTION_ROOM");

	$smarty->assign("costbasis",$batch->select_result_set("$batch->COSTBASIS_MASTER","order by name"));
	$smarty->assign("batch_room",$sql_production_room);
	$smarty->assign("production_room",$sql_room);


	$smarty->assign("title","Plan Batch");
}

	$all_batch_codes=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO","order by id desc","","batch_code");
	$batch_code_arr=array();
	foreach($all_batch_codes as $batch_code){
		$batch_code_arr[]=$batch_code['batch_code'];
	}

$smarty->assign("all_batch_codes",implode("^",$batch_code_arr));
$_SESSION['tab_menu'] = "batch";
$smarty->assign("main","batchqty");
$smarty->assign("units",$unit->units);
$smarty->assign("unit_types",$unit->unit_types);
$smarty->display("home.tpl");
echo  ob_get_clean();
?>
