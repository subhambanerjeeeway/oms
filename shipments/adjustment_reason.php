<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/adjustment_reason.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";


$adjObj = new adjustment_reason();
$action = $_GET['action'];


if($action == 'del')
{
	$reason_id = $_GET['id'];
	$adjObj->delHistoryReason($reason_id);
	//code for populating the list
	header( 'Location: adjustment_reason.php?action=list' );
	//end code for populating the list
}
elseif($action == 'ajax')
{
	if(!empty($_REQUEST['editid']))
	{
		$adjObj->historyReasonList($_REQUEST['editid']);
		$adjustmentReason=$adjObj->result_obj;
		echo "^#^".$adjustmentReason[0][0]."^#^".$adjustmentReason[0][1]."^#^".$adjustmentReason[0][2];
	}
}
elseif($action == 'add')
{
	$reason = mysql_escape_string($_POST['reason']);
	$status= mysql_escape_string($_POST['status']);
	if($_POST)
	{
		$adjObj->insertHistoryReason($reason,$status);
	}
	//code for populating the list
	header( 'Location: adjustment_reason.php?action=list' );
	//end code for populating the list
}
else if($action == "editdetail")
{
	$reason_id = $_GET['id'];
	$adjObj->historyReasonList($reason_id);
	$adjustmentReason=$adjObj->result_obj;
	
	foreach($adjustmentReason as $data)
	{
		$smarty->assign("editid",$data['reason_id']);
		$smarty->assign("editreason",$data['reason']);
		$smarty->assign("editstatus",$data['is_active']);
	}
	
	main($adjustmentReason,true);
}
else if($action == "edit")
{
	$editid = mysql_escape_string($_POST['editid']);
	$editreason= mysql_escape_string($_POST['editreason']);
	$editstatus= mysql_escape_string($_POST['editstatus']);
	
	if($_POST)
	{
		$adjObj->editHistoryReason($editid,$editreason,$editstatus);
	}
	//code for populating the list
	header( 'Location: adjustment_reason.php?action=list' );
	//end code for populating the list
}
else
{	//code for populating the list
	$adjObj->historyReasonList();
	$adjustmentReason=$adjObj->result_obj;
	main($adjustmentReason);
	//end code for populating the list
}

function main($adjustmentReason = null,$show_detail = false)
{	
	global $smarty;
	global  $adjObj;
	
	
	$page = $_GET['page'];
	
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
	
	//FOR ORDERING
	
	if(!empty($_REQUEST['order_by']))
	{
		$adjustmentReason=$adjObj->sort_pagination_array($adjustmentReason,$_REQUEST['order_by'],$_REQUEST['order']);
	}
	//END FOR ORDERING
	
	//FOR PAGINATION
	$pagedResults = new Paginated($adjustmentReason,$row_per_page, $page);
	$stockAdjList=$pagedResults->getResult();
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	//END FOR PAGINATION
	
	$_SESSION['tab_menu'] = "mr";
	$smarty->assign("stockAdjlist",$stockAdjList);
	
	
	//FOR PRINTING DATA
	if( $_GET['print'] == "print")
	{
		
	}
	else if($show_detail == true)
	{
		$smarty->assign("title","Adjustment Reason Detail");
		$smarty->assign("main","adjustment_reason_detail");
		$smarty->display("home.tpl");
	}
	else
	{
		$smarty->assign("title","Adjustment Reason");
		$smarty->assign("main","adjustment_reason");
		$smarty->display("home.tpl");
	}
	//FOR PRINTING DATA	
}

echo  ob_get_clean();
?>

