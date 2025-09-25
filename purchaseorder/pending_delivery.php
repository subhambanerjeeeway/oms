<?php
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/purchase_order.php";
	require_once "../includes/class/pagination/Paginated.php";
	require_once "../includes/class/pagination/DoubleBarLayout.php";

	$po=new purchase_order();
	
	
	if($_POST['mode']=="search" || $_REQUEST['action']=="search")
	{
		$porder=$po->select_result_set("$po->PURCHASE_ORDER po,$po->PO_STATUS ps,$po->PO_MATERIALS pm,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm,$po->VENDOR_MATERIALS vms,$po->COSTBASIS_MASTER cbm","order by po.id desc","where pm.po_id=po.id and po.vendor_id=vm.id and pm.material_id=mm.id and vms.vendor_id=vm.id and mm.id=vms.material_master_id and ps.id=po.po_status_id and cbm.id=pm.cost_basis_id and po.po_status_id='9' and pm.is_delivered='0' and po.po_number='".$_POST['txtPO']."' and mm.is_service_charges='N'","po.id as poid,po.po_number,mm.id as mmid,mm.material_name,vm.vendor_name,vm.id as vmid,po.order_date,ps.name,pm.qty_ordered,cbm.name as cbmname");

		$smarty->assign("po_number",$_POST['btnSearch']);
		$_SESSION['mode_in_session']="search_dr";
		$_SESSION['ingr_Search']=$porder;
		main($porder);

	}
	elseif($_REQUEST['mode']=="all")
	{
		$_SESSION['ingr_Search']="";
		$_SESSION['mode_in_session']="";
		$porder=$po->select_result_set("$po->PURCHASE_ORDER po,$po->PO_STATUS ps,$po->PO_MATERIALS pm,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm,$po->VENDOR_MATERIALS vms,$po->COSTBASIS_MASTER cbm","order by po.id desc","where pm.po_id=po.id and po.vendor_id=vm.id and pm.material_id=mm.id and vms.vendor_id=vm.id and mm.id=vms.material_master_id and ps.id=po.po_status_id and cbm.id=pm.cost_basis_id and po.po_status_id='9' and pm.is_delivered='0' and  mm.is_service_charges='N'","po.id as poid,po.po_number,mm.id as mmid,mm.material_name,vm.vendor_name,vm.id as vmid,po.order_date,ps.name,pm.qty_ordered,cbm.name as cbmname");
		main($porder);
	}
	elseif($_REQUEST['mode']=="search" || $_SESSION['mode_in_session']=="search_dr")
	{
		main($_SESSION['ingr_Search']);
	}
	else
	{
		$porder=$po->select_result_set("$po->PURCHASE_ORDER po,$po->PO_STATUS ps,$po->PO_MATERIALS pm,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm,$po->VENDOR_MATERIALS vms,$po->COSTBASIS_MASTER cbm","order by po.id desc","where pm.po_id=po.id and po.vendor_id=vm.id and pm.material_id=mm.id and vms.vendor_id=vm.id and mm.id=vms.material_master_id and ps.id=po.po_status_id and cbm.id=pm.cost_basis_id and po.po_status_id='9' and pm.is_delivered='0' and  mm.is_service_charges='N'","po.id as poid,po.po_number,mm.id as mmid,mm.material_name,vm.vendor_name,vm.id as vmid,po.order_date,ps.name,pm.qty_ordered,cbm.name as cbmname");
		$_SESSION['ingr_Search']="";
		$_SESSION['mode_in_session']="";
		main($porder);
	}
	
	function main($porder)
	{	
		global $smarty;
		global  $po;
		
		$page = $_GET['page'];

		//*********************************************   INSTRUCTION FOR PAGINATION    
		//constructor takes three parameters
		//1. array to be paged
		//2. number of results per page (optional parameter. Default is 10)
		//3. the current page (optional parameter. Default  is 1)
		//************************************************    END OF INSTRUCTION *********

		if(!empty($_REQUEST['row_per_page']))
		{
			$row_per_page=$_REQUEST['row_per_page'];
		}
		else
		{
			if(!empty($_SESSION['row_per_page']))
					$row_per_page=$_SESSION['row_per_page'];
			else
				$row_per_page=$po->row_per_page;
		}
		
		if(isset($_REQUEST['order_by']))	$porder=$po->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);
		
		$pagedResults = new Paginated($porder,$row_per_page, $page);
		$vendors=$pagedResults->getResult();
		$smarty->assign('results',$vendors);
		
		$pagedResults->setLayout(new DoubleBarLayout());
		$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
		$sql_qty_ordered=$po->select_result_set("$po->PO_MATERIALS pm","","group by pm.po_id","sum(pm.qty_ordered) as sum_order,pm.po_id");
		$smarty->assign("po_qty_order",$sql_qty_ordered);
		$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
		$smarty->assign("page",$_REQUEST['page']);
		
		
		$smarty->assign("title","Material pending delivery");
		$smarty->assign("main","pending_delivery");
		$smarty->display("home.tpl");
		
	}
	echo  ob_get_clean();
?>

