<?php /* Smarty version 2.6.18, created on 2016-06-06 14:36:40
         compiled from purchaseorder/pending_delivery.tpl */ ?>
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
<form name="frmPoreport" action="" method="post">
<input type="hidden" name="mode" id="mode" value="" />
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="Receive New Delivery" name="btnNew" onClick="javascript: document.getElementById('new_delivery').style.display='inline';" /></td>

<!-- <?php if ($this->_tpl_vars['free_delivery'] == '1'): ?>free_delivery_receiver.php<?php else: ?>delivery_receiver.php<?php endif; ?>?order_by=<?php echo $_REQUEST['order_by']; ?>
&order=<?php echo $_REQUEST['order']; ?>
&page=<?php echo $_REQUEST['page']; ?>
-->
    
    <td align="center" valign="middle"><?php if ($_SESSION['mode_in_session'] == 'search_dr'): ?><input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='delivery_receive_report.php?mode=all&page_action=material&color=A1';" /><?php endif; ?></td>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="Search Delivery" onclick="javascript: show_div('search');" /></td>
  </tr>
</table>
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
<div id="search" style="display:none;">
<table width="100%">

      <tr>
        <td align="left" style="padding-top:15px; padding-left:15px;">
		 		 PO Number :  <input type="text" name="txtPO" class="txtboxs" id="txtPO" AUTOCOMPLETE=OFF value="" />
		</td>
		<td align="right"><a href="#" onclick="javascript: close_div('search')"><strong>XCLOSE</strong></a></td>
      </tr>
	   <tr>
        <td align="left" style="padding-top: 5px; padding-left: 93px;" colspan="2">
		 		 <input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" />
		</td>
      </tr>
	 
</table>
 </div>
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
              <td class="cellHead">PO</td>
              <td class="cellHead">PO Date</td>
	      <td class="cellHead" width="25%">PO Status</td>
	      <td class="cellHead">Vendor</td>
	      <td class="cellHead">Material ID</td>
	      <td class="cellHead">Material Name</td>
	      <td class="cellHead">PO Qty</td>
              
            </tr>
	<?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
            <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
              <td align="left" class="td_sub" ><a target="_blank" href="po_edit.php?po_id=<?php echo $this->_tpl_vars['k']['poid']; ?>
&vendor_id=<?php echo $this->_tpl_vars['k']['vmid']; ?>
"><?php echo $this->_tpl_vars['k']['po_number']; ?>
</a></td>
              <td align="left" class="td_sub" ><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['k']['order_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
	      <td align="left" >
		<?php echo $this->_tpl_vars['k']['name']; ?>

	     </td>
			  
              <td align="left" class="td_sub" ><?php echo $this->_tpl_vars['k']['vendor_name']; ?>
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
			       <tr><td colspan="3">No pending delivery</td></tr>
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