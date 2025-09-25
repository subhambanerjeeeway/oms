<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/material_ingredient.php";
include "../includes/class/general_test.php";

$gn=new general_notes();
$vendorMaterialArray=$gn->select_result_set("$gn->VENDOR_MATERIALS",""," WHERE image_path<>'0'  AND  image_path<>''","image_path,id");

for($i=0;$i<count($vendorMaterialArray);$i++)
{
	$fieldname=array("image_or_pdf_file","file_type");

	$value=array("'".$vendorMaterialArray[$i]['image_path']."'","'I'");

	$where=" WHERE id='".$vendorMaterialArray[$i]['id']."'";
	$mod_val=$gn->modRec("$gn->VENDOR_MATERIALS",$fieldname,$value,$where);
}
?>
