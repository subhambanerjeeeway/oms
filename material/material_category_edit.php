<?php
        error_reporting(2039);
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		$breadcrumb = new breadcrumb;
		$mt=new material();
		
		if($_POST['mode']=="delete")
		{
			$sql="delete from ".$mt->MATERIAL_CATEGORY_MASTER." where id='".$_REQUEST['cat_id']."'";
			$mt->query($sql);
			header("location: material_category.php?page_action=admin&color=T1&sub_color=T11");
		}elseif($_POST['mode']=="editCat")
		{
			$mt->edit_category();
			
		}else{
			main();
		}
		
		function main()
		{	
			global $smarty;
			global  $mt;
			global $breadcrumb;
		if(isset($_REQUEST["err"]))
				{
					$smarty->assign("err_case",$mt->generate_error($_REQUEST["err"]));
					
				}
			
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."material Category Edit";
		
		    $smarty->assign("bread",$breadcrumb1);
			
			$cat_id=$_REQUEST['cat_id'];
			$sql_topic=$mt->select_result_set("material_category_master","","where id=$cat_id","*");
			
			$smarty->assign('category',$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id asc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
			$smarty->assign("parent_category",$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id desc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
			//$smarty->assign('pagination_search_link',$pagination_search_link);
			$smarty->assign("cat_id",$cat_id);
			$smarty->assign('material_category',$sql_topic);
			$smarty->assign("title","Materials category edit");
			$smarty->assign("main","materialCategoryEdit");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>

