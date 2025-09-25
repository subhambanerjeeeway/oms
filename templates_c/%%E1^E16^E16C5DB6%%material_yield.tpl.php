<?php /* Smarty version 2.6.18, created on 2016-07-26 11:23:19
         compiled from batch_production/material_yield.tpl */ ?>
<?php echo '
        <style type="text/css">
	    .matgrid {width:100%;}
	    .matgrid, .matgrid td, .matgrid th{border:solid 1px grey;}
	    .matgrid td, .matgrid th{padding:2px;}
	    .matgrid tr th{background-color:#99ccff;}
	    p{padding: 2px 0px 2px 0px!important;text-align:left;}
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
					 <div>
					    <p><strong>Material ID :</strong> <?php echo $this->_tpl_vars['mr']['mat_id']; ?>
</p>
					    <p><strong>Material Name :</strong> <?php echo $this->_tpl_vars['mr']['material_name']; ?>
</p>
					    <p><strong>Material Code :</strong> <?php echo $this->_tpl_vars['mr']['material_code']; ?>
</p>
					 </div>
					<table width="100%" class="matgrid" cellpadding="0" cellspacing="0">
					<tr>
						<th align="center">Batch Code</th>
						<th align="left">Status</th>
						<th align="left">Total Used</th>
					</tr>
					<?php $_from = $this->_tpl_vars['batch_material_usage']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['bmu'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['bmu']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['bmu']):
        $this->_foreach['bmu']['iteration']++;
?>
					
					<?php if ($this->_tpl_vars['bmu']['batch_code'] != ""): ?>
					 <tr>
						<td align="left"><?php echo $this->_tpl_vars['bmu']['batch_code']; ?>
</td>
						<td align="left"><?php echo $this->_tpl_vars['bmu']['status_name']; ?>
</td>
						<td align="left"><?php echo $this->_tpl_vars['bmu']['total_used_qty']; ?>
 <?php echo $this->_tpl_vars['bmu']['bom_qty_per_item_unit']; ?>
</td>
					 </tr>
					 <?php else: ?>
					 <tr>
						<td colspan="2" align="center"><font color="red">Material is not used in any other batches.</font></td>
					 </tr>
					 <?php endif; ?>
					<?php endforeach; endif; unset($_from); ?>
					</table>
					<div>
					<p><strong>Inventory Received :</strong> <?php echo $this->_tpl_vars['mr']['qty_received']; ?>
 <?php echo $this->_tpl_vars['inventory_unit']; ?>
</p>
					<p><strong>Total Used :</strong> <?php echo $this->_tpl_vars['total_used_batch_qty']; ?>
 <?php echo $this->_tpl_vars['inventory_unit']; ?>
</p>
					<p><strong>Total Yield(%) :</strong> <?php echo $this->_tpl_vars['total_yeild']; ?>
%</p>
					</div>
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
				</fieldset>
				
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>