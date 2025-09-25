<?php
        	include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		require_once "../includes/class/pagination/Paginated.php";
	    	require_once "../includes/class/pagination/DoubleBarLayout.php";

		$po=new purchase_order();
		
		
		if($_POST['mode']=="search" || $_REQUEST['action']=="search")
		{
		 
			//print_r($_POST);
			$porder=$po->select_result_set("$po->PO_DELIVERY_RECEIVER pdr,$po->PURCHASE_ORDER po,$po->PO_MATERIALS pm","order by pdr.id desc","where pdr.po_id=po.id and po.po_number='".$_POST['txtPO']."' and pdr.free_delivery='1' and pm.po_id=pdr.po_id group by pdr.id","pdr.id as pdrid,po.id as poid,po.po_number,pdr.receive_date");
			$smarty->assign("po_number",$_POST['btnSearch']);
			$_SESSION['mode_in_session']="search_dr";
			$_SESSION['ingr_Search']=$porder;
			main($porder);
		}elseif($_REQUEST['mode']=="all"){
			$_SESSION['ingr_Search']="";
			$_SESSION['mode_in_session']="";
			$porder=$po->select_result_set("$po->PO_DELIVERY_RECEIVER pdr","order by pdr.id desc","where pdr.po_id=po.id and pdr.free_delivery='1' and pm.po_id=pdr.po_id group by pdr.id","pdr.id as pdrid,po.id as poid,po.po_number,pdr.receive_date,pm.id as pmid");
			main($porder);
		}elseif($_REQUEST['mode']=="search" || $_SESSION['mode_in_session']=="search_dr"){
			main($_SESSION['ingr_Search']);
		}else{
			$porder=$po->select_result_set("$po->PO_DELIVERY_RECEIVER pdr,$po->DELIVERY_RECEIVER dr,$po->MATERIAL_MASTER mm,$po->VENDOR_MASTER vm","order by pdr.id desc","where pdr.free_delivery='1' and dr.id=pdr.id and dr.material_id=mm.id and pdr.vendor_id=vm.id","pdr.id as pdrid,pdr.receive_date,mm.id as mmid,mm.material_name,vm.vendor_name");
			$_SESSION['ingr_Search']="";
			$_SESSION['mode_in_session']="";
			main($porder);
		}
		
		function main($porder)
		{	
			global $smarty;
			global  $po;
			
			
			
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
				        $row_per_page=$po->row_per_page;
			}
			
			if(isset($_REQUEST['order_by']))	$porder=$po->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);
			
			$pagedResults = new Paginated($porder,$row_per_page, $page);
			$vendors=$pagedResults->getResult();
			$smarty->assign('results',$vendors);
			
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			$sql_qty_ordered=$po->select_result_set("$po->PO_MATERIALS pm","","group by pm.po_id","sum(pm.qty_ordered) as sum_order,pm.po_id");
			$smarty->assign("po_qty_order",$sql_qty_ordered);
			$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
			$smarty->assign("page",$_REQUEST['page']);
			$smarty->assign("free_delivery","1");
			
			$smarty->assign("title","Delivered free materials");
			$smarty->assign("main","receiveReport");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>

