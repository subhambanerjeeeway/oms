<?php
  ob_start();
  include "../includes/auth.php";
  include "../includes/libs.inc.php";
  include "../includes/db_mysql.php";
  include "../includes/class/common_class_function.php";
  include "../includes/class/batch_production.php";
  $db = new common_class_function();


  /* SELECT bom.item_master_id, bom.material_master_id, mm.material_name  FROM BOM as bom, material_master as mm WHERE mm.id = bom.material_master_id and bom.item_master_id = 303 */

  $sqlBomResultSet = $db->select_result_set("$db->MATERIAL_MASTER mm,$db->BOM bom","","where mm.id = bom.material_master_id and bom.item_master_id = '".$_POST["itemid"]."'","bom.material_master_id");

  $itemsStr = array();
  foreach($sqlBomResultSet as $bom){
      $itemsStr[] = $bom["0"];
  }
    
  echo json_encode($itemsStr);
?>