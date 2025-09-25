<?php /* Smarty version 2.6.18, created on 2016-06-14 14:06:27
         compiled from material/test_perform_details.tpl */ ?>
<?php echo '
<script type="text/javascript">
function edit_save(action)
{
   if(action=="save")
   {
	  if(document.frmtesttype.test_type.value=="0")
	  {
	  		alert("Please select test type");
	  		document.frmtesttype.test_type.focus();
	  		return false;
	  }
	  else
	  {
	  	document.frmtesttype.submit();
	  }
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

<script language="javascript">
function Show_specification(table_name,id)
{
   window.open('<?php echo $this->_config[0]['vars']['pop_up']; ?>
/test_specification.php?id='+id+'&table_name='+table_name,'welcome','width=900,height=500,menubar=no,status=yes,location=no,toolbar=no,scrollbars=yes');
}
</script>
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
    <td width="39%" align="right" >Test Name </td>
    <td width="2%" >:</td>
    <td width="59%"><input name="name"  type="text"  value="<?php echo $this->_tpl_vars['test']['test_name']; ?>
" size="50" class="textarea_text" /></td>
  </tr>
   <tr>
    <td align="right" >Test Type</td>
    <td >:</td>
    <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('index' => $this->_tpl_vars['test']['ttmid'],'var' => $this->_tpl_vars['test_type'],'field' => 'name','name' => 'test_type')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
  </tr>
  <?php if ($_REQUEST['id']): ?>
  <tr>
    <td align="right" >Specification</td>
    <td >:</td>
    <td><a href="#" onclick="javascript: Show_specification('<?php echo $this->_tpl_vars['test']['spec_table_name']; ?>
','<?php echo $_REQUEST['id']; ?>
');">Click Here</a></td>
  </tr>
  <?php endif; ?>
  <tr>
    <td style="padding-top:10px;" align="right">Test Description</td>
    <td style="padding-top:10px;">:</td>
    <td style="padding-top:10px;"><textarea name="description" cols="50" rows="3" class="textarea_text"><?php echo $this->_tpl_vars['test']['descr']; ?>
</textarea></td>
  </tr>
</table>

<fieldset><legend>Action</legend>
<table border="0" cellspacing="0" cellpadding="5" align="center">
  <tr>
    <td><input type="button" name="btnnew" value="  New  " onclick="javascript: location.href='test_perform_details.php';"/></td>
    <td><input type="button" name="btnEdit" value="  SAVE  " onclick="javascript: edit_save('save');" /></td>
    <td><input type="reset" name="btnEdit" value="REFRESH" /></td>
    <td><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" /></td>
	<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='test_perform.php?row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $this->_tpl_vars['mode_search']; ?>
';"/></td>
	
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