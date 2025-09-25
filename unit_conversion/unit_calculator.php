<?php
  include "../includes/auth.php";
  include "../includes/libs.inc.php";
  include "../includes/db_mysql.php";
  include "../includes/class/common_class_function.php";
  include "../includes/class/unit.php";
  $unit = new unit();
  
  $fromQty=$_GET['fromQty'];
  $fromMaterialUnit=$_GET['fromMaterialUnit'];
  $specific_gravity=$_GET['specific_gravity'];
  $conversion_factor=$_GET['conversion_factor'];
  $toMaterialUnit=$_GET['toMaterialUnit'];
  
  if(isset($_POST['btnCalculate'])){
    $fromQty=$_POST['fromQty'];
    $fromMaterialUnit=$_POST['fromMaterialUnit'];
    $specific_gravity=$_POST['specific_gravity'];
    $conversion_factor=$_POST['conversion_factor'];
    $toMaterialUnit=$_POST['toMaterialUnit'];
    
    
    foreach($unit->units as $units){
      if($units["id"]==$fromMaterialUnit)
      {
	$fromMaterialUnitArr["unitType"]=$units["unitType"];
	$fromMaterialUnitArr["name"]=$units["name"];
      }
      if($units["id"]==$toMaterialUnit)
      {
	$toMaterialUnitArr["unitType"]=$units["unitType"];
	$toMaterialUnitArr["name"]=$units["name"];
      }
      
    }
    
    $toQty=$unit->getConversion($fromQty, $toMaterialUnitArr["unitType"], $toMaterialUnitArr["name"],$fromMaterialUnitArr["unitType"], $fromMaterialUnitArr["name"], $specific_gravity, $conversion_factor);
    
    if($toQty=="")
    {
      $smarty->assign('error_msg',"The conversion is not possible between two units types.");
    }
    else
    {
      $toQty=number_format($toQty,5);
    }
  
  }
  
    $smarty->assign('fromQty',$fromQty);
    $smarty->assign('fromMaterialUnit',$fromMaterialUnit);
    $smarty->assign('specific_gravity',$specific_gravity);
    $smarty->assign('conversion_factor',$conversion_factor);
    $smarty->assign('toMaterialUnit',$toMaterialUnit);
    $smarty->assign('toQty',$toQty);
  
  main();
  function main()
  {
	  global $smarty;
	  global $unit;
	  
	  $smarty->assign("units",$unit->units);
	  $smarty->assign("title","Unit Conversion Calculator");
	  $smarty->display("unit/unit_calculator.tpl");

  }
  echo ob_get_clean();
?>