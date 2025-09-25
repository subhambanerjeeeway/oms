<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/material_ingredient.php";
include "../includes/class/general_test.php";

$breadcrumb = new breadcrumb;
$gn=new general_notes();
$mt=new material();
$gn->general_notes("material_vendor_info.php");

$material_ingredient=new material_ingredient();
if($_POST['mode']=="delete_record")
{
	global $smarty;
	global  $mt;
	
	$mt->delete_image();
	$sql="delete from vendor_pricing_master where vendor_material_id='".$_POST['mat_v_id']."'";
	$mt->query($sql);
	$sql="delete from $mt->CONSUMPTION_RATE where vendor_material_id='".$_POST['mat_v_id']."'";
	$mt->query($sql);
	//$sql="delete from back_label where vendor_material_id='".$_POST['mat_v_id']."'";
	//$mt->query($sql);
	$sql="delete from vendor_materials where id='".$_POST['mat_v_id']."'";
	$mt->query($sql);
	header("location: material_supplier.php?vendor_id=".$_REQUEST['ven_id']."&err=5");
}
elseif($_POST['mode']=="addTest")
{
	//print_r($_POST);die('add');
	global $smarty;
	global  $mt;
	
	$sql="delete from $mt->TEST_MATERIAL where material_id='".$_GET["mat_id"]."' and vendor_id='".$_POST['ven_id']."'";
	$mt->query($sql);
	for($i=1;$i<100;$i++)
	{
		if($_POST["testCategory".$i] > 0 && $_POST["test_name".$i] > 0)
		{
			$sql="insert into $mt->TEST_MATERIAL set test_id='".$_POST["test_name".$i]."',test_category_id='".$_POST["testCategory".$i]."',material_id='".$_GET["mat_id"]."',spec='".addslashes($_POST["spec".$i])."',reference='".$_POST["reference".$i]."',order_no='".$_POST["order_no".$i]."', vendor_id='".$_POST['ven_id']."'"; //added vendor_id By Indranil Basu 2012-Feb-20
			$mt->query($sql);
		}
	}
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&ven_id=".$_REQUEST['ven_id']."&err=1");
}
elseif($_POST['mode']=="delete-material-image")
{
	global $smarty;
	global  $mt;
	
	$mt->delete_image();
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&ven_id=".$_REQUEST['ven_id']."&err=5");
}
elseif($_POST['mode']=="editIng")
{
	global $smarty;
	global  $mt;
	if($_SESSION["edit_record"]!="1")
	{
		header("location: ../notAuthorise.php");
		die();
	}
	if(isset($_POST['mat_v_id']))
	{
		$mt->save_material_per_ingradient($_POST['mat_v_id']);
	}
	$mt->material_ingradient();
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&ven_id=".$_REQUEST['ven_id']."&err=1&page_action=".$_REQUEST['page_action']."&color=".$_REQUEST['color']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']);
}
elseif($_POST['mode']=="editTest")
{
	global $smarty;
	global  $mt;

	if($_SESSION["edit_record"]!="1")
	{
		header("location: ../notAuthorise.php");
		die();
	}
	
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&ven_id=".$_REQUEST['ven_id']."&err=1");
}
elseif($_POST['mode']=="editPricing")
{
	global $smarty;
	global  $mt;
	if($_SESSION["edit_record"]!="1")
	{
		header("location: ../notAuthorise.php");
		die();
	}
	$mt->edit_pricing();
}
elseif($_POST['mode']=="edit")
{
	global $smarty;
	global  $mt;
	global $material_ingredient;
	if($_SESSION["edit_record"]!="1")
	{
		header("location: ../notAuthorise.php");
		die();
	}
	$err=$mt->edit_values($_POST['mat_v_id']);
	
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&err=".$err."&ven_id=".$_REQUEST['ven_id']."&page_action=".$_REQUEST['page_action']."&color=".$_REQUEST['color']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']);

}
/*elseif($_REQUEST['mode']=="activePdf")
{
	global $smarty;
	global  $mt;

	$mt->active_pdf_label();
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&err=1&ven_id=".$_REQUEST['ven_id']);
}
elseif($_REQUEST['mode']=="addBackLabel")
{
	global $smarty;
	global  $mt;
	
	$mt->add_back_label();
	header("location: new_material_supplier.php?mat_v_id=".$_POST['mat_v_id']."&mat_id=".$_POST['mat_id']."&err=1&ven_id=".$_REQUEST['ven_id']);
}*/
elseif($_REQUEST['mat_v_id'])
{
	global $smarty;
	global  $mt;
	global $material_ingredient;
	
	if($_SESSION["edit_record"]!="1")
	{
		header("location: ../notAuthorise.php");
		die();
	}
	$vendor_id=$_REQUEST['mat_v_id'];
	$mat_id=$_REQUEST['mat_id'];
	$ven_id = $_REQUEST['ven_id'];
	if(isset($_REQUEST["err"]))
	{
		$smarty->assign("err_case",$mt->generate_error($_REQUEST["err"]));
		
	}
	
	$smarty->assign("test",$mt->select_result_set("$mt->TEST_MATERIAL tm",""," where tm.material_id=".$mat_id." and vendor_id=".$ven_id." ORDER BY order_no","*"));
	
		
	$smarty->assign("test_name",$mt->select_result_set("$mt->TEST_MASTER tm,$mt->TEST_TYPE_MASTER ttm","order by test_name"," where tm.test_type_id=ttm.id","ttm.id as ttmid,tm.test_name as ttmname,tm.id as tmid,tm.test_type_id as ttmtid"));
	
	$smarty->assign("consumption_detail",$mt->select_result_set("$mt->CONSUMPTION_RATE cr",""," where cr.vendor_material_id ='".$vendor_id."'","cr.min_inv_qty,cr.consumption_rate,cr.lead_time,cr.lead_time_basis,cr.mininv_unit,cr.consumption_unit"));
	
	$smarty->assign('leadtime',$mt->select_result_set("$mt->LEAD_TIME_BASIS_MASTER","order by name","","*"));//  Get Lead Time Basis
	
	$smarty->assign("test_type_master",$mt->select_result_set("$mt->TEST_MASTER","order by test_name"));
	$smarty->assign("test_type",$mt->select_result_set("$mt->TEST_TYPE_MASTER","order by name"));
	$smarty->assign("active_note","1");
	$smarty->assign("indredient",$mt->select_result_set("$mt->INGREDIENT_MASTER","order by item asc","","*"));
	
	
	/*******************   FOR BACK LABVEL   *******/
	//$smarty->assign("all_id_label",$mt->select_result_set("back_label","order by date desc","where vendor_material_id=$vendor_id"));
	
	
	/**********   END OF BACK LABEL   ****/
	
	$smarty->assign("material_ingredients",$mt->select_result_set("$mt->MATERIAL_INGREDIENT mi",""," where mi.material_id=".$vendor_id,"mi.*"));
	
	$arr=array(array('name'=>'ACTIVE','id'=>'ACTIVE'),array('name'=>'INACTIVE','id'=>'INACTIVE'),array('name'=>'DIETARY','id'=>'DIETARY'));
	
	$smarty->assign("states",$arr);
	
	$smarty->assign("mat_v_id",$vendor_id);
	$mate_total_info=$mt->select_single_rs("$mt->VENDOR_MATERIALS AS vm
	LEFT JOIN $mt->MATERIAL_MASTER AS mm ON vm.material_master_id = mm.id
	LEFT JOIN $mt->SHAPE_MASTER AS sm ON sm.id = vm.shape_id
	LEFT JOIN $mt->COLOR_MASTER AS cm ON cm.id = vm.color_id
	LEFT JOIN $mt->COATING_MASTER AS com ON com.id = vm.coating_id
	LEFT JOIN $mt->FLAVOR_MASTER AS fm ON fm.id = vm.flavor_id
	LEFT JOIN $mt->ODOR_MASTER AS om ON om.id = vm.odor_id
	LEFT JOIN $mt->FORM_WHEN_RECEIVED_MASTER AS fwm ON fwm.id = vm.from_when_id
	LEFT JOIN $mt->MANUFACTURER AS manf ON manf.id = vm.manufacturer_id
	LEFT JOIN $mt->VENDOR_MASTER AS vmm on vmm.id=vm.vendor_id","vm.id as vmid,vm.image_path,vm.pdf_path,vm.supplier_description1,vm.supplier_description,vm.strength_size,vm.formula_no,vm.item_no,mm.id as mmid,mm.material_name as mmname,sm.id as smid,sm.shape_name,cm.id as cmid,cm.color_name,com.id as comid,com.coating_name,fm.id as fmid,fm.flavor_name,om.id as omid,om.odor_name,fwm.id as fwmid,fwm.from_name,vmm.vendor_name,vmm.id as vmmid, manf.id as manufacturer_id,vm.material_unit_id,vm.manufacturer_id,vm.same_as_vendor_name,vm.manufacturer_item,vm.same_as_vendor_item,vm.fix_costBasis,vm.fix_costBasis_unit,mm.descr,vm.qc_material_or_not,vm.ing_per_txt1,vm.ing_per_txt2,image_or_pdf_file,file_type","where vm.id=$vendor_id","");

	$smarty->assign("material",$mate_total_info);
	//****************************************   Vendor AGAINST MATERIAL SECTION
		foreach($mate_total_info as $total_info)
		{
			$total=$total_info['mmid'];
			$smarty->assign("sel_active",$mt->select_result_set("$mt->VENDOR_MATERIALS as vms,$mt->VENDOR_MASTER as vm,$mt->MATERIAL_MASTER mm",""," where vms.material_master_id='$total' and vm.id=vms.vendor_id and mm.id=vms.material_master_id order by vm.vendor_name asc","vms.id as vmsid,vms.active_deactive_date as vmsdate,vms.active_deactive_state as vmsas,vms.vendor_id,vms.material_master_id,vm.vendor_name as vmname,mm.material_name"));
			$smarty->assign("vendor_material_id",$total_info['vmid']);
			$smarty->assign("mat_name",$total_info['material_name']);
		}
		$smarty->assign('costbasis',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by unitType","","*"));
		/***************************************************  END  *************/
	$smarty->assign("mat_v_id",$vendor_id);
	$smarty->assign("leadtime",$mt->select_result_set("$mt->LEAD_TIME_BASIS_MASTER","order by id","","*"));
	$smarty->assign("cost_basis",$mt->select_result_set("$mt->COSTBASIS_MASTER","order by id","","*"));
	
	$vendor_material_ids=$mt->select_single_rs("$mt->VENDOR_MATERIALS","*","where id=$vendor_id");
	$po_vendor=$vendor_material_ids["vendor_id"];
	$po_material=$vendor_material_ids["material_master_id"];
	
	$sql_po=$mt->select_result_set("purchase_order",""," where vendor_id='".$po_vendor."'","*");
	foreach($sql_po as $sql_po1)
	{
		
		$sql_po_count=$mt->select_num_rows("$mt->PO_MATERIALS_TEMP","","where po_id='".$sql_po1["id"]."' and material_id='".$po_material."'","*");
		if($sql_po_count > 0)
		{
			$smarty->assign("po_assigned","1");
			break;
		}
		
	}
	
	$smarty->assign("info_arr",$vendor_material_ids);
	$vendor_name=$mt->select_single_rs("$mt->VENDOR_MASTER","*","where id='".$_REQUEST['ven_id']."'");
	$smarty->assign("vendor_name",$vendor_name['vendor_name']);
	
	$vendor_name=$mt->select_single_rs("$mt->MATERIAL_MASTER","*","where id='".$vendor_material_ids['material_master_id']."'");

	$smarty->assign("material_name",$vendor_name['material_name']);
	
	$smarty->assign("all_id_pricing",$mt->select_result_set("$mt->VENDORE_PRICING_MASTER AS vpm left join $mt->LEAD_TIME_BASIS_MASTER as lem on vpm.lead_time_basis=lem.id left join $mt->COSTBASIS_MASTER as cost on cost.id=vpm.cost_basis
	","","where vpm.vendor_material_id=$vendor_id","lem.id as lemid,cost.id as costid,vpm.min_qty as vmmq,vpm.max_qty as vmm,vpm.lead_time as vml,vpm.cost as vmcost,cost.name costname,lem.name as lemname,vpm.price_from as vpmf,vpm.price_to as vpmt,vpm.unit_amount,vpm.min_unit,vpm.max_unit" ));
	$smarty->assign('formwhen',$mt->select_result_set("$mt->FORM_WHEN_RECEIVED_MASTER","order by from_name","","*"));
	$smarty->assign('material_costBasis_unit',$mt->select_result_set("$mt->MATERIAL_MASTER mm,$mt->COSTBASIS_MASTER cm","","where mm.material_unit=cm.unitType","mm.id as mmid,cm.id as cmid,cm.name,cm.unitType,cm.idMeasurement"));
	$smarty->assign("states",array(array('name'=>'ACTIVE','id'=>'ACTIVE'),array('name'=>'INACTIVE','id'=>'INACTIVE'),array('name'=>'DIETARY','id'=>'DIETARY')));
	
	/*******  for pricing    ****/
	
	$vendor_id=$_REQUEST['mat_v_id'];
	

	$smarty->assign("mat_v_id",$vendor_id);
	$smarty->assign("leadtime",$mt->select_result_set("$mt->LEAD_TIME_BASIS_MASTER","order by id","","*"));
	$smarty->assign("cost_basis",$mt->select_result_set("$mt->COSTBASIS_MASTER","order by id","","*"));
	
	$vendor_material_ids=$mt->select_single_rs("$mt->VENDOR_MATERIALS","*","where id=$vendor_id");
	$smarty->assign("info_arr",$vendor_material_ids);
	$vendor_name=$mt->select_single_rs("$mt->VENDOR_MASTER","*","where id='".$_REQUEST['ven_id']."'");
	$smarty->assign("vendor_name",$vendor_name['vendor_name']);
	
	$vendor_name=$mt->select_single_rs("$mt->MATERIAL_MASTER","*","where id='".$vendor_material_ids['material_master_id']."'");
	
	
	$smarty->assign("material_name",$vendor_name['material_name']);
	
	$smarty->assign("all_id_pricing",$mt->select_result_set("$mt->VENDORE_PRICING_MASTER AS vpm left join $mt->LEAD_TIME_BASIS_MASTER as lem on vpm.lead_time_basis=lem.id left join $mt->COSTBASIS_MASTER as cost on cost.id=vpm.cost_basis
	","","where vpm.vendor_material_id=$vendor_id","lem.id as lemid,cost.id as costid,vpm.min_qty as vmmq,vpm.max_qty as vmm,vpm.lead_time as vml,vpm.cost as vmcost,cost.name costname,lem.name as lemname,vpm.price_from as vpmf,vpm.price_to as vpmt,vpm.unit_amount,vpm.min_unit,vpm.max_unit" ));
	/**********  end of pricing   *****/
	
	$smarty->assign('pricing',$mt->getPricing());
	$smarty->assign("title",($_REQUEST['screen']=="print") ? "Print Materials Supplier Info":"Edit Materials Supplier Info");
	$smarty->assign("main",($_REQUEST['screen']=="print") ? "newmaterialsupplierprint" : "newmaterialsupplier");
	$smarty->display("home.tpl");
}
elseif($_POST['mode']=="add")
{
	
	$last_id=$mt->material_suplier_new();
	$count=0;
	if($last_id=="err0")
	{
		$err=0;
		$count=1;
	}
	if($last_id=="err2")
	{
		$err=2;
		$count=1;
	}
	if($count==0)
	{
		$gn->add_notes($last_id);
		$sql=$mt->select_single_rs("$mt->VENDOR_MATERIALS","*"," where id='".$last_id."'");
		$mat_id=$sql['material_master_id'];
	
		header("location: new_material_supplier.php?mat_v_id=".$last_id."&mat_id=".$mat_id."&ven_id=".$_REQUEST['vendor_id']."&err=3&&page_action=".$_REQUEST['page_action']."&color=".$_REQUEST['color']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']);
	}
	elseif($count==1)
	{
		
		header("location: new_material_supplier.php?mat_id=".$mat_id."&vendor_id=".$_REQUEST['vendor_id']."&err=".$err."&&page_action=".$_REQUEST['page_action']."&color=".$_REQUEST['color']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']);
	}
	
}
else
{
	main();
}
function main()
{	
	global $smarty;
	global  $mt;
	global $material_ingredient;
	global $breadcrumb;
	
	if(isset($_REQUEST["err"]))
	{
		$smarty->assign("err_case",$mt->generate_error($_REQUEST["err"]));
		
	}
	
	
	$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."add Vendor material";

	$smarty->assign("bread",$breadcrumb1);
	

	$smarty->assign("test_type",$mt->select_result_set("$mt->TEST_TYPE_MASTER","order by name"));
	$smarty->assign("test_name",$mt->select_result_set("$mt->TEST_MASTER tm,$mt->TEST_TYPE_MASTER ttm","order by test_name"," where tm.test_type_id=ttm.id","ttm.id as ttmid,tm.test_name as ttmname,tm.id as tmid,tm.test_type_id as ttmtid"));
	
	$smarty->assign('material_ven',$mt->get_all_record());
	$smarty->assign('vendor',$mt->select_result_set("$mt->VENDOR_MASTER","order by vendor_name","","*"));
	
	$smarty->assign("indredient",$mt->select_result_set("$mt->INGREDIENT_MASTER","order by item asc","","*"));
	
	$smarty->assign('material',$mt->select_result_set("$mt->MATERIAL_MASTER","order by material_name asc","","*"));
	$smarty->assign("manufacturers",$mt->select_result_set("$mt->VENDOR_MASTER","order by id","where vndor_type='M'","*"));

	$smarty->assign('costbasis',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by unitType","","*"));
	
	$smarty->assign('shape',$mt->select_result_set("$mt->SHAPE_MASTER","order by shape_name","","*"));
	
	$smarty->assign('color',$mt->select_result_set("$mt->COLOR_MASTER","order by color_name","","*"));
	
	$smarty->assign('coating',$mt->select_result_set("$mt->COATING_MASTER","order by coating_name","","*"));
	
	$smarty->assign('flavor',$mt->select_result_set("$mt->FLAVOR_MASTER","order by flavor_name","","*"));
	
	$smarty->assign('general_spec',$mt->select_result_set("general_test_spec","order by name","","*"));
	
	$smarty->assign('odor',$mt->select_result_set("$mt->ODOR_MASTER","order by odor_name","","*"));
	
	$smarty->assign('formwhen',$mt->select_result_set("$mt->FORM_WHEN_RECEIVED_MASTER","order by from_name","","*"));
	
	$smarty->assign('leadtime',$mt->select_result_set("$mt->LEAD_TIME_BASIS_MASTER","order by name","","*"));//  Get Lead Time Basis
	
	
	$smarty->assign('material_costBasis_unit',$mt->select_result_set("$mt->MATERIAL_MASTER mm,$mt->COSTBASIS_MASTER cm","","where mm.material_unit=cm.unitType","mm.id as mmid,cm.id as cmid,cm.name,cm.unitType,cm.idMeasurement"));
	
	$smarty->assign("states",array(array('name'=>'ACTIVE','id'=>'ACTIVE'),array('name'=>'INACTIVE','id'=>'INACTIVE'),array('name'=>'DIETARY','id'=>'DIETARY')));
	$smarty->assign('pricing',$mt->getPricing());
	$smarty->assign("title","Add New Materials Supplier");
	$smarty->assign("main","newmaterialsupplier");
	
	$smarty->display("home.tpl");
}
	echo  ob_get_clean();	
?>
