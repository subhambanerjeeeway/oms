<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		include "../includes/class/general_test.php";

                $breadcrumb = new breadcrumb;
                $po=new purchase_order();
		$gn=new general_notes();
		$gn->general_notes(basename($_SERVER['PHP_SELF']));
		
		
		
		if($_SERVER['REQUEST_METHOD']=="POST")
		{
			
			
			
	    
				$last_id=$po->savepo($_POST['mode']);
				$gn->add_notes($last_id);
				
				$po->generate_error('3');
				
				header("location:  po_edit.php?po_id=".$last_id."&vendor_id=".$_REQUEST["vendor_id"]);
			
			
		}
		else
		{
		   if(!isset($_REQUEST['mode']) || $_REQUEST['mode']=="")	 
				$_SESSION['err']="";
				
		
			main();
		}
		
		function main()
		{
			global $smarty;
			global $po;
			global $breadcrumb;
			
			
		       $fix_vendor_id=$_REQUEST["vendor_id"];
			
			
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."New Purchase Order";
			$smarty->assign("bread",$breadcrumb1);
			
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			
			//    +++++++++++++++    Add BY KUNAL++++++++++++++++++++
			$smarty->assign('vendor_sel',$po->select_result_set("$po->VENDOR_MASTER as vm,$po->VENDOR_MATERIALS as vms,$po->VENDORE_PRICING_MASTER as vpm","order by vendor_name"," where vm.id=vms.vendor_id and vm.id='".$fix_vendor_id."'","distinct vm.id,vm.vendor_name,vms.active_deactive_state,vm.fob"));
			
			$smarty->assign('fixed_vendor_name',$po->select_single_rs("$po->VENDOR_MASTER","*"," where id='".$fix_vendor_id."'"));
			//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++
			$smarty->assign('po_date',$po->po_date);
			$smarty->assign('po_number',$po->po_no);
			$smarty->assign('address',$po->select_result_set("$po->WARE_HOUSE_ADDRESS","order by contact_name"));
			$smarty->assign('ship_via',$po->select_result_set("$po->SHIPMENT_METHOD","order by method"));
			$smarty->assign('fob',$po->select_result_set("$po->FOB_MASTER","order by name"));
			$smarty->assign('materials',$po->select_result_set("$po->MATERIAL_MASTER","order by material_name"));
			$smarty->assign('vendor_materials',$po->get_vendor_materials());
			//print_r($po->get_vendor_materials());
			//$smarty->assign('products',$po->select_result_set("$po->PRODUCT_MASTER","order by product_name"));
			$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
			$smarty->assign('prices',$po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm,$po->MATERIAL_MASTER mm","","where vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".mktime(0, 0, 0, date("m"), date("d"), date("Y"))."'<=vpm.price_to and cbm.id=vpm.cost_basis and mm.id=vm.material_master_id and vm.vendor_id='".$fix_vendor_id."'","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.unit_amount,vpm.vendor_material_id,vpm.id as vpmid,mm.descr as mmdescr,vm.supplier_description1 as item_no"));
			
			if(!empty($_REQUEST['po_id']))
				$smarty->assign("active_note","1");
			
			if(isset($_REQUEST['po_id']))
			{
				$smarty->assign("title","Edit Purchase Order");
			}
			else
			{
				$smarty->assign("title","New Purchase Order");
			}
			if($_REQUEST['err']==10)
			{
					$smarty->assign("err","This PO has no material information . So you can not send this PO.");
			}
			$smarty->assign("main","newpo");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
		
?>

