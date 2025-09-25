<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();


if($_REQUEST['mode']=="delete")
{
	$mt->save_rooms($_REQUEST['mode']);
}
else
{
	$mt->save_rooms($_REQUEST['mode']);
}

$inventory_room = $mt->select_result_set("$mt->INVENTORY_ROOM","","","*");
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

for($i=0;$i<count($inventory_rooms);$i++)
{
	/*****************Fetching section count********************/
	$section_count_array=$mt->select_single_rs($mt->INVENTORY_RACK,$field_name="sum(section_count)",$where="WHERE roomid='".$inventory_rooms[$i]['id']."' GROUP BY roomid");
	$inventory_rooms[$i]['section_count']=$section_count_array[0];
	/*****************Fetching section count********************/

	/*****************Fetching Row count********************/
	$row_no_count_array=$mt->select_single_rs($mt->INVENTORY_SECTION,$field_name="sum(row_no_count)",$where="WHERE roomid='".$inventory_rooms[$i]['id']."' GROUP BY roomid");
	$inventory_rooms[$i]['row_no_count']=$row_no_count_array[0];
	/*****************Fetching Row count********************/
	
	/*****************Fetching Column count********************/
	$column_count_array=$mt->select_single_rs($mt->INVENTORY_ROW,$field_name="sum(column_count)",$where="WHERE roomid='".$inventory_rooms[$i]['id']."' GROUP BY roomid");
	$inventory_rooms[$i]['column_count']=$column_count_array[0];
	/*****************Fetching Column count********************/
}
?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
<?
	for($i=0;$i<count($inventory_rooms);$i++)
	{
?>
	<tr>
		<td width="20%" align="center">
		<a href="rack_list.php?roomid=<?=$inventory_rooms[$i]['id']?>"><?=$inventory_rooms[$i]['room_name']?></a>
		<? if($i==(count($inventory_rooms)-1)) {?>
		<a href="javascript:roomAll(<?=$inventory_rooms[$i]['id']?>,'delete');" title="delete this room">[-]</a>&nbsp;
		<span id="loader_id_delete_<?=$inventory_rooms[$i]['id']?>">&nbsp;</span>
		<? } ?>
		</td>
		<td width="20%" align="center"><?=$inventory_rooms[$i]['rack_count']?></td>
		<td width="20%" align="center"><? if($inventory_rooms[$i]['section_count']=='') echo "0"; else echo $inventory_rooms[$i]['section_count'];?></td>
		<td width="20%" align="center"><? if($inventory_rooms[$i]['row_no_count']=='') echo "0"; else echo $inventory_rooms[$i]['row_no_count'];?></td>
		<td width="20%" align="center"><? if($inventory_rooms[$i]['column_count']=='') echo "0"; else echo $inventory_rooms[$i]['column_count'];?></td>
	</tr>
<?	
	}
?>
</table>