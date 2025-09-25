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
	$mt->save_cols($_REQUEST['mode']);
}
else
{
	if($_REQUEST['mode']=="add")
	{
		$_REQUEST['colid']=$mt->save_cols($_REQUEST['mode']);
		$mt->save_cells($_REQUEST['mode']);
	}
	else
	{
		$mt->save_cols($_REQUEST['mode']);
	}
}

$table_name="$mt->INVENTORY_RACK,$mt->INVENTORY_ROOM,$mt->INVENTORY_ROW,$mt->INVENTORY_COLUMN";

$where="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
	AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
	AND $mt->INVENTORY_ROW.id=$mt->INVENTORY_COLUMN.rowid
	AND $mt->INVENTORY_COLUMN.roomid='".$_REQUEST['roomid']."'
	AND $mt->INVENTORY_COLUMN.rackid='".$_REQUEST['rackid']."'
	AND $mt->INVENTORY_COLUMN.rowid='".$_REQUEST['rowid']."'";

$select="$mt->INVENTORY_COLUMN.id,$mt->INVENTORY_COLUMN.roomid,$mt->INVENTORY_COLUMN.rackid,$mt->INVENTORY_COLUMN.rowid,room_name,CONCAT(room_name,'',rack_name) AS rack_number,CONCAT(room_name,'',rack_name,'-',row_number) AS row_number,CONCAT(room_name,'',rack_name,'-',row_number,'',column_name) AS column_number,
cell_count";
$inventory_col = $mt->select_result_set($table_name,"",$where,$select);

$page = $_GET['page'];
	
if(!empty($_REQUEST['row_per_page']))
{
	$row_per_page=$_REQUEST['row_per_page'];
}
else
{
	$row_per_page=$mt->row_per_page;
}
$pagedResults = new Paginated($inventory_col,$row_per_page, $page);
$inventory_cols=$pagedResults->getResult();

?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
<?
	for($i=0;$i<count($inventory_cols);$i++)
	{
?>
<tr>
	<td align="center" width="16%"><?=$inventory_cols[$i]['room_name']?></td>
	<td align="center" width="16%"><?=$inventory_cols[$i]['rack_number']?></td>
	<!--td align="center" width="16%"><?=$inventory_cols[$i]['section_name']?></td-->
	<td align="center" width="16%"><?=$inventory_cols[$i]['row_number']?></td>
	<td align="center" width="16%">
	<!-- <a href="cell_list.php?roomid=<?=$inventory_cols[$i]['roomid']?>&rackid=<?=$inventory_cols[$i]['rackid']?>&rowid=<?=$inventory_cols[$i]['rowid']?>&colid=<?=$inventory_cols[$i]['id']?>"><?=$inventory_cols[$i]['column_number']?></a> -->
	<?=$inventory_cols[$i]['column_number']?>
	<? if($i==(count($inventory_cols)-1)) {?>
	<a href="javascript:colAll(<?=$inventory_cols[$i]['id']?>,<?=$inventory_cols[$i]['roomid']?>,<?=$inventory_cols[$i]['rackid']?>,<?=$inventory_cols[$i]['rowid']?>,'delete');" title="delete this column">[-]</a>&nbsp;<span id="loader_id_delete_<?=$inventory_cols[$i]['id']?>">&nbsp;</span>
	<? }?>
	</td>
	<!-- <td width="20%" align="center"><?=$inventory_cols[$i]['cell_count']?></td> -->
</tr>
<?
	}
?>
</table>