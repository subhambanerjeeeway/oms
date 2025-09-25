<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/ingredient.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		// echo (int)(1< 2);
		$ingrd=new ingredient();
		
		if($_POST['mode']=="search")
		{
			$ingredients=$ingrd->Search();
			$_SESSION['SEARCH_ARRAY']=$ingredients;
			$_SESSION['mode_search']="search";
		}
		elseif($_GET['mode']=="all")
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$ingredients=$ingrd->get_ingredient_all_array();
		}
		elseif($_SESSION['mode_search']=="search"){
			$ingredients=$_SESSION['SEARCH_ARRAY'];
			$_SESSION['mode_search']="search";
		}
		else
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$ingredients=$ingrd->get_ingredient_all_array();
		}
		
		main();
		
		function main()
		{
			//print_r($ingredients);die();
			global $smarty;
			global $ingrd;
			global $ingredients;

			if(!empty($_REQUEST['page']))
			$page = $_REQUEST['page'];
			else
			$page = 1;

			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}
			elseif(!empty($_SESSION['row_per_page']))
			{
			    $row_per_page=$_SESSION['row_per_page'];
			}
			else
			{
			   $row_per_page=$ingrd->row_per_page;
			}
			if(isset($_REQUEST['order_by']))	$ingredients=$ingrd->sort_pagination_array($ingredients,$_REQUEST['order_by'],$_REQUEST['order']);
			$pagedResults = new Paginated($ingredients,$row_per_page, $page);
			$ingredients=$pagedResults->getResult();
			
			$smarty->assign('ingredients',$ingredients);
			
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			$smarty->assign("row_per_page",$row_per_page);
			$smarty->assign("page",$page);
			$smarty->assign("title","Ingredients");
			$smarty->assign("main","ingredient");
			$smarty->display("home.tpl");
		}
		
		echo  ob_get_clean();
?>

