<?php
  ob_start();
  include "../includes/auth.php";
  include "../includes/libs.inc.php";
  include "../includes/db_mysql.php";
  include "../includes/class/common_class_function.php";
  include "../includes/class/batch_production.php";
  $db = new common_class_function();

  $sqlMaterialName = $db->select_single_rs("$db->MATERIAL_MASTER","material_name","where id = '".$_POST["matid"]."'");

  echo $sqlMaterialName['material_name'];
?>