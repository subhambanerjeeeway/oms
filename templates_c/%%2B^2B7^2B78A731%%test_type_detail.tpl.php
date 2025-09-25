<?php /* Smarty version 2.6.18, created on 2017-11-03 09:17:42
         compiled from material/test_type_detail.tpl */ ?>
<?php echo '
<script type="text/javascript">
function edit_save(action)
{
   if(action=="save")
   {
	  document.frmtesttype.submit();
   }
   if(action=="delete")
   {
   	  if(confirm("Are you sure to delete")==true)
	  {
	  	document.frmtesttype.mode.value="delete";
	  	document.frmtesttype.submit();
	  }
   }
}
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmtesttype" action="" method="post">
<input type="hidden" name="mode" value="<?php echo $this->_tpl_vars['mode']; ?>
" />
<input type="hidden" name="row_per_page" value="<?php echo $this->_tpl_vars['row_per_page']; ?>
" />
<input type="hidden" name="page" value="<?php echo $this->_tpl_vars['page']; ?>
" />

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td >Test type</td>
    <td >:</td>
    <td><input name="name"  type="text"  value="<?php echo $this->_tpl_vars['test_type']['name']; ?>
" size="50" class="textarea_text" /></td>
  </tr>
  <tr>
    <td style="padding-top:10px;">Test Type Description</td>
    <td style="padding-top:10px;">:</td>
    <td style="padding-top:10px;"><textarea name="description" cols="50" rows="3" class="textarea_text"><?php echo $this->_tpl_vars['test_type']['descr']; ?>
</textarea></td>
  </tr>
</table>

<fieldset><legend>Action</legend>
<table border="0" cellspacing="0" cellpadding="5" align="center">
  <tr>
    <td><input type="button" name="btnEdit" value="  SAVE  " onclick="javascript: edit_save('save');" /></td>
    <td><input type="reset" name="btnEdit" value="REFRESH" /></td>
    <td><input type="button" <?php if ($this->_tpl_vars['test_type_in_use']['test_count'] > 0): ?> disabled="disabled" title="Test type cannot be deleted becasue it is in use." <?php endif; ?> name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" /></td>
	<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='test_type.php?row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $this->_tpl_vars['mode_search']; ?>
&page_action=qc&color=A7&sub_color=Y71';"/></td>
  </tr>
</table>
</fieldset>

</form>
<?php $this->_smarty_vars['capture']['testtype'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['testtype'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>