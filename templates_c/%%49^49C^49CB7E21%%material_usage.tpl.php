<?php /* Smarty version 2.6.18, created on 2016-06-16 10:44:28
         compiled from batch_production/material_usage.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'substr', 'batch_production/material_usage.tpl', 35, false),)), $this); ?>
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
						<th align="center">Status</th>
						<th align="left">Quantity</th>
					</tr>
					 <tr>
						<td align="left">On Hand Inventory</td>
						<td align="left"><?php echo $this->_tpl_vars['bmu']['inventory_qty']; ?>
</td>
					 </tr>
					  <tr>
						<td align="left">In-Process Inventory</td>
						<td align="left"><?php echo $this->_tpl_vars['bmu']['in_production_qty']; ?>
</td>
					 </tr>
					</table>
					<br />
					Material receive informaton for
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
					<br />
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
				</fieldset>
				
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>