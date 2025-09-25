<?
	include "includes/auth.php";
	include "includes/libs.inc.php";
	include "includes/db_mysql.php";
	include "includes/class/common_class_function.php";
	include "includes/class/material.php";
	include "includes/class/general_test.php";

	$gn=new general_notes();

	$table_name="$gn->MATERIAL_RECEIVE as mr";
	$field_name="mr.material_code,mr.inventory_qty";
	$where=" where mr.inventory_qty='99999.99999'";
	$materialReceiveInfoNew=$gn->select_result_set($table_name,"",$where,$field_name);


	for($i=0;$i<count($materialReceiveInfoNew);$i++)
	{
		$materialReceiveInfoOld=$gn->select_single_rs("material_receive_19_05_11 as mr","mr.material_code,mr.inventory_qty"," WHERE mr.material_code='".$materialReceiveInfoNew[$i]['material_code']."'");

		$material_count=$gn->select_num_rows("material_receive_19_05_11 AS mr",""," WHERE mr.material_code='".$materialReceiveInfoNew[$i]['material_code']."'","*");
		
		if($material_count>0)
		{
			$fieldname=array("inventory_qty");
			$value=array("'".$materialReceiveInfoOld['inventory_qty']."'");
			$where=" WHERE material_code='".$materialReceiveInfoNew[$i]['material_code']."'";
	
			$mod_val=$gn->modRec("$gn->MATERIAL_RECEIVE",$fieldname,$value,$where);
		}
	}
?>