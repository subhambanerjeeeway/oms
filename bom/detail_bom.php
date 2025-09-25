<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/bom.php";
include "../includes/class/general_test.php";

$breadcrumb = new breadcrumb;
$bom=new bom();
$gn=new general_notes();
$gn->general_notes(basename($_SERVER['PHP_SELF'])); 

if($_REQUEST['mode']=="add")
{
	$gn->add_node_status($_POST['item_pr'],"has submitted BOM");
	$gn->add_notes($_POST['item_pr']);
	$bom->saveInfo($_REQUEST['mode']);
}
elseif($_REQUEST['item_id'] && $_REQUEST['mode']!="edit")
{
	$smarty->assign("general_notes",$gn->fetch_all(basename($_SERVER['PHP_SELF']),$_REQUEST['item_id']));
	$bom->getBasicInfo("edit");
	$bom->getBasicPackageInfo("edit");
	main();
}
elseif($_REQUEST['item_id'] && $_REQUEST['mode']=="edit")
{
	$gn->add_node_status($_REQUEST['item_id'],"has submitted BOM");
	$gn->add_notes($_REQUEST['item_id']);
	$bom->saveInfo($_REQUEST['mode']);
}
else
{
	$bom=new bom("add");    
	main();
}

function main()
{
	global $smarty;
	global $bom;
	global $breadcrumb;
	
	if(!empty($_REQUEST['item_id']))
	$cramp="Edit BOM";
	else
	$cramp="Add BOM";
	
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page=$_REQUEST['row_per_page'];
	}
	else
	{
		if(!empty($_SESSION['row_per_page']))
			$row_per_page=$_SESSION['row_per_page'];
		else
			$row_per_page=$bom->row_per_page;
	}
	if(empty($_REQUEST['page']))
	$page=1;
	else
	$page=$_REQUEST['page'];
	
	
	if(isset($_REQUEST["err"]))
	{
		$smarty->assign("err_case",$bom->generate_error($_REQUEST["err"]));
		
	}
	$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol.$cramp;
	$smarty->assign("bread",$breadcrumb1);
	
	$smarty->assign("total_info",$bom->basicInfo);
	$smarty->assign("item",$bom->item_detail);
	
	
	/**************************For Showing item code/size/item On 26/08/10*********************/
	$smarty->assign("bomItemInfo",$bom->getBomItemInfo);
	/**************************For Showing item code/size/item On 26/08/10*********************/
	
	
	$material_id_array = array();
	foreach($bom->material_detail as $mat){
	    $material_id_array[] = $mat['id'];
	}
      
	$smarty->assign("material",$bom->material_detail);
	$smarty->assign("material_category_all",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER","where category_for='m'","","id,category_name"));
	
	$smarty->assign("material_category_packing",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER","where category_for='m' and category_type='P'","","id,category_name"));

	$smarty->assign("material_category_detail_ids",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER mcm,$bom->MATERIAL_MASTER mm","","where mcm.id=mm.material_category_id ORDER BY mm.id","mcm.id,mcm.category_name,mm.id as mmid,mm.material_name"));
	
	$smarty->assign("material_category_detail",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER mcm,$bom->MATERIAL_MASTER mm","","where mcm.id=mm.material_category_id ORDER BY mm.material_name","mcm.id,mcm.category_name,mm.id as mmid,mm.material_name"));
	
	$smarty->assign("units",$bom->unit_detail);
	

	$smarty->assign('category',$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER mcm left join $bom->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id asc","where mcm.category_for='m' and mcm.id>0","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
	
	
	$smarty->assign("parent_category",$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER mcm left join $bom->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id desc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
	
		
	$smarty->assign("packed_bom",$bom->pack_bom_detail);
	
	
	$smarty->assign('category_pack',$bom->select_result_set("$bom->MATERIAL_CATEGORY_MASTER mcm left join $bom->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id asc","where mcm.category_for='m' and mcm.id>0","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));

	$smarty->assign("label_bom",$bom->label_bom_detail);
	
	$smarty->assign("row_per_page",$row_per_page);
	$smarty->assign("page",$page);
	$smarty->assign("title","Bill Of Material");
	$smarty->assign("main","bom_detail");
	$smarty->display("home.tpl");
}
?>
