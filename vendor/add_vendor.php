<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/vendor.php";       
include "../includes/class/general_test.php";
$breadcrumb = new breadcrumb;
$gn=new general_notes("vendor_detail.php");   
$vendor=new vendor();
 
if($_POST['mode']=="add")
{
  $last_id=$vendor->save_vendor($_POST['mode']);
  $gn->add_notes($last_id);
  $_SESSION["err"]=$vendor->generate_error("3");
  header("location: vendor_detail.php?id=".$last_id);
}
 main();

function main(){
global $smarty;
global $breadcrumb;
global $vendor;
$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Add vendor";

$smarty->assign("bread",$breadcrumb1);
if($_REQUEST['window_type']==1 || $_POST['window_type']==1){
	$smarty->assign("window_type",1);
}else{
	$smarty->assign("window_type",0);
}
$smarty->assign('fob',$vendor->select_result_set("$vendor->FOB_MASTER","order by name"));
$smarty->assign("title","Add New Vendor");
$smarty->assign("main","addvendor");
$smarty->display("home.tpl");
}
?>


