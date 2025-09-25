<?php /* Smarty version 2.6.18, created on 2017-02-17 09:26:29
         compiled from admin/roles_list.tpl */ ?>
<table width="100%">
<tr>
	<td colspan="3" align="left"><a href="roles.php">ADD</a></td>
</tr>


<tr>
	<td align="center">Roles Details:</td>
</tr>
<?php $_from = $this->_tpl_vars['user_type']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['roles']):
?>
<tr>
	<td colspan="3" align="center">
		<a href="roles_edit.php?id=<?php echo $this->_tpl_vars['roles']['id']; ?>
"><?php echo $this->_tpl_vars['roles']['type']; ?>
</a>
	</td>	
</tr>
<?php endforeach; endif; unset($_from); ?>
<tr>
	<td colspan="3" align="center"></td>
</tr>
</table>
