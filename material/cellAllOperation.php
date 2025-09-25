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
	$mt->save_cells($_REQUEST['mode']);
}
else
{
	$mt->save_cells($_REQUEST['mode']);
}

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

$select="$mt->INVENTORY_CELL.id,$mt->INVENTORY_CELL.roomid,$mt->INVENTORY_CELL.rackid,$mt->INVENTORY_CELL.rowid,$mt->INVENTORY_CELL.columnid,room_name,CONCAT(room_name,'',rack_number) AS rack_number,CONCAT(room_name,'',rack_number,'-',row_number) AS row_number,CONCAT(room_name,'',rack_number,'-',row_number,'',column_number) AS column_number,
CONCAT(room_name,'',rack_number,'-',row_number,'',column_number,'-',cell_name) AS cell_name";
$inventory_cells = $mt->select_result_set($table_name,"",$where,$select);

$page = $_GET['page'];
	
if(!empty($_REQUEST['row_per_page']))
{
	$row_per_page=$_REQUEST['row_per_page'];
}
else
{
	$row_per_page=$mt->row_per_page;
}
$pagedResults = new Paginated($inventory_cells,$row_per_page, $page);
$inventory_cells=$pagedResults->getResult();

?>
<table width="100%" cellpadding="0" cellspacing="0" border="0">
<?
	for($i=0;$i<count($inventory_cells);$i++)
	{
?>
<tr>
	<td align="center" width="16%"><?=$inventory_cells[$i]['room_name']?></td>
	<td align="center" width="16%"><?=$inventory_cells[$i]['rack_number']?></td>
	<!--td align="center" width="16%"><?=$inventory_cells[$i]['section_name']?></td-->
	<td align="center" width="16%"><?=$inventory_cells[$i]['row_number']?></td>
	<td align="center" width="16%"><?=$inventory_cells[$i]['column_number']?>
	<td align="center" width="20%"><?=$inventory_cells[$i]['cell_name']?>
	<? 
	if($i==(count($inventory_cells)-1)) 
	{
	?>
	<a href="javascript:cellAll(<?=$inventory_cells[$i]['id']?>,<?=$inventory_cells[$i]['roomid']?>,<?=$inventory_cells[$i]['rackid']?>,<?=$inventory_cells[$i]['rowid']?>,<?=$inventory_cells[$i]['columnid']?>,'delete');" title="delete this cell">[-]</a>&nbsp;<span id="loader_id_delete_<?=$inventory_cells[$i]['id']?>">&nbsp;</span>
	<? }?>
	</td>
</tr>
<?	
	}
?>
</table>