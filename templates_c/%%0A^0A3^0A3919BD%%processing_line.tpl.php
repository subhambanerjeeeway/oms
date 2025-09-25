<?php /* Smarty version 2.6.18, created on 2016-07-05 08:48:55
         compiled from admin/processing_line.tpl */ ?>
<?php ob_start(); ?>
<center>
<table>
<tr>
	<td>
		
		<form class="cmxform" id="commentForm" method="post" action="processing_line.php?mode=add">
		<span>Line Name : </span> <input name="line_name"/> <input type=submit value="ADD" />
		</form>
	
	</td>
</tr>

<table border="1">
<tr>
	<th>Id</th><th>Line Name</th>
</tr>
<?php $_from = $this->_tpl_vars['processing_line']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['processing_line']):
?>
<tr>
	<td>
		<?php echo $this->_tpl_vars['processing_line']['id']; ?>
</a>
	</td>
	<td>
		<form class="cmxform" id="commentForm<?php echo $this->_tpl_vars['processing_line']['id']; ?>
" method="post" action="processing_line.php?mode=update&id=<?php echo $this->_tpl_vars['processing_line']['id']; ?>
">
		<input name="line_name" value="<?php echo $this->_tpl_vars['processing_line']['name']; ?>
"/> <input type=submit value="Update" /><input type="button" value="Delete" onclick="window.location='processing_line.php?mode=delete&id=<?php echo $this->_tpl_vars['processing_line']['id']; ?>
';" />
		</form>	
	</td>	
</tr>
<?php endforeach; endif; unset($_from); ?>
</table>
</center>
<?php $this->_smarty_vars['capture']['processing_line'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['processing_line'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>