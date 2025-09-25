<?php /* Smarty version 2.6.18, created on 2016-06-06 14:38:03
         compiled from purchaseorder/purchase_order.tpl */ ?>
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
	if(document.getElementById("vendor_name").value>0)
	{
		vendor_id=document.getElementById("vendor_name").value;
		window.location.href="new_po.php?vendor_id="+vendor_id;
	}else{
		alert("Please select a vendor.");
		document.getElementById("vendor_name").focus();
		return false;
	}
}
function make_po_confirm(po_id,po_number,vendor)
{
       
		conf=confirm("Do you want to confirm this PO "+po_number+" for "+vendor);
		if(conf==true)
		{
			//alert(conf);
			location.href="make_po_confirm.php?po_id="+po_id;
		}
		else
		{
			document.getElementById("chkPOConf"+po_id).checked=false;
		}
	

}
function search_mode()
{
   document.frmPoreport.mode.value="search";
}
function view_all(str)
{
	if(str=="main"){
	    
	}else{
	    document.getElementById("findPO").style.display="block";
		document.frmPoreport.mode.value=" ";
		document.frmPoreport.submit();
	}
}
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
document.getElementById(str).style.display="inline";
document.getElementById("new_po").style.display="none";
}
function new_po_div_active()
{
//new_po();
	//alert("test");
	document.getElementById("search").style.display="none";
	document.getElementById("new_po").style.display="inline";
}
</script>
<div style="margin:20px 0 0 0; width:100%"><?php ob_start(); ?></div>
<form name="frmPoreport" action="<?php if ($_GET['mode'] == 'search' || $_REQUEST['status'] == ""): ?>purchase_order.php?mode=all<?php else: ?>purchase_order.php?status=<?php echo $_REQUEST['status']; ?>
<?php endif; ?>" method="post">
<input type="hidden" name="mode" value="" />
<?php if ($_GET['mode'] != 'search' && $_GET['mode'] != 'new'): ?>
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
 <tr><td><table width="10%">
  <tr>
    <td align="center" valign="middle" width="33%"><input type="button" value="  New  " name="btnNew" class="buttons" onClick="javascript: new_po_div_active();" />
	
    </td>
    
    <td align="center" valign="middle"><?php if ($_SESSION['mode_in_session'] == 'search_po'): ?>
    <input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='purchase_order.php?mode=all&page_action=po&color=B3&page=1';" /><?php endif; ?></td>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="  Search  " onclick="javascript: show_div('search');" /></td>
  </tr></table></td><td width="70%">
	Status:<select onchange="javascript: location.href='purchase_order.php?status='+this.value+'&result=clear'">
			<option value="0">--Select--</option>
			<option value="" <?php if ($_REQUEST['status'] == ""): ?>selected<?php endif; ?>>All</option>
			<option value="1" <?php if ($_REQUEST['status'] == '1'): ?>selected<?php endif; ?>>Open</option>
			<option value="2" <?php if ($_REQUEST['status'] == '2'): ?>selected<?php endif; ?>>Sent</option>
			<option value="8" <?php if ($_REQUEST['status'] == '8'): ?>selected<?php endif; ?>>Confirm(New Price)</option>
			<option value="9" <?php if ($_REQUEST['status'] == '9'): ?>selected<?php endif; ?>>Confirm(Old Price)</option>
			<option value="7" <?php if ($_REQUEST['status'] == '7'): ?>selected<?php endif; ?>>Completed</option>
			<option value="5" <?php if ($_REQUEST['status'] == '5'): ?>selected<?php endif; ?>>Cancelled</option>
		</select>

  </td></tr>
</table>
<?php endif; ?>
<!--  SELECT YOUR VENDOR TO GO TO THE NEXT STEP FOR CREATING po-->
      
