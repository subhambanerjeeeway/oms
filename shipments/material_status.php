<?php
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/shipments.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$sp=new shipment();
main();

function main()
{	
	global $smarty;
	global  $sp;
	
	$sql="";
	if(!empty($_GET["material_id"]))
	{
		$search_material_id=$sp->escapeSingleQuatation($_GET["material_id"]);
		$sql .=" and mm.id='".$search_material_id."'";
	}
	
	$mu=$sp->select_result_set("$sp->PO_DELIVERY_RECEIVER AS pdr,$sp->PURCHASE_ORDER AS po, $sp->DELIVERY_RECEIVER AS dr ,$sp->MATERIAL_RECEIVE as mr, $sp->PO_MATERIALS AS pm, $sp->MATERIAL_MASTER AS mm,$sp->VENDOR_MASTER vm,$sp->COSTBASIS_MASTER cbm ","order by pdr.id desc"," where pdr.id  = dr.id
		AND pm.po_id = pdr.po_id
		AND pdr.id=mr.delivery_receiver_id 
		AND pdr.po_id  = po.id
		AND pm.material_id = mm.id
		AND cbm.id=pm.cost_basis_id
		AND vm.id=po.vendor_id
		AND pdr.material_receive='Y'
		AND mm.id = dr.material_id 
		AND mm.is_service_charges = 'N' ".$sql,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,mr.material_code,po.vendor_id,po.order_date,vm.vendor_name,pm.qty_ordered,cbm.unitType,cbm.name,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty,mr.specific_gravity");
	
	
	for($i=0;$i<count($mu);$i++)
	{
		
		// Fetching the Planned Qty
	 $planned_qty_detail = $sp->select_single_rs("plan_batch_material_info pbmi, plan_batch_basic_info pbbi","sum(pbmi.inventory_qty) as planned_qty","WHERE pbbi.id=pbmi.batch_id and pbbi.batch_status_id=1 and pbmi.mat_code='".$mu[$i]['material_code']."'");
	 
	 
	 if($mu[$i]['unitType']=="Weight" || $mu[$i]['unitType']=="Volume")
				{
					$convertedUnitId = 5;
					$convertedUnitType="Weight";
					$convertedUnit="kg";
					
				}
				else if($mu[$i]['unitType']=="Length")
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
				
				$mu[$i]['convertedUnitId']= $convertedUnitId;
				$mu[$i]['convertedUnit']= $convertedUnit;
				$mu[$i]['convertedUnitType']= $convertedUnitType;
								
				$mu[$i]['converted_planned_qty']=round($sp->getConversion($planned_qty_detail['planned_qty'],$convertedUnitType,$convertedUnit,$mu[$i]['unitType'],$mu[$i]['name'],$mu[$i]['specific_gravity']),3);
				
				$mu[$i]['converted_inventory_qty']=round($sp->getConversion($mu[$i]['inventory_qty'],$convertedUnitType,$convertedUnit,$mu[$i]['unitType'],$mu[$i]['name'],$mu[$i]['specific_gravity']),3);
				
	}
	
	//print_r($mu);
	//exit(0);
	
	$smarty->assign('material_usage',$mu);	
	/******************* For Assign Location*******************/
	$smarty->assign('material_code',$_REQUEST['material_code']);
	$smarty->assign("title","Material Status");
	/******************* For Re Assign Location*******************/
	$smarty->display("shipments/material_status.tpl");
}
echo  ob_get_clean();
?>

