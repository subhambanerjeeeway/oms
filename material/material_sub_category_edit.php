<?php
        error_reporting(2039);
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		
		$mt=new material();
		
		if($_POST['mode']=="delete")
		{
			$sql="delete from ".$mt->MATERIAL_CATEGORY_MASTER." where id='".$_REQUEST['cat_id']."'";
			$mt->query($sql);
			header("location: material_category.php?page_action=admin&color=T1&sub_color=T11");
		}elseif($_POST['mode']=="editCat")
		{
			$mt->edit_sub_category();
		}else{
			main();
		}
		
		function main()
		{	
			global $smarty;
			global  $mt;
			$cat_id=$_REQUEST['cat_id'];
			$sql_topic=$mt->select_result_set("material_category_master","","where id=$cat_id","*");
			//$smarty->assign('pagination_search_link',$pagination_search_link);
			$smarty->assign("cat_id",$cat_id);
			$smarty->assign('material_category',$sql_topic);
			$smarty->assign("title","Materials category edit");
			$sql_parent=$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER","order by category_name asc","where category_for='m' and parent_id = '0'","*");
			$smarty->assign("parent_category",$sql_parent);
			$smarty->assign("main","materialCategoryEdit_sub");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>

