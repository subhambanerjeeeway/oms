<?php /* Smarty version 2.6.18, created on 2016-12-14 13:15:58
         compiled from complaint/complaint_all.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'complaint/complaint_all.tpl', 141, false),)), $this); ?>
<form name="frmAllComplaint" id="frmAllComplaint" action="<?php echo $_SERVER['PHP_SELF']; ?>
" method="post">
	<input type="hidden" name="mode" value="search" />
	<table width="98%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew">
		<tr>
			<td><table width="30%" cellpadding="0" cellspacing="0" border="0">
				<tr>
					<td align="center" valign="middle" width="33%"><input type="button" value="New" name="complaint_new" id="complaint_new" class="buttons"/></td>
					<td align="center" valign="middle"><input class="buttons" name="view_all" id="view_all" type="button" value="View All"/></td>
					<td align="center" valign="middle" width="33%"><input class="buttons" name="search" id="search" type="button" value="Search"/></td>
				</tr>
			</table></td>
			<td width="70%" align="right">&nbsp;
			<select name="statusid" id="statusid">
				<option value="" <?php if ($_REQUEST['statusid'] == ""): ?>selected<?php endif; ?>>All</option>
				<option value="1" <?php if ($_REQUEST['statusid'] == '1'): ?>selected<?php endif; ?>>New</option>
				<option value="2" <?php if ($_REQUEST['statusid'] == '2'): ?>selected<?php endif; ?>>Inprocess</option>
				<option value="3" <?php if ($_REQUEST['statusid'] == '3'): ?>selected<?php endif; ?>>Submitted</option>
				<option value="4" <?php if ($_REQUEST['statusid'] == '4'): ?>selected<?php endif; ?>>Closed</option>
				<option value="5" <?php if ($_REQUEST['statusid'] == '5'): ?>selected<?php endif; ?>>Cancel</option>
			</select>&nbsp;</td>
		</tr>
	</table>
	<br><br>
	<!--  SELECT YOUR VENDOR TO GO TO THE NEXT STEP FOR CREATING po-->
	<table width="98%" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td align="center">
			<div id="searchId" style="display:none;">
			<table width="100%" cellspacing="3" cellpadding="4" border="0" style="border:1px solid #000">
				<tr>
					<td colspan="3" align="right"><a href="javascript:void(0)" style="text-decoration:none;" class="closX" id="closeId">X Closed</a></td>
				</tr>
				<tr>
					<td align="left" colspan="3"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew">
						<tr>
							<td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/></td>
							<td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
						</tr>
					</table></td>           
				</tr>
				<tr>
					<td colspan="3" align="left">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="3" align="left"><table width="60%" border="0" cellspacing="3" cellpadding="4">
						<tr>
							<td align="left">Complaint No&nbsp;:</td>
							<td><input name="comp_num" id="comp_num" type="text" class="txtboxs"/></td>
						</tr>
						<tr>
							<td align="left">Batch Code&nbsp;:</td>
							<td><input type="text" name="batch_code" cols="20" rows="1" class="txtboxs" id="material_id"></td>
						</tr>
						<tr>
							<td align="left">Status&nbsp;:</td>
							<td><select name="status_id" id="status_id">
								<option value="1">New</option>
								<option value="2">Inprocess</option>
								<option value="3">Submitted</option>
								<option value="4">Close</option>
								<option value="5">Cancel</option>
							</select></td>
						</tr>
					</table></td>
				</tr>
				<tr>
					<td colspan="3">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="3" align="left"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew">
						<tr>
							<td align="left" valign="middle"><input class="buttons" type="submit" name="search_submit" id="search_submit" value="SEARCH"/></td>
							<td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
						</tr>
					</table></td>           
				</tr>
				<tr>
					<td colspan="3">&nbsp;</td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td align="center" width="100%"><table width="100%" border="0" cellspacing="3" cellpadding="4">
				<tr>
					<td class="purchaseorder_page_search_bar" align="right" colspan="10"><?php echo $this->_tpl_vars['paging']; ?>
</td>
				</tr>
				<tr>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=comp_num<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Complaint No
					  </a>
					</td>	
					<td width="10%" nowrap="true" class="cellHead">
					    <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=received_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					    Received Date
					    </a>
					</td>

					<td width="10%" nowrap="true" class="cellHead">
					    <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=batch_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					    Batch Code
					    </a>
					</td>


					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=taken_by_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Taken By
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=management_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Management Date
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=qc_by_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Quaqlity Control
					  </a>
					</td>	
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=qc_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Quality Control Date
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=plaint_supervisor_by_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Plaint Supervisor
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=plaint_supervisor_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">
					  Plaint Supervisor Date
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">Status</td>
				</tr>
				<?php $_from = $this->_tpl_vars['complain_all']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['complain']):
?>
				<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
					<td width="10%"><a href="complaint_new.php?mode=edit&complaint_id=<?php echo $this->_tpl_vars['complain']['complaint_id']; ?>
"><?php echo $this->_tpl_vars['complain']['comp_num']; ?>
</a></td>
					<td width="10%"><?php echo ((is_array($_tmp=$this->_tpl_vars['complain']['received_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td>
					<td width="10%"><?php echo $this->_tpl_vars['complain']['batch_code']; ?>
</td>
					<td width="10%"><?php echo $this->_tpl_vars['complain']['taken_by_name']; ?>
</td>
					<td width="10%"><?php echo ((is_array($_tmp=$this->_tpl_vars['complain']['management_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td>
					<td width="10%"><?php echo $this->_tpl_vars['complain']['qc_by_name']; ?>
</td>
					<td width="10%"><?php echo ((is_array($_tmp=$this->_tpl_vars['complain']['quality_control_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td>
					<td width="10%"><?php echo $this->_tpl_vars['complain']['plaint_supervisor_by_name']; ?>
</td>
					<td width="10%"><?php echo ((is_array($_tmp=$this->_tpl_vars['complain']['plaint_supervisor_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td>
					<td width="10%"><?php echo $this->_tpl_vars['complain']['status_name']; ?>
</td>
				</tr>
				<?php endforeach; else: ?>
				<tr>
					<td colspan="10" style="padding-left:2px; border:1px solid #eee;" align="center">No items were found in the search</td>
				</tr>
				<?php endif; unset($_from); ?>
				<tr>
					<td colspan="10">&nbsp;</td>
				</tr>
				<tr>
					<td class="purchaseorder_page_search_bar" align="right" colspan="10"><?php echo $this->_tpl_vars['paging']; ?>
</td>
				</tr>
			</table></td>
		</tr>
	</table>
</form>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/complaint_all_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>