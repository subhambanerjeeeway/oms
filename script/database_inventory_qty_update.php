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
$where=" where mr.inventory_qty=''";
$materialReceiveInfo=$gn->select_result_set($table_name,"order by mr.id",$where,$field_name);

for($i=0;$i<count($materialReceiveInfo);$i++)
{
	$fieldname=array("inventory_qty");

	$value=array("'".$materialReceiveInfo[$i]['qty_accepted']."'");

	$where=" WHERE id='".$materialReceiveInfo[$i]['id']."'";
	$mod_val=$gn->modRec("$gn->MATERIAL_RECEIVE",$fieldname,$value,$where);
}


//echo "<pre>";
//print_r($materialReceiveInfo);
//echo "</pre>";
?>

