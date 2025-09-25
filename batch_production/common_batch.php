<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";
include "../includes/class/pagination/Paginated.php";
include "../includes/class/pagination/DoubleBarLayout.php";

$batch=new batch_production();
$_SESSION['tab_menu'] = "batch";
main();
function main()
{
	global $smarty;
	global $batch;
	
	//search section
	//by url you can pass and filter
	if($_REQUEST['batch_status'])
	{
		$where=" and bsm.id=".mysql_real_escape_string($_REQUEST['batch_status']);
	}
	
	//these are the search criterier available on mode = "search"
	if((isset($_POST["mode"]) && !empty($_POST["mode"]) && $_POST["mode"]=="search") || ($_GET["mode"]=="search") )
	{
		if(isset($_REQUEST["item_id"]) && !empty($_REQUEST["item_id"]))
		{
			$item_id = mysql_real_escape_string($_REQUEST["item_id"]);
			$where .= " and pbbi.item_id = '$item_id'";
		}
		if(!empty($_POST["batch_code"]))
		{
			$batch_code = mysql_real_escape_string($_POST["batch_code"]);
			$where .=" and pbbi.batch_code = '$batch_code'";
		}
		if(!empty($_POST["lot_no"]))
		{
			$lot_no = mysql_real_escape_string($_POST["lot_no"]);
			$where .=" and pbbi.lot_no = '$lot_no'";
		}
		if(!empty($_POST["item"]))
		{
			$item = mysql_real_escape_string($_POST["item"]);
			$where .=" and im.item LIKE '%".$item."%'";
		}
		if(!empty($_POST["item_number"]))
		{
			$item_number = mysql_real_escape_string($_POST["item_number"]);
			$where .=" and im.item_number ='".$item_number."'";
		}
		if(!empty($_POST['mat_code']))
		{
			$mat_code = mysql_real_escape_string($_POST["mat_code"]);
			$where .=" and pbmi.mat_code ='".$mat_code."'";
		}
	}
	//to view all
	/*if($_POST["viewall"] == " View All ")
	{
		$where = "";
	}*/
	//end search section

	
	
	
	if($_POST['mode']=="search")
	{
		$all_batch=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->ITEM_MASTER im,$batch->BATCH_STATUS_MASTER bsm,$batch->BATCH_PRODUCTION_ROOM bpr"," GROUP BY pbbi.id ORDER BY pbbi.modified_on DESC","
		WHERE im.id=pbbi.item_id
		AND bsm.id=pbbi.batch_status_id
		AND bpr.batch_id=pbmi.batch_id
		AND bpr.batch_id=pbbi.id ".$where,"pbbi.id as batch_id,pbbi.batch_code,im.item,pbbi.item_qty,im.item_number,bsm.status_name,pbbi.batch_status_id,pbbi.modified_on,bpr.room_id,bpr.schedule_start_time,bpr.schedule_end_time,pbbi.modified_by,pbbi.lot_no,pbbi.expiry_date");
	
		//for putting 5 places of decimal in item qty if decimal place exist 
		for($i = 0; $i < count($all_batch); $i++)
		{
			$all_batch[$i]["item_qty"] = $batch->numberFormatIfDecimal($all_batch[$i]["item_qty"]);
		}
		//end for putting 5 places of decimal in item qty if decimal place exist
		$_SESSION['SEARCH_ARRAY']=$all_batch;
		$_SESSION['mode_search']="search";
	}
	elseif($_GET['mode']=="search")
	{
		$all_batch=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->ITEM_MASTER im,$batch->BATCH_STATUS_MASTER bsm,$batch->BATCH_PRODUCTION_ROOM bpr"," GROUP BY pbbi.id ORDER BY pbbi.modified_on DESC","
		WHERE im.id=pbbi.item_id
		AND bsm.id=pbbi.batch_status_id
		AND bpr.batch_id=pbmi.batch_id
		AND bpr.batch_id=pbbi.id ".$where,"pbbi.id as batch_id,pbbi.batch_code,im.item,pbbi.item_qty,im.item_number,bsm.status_name,pbbi.batch_status_id,pbbi.modified_on,bpr.room_id,bpr.schedule_start_time,bpr.schedule_end_time,pbbi.modified_by,pbbi.lot_no,pbbi.expiry_date");
	
		//for putting 5 places of decimal in item qty if decimal place exist 
		for($i = 0; $i < count($all_batch); $i++)
		{
			$all_batch[$i]["item_qty"] = $batch->numberFormatIfDecimal($all_batch[$i]["item_qty"]);
		}
		//end for putting 5 places of decimal in item qty if decimal place exist
		$_SESSION['SEARCH_ARRAY']=$all_batch;
		$_SESSION['mode_search']="search";
	}
	elseif($_GET['mode']=="all")
	{
		unset($_SESSION['SEARCH_ARRAY']);
		unset($_SESSION['mode_search']);
		$all_batch=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->ITEM_MASTER im,$batch->BATCH_STATUS_MASTER bsm,$batch->BATCH_PRODUCTION_ROOM bpr"," GROUP BY pbbi.id ORDER BY pbbi.modified_on DESC","
		WHERE im.id=pbbi.item_id
		AND bsm.id=pbbi.batch_status_id
		AND bpr.batch_id=pbmi.batch_id
		AND bpr.batch_id=pbbi.id ".$where,"pbbi.id as batch_id,pbbi.batch_code,im.item,pbbi.item_qty,im.item_number,bsm.status_name,pbbi.batch_status_id,pbbi.modified_on,bpr.room_id,bpr.schedule_start_time,bpr.schedule_end_time,pbbi.modified_by,pbbi.lot_no,pbbi.expiry_date");
	
		//for putting 5 places of decimal in item qty if decimal place exist 
		for($i = 0; $i < count($all_batch); $i++)
		{
			$all_batch[$i]["item_qty"] = $batch->numberFormatIfDecimal($all_batch[$i]["item_qty"]);
		}
		//end for putting 5 places of decimal in item qty if decimal place exist
	}
	elseif($_SESSION['mode_search']=="search")
	{
		$all_batch=$_SESSION['SEARCH_ARRAY'];
		$_SESSION['mode_search']="search";
	}
	else
	{
		unset($_SESSION['SEARCH_ARRAY']);
		unset($_SESSION['mode_search']);
		$all_batch=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbmi,$batch->ITEM_MASTER im,$batch->BATCH_STATUS_MASTER bsm,$batch->BATCH_PRODUCTION_ROOM bpr"," GROUP BY pbbi.id ORDER BY pbbi.modified_on DESC","
		WHERE im.id=pbbi.item_id
		AND bsm.id=pbbi.batch_status_id
		AND bpr.batch_id=pbmi.batch_id
		AND bpr.batch_id=pbbi.id ".$where,"pbbi.id as batch_id,pbbi.batch_code,im.item,pbbi.item_qty,im.item_number,bsm.status_name,pbbi.batch_status_id,pbbi.modified_on,bpr.room_id,bpr.schedule_start_time,bpr.schedule_end_time,pbbi.modified_by,pbbi.lot_no,pbbi.expiry_date");
	
		//for putting 5 places of decimal in item qty if decimal place exist 
		for($i = 0; $i < count($all_batch); $i++)
		{
			$all_batch[$i]["item_qty"] = $batch->numberFormatIfDecimal($all_batch[$i]["item_qty"]);
		}
		//end for putting 5 places of decimal in item qty if decimal place exist
	}
	
	/* print_r($_SESSION); */

	//pagination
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
      			$row_per_page=$batch->row_per_page;
	}
	
  	if(isset($_REQUEST['order_by']))
	{
		$all_batch=$batch->sort_pagination_array($all_batch,$_REQUEST['order_by'],$_REQUEST['order']);
	}
	
	
	
	$pagedResults = new Paginated($all_batch,$row_per_page, $page);
	
	$all_batch=$pagedResults->getResult();
	
	//end pagination

	if(!empty($all_batch))
	{
		$smarty->assign("all_batch",$all_batch);
	
		$pagedResults->setLayout(new DoubleBarLayout());
		$smarty->assign("paging",$pagedResults->fetchPagedNavigation("&batch_status=".$_REQUEST['batch_status']));
	
		$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
		$smarty->assign("page",$_REQUEST['page']);
	}
	if($_REQUEST['batch_status']==0)
		$smarty->assign("title","All");
	elseif($_REQUEST['batch_status']==1)
		$smarty->assign("title","Planned");
	elseif($_REQUEST['batch_status']==5)
		$smarty->assign("title","Finished");
	elseif($_REQUEST['batch_status']==6)
		$smarty->assign("title","Cancelled");

	$smarty->assign("main","common_batch");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>
