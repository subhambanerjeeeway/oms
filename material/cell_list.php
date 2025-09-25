<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_ROW,$mt->INVENTORY_COLUMN,$mt->INVENTORY_CELL";

$where="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
	AND $mt->INVENTORY_ROW.id=$mt->INVENTORY_COLUMN.rowid
	AND $mt->INVENTORY_COLUMN.id=$mt->INVENTORY_CELL.columnid
	AND $mt->INVENTORY_CELL.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_CELL.rackid='".$_REQUEST['rackid']."'
	AND $mt->INVENTORY_CELL.rowid='".$_REQUEST['rowid']."'
	AND $mt->INVENTORY_CELL.columnid='".$_REQUEST['colid']."' 
	ORDER BY $mt->INVENTORY_CELL.id ASC";

$select="$mt->INVENTORY_CELL.id,room_name,CONCAT(room_name,'',rack_number) AS rack_number,CONCAT(room_name,'',rack_number,'-',row_number) AS row_number,CONCAT(room_name,'',rack_number,'-',row_number,'',column_name) AS column_number,
CONCAT(room_name,'',rack_number,'-',row_number,'',column_name,'-',cell_name) AS cell_name";
$inventory_cells = $mt->select_result_set($table_name,"",$where,$select);


main($inventory_cells);

function main($inventory_cells)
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
	$pagedResults = new Paginated($inventory_cells,$row_per_page, $page);
	$inventory_cells=$pagedResults->getResult();
	
	
	$smarty->assign('inventory_cells',$inventory_cells);
	$smarty->assign('roomid',$_REQUEST['roomid']);
	$smarty->assign('rackid',$_REQUEST['rackid']);
	$smarty->assign('sectionid',$_REQUEST['sectionid']);
	$smarty->assign('rowid',$_REQUEST['rowid']);
	$smarty->assign('colid',$_REQUEST['colid']);


	//important to set the strategy to be used before a call to fetchPagedNavigation
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	
	$smarty->assign("title","Cell List");
	$smarty->assign("main","inventory_cell_list");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