<div style="clear:both;"><DIV id="new_po" style="display: none;">
	Select a vendor: <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'vendor_name','id' => 'vendor_name','class' => "",'field' => 'vendor_name','var' => $this->_tpl_vars['vendor_sel'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	<input type="button" name="btnNext" value="  Next >>  " onclick="javascript: new_po();">
      </div></div>
<table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin:20px 0 0 0;">
  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2" class="purchaseorder_page_search_bar">

   <tr>
    <td align="left"  style="padding:0 0 0 10px;">
    </td>
    <td class="purchaseorder_page_search_bar"><div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div></td>
  </tr>
</table>
</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" style="padding-top:15px">
		
	<div id="search" style="display:none;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr><td align="left">&nbsp;</td></tr>
          <tr>
            <td width="21%" style="padding-left:7px;" align="left"><strong>Find PO</strong></td>
            <td width="28%">&nbsp;</td>
            <td colspan="3" class="home_links" align="right" style="padding-right:15px;"><?php if ($_GET['mode'] != 'search'): ?><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a><?php endif; ?></td>
          </tr>
	  <tr>
            <td colspan="3" align="center" style="padding-top:10px">
             <table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
              <tr>
                <td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/></td>
                <td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
              </tr>
            </table>
            </td>           
          </tr>
	  <tr>
		<td colspan="3">&nbsp;</td>
	  </tr>
          <tr>
            <td colspan="3" align="left" valign="top">
              <table width="55%" border="0" cellspacing="2" cellpadding="4">
              <tr>
            <td align="left">PO Number&nbsp;:</td>
            <td><input name="txtPo" type="text" value="" class="txtboxs" autocomplete="off" /></td>
          </tr>
          <tr>
            <td align="left">Vendor&nbsp;:</td>
            <td>		<div id=txtArea >
					
					<input type="text" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_supplier');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
					</div>
					<div id="search_vendor" style="display:none;" class="tile"></div>
			</td>
          </tr>
		   <tr>
            <td align="left">Material Name&nbsp;:</td>
            <td><div id=txtArea2 >
			<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
						</div>
						<div id="search_material" style="display:none;" class="tile" ></div></td>
          </tr>
	  <tr>
		<td align="left">Vendor Designation&nbsp;:</td>
		<td><div id=txtArea2 ><input type="text" name="designation" cols="20" rows="1"/></td>
            </tr>
	     <tr>
			<td align="left">Material ID&nbsp;:</td>
			<td>
				<input type="text" name="search_material_id" id="search_material_id" cols="20" rows="1"/>
			</td>
             </tr>
            </table>
            </td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td align="left" valign="top" colspan="6"></td></tr>
          <tr><td></td></tr>
          <tr>
            <td align="center" colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3" align="center" style="padding-top:10px">
             <table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
              <tr>
                <td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/></td>
                <td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
              </tr>
            </table>
            </td>           
          </tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
      </div>
		
      </td>
      </tr>
      <?php if ($_GET['mode'] != 'search' && $_GET['mode'] != 'new'): ?>	  
	  <tr>
	    <td align="center" width="100%">
	      <table width="100%" border="0" cellspacing="1" cellpadding="4" >
    
		<tr>
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=po_number<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">PO Number<?php if ($_REQUEST['order_by'] == 'po_number'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php endif; ?><?php endif; ?></a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=order_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">PO Date<?php if ($_REQUEST['order_by'] == 'order_date'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php endif; ?><?php endif; ?></a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=send_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Send Date<?php if ($_REQUEST['order_by'] == 'send_date'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php endif; ?><?php endif; ?></a> </td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px; font-weight:bold; color:#000; font-size:11px;">Received Date </td>
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px; font-weight:bold; color:#000; font-size:11px;">Complete Date </td>
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=vendor_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Vendor Name<?php if ($_REQUEST['order_by'] == 'vendor_name'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php endif; ?><?php endif; ?></a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=spe<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Value/Amount<?php if ($_REQUEST['order_by'] == 'spe'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php endif; ?><?php endif; ?></a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Status<?php if ($_REQUEST['order_by'] == 'name'): ?><?php if ($_REQUEST['order'] == 'asc'): ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/up1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php else: ?><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/down1.gif" border="0" align="absmiddle" style="margin-left:5px;"><?php endif; ?><?php endif; ?></a></td>
		    <?php if ($_SESSION['is_admin_or_not'] == 'y'): ?><td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;">Confirm PO</td><?php endif; ?>
		</tr>
			    <?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
			    <?php $this->assign('ext_cal', 0); ?>
		<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >
		    <a href="po_edit.php?po_id=<?php echo $this->_tpl_vars['k']['id']; ?>
&vendor_id=<?php echo $this->_tpl_vars['k']['vmsid']; ?>
" onmouseout="hideTooltip()" onmouseover="showTooltip(event,'<?php echo $this->_tpl_vars['k']['short_desc']; ?>
');return false"><?php echo $this->_tpl_vars['k']['po_number']; ?>
</a>
		 </td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['order_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php if ($this->_tpl_vars['k']['name'] == 'Sent'): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['send_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php if ($this->_tpl_vars['k']['status'] == 'R'): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['received_on'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php if ($this->_tpl_vars['k']['po_complete_date'] != 0): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['po_complete_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php echo $this->_tpl_vars['k']['vendor_name']; ?>
&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >
		  <?php $_from = $this->_tpl_vars['all_ext']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ext']):
?>
		   <?php if ($this->_tpl_vars['ext']['po_id'] == $this->_tpl_vars['k']['id']): ?>
		   <?php $this->assign('ext_cal', $this->_tpl_vars['ext_cal']+$this->_tpl_vars['ext']['extension']); ?>
		   <?php endif; ?>
		  <?php endforeach; endif; unset($_from); ?>
		  <?php echo $this->_tpl_vars['ext_cal']; ?>
&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php echo $this->_tpl_vars['k']['name']; ?>
&nbsp;</td>
		 <?php if ($_SESSION['is_admin_or_not'] == 'y'): ?>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;">
		    <?php if ($this->_tpl_vars['k']['name'] == 'Change' || $this->_tpl_vars['k']['name'] == 'Sent'): ?>
			    <input type="button" value="Confirm" name="chkPOConf<?php echo $this->_tpl_vars['k']['id']; ?>
" id="chkPOConf<?php echo $this->_tpl_vars['k']['id']; ?>
" value="<?php echo $this->_tpl_vars['k']['id']; ?>
" onclick="javascript: make_po_confirm('<?php echo $this->_tpl_vars['k']['id']; ?>
','<?php echo $this->_tpl_vars['k']['po_number']; ?>
','<?php echo $this->_tpl_vars['k']['vendor_name']; ?>
');">
		    <?php endif; ?>
		  </td>
		 <?php endif; ?>
		</tr>
		  <?php endforeach; else: ?>
				   <tr><td colspan="4" style="padding-left:2px; border:1px solid #eee;" >No items were found in the search</td></tr>
		   <?php endif; unset($_from); ?>
			      <tr>
		  <tr><td>&nbsp;</td></tr>
			<td colspan="10" align="right" class="purchaseorder_page_search_bar">
				   <?php echo $this->_tpl_vars['paging']; ?>

			    </td>
		      </tr>
	    </table>
	    </td>
	  </tr>
      <?php endif; ?>
  </table>

</form>
<?php if ($_GET['mode'] == 'search'): ?>

<script type="text/javascript">
     show_div('search');
</script>

<?php endif; ?>
<?php if ($_GET['mode'] == 'new'): ?>

<script type="text/javascript">
     new_po_div_active();
</script>

<?php endif; ?>
  <?php if ($_POST['mode'] == 'main'): ?>
	<?php echo $_POST['mode']; ?>

	<script type="text/javascript">
				  document.getElementById("findPO").style.display="none";
	</script>
	<?php endif; ?>
  <?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>