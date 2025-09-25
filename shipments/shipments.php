<?php
session_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/phpmailer.php";
include "../includes/class/common_class_function.php";
include "../includes/class/shipments.php";
include "../includes/class/pagination/Paginated.php";
include "../includes/class/pagination/DoubleBarLayout.php";
		
$sp=new shipment();
if(!empty($_REQUEST["status"]))
$_SESSION["mr_status"]=$_REQUEST["status"];

if($_POST['mode']=="search")
{
	if($_SESSION["mr_status"]=='p')
	{
		$porder=$sp->all_pending_shipment();
		$smarty->assign("title","Material pending receive");
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='r')
	{
		$smarty->assign("title","Received material");
		$porder=$sp->all_ship_po();
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='pr')
	{
		$smarty->assign("title","Partiallly Received material");
		$porder=$sp->all_partial_ship_po();
	}
	$_SESSION['mode_search']="search";
	$_SESSION['SEARCH_ARRAY']=$porder;
	
}
elseif($_GET['mode']=="all")
{
	
	unset($_SESSION['SEARCH_ARRAY']);
	unset($_SESSION['mode_search']);
	if($_SESSION["mr_status"]=='p')
	{
		$porder=$sp->all_pending_shipment();
		$smarty->assign("title","Material pending receive");
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='r')
	{
		$smarty->assign("title","Received material");
		$porder=$sp->all_ship_po();
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='pr')
	{
		$smarty->assign("title","Partiallly Received material");
		$porder=$sp->all_partial_ship_po();
	}
	
}
elseif($_SESSION['mode_search']=="search")
{
	if($_SESSION["mr_status"]=='p')
	{
		$smarty->assign("title","Material pending receive");
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='r')
	{
		$smarty->assign("title","Received material");
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='pr')
	{
		$smarty->assign("title","Partiallly Received material");
	}
	$porder=$_SESSION['SEARCH_ARRAY'];
	$_SESSION['mode_search']="search";
}
else
{
	unset($_SESSION['SEARCH_ARRAY']);
	unset($_SESSION['mode_search']);	
	if($_SESSION["mr_status"]=='p')
	{
		$porder=$sp->all_pending_shipment();
		$smarty->assign("title","Material pending receive");
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='r')
	{
		$smarty->assign("title","Received material");
		$porder=$sp->all_ship_po();
	}
	elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='pr')
	{
		$smarty->assign("title","Partiallly Received material");
		$porder=$sp->all_partial_ship_po();
	}
}

	
main($porder);

function main($porder=null)
{
	global $smarty;
	global $sp;

	$page = $_GET['page'];
	/*if($_POST["mode"]!="search")
	{
		if($_SESSION["mr_status"]=='p')
		{
			$porder=$sp->all_pending_shipment();
			$smarty->assign("title","Material pending receive");
		}
		elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='r')
		{
			$smarty->assign("title","Received material");
			$porder=$sp->all_ship_po();
		}
		elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='pr')
		{
			$smarty->assign("title","Partiallly Received material");
			$porder=$sp->all_partial_ship_po();
		}
	}*/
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
	$smarty->assign("ship_material_record_all",$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr"));
	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	$smarty->assign("action_mode",$_SESSION['received']);
	$smarty->assign("mr_status",$sp->select_result_set("$sp->MATERIAL_RECEIVE_STATUS_ID"));
	$smarty->assign("qc_status_array",$sp->select_result_set("$sp->QC_STATUS"));
	$smarty->assign("main","Ship");
	$smarty->display("home.tpl");
	$_SESSION['received']="grukghu";
}
ob_end_flush();		
?>
