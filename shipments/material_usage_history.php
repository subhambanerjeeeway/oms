<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/stock_adjustment.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";


$stockAdj = new stock_adjustment();
$action = $_GET['action'];


if($action == 'search')
{
	
	if(($_SESSION['SEARCH_ARRAY'] && !isset($_GET['material_code'])) || ($_SESSION['SEARCH_ARRAY'] && isset($_GET['page'])))
	{
	$stockAdjResult=$_SESSION['SEARCH_ARRAY'];
	}
	else
	{
	$mat_code = $_GET['material_code'];
	$material_name = '';
	$vendor_name = '';
	//code for populating the list
	$stockAdj->listStockHistory($mat_code,'',$material_name,$vendor_name);
	$stockAdjResult=$stockAdj->result_obj;
	$_SESSION['SEARCH_ARRAY']=$stockAdjResult;
	}
		
	main($stockAdjResult);
	//end code for populating the list
}
else
{	//code for populating the list
	unset($_SESSION['SEARCH_ARRAY']);
	$stockAdj->listStockHistory();
	$stockAdjResult=$stockAdj->result_obj;
	main($stockAdjResult);
	//end code for populating the list
}

function main($stockAdjResult = null,$show_detail = false)
{	
	global $smarty;
	global  $stockAdj;
	
	$mat_info=$stockAdj->select_single_rs("$stockAdj->MATERIAL_RECEIVE mr,$stockAdj->MATERIAL_MASTER mm","mr.material_code,mm.material_name,mm.id"," where mr.material_code='".$_REQUEST['material_code']."' and mr.material_master_id=mm.id");

	
	$stockAdj->prodctionStockMaterial();
	$smarty->assign("prodstkmat",$stockAdj->result_obj);
	
	$stockAdj->historyReason();
	$smarty->assign("historyreason",$stockAdj->result_obj);
	
	
	$smarty->assign("stockAdjlist",$stockAdjResult);
	$smarty->assign("material_info",$mat_info);
	
	
	$smarty->assign("title","Material Usage History");
	$smarty->display("shipments/material_usage_history.tpl");
	
}
echo  ob_get_clean();
?>

