<?php /* Smarty version 2.6.18, created on 2017-01-01 12:39:36
         compiled from shipments/material_status.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'substr', 'shipments/material_status.tpl', 60, false),)), $this); ?>
<?php echo '
        <style type="text/css">
	    .matgrid {width:250px;}
	    .matgrid, .matgrid td, .matgrid th{border:solid 1px grey;}
	    .matgrid td, .matgrid th{padding:2px;}
	    .matgrid tr th{background-color:#99ccff;}
	</style>
'; ?>

<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset style="padding-top:3px;">
					<legend><?php echo $this->_tpl_vars['title']; ?>
</legend>
					 <br />
					<table width="100%" class="matgrid" cellpadding="0" cellspacing="0">
					<tr>
						<th align="center">PO</th>
						<th align="center">Material Code</th>
						<th align="left">Status</th>
						<th align="left">Inventory Qty</th>
						<th align="left">Planned Qty</th>
					</tr>
					<?php $_from = $this->_tpl_vars['material_usage']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['mu'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['mu']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['mu']):
        $this->_foreach['mu']['iteration']++;
?>
					
					
					 <tr>
						<td align="left"><?php echo $this->_tpl_vars['mu']['ponumber']; ?>
</td>
						<td align="left"><?php echo $this->_tpl_vars['mu']['material_code']; ?>
</td>
						<td align="left">
						    <?php if ($this->_tpl_vars['mu']['material_receive_status_id'] == 1): ?>
						    Open
						    <?php elseif ($this->_tpl_vars['mu']['material_receive_status_id'] == 2): ?>
						    Sent
						    <?php elseif ($this->_tpl_vars['mu']['material_receive_status_id'] == 3): ?>
						    Partially Received
						    <?php elseif ($this->_tpl_vars['mu']['material_receive_status_id'] == 4): ?>
						    Received
						    <?php elseif ($this->_tpl_vars['mu']['material_receive_status_id'] == 5): ?>
						    Cancelled
						    <?php else: ?>
						    Closed
						    <?php endif; ?>
						</td>
						<td align="left">
						    <?php echo $this->_tpl_vars['mu']['converted_inventory_qty']; ?>
 <?php echo $this->_tpl_vars['mu']['convertedUnit']; ?>

						</td>
						<td align="left">
						    <?php echo $this->_tpl_vars['mu']['converted_planned_qty']; ?>
 <?php echo $this->_tpl_vars['mu']['convertedUnit']; ?>

						</td>
					 </tr>
					 
					<?php endforeach; endif; unset($_from); ?>
					</table>
					<br />
					
					<?php if (((is_array($_tmp=$this->_tpl_vars['material_code'])) ? $this->_run_mod_handler('substr', true, $_tmp, 0, 1) : substr($_tmp, 0, 1)) == 'F'): ?>
					<a title="Click to view" href="../shipments/free_material_receive.php?material_receive_id=<?php echo $_REQUEST['material_receive_id']; ?>
&material_id=<?php echo $_REQUEST['material_id']; ?>
&delivery_id=<?php echo $_REQUEST['delivery_id']; ?>
" target="_BLANK">
					<?php else: ?>
				        <a title="Click to view" href="../shipments/material_receive.php?material_receive_id=<?php echo $_REQUEST['material_receive_id']; ?>
&material_id=<?php echo $_REQUEST['material_id']; ?>
&delivery_id=<?php echo $_REQUEST['delivery_id']; ?>
" target="_BLANK">
					<?php endif; ?>
					<span style="color:blue;"><?php echo $this->_tpl_vars['material_code']; ?>
</span>
					</a>
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
				</fieldset>
				
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>