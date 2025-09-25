<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

if(!empty($_REQUEST['id']) && $_REQUEST['mode']=="delete")
{
	$mt->save_racks($_REQUEST['mode']);
}
else
{
	$mt->save_racks($_REQUEST['mode']);
}

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM";
$where="WHERE   $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id AND $mt->INVENTORY_RACK.roomid='".$_REQUEST['roomid']."'";
$select="room_name,$mt->INVENTORY_RACK.id,roomid,CONCAT_WS('',room_name,rack_name) AS rack_number";
$inventory_rack = $mt->select_result_set($table_name,"",$where,$select);

$page = $_GET['page'];

if(!empty($_REQUEST['row_per_page']))
{
	$row_per_page=$_REQUEST['row_per_page'];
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
	$row_no_count_array=$mt->select_single_rs($mt->INVENTORY_RACK,$field_name="sum(row_count)",$where="WHERE roomid='".$inventory_racks[$i]['roomid']."' AND id='".$inventory_racks[$i]['id']."' GROUP BY roomid,id");
	$inventory_racks[$i]['row_no_count']=$row_no_count_array[0];
	/*****************Fetching Row count********************/
	
	/*****************Fetching Column count********************/
	$column_count_array=$mt->select_single_rs($mt->INVENTORY_ROW,$field_name="sum(column_count)",$where="WHERE roomid='".$inventory_racks[$i]['roomid']."'AND rackid='".$inventory_racks[$i]['id']."' GROUP BY roomid,rackid");
	$inventory_racks[$i]['column_count']=$column_count_array[0];
	/*****************Fetching Column count********************/

	/*****************Fetching cell count********************/
	$cell_count_array=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="sum(cell_count)",$where="WHERE roomid='".$inventory_racks[$i]['roomid']."' 
	AND  rackid='".$inventory_racks[$i]['rackid']."'
	GROUP BY roomid,rackid");

	$inventory_racks[$i]['cell_count']=$cell_count_array[0];
	/*****************Fetching cell count********************/
}

?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
<?
	for($i=0;$i<count($inventory_racks);$i++)
	{
?>
<tr>
	<td align="center" width="16%"><?=$inventory_racks[$i]['room_name']?></td>
	<td align="center" width="16%"><a href="row_list.php?roomid=<?=$inventory_racks[$i]['roomid']?>&rackid=<?=$inventory_racks[$i]['id']?>"><?=$inventory_racks[$i]['rack_number']?></a>
	<? if($i==(count($inventory_racks)-1)) {?>
	<a href="javascript:rackAll(<?=$inventory_racks[$i]['id']?>,<?=$inventory_racks[$i]['roomid']?>,'delete','/oms/templates/images');" title="delete this rack">[-]</a>&nbsp;<span id="loader_id_delete_<?=$inventory_racks[$i]['id']?>">&nbsp;</span>
	<? } ?>
	</td>
	<!--td align="center" width="16%"><? if($inventory_racks[$i]['section_count']=='') echo "0"; else echo $inventory_racks[$i]['section_count'];?></td-->
	<td align="center" width="16%"><? if($inventory_racks[$i]['row_no_count']=='') echo "0"; else echo $inventory_racks[$i]['row_no_count'];?></td>
	<!--<td align="center" width="16%"><? if($inventory_racks[$i]['column_count']=='') echo "0"; else echo $inventory_racks[$i]['column_count'];?></td>
	 <td align="center" width="20%"><? if($inventory_racks[$i]['cell_count']=='') echo "0"; else echo $inventory_racks[$i]['cell_count'];?></td> -->
</tr>
<?	
	}
?>
</table>