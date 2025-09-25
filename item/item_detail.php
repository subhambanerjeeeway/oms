
<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/item.php";
include "../includes/class/general_test.php";

$gn=new general_notes(basename($_SERVER['PHP_SELF']));

if(isset($_REQUEST['id']))
{
	$item=new item($_REQUEST['id']);
	$fetched_array=$item->item_array;
	$raw_material_array=$item->select_result_set("$item->MATERIAL_MASTER mm,$item->MATERIAL_CATEGORY_MASTER mcm,$item->ITEM_MASTER im,$item->BOM bm left join $item->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mcm.id=mm.material_category_id and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$_REQUEST['id']."'","mm.material_name,im.item,cbm.name,bm.qty,mcm.category_name,im.item_unit_id,mm.is_package");
	$unit_pack=$item->select_result_set("$item->COSTBASIS_MASTER ","","","*");
	
	$smarty->assign("unit_pack",$unit_pack);
	//$raw_material_array=$item->select_result_set("$item->MATERIAL_MASTER mm,$item->ITEM_MASTER im,$item->BOM bm left join $item->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mm.material_name and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$_REQUEST['id']."'","mm.material_name,im.item,cbm.name,bm.qty");
	if(!empty($fetched_array['ndc_info']))
	{
		$ndc=$fetched_array['ndc_info'];
		$ndc_array=explode("-",$ndc);
	}
	if(!empty($fetched_array['upc_info']))
	{
		$upc=$fetched_array['upc_info'];
		$upc_array=explode("-",$upc);
	}	
	
	$smarty->assign("packed_bom",$item->select_result_set("$item->PACKAGED_BOM_MASTER pbm,$item->PACKED_BOM_MATERIAL_INFO pbmi,$item->MATERIAL_MASTER mm","order by pbm.packed_bom_id","where pbm.id=pbmi.packed_bom_id and pbm.item_id='".$_REQUEST['id']."' and mm.id=pbmi.material_id","pbm.id,pbm.item_id,pbm.packed_bom_id,pbmi.qty,pbmi.unit_id,pbmi.material_id,mm.material_name"));
	
	
	
	$smarty->assign("bom",$raw_material_array);
	$smarty->assign("NDC1",$ndc_array[1]);
	$smarty->assign("NDC2",$ndc_array[2]);
	
	$smarty->assign("UPC1",$upc_array[1]);
	$smarty->assign("UPC2",$upc_array[2]);
	$smarty->assign("UPC3",$upc_array[3]);
	
	$smarty->assign("title","Edit Item");
	$mode="edit";
}
else
{
	$item=new item();
	$smarty->assign("title","Add New W&L Item ");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$last_id=$item->save_item($_POST['mode']);
		$gn->add_notes($last_id);
		header("location: item_detail.php?page_action=item&color=Z1&id=".$last_id);
	}
	elseif($_POST['mode']=="edit")
	{
	
		$item->save_item($_POST['mode']);
		$gn->add_notes($_REQUEST['id']);
		header("location: item_detail.php?page_action=item&color=Z1&id=".$item->item_id);
	}
	elseif($_POST['mode']=="delete")
	{
		$item->delete_item($_POST['mode']);
		header("location: item.php?page_action=item&color=Z1");
	}
}

main();

function main(){
	global $smarty;
	global $mode;
	global $item;
	global  $gn;
	$smarty->assign("lowerCase_letter",$item->get_english_letter("lowerCase"));
	$item_id=$_REQUEST['id'];
	
	if($item_id){
		$table_name="$item->PRE_PRODUCTION_TEST";
		$field_name="*";
		$where="where item_id='$item_id'";
		$order_by="order by id";
		$smarty->assign("total_row",$item->select_num_rows($table_name,$orderby="",$where));
		$smarty->assign("test_result",$item->select_result_set($table_name,$order_by,$where,$field_name));
		
	}
	if(!empty($item_id))
				$smarty->assign("active_note","1");
	
	$current_page=basename($_SERVER['PHP_SELF']);
	//print_r($gn->fetch_all($current_page,$mat_td));
	
	
	
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$item_id));
	$smarty->assign("cost_basis_master",$item->select_result_set("$item->COSTBASIS_MASTER"));
	$smarty->assign("item",$item->item_array);
	if (isset($mode) && !empty($mode)) 
		$smarty->assign("mode",$mode);
	$smarty->assign("package_type",$item->select_result_set("$item->ITEM_PACKAGE_TYPE","order by name"));
	$smarty->assign("mode_search",$_SESSION['mode_search']);
	//$smarty->assign("title","Edit Item Detail");
	$smarty->assign("main","item_detail");
	$smarty->display("home.tpl");
}
?>