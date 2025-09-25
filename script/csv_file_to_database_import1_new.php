<?
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/material.php";
	include "../includes/class/stock_adjustment.php";

	$material=new material();
	$stockAdj = new stock_adjustment();

	$file = fopen('oms_inventory_all1.csv', 'r');
	while (($line = fgetcsv($file,0,",")) !== FALSE) 
	{
	  $array[]=$line;
	}

	//$array[1][0]="10340A";
	//$array[2][0]=1.924;
	//$array[3][0]="";
	
	fclose($file);

	$str="Code Number,New Qty in Stock,Location,Unit#";

	$equal_zero_count=0;
	$not_equal_zero_count=0;$common_in_system_excel = array();
	for($i=1;$i<count($array);$i++)
	{
		$table_name="$material->MATERIAL_RECEIVE as mr,$material->MATERIAL_MASTER AS mm";
		$where=" WHERE mr.material_master_id=mm.id 
			 AND mr.material_code='".$array[$i][0]."'";
		$material_count=$material->select_num_rows($table_name,"",$where,"*");

		if($material_count>0)
		{
			$common_in_system_excel[] = $array[$i][0];
			$material_info=$material->select_single_rs("$material->MATERIAL_RECEIVE AS mr,$material->MATERIAL_MASTER AS mm","mr.inventory_qty,mm.material_name,mr.vendor_id"," WHERE mr.material_master_id=mm.id AND material_code='".$array[$i][0]."'");

			$diffrence=floatval($material_info['inventory_qty'])-floatval($array[$i][1]);
			$diffrence1=intval($material_info['inventory_qty'])-intval($array[$i][1]);

			//echo $diffrence1;

			if($diffrence1!=0)
			{
				$material_code=mysql_escape_string($array[$i][0]);
				$mat_name=mysql_escape_string($material_info['material_name']);
				$vendor_id=$material_info['vendor_id'];;
				$qty_in_stk=$material_info['inventory_qty'];
				$new_qty_in_stk=$array[$i][1];
				$not_equal_zero_count++;


				if(floatval($material_info['inventory_qty'])>floatval($array[$i][1])) //subtract from inventory
				{
					$stockAdj->insertStockHistory($material_code, $mat_name,$vendor_id, $array[$i][3], $qty_in_stk, $new_qty_in_stk, "S", $diffrence,12,'','admin', 'Inventory Adjustment on 09/06/2011');


					$fieldname=array("inventory_qty");
					$value=array("'".$new_qty_in_stk."'");
					$where=" WHERE material_code='".$material_code."'";
					$mod_val=$material->modRec("$material->MATERIAL_RECEIVE",$fieldname,$value,$where);
				}
				elseif(floatval($array[$i][1])>floatval($material_info['inventory_qty'])) //add to inventory
				{
					$diffrence=Abs($diffrence);
					$stockAdj->insertStockHistory($material_code, $mat_name,$vendor_id, $array[$i][3], $qty_in_stk, $new_qty_in_stk, "A", $diffrence,12,'','admin', 'Inventory Adjustment on 09/06/2011');

					$fieldname=array("inventory_qty");
					$value=array("'".$new_qty_in_stk."'");
					$where=" WHERE material_code='".$material_code."'";
					$mod_val=$material->modRec("$material->MATERIAL_RECEIVE",$fieldname,$value,$where);
				}
				echo "Material Code:-".$material_code." Qty in stock===>".$qty_in_stk." New Qty in stock===>".$new_qty_in_stk." Diffrence===>".$diffrence."<br>";
			}
			else
			{
				$equal_zero_count++;
			}
		}
		else //create the a csv from remaining records
		{
			$str .=$array[$i][0].",".$array[$i][1].",".$array[$i][2].",".$array[$i][3]."#";
		}
	}
	
	echo "<br><br>Common In System & Excel:<br><pre>";
	print_r($common_in_system_excel);
	echo "</pre>".count($common_in_system_excel);
	
	$data = explode("#",$str);

	$fp = fopen('oms_inventory_remaining1.csv', 'w');
	foreach($data as $line)
	{
		$val = explode(",",$line);
		fputcsv($fp, $val);
	}
	fclose($fp);

?>