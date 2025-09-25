<?php
error_reporting(2039);
    session_start();
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/vendor.php";    
	require_once "../includes/class/pagination/Paginated.php";
	require_once "../includes/class/pagination/DoubleBarLayout.php";
    $breadcrumb = new breadcrumb;
	$vendor=new vendor();

	if(!empty($_REQUEST["id"]) && $_POST['mode']!="search")
	{
		if($_SESSION['ingr_Search']){
			$vendors=$_SESSION['ingr_Search'];
			$_SESSION['mode']="sp_search";
			$action="search";
		}else{
			$vendors=$vendor->getallvendors();
			$action="all";
		}
	}elseif($_POST['mode']=="search")
	{
		   $vendors=$vendor->search_vendor() ;
		   $_SESSION['ingr_Search']=$vendors;
		   $_SESSION['mode']="search";
		   $action="search";
	}
	elseif($_GET['mode']=="all")
	{
		$vendors=$vendor->getallvendors();
		$action="all";
	}
	elseif($_SESSION['ingr_Search']){
		$vendors=$_SESSION['ingr_Search'];
		$action="search";
	}
	elseif($_GET['mode']=="search")
	{
		$vendors=$_SESSION['ingr_Search'];
		$action="search";
	}
	else
	{
		$vendors=$vendor->getallvendors();
		$action="all";
	}

	main($vendors,$action);



	function main($vendors,$action)
	{
		global $smarty;
		global $vendor;
		global $breadcrumb;
		$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Vendor list";
		if(isset($_REQUEST["err"]))
		{
			$smarty->assign("err_case",$vendor->generate_error($_REQUEST["err"]));
			
		}
		$smarty->assign("bread",$breadcrumb1);
		
		$smarty->assign("all_ven_materials",$vendor->select_result_set("$vendor->VENDOR_MATERIALS"));
		$smarty->assign("all_vendor",$vendors);
		$smarty->assign("all_material",$vendor->select_result_set("$vendor->MATERIAL_MASTER"," order by material_name"));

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
					$row_per_page=$vendor->row_per_page;
		}
		
			if(isset($_REQUEST['order_by']))	$vendors=$vendor->sort_pagination_array($vendors,$_REQUEST['order_by'],$_REQUEST['order']);
			$pagedResults = new Paginated($vendors,$row_per_page, $page);
			$vendors=$pagedResults->getResult();
			$smarty->assign('results',$vendors);
			//important to set the strategy to be used before a call to fetchPagedNavigation
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
		
			
		
			
			
		$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
		$smarty->assign("page",$_REQUEST['page']);
		$smarty->assign("title","Vendor");
		$smarty->assign("main","vendorpage");
		$smarty->display("home.tpl");
	}

?>


