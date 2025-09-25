<?php
  include "../includes/auth.php";
  include "../includes/libs.inc.php";
  include "../includes/db_mysql.php";
  include "../includes/class/common_class_function.php";
  include "../includes/class/unit.php";
  $unit = new unit();
  if(isset($_POST['btnSave'])){
    //print_r($_POST);exit(0);
      for($i=0; $i<23; $i++){
	  /*
	  echo "update costbasis_master set idMeasurement='".$_POST['curbase'.$i]."', factor='".$_POST['txtFactor'.$i]."' where id='".$_POST['unitId'.$i]."' and unitType='".$_POST['hiddUnitType'.$i]."';<br/><br/>";*/

	  /********************************Update plan_basic_info Table****************/
	  $field_name = array("idMeasurement","factor");

	  $value=array("'".$_POST['curbase'.$i]."'","'".$_POST['txtFactor'.$i]."'");

	  $where=" WHERE id='".$_POST['unitId'.$i]."' and unitType='".$_POST['hiddUnitType'.$i]."'";
	  $unit->modRec("costbasis_master",$field_name,$value,$where);
	  /********************************Update plan_basic_info Table****************/
      }
  }
  
  main();
  function main()
  {
	  global $smarty;
	  global $unit;

	  $unit_list = $unit->select_result_set("$unit->COSTBASIS_MASTER",""," order by unitType","*");
	  
	  
	  $smarty->assign("unitList",$unit->units);
	  $smarty->assign("title","Unit Edit");
	  $smarty->assign("main","unit_edit");
	  $smarty->display("home.tpl");

  }
  echo ob_get_clean();
?>