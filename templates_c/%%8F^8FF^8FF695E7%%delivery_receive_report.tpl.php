<?php /* Smarty version 2.6.18, created on 2016-06-06 14:37:59
         compiled from purchaseorder/delivery_receive_report.tpl */ ?>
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
function show_div(div_id)
{
	document.getElementById(div_id).style.display="block";
}
function close_div(div_id)
{
	document.getElementById(div_id).style.display="none";
}
function submit_form()
{
	document.getElementById("mode").value="search";
	document.frmPoreport.submit();
}
function go_to(opt)
{
	if(opt==1)
		location.href="delivery_receiver.php";
	if(opt==2)
		location.href="free_delivery_receiver.php";
}
</script>
'; ?>


<?php ob_start(); ?>
<form name="frmPoreport" action="delivery_receive_report.php" method="post">
<input type="hidden" name="mode" id="mode" value="" />
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <!--<td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="Receive New Delivery" name="btnNew" onClick="javascript: document.getElementById('new_delivery').style.display='inline';" /></td>-->
    
    <td align="center" valign="middle"><?php if ($_SESSION['mode_in_session'] == 'search_dr'): ?><input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='delivery_receive_report.php?mode=all&page_action=material&color=A1';" /><?php endif; ?></td>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="Search Delivery  " onclick="javascript: show_div('search');" /></td>
   
  </tr>
</table>
<table width="" style="float:right;"><tr><td align="right"><font color="red"><b>


<input type="radio" name="radGo" onclick="javascript: location.href='free_delivery_receive_report.php';" <?php if ($this->_tpl_vars['free_delivery'] == '1'): ?>checked<?php endif; ?>> Free material<br>
	<input type="radio" name="radGo" onclick="javascript: location.href='delivery_receive_report.php';" <?php if ($this->_tpl_vars['free_delivery'] != '1'): ?>checked<?php endif; ?>> PO material
	
	





</b></font></td></tr></table>
<div style="clear:both;"></div>
<div id="new_delivery" style="display: none;">
  Receive New Delivery: <select name="selReceive" onchange="javascript: go_to(this.value);">
			<option value="0">--Select--</option>
			<option value="1">Receive Delivery(With PO)</option>
			<option value="2">Receive Delivery(Free material)</option>
		</select>
</div>

<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td>&nbsp;
    
</td></tr></table>



<!-- start of search div -->		
	<div id="search" style="display:none;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr><td align="left">&nbsp;</td></tr>
          <tr>
            <td colspan="2"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
              <tr>
                <td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="submit_form();"/></td>
                <td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
              </tr>
            </table></td>
	     <td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
	   <tr><td align="left">&nbsp;</td></tr>
	  <tr>
            <td width="21%" style="padding-left:7px;" align="left"><strong>Find PO</strong></td>
            <td width="28%">&nbsp;</td>
            <td colspan="3" class="home_links" align="right" style="padding-right:15px;">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3" align="left" valign="top">
              <table width="55%" border="0" cellspacing="2" cellpadding="4">
              <tr>
            <td align="left">PO Number&nbsp;:</td>
            <td><input type="text" name="txtPO" class="txtboxs" id="txtPO" AUTOCOMPLETE=OFF value="" /></td>
          </tr>
          <tr>
            <td align="left">Vendor&nbsp;:</td>
            <td><div id=txtArea >
					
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
            <td align="left">PO Status&nbsp;:</td>
            <td><select name="po_status_id" id="po_status_id">
            	<option value="">Select one</option>
            	<option value="7">Complete</option>
            	<option value="8">Confirmed(New Price)</option>
            	<option value="9">Confirmed(PO Price)</option>
            
            </td>
          </tr>
          
          
            </table>
            </td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td align="left" valign="top" colspan="6"></td></tr>
          <tr><td></td></tr>
          <tr>
            <td align="center" colspan="3">
               <!-- <table width="100%" border="0" cellspacing="0" cellpadding="0">
				
                  <tr>
                    <td style="width:2%;"><input type="radio" name="checkbox" value="1" /></td>
                    <td width="98%">Open</td>
                   
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="2" /></td>
                    <td>Sent</td>
                  
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="3" /></td>
                    <td>Partially Received</td>
                   
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="4" /></td>
                    <td>Received</td>
                   
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="5" /></td>
                    <td>Closed</td>
                  
                  </tr>
                </table>-->
			
			</td>
          </tr>
         
          <tr>
            <td colspan="3" align="center" style="padding-top:10px">
             <table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
              <tr>
                <td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="submit_form();"/></td>
                <td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
              </tr>
            </table>
            </td>           
          </tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
      </div>
