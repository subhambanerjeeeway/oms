<?php /* Smarty version 2.6.18, created on 2016-06-06 14:39:22
         compiled from batch_production/common_batch.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_time_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php ob_start(); ?>
<div align="center" id="ffh">
	<fieldset>
		<legend>Batch Search</legend>
		<form name="frm_common_batch" id="frm_common_batch" method="post" action="common_batch.php?batch_status=<?php echo $_REQUEST['batch_status']; ?>
">
			<div name="frmCommon" id="frmCommon" action="common_batch.php" method="post">
			<input type="hidden" name="mode" id="mode" value="search" />
			<table width="90%" cellspacing="3" cellpadding="3" border="0" align="center">
				<tbody>
					<tr>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head"><input type="submit" value="Search" id="" />&nbsp;<input type="submit" name="viewall" value=" View All " ></td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Batch Code</strong></td>
						<td align="left" class="head"><div id="txtAreabatchcode" >
							<input type="text" name="batch_code" id="batch_code" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_batch_code','vendor_master','pbbi.batch_code',this.value,'batch_code','txtAreabatchcode','common_batch_search');">
							<input type="hidden"  id='batch_code_idval'  name='batch_code_idval' value="" />
							</div>
							<div id="search_batch_code" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Lot No.</strong></td>
						<td align="left" class="head"><div id="txtArealotno" >
							<input type="text" name="lot_no" id="lot_no" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_lot_no','vendor_master','pbbi.lot_no',this.value,'lot_no','txtArealotno','common_batch_search');">
							<input type="hidden"  id='lot_no_idval'  name='lot_no_idval' value="" />
							</div>
							<div id="search_lot_no" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Item Name</strong></td>
						<td align="left" class="head"><div id=txtArea >
							<input type="text" name="item" id="item" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_item_name','vendor_master','im.item',this.value,'item','txtArea','common_batch_search');">
							<input type="hidden"  id='item_idval'  name='item_idval' value="" />
							</div>
							<div id="search_item_name" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Item Code</strong></td>
						<td align="left" class="head"><div id="txtAreaItemcode" >
							<input type="text" name="item_number" id="item_number" class="txtboxs" AUTOCOMPLETE=OFF value="" onkeyup="specified_search_function(this.value,'searchitem_code','vendor_master','im.item_number',this.value,'item_number','txtAreaItemcode','common_batch_search');" >
							<input type="hidden"  id='item_number_idval'  name='item_number_idval' value="" />
							</div>
							<div id="searchitem_code" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Material Code</strong></td>
						<td align="left" class="head">
							<input type="text" name="mat_code" id="mat_code" class="txtboxs"/>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Batch Status</strong></td>
						<td align="left" colspan="3" class="head">
						<select name="batch_status" id="batch_status">
							<option value="0" <?php if ($_REQUEST['batch_status'] == 0): ?>selected<?php endif; ?>>All</option>
							<option value="1" <?php if ($_REQUEST['batch_status'] == 1): ?>selected<?php endif; ?>>Planned</option>
							<option value="5" <?php if ($_REQUEST['batch_status'] == 5): ?>selected<?php endif; ?>>Finished</option>
							<option value="6" <?php if ($_REQUEST['batch_status'] == 6): ?>selected<?php endif; ?>>Cancelled</option>
						</select>
						&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head"><input type="submit" value="Search" id=""/>&nbsp;<input type="submit" name="viewall" value=" View All " ></td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
				</tbody>
			</table>
		</form>
	</fieldset> 
</div>
<br>
<div>
	<fieldset>
		<legend>Batch List</legend>
		<table width="100%" border="0" cellpadding="3" cellspacing="3">
			<tr>
				<td colspan="15" align="center"><img src="/oms/templates/images/loadingAnimation.gif" id="loading" style="display:none"/></td>
			</tr>
			<tr>
				<td colspan="15" align="right" class="material_receiving_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
			</tr>
			<tr>
				<td colspan="15" id="planned_batch_list"><table width="100%" border="0" cellpadding="3" cellspacing="3">
					<tr>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=batch_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Batch Code</a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=item<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Item</a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=item_number<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Item Code</a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=item_qty<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
"><strong>Qty</strong></a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=room_id<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Room #</a></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=schedule_start_time<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Start Date</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=status_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Status</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=lot_no<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Lot No.</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=expiry_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Expiry Date</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=modified_on<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Updated On</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=modified_by<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&batch_status=<?php echo $_REQUEST['batch_status']; ?>
">Updated By</a></strong></td>
					</tr>
					<?php if ($this->_tpl_vars['all_batch']): ?>
						<?php $_from = $this->_tpl_vars['all_batch']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['all_batch_info']):
?>
							<tr>
								<td>
								<?php if ($this->_tpl_vars['all_batch_info']['batch_status_id'] == 1): ?>
									<a href="plan_batch.php?batch_id=<?php echo $this->_tpl_vars['all_batch_info']['batch_id']; ?>
&mode=edit"><?php echo $this->_tpl_vars['all_batch_info']['batch_code']; ?>
</a>
								<?php elseif ($this->_tpl_vars['all_batch_info']['batch_status_id'] == 5): ?>
									<a href="completed_batch.php?batch_id=<?php echo $this->_tpl_vars['all_batch_info']['batch_id']; ?>
&page_action=batch&mode=accepted"><?php echo $this->_tpl_vars['all_batch_info']['batch_code']; ?>
</a>
								<?php elseif ($this->_tpl_vars['all_batch_info']['batch_status_id'] == 6): ?>
								        <a href="completed_batch.php?batch_id=<?php echo $this->_tpl_vars['all_batch_info']['batch_id']; ?>
&page_action=batch&mode=canceled"><?php echo $this->_tpl_vars['all_batch_info']['batch_code']; ?>
</a>
								<?php endif; ?>
								</td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['item']; ?>
</td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['item_number']; ?>
</td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['item_qty']; ?>
</td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['room_id']; ?>
</td>
								<td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['all_batch_info']['schedule_start_time'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['status_name']; ?>
</td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['lot_no']; ?>
</td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['expiry_date']; ?>
</td>
								<td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['all_batch_info']['modified_on'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
								<td><?php echo $this->_tpl_vars['all_batch_info']['modified_by']; ?>
</td>
							</tr>
						<?php endforeach; endif; unset($_from); ?>
					<?php else: ?>
						<tr>
							<td colspan="8" class="style1" align="center">No batch in this criteria.</td>
						</tr>
					<?php endif; ?>
				</table></td>
			</tr>
			<tr>
				<td colspan="15" align="right" class="material_receiving_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
			</tr>
		</table>
	</fieldset>
</div>
</form>
<?php $this->_smarty_vars['capture']['commonbatch'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['commonbatch'],'title' => $_REQUEST['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>