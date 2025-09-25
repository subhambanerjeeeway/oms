<?php /* Smarty version 2.6.18, created on 2016-07-11 14:31:08
         compiled from material/detail_material_reference.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script type="text/javascript">

 function submit_form()
 {
	if(document.getElementById("txtName").value=="" || document.getElementById("txtName").value==0)
	{
		alert("Please enter reference name.");
		document.getElementById("txtName").focus();
		return false;
	}else{
		document.frmMaterial.mode.value="add";
		document.frmMaterial.submit();
	}
	
 }
 function edit_form()
 {
	if(document.getElementById("txtName").value=="" || document.getElementById("txtName").value==0)
	{
		alert("Please enter reference name.");
		document.getElementById("txtName").focus();
		return false;
	}else{
		document.frmMaterial.mode.value="update";
		document.frmMaterial.submit();
	}
 }
 function delete_function()
 {
    var conf=confirm("Are you sure you want to delete this reference?");
	if(conf==true){
		document.frmMaterial.mode.value="delete";
		document.frmMaterial.submit();
	}else{
		return false;
	}
 }
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmMaterial" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value="" />
<fieldset><legend>Basic Details</legend>
<table width="100%" height="15" border="0" cellpadding="0" cellspacing="0">
  
	  <tr>
	  	<td>Reference Name:</td>
	     <td colspan="3">
		  	<input type="text" name="txtName" id="txtName" value="<?php echo $this->_tpl_vars['mat_ref']['name']; ?>
">
		 
		 </td>
	  </tr>
</table>
</fieldset><br />
  <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		
	 <br />
	<table border="0" cellspacing="0" cellpadding="4" align="center">
			<tr>
			  <td></td>
			  <td><input type="button" name="btnBack" value="  BACK  " onClick="javascript: location.href='material_reference.php?page_action=admin&color=T1&sub_color=T11'" /></td>
			  <td><?php if ($_REQUEST['mat_id']): ?>
			  	<input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: edit_form();" />
			  <?php else: ?>	
			  	<input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: submit_form();" />
			  <?php endif; ?>
			  </td>
			  
			  
			  <td><input type="button" name="btnDelete" value="  DELETE  " onClick="javascript: delete_function();" /></td>
			</tr>
	</table>
</form>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

