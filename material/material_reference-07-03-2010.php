<?php
        
		
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		$mt=new material();
		
		main();
		function main()
		{	
			global $smarty;
			global  $mt;
			
			$material=$mt->select_result_set("$mt->REFERANCE_MASTER","order by name");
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
			
			$smarty->assign("title","References");
			$smarty->assign("main","material_reference");
			$smarty->display("home.tpl");
		}
	echo  ob_get_clean();
?>

