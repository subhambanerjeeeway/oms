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
		
		$_SESSION['current_page']="material_supplier.php?blank=";
		
		/*if($_POST['mode']=="add")
		{
		    $mt->material_suplier_new();
			main();
		}elseif($_POST['mode']=="search"){
		    $material_ven=$mt->search_material_vendor();
			$_SESSION['ingr_Search']=$material_ven;
			$_SESSION['mode_search']="search";
			$_SESSION['mode_in_session']="search_mat_ven";
			
		}elseif($_REQUEST['mode']=="all"){
		    unset($_SESSION['ingr_Search']);
			unset($_SESSION['mode_in_session']);
			$material_ven=$mt->get_all_record();
		}/*elseif($_GET['mode']=="search" || $_SESSION['mode_in_session']=="search_mat_ven")
		{
			$material_ven=$_SESSION['ingr_Search'];
		}else{*/
		   
			$material_ven=$mt->get_all_record();
		//}
		//print_r($material_ven);
		main($material_ven);
/*  **********************************    START MAIN FUNCTION  ************************/		
function main($material_ven)
		{	
			global $smarty;
			global  $mt;
			global $breadcrumb;
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Vendor material list";
		
		    $smarty->assign("bread",$breadcrumb1);
					
			$smarty->assign('vendor',$mt->select_result_set("$mt->VENDOR_MASTER","order by vendor_name","","*"));
			
			$smarty->assign('material',$mt->select_result_set("$mt->MATERIAL_MASTER","order by id","","*"));
			
			$smarty->assign('costbasis',$mt->select_result_set("$mt->COSTBASIS_MASTER","order by id","","*"));
			
			$smarty->assign('shape',$mt->select_result_set("$mt->SHAPE_MASTER","order by id","","*"));
			
			$smarty->assign('color',$mt->select_result_set("$mt->COLOR_MASTER","order by id","","*"));
			
			$smarty->assign('coating',$mt->select_result_set("$mt->COATING_MASTER","order by id","","*"));
			
			$smarty->assign('flavor',$mt->select_result_set("$mt->FLAVOR_MASTER","order by id","","*"));
			
			$smarty->assign('odor',$mt->select_result_set("$mt->ODOR_MASTER","order by id","","*"));
			
			$smarty->assign('formwhen',$mt->select_result_set("$mt->FORM_WHEN_RECEIVED_MASTER","order by id","","*"));
			
			$smarty->assign('leadtime',$mt->select_result_set("$mt->LEAD_TIME_BASIS_MASTER","order by id","","*"));//  Get Lead Time Basis
			$smarty->assign('pricing',$mt->getPricing());
			
			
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
			
			if(isset($_REQUEST['order_by']))	$material_ven=$mt->sort_pagination_array($material_ven,$_REQUEST['order_by'],$_REQUEST['order']);
			
			$pagedResults = new Paginated($material_ven,$row_per_page, $page);
			$material_vendor=$pagedResults->getResult();
			$smarty->assign('material_ven',$material_vendor);
			//important to set the strategy to be used before a call to fetchPagedNavigation
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			
			$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
			$smarty->assign("page",$_REQUEST['page']);
			
			
			
			$smarty->assign("title","Materials Supplier details");
			$smarty->assign("main","materialsupplier");
			$smarty->display("home.tpl");
		}
		echo  ob_get_clean();
		
?>

