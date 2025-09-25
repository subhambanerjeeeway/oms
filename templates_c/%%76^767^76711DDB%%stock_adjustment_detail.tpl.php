<?php /* Smarty version 2.6.18, created on 2016-06-07 15:14:28
         compiled from shipments/stock_adjustment_detail.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'shipments/stock_adjustment_detail.tpl', 26, false),)), $this); ?>
<?php if ($_REQUEST['print'] == 'print'): ?>
<title><?php echo $this->_tpl_vars['title']; ?>
</title>
<link href="templates/css/main.css" rel="stylesheet" type="text/css" />
<SCRIPT language="javascript">window.print()</script>
<div align="left" width="100%" valign="top" class="leftHead">
	<?php echo $this->_tpl_vars['title']; ?>

</div>
<?php else: ?>
<div>
	<a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&print=print" target="_blank">Print</a>
</div>
<?php endif; ?>
<table width="100%" >
	<tr><td colspan="2" class="purchaseorder_page_search_bar"></td></tr>
	<?php $_from = $this->_tpl_vars['stockAdjlist']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Stock History Id</td><td><?php echo $this->_tpl_vars['list']['stock_history_id']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Material Code</td><td><?php echo $this->_tpl_vars['list']['material_code']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Material Name</td><td><?php echo $this->_tpl_vars['list']['material_name']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Vendor Name</td><td><?php echo $this->_tpl_vars['list']['vendor_name']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Unit Type</td><td><?php echo $this->_tpl_vars['list']['unit_type']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Last Quantity In Stock</td><td><?php echo $this->_tpl_vars['list']['last_qty_in_stock']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>New Quantity In Stock</td><td><?php echo $this->_tpl_vars['list']['new_qty_in_stock']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Changed Value</td><td><?php if ($this->_tpl_vars['list']['change_status'] == 'A'): ?>+<?php else: ?>-<?php endif; ?><?php echo $this->_tpl_vars['list']['change']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Reason</td><td><?php echo $this->_tpl_vars['list']['reason']; ?>
<?php if ($this->_tpl_vars['list']['batch_code'] != ''): ?>(Code #<?php echo $this->_tpl_vars['list']['batch_code']; ?>
)<?php endif; ?></td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Approved By</td><td><?php echo $this->_tpl_vars['list']['reason_by']; ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Approved On</td><td><?php echo ((is_array($_tmp=$this->_tpl_vars['list']['reason_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Comment</td><td><?php echo $this->_tpl_vars['list']['comment']; ?>
</td></tr>
		<tr><td></td><td></td></tr>
	<?php endforeach; endif; unset($_from); ?>
	<tr><td colspan="2" class="purchaseorder_page_search_bar"></td></tr>
</table>