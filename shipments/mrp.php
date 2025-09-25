<?php
session_start();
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

	if( $mode == "search")
	{
	if(!empty($_POST['Item_number']) || !empty($_POST['Item_idval']))
	{
		$condition="";
		if(!empty($_POST['Item_number']))
		{
			$condition .= " and item.item_number = '".mysql_escape_string($_POST['Item_number'])."'";
		}
		if(!empty($_POST['Item_idval']))
		{
			$condition .= " and item.id = '".mysql_escape_string($_POST['Item_idval'])."'";
		}

		$materialIDArray = $sp->select_result_set("$sp->MATERIAL_MASTER mm,$sp->BOM bom, $sp->ITEM_MASTER item","","where mm.id = bom.material_master_id and bom.item_master_id = item.id ".$condition,"mm.id");

		$item_materials=array();
		foreach($materialIDArray as $material)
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
mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ((mr.qc_status = 6 and mr.qc_material_or_not = 'Y') or (mr.qc_status = 6 and mr.qc_material_or_not = 'N')) and mm.id = '".$material['id']."'","distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,po.vendor_id,po.order_date,vm.vendor_name,mr.qty_ordered,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,qst.qc_status,mr.in_production_qty,mr.specific_gravity,mr.conversion_factor,cbm.*");

		/************************************Getting location info*************************/
		if(empty($porder)){
			continue;
		}

		$porderInfoArray=$porder;
		//print_r($porder);
		if(is_array($porderInfoArray))
		{
			$mrpArray=array();
			for($i=0;$i<count($porderInfoArray);$i++)
			{

				// Fetching the Planned Qty's
				$planned_qty_details = $sp->select_result_set("plan_batch_material_info pbmi, plan_batch_basic_info pbbi","","WHERE pbbi.id=pbmi.batch_id and pbbi.batch_status_id=1 and pbmi.mat_code='".$porderInfoArray[$i]['material_code']."'","pbmi.used_qty,pbmi.bom_unit_type,pbmi.bom_qty_per_item_unit");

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

				$porderInfoArray[$i]['inventory_qty']=round($sp->getConversion($porderInfoArray[$i]['inventory_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);

				for($j=0;$j<count($planned_qty_details);$j++)
				{
					//Converting Planned Qty Units to MRP Units
					$bomUnitName=$sp->getUnitName($planned_qty_details[$j]['bom_qty_per_item_unit']);
					$bomUnitType=$planned_qty_details[$j]['bom_unit_type'];
					$porderInfoArray[$i]['planned_qty'] += round($sp->getConversion($planned_qty_details[$j]['used_qty'],$convertedUnitType,$convertedUnit,$bomUnitType,$bomUnitName,$porderInfoArray[$i]['specific_gravity']),3);
				}

				$porderInfoArray[$i]['available_to_use']=$porderInfoArray[$i]['inventory_qty'] - $porderInfoArray[$i]['planned_qty'];

				$mrpArray[0]['mmid'] = $porderInfoArray[$i]['mmid'];
				$mrpArray[0]['currentInventory'] += $porderInfoArray[$i]['inventory_qty'];
				$mrpArray[0]['totalPlanned'] += $porderInfoArray[$i]['planned_qty'];
				$mrpArray[0]['availableToUse'] = $mrpArray[0]['currentInventory'] - $mrpArray[0]['totalPlanned'];
				$mrpArray[0]['openPO'] = "";
				$mrpArray[0]['materialName'] = $porderInfoArray[$i]['mmname'];
				$mrpArray[0]['convertedUnitId']= $convertedUnitId;
				$mrpArray[0]['convertedUnit']= $convertedUnit;
				$mrpArray[0]['convertedUnitType']= $convertedUnitType;
				$mrpArray[0]['allinfo']= $porderInfoArray;
			}

		}

		$item_materials[]=$mrpArray;

		}

		if(!empty($item_materials))
		{
			$smarty->assign("action",$sction);
			$smarty->assign('item_shipments',$item_materials);
			$smarty->assign("page",$_REQUEST['page']);
		}
		else
		{
			$smarty->assign("no_record","No Record Found");
		}

	}
	else
	{
		$condition="";
		if(!empty($_POST['material_idval']))
		{
			$condition .= " and mm.id = '".mysql_escape_string($_POST['material_idval'])."'";
		}
		if(!empty($_POST['search_material_id']))
		{
			$condition .= " and mm.id = '".mysql_escape_string($_POST['search_material_id'])."'";
		}

		$porder=$sp->select_result_set("$sp->MATERIAL_RECEIVE as mr
left join $sp->PURCHASE_ORDER AS po ON mr.po_id=po.id
left join $sp->PO_DELIVERY_RECEIVER AS pdr ON pdr.id=mr.delivery_receiver_id
left join $sp->DELIVERY_RECEIVER AS dr ON dr.id=pdr.id
left join $sp->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $sp->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $sp->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $sp->PO_MATERIALS AS pom ON pom.po_id = po.id
left join $sp->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$sp->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY po.order_date desc","where vmm.vendor_id=mr.vendor_id AND ((cbm.id=pom.cost_basis_id and pom.material_id=mr.material_master_id) OR cbm.id=vmm.fix_costBasis_unit) AND
mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND ((mr.qc_status = 6 and mr.qc_material_or_not = 'Y') or (mr.qc_status = 6 and mr.qc_material_or_not = 'N'))".$condition,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,po.vendor_id,po.order_date,vm.vendor_name,mr.qty_ordered,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,qst.qc_status,mr.in_production_qty,mr.specific_gravity,mr.conversion_factor,cbm.*");

		/************************************Getting location info*************************/

		$porderInfoArray=$porder;
		if(is_array($porderInfoArray))
		{
			$mrpArray=array();
			for($i=0;$i<count($porderInfoArray);$i++)
			{
				// Fetching the Planned Qty's
				$planned_qty_details = $sp->select_result_set("plan_batch_material_info pbmi, plan_batch_basic_info pbbi","","WHERE pbbi.id=pbmi.batch_id and pbbi.batch_status_id=1 and pbmi.mat_code='".$porderInfoArray[$i]['material_code']."'","pbmi.used_qty,pbmi.bom_unit_type,pbmi.bom_qty_per_item_unit");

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

				$porderInfoArray[$i]['inventory_qty'] = round($sp->getConversion($porderInfoArray[$i]['inventory_qty'],$convertedUnitType,$convertedUnit,$porderInfoArray[$i]['unitType'],$porderInfoArray[$i]['name'],$porderInfoArray[$i]['specific_gravity']),3);

				for($j=0;$j<count($planned_qty_details);$j++)
				{
					//Converting Planned Qty Units to MRP Units
					$bomUnitName=$sp->getUnitName($planned_qty_details[$j]['bom_qty_per_item_unit']);
					$bomUnitType=$planned_qty_details[$j]['bom_unit_type'];
					$porderInfoArray[$i]['planned_qty'] += round($sp->getConversion($planned_qty_details[$j]['used_qty'],$convertedUnitType,$convertedUnit,$bomUnitType,$bomUnitName,$porderInfoArray[$i]['specific_gravity']),3);
				}

				$porderInfoArray[$i]['available_to_use'] += $porderInfoArray[$i]['inventory_qty'] - $porderInfoArray[$i]['planned_qty'];

				$mrpArray[0]['mmid'] = $porderInfoArray[$i]['mmid'];
				$mrpArray[0]['currentInventory'] += $porderInfoArray[$i]['inventory_qty'];
				$mrpArray[0]['totalPlanned'] += $porderInfoArray[$i]['planned_qty'];
				$mrpArray[0]['availableToUse'] = $mrpArray[0]['currentInventory'] - $mrpArray[0]['totalPlanned'];
				$mrpArray[0]['openPO'] = "";
				$mrpArray[0]['materialName'] = $porderInfoArray[$i]['mmname'];
				$mrpArray[0]['convertedUnitId']= $convertedUnitId;
				$mrpArray[0]['convertedUnit']= $convertedUnit;
				$mrpArray[0]['convertedUnitType']= $convertedUnitType;
				$mrpArray[0]['allinfo']= $porderInfoArray;

			}

		}
		//$porder=$porderInfoArray;
		//$_SESSION['SEARCH_ARRAY']=$porder;
		//$_SESSION['mode_search']="search";
		$shipments=$mrpArray;


		if(!empty($shipments))
		{
			$smarty->assign("action",$sction);
			$smarty->assign('shipments',$shipments);
			$smarty->assign("page",$_REQUEST['page']);
		}
		else
		{
			$smarty->assign("no_record","No Record Found");
		}

	}




	}



	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	$smarty->assign("action_mode",$_SESSION['received']);
	$smarty->assign("title","MRP");
	$smarty->assign("main","mrp");
	$smarty->display("home.tpl");
	$_SESSION['received']="grukghu";
}
ob_end_flush();
?>
