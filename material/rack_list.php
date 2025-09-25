<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM";
$where="WHERE   $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id AND $mt->INVENTORY_RACK.roomid='".$_REQUEST['roomid']."'";
$select="room_name,rack_name,$mt->INVENTORY_RACK.id,roomid,CONCAT_WS('',room_name,rack_name) AS rack_number,row_count";
$inventory_rack = $mt->select_result_set($table_name,"",$where,$select);

main($inventory_rack);

function main($inventory_rack)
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
	$pagedResults = new Paginated($inventory_rack,$row_per_page, $page);
	$inventory_racks=$pagedResults->getResult();

	for($i=0;$i<count($inventory_racks);$i++)
	{
		/*****************Fetching Row count********************/
		$row_no_count_array=$mt->select_single_rs($mt->INVENTORY_RACK,$field_name="row_count",$where="WHERE roomid='".$inventory_racks[$i]['roomid']."' AND id='".$inventory_racks[$i]['id']."' GROUP BY roomid,id");
		$inventory_racks[$i]['row_no_count']=$row_no_count_array[0];
		/*****************Fetching Row count********************/
		
		/*****************Fetching Column count********************/
		$column_count_array=$mt->select_single_rs($mt->INVENTORY_ROW,$field_name="sum(column_count)",$where="WHERE roomid='".$inventory_racks[$i]['roomid']."'AND rackid='".$inventory_racks[$i]['id']."' GROUP BY roomid,rackid");
		$inventory_racks[$i]['column_count']=$column_count_array[0];
		/*****************Fetching Column count********************/

		/*****************Fetching cell count********************/
		$cell_count_array=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="sum(cell_count)",$where="WHERE roomid='".$inventory_racks[$i]['roomid']."' 
		AND  rackid='".$inventory_racks[$i]['id']."'
		GROUP BY roomid,rackid");
		$inventory_racks[$i]['cell_count']=$cell_count_array[0];
		/*****************Fetching cell count********************/
	}
	
	for($i=0;$i<count($inventory_racks);$i++)
	{
		$arrRackNames[]= $inventory_racks[$i]['rack_name'];
	}

	$smarty->assign('inventory_racks',$inventory_racks);
	$smarty->assign('rack_names',implode("::",$arrRackNames));
	$smarty->assign('roomid',$_REQUEST['roomid']);


	//important to set the strategy to be used before a call to fetchPagedNavigation
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	
	$smarty->assign("title","Rack List");
	$smarty->assign("main","inventory_rack_list");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

