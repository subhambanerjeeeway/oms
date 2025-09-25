<?php /* Smarty version 2.6.18, created on 2016-06-06 14:40:10
         compiled from material/item_package.tpl */ ?>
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
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/lightbox.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>


<?php ob_start(); ?>

<?php echo '
<script language="javascript">
function submit_form()
{
	document.getElementById("mode").value="new";
    document.frmBOM.submit();
	
}

</script>

'; ?>




<form name="frmBOM" action="#" method="post" enctype="multipart/form-data"> 

<input type="hidden" name="mode" id="mode" value="" />
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<tr>
   <td style="padding-bottom:10px;">
       <input type="button" name="add" value="New Package Type" onclick="javascript: document.getElementById('pack_div').style.display='inline';" />
   </td>
</tr></table>
<div style="display:none;" id="pack_div">
	<table width="100%" >
			  <tr>
			     <td  align="center"> <u>Item Package Name</u></td>
				 
			  </tr>
			
			 <tr>
			 	<td align="center">
					<input type="text" name="txtPack" id="txtPack" value="">
				</td>
			 </tr>
			<tr>
			 	<td align="center">
					<input type="button" name="btnPack" value="Save" onClick="javascript: submit_form();">
				</td>
			 </tr>
			
		  
 
</table>

</div>
<table width="100%" >
			  <tr>
			     <td  align="center"> <u>Item Package Name</u></td>
				 
			  </tr>
			<?php $_from = $this->_tpl_vars['arr']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['arr1']):
?>
			 <tr>
			 	<td align="center">
					<?php echo $this->_tpl_vars['arr1']['name']; ?>

				</td>
			 </tr>
			<?php endforeach; endif; unset($_from); ?> 
		  
 
</table>

</form>
<?php $this->_smarty_vars['capture']['bom'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['bom'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>