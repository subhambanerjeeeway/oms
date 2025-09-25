<?php
include "../includes/libs.inc.php";		
include "../includes/auth.php";		
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/general_test.php";

$breadcrumb = new breadcrumb;
$gn=new general_notes(basename($_SERVER['PHP_SELF']));

if($_REQUEST['mat_id']=="")
{
	header("location: material.php");
}

$mt=new material();

if($_POST['mode']=="update")
{
	$mt->savematerial("update");
	$gn->add_notes($_REQUEST['mat_id']);
	header("location: detail_material.php?err=1&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
}
elseif($_POST['mode']=="delete")
{
	if($mt->is_safety_delete($_REQUEST['mat_id'])){
	    //$gn->delete_record(basename($_SERVER['PHP_SELF']),$_REQUEST['mat_id']);
	    $mt->savematerial("delete");
	}else{
	    main('This material cannot be deleted as it is associated either any Item/Vendor or both.');
	    //header("location: detail_material.php?page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
	}
}
elseif(!empty($_REQUEST['mat_id']) && $_POST['generalNote']!="")
{
	$gn->add_notes($_REQUEST['mat_id']);
	header("location:  detail_material.php?".$_SERVER['QUERY_STRING']);		
}
elseif($_REQUEST['mode']=="upload_pdf")
{
	$mt->add_back_label();
}
elseif($_REQUEST['mode']=="active_pdf_label")
{
	$mt->active_pdf_label();
	header("location: detail_material.php?err=1&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
}
else
{
	main();
}

function main($err='')
{	
	global $smarty;
	global  $mt;
	global  $gn;
	global $breadcrumb;
	
	if(isset($_REQUEST["err"]))
	{
		$smarty->assign("err_case",$mt->generate_error($_REQUEST["err"]));
	}
	
	$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."material detail";

	$smarty->assign("bread",$breadcrumb1);
	$mat_td=$_REQUEST['mat_id'];

	/***************************For Back Label****************************/
	$smarty->assign("all_id_label",$mt->select_result_set("back_label","order by date desc","where material_id=$mat_td"));
	/*********************************************************************/

	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	$current_page=basename($_SERVER['PHP_SELF']);
	$smarty->assign("general_notes",$gn->fetch_all($current_page,$mat_td));
	
	$smarty->assign('cat_id',$mt->select_single_rs("$mt->MATERIAL_MASTER mm left join $mt->MATERIAL_CATEGORY_MASTER mcm on mm.material_category_id=mcm.id","mm.id as mmid,mm.mat_strength,mm.descr,mm.material_name,mcm.id as mcmid,mcm.category_name,mm.strength_unit,mm.is_package,mm.is_service_charges,mm.material_unit","where mm.id=$mat_td"));

	$smarty->assign('item',$mt->get_property("$mt->ITEM_MASTER"));
	
	$sql="select category_type from $mt->MATERIAL_CATEGORY_MASTER mcm,$mt->MATERIAL_MASTER mm where mm.material_category_id=mcm.id and mm.id='".$mat_td."'";
	$rs=$mt->query($sql);
	$rs=mysql_fetch_array($rs);
	$mat_cat=$rs["category_type"];

	if($mat_cat=="P")
	{
		$package_material_array=$mt->select_result_set("$mt->MATERIAL_MASTER mm,$mt->MATERIAL_CATEGORY_MASTER mcm,$mt->ITEM_MASTER im,$mt->BOM bm left join $mt->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mcm.id=mm.material_category_id and mcm.category_type='P' and bm.material_master_id=mm.id and bm.item_master_id=im.id and mm.id='".$mat_td."'","im.item,im.item_number,im.item_size,im.item_unit_id");
		
		$smarty->assign("item_cos_materiial",$package_material_array);
	}
	else
	{
		$raw_material_array=$mt->select_result_set("$mt->MATERIAL_MASTER mm,$mt->MATERIAL_CATEGORY_MASTER mcm,$mt->ITEM_MASTER im,$mt->BOM bm left join $mt->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mm.material_name","where mcm.id=mm.material_category_id and mcm.category_type!='P' and bm.material_master_id=mm.id and bm.item_master_id=im.id and mm.id='".$mat_td."'","im.item,im.item_number,im.item_size,im.item_unit_id");

		$smarty->assign('item_cos_materiial',$raw_material_array);
		
	}
	
	$smarty->assign('category',$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id asc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
	
	$smarty->assign("parent_category",$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id desc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
	
	$smarty->assign('reference',$mt->select_result_set("$mt->REFERANCE_MASTER","order by name"));
	$smarty->assign('mat_ref',$mt->select_result_set("$mt->MATERIAL_REFERENCE mr,$mt->REFERANCE_MASTER rm","order by rm.name","where mr.reference_id=rm.id and mr.material_id='$mat_td'","rm.id as rmd,mr.id as mrid,rm.name,mr.text"));

	if(!empty($mat_td))
	$smarty->assign("active_note","1");

	$smarty->assign('units',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by unitType"));
	$smarty->assign('units_types',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by name","where id > 0","distinct unitType"));

	$smarty->assign("title","Material Details");
	$smarty->assign("err",$err);
	$smarty->assign("mode_search",$_SESSION['mode_search']);
	$smarty->assign("main","detailmaterial");
	$smarty->display("home.tpl");
	
}
	echo  ob_get_clean();
?>
