<?php /* Smarty version 2.6.18, created on 2016-06-06 14:38:09
         compiled from vendor/vendor_page.tpl */ ?>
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
<?php echo '
<script language="javascript">
function new_po()
{
//alert("kunal");
window.location.href="new_po.php?page_action=vendor&color=B3";
}
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}
</script>

<script language="javascript">
function calculate_val()
{
// alert(document.getElementById("noBox").value);
document.getElementById("qtyTotal").value=document.getElementById("qtyPerbox").value*document.getElementById("noBox").value;
}
</script>
<script language="javascript">
function show_div(str)
{
//alert(str);
if(str!=2)
{
document.getElementById(str).style.display="block";
}

if(str==2){
location.href="box_label.php";
}
}

function search_result()
{
    document.frmPoreport.mode.value="search";
	document.frmPoreport.submit();
}
function restart_all()
{
  document.getElementById("vendor").value="";
  document.getElementById("material").value="";
  //document.frmPoreport.submit();
}
function reset_all()
{
  document.getElementById("vendor").value="";
  document.getElementById("material").value="";
  document.getElementById("chkStatus").checked=false;
  document.getElementById("from").value="";
  document.getElementById("txtDateto").value="";
  return false;
}
</script>
'; ?>

<form name="frmPoreport" action="vendor_page.php" method="post">
<input type="hidden" name="mode" value="" />
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%"><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')" class="buttons" ></td>
    <?php if ($_REQUEST['mode'] == 'search' || $_SESSION['mode'] == 'sp_search'): ?>
    <td align="center" valign="middle"><input type="button" name="Submit2" value="List all" onClick="javascript: location.href='vendor_page.php?page_action=vendor&color=B2';" class="buttons" ></td>
    <?php endif; ?>
    <td align="center" valign="middle" width="33%"><?php if ($_SESSION['add_record'] == '1'): ?><input type="button" name="Submit3" value="Add" onClick="javascript: location.href='add_vendor.php'" class="buttons" ><?php endif; ?></td>
  </tr>
</table>
<div style="clear:both;"></div>
<div style="margin:20px 0 0 0; width:100%"><?php ob_start(); ?></div>


<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="margin:20px 0 0 0;">
      
      <tr>
        <td valign="top" align="left" class="vendor_page_search_bar">&nbsp;</td>
        <td class="vendor_page_search_bar" valign="top" align="left"><div style="float:right; margin:0 10px 0 0;"><?php echo $this->_tpl_vars['paging']; ?>
</div></td>
      </tr>
     
      <tr>
        <td colspan="2" valign="top">
		
	
<table border="0" cellspacing="0" cellpadding="0" width="100%" align="center" style="background:#eeeeee;">
  <tr>
    <td style="padding-left:0px;padding-right:5px;" align="center">
	<div id="search" style="display:none;">
          <table width="100%" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td colspan="9" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
		</tr>
		<tr>
			<td class="txtBlackbold_normal">&nbsp;</td>
			<td class="txtBlackbold_normal" colspan="9" align="left"><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" />&nbsp;&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: reset_all();" /></td>
		</tr>
		<tr>
			<td class="txtBlackbold_normal">Vendor Name</td>
			<td >	
			<div id=txtArea >
				<input type="text" name="vendor" class="txtboxs" AUTOCOMPLETE=OFF id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','only_vendor');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" /></div><div id="search_vendor" style="display:none;" class="tile"></div></td>
			<td style="padding-left:10px;" class="txtBlackbold_normal">Material</td>
			<td width="34%"><div id=txtArea2 >
			<input type="text" class="txtboxs"  name="material" cols="20" rows="1" AUTOCOMPLETE=OFF id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' /></div>
			<div id="search_material" style="display:none;" class="tile" ></div></td>
		</tr>
		<tr>
			<td style="" class="txtBlackbold_normal">Vendor Designation  : </td>
			<td class="txtBlackbold_normal"><input type="text" name="txtVendorDesignation" class="txtboxs"></td>
			<td style="padding-left:10px;" class="txtBlackbold_normal">Material ID</td>
			<td width="34%">
			<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id">
			</td>
		</tr>
		<tr>
			<td width="16%" class="txtBlackbold_normal">PO Placed Between  : </td>
			<td width="30%">From:
			<input name="from" id="from" type="text" class="textarea_text" size="12" value="" onblur="ValidateForm_date('from');" />
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" id="button1" onClick="showCalendar('from','button1')" onmouseover="showCalendar('from','button1')" width="14" height="14" border="0" alt="Click Here to Pick up the date" /> </td>
			<td width="20%" class="txtBlackbold_normal">To:
			<input name="txtDateto" id="txtDateto" type="text" class="textarea_text" size="12" value="" onblur="ValidateForm_date('txtDateto');" />
			<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" id="button2" onClick="showCalendar('txtDateto','button2')" onmouseover="showCalendar('txtDateto','button2')" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
			<td></td>
		</tr>
		<tr>
			<td class="txtBlackbold_normal">PO Status  : </td>
			<td colspan="9" align="left">
			<table width="50%" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="10%" align="left"><label><input type="radio" name="chkStatus" id="chkStatus" value="1"/>Open</label></td>
					<td width="8%" align="left"><label><input type="radio" name="chkStatus" id="chkStatus" value="2" />Sent</label></td>
					<td width="15%" align="left"><label><input type="radio" name="chkStatus" id="chkStatus" value="3" />Partially Received</label></td>
					<td width="10%" align="left"><label><input type="radio" name="chkStatus" id="chkStatus" value="4" />Received</label></td>
					<td width="10%" align="left"><label><input type="radio" name="chkStatus" id="chkStatus" value="5" />Close</label></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td class="txtBlackbold_normal">&nbsp;</td>
			<td class="txtBlackbold_normal" colspan="9" align="left"><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" />&nbsp;&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: reset_all();" /></td>
		</tr>
          </table>
        </div>
	</td>
    </tr>
	
