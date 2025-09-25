<?php /* Smarty version 2.6.18, created on 2016-06-23 13:08:37
         compiled from batch_production/batch_lookup.tpl */ ?>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
	<table width="100%" border="0" cellpadding="3" cellspacing="3">
		<tr>
			<td colspan="8" bgcolor="#99ccff" align="right">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="8" align="right">
			  <div align="center" id="ffh">
				  <fieldset>
					  <legend>Batch Lookup</legend>
					  <form method="post" action="" id="planbatchfrm" name="planbatchfrm">
					    <table width="90%" cellspacing="2" cellpadding="2" border="0" align="center">
						    <tbody>
						    <tr>
							    <td align="left" class="head"><strong>Batch Code</strong></td>
							    <td align="left" class="head"><input type="text" name="plan_bat_code" id="plan_bat_code" value="" >&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
							  <tr>
							    <td align="left" class="head"><strong>Item Code</strong></td>
							    <td align="left" class="head"><strong><input type="text" name="plan_ite_code" id="plan_ite_code" value="" ></strong></td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
							  <tr>
							    <td align="left" class="head"><strong>Batch Status</strong></td>
							    <td align="left" colspan="3" class="head">
							    <select name="plan_bat_stat" id="plan_bat_stat" >
									<option value="0" >All</option>
									<option value="1" >Planned</option>
									<option value="5" >Finished</option>
									<option value="6" >Cancelled</option>
								</select>
							    &nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
							  <tr>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head"><input type="button" value=" Search " id="planbatchsub" name="planbatchsub" onclick="test();" />&nbsp;<input type="button" onclick="test('clearall');" name="viewall" value=" View All " ></td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
					      </tbody>
					    </table>
					  </form>
				  </fieldset> 
			</div>
			</td>
		</tr>
		<tr>
			<td colspan="8" bgcolor="#99ccff" align="right">&nbsp;</td>
		</tr>
		<tr>
			<td><div align="center" id="ffh">
				<fieldset>
					<legend>Batch List</legend>
					<img src="/oms/templates/images/loadingAnimation.gif" id="loading" style="display:none"/>
					<div id="batch_list" >
					<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
						<tr bgcolor="#999999">
							<td nowrap="true">Batch Code</td>
							<td nowrap="true">Material Name</td>
							<td nowrap="true">Item Code</td>
							<td nowrap="true">Batch Qty</td>
							<td nowrap="true">Batch Status</td>
							<td nowrap="true">Start Date</td>
							<td nowrap="true">End Date</td>
						</tr>					
					  <?php if (isset ( $this->_tpl_vars['all_batch'] )): ?>
							<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['all_batch']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop']['show'] = true;
$this->_sections['loop']['max'] = $this->_sections['loop']['loop'];
$this->_sections['loop']['step'] = 1;
$this->_sections['loop']['start'] = $this->_sections['loop']['step'] > 0 ? 0 : $this->_sections['loop']['loop']-1;
if ($this->_sections['loop']['show']) {
    $this->_sections['loop']['total'] = $this->_sections['loop']['loop'];
    if ($this->_sections['loop']['total'] == 0)
        $this->_sections['loop']['show'] = false;
} else
    $this->_sections['loop']['total'] = 0;
if ($this->_sections['loop']['show']):

            for ($this->_sections['loop']['index'] = $this->_sections['loop']['start'], $this->_sections['loop']['iteration'] = 1;
                 $this->_sections['loop']['iteration'] <= $this->_sections['loop']['total'];
                 $this->_sections['loop']['index'] += $this->_sections['loop']['step'], $this->_sections['loop']['iteration']++):
$this->_sections['loop']['rownum'] = $this->_sections['loop']['iteration'];
$this->_sections['loop']['index_prev'] = $this->_sections['loop']['index'] - $this->_sections['loop']['step'];
$this->_sections['loop']['index_next'] = $this->_sections['loop']['index'] + $this->_sections['loop']['step'];
$this->_sections['loop']['first']      = ($this->_sections['loop']['iteration'] == 1);
$this->_sections['loop']['last']       = ($this->_sections['loop']['iteration'] == $this->_sections['loop']['total']);
?>
								<tr>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['batch_code']; ?>
</td>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['item']; ?>
</td>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['item_number']; ?>
</td>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['item_qty']; ?>
</td>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['status_name']; ?>
</td>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['schedule_start_time']; ?>
</td>
									<td><?php echo $this->_tpl_vars['all_batch'][$this->_sections['loop']['index']]['schedule_end_time']; ?>
</td>
								</tr>
							<?php endfor; endif; ?>
						<?php else: ?>
						    <tr>
							    <td colspan="8" style="color:#FF0000;" align="center">No Batch Found</td>
						    </tr>
						<?php endif; ?>
						</table>
					</div>
				</fieldset>
			</div></td>
		</tr>
	</table>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/batch_lookup_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>