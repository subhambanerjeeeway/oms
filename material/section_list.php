<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_SECTION";

$where="WHERE $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_SECTION.rackid
	AND $mt->INVENTORY_SECTION.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_SECTION.rackid='".$_REQUEST['rackid']."'";

$select="$mt->INVENTORY_SECTION.id,$mt->INVENTORY_SECTION.roomid,$mt->INVENTORY_SECTION.rackid,room_name,CONCAT(room_name,'',rack_number) AS rack_number,CONCAT(room_name,'',rack_number,'-',section_name) AS section_name,row_no_count";
$inventory_section = $mt->select_result_set($table_name,"",$where,$select);


main($inventory_section);

function main($inventory_section)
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
	$pagedResults = new Paginated($inventory_section,$row_per_page, $page);
	$inventory_sections=$pagedResults->getResult();
	
	for($i=0;$i<count($inventory_sections);$i++)
	{
		/*****************Fetching Column count********************/
		$column_count_array=$mt->select_single_rs($mt->INVENTORY_ROW,$field_name="sum(column_count)",$where="WHERE roomid='".$inventory_sections[$i]['roomid']."' 
		AND  rackid='".$inventory_sections[$i]['rackid']."' 
		AND sectionid='".$inventory_sections[$i]['id']."' 
		GROUP BY roomid,rackid,sectionid");

		$inventory_sections[$i]['column_count']=$column_count_array[0];
		/*****************Fetching Column count********************/

		/*****************Fetching cell count********************/
		$cell_count_array=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="sum(cell_count)",$where="WHERE roomid='".$inventory_sections[$i]['roomid']."' 
		AND  rackid='".$inventory_sections[$i]['rackid']."' 
		AND sectionid='".$inventory_sections[$i]['id']."'
		GROUP BY roomid,rackid,sectionid");

		$inventory_sections[$i]['cell_count']=$cell_count_array[0];
		/*****************Fetching cell count********************/
	}



	$smarty->assign('inventory_sections',$inventory_sections);
	$smarty->assign('roomid',$_REQUEST['roomid']);
	$smarty->assign('rackid',$_REQUEST['rackid']);


	//important to set the strategy to be used before a call to fetchPagedNavigation
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	
	$smarty->assign("title","Section List");
	$smarty->assign("main","inventory_section_list");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

