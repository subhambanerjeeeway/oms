<?php /* Smarty version 2.6.18, created on 2016-06-06 14:01:06
         compiled from shipments/material_usage_history.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'shipments/material_usage_history.tpl', 34, false),)), $this); ?>
<table width="100%" border="1" cellpadding="1" cellspacing="1">
 	<tr>
     		<td colspan="11">
			Material Name : <?php echo $this->_tpl_vars['material_info']['material_name']; ?>
<br/>
			Material Code : <?php echo $this->_tpl_vars['material_info']['material_code']; ?>
<br/>
			Material ID   : <?php echo $this->_tpl_vars['material_info']['id']; ?>

     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" >Stock History ID</td>
		<td class="textbox_text_delimited" >Material Code</td>
		<td class="textbox_text_delimited" >Material Name</td>
		<td class="textbox_text_delimited" >Vendor Name</td>
		<td class="textbox_text_delimited" >Unit Type</td>
		<td class="textbox_text_delimited" >Last Qty in Stock</td>
		<td class="textbox_text_delimited" >New Qty in Stock</td>
		<td class="textbox_text_delimited" NOWRAP>Change</td>
		<td class="textbox_text_delimited" NOWRAP>Reason</td>
		<td class="textbox_text_delimited" NOWRAP>Performed By</td>
		<td class="textbox_text_delimited" NOWRAP>Performed On</td>
  	</tr>
	  <?php $_from = $this->_tpl_vars['stockAdjlist']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
  	<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
  		<td valign="top"><a href="stock_adjustment_list.php?action=detail-view&id=<?php echo $this->_tpl_vars['list']['stock_history_id']; ?>
" target="_blank"><?php echo $this->_tpl_vars['list']['stock_history_id']; ?>
</a></td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['material_name']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['vendor_name']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['unit_type']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['last_qty_in_stock']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['new_qty_in_stock']; ?>
</td>
  		<td valign="top"><?php if ($this->_tpl_vars['list']['change_status'] == 'A'): ?>+<?php else: ?>-<?php endif; ?><?php echo $this->_tpl_vars['list']['change']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['reason']; ?>
<?php if ($this->_tpl_vars['list']['batch_code'] != ''): ?>(Code #<?php echo $this->_tpl_vars['list']['batch_code']; ?>
)<?php endif; ?></td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['reason_by']; ?>
</td>
  		<td valign="top"><?php echo ((is_array($_tmp=$this->_tpl_vars['list']['reason_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td>
  	</tr>
	  <?php endforeach; else: ?>
   	<tr>
		<td colspan="11">No Record Listed</td>
   	</tr>
  	  <?php endif; unset($_from); ?>
</table>