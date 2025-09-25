<?php /* Smarty version 2.6.18, created on 2016-06-06 15:08:59
         compiled from batch_production/complete_batch.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'batch_production/complete_batch.tpl', 34, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/date_check_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/mkTime_date.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/validation_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php ob_start(); ?>
<form name="frmBatch" action="<?php echo $_SERVER['PHP_SELF']; ?>
" method="post" enctype="multipart/form-data">
	<input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>
" />
	<input type="hidden" name="batch_id" id="batch_id" value="<?php echo $_REQUEST['batch_id']; ?>
">
	<input type="hidden" name="batch_code" id="batch_code" value="<?php echo $this->_tpl_vars['basic_info']['batch_code']; ?>
">
	<input type="hidden" name="no_of_tags" id="no_of_tags" value="<?php echo $this->_tpl_vars['sql_batch_room']['no_of_tags']; ?>
">
	<input type="hidden" name="lot_no" id="lot_no" value="<?php echo $this->_tpl_vars['basic_info']['lot_no']; ?>
">
	<input type="hidden" name="expiry_date" id="expiry_date" value="<?php echo $this->_tpl_vars['basic_info']['expiry_date']; ?>
">
	<input type="hidden" name="item_name" id="item_name" value="<?php echo $this->_tpl_vars['basic_info']['item']; ?>
" />
	<input type="hidden" name="item_code" id="item_code" value="<?php echo $this->_tpl_vars['basic_info']['item_number']; ?>
" />
	<input type="hidden" name="item_size" id="item_size" value="<?php echo $this->_tpl_vars['basic_info']['item_size']; ?>
 <?php echo $this->_tpl_vars['basic_info']['name']; ?>
" />
	<input type="hidden" name="qty_per_pallet" id="qty_per_pallet" value="<?php echo $this->_tpl_vars['sql_batch_room']['qty_per_pallet']; ?>
">
	
		
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td align="right"><a href="completed_batch.php?batch_id=<?php echo $_REQUEST['batch_id']; ?>
&mode=print&batch_print_status=completed" target="_blank"><b><font color="#FF0000">Print</font></b></a></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="7">BATCH INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Batch Code</strong> : <?php echo $this->_tpl_vars['basic_info']['batch_code']; ?>
</p></td>
					<td><p><strong>Start Date</strong> : <?php echo ((is_array($_tmp=$this->_tpl_vars['sql_batch_room']['schedule_start_time'])) ? $this->_run_mod_handler('date_format', true, $_tmp, "%m-%d-%Y") : smarty_modifier_date_format($_tmp, "%m-%d-%Y")); ?>
</p></td>
					<td><p><strong>End Date</strong> : <?php echo ((is_array($_tmp=$this->_tpl_vars['sql_batch_room']['schedule_end_time'])) ? $this->_run_mod_handler('date_format', true, $_tmp, "%m-%d-%Y") : smarty_modifier_date_format($_tmp, "%m-%d-%Y")); ?>
</p></td>
					<td><p><strong>Qty Manufacture</strong> : <?php echo $this->_tpl_vars['basic_info']['item_qty']; ?>
</p></td>
					<td><p><strong>Lot Number</strong> : <?php echo $this->_tpl_vars['basic_info']['lot_no']; ?>
</p></td>	
				</tr>
				<tr>
					<td><p><strong>Exp. Date</strong> : <?php echo $this->_tpl_vars['basic_info']['expiry_date']; ?>
</p></td>
					<td><p><strong>Location</strong> : Room <?php echo $this->_tpl_vars['sql_batch_room']['room_name']; ?>
</p></td>
					<td><p><strong>Qty per Pallet</strong> : <?php echo $this->_tpl_vars['sql_batch_room']['qty_per_pallet']; ?>
</p></td>
					<td><p><strong>No. of Tags</strong> : <?php echo $this->_tpl_vars['sql_batch_room']['no_of_tags']; ?>
</p></td>
					<td align="center"><input type="button" onclick="javascript: return print_pallet_tags();" value="Print Pallet Tag" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="7">ITEM INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Item Name</strong> : <?php echo $this->_tpl_vars['basic_info']['item']; ?>
</p></td>
					<td><p><strong>Item No</strong> : <?php echo $this->_tpl_vars['basic_info']['item_number']; ?>
</p></td>
					<td><p><strong>Item Size</strong> : <?php echo $this->_tpl_vars['basic_info']['item_size']; ?>
 <?php echo $this->_tpl_vars['basic_info']['name']; ?>
</p></td>
					<td><p><strong>Final Item Size</strong> : <?php echo $this->_tpl_vars['basic_info']['final_item_size']; ?>
 <?php echo $this->_tpl_vars['basic_info']['name']; ?>
</p></td>
					<td><p><strong>UPC</strong> : <?php echo $this->_tpl_vars['basic_info']['upc_info']; ?>
</p></td>
					<td colspan="2"><p><strong>NDC</strong> : <?php echo $this->_tpl_vars['basic_info']['ndc_info']; ?>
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
				<tr>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Total Qty Req.</b></span></td>
                    <td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Materail Used');return false" onmouseout="hideTooltip()"><b>Used (U)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Wasted');return false" onmouseout="hideTooltip()"><b>Wasted (W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Total Used (U+W)</b></span></td>
                    <td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
		    <td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Deplete the current material');return false" onmouseout="hideTooltip()"><b>Yield(%)</b></span></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td colspan="3" align="center" style="line-height:24px;"><strong>Cost</strong></td>
						</tr>
						<tr>
							<td align="right" width="33%">
<a href="#" onmouseover="showTooltip(event,'Total inventory unit consumed');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Inventory Unit</a>
							</td>
							<td align="right" width="33%">
<a href="#" onmouseover="showTooltip(event,'Cost per unit');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Unit Cost</a>
							</td>
							<td align="right" width="33%">
<a href="#"  onmouseover="showTooltip(event,'Batch Actual Cost . Formula = Total unit used X Cost per unit');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;" title=""/>Actual Cost</a>
							</td>
						</tr>
					</table></td>
					
				</tr>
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
                          <td align="center">
                            <?php if ($this->_tpl_vars['all_bom']['inventory_qty_cu'] <= 0): ?>
			    <a class="thickbox" href="../batch_production/material_yield.php?material_code=<?php echo $this->_tpl_vars['all_bom']['mat_code']; ?>
&amp;height=250&amp;width=400">
                            <?php echo $this->_tpl_vars['all_bom']['total_yeild']; ?>
%
			    </a>
                            <?php else: ?>
                            <input type="button" name="btnBack" value=" Consumed " onclick="consumeMaterial('<?php echo $this->_tpl_vars['all_bom']['mat_code']; ?>
','<?php echo $this->_tpl_vars['basic_info']['pbid']; ?>
','<?php echo $this->_tpl_vars['basic_info']['batch_code']; ?>
','<?php echo $this->_tpl_vars['all_bom']['material_name']; ?>
');"/>
                            <?php endif; ?>
                          </td>
			  <td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td align="right" width="33%"><?php echo $this->_tpl_vars['all_bom']['total_converted']; ?>
 <?php echo $this->_tpl_vars['all_bom']['inventory_qty_unit']; ?>
</td>
							<td align="right" width="33%">$<?php echo $this->_tpl_vars['all_bom']['price']; ?>
</td>
							<td align="right" width="34%">$<?php echo $this->_tpl_vars['all_bom']['actual_cost']; ?>
</td>
						</tr>
					</table></td>
                      </tr>
                        <?php $this->assign('row_count', $this->_tpl_vars['row_count']+1); ?>
				<?php endforeach; endif; unset($_from); ?>
				<tr>
					<th colspan="11" style="text-align:right">Total Cost : $<?php echo $this->_tpl_vars['total_cost_of_batch']; ?>
</th>
				</tr>
			</table></td>
		</tr>
		<tr>
				<td>&nbsp;</td>
			</tr>
		<tr>
			<td>
				<table  width="100%" border="0" cellspacing="3" cellpadding="3" align="center" class="bodLogin">
	<!------------------------   Batch Document Section  --------------------->
	<tr>
		<td valign="middle"><table cellspacing="3" cellpadding="3" border="0">
		<?php if (! $this->_tpl_vars['all_id_label']): ?>
			<tr>
				<td>Final Batch Document</td>
			</tr>
			<tr>
				<td><table align="left" cellspacing="3" cellpadding="3" border="0">
					<tr>
						<td>Upload File* :</td>
						<td align="left"><input name="pdf_path" id="pdf_path" type="file"><br />(*Upload PDF,JPG,JPEG,GIF File)
					</tr>
					<tr>
						<td>Description* :</td>
						<td align="left"><input type="text" name="descr" id="descr" value=""  />
					</tr>
					<tr>
						<td>Revision Number* :</td>
						<td align="left"><input type="text" name="revision_no" id="revision_no" value="" />
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td><input name="btnBackedit" type="button" value="Save Final Batch Document" onclick="javascript: return checkPDFUpload();"></td>
					</tr>
				</table></td>
			</tr>
			
			<?php else: ?>
			<tr>
				<td>Final Batch Document</td>
			</tr>
			<tr>
				<td id="backLabelId" align="center"><table cellpadding="3" cellspacing="3" border="0" class="bodLogin">
				<tr bgcolor="#CCCCCC">
					<td  align="center"><strong>Uploaded Files</strong></td>
					<td  align="center"><strong>Uploaded On</strong></td>
					<td  align="center"><strong>Description</strong></td>
					<td  align="center"><strong>Revision Number</strong></td>
					<td  align="center"><strong>Uploaded By</strong></td>
				</tr>
				<?php if ($this->_tpl_vars['all_id_label']): ?>
				<?php $_from = $this->_tpl_vars['all_id_label']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['pricing'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['pricing']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['result_label']):
        $this->_foreach['pricing']['iteration']++;
?>
				<tr>
					<td align="center"><?php if ($this->_tpl_vars['result_label']['pdf_path'] != ""): ?><a href="../uploads/files/batch_document/<?php echo $this->_tpl_vars['result_label']['pdf_path']; ?>
" target="_blank" >download</a><?php endif; ?></td>
					<td align="center"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['result_label']['date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['descr']; ?>
</td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['revision_no']; ?>
</td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['modified_by']; ?>
</td>
				</tr>
				<?php endforeach; endif; unset($_from); ?>
				<?php else: ?>
				<tr>
					<td colspan="7" align="center">No Record found</td>
				</tr>
				<?php endif; ?>
				</table></td>
			</tr>
			<?php endif; ?>
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table></td>
	</tr>
	<!------------------------   Batch Document Section  --------------------->
</table>

			</td>
		</tr>
		
		<tr>
			<td>&nbsp;</td>
		</tr>
				<tr><td>&nbsp;</td></tr>
		
		<tr>
		    <td colspan="3" align="center">
			
			 <!-- <input type="button" name="btnBack" value="Back" onclick="javascript: location.href='finish_batch.php?batch_id=<?php echo $_REQUEST['batch_id']; ?>
&page_action=batch&color=D4&sub_color=D41&mode=edit'" /> -->
			 <input type="button" name="btnBack" value=" Cancel " style="color:grey;" disabled />
			 <input type="button" name="btnBack" value=" Save " style="color:grey;" disabled />
			 <input type="button" name="btnBack" value=" Finish " style="color:grey;" disabled />
			 <input type="button" name="btnBack" value=" Make Material " onclick="javascript: makeMaterial('<?php echo $_REQUEST['batch_id']; ?>
');" <?php if ($this->_tpl_vars['basic_info']['converted_to_material'] == 1): ?> style="color:grey;" disabled <?php endif; ?>/>
			
		    </td>
		</tr>
		<?php endif; ?>
		<tr><td>&nbsp;</td></tr>
		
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
</form>
<?php $this->_smarty_vars['capture']['finishproduction'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['finishproduction'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/finish_batch_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
