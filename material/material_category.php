<?php
        error_reporting(2039);
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		$breadcrumb = new breadcrumb;
		$mt=new material();
		
		if($_POST['mode']=="add")
		{
		   
			$mt->add_category();
		}elseif($_POST['mode']=="add_sub")
		{
		   
			$mt->add_sub_category();
		}elseif($_POST['mode']=="search")
		{
		   
			$smarty->assign('material',$mt->search_material());
		    $smarty->assign("title","Materials");
			$smarty->assign("main","material");
			$smarty->display("home.tpl");
		}else{
			main();
		}
		
		function main()
		{	
			global $smarty;
			global  $mt;
			global $breadcrumb;
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."material category";
		
		    $smarty->assign("bread",$breadcrumb1);
			
			$sql_topic=$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.category_name asc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent");
			
			$page = $_GET['page'];
			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
				if(!empty($_SESSION['row_per_page']))
			   			$row_per_page=$_SESSION['row_per_page'];
				else
				        $row_per_page=20;
			}
			
			
			if(isset($_REQUEST['order_by']))	$sql_topic=$mt->sort_pagination_array($sql_topic,$_REQUEST['order_by'],$_REQUEST['order']);
			
			$pagedResults = new Paginated($sql_topic,$row_per_page, $page);
			$sql_topic1=$pagedResults->getResult();
			//$smarty->assign('pagination_search_link',$pagination_search_link);
			$smarty->assign('material_category',$sql_topic1);
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			//$sql_parent=$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER","order by parent_id asc","where category_for='m'","*");
			
			$smarty->assign('category',$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id asc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
			$smarty->assign("parent_category",$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm left join $mt->MATERIAL_CATEGORY_MASTER mm on mm.id=mcm.parent_id","order by mcm.parent_id desc","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mm.category_name as sub_name,mcm.descr,mcm.category_type,mm.id as patid,mm.parent_id as root_parent"));
			
			
			$smarty->assign("title","Materials category");
			$smarty->assign("main","materialCategory");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>

