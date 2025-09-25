<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_ROW";

/*
$where="WHERE $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id
	AND $mt->INVENTORY_ROW.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_ROW.rackid='".$_REQUEST['rackid']."'";
*/

$where="WHERE $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
	AND $mt->INVENTORY_ROW.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_ROW.rackid='".$_REQUEST['rackid']."'";

$select="$mt->INVENTORY_ROW.id,$mt->INVENTORY_ROW.roomid,$mt->INVENTORY_ROW.rackid,room_name,CONCAT(room_name,'',rack_name) AS rack_number,CONCAT(room_name,'',rack_name,'-',row_name) AS row_number,column_count";
$inventory_row = $mt->select_result_set($table_name,"",$where,$select);


main($inventory_row);

function main($inventory_row)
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
	$pagedResults = new Paginated($inventory_row,$row_per_page, $page);
	$inventory_rows=$pagedResults->getResult();
	
	for($i=0;$i<count($inventory_rows);$i++)
	{
		/*****************Fetching cell count********************/
		$cell_count_array=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="sum(cell_count)",$where="WHERE roomid='".$inventory_rows[$i]['roomid']."' 
		AND  rackid='".$inventory_rows[$i]['rackid']."' 
		AND rowid='".$inventory_rows[$i]['id']."' 
		GROUP BY roomid,rackid,rowid");

		$inventory_rows[$i]['cell_count']=$cell_count_array[0];
		/*****************Fetching cell count********************/
	}


	$smarty->assign('inventory_rows',$inventory_rows);
	$smarty->assign('roomid',$_REQUEST['roomid']);
	$smarty->assign('rackid',$_REQUEST['rackid']);
	/*
	// Commented by Indranil Basu 2011-Dec-12
	$smarty->assign('sectionid',$_REQUEST['sectionid']);
	*/


	//important to set the strategy to be used before a call to fetchPagedNavigation
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	
	$smarty->assign("title","Level List");
	$smarty->assign("main","inventory_row_list");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

