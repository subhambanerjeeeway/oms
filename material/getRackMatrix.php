<?
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$mt=new material_inventory_location();

if(!empty($_REQUEST['rackid']))
{
	$table_name_rack="$mt->INVENTORY_ROOM,$mt->INVENTORY_RACK";

	$where_rack="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
		     AND $mt->INVENTORY_RACK.id='".$_REQUEST['rackid']."'
		     ORDER BY $mt->INVENTORY_RACK.id DESC";

	$select_rack="rack_number,$mt->INVENTORY_RACK.id";
	
	$inventory_rack = $mt->select_result_set($table_name_rack,"",$where_rack,$select_rack);

?>
###<table width="900px" cellpadding="0" cellspacing="0" style="border:2px solid #000;">
<?
	$rackCount=0;
	for($i=0;$i<count($inventory_rack);$i++)
	{
		$table_name_row="$mt->INVENTORY_ROOM,$mt->INVENTORY_RACK,$mt->INVENTORY_ROW";
		$where_row="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
			    AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
			    AND $mt->INVENTORY_ROW.rackid='".$inventory_rack[$i]['id']."'
			    ORDER BY $mt->INVENTORY_ROW.id DESC";

		$select_row="row_number,$mt->INVENTORY_ROW.id,column_count";
		$inventory_row=$mt->select_result_set($table_name_row,"",$where_row,$select_row);
		if(is_array($inventory_row))
		{
			for($k=0;$k<count($inventory_row);$k++)
			{
			      $table_name_col="$mt->INVENTORY_ROOM,$mt->INVENTORY_RACK,$mt->INVENTORY_ROW,$mt->INVENTORY_COLUMN";
	
			      $where_col="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
				      AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
				      AND $mt->INVENTORY_ROW.id=$mt->INVENTORY_COLUMN.rowid
				      AND $mt->INVENTORY_COLUMN.rackid='".$inventory_rack[$i]['id']."'
				      AND $mt->INVENTORY_COLUMN.rowid='".$inventory_row[$k]['id']."' 
				      ORDER BY $mt->INVENTORY_COLUMN.id";
      
			      $select_col="$mt->INVENTORY_COLUMN.id,room_name,rack_number,row_number,column_number";
			      $inventory_col=$mt->select_result_set($table_name_col,"",$where_col,$select_col);
			      ?>
			      <tr>
				  <td>
				      <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #000;">
					  <tr>
			      <?
			      $countCol=0;
			      for($l=0;$l<count($inventory_col);$l++)
			      {
				      if(!empty($inventory_col[$l]['column_number']))
				      {
			      ?>
					    <td valign="top" align="center" <? if($countCol!=(count($inventory_col)-1)) {?> style="border-right:1px solid #000;" <? }?>>
					      <table align="center" width="100%" cellpadding="0" cellspacing="0">
						<tr>
						<?
						$table_name_cell="$mt->INVENTORY_ROOM,$mt->INVENTORY_RACK,$mt->INVENTORY_ROW,$mt->INVENTORY_COLUMN,$mt->INVENTORY_CELL";

						$where_cell="WHERE $mt->INVENTORY_ROOM.id=$mt->INVENTORY_RACK.roomid
							AND $mt->INVENTORY_RACK.id=$mt->INVENTORY_ROW.rackid
							AND $mt->INVENTORY_ROW.id=$mt->INVENTORY_COLUMN.rowid
							AND $mt->INVENTORY_COLUMN.id=$mt->INVENTORY_CELL.columnid
							AND $mt->INVENTORY_CELL.rackid='".$inventory_rack[$i]['id']."'
							AND $mt->INVENTORY_CELL.rowid='".$inventory_row[$k]['id']."'
							AND $mt->INVENTORY_CELL.columnid='".$inventory_col[$l]['id']."' 
							ORDER BY $mt->INVENTORY_CELL.id";
			
						$select_cell="$mt->INVENTORY_CELL.loc_id_num,cell_name,$mt->INVENTORY_CELL.is_available,$mt->INVENTORY_CELL.material_code";
						$inventory_cell=$mt->select_result_set($table_name_cell,"",$where_cell,$select_cell);

							$countCell=0;
							for($m=0;$m<count($inventory_cell);$m++)
							{
								if(!empty($inventory_cell[$m]['cell_name']))
								{
									?>
							<td height="30px" align="center" <? if($countCell!=(count($inventory_cell)-1)) {?>style="border-right:1px solid #000;" <? }?>>
									
										&nbsp;<font color="red"><strong><?=$inventory_cell[$m]['loc_id_num'];?></strong></font>&nbsp;<br>
										<?
										
										$material_html=array();
										$material_codes=explode(",",$inventory_cell[$m]['material_code']);
										
										foreach($material_codes as $material_code)
										{
										
										$table_material_receive="$mt->MATERIAL_RECEIVE";

										$where_material_receive="WHERE  $mt->MATERIAL_RECEIVE.material_code='".$material_code."'";
							
										$select_material_receive="*";
	
										$material_receive=$mt->select_result_set($table_material_receive,"",$where_material_receive,$select_material_receive);
										
										$material_html[]="<strong><a title='Material Code : {$material_code}' href='../shipments/material_receive.php?material_receive_id={$material_receive[0]['id']}&material_id={$material_receive[0]['material_master_id']}&delivery_id={$material_receive[0]['delivery_receiver_id']}' target='_blank'><font color='black'>{$material_code}</font></a></strong>";
									
										}
										
										echo implode(" , ",$material_html);
										
									?>
							</td>
						<?
								}
								else	
								{
						?>
								<td align="center" style="border-right:2px solid #000;border-left:2px solid #000;border-top:2px solid #000;">No Cell Found</td>	
						<?
								}
								$countCell++;
							}
						?>
						</tr>
					</table>
				</td>
			      <?
				      }
			      }
			      ?>
				      </tr>
				    </table>
				  </td></tr>
			      <?
			}
		}
		
	}
?>
<table>
<?php
	echo "###".$_REQUEST['rackid'];
}
?>