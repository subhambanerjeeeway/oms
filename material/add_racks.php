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
if($_SERVER['REQUEST_METHOD']=="POST" && $_REQUEST['mode']=="add")
{
	$mode=$_REQUEST['mode'];
	if($mil->save_racks($mode)>0)
	{
		header("location:rack_list.php?roomid=".$_REQUEST['roomid']);
	}
}
/*************************Add Racks******************************/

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

	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	$smarty->assign('roomid',$_REQUEST['roomid']);
	
	$smarty->assign("title","Add Racks");
	$smarty->assign("main","add_racks");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

