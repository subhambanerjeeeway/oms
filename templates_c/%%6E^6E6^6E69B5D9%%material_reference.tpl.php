<?php /* Smarty version 2.6.18, created on 2016-06-14 12:50:16
         compiled from material/material_reference.tpl */ ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>


<script language="javascript">
function new_po()
{
	window.location.href="detail_material_reference.php?page_action=admin&color=T1&sub_color=T11";
}
</script>
<script language="javascript">
<?php echo '
function search_mode()
{
   document.frmPoreport.mode.value="search";
   document.frmPoreport.submit();
}
function view_all(str)
{
    //alert("kunal");
	if(str=="main"){
		location.href="material.php?page_action=material&color=A4&sub_color=A41";
	}else{
	    document.getElementById("findPO").style.display="block";
		document.frmPoreport.mode.value=" ";
		//document.frmPoreport.submit();
	}
}
function clear_box()
{
   document.getElementById(\'material\').value="";
}
</script>
<style>

/* generic style */

</style>
'; ?>

<?php ob_start(); ?>
<form name="frmPoreport" action="" method="post" enctype="multipart/form-data" onclick="">
<input type="hidden" name="mode" value="" />
<input type="hidden" name="mode_search" value="" />
<table border="0" cellspacing="0" cellpadding="0" width="100%">

  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
		   <tr>
			<td width="98%" align="left" ><input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_po();" />&nbsp;<!--<input type="button" value="  VIEW ALL  " onClick="javascript: view_all('main');" />&nbsp;<input type="button" value="  SEARCH  " onClick="javascript: view_all('search');" />--></td>
			<td width="2%">&nbsp;</td>
		  </tr>
		</table>
	</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" style="padding-top:15px">
		
		   <div id="findPO" style="display:none">
		<fieldset>
		<legend>FIND MATERIAL  </legend>
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="21%">&nbsp;</td>
            <td width="28%">&nbsp;</td>
            <td width="51%">&nbsp;</td>
          </tr>
         <!-- <tr>
            <td>&nbsp;</td>
            <td align="center">PO Number </td>
            <td><input name="txtPo" type="text" value="" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="center">Vendor</td>
            <td>
			<input name="txtVendor" type="text" value="" />
			</td>
          </tr>-->
		   <tr>
            <td>&nbsp;</td>
            <td align="center">Reference Name </td>
            <td>
			<div id=txtArea2 >
			<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtbox" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','only_material');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
						</div>
						<div id="search_material" style="display:none;" class="tile" ></div>
			</td>
          </tr>
          <tr>
            <td align="center" colspan="3">
			
			</td>
          </tr>
         
          <tr>
            <td colspan="3" align="center" style="padding-top:3px"><input type="button" name="Submit" value="SEARCH" onClick="search_mode();"/>&nbsp;<input type="button" name="btnClear" value="Clear" onclick="javascript: clear_box();" /></td>
            
          </tr>
        </table></fieldset></div>
		
		</td>
      </tr>
	  <tr>
		  <td colspan="3" align="right"  style="padding-top:15px" bgcolor="#99ccff"><?php echo $this->_tpl_vars['paging']; ?>
</td>
		  </tr>
      <tr>
        <td align="center"  width="100%"><fieldset><legend>List View</legend>
          <table width="100%" border="0" cellspacing="0" cellpadding="0" class="paginated">
		  <colgroup>
	<col width="50%" >
	<col width="30%" >
	<col width="20%" >
</colgroup>
<thead>
            <tr>
              <td class="textbox_number_delimited"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=name<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
">Reference Name </a></td>
             <!-- <td class="textbox_number_delimited"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=descr<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
">Material Description</a> </td>
              <td class="textbox_number_delimited"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=category_name<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
">Category</a>  </td>-->
            </tr>
</thead>
			<?php if ($this->_tpl_vars['material'] != 0): ?>
			<?php $_from = $this->_tpl_vars['material']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
            <tr>
              <td class="td_sub"><a href="detail_material_reference.php?page_action=admin&color=T1&sub_color=T11&mat_id=<?php echo $this->_tpl_vars['k']['id']; ?>
"><?php echo $this->_tpl_vars['k']['name']; ?>
</a></td>
             <!-- <td class="td_sub"><?php echo $this->_tpl_vars['k']['descr']; ?>
</td>
              <td class="td_sub"><?php echo $this->_tpl_vars['k']['category_name']; ?>
</td>-->
            
            </tr>
              <?php endforeach; else: ?>
			       <tr><td colspan="3" class="xtext">No records found</td>
			       </tr>
               <?php endif; unset($_from); ?>
			   <?php else: ?>
			   
			       <tr><td colspan="3" class="xtext">No records found</td>
			       </tr>
				  <?php endif; ?>
        </table>
        </fieldset></td>
      </tr>
	  <tr>
		  <td colspan="3" align="right" bgcolor="#99ccff" ><?php echo $this->_tpl_vars['paging']; ?>
</td>
		  </tr>
  </table>

</form>
 
  <?php $this->_smarty_vars['capture']['material'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['material'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>