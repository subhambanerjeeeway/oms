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
		
		if($_SERVER['REQUEST_METHOD']=="POST" && $_POST['mode']=="new_rece"){
		  $delivery_receiver_id=$po->save_delivery_receiver();
		  $gn->add_notes($delivery_receiver_id);
		 
		  header("location:info_delivery_receiver.php?last_id=".$delivery_receiver_id."&page_action=mr&color=Z1&err=The record has been saved successfully.");
		}elseif(!empty($_REQUEST['po_no'])){
			main("detail");
		}else{
		 	main("new");
		} 
		function main($str)
		{
			global $po;
			global $smarty;
			
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			
			$smarty->assign("error",$GLOBALS['err_msg']);
			if($str=="detail")
			{
			    $smarty->assign("results",$po-> select_result_set("$po->PURCHASE_ORDER po,$po->SHIPMENT_METHOD sm,$po->VENDOR_MASTER vm","","where po.po_number='".$_REQUEST['po_no']."' and po.po_status_id='9' and po.shipvia_id=sm.id and vm.id=po.vendor_id","po.id,po.po_number,po.shipvia_id,sm.method,vm.vendor_name,vm.id as vmid"));
				$smarty->assign("action_mode",$str);
				$smarty->assign("po_id",$_REQUEST['po_no']);
			}else{
				$smarty->assign("results",$po-> select_result_set("$po->PURCHASE_ORDER po,$po->SHIPMENT_METHOD sm,$po->VENDOR_MASTER vm","order by po.po_number desc","where po.po_status_id='9' and po.shipvia_id=sm.id and vm.id=po.vendor_id","po.id,po.po_number,po.shipvia_id,po.vendor_id,vm.id as vmid,vm.vendor_name"));
				$smarty->assign("action_mode",$str);
				
			}
			$smarty->assign("received_by",$_SESSION["is-login"]);
			$smarty->assign("vendor_list",$po->select_result_set("$po->VENDOR_MASTER vm"));
			$smarty->assign("ship_method",$po->select_result_set("$po->SHIPMENT_METHOD"));
			//$smarty->assign("po_materials",$po->);
			$smarty->assign("title","Delivery Receiver(with PO)");
			$smarty->assign("main","deliveryReceiver");
			$smarty->display("home.tpl");
		}
	
  		echo ob_get_clean();
?>