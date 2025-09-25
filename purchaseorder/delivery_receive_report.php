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
	$where1="";
	if(isset($_REQUEST['txtPO']) && $_REQUEST['txtPO']!="")
	{
		$where1 .=" AND po.po_number =  '".$_REQUEST['txtPO']."'  " ;
	}
	if(isset($_REQUEST['vendor']) && $_REQUEST['vendor']!="")
	{
		$where1 .=" AND vm.vendor_name LIKE  '".$_POST['vendor']."%'  " ;
	}
	if(isset($_REQUEST['material']) && $_REQUEST['material']!="")
	{
		$where1 .=" AND mm.material_name LIKE  '".$_REQUEST['material']."%'  " ;
	}
	if(isset($_REQUEST['po_status_id']) && $_REQUEST['po_status_id']!="")
	{
		$where1 .=" AND po.po_status_id =  '".$_POST['po_status_id']."'  " ;
	}

	$porder=$po->select_result_set("$po->PO_DELIVERY_RECEIVER pdr,$po->PURCHASE_ORDER po,$po->PO_STATUS ps,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm,$po->COSTBASIS_MASTER cbm,$po->DELIVERY_BOX_CONDITION dbc,$po->PO_MATERIALS pm","order by pdr.id desc","where pdr.id=dbc.delivery_id and pdr.po_id=po.id and pdr.free_delivery='0' and pdr.vendor_id=vm.id and dbc.material_id=mm.id and ps.id=po.po_status_id and cbm.id=pm.cost_basis_id and po.id=pm.po_id and pm.material_id=mm.id and mm.is_service_charges='N'      $where1","distinct pdr.id as pdrid,po.id as poid,po.po_number,pdr.receive_date,mm.id as mmid,mm.material_name,vm.vendor_name,vm.id as vmid,po.order_date,ps.name,pm.qty_ordered,cbm.name as cbmname");


	$smarty->assign("po_number",$_POST['btnSearch']);
	$_SESSION['mode_in_session']="search_dr";
	$_SESSION['ingr_Search']=$porder;

	main($porder);
}
elseif($_REQUEST['mode']=="all")
{
	$_SESSION['ingr_Search']="";
	$_SESSION['mode_in_session']="";
	$porder=$po->select_result_set("$po->PO_DELIVERY_RECEIVER pdr,$po->PURCHASE_ORDER po,$po->PO_STATUS ps,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm,$po->COSTBASIS_MASTER cbm,$po->DELIVERY_BOX_CONDITION dbc,$po->PO_MATERIALS pm","order by pdr.id desc","where pdr.id=dbc.delivery_id and pdr.po_id=po.id and pdr.free_delivery='0' and pdr.vendor_id=vm.id and dbc.material_id=mm.id and ps.id=po.po_status_id and cbm.id=pm.cost_basis_id and po.id=pm.po_id and pm.material_id=mm.id and mm.is_service_charges='N'","distinct pdr.id as pdrid,po.id as poid,po.po_number,pdr.receive_date,mm.id as mmid,mm.material_name,vm.vendor_name,vm.id as vmid,po.order_date,ps.name,pm.qty_ordered,cbm.name as cbmname");

	main($porder);

}
elseif($_REQUEST['mode']=="search" || $_SESSION['mode_in_session']=="search_dr")
{
	main($_SESSION['ingr_Search']);
}
else
{
	$porder=$po->select_result_set("$po->PO_DELIVERY_RECEIVER pdr,$po->PURCHASE_ORDER po,$po->PO_STATUS ps,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm,$po->COSTBASIS_MASTER cbm,$po->DELIVERY_BOX_CONDITION dbc,$po->PO_MATERIALS pm","order by pdr.id desc","where pdr.id=dbc.delivery_id and pdr.po_id=po.id and pdr.free_delivery='0' and pdr.vendor_id=vm.id and dbc.material_id=mm.id and ps.id=po.po_status_id and cbm.id=pm.cost_basis_id and po.id=pm.po_id and pm.material_id=mm.id and mm.is_service_charges='N'","distinct pdr.id as pdrid,po.id as poid,po.po_number,pdr.receive_date,mm.id as mmid,mm.material_name,vm.vendor_name,vm.id as vmid,po.order_date,ps.name,pm.qty_ordered,cbm.name as cbmname");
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
	
	
	$smarty->assign("title","Delivered materials");
	$smarty->assign("main","receiveReport");
	$smarty->display("home.tpl");
	
}
echo  ob_get_clean();
?>

