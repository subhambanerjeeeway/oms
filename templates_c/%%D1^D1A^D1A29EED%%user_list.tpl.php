<?php /* Smarty version 2.6.18, created on 2016-06-14 11:57:39
         compiled from admin/user_list.tpl */ ?>
<?php ob_start(); ?>

<table width="100%">
<tr>
	<td colspan="4" align="left"><a href="register.php">ADD</a></td>
</tr>


<tr>
	<td>Login Name</td><td>Name</td><td>Login Email</td><td>Role</td>
</tr>
<?php $_from = $this->_tpl_vars['users']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['roles']):
?>
<tr>
	<td>
		<a href="user_edit.php?id=<?php echo $this->_tpl_vars['roles']['id']; ?>
"><?php echo $this->_tpl_vars['roles']['loginname']; ?>
</a>
	</td>
	<td>
		<?php echo $this->_tpl_vars['roles']['full_name']; ?>

	</td>
	<td>
		<?php echo $this->_tpl_vars['roles']['email']; ?>

	</td>
	<td>
		<?php echo $this->_tpl_vars['roles']['type']; ?>

	</td>	
</tr>
<?php endforeach; endif; unset($_from); ?>

</table>

<?php $this->_smarty_vars['capture']['user'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['user'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>