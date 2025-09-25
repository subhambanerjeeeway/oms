<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$mt=new material_inventory_location();
$inventory_room = $mt->select_result_set("$mt->INVENTORY_ROOM","","","*");

if($_SERVER['REQUEST_METHOD']=="POST" && $_REQUEST['mode']=="search")
{
	$loc_id_num_array[0]=substr($_REQUEST['loc_id_num'],0,1);
	$loc_id_num_array[1]=substr($_REQUEST['loc_id_num'],1,1);
	$loc_id_num_array[2]=substr($_REQUEST['loc_id_num'],3,1);
	$loc_id_num_array[3]=substr($_REQUEST['loc_id_num'],4,1);
	$loc_id_num_array[4]=substr($_REQUEST['loc_id_num'],5,1);
	//die();
	
	if(!empty($loc_id_num_array[0]))
	{
		$roomname=$loc_id_num_array[0];
		$roomRow=$mt->select_single_rs($mt->INVENTORY_ROOM,$field_name="*",$where="WHERE room_name='".$loc_id_num_array[0]."'");
	}
	if(!empty($loc_id_num_array[1]))
	{
		$rack_number=$loc_id_num_array[1];
		$rackRow=$mt->select_single_rs($mt->INVENTORY_RACK,$field_name="*",$where="WHERE rack_number='".$loc_id_num_array[1]."' AND roomid='".$roomRow['id']."'");

	}
	if(!empty($loc_id_num_array[3]))
	{
		$row_number=$loc_id_num_array[3];
		$rowRow=$mt->select_single_rs($mt->INVENTORY_ROW,$field_name="*",$where="WHERE row_number='".$loc_id_num_array[3]."' AND roomid='".$roomRow['id']."' AND rackid='".$rackRow['id']."'");
	}
	if(!empty($loc_id_num_array[4]))
	{
		$col_number=$loc_id_num_array[4];
		$rowColumn=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="*",$where="WHERE column_number='".$loc_id_num_array[4]."' AND roomid='".$roomRow['id']."' AND rackid='".$rackRow['id']."' AND rowid='".$rowRow['id']."'");
	}



	if(!empty($roomRow['id']) && !empty($rackRow['id']) && !empty($sectionRow['id']) && !empty($rowRow['id']) && !empty($rowColumn['id']))
	{
		header("location: cell_list.php?roomid=".$roomRow['id']."&rackid=".$rackRow['id']."&sectionid=".$sectionRow['id']."&rowid=".$rowRow['id']."&colid=".$rowColumn['id']);
		
	}
	elseif(!empty($roomRow['id']) && !empty($rackRow['id']) && !empty($sectionRow['id']) && !empty($rowRow['id']))
	{
		header("location: col_list.php?roomid=".$roomRow['id']."&rackid=".$rackRow['id']."&sectionid=".$sectionRow['id']."&rowid=".$rowRow['id']);
		
	}
	elseif(!empty($roomRow['id']) && !empty($rackRow['id']) && !empty($sectionRow['id']))
	{
		header("Location: row_list.php?roomid=".$roomRow['id']."&rackid=".$rackRow['id']."&sectionid=".$sectionRow['id']);
	}
	elseif(!empty($roomRow['id']) && !empty($rackRow['id']))
	{
		header("location: section_list.php?roomid=".$roomRow['id']."&rackid=".$rackRow['id']);
		
	}
	elseif(!empty($roomRow['id']))
	{
		header("location: rack_list.php?roomid=".$roomRow['id']);
		
	}
}

main($inventory_room);
function main($inventory_room)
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
	$pagedResults = new Paginated($inventory_room,$row_per_page, $page);
	$inventory_rooms=$pagedResults->getResult();
	
	for($i=0;$i<count($inventory_rooms);$i++)
	{
		/*****************Fetching row count********************/
		$row_count_array=$mt->select_single_rs($mt->INVENTORY_RACK,$field_name="sum(row_count)",$where="WHERE roomid='".$inventory_rooms[$i]['id']."' GROUP BY roomid");
		$inventory_rooms[$i]['row_count']=$row_count_array[0];
		/*****************Fetching row count********************/

		/*****************Fetching Column count********************/
		$column_count_array=$mt->select_single_rs($mt->INVENTORY_ROW,$field_name="sum(column_count)",$where="WHERE roomid='".$inventory_rooms[$i]['id']."' GROUP BY roomid");
		$inventory_rooms[$i]['column_count']=$column_count_array[0];
		/*****************Fetching Column count********************/
		
		/*****************Fetching Column count********************/
		$cell_count_array=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="sum(cell_count)",$where="WHERE roomid='".$inventory_rooms[$i]['id']."' GROUP BY roomid");
		$inventory_rooms[$i]['cell_count']=$cell_count_array[0];
		/*****************Fetching Column count********************/
	}

	$smarty->assign('material',$inventory_rooms);
	
	//important to set the strategy to be used before a call to fetchPagedNavigation
	$pagedResults->setLayout(new DoubleBarLayout());
	$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
	
	$smarty->assign("title","Location Room");
	$smarty->assign("main","inventory_room_list");
	$smarty->display("home.tpl");
}
echo  ob_get_clean();
?>

