<?php
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$mt=new material_inventory_location();

$action = $_REQUEST['process'];
$smarty->assign("process",$action);


       $selected_inventory_room = $mt->select_result_set("$mt->INVENTORY_ROOM","","","DISTINCT room_name");

	$smarty->assign("selected_inventory_room",$selected_inventory_room);

	$selected_inventory_rack = $mt->select_result_set("$mt->INVENTORY_RACK","","","DISTINCT rack_name");

	$smarty->assign("selected_inventory_rack",$selected_inventory_rack);

	$selected_inventory_position = $mt->select_result_set("$mt->INVENTORY_ROW","","","DISTINCT row_name as position");

	$smarty->assign("selected_inventory_position",$selected_inventory_position);


if($action == 'Info')
{

	$mat_info=$mt->select_result_set("$mt->MATERIAL_RECEIVE as mr
left join $mt->PURCHASE_ORDER AS po ON mr.po_id=po.id
left join $mt->PO_DELIVERY_RECEIVER AS pdr ON pdr.id=mr.delivery_receiver_id
left join $mt->DELIVERY_RECEIVER AS dr ON dr.id=pdr.id
left join $mt->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $mt->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $mt->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $mt->PO_MATERIALS AS pom ON pom.po_id = po.id
left join $mt->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$mt->COSTBASIS_MASTER AS cbm","GROUP BY mr.material_code ORDER BY po.order_date desc","where vmm.vendor_id=mr.vendor_id AND ((cbm.id=pom.cost_basis_id and pom.material_id=mr.material_master_id) OR cbm.id=vmm.fix_costBasis_unit) AND mm.is_service_charges = 'N' AND mr.inventory_qty > 0 AND  mr.material_code='".$_REQUEST['material_code']."'","mm.id,mm.material_name,mr.material_code,mr.inventory_qty,mr.specific_gravity,cbm.unitType,cbm.name");

	$smarty->assign("mat_info",$mat_info[0]);

	$selected_inventory_cell = $mt->select_result_set("$mt->INVENTORY_CELL","","WHERE is_active=1 AND (material_code LIKE '%".$mat_info[0]['material_code']."' OR material_code LIKE '%,".$mat_info[0]['material_code'].",%') ORDER BY loc_id_num","*");

	$smarty->assign("selected_inventory_cell",$selected_inventory_cell);

	 // Fetching the Planned Qty
	 //$planned_qty_detail = $mt->select_single_rs("plan_batch_material_info pbmi, plan_batch_basic_info pbbi","sum(pbmi.used_qty) as planned_qty","WHERE pbbi.id=pbmi.batch_id and pbbi.batch_status_id=1 and pbmi.mat_code='".$_REQUEST['material_code']."'");

   // Fetching the Planned Qty's
   $planned_qty_details = $mt->select_result_set("plan_batch_material_info pbmi, plan_batch_basic_info pbbi","","WHERE pbbi.id=pbmi.batch_id and pbbi.batch_status_id=1 and pbmi.mat_code='".$_REQUEST['material_code']."'","pbmi.used_qty,pbmi.bom_unit_type,pbmi.bom_qty_per_item_unit");


	 if($mat_info[0]['unitType']=="Weight" || $mat_info[0]['unitType']=="Volume")
				{
					$convertedUnitId = 5;
					$convertedUnitType="Weight";
					$convertedUnit="kg";

				}
				else if($mat_info[0]['unitType']=="Length")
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

				$planned_qty_detail['convertedUnitId']= $convertedUnitId;
				$planned_qty_detail['convertedUnit']= $convertedUnit;
				$planned_qty_detail['convertedUnitType']= $convertedUnitType;

        $planned_qty_detail['converted_planned_qty']=0;
        for($j=0;$j<count($planned_qty_details);$j++)
				{
					//Converting Planned Qty Units to MRP Units
					$bomUnitName=$mt->getUnitName($planned_qty_details[$j]['bom_qty_per_item_unit']);
					$bomUnitType=$planned_qty_details[$j]['bom_unit_type'];
					$planned_qty_detail['converted_planned_qty'] += round($mt->getConversion($planned_qty_details[$j]['used_qty'],$convertedUnitType,$convertedUnit,$bomUnitType,$bomUnitName,$mat_info[0]['specific_gravity']),3);
				}

				$planned_qty_detail['converted_inventory_qty']=round($mt->getConversion($mat_info[0]['inventory_qty'],$convertedUnitType,$convertedUnit,$mat_info[0]['unitType'],$mat_info[0]['name'],$mat_info[0]['specific_gravity']),3);

				if($planned_qty_detail['converted_planned_qty'] > $planned_qty_detail['converted_inventory_qty']){
					$planned_qty_detail['deficit_qty'] = $planned_qty_detail['converted_planned_qty'] - $planned_qty_detail['converted_inventory_qty'];
				}

	 $smarty->assign("planned_qty_detail",$planned_qty_detail);

	$message="";
	$message.= (!$mat_info[0]) ? "Material Code ".$_REQUEST['material_code']." is not found.<br>" : "";

	if($message != "")
	{
	 $smarty->assign("message",$message);
	}


}
if($action == 'remove_mat')
{
    /**************Clear the location with same material code************/
	$prev_inventory_cell = $mt->select_result_set("$mt->INVENTORY_CELL","","WHERE is_active=1 AND id = '".$_REQUEST['cell_id']."' ORDER BY loc_id_num","*");

       $fields1[0]="qcid";
       $values1[0]="''";

       $fields1[1]="is_available";
       $values1[1]="'Y'";

       $field_name1="id";
       foreach($prev_inventory_cell as $cond_val1)
       {
	 $material_codes=explode(",",$cond_val1['material_code']);
	 $new_material_codes=array();
	 foreach($material_codes as $material_code)
	 {
	       if($material_code != $_REQUEST['material_code'])
	       {
	       $new_material_codes[]= $material_code;
	       }
	 }

	 $fields1[2]="material_code";
	 $values1[2]="'".implode(",",$new_material_codes)."'";
	 $mt->updateRec($mt->INVENTORY_CELL,$fields1,$values1,$cond_val1['id'],$field_name1);
       }
    /**************Clear the location with same material code************/
    header("location: new_inventory_location.php?material_code={$_REQUEST['material_code']}&process=Info");
}
if($action == 'Submit' || $action == 'Add')
{

	$mat_info=$mt->select_result_set("$mt->MATERIAL_MASTER AS mm, $mt->MATERIAL_RECEIVE as mr","","WHERE mm.id=mr.material_master_id  AND mr.material_code='".$_REQUEST['material_code']."'","mm.id,mm.material_name,mr.material_code");

	$smarty->assign("mat_info",$mat_info[0]);

	$selected_inventory_cell = $mt->select_result_set("$mt->INVENTORY_CELL","","WHERE is_active=1 AND material_code LIKE '%".$mat_info[0]['material_code']."%' ORDER BY loc_id_num","*");

	$smarty->assign("selected_inventory_cell",$selected_inventory_cell);






			$message=="";
			if($_REQUEST["search_loc"])
			{
				$search_loc=$_REQUEST["search_loc"];
				$search_loc=strtoupper($search_loc);
				$search_loc=substr($search_loc,0,strlen($search_loc)-1)."-".substr($search_loc,-1);
				$to_cel = $mt->select_single_rs("$mt->INVENTORY_CELL","*","WHERE is_active=1 AND loc_id_num='".$search_loc."' ORDER BY loc_id_num");
				$message.= (!$to_cel) ? "Inventory rack position ".$search_loc." is not found.<br/>" : "";
			}

			if($message=="")
			{

				if($to_cel)
				{
					/***********************Update the Column Table*****************/
					$cond_val=$to_cel['id'];

					$fields[0]="is_available";
					$values[0]="'Y'";


					$material_codes=explode(",",$to_cel['material_code']);
					$material_codes[]=$_REQUEST['material_code'];

					$material_codes = array_filter($material_codes, 'strlen' ); //removes all empty,null values

					$fields[1]="material_code";
					$values[1]="'".implode(",",$material_codes)."'";

					$fields[2]="qcid";
					$values[2]="'".$_REQUEST['qcid']."'";



					$field_name="id";
					$mt->updateRec($mt->INVENTORY_CELL,$fields,$values,$cond_val,$field_name);
				}

				if($action == 'Add')
				{
				header("location: new_inventory_location.php?material_code={$_REQUEST['material_code']}&process=Info&inventory_room=".$_REQUEST["inventory_room"]);
				}
				else
				{
				header("location: new_inventory_location.php");
				}
			}

	  $message .="<a href='../material/room_list.php' target='_blank'> Click here </a> to create a new location</a><br/>";
	  $smarty->assign("message",$message);
}

main();

function main()
{
	global $smarty;

	$smarty->assign("title","New Inventory Location ");
	$smarty->assign("main","new_inventory_location");
	$smarty->display("home.tpl");

}
echo  ob_get_clean();
?>
