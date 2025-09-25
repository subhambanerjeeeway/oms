<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/complaint.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
include "../includes/class/general_test.php";
$complaint=new complaint();
$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));
global $gn;
if(isset($_POST['submitNext'])){
    $complaint_id = $_REQUEST['complaintId'];
    $complaint->complaintUpdateStatus($_POST, 'edit', $complaint_id);
}
if($_REQUEST['mode']=="add")
{	
/*echo "<pre>";
print_r($_POST);
echo "</pre>";
die();*/
	$complaint_id = $complaint->complaintDataOperation($_POST, 'add');	
	$complaint->complaintAccountInfoOperation($_POST, 'add', $complaint_id);
	$complaint->complaintInitialReportOperation($_POST, 'add', $complaint_id);
	$complaint->complaintFilesOperation($_POST, 'add', $complaint_id);
	$complaint->complaintInvestigationOperation($_POST, 'add', $complaint_id); //INVESTIGATION
	$complaint->complaintProductInfoOperation($_POST, 'add', $complaint_id);
	$complaint->complaintProductBOMInfoOperation($_POST, 'add', $complaint_id);

	$complaint->complaintResultOperation($_POST, 'add', $complaint_id); //RESULTS
	$complaint->complaintProblemOperation($_POST, 'add', $complaint_id); //PROBLEM WITH PRODUCT 
	$complaint->complaintAdverseEventOperation($_POST, 'add', $complaint_id); //ADVERSE EVENT

	
	$gn->add_notes($complaint_id);
	$gn->add_node_status($complaint_id," has ".$_POST['mode']."ed");

	header("location: complaint_all.php");
}
elseif($_REQUEST['mode']=="edit"){
		
	$complaint_id = $_REQUEST[complaint_id];
	
	$data_set = array();
	
	$data_set['data'] = 		$complaint->complaintDataOperation('','fetch',$complaint_id);
	$data_set['accinfo'] = 		$complaint->complaintAccountInfoOperation('', 'fetch', $complaint_id);
	$data_set['inireport'] = 	$complaint->complaintInitialReportOperation('', 'fetch', $complaint_id);
	$data_set['files'] = 		$complaint->complaintFilesOperation('', 'fetch', $complaint_id);
	$data_set['inv'] = 		$complaint->complaintInvestigationOperation('', 'fetch', $complaint_id);
	$data_set['prodinfo'] = 	$complaint->complaintProductInfoOperation('', 'fetch', $complaint_id);
	$data_set['prodbom'] = 	$complaint->complaintProductBOMInfoOperation('', 'fetch', $complaint_id);
	$data_set['res'] = 		$complaint->complaintResultOperation('', 'fetch', $complaint_id);
	$data_set['prob'] = 		$complaint->complaintProblemOperation('', 'fetch', $complaint_id);
	$data_set['advevent'] = 	$complaint->complaintAdverseEventOperation('', 'fetch', $complaint_id);
	
	$smarty->assign("mode","update");
	$smarty->assign("no",$data_set['data'][0][comp_num]);
	$smarty->assign("data_set",$data_set);

	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$complaint_id)); //get general notes

	/*echo "<pre>";
	print_r($data_set);
	echo "</pre>";*/
	main();
}
elseif($_REQUEST['mode']=="update"){
	$complaint_id = (isset($_POST["complaintId"]) && is_numeric($_POST["complaintId"]))?$_POST["complaintId"]:0;
	if($complaint_id > 0){
	  $complaint->complaintDataOperation($_POST, 'edit', $complaint_id);
	  $complaint->complaintAccountInfoOperation($_POST, 'edit', $complaint_id);
	  $complaint->complaintInitialReportOperation($_POST, 'edit', $complaint_id);
	  $complaint->complaintFilesOperation($_POST, 'edit', $complaint_id);

	  $complaint->complaintProductInfoOperation($_POST, 'edit', $complaint_id);

	  $complaint->complaintProblemOperation($_POST, 'edit', $complaint_id); //PROBLEM WITH PRODUCT 
	  $complaint->complaintAdverseEventOperation($_POST, 'edit', $complaint_id); //ADVERSE EVENT
	  $complaint->complaintInvestigationOperation($_POST, 'edit', $complaint_id); //INVESTIGATION
	  $complaint->complaintResultOperation($_POST, 'edit', $complaint_id); //RESULTS

	  $gn->add_notes($complaint_id);
	  $gn->add_node_status($complaint_id," has ".$_POST['mode']."ed");

	  header('Location:complaint_new.php?mode=edit&complaint_id='.$complaint_id);
	}
}
else
{
	$smarty->assign("no",$complaint->getComplaintNo());
	$smarty->assign("mode","add");
	main();
}

function main()
{
	global $smarty;
	global $complaint;

	$item_category=$complaint->select_result_set("$complaint->MATERIAL_CATEGORY_MASTER","","WHERE category_for='i' and parent_id='0'","*");

	$all_user_list=$all_user_list=$complaint->userInfo(); //getting all user info
	$smarty->assign("all_user_list",$all_user_list);

	$smarty->assign("item_category",$item_category);
	
	$smarty->assign("title","Complaint Report");
	$smarty->assign("main","complaint_new");
	$smarty->display("home.tpl");
}
echo ob_get_clean();
?>
