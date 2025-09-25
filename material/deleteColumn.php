<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mil=new material_inventory_location();

/*************************Add Racks******************************/
if($_REQUEST['columnid'])
{
	$mode="delete";
	$mil->save_cols($mode);
	echo "#Y#".$_REQUEST['columnid'];
}
?>