<?php
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
        $breadcrumb = new breadcrumb;
		$mt=new material();
		$mat_cat_arr = $mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER mcm","","where mcm.category_for='m' and mcm.id>0 ","mcm.id,mcm.parent_id,mcm.category_name as category_name,mcm.descr,mcm.category_type");
			
			$org_cat_arr = array();
			foreach($mat_cat_arr as $key=>$value){
				$org_cat_arr[$value['id']] =$value;
			}
			$mt->new_cat_arr = $mt->get_new_cat_array($org_cat_arr);
		
		if($_POST['mode']=="search")
		{
			//print_r($_POST);
			$material=$mt->search_material();
			$_SESSION['material_Search']=$material;
			$_SESSION['mode_search']="search";
		}elseif($_REQUEST['mode']=="all"){
		    unset($_SESSION['material_Search']);
		    unset($_SESSION['mode_search']);
		    $material = $mt->select_result_set("$mt->MATERIAL_MASTER mm left join $mt->MATERIAL_CATEGORY_MASTER mcm on mm.material_category_id=mcm.id where mm.id > 0","order by mm.material_name asc","","mm.id as mmid,mm.strength_unit,mm.material_name,mcm.id as mcmid,mcm.category_name,mm.descr,mm.mat_strength");
		
		}
		elseif($_SESSION['mode_search']=="search")
		{
			$material=$_SESSION['material_Search'];
			$_SESSION['mode_search']="search";
		}
		else{
		    unset($_SESSION['material_Search']);
		    unset($_SESSION['mode_search']);
		    $material = $mt->select_result_set("$mt->MATERIAL_MASTER mm left join $mt->MATERIAL_CATEGORY_MASTER mcm on mm.material_category_id=mcm.id where mm.id > 0","order by mm.material_name asc","","mm.id as mmid,mm.strength_unit,mm.material_name,mcm.id as mcmid,mcm.category_name,mm.descr,mm.mat_strength");
			
		}
			
		main($material);
		function main($material)
		{	
			global $smarty;
			global  $mt;
			global $breadcrumb;
				$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."material list";
			
			    $smarty->assign("bread",$breadcrumb1);
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			$page = $_GET['page'];
			//*********************************************   INSTRUCTION FOR PAGINATION    
			//constructor takes three parameters
			//1. array to be paged
			//2. number of results per page (optional parameter. Default is 10)
			//3. the current page (optional parameter. Default  is 1)
			//************************************************    END OF INSTRUCTION *********
			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
				if(!empty($_SESSION['row_per_page']))
			   			$row_per_page=$_SESSION['row_per_page'];
				else
				        $row_per_page=$mt->row_per_page;
			}
			
			if(isset($_REQUEST['order_by']))	$material=$mt->sort_pagination_array($material,$_REQUEST['order_by'],$_REQUEST['order']);
			
			$pagedResults = new Paginated($material,$row_per_page, $page);
			$materials=$pagedResults->getResult();
			
			$smarty->assign('material',$materials);
			//important to set the strategy to be used before a call to fetchPagedNavigation
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			
			$smarty->assign('units',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by name"));
			//print_r($mt->new_cat_arr);
			
			$smarty->assign("new_cat_chain",$mt->new_cat_arr);
			$smarty->assign("title","Materials");
			$smarty->assign("main","material");
			$smarty->display("home.tpl");
		}
		echo  ob_get_clean();
?>

