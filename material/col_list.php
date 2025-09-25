<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_ROW,$mt->INVENTORY_COLUMN";

$where="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
	AND $mt->INVENTORY_ROW.id=$mt->INVENTORY_COLUMN.rowid
	AND $mt->INVENTORY_COLUMN.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_COLUMN.rackid='".$_REQUEST['rackid']."'
	AND $mt->INVENTORY_COLUMN.rowid='".$_REQUEST['rowid']."'";

$select="$mt->INVENTORY_COLUMN.id,room_name,CONCAT(room_name,'',rack_name) AS rack_number,CONCAT(room_name,'',rack_name,'-',row_number) AS row_number,CONCAT(room_name,'',rack_name,'-',row_number,'',column_name) AS column_number,cell_count";
$inventory_col = $mt->select_result_set($table_name,"",$where,$select);


main($inventory_col);

function main($inventory_col)
{	
	global $smarty;
	global  $mt;
	
	
	$page = $_GET['page'];
	
	if(!empty($_REQUEST['row_per_page']))
	{
		$row_per_page=$_REQUEST['row_per_page'];
	}
	elseif(!empty($_SESSION['row_per_page']))
	{
		$row_per_page=$_SESSION['row_per_page'];
	}
	else
	{
		$row_per_page=$mt->row_per_page;
	}
	$pagedResults = new Paginated($inventory_col,$row_per_page, $page);
	$inventory_cols=$pagedResults->getResult();
	
	$smarty->assign('inventory_cols',$inventory_cols);
	$smarty->assign('roomid',$_REQUEST['roomid']);
	$smarty->assign('rackid',$_REQUEST['rackid']);
	$smarty->assign('rowid',$_REQUEST['rowid']);


	//important to set the strategy to be used before a call to fetchPagedNavigation
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	
	$smarty->assign("title","Column List");
	$smarty->assign("main","inventory_col_list");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

