<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		include "../includes/class/general_test.php";
		$mt=new material();
		$gn=new general_notes();
		$breadcrumb = new breadcrumb;
		$gn->general_notes("detail_material.php");
		if($_POST['mode']=="add")
		{
		    $last_id=$mt->savematerial("add");
			$gn->add_notes($last_id);
			
			header("location: detail_material.php?page_action=material&err=3&color=A4&mat_id=".$last_id);
		}else{
			main();
		}
		
		function main()
		{	
			global $smarty;
			global  $mt;
			global $breadcrumb;
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."add material";
		
		    $smarty->assign("bread",$breadcrumb1);
			$smarty->assign('vendor',$mt->get_property("$mt->VENDOR_MASTER"));
			$smarty->assign('color',$mt->get_property("$mt->COLOR_MASTER"));
			$smarty->assign('shape',$mt->get_property("$mt->SHAPE_MASTER"));
			$smarty->assign('coating',$mt->get_property("$mt->COATING_MASTER"));
			$smarty->assign('flav',$mt->get_property("$mt->FLAVOR_MASTER"));
			$smarty->assign('odor',$mt->get_property("$mt->ODOR_MASTER"));
			$smarty->assign('when',$mt->get_property("$mt->FORM_WHEN_RECEIVED_MASTER"));
			$smarty->assign('category',$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id asc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
			
			$smarty->assign("parent_category",$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id desc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
			
			$smarty->assign('item',$mt->get_property("$mt->ITEM_MASTER"));
			$smarty->assign('mat_ref',$mt->select_result_set("$mt->REFERANCE_MASTER","order by name"));
			$smarty->assign('units',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by unitType"));
			$smarty->assign('units_types',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by name","where id > 0","distinct unitType"));
			
			
			
			$smarty->assign("title","Add New Material");
			$smarty->assign("main","newmaterial");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>
