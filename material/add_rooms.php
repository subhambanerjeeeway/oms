<?php

include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mil=new material_inventory_location();
$inventory_room = $mil->select_result_set("$mil->INVENTORY_ROOM","","","*");

/*************************Add Rooms******************************/
if($_SERVER['REQUEST_METHOD']=="POST")
{
	if($mil->save_rooms("add")>0)
	{
		header("location:room_list.php");
	}
}
/*************************Add Rooms******************************/

main();


function main()
{	
	global $smarty;
	global  $mt;
	$page = $_GET['page'];

	
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page=$_REQUEST['row_per_page'];
	}
	else
	{
		$row_per_page=$mt->row_per_page;
	}

	$pagedResults = new Paginated($inventory_room,$row_per_page, $page);
	$inventory_rooms=$pagedResults->getResult();
	
	$smarty->assign('material',$inventory_rooms);

	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	

	$smarty->assign("title","Add Rooms");
	$smarty->assign("main","add_rooms");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

