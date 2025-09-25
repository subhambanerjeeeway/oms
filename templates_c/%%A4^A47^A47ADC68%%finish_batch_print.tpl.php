<?php /* Smarty version 2.6.18, created on 2016-06-06 14:50:51
         compiled from batch_production/finish_batch_print.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'config_load', 'batch_production/finish_batch_print.tpl', 1, false),array('modifier', 'date_format', 'batch_production/finish_batch_print.tpl', 35, false),)), $this); ?>
<?php echo smarty_function_config_load(array('file' => 'config1.conf.txt'), $this);?>

<title>Batch Print</title>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
<?php ob_start(); ?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td align="center">
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/admin_xlogo.gif" border="0">
				<br>
			<?php if ($_REQUEST['batch_print_status'] == 'planned'): ?>
			       <strong>(Planned Stage)</strong>
			<?php else: ?>
				<strong>(Completed Stage)</strong>
			<?php endif; ?>
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="5">BATCH INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Batch Code</strong> : <span style="font-size: large;"><?php echo $this->_tpl_vars['basic_info']['batch_code']; ?>
</span></p></td>
					<td colspan="2"><p><strong>Lot Number</strong> : <span style="font-size: large;"><?php echo $this->_tpl_vars['basic_info']['lot_no']; ?>
</span></p></td>
					<td colspan="2"><p><strong>Exp Date</strong> : <span style="font-size: large;"><?php echo $this->_tpl_vars['basic_info']['expiry_date']; ?>
</span></p></td>
				</tr>
				<tr>
					<td><p><strong>Qty</strong> : <?php echo $this->_tpl_vars['basic_info']['item_qty']; ?>
</p></td>
					<td><p><strong>Start Date</strong> : <?php echo ((is_array($_tmp=$this->_tpl_vars['sql_batch_room']['schedule_start_time'])) ? $this->_run_mod_handler('date_format', true, $_tmp, "%m-%d-%Y") : smarty_modifier_date_format($_tmp, "%m-%d-%Y")); ?>
</p></td>
					<td><p><strong>End Date</strong> : <?php echo ((is_array($_tmp=$this->_tpl_vars['sql_batch_room']['schedule_end_time'])) ? $this->_run_mod_handler('date_format', true, $_tmp, "%m-%d-%Y") : smarty_modifier_date_format($_tmp, "%m-%d-%Y")); ?>
</p></td>
					<td><p><strong>Location</strong> : Room <?php echo $this->_tpl_vars['sql_batch_room']['room_name']; ?>
</p></td>
					<td><p><strong>Line</strong> : <?php echo $this->_tpl_vars['sql_batch_room']['plname']; ?>
</p></td>
					
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="6">ITEM INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Item Name</strong> : <?php echo $this->_tpl_vars['basic_info']['item']; ?>
</p></td>
					<td><p><strong>Item No</strong> : <?php echo $this->_tpl_vars['basic_info']['item_number']; ?>
</p></td>
					<!-- <td><p><strong>Item Desc</strong> : <?php echo $this->_tpl_vars['basic_info']['descr']; ?>
</p></td> -->
					<td><p><strong>Item Size</strong> : <?php echo $this->_tpl_vars['basic_info']['item_size']; ?>
 <?php echo $this->_tpl_vars['basic_info']['name']; ?>
</p></td>
					<td><p><strong>Final Item Size</strong> : <?php echo $this->_tpl_vars['basic_info']['final_item_size']; ?>
 <?php echo $this->_tpl_vars['basic_info']['name']; ?>
</p></td>
					<td><p><strong>UPC</strong> : <?php echo $this->_tpl_vars['basic_info']['upc_info']; ?>
</p></td>
					<td><p><strong>NDC</strong> : <?php echo $this->_tpl_vars['basic_info']['ndc_info']; ?>
</p></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<?php if ($this->_tpl_vars['all_bom']): ?>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="11">BOM INFORMATION</th>
				</tr>
				<?php if ($_REQUEST['batch_print_status'] == 'planned'): ?>
				<tr>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Qty Required</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Materail Used');return false" onmouseout="hideTooltip()"><b>Used (U)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Wasted');return false" onmouseout="hideTooltip()"><b>Wasted (W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Total Used (U+W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Material Location</b></span></td>
				</tr>
				<?php else: ?>
				<tr>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Qty Required</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Materail Used');return false" onmouseout="hideTooltip()"><b>Used (U)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Wasted');return false" onmouseout="hideTooltip()"><b>Wasted (W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Total Used (U+W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Yeild %');return false" onmouseout="hideTooltip()"><b>Yeild (%)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Material Location</b></span></td>
				</tr>
				<?php endif; ?>
				<?php $this->assign('raw_mat_count', 0); ?>
				<?php $this->assign('pack_mat_count', 0); ?>
				<?php $this->assign('label_mat_count', 0); ?>
                    <?php $this->assign('row_count', 0); ?>
				<?php $_from = $this->_tpl_vars['all_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['all_bom'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['all_bom']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['all_bom']):
        $this->_foreach['all_bom']['iteration']++;
?>
				  <?php if ($this->_tpl_vars['all_bom']['material_type'] == 'P' && $this->_tpl_vars['pack_mat_count'] == 0): ?>
				  <tr bgcolor="#cc99ff">
					  <td colspan="11"><b>Package Materials</b></td>
				  </tr>
				  <?php $this->assign('pack_mat_count', $this->_tpl_vars['pack_mat_count']+1); ?>
				  <?php elseif (( ( $this->_tpl_vars['all_bom']['material_type'] == 'R' || $this->_tpl_vars['batch_material']['material_type'] == '' ) && $this->_tpl_vars['raw_mat_count'] == 0 )): ?>
				  <tr bgcolor="#cc99ff">
					  <td colspan="11"><b>Raw Materials</b></td>
				  </tr>
				  <?php $this->assign('raw_mat_count', $this->_tpl_vars['raw_mat_count']+1); ?>
				  <?php elseif ($this->_tpl_vars['all_bom']['material_type'] == 'L' && $this->_tpl_vars['label_mat_count'] == 0): ?>
				  <tr bgcolor="#cc99ff">
					  <td colspan="11"><b>Label Materials</b></td>
				  </tr>
				  <?php $this->assign('label_mat_count', $this->_tpl_vars['label_mat_count']+1); ?>
				  <?php endif; ?>
                        <?php $this->assign('reminder', $this->_tpl_vars['row_count']%2); ?>
			<?php if ($_REQUEST['batch_print_status'] == 'planned'): ?>
				<tr bgcolor="<?php if ($this->_tpl_vars['reminder'] > 0): ?>#ffffff<?php else: ?>#edeceb<?php endif; ?>">
				  <td><?php echo $this->_tpl_vars['all_bom']['mat_master_id']; ?>
</td>
				  <td><?php echo $this->_tpl_vars['all_bom']['material_name']; ?>
&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/<?php echo $this->_tpl_vars['all_bom']['pdf_path']; ?>
')"><?php if ($this->_tpl_vars['all_bom']['pdf_path']): ?> (<?php echo $this->_tpl_vars['all_bom']['revision_no']; ?>
)<?php endif; ?></a></td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['qty_to_run_batch']; ?>
 <?php echo $this->_tpl_vars['all_bom']['qty_to_run_batch_unit']; ?>
</td>
				  <td><?php echo $this->_tpl_vars['all_bom']['mat_code']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['inventory_qty_cu']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['used_qty']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['wasted_qty']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['total_used_qty']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td>
				      <?php if ($this->_tpl_vars['all_bom']['loc_id_num'] != ''): ?>
				      <?php $_from = $this->_tpl_vars['all_bom']['location']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['loc_info'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['loc_info']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['loc_info']):
        $this->_foreach['loc_info']['iteration']++;
?>
					  <?php if (($this->_foreach['loc_info']['iteration']-1) > 0): ?> || <?php endif; ?><b><?php echo $this->_tpl_vars['loc_info']['loc_id_num']; ?>
</b>
				      <?php endforeach; endif; unset($_from); ?>
				      <?php else: ?>
					Not Provided
				      <?php endif; ?>
				  </td>
				</tr>
			<?php else: ?>
				<tr bgcolor="<?php if ($this->_tpl_vars['reminder'] > 0): ?>#ffffff<?php else: ?>#edeceb<?php endif; ?>">
				  <td><?php echo $this->_tpl_vars['all_bom']['mat_master_id']; ?>
</td>
				  <td><?php echo $this->_tpl_vars['all_bom']['material_name']; ?>
&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/<?php echo $this->_tpl_vars['all_bom']['pdf_path']; ?>
')"><?php if ($this->_tpl_vars['all_bom']['pdf_path']): ?> (<?php echo $this->_tpl_vars['all_bom']['revision_no']; ?>
)<?php endif; ?></a></td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['qty_to_run_batch']; ?>
 <?php echo $this->_tpl_vars['all_bom']['qty_to_run_batch_unit']; ?>
</td>
				  <td><?php echo $this->_tpl_vars['all_bom']['mat_code']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['used_qty']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['wasted_qty']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['total_used_qty']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right"><?php echo $this->_tpl_vars['all_bom']['inventory_qty_cu']; ?>
 <?php echo $this->_tpl_vars['all_bom']['bom_qty_per_item_unit']; ?>
</td>
				  <td align="right">
					<?php if ($this->_tpl_vars['all_bom']['inventory_qty_cu'] <= 0): ?>
					<?php echo $this->_tpl_vars['all_bom']['total_yeild']; ?>
%
					<?php else: ?>
					N/A
					<?php endif; ?>
			    </a></td>
				  <td>
				      <?php if ($this->_tpl_vars['all_bom']['loc_id_num'] != ''): ?>
				      <?php $_from = $this->_tpl_vars['all_bom']['location']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['loc_info'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['loc_info']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['loc_info']):
        $this->_foreach['loc_info']['iteration']++;
?>
					  <?php if (($this->_foreach['loc_info']['iteration']-1) > 0): ?> || <?php endif; ?><b><?php echo $this->_tpl_vars['loc_info']['loc_id_num']; ?>
</b>
				      <?php endforeach; endif; unset($_from); ?>
				      <?php else: ?>
					Not Provided
				      <?php endif; ?>
				  </td>
				</tr>
			<?php endif; ?>
                        <?php $this->assign('row_count', $this->_tpl_vars['row_count']+1); ?>
				<?php endforeach; endif; unset($_from); ?>
			</table></td>
		</tr>	
		
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr><td>&nbsp;</td></tr>
		<?php endif; ?>		
	</table>
	<fieldset>
		<table width="100%">
			<tr>
				<td align="center"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			</tr>
		</table>
	</fieldset>
<?php $this->_smarty_vars['capture']['finishbatchprint'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['finishbatchprint'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script language="JavaScript">
	window.print();
</script>