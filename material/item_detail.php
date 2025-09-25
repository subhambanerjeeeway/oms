<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/item.php";
include "../includes/class/general_test.php";
include "../includes/class/batch_production.php";


$breadcrumb = new breadcrumb;
$gn=new general_notes(basename($_SERVER['PHP_SELF']));
$batch = new batch_production();

if(isset($_REQUEST['id']))
{
   if($_SESSION["edit_record"]=="1")
   {
	$item=new item($_REQUEST['id']);
	$fetched_array=$item->item_array;
	
        $unit_pack=$item->select_result_set("$item->COSTBASIS_MASTER ","order by unitType","","*");
	
	$raw_material_array=$item->select_result_set("$item->MATERIAL_MASTER mm,$item->MATERIAL_CATEGORY_MASTER mcm,$item->ITEM_MASTER im,$item->BOM bm left join $item->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mcm.id=mm.material_category_id and mcm.category_type!='P' and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$_REQUEST['id']."'","mm.id,mm.material_name,im.item,cbm.name,bm.qty,mcm.category_name,im.item_unit_id,mm.is_package");
        // Pushing in the material version information for raw material.
	for($i=0;$i<count($raw_material_array);$i++)
	{
	    $backLabelArray=$batch->getBackLabel($raw_material_array[$i]['id']);
	    if($backLabelArray)
	    {
	       $raw_material_array[$i]['backlabel']=$backLabelArray;
	    }
	}	
	
	
	$packed_bom=$item->select_result_set("$item->MATERIAL_MASTER mm,$item->MATERIAL_CATEGORY_MASTER mcm,$item->ITEM_MASTER im,$item->BOM bm left join $item->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mcm.id=mm.material_category_id and bm.material_type='P' and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$_REQUEST['id']."'","mm.id,mm.material_name,im.item,cbm.name,bm.qty,mcm.category_name,im.item_unit_id,mm.is_package");
	// Pushing in the material version information for packed material.
	for($i=0;$i<count($packed_bom);$i++)
	{
	    $backLabelArray=$batch->getBackLabel($packed_bom[$i]['id']);
	    if($backLabelArray)
	    {
	       $packed_bom[$i]['backlabel']=$backLabelArray;
	    }
	}	
	
	$label_bom=$item->select_result_set("$item->MATERIAL_MASTER mm,$item->MATERIAL_CATEGORY_MASTER mcm,$item->ITEM_MASTER im,$item->BOM bm left join $item->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mcm.id=mm.material_category_id and bm.material_type='L' and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$_REQUEST['id']."'","mm.material_name,mm.id,im.item,cbm.name,bm.qty,mcm.category_name,im.item_unit_id,mm.is_package");
	// Pushing in the material version information for label material.
	for($i=0;$i<count($label_bom);$i++)
	{
	    $backLabelArray=$batch->getBackLabel($label_bom[$i]['id']);
	    if($backLabelArray)
	    {
	       $label_bom[$i]['backlabel']=$backLabelArray;
	    }
	}
	
	$smarty->assign("unit_pack",$unit_pack);
        $smarty->assign("bom",$raw_material_array);
	$smarty->assign("packed_bom",$packed_bom);	
	$smarty->assign("label_bom",$label_bom);	

	$smarty->assign("ndc_info",$fetched_array['ndc_info']);
	$smarty->assign("upc_info",$fetched_array['upc_info']);
	

	$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Edit Item";
	$smarty->assign("bread",$breadcrumb1);
	
	$smarty->assign("title","Edit Item");
	$mode="edit";
	}
	else
	{
		header("location: ../notAuthorise.php");
		die();
	}
}
else
{
	$item=new item();
	$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Add Item";
	$smarty->assign("bread",$breadcrumb1);
	$smarty->assign("title","Add New W&L Item ");
	$mode="add";
}

if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($_POST['mode']=="add")
	{
		$last_id = $item->save_item($_POST['mode']);
		$gn->add_notes($last_id);
		header("location: item_detail.php?err=3&id=".$last_id);
	}
	elseif($_POST['mode']=="upload_pdf")
	 {
		 $item->add_item_document();
	 }
	 elseif($_POST['mode']=="active_pdf_label")
	 {
		 $item->active_item_document();
		 header("location: item_detail.php?err=1&id=".$item->item_id);
	 }
	elseif($_POST['mode']=="edit")
	{
	
		$item->save_item($_POST['mode']);
		$gn->add_notes($_REQUEST['id']);
		header("location: item_detail.php?err=1&id=".$item->item_id);
	}
	elseif($_POST['mode']=="delete")
	{
		$item->delete_item($_POST['mode']);
		header("location: item.php?err=4&color=Z1");
	}
	elseif($_POST['mode']=="clone")
	{
		$last_id = $item->save_item($_POST['mode']);
		$gn->add_notes($last_id);
		header("location: item_detail.php?err=3&id=".$last_id);
	}
}

main();

function main()
{
	global $smarty;
	global $mode;
	global $item;
	global  $gn;
	$smarty->assign("lowerCase_letter",$item->get_english_letter("lowerCase"));
	$item_id=$_REQUEST['id'];

	if(isset($_REQUEST["err"]))
	{
		$smarty->assign("err_case",$item->generate_error($_REQUEST["err"]));
	}

	if($item_id)
	{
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
		
	$smarty->assign("item_category",$item->select_result_set("$item->MATERIAL_CATEGORY_MASTER","","WHERE category_for='i' and parent_id='0'","*"));
	$smarty->assign("item_sub_category",$item->select_result_set("$item->MATERIAL_CATEGORY_MASTER","","WHERE category_for='i' and parent_id>0","*"));
	
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$item_id));
	$smarty->assign("cost_basis_master",$item->select_result_set("$item->COSTBASIS_MASTER","order by unitType"));
	$smarty->assign("item",$item->item_array);
	
	/******************************Added for weeks and leo material item******************************/
	$new_array=$item->select_result_set("$item->VENDOR_MATERIALS,$item->MATERIAL_MASTER","order by $item->MATERIAL_MASTER.material_name asc","WHERE $item->VENDOR_MATERIALS.vendor_id = '176' AND $item->MATERIAL_MASTER.id =$item->VENDOR_MATERIALS.material_master_id","*");
	$smarty->assign("wlitem",$new_array);
	/******************************Added for weeks and leo material item******************************/
	
	/***************************For Back Label****************************/
	$smarty->assign("all_id_label",$item->select_result_set("item_document","order by date desc","where item_id='$item_id'"));
	/*********************************************************************/

	
	if (isset($mode) && !empty($mode)) 
	$smarty->assign("mode",$mode);

	$smarty->assign("package_type",$item->select_result_set("$item->ITEM_PACKAGE_TYPE","order by name"));
	$smarty->assign("mode_search",$_SESSION['mode_search']);
	$smarty->assign("main","item_detail");

	if($_REQUEST['mode']=='print')
		$smarty->display("material/item_detail_print.tpl");
	else
		$smarty->display("home.tpl");
}
?>
