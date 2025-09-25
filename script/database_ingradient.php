<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";
include "../includes/class/material_ingredient.php";
include "../includes/class/general_test.php";

$gn=new general_notes();

$table_name="$gn->QC_BASIC_INFO as qbm";

$field_name="qbm.id as qbmid,qbm.ing_active_txt1,qbm.ing_active_txt2,qbm.supplier_id,qbm.product_id";
$where=" WHERE qbm.qc_status=6
	 AND qbm.ing_active_txt1=''
	 AND qbm.ing_active_txt2=''";
$qcReleaseMaterialInfo=$gn->select_result_set($table_name,"order by qbm.id",$where,$field_name);


for($i=0;$i<count($qcReleaseMaterialInfo);$i++)
{
	$table_name_vendor="$gn->VENDOR_MATERIALS as vm";
	$field_name_vendor="vm.ing_per_txt1,vm.ing_per_txt2,vm.id as vmid";
	$where_vendor=" WHERE vm.vendor_id='".$qcReleaseMaterialInfo[$i]['supplier_id']."'
			AND vm.material_master_id='".$qcReleaseMaterialInfo[$i]['product_id']."'
			AND vm.ing_per_txt1<>''
			AND vm.ing_per_txt2<>''";

	$vendorMaterialInfo=$gn->select_result_set($table_name_vendor,"order by vm.id",$where_vendor,$field_name_vendor);

	if(is_array($vendorMaterialInfo))
	{
		for($p=0;$p<count($vendorMaterialInfo);$p++)
		{
			$vendorMaterialInfo[$p]['qbmid']=$qcReleaseMaterialInfo[$i]['qbmid'];
		}
		echo "<pre>";
		print_r($vendorMaterialInfo);
		echo "</pre>";

		//$fieldname1=array("ing_active_txt1","ing_active_txt2");

		//$value1=array("'".$vendorMaterialInfo[0]['ing_per_txt1']."'","'".$vendorMaterialInfo[0]['ing_per_txt2']."'");
	
		//$where1=" WHERE id='".$vendorMaterialInfo[0]['qbmid']."'";
		//$mod_val=$gn->modRec("$gn->QC_BASIC_INFO",$fieldname1,$value1,$where1);
	}
}
?>

