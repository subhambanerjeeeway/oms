<?php
        error_reporting(2039);
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		
		$mt=new material();
		
		if($_POST['mode']=="add")
		{
		   
			$mt->add_sub_category_item();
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
			
			$sql_topic=$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER t1,$mt->MATERIAL_CATEGORY_MASTER t2","order by category_name asc","where t1.category_for='i' and t1.parent_id > '0' and t1.parent_id=t2.id ","t1.*,t2.category_name t2name");
			$sql_parent=$mt->select_result_set("$mt->MATERIAL_CATEGORY_MASTER","order by category_name asc","where category_for='i' and parent_id = '0'","*");
			$page = $_GET['page'];
			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
				if(!empty($_SESSION['row_per_page']))
			   			$row_per_page=$_SESSION['row_per_page'];
				else
				        $row_per_page=10;
			}
			
			
			if(isset($_REQUEST['order_by']))	$sql_topic=$mt->sort_pagination_array($sql_topic,$_REQUEST['order_by'],$_REQUEST['order']);
			
			$pagedResults = new Paginated($sql_topic,$row_per_page, $page);
			$sql_topic1=$pagedResults->getResult();
			//$smarty->assign('pagination_search_link',$pagination_search_link);
			$smarty->assign('material_category',$sql_topic1);
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			$smarty->assign("parent_category",$sql_parent);
			$smarty->assign("title","Sub items category");
			$smarty->assign("main","SitemCategory");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>

