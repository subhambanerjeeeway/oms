<?
error_reporting(2039);
ob_start();

include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";



$db=new common_class_function();

if($_REQUEST['action_type']=="fetch_material")
{
	$item_id=$_REQUEST['item_id'];
	if($item_id!='')
	{
		$item_deatils=$db->select_single_rs("$db->ITEM_MASTER im,$db->COSTBASIS_MASTER cm","*","where im.item_unit_id=cm.id AND im.id='$item_id'");

		$sql_bom=$db->select_result_set("$db->MATERIAL_MASTER mm,$db->MATERIAL_CATEGORY_MASTER mcm,$db->ITEM_MASTER im,$db->BOM bm left join $db->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by mcm.category_type DESC","where mcm.id=mm.material_category_id and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$item_id."'","bm.id as bomid,bm.qty,bm.unit_id,bm.material_master_id,material_type");
	?>	
	<table width="100%" id="tab1" cellspacing="2" cellpadding="3">
	<tr bgcolor="#999999">
		<td nowrap="true"><b>Select</b></td>
		<td nowrap="true"><b>Mat Id</b></td>
		<td nowrap="true"><b>Material Name</b></td>
		<td nowrap="true"><b>Material Code</b></td>
		<td nowrap="true"><b>Exp. Date</b></td>
		<td nowrap="true"><b>Location ID</b></td>
		<td nowrap="true"><b>Inventory</b></td>
		<td nowrap="true"><b>Pending QC</b></td>
		<td nowrap="true"><b>Pending Receive</b></td>
		<td nowrap="true"><b>BOM QTY Per Item</b></td>
		<td nowrap="true"><b>QTY To Run Batch</b></td>
		<td nowrap="true"><b>Shortfall/excess</b></td>
	</tr>
	<?php
	if($sql_bom)
	{
		$pack_mat_count=0;
		$raw_mat_count=0;
		$label_mat_count=0;

		foreach($sql_bom as $result)
		{
			$count_exist=$count_exist+1;
			$total_qty=0;

			$material_master_id=$result['material_master_id'];

			$material_Basic_info=$db->select_single_rs("$db->MATERIAL_MASTER mm,$db->MATERIAL_CATEGORY_MASTER mcm","*","where mcm.id=mm.material_category_id and mm.id='$material_master_id' ","mm.id as mmid,mm.material_name,mm.material_category_id,mcm.category_name");
			

			if($material_Basic_info['material_category_id']!='8' && $material_Basic_info['material_category_id']!='9')
			{
				$purchase_order_material=$db->select_result_set("$db->PO_MATERIALS pm","","where pm.material_id='$material_master_id'","pm.qty_ordered");
				if($purchase_order_material)
				{
					foreach($purchase_order_material as $p_material)
					{
						$total_qty=$total_qty+$p_material['qty_ordered'];
					}
				}

				$material_info=$db->select_result_set("$db->MATERIAL_RECEIVE mr","","where mr.material_master_id='$material_master_id' ORDER BY date_received DESC","mr.id as mrid,mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qty_accepted,mr.qc_status,mr.po_id,mr.sold_out,mr.inventory_qty,mr.exp_date,mr.delivery_receiver_id");
								
				if($material_info)
				{
					foreach($material_info as $result_info)
					{
						$count_i=$count_i+1;
						$total_qty_rec=$result_info['qty_received'];
						$po_number=$result_info['po_id'];
						
						
						$po_material_unit=$db->select_single_rs("$db->PO_MATERIALS pm,$db->COSTBASIS_MASTER cbm","cbm.name,cbm.unitType","where pm.material_id='$material_master_id' AND pm.po_id='$po_number' and pm.cost_basis_id=cbm.id");
		
						$tot_received=$db->select_result_set("$db->MATERIAL_RECEIVE mr","","where mr.po_id='$po_number'","sum(mr.qty_received) as tot_received");
						
						foreach($tot_received as $val_tot)
						{
							$total_rec=$val_tot['tot_received'];
						}
						
						$sql_qty_invent=$db->select_single_rs("$db->BATCH_INVENTORY_QTY ","sum(converted_qty)as pro_qty"," where material_code ='".$result_info['material_code']."'");

						$sql_location_info=$db->select_single_rs("$db->INVENTORY_CELL ","loc_id_num"," where material_code ='".$result_info['material_code']."'");

					if(($result['material_type']=='R' || $result['material_type']=='G') && $raw_mat_count==0)
					{
					?>
					<tr bgcolor="#cc99ff">
						<td colspan="12"><b>Raw Materials</b></td>
					</tr>
					<? 
						$raw_mat_count++;
					}
					elseif($result['material_type']=='P' && $pack_mat_count==0)
					{
					?>
					<tr bgcolor="#cc99ff">
						<td colspan="12"><b>Packaging Materials</b></td>
					</tr>
					<?
						$pack_mat_count++;
					}
					elseif($result['material_type']=='L' &&  $label_mat_count==0)
					{
					?>
					<tr bgcolor="#cc99ff">
						<td colspan="12"><b>Label Materials</b></td>
					</tr>
					<?
						$label_mat_count++;
					}
					if($result['set_active']==1) 
					{
						if($count_primary == 0)	
						{
							$count_primary=1;
					?>
					<?php
						}
					?>
					<tr id="<?php echo $row_val;?>">
					<? 
					}
					else
					{
						if($count_secondary == 0)	
						{
					?>
					<?php 
						$count_secondary++;
						}
					?>
					<tr id="<?php echo $row_val;?>">
					<? 
					}
					?>
						<td><input type="checkbox" name="rad_button<?php echo $row_val;?>" id="rad_button<?=$row_val?>" value="<?=$result_info['material_code']?>"  title="Please check it if this material is required in this batch otherwise uncheck it." onclick="javascript: getBatchQuantityShortFalls();waitAndShowLoadingImage('short_mat_list','short_mat_list_id');"/></td>
						<td nowrap="true"><?=$material_master_id?><input type="hidden" name="mat_master_id<?php echo $row_val;?>" id="mat_master_id<?php echo $row_val;?>" value="<?=$material_master_id?>" /></td>
						<td nowrap="true"><?=$material_Basic_info['material_name']?>
						<input type="hidden" name="mat_name<?php echo $row_val;?>" id="mat_name<?php echo $row_val;?>" value="<?=$material_Basic_info['material_name']?>" /></td>
						<td nowrap="true"><a href="../shipments/material_receive.php?material_receive_id=<?=$result_info['mrid']?>&material_id=<?=$result_info['material_master_id']?>&delivery_id=<?=$result_info['delivery_receiver_id']?>" target="_BLANK"><?=$result_info['material_code']?></a><input type="hidden" name="mat_code<?php echo $row_val;?>" id="mat_code<?php echo $row_val;?>" value="<?=$result_info['material_code']?>" />
						<input type="hidden" name="material_type<?php echo $row_val;?>" id="material_type<?php echo $row_val;?>" value="<?=$result['material_type']?>">
						<?php 
						if($primary==0)
						{
							$str2=$result_info['material_code'];
							$field_name="batch_code";
							$table_name="plan_batch_basic_info";
							$where="where batch_code like '$str2%'";
							$orderBy="order by batch_code";
							$batch_code_res=$db->select_result_set($table_name,$orderBy,$where,$field_name);
							if(!empty($batch_code_res))
							{
								foreach($batch_code_res as $v)
								{	
									
									$chk_batch_code_cancelled=preg_replace("/(\d+)(\w{2})(\w*)/","$3",$v['batch_code']);
									$chk_batch_code=preg_replace("/(\d+)(\w{2})(\w*)/","$1$2",$v['batch_code']);
									if($chk_batch_code_cancelled=="C")
									{
										$field_name="count(*) as count";
										$table_name="plan_batch_basic_info";
										$where="where batch_code='$chk_batch_code'";
										$batch_code_count=$db->select_single_rs($table_name,$field_name,$where);
										if($batch_code_count[0]['count']==0)
										{
											$batch_code=$chk_batch_code;
											break;
										}
										
									}
								}
							}
							
							if(empty($batch_code))
							{
								$field_name="batch_code";
								$table_name="plan_batch_basic_info";
								$where="where batch_code like '$str2%'";
								$max_batch_code=$db->select_max_rs($table_name,$field_name,$where);
								if(!empty($max_batch_code))
								{
									$extn_code=preg_replace("/(\d+)(\w{1})(\w*)/","$3",$max_batch_code);
									if(empty($extn_code))
									{
										$extn_code="1";
									}
									elseif($extn_code=="9")
									{
										$extn_code="A";
									}
									else
									{
										$extn_code=chr(ord($extn_code)+1);
									}
									$batch_code=preg_replace("/(\d+)(\w{1})(\w*)/","$1$2",$max_batch_code).$extn_code;
								}
								else
								{
									$batch_code=$str2."0";
								}
							
							}
							$pri_mat_code=$batch_code;
							$primary++;
						}
						?>
						</td>
						<td nowrap="true"><? if(!empty($result_info['exp_date'])) echo date("m-d-Y",$result_info['exp_date']); else echo "Not Specified "?></td>
						<td><font color="red"><?=$sql_location_info['loc_id_num']?></font></td>
						<td nowrap="true"> 
						<?php 
							if($result_info['qc_status']!=1)
							{ 
							?>
								<input type="text" name="inventory_qty<?php echo $row_val;?>" id="inventory_qty<?php echo $row_val;?>" value="<?=round($result_info['qty_received']-$sql_qty_invent['pro_qty']);?>" readonly="" size="11" /><?php echo $po_material_unit['name'];?>
							<?php
							}
							else
							{
							?>
								<input type="text" name="inventory_qty<?php echo $row_val;?>" id="inventory_qty<?php echo $row_val;?>" value="0" readonly="" size="11" /><?php echo $po_material_unit['name'];?>
							<?php 
							}
							?>
							<input type="hidden" name="inventory_qty_unit<?php echo $row_val;?>" id="inventory_qty_unit<?php echo $row_val;?>" value="<?=strtolower($po_material_unit['name'])?>"  readonly="" size="9"/><input type="hidden" name="inv_unit_type<?php echo $row_val;?>" id="inv_unit_type<?php echo $row_val;?>" value="<?=$po_material_unit['unitType']?>"  readonly="" size="9"/>
						
						</td>
						<td nowrap="true"><?php 
							if($result_info['qc_status']==1)
							{ 
						?>
								<input type="text" name="qc_qty<?php echo $row_val;?>" id="qc_qty<?php echo $row_val;?>" value="<?=round($result_info['qty_received'])?>"  readonly="" size="11"/>
							<?php
							}
							else
							{
							?>
								<input type="text" name="qc_qty<?php echo $row_val;?>" id="qc_qty<?php echo $row_val;?>" size="11" value="0" readonly="" />
							<?php 
							}
							?></td>
						<td nowrap="true">
						<?php 
						if($result_info['qty_ordered'] > $result_info['qty_accepted'])
						{ 
						?>
							<input type="text" name="pending_receive_qty<?php echo $row_val;?>" id="pending_receive_qty<?php echo $row_val;?>" value="<?=round($result_info['qty_ordered']-$result_info['qty_accepted'])?>" readonly="" size="11"/>
						<?php
						}
						else
						{
						?> 
							<input type="text" name="pending_receive_qty<?php echo $row_val;?>" id="pending_receive_qty<?php echo $row_val;?>" value="0" readonly="" size="11" /> <?php 
						}
						?></td>
						<td nowrap="true">
						<input type="text" name="bom_qty_per_item<?php echo $row_val;?>" id="bom_qty_per_item<?php echo $row_val;?>" value="<?=$result['qty']?>"  size="9"/>
						<input type="hidden" name="bom_qty_per_item_hidden<?php echo $row_val;?>" id="bom_qty_per_item_hidden<?php echo $row_val;?>" value="<?=$result['qty']?>"  size="9"/>
						<?php
						$sql_bom_qty_inv=$db->select_single_rs("$db->COSTBASIS_MASTER","name,unitType"," where id='".$result['unit_id']."'");

						if($sql_bom_qty_inv['name']!="" )
						{
							echo $bom_unit_name=$sql_bom_qty_inv['name'];
							$bom_unit_cal=$sql_bom_qty_inv['unitType'];
						}
						else
						{
							echo $bom_unit_name="unit";
							$bom_unit_cal="Unit";
						}
						?>
						<input type="hidden" name="bom_qty_per_item_unit<?php echo $row_val;?>" id="bom_qty_per_item_unit<?php echo $row_val;?>" value="<?=$bom_unit_name?>"  readonly="" size="9"/></td>
						<td nowrap="true"><input type="text" name="qty_to_run_batch<?php echo $row_val;?>" id="qty_to_run_batch<?php echo $row_val;?>" value="" readonly="" size="15" /><?php echo $bom_unit_name;?><input type="hidden" name="qty_to_run_batch_unit<?php echo $row_val;?>" id="qty_to_run_batch_unit<?php echo $row_val;?>" value="<?php echo $bom_unit_name;?>"/></td>
						<td nowrap="true"><input type="text" name="short_or_excess<?php echo $row_val;?>" id="short_or_excess<?php echo $row_val;?>" value="" readonly="" /><?php echo $po_material_unit['name'];?><input type="hidden" id="short_or_excess_unit<?php echo $row_val;?>" name="short_or_excess_unit<?php echo $row_val;?>" value="<?php echo $po_material_unit['name'];?>"><input type="hidden" name="status_short<?php echo $row_val;?>" id="status_short<?php echo $row_val;?>" value="" readonly="" /></td>
					</tr>
					<?
						$row_val=$row_val+1;
					}
				}//  END OF FOREACH
			}
		}// MAIN FIRST FOREACH
		?>
		<input type="hidden" name="number_of_row" id="number_of_row" value="<?php echo $row_val;?>" />
		<?php
		if($count_exist==0)
		{
		?>
		<tr>
			<td colspan="12" style="color:#FF0000;">No Material received for this Item</td>
		</tr>
		<?php 
		}
	}
?>
</table>
<?php
	}
	$str = ob_get_clean();
	echo $str."^".$pri_mat_code."^".$item_deatils['item_size']."^".$item_deatils['name']."^".$item_deatils['item_unit_id']."^".$item_deatils['item_number']."^".$item_id;	
}
?>