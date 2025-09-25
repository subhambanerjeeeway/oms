<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/deviation.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$deviation = new deviation();
$qc_status =  $_REQUEST['qc_status'];
$mode =  $_REQUEST['mode'];

if( $qc_status == "showdeviationlist" || $_SESSION["qc_status"] == "showdeviationlist")
{
	$_SESSION["qc_status"] = "showdeviationlist";
	//FOR MARKING THE TAB
	$smarty->assign("qc_status","showdeviationlist");

	
	if( $mode == "search")
	{
		$where_clause = " and qdi.deviation_log like '$_REQUEST[dev_log]%' and qbm.material_code like '$_REQUEST[mat_code]%'";
		$deviation->getAllDeviationList($where_clause);
	}
	else
	{
		$deviation->getAllDeviationList();
	}

	
}


main();
	
function main()
{
	global $smarty;
	global $deviation;
	
	if(isset($_GET['page']))
	{
		$page = $_GET['page'];
	}
	else
	{
		$page = 1;
	}
	
	
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page = $_REQUEST['row_per_page'];
	}
	else if(!empty($_SESSION['row_per_page']))
	{
		$row_per_page = $_SESSION['row_per_page'];
		
	}
	else
	{
		$row_per_page = 20;
	}
		
	//FOR ORDERING
	$deviationResult=$deviation->result_obj;
	if(!empty($_REQUEST['order_by']))
	{
		$deviationResult=$deviation->sort_pagination_array($deviationResult,$_REQUEST['order_by'],$_REQUEST['order']);
	}
	//END FOR ORDERING
	
	//FOR PAGINATION
	$pagedResults = new Paginated($deviationResult,$row_per_page, $page);
	$deviationList=$pagedResults->getResult();
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	//END FOR PAGINATION
	
	$_SESSION['tab_menu'] = "qc";
	$smarty->assign("title","List Of Deviations");
	$smarty->assign("deviationlist",$deviationList);
	$smarty->assign("main","deviation");
	
	//FOR PRINTING DATA
	if( $_REQUEST['print'] == "print")
	{$smarty->display("shipments/print_deviation.tpl");}
	else
	{$smarty->display("home.tpl");}
	//FOR PRINTING DATA	
	
}
echo ob_get_clean();
?>
