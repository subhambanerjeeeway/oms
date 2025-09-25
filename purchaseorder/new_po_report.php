<?php
        //include "../includes/auth.php";
        
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		include "../includes/class/general_test.php";

        $breadcrumb = new breadcrumb;
        
		$gn=new general_notes();
		$gn->general_notes(basename($_SERVER['PHP_SELF']));
		if($_POST['mode']=="confirm-price")
		{
			$po=new purchase_order($_POST['po_id']);
			
			
			$sql_rs=$po->select_result_set("$po->PO_MATERIALS_TEMP",""," where po_id='".$_POST['po_id']."'","*");
			//print_r($sql_rs);
			foreach($sql_rs as $re)
			{
				//echo $re["price"]."=>".$re["vendor_price"];
				
				$mysql="update $po->PO_MATERIALS_TEMP set price='".$re["vendor_price"]."',extension='".$re["extension_new"]."' where po_id='".$_POST['po_id']."' and id='".$re["id"]."'";
			$po->query($mysql);
				
				
			}
			
			$mysql="update $po->PURCHASE_ORDER set po_status_id='9',po_send_date='".time()."' where id='".$_POST['po_id']."'";
			$po->query($mysql);
			$po=new purchase_order($_POST['po_id']);
			$smarty->assign('po_materials',$po->po_materials);
			
			$smarty->assign('po_array',$po->po_array);
			
			$tomail=$po->po_array['vendor_email'];
			$toname=$po->po_array['vendor_name'];
			$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
			$fromname="Weeks&Leo";
			$fromemail="oms@weeksandleo.com";
			$subject="Purchase Order # ".$po->po_array['po_number'];
			$bcc="lintest@ewaycorp.com";
			$msg="          <p align='center'>           <font color='#FF0000' size='5'>Price of Purchase Order # ".$po->po_array['po_number']." has been accepted by Weeks&Leo.</font></p><br>";
			$msg .=$smarty->fetch("purchaseorder/new_vendor_po_email.tpl");
			if(isset($po->po_array['vendor_email']) && $po->po_array['vendor_email']!="") 
			{
			$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
			}
			
			$str="Admin confirmed new price by ".$po->po_array['vendor_name'];
			$po->query($mysql);
			
			$str=$str." on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";
			
			$fieldname="notes,section_page,note_for_id,posted_on,posted_by";
		    $value="'".$str."','po_edit.php','".$_POST['po_id']."','".time()."','admin'";
			
		     $po->insertRec("$po->GENERAL_NOTES",$fieldname,$value);
			
			
			$smarty->assign('print',"y");
			$smarty->display("purchaseorder/new_vendor_po_email.tpl");
		
			
			
			header("location:  po_edit.php?po_id=".$_POST['po_id']."&page_action=po&color=Y1&sel_search=".$_REQUEST['sel_search']."&mode=".$_REQUEST['mode']."&row_per_page=".$_REQUEST['row_per_page']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']."");
			die();
			
		}elseif($_POST['mode']=="reject-price")
		{
			  // print_r($_POST);
				$po=new purchase_order($_POST['po_id']);
				$mysql="update $po->PURCHASE_ORDER set po_status_id='5',po_send_date='".time()."' where id='".$_POST['po_id']."'";
				$po->query($mysql);
				$smarty->assign('po_materials',$po->po_materials);
				$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
				$smarty->assign('po_array',$po->po_array);
			   
			    $tomail=$po->po_array['vendor_email'];
				$toname=$po->po_array['vendor_name'];
				$fromname="Weeks&Leo";
				$fromemail="oms@weeksandleo.com";
				$subject="Purchase Order # ".$po->po_array['po_number'];
				$bcc="lintest@ewaycorp.com";
				$msg="          <p align='center'>           <font color='#FF0000' size='5'>Purchase Order # ".$po->po_array['po_number']." has been cancelled now.</font></p><br>";
				$msg .=$smarty->fetch("purchaseorder/preview_po.tpl");
				if(isset($po->po_array['vendor_email']) && $po->po_array['vendor_email']!="") 
				{
				$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
				}
				
				$str="Admin rejected new price by ".$po->po_array['vendor_name'];
				$po->query($mysql);
				
				$str=$str." on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";
				
				$fieldname="notes,section_page,note_for_id,posted_on,posted_by";
			    $value="'".$str."','po_edit.php','".$_POST['po_id']."','".time()."','admin'";
				
			     $po->insertRec("$po->GENERAL_NOTES",$fieldname,$value);
					
				//$smarty->assign('print',"y");
				//$smarty->display("purchaseorder/po_email_report.tpl");
				//$po->cancelpo($_POST['mode']);
				
				header("location:  po_edit.php?po_id=".$_POST['po_id']."&page_action=po&color=Y1&sel_search=".$_REQUEST['sel_search']."&mode=".$_REQUEST['mode']."&row_per_page=".$_REQUEST['row_per_page']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']."");
				die();
			
		}elseif(isset($_REQUEST['po_id']))
		{
			
			$po=new purchase_order($_REQUEST['po_id']);
			//echo $po->po_array["po_status_id"];
			if($po->po_array["po_status_id"]>2)
			{
				header("location: ../not_authorised_client.php");
				die();
			}
			$smarty->assign('po_materials',$po->po_materials);
		
			$smarty->assign('vendor_email',$po->po_array['vendor_email']);
			$smarty->assign('po_array',$po->po_array);
			//print_r($po->po_materials);die();
			$current_page=basename($_SERVER['PHP_SELF']);
			$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['po_id']));
			$smarty->assign("display_notes","display_notes");
			$smarty->assign("mode_edit","edit_mode");
		}
		
		
		if($_SERVER['REQUEST_METHOD']=="POST")
		{
			if($_POST['mode']=="edit-price")
			{
				
				$po=new purchase_order($_POST['po_id']);
				if($po->po_array["po_status_id"]>2)
				{
					header("location: ../not_authorised_client.php");
					die();
				}
				$mysql="update $po->PURCHASE_ORDER set po_status_id='8',expected_shiping_date='".$_POST['venESD']."',confirm_by='".$_POST['venNewName']."',vendor_designation='".$_POST['venDesig']."',po_send_date='".time()."' where id='".$_POST['po_id']."'";
				
				$po->query($mysql);
				
				
				$str=$_POST['venNewName']."(".$_POST['venDesig'].") updated price of ";
				
				
				for($i=1;$i<=$_POST["total_row"];$i++)
				{
					if(!empty($_POST['newPrice'.$i]))
					{
						$mysql="update $po->PO_MATERIALS_TEMP set vendor_price='".$_POST['newPrice'.$i]."',extension_new='".$_POST['newExt'.$i]."' where id='".$_POST['pmid'.$i]."'";
				    $po->query($mysql);
				    $mysql1="update $po->PO_MATERIALS set vendor_price='".$_POST['newPrice'.$i]."',extension_new='".$_POST['newExt'.$i]."' where id='".$_POST['pmid'.$i]."'";
				    $po->query($mysql1);
					$str=$str." ".$_POST["mat_po_name".$i]." to $".$_POST['newPrice'.$i]." on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";
				    
					}
				   
					
				}

				$fieldname="notes,section_page,note_for_id,posted_on,posted_by";
			    $value="'".$str."','po_edit.php','".$_POST['po_id']."','".time()."','".$_POST['venNewName']."'";
				
			    $po->insertRec("$po->GENERAL_NOTES",$fieldname,$value);
			    
				
				$po=new purchase_order($_POST['po_id']);
				$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
				$tomail="sanjay@weeksandleo.com";
				$toname="Weeks and Leo";
				$smarty->assign('po_materials',$po->po_materials);
		
				$smarty->assign('po_array',$po->po_array);
				
				$fromname=$po->po_array['vendor_name'];
				$fromemail=$po->po_array['vendor_email'];
				
				$subject="Purchase Order # ".$po->po_array['po_number']." price modified by vendor.";
				
				$msg=$smarty->fetch("purchaseorder/new_vendor_po_email.tpl");
				$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
				
				$smarty->display("purchaseorder/new_vendor_po_email.tpl");
				
				
				
			}elseif($_POST['mode']=="accept-price")
			{
			      
				$po=new purchase_order($_POST['po_id']);
				if($po->po_array["po_status_id"]>2)
				{
					header("location: ../not_authorised_client.php");
					die();
				}
				$mysql="update $po->PURCHASE_ORDER set po_status_id='9',po_send_date='".time()."' where id='".$_POST['po_id']."'";
			    $po->query($mysql);
				
			    $mysql="update $po->PURCHASE_ORDER set expected_shiping_date='".$_POST['venESD']."',confirm_by='".$_POST['venNewName']."',vendor_designation='".$_POST['venDesig']."',po_send_date='".time()."' where id='".$_POST['po_id']."'";
				$str=$_POST['venNewName']."(".$_POST['venDesig'].") accept this purchase order ";
				$po->query($mysql);
				
				$str=$str." on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";
				
				$fieldname="notes,section_page,note_for_id,posted_on,posted_by";
			    $value="'".$str."','po_edit.php','".$_POST['po_id']."','".time()."','".$_POST['venNewName']."'";
				
			     $po->insertRec("$po->GENERAL_NOTES",$fieldname,$value);
			    
			   
				
			    
			    $po=new purchase_order($_POST['po_id']);
			    $smarty->assign('po_materials',$po->po_materials);
			
				$smarty->assign('po_array',$po->po_array);
			    
			    
				$tomail="sanjay@weeksandleo.com";
				$toname="admin";
				$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
				$fromname=$po->po_array['vendor_name'];
				$fromemail=$po->po_array['vendor_email'];
				$smarty->assign("accept_info","on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>");
				$subject="Purchase Order # ".$po->po_array['po_number']." accepted by vendor";
				$bcc="lintest@ewaycorp.com";
				$msg="          <p align='center'>           <font color='#FF0000' size='5'>Purchase Order # ".$po->po_array['po_number']." has been accepted by vendor.</font></p><br>";
				$msg .=$smarty->fetch("purchaseorder/preview_po.tpl");
				if(isset($po->po_array['vendor_email']) && $po->po_array['vendor_email']!="") 
				{
				$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
				}
				$smarty->assign('print',"y");
				$smarty->display("purchaseorder/preview_po.tpl");
				
			}elseif($_POST['general_note_mode']=="add_general_note")
			{
				if(!empty($_REQUEST['po_id']) && $_POST['generalNote']!="")
				{
					$gn->add_notes($_REQUEST['po_id']);
				}
				header("location:  new_po_report.php?".$_SERVER['QUERY_STRING']);
			}
			else
			{
				$last_id=$po->savepo($_POST['mode']);
				$gn->add_notes($last_id);
				
				if($_POST['err_no']=="1")
				{
					$err_case=$po->ERROR_SAVE;
				}
				if($_POST['err_no']=="2")
				{
					$err_case=$po->ERROR_UPDATE;
					
				}
				header("location:  new_po_report.php?err_case=".$err_case."&po_id=".$last_id."&".$_SERVER['QUERY_STRING']);
			}
			
		}
		else
		{
			main();
		}
		
		function main()
		{
			global $smarty;
			global $po;
			global $breadcrumb;
			//$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."New Purchase Order";
			//$smarty->assign("bread",$breadcrumb1);
			
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			
			//    +++++++++++++++    Add BY KUNAL++++++++++++++++++++
			$smarty->assign('vendor_sel',$po->select_result_set("$po->VENDOR_MASTER as vm,$po->VENDOR_MATERIALS as vms,$po->VENDORE_PRICING_MASTER as vpm","order by vendor_name"," where vm.id=vms.vendor_id","distinct vm.id,vm.vendor_name,vms.active_deactive_state"));
			//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++
			$smarty->assign('po_date',$po->po_date);
			$smarty->assign('po_number',$po->po_no);
			$smarty->assign('address',$po->select_result_set("$po->WARE_HOUSE_ADDRESS","order by contact_name"));
			$smarty->assign('ship_via',$po->select_result_set("$po->SHIPMENT_METHOD","order by method"));
			$smarty->assign('fob',$po->select_result_set("$po->FOB_MASTER","order by name"));
			$smarty->assign('materials',$po->select_result_set("$po->MATERIAL_MASTER","order by material_name"));
			$smarty->assign('vendor_materials',$po->get_vendor_materials());
			//print_r($po->get_vendor_materials());
			$smarty->assign('products',$po->select_result_set("$po->PRODUCT_MASTER","order by product_name"));
			$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
			$smarty->assign('prices',$po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm","","where vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".time()."'<=vpm.price_to and cbm.id=vpm.cost_basis","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,vm.item_no,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.unit_amount,vpm.vendor_material_id,vpm.id as vpmid"));
			//print("<pre>");
			//print_r($po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm","","where vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".time()."'<=vpm.price_to and cbm.id=vpm.cost_basis","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,vm.item_no,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.unit_amount"));
			//print("</pre>");
			if(!empty($_REQUEST['po_id']))
				$smarty->assign("active_note","1");
			
			
			$smarty->assign("window_type",1);
			$smarty->assign("main","newpo-report");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
	
?>

