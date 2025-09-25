<?php
       session_start();
	    include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/shipments.php";
		include "../includes/class/pagination/Paginated.php";
	    include "../includes/class/pagination/DoubleBarLayout.php";
		$sp=new shipment();
		
		$_SESSION["mr_status"]="rep";
			main();

		function main()
		{
			global $smarty;
			global $sp;

			
			$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr left join $sp->PURCHASE_ORDER as po on mr.po_id=po.id ,$sp->PO_DELIVERY_RECEIVER AS pdr, $sp->DELIVERY_RECEIVER AS dr , $sp->MATERIAL_MASTER AS mm,$sp->VENDOR_MASTER AS vm, $sp->QC_BASIC_INFO AS qbm, $sp->QC_STATUS AS qst","","where mr.material_master_id=mm.id 
			AND mr.qc_material_or_not = 'Y' 
			and pdr.id  = dr.id
			and qbm.material_code=mr.material_code
			AND pdr.id=mr.delivery_receiver_id 
			and qbm.qc_status = qst.id
			AND vm.id=mr.vendor_id
			and ((qbm.qc_status = 4) or (qbm.qc_status = 3) or (qbm.qc_status = 5) or (qbm.qc_status = 7))","distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,mr.material_code,po.vendor_id,po.order_date,vm.vendor_name,mr.qty_ordered,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,qst.qc_status");
			//print_r($received_material);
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
				        $row_per_page=$sp->row_per_page;
			}
			
			$pagedResults = new Paginated($porder,$row_per_page, $page);
			$shipments=$pagedResults->getResult();
			//echo "<pre>";
			//print_r($shipments);
			$shipments_new=array();
			if(!empty($shipments))
			{
			
				$smarty->assign("action",$sction);
				
				$smarty->assign('shipments',$shipments);
			
				$pagedResults->setLayout(new DoubleBarLayout());
				$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			
				$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
				$smarty->assign("page",$_REQUEST['page']);
			}else{
					$smarty->assign("no_record","No Record Found");
			}
			if($_POST['sel_search']=="Good" || $_POST['sel_search']=="Damaged" || $_POST['sel_search']=="Received" || $_POST['sel_search']=="Pending" || $_REQUEST['sel_search']=="Good" || $_REQUEST['sel_search']=="Damaged" || $_REQUEST['sel_search']=="Pending" || $_REQUEST['sel_search']=="Received")
			{
			 	if(!empty($_POST['sel_search']))
				{
				    $value=$_POST['sel_search'];
				}else{
				    $value=$_REQUEST['sel_search'];
				}
				
				$smarty->assign("wich_button",$value);
			}else{
				
				$smarty->assign("wich_button","All");
			}
			$smarty->assign("ship_material_record_all",$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr"));
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			$smarty->assign("action_mode",$_SESSION['received']);
			$smarty->assign("mr_status",$sp->select_result_set("$sp->MATERIAL_RECEIVE_STATUS_ID"));
			$smarty->assign("title","Material quality check");
			$smarty->assign("main","received_material");
			$smarty->display("home.tpl");
			$_SESSION['received']="grukghu";
		}
		ob_end_flush();
		
?>
