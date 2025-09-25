<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:49
         compiled from batch_production/path_chain.tpl */ ?>
<table border="0" cellspacing="0" cellpadding="0" align="center">
	<tr>
		<td valign="middle" class="txtblue" nowrap="true">
		<?php if ($this->_tpl_vars['page_present'] == '1'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick.gif" align="absmiddle">New--------
		<?php elseif ($this->_tpl_vars['page_present'] > '1'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick_gray.gif" align="absmiddle">New--------
		<?php elseif ($this->_tpl_vars['page_present'] <= '1'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick_gray.gif" align="absmiddle">New--------
		<?php endif; ?>
		</td>



		<td class="txtblue" nowrap="true">
		<?php if ($this->_tpl_vars['page_present'] == '2'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick.gif" align="absmiddle">Planned--------
		<?php elseif ($this->_tpl_vars['page_present'] > '2'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick_gray.gif" align="absmiddle"><a href="plan_batch.php?batch_id=<?php echo $_REQUEST['batch_id']; ?>
&mode=edit&color=D2">Planned--------</a>
		<?php else: ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick_gray.gif" align="absmiddle">Planned--------
		<?php endif; ?>
		</td>


		<td class="txtblue" nowrap="true">
		<?php if ($this->_tpl_vars['page_present'] == '3'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick.gif" align="absmiddle">Completed
		<?php elseif ($this->_tpl_vars['page_present'] > '3'): ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick_gray.gif" align="absmiddle"><a href="finish_batch.php?batch_id=<?php echo $_REQUEST['batch_id']; ?>
&page_action=batch&color=D2">Completed
		<?php else: ?>
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/tick_gray.gif" align="absmiddle">Completed
		<?php endif; ?>
		</td>



	</tr>
</table>