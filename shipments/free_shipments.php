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
	
	$action = $_GET["action"];
	if($action == "viewall")
	{
		unset($_SESSION["search"]);
		header("Location: free_shipments.php");
	}
	main();
	
	function main($sction="ABCD")
	{
		global $smarty;
		global $sp;
	
		$page = $_GET['page'];
		
		if($_SESSION["mr_status"]=='p')
		{
			$porder=$sp->all_free_pending_ship();
			$smarty->assign("title","Free Material Pending receive");
			
		}
		elseif($_SESSION["mr_status"]!='p' && $_SESSION["mr_status"]=='r')
		{
			$smarty->assign("title","Free Material received");
			$porder=$sp->all_free_ship();
		}
		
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
		
		$smarty->assign("search",$_SESSION["search"]);
		if(ceil(count($porder)/$row_per_page) == 1 && isset($_SESSION["search"]))
		unset($_SESSION["search"]);

		$smarty->assign("main","FreeShip");
		$smarty->display("home.tpl");
		$_SESSION['received']="grukghu";
	}
	ob_end_flush();
		
?>
