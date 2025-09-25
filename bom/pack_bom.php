<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/bom.php";
$bom=new bom(); 
//echo $bom->action;

if($_REQUEST['mode']=="add")
{
	$bom->saveInfo_pack($_REQUEST['mode']);
}elseif($_REQUEST['item_id'] && $_REQUEST['mode']!="edit" && !$_REQUEST['action']){
 $bom->getBasicInfo_pack("edit");
// print_r($bom->basicInfo);
 main();
}elseif($_REQUEST['pack_id'] && $_POST['mode']=="edit"){
 $bom->saveInfo_pack($_POST['mode']);
}elseif($_REQUEST['pack_id'] && $_REQUEST['action']=="delete"){
   
   $sql="delete from $bom->PACKAGED_BOM_MASTER where id='".$_REQUEST['pack_id']."'";
   $bom->query($sql);
   $sql="delete from $bom->PACKED_BOM_MATERIAL_INFO where packed_bom_id='".$_REQUEST['pack_id']."'";
   $bom->query($sql);
   header("location: detail_bom.php?item_id=".$_REQUEST['item_id']."&popup=1&page_action=item&color=Z2");
}else{
	$bom=new bom("add");    
	main();
}
function main(){
global $smarty;
global $bom;
//print_r($bom->basicInfo);
$smarty->assign("total_info",$bom->getBasicInfo_pack());
$smarty->assign("item",$bom->select_single_rs("$bom->ITEM_MASTER","*","where id='".$_REQUEST["item_id"]."'"));
$smarty->assign("material_category_all",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER","where category_for='m' and category_type='P' or category_type='G' ","","id,category_name"));
$smarty->assign("material_category_detail",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER mcm,$bom->MATERIAL_MASTER mm","","where mcm.id=mm.material_category_id","mcm.id,mcm.category_name,mm.id as mmid,mm.material_name"));
$smarty->assign("material",$bom->material_detail);
//print_r($bom->material_detail);
$smarty->assign("units",$bom->unit_detail);




$smarty->assign("title","Bill Of Package Material");
$smarty->assign("main","pack_bom");
$smarty->display("home.tpl");
}
?>


