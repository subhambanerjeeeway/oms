<?php
error_reporting(2039);
ob_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/purchase_order.php";


$db=new purchase_order();

if($_REQUEST['topic']=="complete_po")
{
	$status=0;
	$po_number=$_REQUEST['po_id'];
	
	$sql=$db->select_result_set("$db->PO_MATERIALS as pm,$db->MATERIAL_MASTER as mm",""," where pm.material_id=mm.id AND mm.is_service_charges='N' AND po_id = '".$po_number."'","*");

	foreach($sql as $rs)
	{
		$material_receive=$db->select_result_set("$db->MATERIAL_RECEIVE",""," where po_id = '".$po_number."' and material_master_id='".$rs["material_id"]."'","*");

		if(empty($material_receive))
		{
			$status="0";
			break;
		}
		else
		{
			foreach($material_receive as $mr)
			{
				
				if($mr["receive_status"]=="P")
				{
					$status="0";
					break;
				}
				else
				{
					$status=$_REQUEST['po_id'];
				}
				
			}
			
		}
		
	}
	// code for complete PO 
	if($status!="0")
	{
		$table="$db->PURCHASE_ORDER";
		$now = time();
		$where="where id='".trim($po_number)."'";
		$sql="update $table set po_status_id=7, po_complete_date = $now ".$where;
		$db->query($sql);

		/*********For Batch processing we need to zero all the remaining qty field****************/
		$materialReceive=$db->select_result_set("$db->MATERIAL_RECEIVE as mr",""," where mr.po_id= '".$po_number."'","*");

		foreach($materialReceive as $materialReceiveDetails)
		{
			$field_name=array("remaining_qty");
			$value=array("'0'");

			$where=" WHERE po_id='".$po_number."' 
					AND material_code='".$materialReceiveDetails['material_code']."'";
			$db->modRec("$db->MATERIAL_RECEIVE",$field_name,$value,$where);
		}
		/*********For Batch processing we need to zero all the remaining qty field****************/
	}
	echo $status;
	$str = ob_get_clean();
	echo $str."^5";	
}
?>