<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/material_ingredient.php";
include "../includes/class/general_test.php";

$gn=new general_notes();

$table_name="$gn->BOM as bom,$gn->ITEM_MASTER as im,$gn->MATERIAL_MASTER as mm,$gn->MATERIAL_CATEGORY_MASTER as mcm";

$field_name="mm.id,mcm.category_type";
$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id and mm.material_category_id=mcm.id";
$packMaterialInfo=$gn->select_result_set($table_name,"order by mm.material_name",$where,$field_name);

/*for($i=0;$i<count($vendorMaterialArray);$i++)
{
	$fieldname=array("image_or_pdf_file","file_type");

	$value=array("'".$vendorMaterialArray[$i]['image_path']."'","'I'");

	$where=" WHERE id='".$vendorMaterialArray[$i]['id']."'";
	$mod_val=$gn->modRec("$gn->VENDOR_MATERIALS",$fieldname,$value,$where);
}*/


echo "<pre>";
print_r($packMaterialInfo);
echo "</pre>";
?>
