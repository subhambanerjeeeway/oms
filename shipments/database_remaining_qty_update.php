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
$materialReceiveInfo=$gn->select_result_set($table_name,"order by mr.po_id,mr.material_master_id,mr.material_code",$where,$field_name);

$po_number=array();
$material_id=array();

for($i=0;$i<count($materialReceiveInfo);$i++)
{
	$table_name1="$gn->MATERIAL_RECEIVE as mr";
	$field_name1="mr.*";
	$where1="WHERE po_id='".$materialReceiveInfo[$i]['po_id']."'";
	$materialReceiveInfo1=$gn->select_result_set($table_name1,"order by mr.id",$where1,$field_name1);

	if(count($materialReceiveInfo1) >1)
	{
		if($materialReceiveInfo[$i-1]['po_id']!=$materialReceiveInfo[$i]['po_id'])
		{
			$material_id='';
		}

		if(in_array($materialReceiveInfo[$i]['po_id'],$po_number) && in_array($materialReceiveInfo[$i]['material_master_id'],$material_id))
		{
			$remaining_qty1=$remaining_qty1-$materialReceiveInfo[$i]['qty_accepted'];

			if($remaining_qty1<0)
			$remaining_qty1=0;
		}
		else
		{
			$remaining_qty1=$materialReceiveInfo[$i]['qty_ordered']-$materialReceiveInfo[$i]['qty_accepted'];

			if($remaining_qty1<0)
			$remaining_qty1=0;
		}

		$po_number[$i]=$materialReceiveInfo[$i]['po_id'];
		$material_id[$i]=$materialReceiveInfo[$i]['material_master_id'];

		$fieldname_update=array("remaining_qty");
		$value_update=array("'".$remaining_qty1."'");
		$where_update=" WHERE id='".$materialReceiveInfo[$i]['id']."'";
		//$mod_val_update=$gn->modRec("$gn->MATERIAL_RECEIVE",$fieldname_update,$value_update,$where_update);

		echo $materialReceiveInfo[$i]['material_code']."=>".$remaining_qty1."<br>";
	}
	else
	{
		
		if($materialReceiveInfo[$i]['qty_ordered']>$materialReceiveInfo[$i]['qty_accepted'])
		{
			$remaining_qty2=$materialReceiveInfo[$i]['qty_ordered']-$materialReceiveInfo[$i]['qty_accepted'];
		}
		else
		{
			$remaining_qty2=0;
		}

		$fieldname_update=array("remaining_qty");
		$value_update=array("'".$remaining_qty2."'");
		$where_update=" WHERE id='".$materialReceiveInfo[$i]['id']."'";
		//$mod_val_update=$gn->modRec("$gn->MATERIAL_RECEIVE",$fieldname_update,$value_update,$where_update);

		echo $materialReceiveInfo[$i]['material_code']."=>".$remaining_qty2."<br>";
	}
}
?>

