<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/item.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";

        $breadcrumb = new breadcrumb;
		//echo (int)(1< 2);
		$itm=new item();
		
		if($_POST['mode']=="search")
		{
			$items=$itm->Search();
			$_SESSION['SEARCH_ARRAY']=$items;
			$_SESSION['mode_search']="search";
		}
		elseif($_GET['mode']=="all")
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$items=$itm->get_item_all_array();
		}
		elseif($_SESSION['mode_search']=="search")
		{
			$items=$_SESSION['SEARCH_ARRAY'];
			$_SESSION['mode_search']="search";
		}
		else
		{
			unset($_SESSION['SEARCH_ARRAY']);
			unset($_SESSION['mode_search']);
			$items=$itm->get_item_all_array();
		}
		
		main();
		
		function main()
		{
			global $smarty;
			global $itm;
			global $items;
			global $breadcrumb;
			
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Item list";
			if(isset($_REQUEST["err"]))
			{
				$smarty->assign("err_case",$itm->generate_error($_REQUEST["err"]));
				
			}
			$smarty->assign("bread",$breadcrumb1);
			
			$page = $_GET['page'];

			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
				if(!empty($_SESSION['row_per_page']))
			   			$row_per_page=$_SESSION['row_per_page'];
				else
				        $row_per_page=$itm->row_per_page;
			}
			
			$pagedResults = new Paginated($items,$row_per_page, $page);
			$items=$pagedResults->getResult();
			
			$smarty->assign('items',$items);
			
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			$smarty->assign("row_per_page",$row_per_page);
			$smarty->assign("page",$page);
			$smarty->assign("title","Items");
			$smarty->assign("main","Item");
			$smarty->display("home.tpl");
		}
		
		echo  ob_get_clean();
?>

