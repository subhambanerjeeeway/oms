<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		
		if(empty($_REQUEST['po_id']) )
		{
		  header("location: purchase_order.php");
		}
		
		$po=new purchase_order($_REQUEST['po_id']);
		//die(print_r($po->po_materials));
		
		if($_REQUEST['mode']=="receive")
		{
		  mat_received();
		}else{
			main();
		}
		function mat_received()
		{
				global $po;
				global $smarty;
		        $po->save_materials_received();
				header("location: detail_po_report.php?po_id=".$po->po_id."&row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']);
		}
		function main()
		{	
			global $po;
			global $smarty;
			$id_val=$_REQUEST['po_id'];
			$smarty->assign('results',$po->po_array);
			$smarty->assign('materials',$po->po_materials);
			$smarty->assign("bill_to",$po->select_single_rs("$po->WARE_HOUSE_ADDRESS","*","where id='".$po->po_array['bill_to_id']."'"));
			$smarty->assign("ship_to",$po->select_single_rs("$po->WARE_HOUSE_ADDRESS","*","where id='".$po->po_array['ship_to_id']."'"));
			$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
			$smarty->assign("page",$_REQUEST['page']);

			$smarty->assign("title","Purchase Order Detail");
			$smarty->assign("main","purchaseorderdetail");
			$smarty->display("home.tpl");
		
		}
		ob_end_flush();
?>

