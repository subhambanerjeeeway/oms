<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

if(!empty($_REQUEST['roomid']))
{
	$mt=new material_inventory_location();
	
	
	$table_name="$mt->INVENTORY_CELL,$mt->INVENTORY_ROOM";
	$where="WHERE  $mt->INVENTORY_CELL.roomid=$mt->INVENTORY_ROOM.id
		AND $mt->INVENTORY_CELL.roomid='".$_REQUEST['roomid']."'";
	
	$select="loc_id_num,$mt->INVENTORY_CELL.id";
	$inventory_cell = $mt->select_result_set($table_name," order by loc_id_num ",$where,$select);
	
	if(!empty($inventory_cell[0]['loc_id_num']) && !empty($inventory_cell[0]['id']))
	{
	?>
	<select name="cid[]" id="cid[]" multiple="true">
	<?
		for($i=0;$i<count($inventory_cell);$i++)
		{
	?>
	<option value="<?=$inventory_cell[$i]['id']?>"><?=$inventory_cell[$i]['loc_id_num']?></option>
	<?	
		}
	?>
	</select>
<?
	}
	else
	{
		echo "No Location Found";
	}
}
?>