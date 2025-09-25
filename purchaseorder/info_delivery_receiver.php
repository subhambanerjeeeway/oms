<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		include "../includes/class/general_test.php";
		
		$gn=new general_notes();
		$gn->general_notes(basename($_SERVER['PHP_SELF']));
		
		$po=new purchase_order();
		if($_POST['mode']=="edit_rec")
		{
			$gn->add_notes($_REQUEST['last_id']);
			$po->edit_delivery_receiver();
		}elseif($_POST['general_note_mode']=="add_general_note")
			{
				if(!empty($_REQUEST['last_id']) && $_POST['generalNote']!="")
				{
					$gn->add_notes($_REQUEST['last_id']);
				}
				header("location:  info_delivery_receiver.php?".$_SERVER['QUERY_STRING']);
			}
		
		else{
			main();
		}
		function main()
		{
			global $po;
			global $smarty;
			global $gn;
			
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			
			$current_page=basename($_SERVER['PHP_SELF']);
			$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['last_id']));
			if(!empty($_REQUEST['last_id']))
				$smarty->assign("active_note","1");
			
			$sql=$po->select_result_set("$po->PURCHASE_ORDER po,$po->PO_DELIVERY_RECEIVER pdr,$po->DELIVERY_RECEIVER dr,$po->VENDOR_MASTER vm,$po->MATERIAL_MASTER mm","","where pdr.id='".$_REQUEST['last_id']."' and pdr.id=dr.id and pdr.po_id=po.id and mm.id=dr.material_id and vm.id=po.vendor_id","po.id as poid,po.po_number,pdr.tracking_no,pdr.shipping_charge,mm.material_name,mm.id as mmid,pdr.id as pdrid,pdr.receive_by,pdr.shipping_comp,pdr.receive_date,vm.id as vmid,vm.vendor_name,dr.delivery_method,dr.no_of_delivered");
			
			$smarty->assign("ship_method",$po->select_result_set("$po->SHIPMENT_METHOD"));
			
			$sql_box_cond=$po->select_result_set("$po->DELIVERY_BOX_CONDITION dbc",""," where dbc.delivery_id='".$_REQUEST['last_id']."'","*");
			
			$smarty->assign("box_detail",$sql_box_cond);
			$smarty->assign("result",$sql);
			$smarty->assign("title","Delivery Receiver");

			$smarty->assign("main","deliveryedit");
			$smarty->display("home.tpl");
		}
	
  		echo ob_get_clean();
?>