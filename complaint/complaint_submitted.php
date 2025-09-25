<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/complaint.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$complaint = new complaint();
$mode = $_REQUEST['mode'];
switch($mode){
  case "search":
      $comp_num = $_POST["comp_num"];
      $batch_code = $_POST["batch_code"];
      $status_id = $_POST["status_id"];
      
      $complaint->listComplaintHistory($comp_num,$batch_code,$status_id);
      $complaintList = $complaint->result_obj;
      main($complaintList);
  break;
  case "all":
  default:
      //code for populating the list
      $complaint->listComplaintHistory('','','3');
      $complaintList = $complaint->result_obj;
      main($complaintList);      
  break;
}





//main();

function main($complaintList=null)
{
	global $smarty;
	global $complaint;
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
			$row_per_page=$complaint->row_per_page;
	}
	
	$porder=$complaint->basicInfo;
	if(isset($_REQUEST['order_by']))
	    $complaintList = $complaint->sort_pagination_array($complaintList,$_REQUEST['order_by'],$_REQUEST['order']);

	$pagedResults = new Paginated($complaintList,$row_per_page, $page);
	$complaintList = $pagedResults->getResult();
	
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());


	$smarty->assign("complain_all",$complaintList);
	$smarty->assign("title","Complaint Submitted");
	$smarty->assign("main","complaint_submitted");
	$smarty->display("home.tpl");
}
echo ob_get_clean();
?>
