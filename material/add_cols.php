<?php

include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mil=new material_inventory_location();

/*************************Add Rows******************************/
if($_SERVER['REQUEST_METHOD']=="POST" && $_REQUEST['mode']=="add")
{
	$mode=$_REQUEST['mode'];
	if($mil->save_cols($mode)>0)
	{
		header("location:col_list.php?roomid=".$_REQUEST['roomid']."&rackid=".$_REQUEST['rackid']."&sectionid=".$_REQUEST['sectionid']."&rowid=".$_REQUEST['rowid']);
	}
}
/*************************Add Rows******************************/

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
	$smarty->assign('rackid',$_REQUEST['rackid']);
	$smarty->assign('sectionid',$_REQUEST['sectionid']);
	$smarty->assign('rowid',$_REQUEST['rowid']);
	
	$smarty->assign("title","Add Columns");
	$smarty->assign("main","add_cols");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

