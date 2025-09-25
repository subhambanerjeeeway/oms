<?php
        include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/qc.php";
	require_once "../includes/class/pagination/Paginated.php";
	require_once "../includes/class/pagination/DoubleBarLayout.php";

	$qc=new qc();

	if($_REQUEST["qc_status"])
	$_SESSION["qc_status"]=$_REQUEST["qc_status"];

	if($_REQUEST["create"]==1 && !empty($_REQUEST["code"]))
	{
		$qc->qc_deatil_all_with_code($_REQUEST["code"]);
	}
	elseif($_REQUEST['qc_status']=="all" || $_SESSION["qc_status"]=="all")
	{
		$qc->qc_deatil_all();
	}
	elseif($_REQUEST['qc_status']=="pending" || $_SESSION["qc_status"]=="pending")
	{
		$qc->qc_deatil_pending();
		$_SESSION["titel"]="Pending";
	}
	elseif($_REQUEST['qc_status']=="submit" || $_SESSION["qc_status"]=="submit")
	{
		$qc->qc_deatil_status(3);
		$_SESSION["titel"]="Submitted";
	}
	elseif($_REQUEST['qc_status']=="process" || $_SESSION["qc_status"]=="process")
	{
		$qc->qc_deatil_status(4);
		$_SESSION["titel"]="In-Process";
	}
	elseif($_REQUEST['qc_status']=="released" || $_SESSION["qc_status"]=="released")
	{
		$qc->qc_deatil_status(6);
		$_SESSION["titel"]="Released";
	}
	elseif($_REQUEST['qc_status']=="rejected" || $_SESSION["qc_status"]=="rejected")
	{
		$qc->qc_deatil_status(5);
		$_SESSION["titel"]="Rejected";
	}
	elseif($_REQUEST['qc_status']=="cancelled" || $_SESSION["qc_status"]=="cancelled")
	{
		$qc->qc_deatil_status(7);
		$_SESSION["titel"]="Cancelled";
	}
	elseif($_REQUEST['qc_status']=="deviation" || $_SESSION["qc_status"]=="deviation")
	{
		$qc->qc_deatil_deviation();
	}
		main();
	
	function main()
	{
		global $smarty;
		global $qc;
		$page = $_GET['page'];
		
		
		if($_POST['mode']=="search")
		{
			$porder=$qc->basicInfo;
			$_SESSION['SEARCH_ARRAY']=$porder;
			$_SESSION['mode_search']="search";
		}
		elseif($_GET['mode']=="all")
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$porder=$qc->basicInfo;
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
			$porder=$qc->basicInfo;
		}
		
		//print_r($_SESSION);
		//$porder=$qc->basicInfo;
		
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
				$row_per_page=$qc->row_per_page;
		}
		
		
		if(isset($_REQUEST['order_by']))	$porder=$qc->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);
		
		$pagedResults = new Paginated($porder,$row_per_page, $page);
		$qcs=$pagedResults->getResult();
		
		$smarty->assign("pending_qcs",$qc->new_qc_details());
		$pagedResults->setLayout(new DoubleBarLayout());
		$smarty->assign("paging",$pagedResults->fetchPagedNavigation());

		$smarty->assign("qc_info",$qcs);
		if($_REQUEST['qc_status']=="all" || $_SESSION["qc_status"]=="all")
		{
			$smarty->assign("title","Materials cross all stages of quality check");
		}
		else
		{
			$smarty->assign("title","Material quality checks are ".$_SESSION["titel"]);
		}
		$smarty->assign("main","qc_status");
		$smarty->display("home.tpl");
	}
	echo ob_get_clean();
?>
