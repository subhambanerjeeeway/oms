<?php
       session_start();
	    include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/inventory.php";
		require_once "../includes/class/pagination/Paginated.php";
	    require_once "../includes/class/pagination/DoubleBarLayout.php";
		$inv=new inventory();
	    if($_POST['mode']=="search")
		{
		    
			$inv=new inventory($_POST['mode']);
			$porder=$inv->getBasicInfo($_POST['mode']);
			main($porder);
		}else{
			$porder=$inv->getBasicInfo();
			main($porder);
		}
		function main($porder)
		{
			global $smarty;
			global $inv;	
			//print_r($inv->select_result_set("$inv->CONSUMPTION_RATE"));	
			$smarty->assign("consumption_report",$inv->select_result_set("$inv->CONSUMPTION_RATE"));	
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
				        $row_per_page=10;
			}
			
			
			/*if(isset($_REQUEST['order_by']))	
			$porder=$po->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);*/
			
			$pagedResults = new Paginated($porder,$row_per_page, $page);
			$vendors=$pagedResults->getResult();
			
			$smarty->assign('results',$vendors);
			//important to set the strategy to be used before a call to fetchPagedNavigation
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			
			$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
			$smarty->assign("page",$_REQUEST['page']);

			$smarty->assign("title","Inventory");
			$smarty->assign("main","Inventory");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
		
?>
