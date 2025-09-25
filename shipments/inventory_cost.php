<?php
session_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/phpmailer.php";
include "../includes/class/common_class_function.php";
include "../includes/class/shipments.php";
include "../includes/class/batch_production.php";
include "../includes/class/pagination/Paginated.php";
include "../includes/class/pagination/DoubleBarLayout.php";

$sp=new shipment();
$batch=new batch_production();
$_SESSION["mr_status"]="rep";
main();

function main()
{
	global $smarty;
	global $sp;
	global $batch;

	$mode = $_POST["mode"];

	if($mode != "search" && isset($_POST['sel_search']))
	{
		$_SESSION['sel_search'] = $_POST['sel_search'];
	}

	if($_POST['sel_search']=="qc" || $_SESSION['sel_search'] == "qc")
	{
		$_SESSION['sel_search'] = "qc";
		$condition="mr.qc_status = 6 and mr.qc_material_or_not = 'Y'";
	}
	elseif($_POST['sel_search']=="non_qc" || $_SESSION['sel_search'] == "non_qc")
	{
		$_SESSION['sel_search'] = "non_qc";
		$condition="mr.qc_status = 6 and mr.qc_material_or_not = 'N'";
	}
	else
	{
		$_SESSION['sel_search'] = "";
		$condition="((mr.qc_status = 6 and mr.qc_material_or_not = 'Y') or (mr.qc_status = 6 and mr.qc_material_or_not = 'N'))";
	}
	
	if( $mode == "search")
	{	/*
		if(!empty($_POST['txtPO']))
		{
			$condition .= " and po.po_number = '".mysql_escape_string($_POST['txtPO'])."'";
		}
		if(!empty($_POST['vendor_idval']))
		{
			$condition .= " and vm.id = '".mysql_escape_string($_POST['vendor_idval'])."'";
		}
		*/
		if(!empty($_POST['material_idval']))
		{
			$condition .= " and mm.id = '".mysql_escape_string($_POST['material_idval'])."'";
		}
		if(!empty($_POST['search_material_id']))
		{
			$condition .= " and mm.id = '".mysql_escape_string($_POST['search_material_id'])."'";
		}
		if(!empty($_POST['material_code']))
		{
			$condition .= " and mr.material_code LIKE '".mysql_escape_string(trim($_POST['material_code']))."%'";
		}
	}
	
	if($mode=="search")
	{
		
		
		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = mr.po_id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY mr.material_code desc","where vmm.vendor_id=mr.vendor_id AND (cbm.id=pom.cost_basis_id OR cbm.id=vmm.fix_costBasis_unit) AND 
mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ".$condition,"mr.material_code, mr.material_master_id as material_receive_mat_id, mm.material_name as mmname,mm.id as mmid,mr.id as mmrid, mr.qc_status, vm.vendor_name, mr.qty_ordered, mr.qty_rejected, mr.qty_accepted, mr.qty_received, mr.inventory_qty, mr.po_id, qst.qc_status, mr.specific_gravity, cbm.*");
	
		/************************************Getting location info*************************/
		$porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				$sqlLastPurchaseInfo="SELECT price,vendor_price,unit_amount FROM $batch->PO_MATERIALS AS pm,$batch->VENDOR_MATERIALS AS vm,$batch->COSTBASIS_MASTER as cm,$batch->PURCHASE_ORDER AS po WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and  po.id=pm.po_id and pm.po_id='".$porderInfoArray[$i]['po_id']."' and pm.material_id='".$porderInfoArray[$i]['material_receive_mat_id']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				
				if( !empty($rowLastPurchaseInfo['price']) || $porderInfoArray[$i]['po_id'] != 0 ) {
					
					if(empty($rowLastPurchaseInfo['vendor_price'])){
						$porderInfoArray[$i]['price'] = $rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount'];
					}
						else{
						$porderInfoArray[$i]['price'] = $rowLastPurchaseInfo['vendor_price']/$rowLastPurchaseInfo['unit_amount']; 
						}
				$porderInfoArray[$i]['actual_cost'] = $porderInfoArray[$i]['qty_accepted'] * $porderInfoArray[$i]['price'] ;
				$porderInfoArray[$i]['current_inventory_cost'] = $porderInfoArray[$i]['inventory_qty'] * $porderInfoArray[$i]['price'] ;
				}
				else {
					 
				$porderInfoArray[$i]['actual_cost'] = $batch->getBatchMaterialCost($porderInfoArray[$i]['material_code']);
				$porderInfoArray[$i]['price'] =  $porderInfoArray[$i]['actual_cost'] / $porderInfoArray[$i]['qty_accepted'];
				$porderInfoArray[$i]['current_inventory_cost'] = $porderInfoArray[$i]['inventory_qty'] * $porderInfoArray[$i]['price'] ;
				}
			}
		}
		$porder=$porderInfoArray;

		$_SESSION['SEARCH_ARRAY']=$porder;
		$_SESSION['mode_search']="search";
		
		
	
	}
	elseif($_GET['mode']=="all")
	{
		unset($_SESSION['SEARCH_ARRAY']);
		unset($_SESSION['mode_search']);
		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = mr.po_id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY mr.material_code desc","where vmm.vendor_id=mr.vendor_id AND (cbm.id=pom.cost_basis_id OR cbm.id=vmm.fix_costBasis_unit) AND mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ".$condition,"mr.material_code, mr.material_master_id as material_receive_mat_id, mm.material_name as mmname,mm.id as mmid,mr.id as mmrid, mr.qc_status, vm.vendor_name, mr.qty_ordered, mr.qty_rejected, mr.qty_accepted, mr.qty_received, mr.inventory_qty, mr.po_id, qst.qc_status, mr.specific_gravity, cbm.*");
	
		/************************************Getting location info*************************/
		 $porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				$sqlLastPurchaseInfo="SELECT price,vendor_price,unit_amount FROM $batch->PO_MATERIALS AS pm,$batch->VENDOR_MATERIALS AS vm,$batch->COSTBASIS_MASTER as cm,$batch->PURCHASE_ORDER AS po WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and  po.id=pm.po_id and pm.po_id='".$porderInfoArray[$i]['po_id']."' and pm.material_id='".$porderInfoArray[$i]['material_receive_mat_id']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				
				if( !empty($rowLastPurchaseInfo['price']) || $porderInfoArray[$i]['po_id'] != 0 ) {
					
					if(empty($rowLastPurchaseInfo['vendor_price'])){
						$porderInfoArray[$i]['price'] = $rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount'];
					}
						else{
						$porderInfoArray[$i]['price'] = $rowLastPurchaseInfo['vendor_price']/$rowLastPurchaseInfo['unit_amount']; 
						}
				$porderInfoArray[$i]['actual_cost'] = $porderInfoArray[$i]['qty_accepted'] * $porderInfoArray[$i]['price'] ;
				$porderInfoArray[$i]['current_inventory_cost'] = $porderInfoArray[$i]['inventory_qty'] * $porderInfoArray[$i]['price'] ;
				}
				else {
					 
				$porderInfoArray[$i]['actual_cost'] = $batch->getBatchMaterialCost($porderInfoArray[$i]['material_code']);
				$porderInfoArray[$i]['price'] =  $porderInfoArray[$i]['actual_cost'] / $porderInfoArray[$i]['qty_accepted'];
				$porderInfoArray[$i]['current_inventory_cost'] = $porderInfoArray[$i]['inventory_qty'] * $porderInfoArray[$i]['price'] ;
				}
			}
		}
		$porder=$porderInfoArray;
	}
	elseif($_SESSION['mode_search']=="search")
	{
			$porder=$_SESSION['SEARCH_ARRAY'];
			$_SESSION['mode_search']="search";
	}
	else
	{
		unset($_SESSION['SEARCH_ARRAY']);
		unset($_SESSION['mode_search']);
		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = mr.po_id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY mr.material_code desc","where vmm.vendor_id=mr.vendor_id AND (cbm.id=pom.cost_basis_id OR cbm.id=vmm.fix_costBasis_unit) AND 
mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ".$condition,"mr.material_code, mr.material_master_id as material_receive_mat_id, mm.material_name as mmname,mm.id as mmid,mr.id as mmrid, mr.qc_status, vm.vendor_name, mr.qty_ordered, mr.qty_rejected, mr.qty_accepted, mr.qty_received, mr.inventory_qty, mr.po_id, qst.qc_status, mr.specific_gravity, cbm.*");
	
		/************************************Getting location info*************************/
		$porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				$sqlLastPurchaseInfo="SELECT price,vendor_price,unit_amount FROM $batch->PO_MATERIALS AS pm,$batch->VENDOR_MATERIALS AS vm,$batch->COSTBASIS_MASTER as cm,$batch->PURCHASE_ORDER AS po WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and  po.id=pm.po_id and pm.po_id='".$porderInfoArray[$i]['po_id']."' and pm.material_id='".$porderInfoArray[$i]['material_receive_mat_id']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				
				if( !empty($rowLastPurchaseInfo['price']) || $porderInfoArray[$i]['po_id'] != 0 ) {
					
					if(empty($rowLastPurchaseInfo['vendor_price'])){
						$porderInfoArray[$i]['price'] = $rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount'];
					}
						else{
						$porderInfoArray[$i]['price'] = $rowLastPurchaseInfo['vendor_price']/$rowLastPurchaseInfo['unit_amount']; 
						}
				$porderInfoArray[$i]['actual_cost'] = $porderInfoArray[$i]['qty_accepted'] * $porderInfoArray[$i]['price'] ;
				$porderInfoArray[$i]['current_inventory_cost'] = $porderInfoArray[$i]['inventory_qty'] * $porderInfoArray[$i]['price'] ;
				}
				else {
					 
				$porderInfoArray[$i]['actual_cost'] = $batch->getBatchMaterialCost($porderInfoArray[$i]['material_code']);
				$porderInfoArray[$i]['price'] =  $porderInfoArray[$i]['actual_cost'] / $porderInfoArray[$i]['qty_accepted'];
				$porderInfoArray[$i]['current_inventory_cost'] = $porderInfoArray[$i]['inventory_qty'] * $porderInfoArray[$i]['price'] ;
				}
			}
		}
		$porder=$porderInfoArray;
	}

	//*********************************************   INSTRUCTION FOR PAGINATION    
	//constructor takes three parameters
	//1. array to be paged
	//2. number of results per page (optional parameter. Default is 10)
	//3. the current page (optional parameter. Default  is 1)
	//************************************************    END OF INSTRUCTION *********

	$page = $_GET['page'];
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page=$_REQUEST['row_per_page'];
	}
	else
	{
		if(!empty($_SESSION['row_per_page']))
			$row_per_page=$_SESSION['row_per_page'];
		else
			$row_per_page=$sp->row_per_page;
	}
	
	if(isset($_REQUEST['order_by']))
	{
		$porder=$sp->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);
	}
	
	$pagedResults = new Paginated($porder,$row_per_page, $page);
	$shipments=$pagedResults->getResult();
	$shipments_new=array();

	if(!empty($shipments))
	{
		$smarty->assign("action",$sction);
		$smarty->assign('shipments',$shipments);
		$pagedResults->setLayout(new DoubleBarLayout());
		$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
		$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
		$smarty->assign("page",$_REQUEST['page']);
	}
	else
	{
		$smarty->assign("no_record","No Record Found");
	}

	if($_POST['sel_search']=="Good" || $_POST['sel_search']=="Damaged" || $_POST['sel_search']=="Received" || $_POST['sel_search']=="Pending" || $_REQUEST['sel_search']=="Good" || $_REQUEST['sel_search']=="Damaged" || $_REQUEST['sel_search']=="Pending" || $_REQUEST['sel_search']=="Received")
	{
		if(!empty($_POST['sel_search']))
		{
			$value=$_POST['sel_search'];
		}
		else
		{
			$value=$_REQUEST['sel_search'];
		}
		
		$smarty->assign("wich_button",$value);
	}
	else
	{
		$smarty->assign("wich_button","All");
	}

	//$smarty->assign("ship_material_record_all",$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr"));
	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	$smarty->assign("action_mode",$_SESSION['received']);
	$smarty->assign("mr_status",$sp->select_result_set("$sp->MATERIAL_RECEIVE_STATUS_ID"));
	$smarty->assign("title","Inventory Cost");
	$smarty->assign("main","inventory_cost");
	$smarty->display("home.tpl");
	$_SESSION['received']="grukghu";
}
ob_end_flush();	
?>
