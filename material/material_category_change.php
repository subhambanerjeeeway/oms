<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/material_ingredient.php";
include "../includes/class/general_test.php";

$gn=new general_notes();

$material_Basic_info=$gn->select_result_set("$gn->MATERIAL_MASTER mm,$gn->MATERIAL_CATEGORY_MASTER mcm","","where mcm.id=mm.material_category_id","mm.id as mmid,category_type");

for($i=0;$i<count($material_Basic_info);$i++)
{
	/********************************************************/
	if($material_Basic_info[$i]['category_type']=="G" || $material_Basic_info[$i]['category_type']=="R")
	$material_type="R";
	elseif($material_Basic_info[$i]['category_type']=="P")
	$material_type="P";
	else
	$material_type='';

	
	$fieldname=array("material_type");
	$value=array("'".$material_type."'");
	$where=" WHERE material_master_id='".$material_Basic_info[$i]['mmid']."'";
	$mod_val=$gn->modRec("$gn->BOM",$fieldname,$value,$where);
	/********************************************************/
}
?>
