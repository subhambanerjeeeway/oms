<?php /* Smarty version 2.6.18, created on 2016-06-06 15:38:26
         compiled from batch_production/batch_material_usage.tpl */ ?>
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
						<th align="center">Batch Code</th>
						<th align="left">Status</th>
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
					 </tr>
					 <?php else: ?>
					 <tr>
						<td colspan="2" align="center"><font color="red">Material is not used in any other batches.</font></td>
					 </tr>
					 <?php endif; ?>
					<?php endforeach; endif; unset($_from); ?>
					</table>
					<br />
					Material receive informaton for
					<?php if ($this->_tpl_vars['isFreeMaterial'] == 'Y'): ?>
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