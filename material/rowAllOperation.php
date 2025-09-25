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
	$mt->save_rows($_REQUEST['mode']);
}
else
{
			
	$_REQUEST['rowid']=$mt->save_rows($_REQUEST['mode']);
	$_REQUEST['colid']=$mt->save_cols($_REQUEST['mode']);
	$mt->save_cells($_REQUEST['mode']);
}

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_ROW";

$where="WHERE $mt->INVENTORY_RACK.roomid=$mt->INVENTORY_ROOM.id
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
	AND $mt->INVENTORY_ROW.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_ROW.rackid='".$_REQUEST['rackid']."'";


$select="$mt->INVENTORY_ROW.id,$mt->INVENTORY_ROW.roomid,$mt->INVENTORY_ROW.rackid,room_name,CONCAT(room_name,'',rack_name) AS rack_number,CONCAT(room_name,'',rack_name,'-',row_name) AS row_number,column_count";
$inventory_row = $mt->select_result_set($table_name,"",$where,$select);

$page = $_GET['page'];

if(!empty($_REQUEST['row_per_page']))
{
	$row_per_page=$_REQUEST['row_per_page'];
}
else
{
	$row_per_page=$mt->row_per_page;
}
$pagedResults = new Paginated($inventory_row,$row_per_page, $page);
$inventory_rows=$pagedResults->getResult();
?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
<?
	for($i=0;$i<count($inventory_rows);$i++)
	{
		/*****************Fetching cell count********************/
		$cell_count_array=$mt->select_single_rs($mt->INVENTORY_COLUMN,$field_name="sum(cell_count)",$where="WHERE roomid='".$inventory_rows[$i]['roomid']."' 
		AND  rackid='".$inventory_rows[$i]['rackid']."' 
		AND rowid='".$inventory_rows[$i]['id']."' 
		GROUP BY roomid,rackid,rowid");

		$inventory_rows[$i]['cell_count']=$cell_count_array[0];
		/*****************Fetching cell count********************/
?>
<tr>
	<td align="center" width="16%"><?=$inventory_rows[$i]['room_name']?></td>
	<td align="center" width="16%"><?=$inventory_rows[$i]['rack_number']?></td>
	<!--td align="center" width="16%"><?=$inventory_rows[$i]['section_name']?></td-->
	<td align="center" width="16%"><?=$inventory_rows[$i]['row_number']?>
		<!-- <a href="col_list.php?roomid=<?=$inventory_rows[$i]['roomid']?>&rackid=<?=$inventory_rows[$i]['rackid']?>&rowid=<?=$inventory_rows[$i]['id']?>"></a> -->
	<? if($i==(count($inventory_rows)-1)) {?>
	<a href="javascript:rowAll(<?=$inventory_rows[$i]['id']?>,<?=$inventory_rows[$i]['roomid']?>,<?=$inventory_rows[$i]['rackid']?>,'delete');" title="delete this section">[-]</a>&nbsp;<span id="loader_id_delete_<?=$inventory_rows[$i]['id']?>">&nbsp;</span>
	<? }?>
	</td>
	<!-- <td align="center" width="16%"><?=$inventory_rows[$i]['column_count']?></td>
	 <td align="center" width="20%"><? if(empty($inventory_rows[$i]['cell_count'])) echo "0"; else echo $inventory_rows[$i]['cell_count'];?></td> -->
</tr>
<?	
	}
?>
</table>