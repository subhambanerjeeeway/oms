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
	
	if(($_SESSION['SEARCH_ARRAY'] && !isset($_POST)) || ($_SESSION['SEARCH_ARRAY'] && isset($_GET['page'])))
	{
	$stockAdjResult=$_SESSION['SEARCH_ARRAY'];
	}
	else
	{
	$mat_code = $_POST['searchmatcod'];
	$batch_code = $_POST['searchbatchcod'];
	$material_name = $_POST['searchmat_name'];
	$material_id = $_POST['searchmatid'];
	$vendor_name = $_POST['searchven_name'];
	//code for populating the list
	$stockAdj->listStockHistory($mat_code,'',$material_name,$vendor_name,$material_id,$batch_code);
	$stockAdjResult=$stockAdj->result_obj;
	$_SESSION['SEARCH_ARRAY']=$stockAdjResult;
	}
		
	mainShipFn($stockAdjResult);
	//end code for populating the list
}
elseif($action == 'add')
{
	$mat_code = mysql_escape_string($_POST['mat_code']);
	$material_code = mysql_escape_string($_POST['material_code']);
	$mat_name = mysql_escape_string($_POST['mat_name']);
	$vendor_id = mysql_escape_string($_POST['vendor_id']);
	$unit_type= mysql_escape_string($_POST['unit_type']);
	$qty_accepted = mysql_escape_string($_POST['qty_accepted']);
	$qty_in_stk = mysql_escape_string($_POST['qty_in_stk']);
	$new_qty_in_stk = mysql_escape_string($_POST['new_qty_in_stk']);
	$status = mysql_escape_string($_POST['status']);
	$change = mysql_escape_string($_POST['change']);
	$comment = mysql_escape_string($_POST['comment']);
	$reason = mysql_escape_string($_POST['reason']);
	$batchcode = mysql_escape_string($_POST['batchcode']);
	$reason_by = mysql_escape_string($_SESSION['myName']);
	
	if(!empty($batchcode))
	{
		$batchcode = $batchcode;
	}
	if($_POST)
	{
		$stockAdj->insertStockHistory($material_code, $mat_name,$vendor_id, $unit_type, $qty_in_stk, $new_qty_in_stk, $status, $change,$reason,$batchcode,$reason_by, $comment );
		$stockAdj->updateMaterialReceive($material_code, $new_qty_in_stk);
	}
	//code for populating the list
	$stockAdj->listStockHistory();
	$stockAdjResult=$stockAdj->result_obj;
	mainShipFn($stockAdjResult);
	//end code for populating the list
}
else if($action == "detail-view")
{
	$history_id = $_GET['id'];
	
	//code for populating the list
	$stockAdj->listStockHistory('',$history_id);
	$stockAdjResult=$stockAdj->result_obj;
	mainShipFn($stockAdjResult,true);
	//end code for populating the list
}
else
{	//code for populating the list
	
	unset($_SESSION['SEARCH_ARRAY']);
	$stockAdj->listStockHistory();
	$stockAdjResult=$stockAdj->result_obj;
	mainShipFn($stockAdjResult);
	//end code for populating the list
}

function mainShipFn($stockAdjResult = null,$show_detail = false)
{	
	global $smarty;
	global  $stockAdj;
	
	if(!empty($_REQUEST['page']))
	{
		$page = $_GET['page'];
	}else{
		$page = 1;
	}
	
	
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page=$_REQUEST['row_per_page'];
	}
	elseif(!empty($_SESSION['row_per_page']))
	{
		$row_per_page=$_SESSION['row_per_page'];
	}
	else
	{
		$row_per_page=20;
	}
	//$stockAdj->prodctionStockMaterial();
	//$smarty->assign("prodstkmat",$stockAdj->result_obj);
	//echo "<pre>";
	//print_r($stockAdj->result_obj);
	//exit;
	$stockAdj->historyReason();
//	$smarty->assign("historyreason",$stockAdj->result_obj);
	
	
	
	//FOR ORDERING
	
	if(!empty($_REQUEST['order_by']))
	{
		$stockAdjResult=$stockAdj->sort_pagination_array($stockAdjResult,$_REQUEST['order_by'],$_REQUEST['order']);
	}
	//END FOR ORDERING
	
	//FOR PAGINATION
	$pagedResults = new Paginated($stockAdjResult,$row_per_page, $page);
	$stockAdjList=$pagedResults->getResult();
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	//END FOR PAGINATION
	
	$_SESSION['tab_menu'] = "mr";
	$smarty->assign("stockAdjlist",$stockAdjList);
	

	//FOR PRINTING DATA
	if( $_GET['print'] == "print")
	{
		$smarty->assign("title","Print Stock Adjustment Detail");
		$smarty->display("shipments/stock_adjustment_detail.tpl");
	}
	else if($show_detail == true)
	{
		$smarty->assign("title","Stock Adjustment Detail");
		$smarty->assign("main","stock_adjustment_detail");
		$smarty->display("home.tpl");
	}
	else
	{
		$smarty->assign("title","Stock Adjustment");
		$smarty->assign("main","stock_adjustment");
		$smarty->display("home.tpl");
	}
	//FOR PRINTING DATA
	
}
echo  ob_get_clean();
?>

