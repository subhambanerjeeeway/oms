<?php	
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/general_test.php";

$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF']));

$batch=new batch_production();//unset($_SESSION['induction_userid']);
//echo "<pre>";print_r($_SESSION);echo "</pre>";

$sql_batch_status = $batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbb","batch_status_id"," WHERE id=".$_REQUEST["batch_id"]);
$smarty->assign("batch_status_completed",$sql_batch_status["batch_status_id"]);


if($_POST['mode']=="add_new")
{	
	$last_id=$batch->add_finish_test();
}
elseif($_GET['mode']=="delete"){
	if(isset($_GET['batch_id']) && is_numeric($_GET['batch_id']) && isset($_GET['nid']) && is_numeric($_GET['nid'])){
	      $field_name = array("isactive");
	      $value = array('0');
	      $where = " WHERE batch_id='".$_GET['batch_id']."' and id='".$_GET['nid']."'";
	      $batch->modRec("$batch->INDUCTION_TEST_MASTER", $field_name, $value, $where);
	      header("location: induction_page.php?batch_id=".$_GET['batch_id']);
	}
}
else
{
	if(!empty($_REQUEST['batch_id']) && $_REQUEST['mode_sel']!="edit")
	{
		main();
	}
	else
	{
		header("location: induction_page.php");
	}
}
 
function main()
{
	global $smarty;
	global $batch;
	
	$batch_id=$_REQUEST['batch_id'];

	$sql_basic_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im, $batch->COSTBASIS_MASTER cm","","where pbbi.id=$batch_id and pbbi.item_id=im.id and cm.id=im.item_unit_id","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.item,im.item_number,im.item_size, im.item_unit_id, cm.name as unitname"); //get batch basic info

	$sql_basic_info[0]['item_qty']=$batch->numberFormatIfDecimal($sql_basic_info[0]['item_qty'],5);
	$sql_basic_info[0]['bonus_qty']=$batch->numberFormatIfDecimal($sql_basic_info[0]['bonus_qty'],5);
	$sql_basic_info[0]['wastage_tolerance']=$batch->numberFormatIfDecimal($sql_basic_info[0]['wastage_tolerance'],5);

	$induction=$batch->select_result_set("$batch->INDUCTION_TEST_MASTER ","","where batch_id='".$batch_id."' and isactive='1'");

	$all_user_list = $batch->userInfo(); //getting all user info

$c = 0; $t = 0; $avg = 0;
foreach($induction as $val){
  $t += $val['count_val'];$c++;
}
if($t > 0)
    $avg = round(($t/$c), 2);
$smarty->assign("cAvg",$avg);


	$smarty->assign("induction_userid",$_SESSION["induction_userid"]);
	$smarty->assign("all_user_list",$all_user_list);
	$smarty->assign("batch_info",$sql_basic_info);
	$smarty->assign("induction",$induction);
	$smarty->assign("title","Verification");
	$smarty->assign("main","preInduction");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>