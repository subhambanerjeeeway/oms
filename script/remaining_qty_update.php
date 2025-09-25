<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/material_ingredient.php";
include "../includes/class/general_test.php";

$gn=new general_notes();

$table_name="$gn->MATERIAL_RECEIVE as mr";
$field_name="mr.*";
$where="WHERE po_id<>0";
$matRecInfo=$gn->select_result_set($table_name,"order by mr.po_id,mr.material_master_id,mr.material_code",$where,$field_name);

$material_rec_array=array();

foreach($matRecInfo as $matRecInfoValue)
{
	$po_id=$matRecInfoValue['po_id'];
	$table_name1="$gn->MATERIAL_RECEIVE as mr,
		      $gn->PURCHASE_ORDER as po,
		      $gn->PO_STATUS as ps";

	$field_name1="mr.*,ps.name AS po_status";
	$where1="WHERE mr.po_id=po.id
		AND  po.po_status_id=ps.id
		AND po_id='".$matRecInfoValue['po_id']."'";

	$matRecInfo1=$gn->select_result_set($table_name1,"order by mr.id",$where1,$field_name1);

	$material_rec_array[$po_id]=$matRecInfo1;
}

$material_id=array();
$last_rec_id=array();

foreach($material_rec_array as $key => $material_rec_array_value)
{
	foreach($material_rec_array_value as $value)
	{
		if($value['po_status']=="Complete")
		{
			$fieldname_update=array("remaining_qty");
			$value_update=array("'0'");
			$where_update=" WHERE id='".$value['id']."'";
			$mod_val_update=$gn->modRec("$gn->MATERIAL_RECEIVE",$fieldname_update,$value_update,$where_update);
		}
		else
		{
			if(in_array($value['material_master_id'],$material_id))
			{
				$mat_id=$value['material_master_id'];
				$last_rec_id[$key][$mat_id]['id']=$value['id'];
				$last_rec_id[$key][$mat_id]['po_id']=$value['po_id'];
				$last_rec_id[$key][$mat_id]['material_master_id']=$value['material_master_id'];
			}
		}
		$material_id[]=$value['material_master_id'];
	}
	$material_id='';
}
foreach($last_rec_id as $key => $last_rec_id_value)
{
	foreach($last_rec_id_value as $value)
	{
		$fieldname_update=array("remaining_qty");
		$value_update=array("'0'");
		$where_update=" WHERE po_id='".$value['po_id']."'
				AND material_master_id='".$value['material_master_id']."'
				AND id <>'".$value['id']."'";
		$mod_val_update=$gn->modRec("$gn->MATERIAL_RECEIVE",$fieldname_update,$value_update,$where_update);
	}
}
?>