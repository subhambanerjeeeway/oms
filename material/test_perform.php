<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/test.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		$itm=new test();
		
		if($_POST['mode']=="search")
		{
			$test_types=$itm->Search();
			$_SESSION['SEARCH_ARRAY']=$test_types;
			$_SESSION['mode_search']="search";
		}
		elseif($_GET['mode']=="all")
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$test_types=$itm->get_all_test_array();
		}
		elseif($_SESSION['mode_search']=="search")
		{
			$test_types=$_SESSION['SEARCH_ARRAY'];
			$_SESSION['mode_search']="search";
		}
		else
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$test_types=$itm->get_all_test_array();
		}
		
		main();
		
		function main()
		{
			global $smarty;
			global $itm;
			global $test_types;

			$page = $_GET['page'];
			
			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
				if(!empty($_SESSION['row_per_page']))
				{
			   		$row_per_page=$_SESSION['row_per_page'];
				}
				else{
					$row_per_page=$itm->row_per_page;
				}
			}
			
			
			$pagedResults = new Paginated($test_types,$row_per_page, $page);
			$test_types=$pagedResults->getResult();
			
			$smarty->assign('test_types',$test_types);
			
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			$smarty->assign("row_per_page",$row_per_page);
			$smarty->assign("page",$page);
			$smarty->assign("title","Performed Tests");
			$smarty->assign("main","performtest");
			$smarty->display("home.tpl");
		}
		
		echo  ob_get_clean();
?>

