<?
	include "includes/auth.php";
	include "includes/libs.inc.php";
	include "includes/db_mysql.php";
	include "includes/class/common_class_function.php";
	include "includes/class/material.php";
	include "includes/class/stock_adjustment.php";

	$material=new material();
	$stockAdj = new stock_adjustment();

	$record_count=0;
	$file1 = fopen('oms_inventory_all1.csv', 'r');
	while (($line1 = fgetcsv($file1,0,";")) !== FALSE) 
	{
	  $mat_code_array[$record_count]=$line1[0];
	  $record_count++;
	}
	fclose($file1);

	
	$file2 = fopen('oms_inventory_all2.csv', 'r');
	while (($line2 = fgetcsv($file2,0,",")) !== FALSE) 
	{
	  $mat_code_array[$record_count]=$line2[0];
	  $record_count++;
	}
	fclose($file2);
	

	$material_rec_info=$material->select_result_set("$material->MATERIAL_RECEIVE AS mr,$material->MATERIAL_MASTER AS mm",""," WHERE mr.material_master_id=mm.id","mr.id,mr.material_code,mr.inventory_qty,mm.material_name,mr.vendor_id");


	for($i=0;$i<count($material_rec_info);$i++)
	{
		if(!in_array($material_rec_info[$i]['material_code'],$mat_code_array))
		{
			$material_receive_unit=$material->select_single_rs("$material->MATERIAL_RECEIVE_QTY AS mrq,$material->COSTBASIS_MASTER AS cm","cm.name"," WHERE cm.id=mrq.weight_unit AND material_receive_id='".$material_rec_info[$i]['id']."'");

			$diffrence=$material_rec_info[$i]['inventory_qty'];
			$material_code=$material_rec_info[$i]['material_code'];
			$mat_name=mysql_real_escape_string($material_rec_info[$i]['material_name']);
			$vendor_id=$material_rec_info[$i]['vendor_id'];;
			$qty_in_stk=$material_rec_info[$i]['inventory_qty'];
			$new_qty_in_stk=0;


			$stockAdj->insertStockHistory($material_code, $mat_name,$vendor_id, $material_receive_unit['name'], $qty_in_stk, $new_qty_in_stk, "S", $diffrence,11,'','admin', 'Inventory Adjustment on 12/07/2011');


			$fieldname=array("inventory_qty");
			$value=array("'".$new_qty_in_stk."'");
			$where=" WHERE material_code='".$material_code."'";
			$mod_val=$material->modRec("$material->MATERIAL_RECEIVE",$fieldname,$value,$where);
		}
	}
?>