<!-- end of search div -->

 
<table width="100%" border="0" cellspacing="0" cellpadding="0">
	
      <tr>
        <td align="center"  style="padding-top:15px" width="100%">
          <table width="100%" border="0" cellspacing="1" cellpadding="4">
          <!--<tr>
            <td align="center" valign="middle" height="30" colspan="4" class="headingPage">List View</td>
          </tr>-->
		  <tr>
		    <td colspan="10" align="right" class="material_receiving_search_bar">
			   <?php echo $this->_tpl_vars['paging']; ?>
			
           </td>
           <tr>
		    <td colspan="10" align="right" height="13">			
           </td>
		  </tr>
            <tr>
	      <td class="cellHead">Delivery ID</td>
	      <td class="cellHead">Delivery Date</td>
          <td class="cellHead">PO</td>
          <td class="cellHead">PO Date</td>
	      <td class="cellHead">PO Status</td>
	      <td class="cellHead">Vendor</td>
	      <td class="cellHead">Material ID</td>
	      <td class="cellHead">Material Name</td>
	      <td class="cellHead">PO Qty</td>
              
            </tr>
	<?php $this->assign('count', 0); ?>
	<?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
		
            <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
              <td>
			  <a href="<?php if ($this->_tpl_vars['free_delivery'] == '1'): ?>info_free_delivery_receiver.php?last_id=<?php echo $this->_tpl_vars['k']['pdrid']; ?>
&order_by=<?php echo $_REQUEST['order_by']; ?>
&order=<?php echo $_REQUEST['order']; ?>
&page=<?php echo $_REQUEST['page']; ?>
<?php else: ?>info_delivery_receiver.php?last_id=<?php echo $this->_tpl_vars['k']['pdrid']; ?>
&page_action=mr&color=Z1&order_by=<?php echo $_REQUEST['order_by']; ?>
&order=<?php echo $_REQUEST['order']; ?>
&page=<?php echo $_REQUEST['page']; ?>
<?php endif; ?>"><?php echo $this->_tpl_vars['k']['pdrid']; ?>
&nbsp;</a>			
 	     </td>
 	     <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['receive_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>&nbsp;</td>
              <td><a target="_blank" href="po_edit.php?po_id=<?php echo $this->_tpl_vars['k']['poid']; ?>
&vendor_id=<?php echo $this->_tpl_vars['k']['vmid']; ?>
"><?php echo $this->_tpl_vars['k']['po_number']; ?>
</a></td>
	      <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['order_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
	      <td><?php echo $this->_tpl_vars['k']['name']; ?>
</td>
		<td><?php echo $this->_tpl_vars['k']['vendor_name']; ?>
</td>
		<td><?php echo $this->_tpl_vars['k']['mmid']; ?>
</td>
		<td><?php echo $this->_tpl_vars['k']['material_name']; ?>
</td>
		<td><?php echo $this->_tpl_vars['k']['qty_ordered']; ?>
 <?php echo $this->_tpl_vars['k']['cbmname']; ?>
</td>	  
              
            </tr>
		
              <?php endforeach; else: ?>
			       <tr><td colspan="3">No items were found</td></tr>
               <?php endif; unset($_from); ?>
			  <tr>
		    <td colspan="10" align="right" class="material_receiving_search_bar">
			       <?php echo $this->_tpl_vars['paging']; ?>
			
            </td>
		  </tr>
        </table>
       </td>
      </tr>
  </table>

</form>
 
  <?php $this->_smarty_vars['capture']['receiveReport'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['receiveReport'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>