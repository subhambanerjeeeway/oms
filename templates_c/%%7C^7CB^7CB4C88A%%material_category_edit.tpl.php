<?php /* Smarty version 2.6.18, created on 2016-11-15 13:48:51
         compiled from material/material_category_edit.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/tooltip_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script language="javascript">
function edit_category(){
  document.frmCategory.mode.value="editCat"
   document.frmCategory.submit();
}
function delete_category()
{
document.frmCategory.mode.value="delete"
   document.frmCategory.submit();
}
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmCategory" action="#" method="post" >
<input name="mode" type="hidden" id="mode" value="">
<input type="hidden"  name="cat_id" value="<?php echo $this->_tpl_vars['cat_id']; ?>
">

          <table align="center" width="100%"><tr><td>
		  <table width="98%" border="0" cellspacing="0" cellpadding="3" class="bodLogin" style="margin-left:10px;">
		  
		 
		 <?php $_from = $this->_tpl_vars['material_category']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mat']):
?>
                <tr><td colspan="2">&nbsp;</td></tr>
				<TR>
				  <TD align="left" width="113">Name&nbsp;&nbsp;:</TD>
					
				  <TD align="left"><input type="text" name="txtCategory" class="txtboxs" value="<?php echo $this->_tpl_vars['mat']['category_name']; ?>
" autocomplete=off></TD>
				
				 </TR>
				 <TR>
				  <TD align="left">Description&nbsp;&nbsp;:</TD>
					
				  <TD align="left"><textarea  name="txtDESC" class="txtboxs"  autocomplete=off><?php echo $this->_tpl_vars['mat']['descr']; ?>
</textarea></TD>
				
				 </TR>
				 <TR>
				  <TD align="left">Parent Category&nbsp;&nbsp;:</TD>
					
				  <TD align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category.tpl", 'smarty_include_vars' => array('name' => 'parent_id','id' => 'parent_id','class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'index' => $this->_tpl_vars['mat']['parent_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></TD>
				
				 </TR>
				 <!-- <TR>
				  <TD align="left">Category Type&nbsp;&nbsp;:</TD>
					
				  <td align="left"><input type="radio" name="radCatType" id="radCatType" value="P" <?php if ($this->_tpl_vars['mat']['category_type'] == 'P'): ?>checked="checked" <?php endif; ?>>Packaging&nbsp;<input type="radio" name="radCatType" id="radCatType" value="R" <?php if ($this->_tpl_vars['mat']['category_type'] == 'R'): ?>checked="checked" <?php endif; ?>>Raw&nbsp;<input type="radio" name="radCatType" id="radCatType" value="G" <?php if ($this->_tpl_vars['mat']['category_type'] == 'G'): ?>checked="checked" <?php endif; ?>>General</td>
				
				 </TR>-->
		<?php endforeach; endif; unset($_from); ?>
		         <TR>
				  <TD align="left"></TD>
					
				  <TD align="left"><input type="button" value="  Back  " onClick="javascript: location.href='material_category.php?page_action=admin&color=T1&sub_color=T11'">&nbsp; <input type="button" name="editSave" onClick="javascript: edit_category();" value="  Save  ">&nbsp;<input type="button" name="btnDelete" value="Delete" onClick="javascript: delete_category();" >
				  </TD>
				 
				
				 </TR>
		         <TR>
		           <TD colspan="2" align="left"></TD>
            </TR>
				 
		  </table></td></tr></table>
</FORM> 
<?php $this->_smarty_vars['capture']['mat_category'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['mat_category'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
