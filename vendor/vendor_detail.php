<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/vendor.php";
include "../includes/class/general_test.php";
$breadcrumb = new breadcrumb;
$gn=new general_notes(basename($_SERVER['PHP_SELF']));    


if($_REQUEST['id']=='')
{
   header("location: vendor_page.php");
}

$vendor=new vendor($_REQUEST['id']);

  if($_POST['mode']=="editSave")
  {
  	
  	$gn->add_notes($_REQUEST['id']);
   	$vendor->save_vendor("editSave");
	$_SESSION["err"]=$vendor->generate_error("1");
	header("location: vendor_detail.php?id=".$vendor->vendor_id."&row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']."&window_type=".$_POST['window_type']);
  }elseif($_REQUEST['mode']=="delete"){
    $gn->delete_record(basename($_SERVER['PHP_SELF']),$_REQUEST['id']);
  	$vendor->delete_vendor();
  	$_SESSION["err"]=$vendor->generate_error("4");
	 header("location: vendor_page.php");
  }elseif($_POST['general_note_mode']=="add_general_note")
	{
		
		if(!empty($_REQUEST['id']) && $_POST['generalNote']!="")
		{
			$gn->add_notes($_REQUEST['id']);
		}
		header("location: vendor_detail.php?id=".$vendor->vendor_id."&row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']."&window_type=".$_POST['window_type']);
  }elseif($_REQUEST['mode']=="clone"){
    $vendor->clone_vendor();
	header("location: vendor_detail.php?id=".$vendor->vendor_id."&row_per_page=".$_REQUEST['row_per_page']."&page=".$_REQUEST['page']);
  }
  
  main();
  
function main(){
global $smarty;
global $vendor;
global  $gn;
global $breadcrumb;

$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Vendor detail";

$smarty->assign("bread",$breadcrumb1);
$id=$_REQUEST['id'];

$current_page=basename($_SERVER['PHP_SELF']);
$smarty->assign("general_notes",$gn->fetch_all($current_page,$id));

$smarty->assign('vendorId',$id);
$smarty->assign('result',$vendor->select_result_set("$vendor->VENDOR_MASTER","","where id='$id'"));
$sql=$vendor->select_result_set("$vendor->VENDOR_MASTER","","where id='$id'");
foreach($sql as $res)
{
	$opt1=explode(":",$res["po_email_option1"]);
	$length=count($opt1);
	//echo $res["po_email_option2"];
	if(!empty($opt1[1]))
		$smarty->assign("key",$opt1[1]);
	else
	    $smarty->assign("key","0");
	if(!empty($opt1[2]))
		$smarty->assign("alt",$opt1[2]);
	else
	    $smarty->assign("alt","0");
	if(!empty($opt1[3]))
		$smarty->assign("rep",$opt1[3]);
	else
	    $smarty->assign("rep","0");
	$smarty->assign("conf_email",$res["po_email_option2"]);
	
}
$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
$smarty->assign("page",$_REQUEST['page']);
$smarty->assign("mode",$_SESSION['mode']);

if(!empty($id))
		$smarty->assign("active_note","1");

if($_REQUEST['window_type']==1 || $_POST['window_type']==1){
	$smarty->assign("window_type",1);
}else{
	$smarty->assign("window_type",0);
}

$smarty->assign('fob',$vendor->select_result_set("$vendor->FOB_MASTER","order by name"));

$smarty->assign("title","Detail Of Vendor");
$smarty->assign("main","vendordetail");
$smarty->display("home.tpl");
}
?>