</table>
		
		
		 <div id="ffh" align="center" >
		     <table width="100%" border="0" cellpadding="4" cellspacing="1">
               <tr>
                 <td colspan="4" class="text-special">&nbsp;</td>
               </tr>
               <tr>
                 <td width="253" class="textarea_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=vendor_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Vendor Name<?php if ($_REQUEST['order_by'] == 'vendor_name'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;" ><?php endif; ?><?php endif; ?></a> </strong></td>
                 <td width="157" class="textarea_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Contact</strong></td>
                 <td width="130" class="textarea_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Contact Phone </strong></td>
                 <td width="237" class="textarea_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Contact Email </strong></td>
                 <td width="237" class="textarea_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Linked Materials</strong></td>
               </tr>
               
			   <?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
			   <?php $this->assign('count', 0); ?>
			   <?php $_from = $this->_tpl_vars['all_ven_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ven_mat']):
?>
			   	<?php if ($this->_tpl_vars['ven_mat']['vendor_id'] == $this->_tpl_vars['k']['id']): ?>
                 	<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
                 <?php endif; ?>
               <?php endforeach; endif; unset($_from); ?>
			   
               <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
                 <td style="padding-left:2px; border:1px solid #eee;"><a href="vendor_detail.php?id=<?php echo $this->_tpl_vars['k']['id']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&page_action=vendor&color=B2"><?php echo $this->_tpl_vars['k']['vendor_name']; ?>
</a></td>
                 <td style="padding-left:2px; border:1px solid #eee;"><?php echo $this->_tpl_vars['k']['Key_contact_name']; ?>
</td>
                 <td style="padding-left:2px; border:1px solid #eee;"><?php echo $this->_tpl_vars['k']['phone1']; ?>
</td>
                 <td style="padding-left:2px; border:1px solid #eee;"><a HREF="mailto:<?php echo $this->_tpl_vars['k']['contact_email']; ?>
"><?php echo $this->_tpl_vars['k']['email']; ?>
</a></td>
                 <td style="padding-left:2px; border:1px solid #eee;"> <?php if ($this->_tpl_vars['k']['vendor_name']): ?><a href="<?php echo $this->_config[0]['vars']['material']; ?>
/material_supplier.php?page_action=vendor&color=B2&vendor_id=<?php echo $this->_tpl_vars['k']['id']; ?>
">Click Here (<?php echo $this->_tpl_vars['count']; ?>
)
                 
                 </a><?php endif; ?>
                                  
                 </td>
               </tr>
			   <?php endforeach; else: ?>
			       <tr><td colspan="3" style="padding-left:2px; border:1px solid #eee;">No items were found in the search</td></tr>
               <?php endif; unset($_from); ?>

             </table>
		 
		 </div></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
  <tr>
	     <td colspan="2" align="right" class="vendor_page_search_bar">
		       <?php echo $this->_tpl_vars['paging']; ?>

		 </td>
	 </tr>   
</table>
		
	

		
		</td>
      </tr>
    
    </table>
</form>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>