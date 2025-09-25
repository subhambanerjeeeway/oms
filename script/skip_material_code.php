<?
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/stock_adjustment.php";

$material=new material();
$stockAdj = new stock_adjustment();


$file = fopen('csv/oms_inventory_remaining1.csv', 'r');
while (($line = fgetcsv($file,0,",")) !== FALSE) 
{
	$array[]=$line[0];
}
fclose($file);

//echo "<pre>";
//print_r($array);
//echo "</pre>";

for($i=0;$i<count($array);$i++)
{
	$table_name="$material->MATERIAL_RECEIVE as mr";
	$where=" WHERE mr.material_code='".$array[$i]."'";
	$material_count=$material->select_num_rows($table_name,"",$where,"*");
	
	if($material_count>0)
	{
		echo $array[$i]."<br>";
	}
}
?>