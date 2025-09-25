<?
	ini_set("display_errors", true);
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";


	$db = new common_class_function();
	

	/*
	  SELECT qbm.id,vm.image_path FROM qc_basic_master as qbm, vendor_materials as vm
	  where 
	  vm.vendor_id = qbm.supplier_id
	  and
	  vm.material_master_id = qbm.product_id
	  and
	  vm.image_path NOT IN ('', '0')
	*/

	$qc_material_list = $db->select_result_set('qc_basic_master as qbm, vendor_materials as vm',""," where vm.vendor_id = qbm.supplier_id and vm.material_master_id = qbm.product_id and vm.image_path NOT IN ('', '0')","qbm.id,vm.image_path");
	foreach($qc_material_list as $qm){
	      $table = "$db->QC_MATERIAL_IMAGE";
	      $fieldname = "qc_id,material_image";
	      $values1 = "'".$qm['id']."','".$qm['image_path']."'";
	      $insert_id = $db->insertRec($table,$fieldname,$values1, true);
	      echo "$insert_id<hr>";
	}
?>