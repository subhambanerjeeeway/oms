<?php
session_start();

ini_set('memory_limit', '-1');

include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/phpmailer.php";
include "../includes/class/common_class_function.php";
include "../includes/class/shipments.php";
include "../includes/class/stock_adjustment.php";
include "../includes/class/pagination/Paginated.php";
include "../includes/class/pagination/DoubleBarLayout.php";

$sp=new shipment();
$_SESSION["mr_status"]="rep";
main();

function main()
{
	global $smarty;
	global $sp;

	$mode = $_POST["mode"];

	if($mode != "search" && isset($_POST['sel_search']))
	{
		$_SESSION['sel_search'] = $_POST['sel_search'];
	}

	if($_POST['sel_search']=="qc" || $_SESSION['sel_search'] == "qc")
	{
		$_SESSION['sel_search'] = "qc";
		$condition="mr.qc_status = 6 and mr.qc_material_or_not = 'Y'";
	}
	elseif($_POST['sel_search']=="non_qc" || $_SESSION['sel_search'] == "non_qc")
	{
		$_SESSION['sel_search'] = "non_qc";
		$condition="mr.qc_status = 6 and mr.qc_material_or_not = 'N'";
	}
	else
	{
		$_SESSION['sel_search'] = "";
		$condition="((mr.qc_status = 6 and mr.qc_material_or_not = 'Y') or (mr.qc_status = 6 and mr.qc_material_or_not = 'N'))";
	}
	
	if( $mode == "search")
	{	/*
		if(!empty($_POST['txtPO']))
		{
			$condition .= " and po.po_number = '".mysql_escape_string($_POST['txtPO'])."'";
		}
		if(!empty($_POST['vendor_idval']))
		{
			$condition .= " and vm.id = '".mysql_escape_string($_POST['vendor_idval'])."'";
		}
		*/
		if(!empty($_POST['material_idval']))
		{
			$condition .= " and mm.id = '".mysql_escape_string($_POST['material_idval'])."'";
		}
		if(!empty($_POST['search_material_id']))
		{
			$condition .= " and mm.id = '".mysql_escape_string($_POST['search_material_id'])."'";
		}
		if(!empty($_POST['material_code']))
		{
			if($_POST['material_code']=="WRMAT")
			{
				
				//$stockAdj = new stock_adjustment();
				
				//$recs=$sp->select_result_set("new_stock_final nsf, material_receive mr, material_master mm","","where nsf.MatCode=mr.material_code and mm.id=mr.material_master_id and nsf.ProductionQty > 0","nsf.*, mm.material_name,mr.vendor_id,mr.qty_accepted,mr.specific_gravity,mr.conversion_factor");
				//echo "<pre>";
				//for($i=0;$i<count($recs);$i++)
				//{
			//	$recs[$i]['InventoryQty']=round($sp->getConversion($recs[$i]['ProductionQty'],$recs[$i]['InventoryUnitType'],$recs[$i]['InventoryUnit'],$recs[$i]['ProductionUnitType'],$recs[$i]['ProductionUnit'],$recs[$i]['specific_gravity']),3);
			//	$mat_code = mysql_escape_string($recs[$i]['MatID']);
			//	$material_code = mysql_escape_string($recs[$i]['MatCode']);
			//	$mat_name = mysql_escape_string($recs[$i]['material_name']);
			//	$vendor_id = mysql_escape_string($recs[$i]['vendor_id']);
			//	$unit_type= mysql_escape_string($recs[$i]['InventoryUnit']);
			//	$qty_accepted = mysql_escape_string($recs[$i]['qty_accepted']);
			//	$qty_in_stk = mysql_escape_string('0');
			//	$new_qty_in_stk = mysql_escape_string($recs[$i]['InventoryQty']);
			//	$status = mysql_escape_string('A');
			//	$change = mysql_escape_string($recs[$i]['InventoryQty']);
			//	$comment = mysql_escape_string('Physical Inventory Dec 2016');
			//	$reason = mysql_escape_string('14');
			//	$batchcode = mysql_escape_string('');
			//	$reason_by = mysql_escape_string($_SESSION['myName']);
			//	
			//	$stockAdj->insertStockHistory($material_code, $mat_name,$vendor_id, $unit_type, $qty_in_stk, $new_qty_in_stk, $status, $change,$reason,$batchcode,$reason_by, $comment );
			//$stockAdj->updateMaterialReceive($material_code, $new_qty_in_stk);
			//		echo $material_code.' updated \n';
			
			//	$locs=explode(",",$recs[$i]['Location']);
				
			//	foreach($locs as $loc){
			//		
			//		$newloc=substr($loc, 0, -1)."-".substr($loc, -1, 1);
			//		
			//		$inventory_cell = $sp->select_result_set("$sp->INVENTORY_CELL","","WHERE is_active=1 AND loc_id_num='".$newloc."' ORDER BY loc_id_num","*");
			//		
			//		$material_codes=explode(",",$inventory_cell[0]['material_code']);
			//		$material_codes[]=$recs[$i]['MatCode'];
			//		
			//		$material_codes = array_filter($material_codes, 'strlen' ); //removes all empty,null values
			//		
			//		$fields[0]="is_available";
			//		$values[0]="'Y'";
			//		
			//		$fields[1]="material_code";
			//		$values[1]="'".implode(",",$material_codes)."'";
			//		
			//		//echo $fields[1]." : ".$values[1];
			//		//echo "<br/>";
			//		
			//		$sp->updateRec($sp->INVENTORY_CELL,$fields,$values,$inventory_cell[0]['id'],"id");		
			//		
			//	}
			//	
			//	
			//	
			//	}
			//	echo "operation finished";
			//	//print_r($recs);
			//	echo "</pre>";
			//	
			//exit(0);	
			}
			else
			$condition .= " and mr.material_code LIKE '".mysql_escape_string(trim($_POST['material_code']))."%'";
		}
	}
	
	if($mode=="search")
	{
		
		
		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->PURCHASE_ORDER AS po ON mr.po_id=po.id
left join $sp->PO_DELIVERY_RECEIVER AS pdr ON pdr.id=mr.delivery_receiver_id
left join $sp->DELIVERY_RECEIVER AS dr ON dr.id=pdr.id 
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = po.id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY po.order_date desc","where vmm.vendor_id=mr.vendor_id AND ((cbm.id=pom.cost_basis_id and pom.material_id=mr.material_master_id) OR cbm.id=vmm.fix_costBasis_unit) AND 
mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ".$condition,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,po.vendor_id,po.order_date,vm.vendor_name,mr.qty_ordered,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,qst.qc_status,mr.in_production_qty,mr.specific_gravity,mr.conversion_factor,cbm.*");
	
		/************************************Getting location info*************************/
		$porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				/*
				 if($porderInfoArray[$i]['mmid']=='6017'){
					print_r($porderInfoArray[$i]);
					echo $sp->getConversion($porderInfoArray[$i]['inventory_qty'],"Weight","kg",$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']);
				}
				*/
				$table_location="$sp->INVENTORY_CELL as inc";
				$field_location="inc.material_code,inc.qcid,inc.roomid,inc.rackid,inc.rowid,inc.is_available,inc.loc_id_num,inc.id as incid";
				$where_location=" where inc.material_code LIKE '%".$porderInfoArray[$i]['material_code']."' OR inc.material_code LIKE '%,".$porderInfoArray[$i]['material_code'].",%'";
				
				
		
				$porderInfoArray[$i]['location']=$sp->select_result_set($table_location,"",$where_location,$field_location);
			
				if($porderInfoArray[$i]['unitType']=="Weight" || $porderInfoArray[$i]['unitType']=="Volume")
				{
					$convertedUnitId = 5;
					$convertedUnitType="Weight";
					$convertedUnit="kg";
					
				}
				else if($porderInfoArray[$i]['unitType']=="Length")
				{
					$convertedUnitId = 13;
					$convertedUnitType="Length";
					$convertedUnit="mt";
				}
				else
				{
					$convertedUnitId = 21;
					$convertedUnitType="Unit";
					$convertedUnit="un";
				}
				
				$porderInfoArray[$i]['convertedUnitId']= $convertedUnitId;
				$porderInfoArray[$i]['convertedUnit']= $convertedUnit;
				$porderInfoArray[$i]['convertedUnitType']= $convertedUnitType;
								
				$porderInfoArray[$i]['qty_accepted']=round($sp->getConversion($porderInfoArray[$i]['qty_accepted'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				$porderInfoArray[$i]['inventory_qty']=round($sp->getConversion($porderInfoArray[$i]['inventory_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				$porderInfoArray[$i]['in_production_qty']=round($sp->getConversion($porderInfoArray[$i]['in_production_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				
			$porderInfoArray[$i]['net_inventory']=$porderInfoArray[$i]['inventory_qty']-$porderInfoArray[$i]['in_production_qty'];
				$porderInfoArray[$i]['net_inventory']=($porderInfoArray[$i]['net_inventory']<0) ? 0:$porderInfoArray[$i]['net_inventory'];
			}
		}
		$porder=$porderInfoArray;
		$_SESSION['SEARCH_ARRAY']=$porder;
		$_SESSION['mode_search']="search";
		
		if(in_array($_POST['material_code'],array("WRMAT","NONWRMAT"))){
			
			$stockAdj = new stock_adjustment();
			
			//echo "<pre>";
			//print_r($porder);
			//echo 'update started';
			foreach($porder as $matInf){
			// echo $matInf['mmid'].",".$matInf['material_code'].",";
			// echo $matInf['net_inventory'].",".$matInf['convertedUnit'].",";
			// echo $matInf['inventory_qty'].",".$matInf['name'].",";
			// $loc=array();
			// foreach($matInf['location'] as $location)
			//	$loc[]=$location['loc_id_num'];
			// echo implode("::",$loc);
			// echo "\n";
			
		//	$mat_code = mysql_escape_string($matInf['mmid']);
		//	$material_code = mysql_escape_string($matInf['material_code']);
		//	$mat_name = mysql_escape_string($matInf['mmname']);
		//	$vendor_id = "'".mysql_escape_string($matInf['vendor_id'])."'";
		//	$unit_type= mysql_escape_string($matInf['name']);
		//	$qty_accepted = mysql_escape_string($matInf['qty_accepted']);
		//	$qty_in_stk = mysql_escape_string($matInf['inventory_qty']);
		//	$new_qty_in_stk = mysql_escape_string('0');
		//	$status = mysql_escape_string('S');
		//	$change = mysql_escape_string($matInf['inventory_qty']);
		//	$comment = mysql_escape_string('Physical Inventory Dec 2016');
		//	$reason = mysql_escape_string('14');
		//	$batchcode = mysql_escape_string('');
		//	$reason_by = mysql_escape_string($_SESSION['myName']);
		//	
		//	$stockAdj->insertStockHistory($material_code, $mat_name,$vendor_id, $unit_type, $qty_in_stk, $new_qty_in_stk, $status, $change,$reason,$batchcode,$reason_by, $comment );
		//$stockAdj->updateMaterialReceive($material_code, $new_qty_in_stk);
		//	echo $material_code.'updated \n';
			}
			//echo 'update completed';
			echo "</pre>";
			exit(0);
		}
		
		
	
	}
	elseif($_GET['mode']=="all")
	{
//		unset($_SESSION['SEARCH_ARRAY']);
//		unset($_SESSION['mode_search']);
		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->PURCHASE_ORDER AS po ON mr.po_id=po.id
left join $sp->PO_DELIVERY_RECEIVER AS pdr ON pdr.id=mr.delivery_receiver_id
left join $sp->DELIVERY_RECEIVER AS dr ON dr.id=pdr.id 
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = po.id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY po.order_date desc","where vmm.vendor_id=mr.vendor_id AND ((cbm.id=pom.cost_basis_id and pom.material_id=mr.material_master_id) OR cbm.id=vmm.fix_costBasis_unit) AND mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ".$condition,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,po.vendor_id,po.order_date,vm.vendor_name,mr.qty_ordered,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,qst.qc_status,mr.in_production_qty,mr.specific_gravity,mr.conversion_factor,cbm.*");

		/************************************Getting location info*************************/
		$porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				$table_location="$sp->INVENTORY_CELL as inc";
				$field_location="inc.material_code,inc.qcid,inc.roomid,inc.rackid,inc.rowid,inc.is_available,inc.loc_id_num,inc.id as incid";
				$where_location=" where inc.material_code LIKE '%".$porderInfoArray[$i]['material_code']."' OR inc.material_code LIKE '%,".$porderInfoArray[$i]['material_code'].",%'";
		
				$porderInfoArray[$i]['location']=$sp->select_result_set($table_location,"",$where_location,$field_location);
				
				/*$sp->setCostUnits();
				
				if($porderInfoArray[$i]['unitType']=="Weight" || $porderInfoArray[$i]['unitType']=="Volume")
				{
					//$_POST['inventory_unit'] = 5;
					
					foreach($sp->units as $unit)
					{
					if(($porderInfoArray[$i]['unitType']=="Weight" || $porderInfoArray[$i]['unitType']=="Volume") && $unit["idMeasurement"]==1){
							$convertedUnitType=$unit["unitType"];
							$convertedUnit=$unit["name"];
						}
					}
					
					
				}
				else if($porderInfoArray[$i]['unitType']=="Length")
				{
					foreach($sp->units as $unit)
					{
						if($unit["unitType"]=="Length" && $unit["idMeasurement"]==1)
						{
							$convertedUnitType=$unit["unitType"];
							$convertedUnit=$unit["name"];
						}
					}
				}
				else
				{
					foreach($sp->units as $unit)
					{
						if($unit["idMeasurement"]==1)
						{
							$convertedUnitType=$unit["unitType"];
							$convertedUnit=$unit["name"];
						}
					}
				}*/
				
				if($porderInfoArray[$i]['unitType']=="Weight" || $porderInfoArray[$i]['unitType']=="Volume")
				{
					$convertedUnitId = 5;
					$convertedUnitType="Weight";
					$convertedUnit="kg";
					
				}
				else if($porderInfoArray[$i]['unitType']=="Length")
				{
					$convertedUnitId = 13;
					$convertedUnitType="Length";
					$convertedUnit="mt";
				}
				else
				{
					$convertedUnitId = 21;
					$convertedUnitType="Unit";
					$convertedUnit="un";
				}
				
				$porderInfoArray[$i]['convertedUnitId']= $convertedUnitId;
				$porderInfoArray[$i]['convertedUnit']= $convertedUnit;
				$porderInfoArray[$i]['convertedUnitType']= $convertedUnitType;
								
				$porderInfoArray[$i]['qty_accepted']=round($sp->getConversion($porderInfoArray[$i]['qty_accepted'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				$porderInfoArray[$i]['inventory_qty']=round($sp->getConversion($porderInfoArray[$i]['inventory_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				$porderInfoArray[$i]['in_production_qty']=round($sp->getConversion($porderInfoArray[$i]['in_production_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				
			$porderInfoArray[$i]['net_inventory']=$porderInfoArray[$i]['inventory_qty']-$porderInfoArray[$i]['in_production_qty'];
				$porderInfoArray[$i]['net_inventory']=($porderInfoArray[$i]['net_inventory']<0) ? 0:$porderInfoArray[$i]['net_inventory'];
			}
		}
		$porder=$porderInfoArray;

	}
	elseif($_SESSION['mode_search']=="search")
	{
			$porder=$_SESSION['SEARCH_ARRAY'];
			$_SESSION['mode_search']="search";
	}
	else
	{
		unset($_SESSION['SEARCH_ARRAY']);
		unset($_SESSION['mode_search']);
		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->PURCHASE_ORDER AS po ON mr.po_id=po.id
left join $sp->PO_DELIVERY_RECEIVER AS pdr ON pdr.id=mr.delivery_receiver_id
left join $sp->DELIVERY_RECEIVER AS dr ON dr.id=pdr.id 
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = po.id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY po.order_date desc","where vmm.vendor_id=mr.vendor_id AND ((cbm.id=pom.cost_basis_id and pom.material_id=mr.material_master_id) OR cbm.id=vmm.fix_costBasis_unit) AND 
mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ".$condition,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,po.vendor_id,po.order_date,vm.vendor_name,mr.qty_ordered,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,qst.qc_status,mr.in_production_qty,mr.specific_gravity,cbm.*");
	
		/************************************Getting location info*************************/
		$porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				$table_location="$sp->INVENTORY_CELL as inc";
				$field_location="inc.material_code,inc.qcid,inc.roomid,inc.rackid,inc.rowid,inc.is_available,inc.loc_id_num,inc.id as incid";
				$where_location=" where  inc.material_code LIKE '%".$porderInfoArray[$i]['material_code']."' OR inc.material_code LIKE '%,".$porderInfoArray[$i]['material_code'].",%'";
		
				$porderInfoArray[$i]['location']=$sp->select_result_set($table_location,"",$where_location,$field_location);
				
				if($porderInfoArray[$i]['unitType']=="Weight" || $porderInfoArray[$i]['unitType']=="Volume")
				{
					$convertedUnitId = 5;
					$convertedUnitType="Weight";
					$convertedUnit="kg";
					
				}
				else if($porderInfoArray[$i]['unitType']=="Length")
				{
					$convertedUnitId = 13;
					$convertedUnitType="Length";
					$convertedUnit="mt";
				}
				else
				{
					$convertedUnitId = 21;
					$convertedUnitType="Unit";
					$convertedUnit="un";
				}
				
				$porderInfoArray[$i]['convertedUnitId']= $convertedUnitId;
				$porderInfoArray[$i]['convertedUnit']= $convertedUnit;
				$porderInfoArray[$i]['convertedUnitType']= $convertedUnitType;
								
				$porderInfoArray[$i]['qty_accepted']=round($sp->getConversion($porderInfoArray[$i]['qty_accepted'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				$porderInfoArray[$i]['inventory_qty']=round($sp->getConversion($porderInfoArray[$i]['inventory_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				$porderInfoArray[$i]['in_production_qty']=round($sp->getConversion($porderInfoArray[$i]['in_production_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);
				
				
			$porderInfoArray[$i]['net_inventory']=$porderInfoArray[$i]['inventory_qty']-$porderInfoArray[$i]['in_production_qty'];
				$porderInfoArray[$i]['net_inventory']=($porderInfoArray[$i]['net_inventory']<0) ? 0:$porderInfoArray[$i]['net_inventory'];
			}
		}
		$porder=$porderInfoArray;
	}

	//*********************************************   INSTRUCTION FOR PAGINATION    
	//constructor takes three parameters
	//1. array to be paged
	//2. number of results per page (optional parameter. Default is 10)
	//3. the current page (optional parameter. Default  is 1)
	//************************************************    END OF INSTRUCTION *********

	$page = $_GET['page'];
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page=$_REQUEST['row_per_page'];
	}
	else
	{
		if(!empty($_SESSION['row_per_page']))
			$row_per_page=$_SESSION['row_per_page'];
		else
			$row_per_page=$sp->row_per_page;
	}
	
	if(isset($_REQUEST['order_by']))
	{
		$porder=$sp->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);
	}
	
	$pagedResults = new Paginated($porder,$row_per_page, $page);
	$shipments=$pagedResults->getResult();
	$shipments_new=array();

	if(!empty($shipments))
	{
		$smarty->assign("action",$sction);
		$smarty->assign('shipments',$shipments);
		$pagedResults->setLayout(new DoubleBarLayout());
		$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
		$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
		$smarty->assign("page",$_REQUEST['page']);
	}
	else
	{
		$smarty->assign("no_record","No Record Found");
	}

	if($_POST['sel_search']=="Good" || $_POST['sel_search']=="Damaged" || $_POST['sel_search']=="Received" || $_POST['sel_search']=="Pending" || $_REQUEST['sel_search']=="Good" || $_REQUEST['sel_search']=="Damaged" || $_REQUEST['sel_search']=="Pending" || $_REQUEST['sel_search']=="Received")
	{
		if(!empty($_POST['sel_search']))
		{
			$value=$_POST['sel_search'];
		}
		else
		{
			$value=$_REQUEST['sel_search'];
		}
		
		$smarty->assign("wich_button",$value);
	}
	else
	{
		$smarty->assign("wich_button","All");
	}

	$smarty->assign("ship_material_record_all",$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr"));
	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	$smarty->assign("action_mode",$_SESSION['received']);
	$smarty->assign("mr_status",$sp->select_result_set("$sp->MATERIAL_RECEIVE_STATUS_ID"));
	$smarty->assign("title","Production Stock");
	$smarty->assign("main","production_stock");
	$smarty->display("home.tpl");
	$_SESSION['received']="grukghu";
}
ob_end_flush();	
?>
