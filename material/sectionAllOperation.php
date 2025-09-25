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
	$mt->save_sections($_REQUEST['mode']);
}
else
{
	$mt->save_sections($_REQUEST['mode']);
}

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_SECTION";

$where="WHERE $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_SECTION.rackid
	AND $mt->INVENTORY_SECTION.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_SECTION.rackid='".$_REQUEST['rackid']."'";

$select="$mt->INVENTORY_SECTION.id,$mt->INVENTORY_SECTION.roomid,$mt->INVENTORY_SECTION.rackid,room_name,CONCAT(room_name,'',rack_number) AS rack_number,CONCAT(room_name,'',rack_number,'-',section_name) AS section_name,row_no_count";
$inventory_section = $mt->select_result_set($table_name,"",$where,$select);

$page = $_GET['page'];

if(!empty($_REQUEST['row_per_page']))
{
	$row_per_page=$_REQUEST['row_per_page'];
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
		AND sectionid='".$inventory_sections[$i]['sectionid']."' 
		GROUP BY roomid,rackid,sectionid");

		$inventory_sections[$i]['cell_count']=$cell_count_array[0];
		/*****************Fetching cell count********************/
}
?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
<?
	for($i=0;$i<count($inventory_sections);$i++)
	{
?>
<tr>
	<td align="center" width="16%"><?=$inventory_sections[$i]['room_name']?></td>
	<td align="center" width="16%"><?=$inventory_sections[$i]['rack_number']?></td>
	<td align="center" width="16%"><a href="row_list.php?roomid=<?=$inventory_sections[$i]['roomid']?>&rackid=<?=$inventory_sections[$i]['rackid']?>&sectionid=<?=$inventory_sections[$i]['id']?>"><?=$inventory_sections[$i]['section_name']?></a>
	<? if($i==(count($inventory_sections)-1)) {?>
	<a href="javascript:sectionAll(<?=$inventory_sections[$i]['id']?>,<?=$inventory_sections[$i]['roomid']?>,<?=$inventory_sections[$i]['rackid']?>,'delete');" title="delete this section">[-]</a>&nbsp;<span id="loader_id_delete_<?=$inventory_sections[$i]['id']?>">&nbsp;</span>
	<? }?>
	</td>
	<td align="center" width="16%"><? if($inventory_sections[$i]['row_no_count']=='') echo "0"; else echo $inventory_sections[$i]['row_no_count'];?></td>
	<td align="center" width="16%"><? if($inventory_sections[$i]['column_count']=='') echo "0"; else echo $inventory_sections[$i]['column_count'];?></td>
	<td align="center" width="20%"><? if($inventory_sections[$i]['cell_count']=='') echo "0"; else echo $inventory_sections[$i]['cell_count'];?></td>
</tr>
<?	
	}
?>
</table>