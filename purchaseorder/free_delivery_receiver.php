<?php
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/purchase_order.php";
	include "../includes/class/general_test.php";
	
	$gn=new general_notes();
	$gn->general_notes("info_delivery_receiver.php");
	
	$po=new purchase_order();
	
	if($_SERVER['REQUEST_METHOD']=="POST" && $_POST['mode']=="new_rece")
	{
		$delivery_receiver_id=$po->save_free_delivery_receiver();
		$gn->add_notes($delivery_receiver_id);
		
		header("location:info_free_delivery_receiver.php?last_id=".$delivery_receiver_id."&page_action=mr&color=Z1&err=The record has been saved successfully.");
	}
	elseif(!empty($_REQUEST['po_no']))
	{
		main("detail");
	}
	else
	{
		main("new");
	} 
	function main($str)
	{
		global $po;
		global $smarty;
		
		$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
		/********************   GENERATE FREE MATERIAL CODE  *****/

		//$maxpo = $po->select_max_rs("$po->PO_DELIVERY_RECEIVER", "free_delivery_code");

		$mx = $po->select_single_rs("$po->PO_DELIVERY_RECEIVER","free_delivery_code as maxval","where free_delivery_code like 'F%' ORDER BY id desc limit 0,1");
		$maxpo = $mx['maxval'];

			$date=date("y");
			if($maxpo!='0')
			{
				$po_suffix=(string)((int)(substr((string)$maxpo,3,4))+1);
				$po_suffix_new=(string)((int)(substr((string)$maxpo,1,2)));
				if($po_suffix_new < $date)
				{
					$po_suffix="0001";
				}
				else
				{
					//New code to change it to 4 digit
					if(strlen($po_suffix) == 1){
					    $po_suffix = '000'.$po_suffix;
					}elseif(strlen($po_suffix) == 2){
					    $po_suffix = '00'.$po_suffix;
					}elseif(strlen($po_suffix) == 3){
					    $po_suffix = '0'.$po_suffix;
					}
				}
				
			}
			else{
				   $po_suffix="0001";
			} 
			
		$smarty->assign("current_material_receive_code","F".$date.$po_suffix);
		/******************  END OF FREE MATERIAL CODE GENERATION    ********************/

		$smarty->assign("error",$GLOBALS['err_msg']);
		if($str=="detail")
		{
			$smarty->assign("results",$po-> select_result_set("$po->PURCHASE_ORDER po,$po->SHIPMENT_METHOD sm,$po->VENDOR_MASTER vm","","where po.po_number='".$_REQUEST['po_no']."' and po.po_status_id='9' and po.shipvia_id=sm.id and vm.id=po.vendor_id","po.id,po.po_number,po.shipvia_id,sm.method,vm.vendor_name,vm.id as vmid"));

			$smarty->assign("action_mode",$str);
			$smarty->assign("po_id",$_REQUEST['po_no']);
		}
		else
		{
			$smarty->assign("results",$po-> select_result_set("$po->PURCHASE_ORDER po,$po->SHIPMENT_METHOD sm,$po->VENDOR_MASTER vm","order by po.po_number desc","where po.po_status_id='9' and po.shipvia_id=sm.id and vm.id=po.vendor_id","po.id,po.po_number,po.shipvia_id,po.vendor_id,vm.id as vmid,vm.vendor_name"));
			$smarty->assign("action_mode",$str);
			
		}
		$smarty->assign("received_by",$_SESSION["is-login"]);
		$smarty->assign("vendor_list",$po->select_result_set("$po->VENDOR_MASTER as vm,$po->VENDOR_MATERIALS as vms","order by vendor_name"," where vm.id=vms.vendor_id","distinct vm.id,vm.vendor_name,vms.active_deactive_state,vm.fob"));
		$smarty->assign("ship_method",$po->select_result_set("$po->SHIPMENT_METHOD"));
		$smarty->assign("title","Delivery Receiver(free material)");
		$smarty->assign("main","freedeliveryReceiver");
		$smarty->display("home.tpl");
	}
	echo ob_get_clean();
?>