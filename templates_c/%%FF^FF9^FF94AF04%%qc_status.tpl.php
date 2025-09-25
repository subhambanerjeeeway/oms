<?php /* Smarty version 2.6.18, created on 2016-06-06 15:04:22
         compiled from shipments/qc_status.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script language="javascript">
function search_mode()
{
   document.getElementById("mode").value="search";
}
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmQC" method="post" action="qc_status.php?qc_status=<?php echo $_REQUEST['qc_status']; ?>
">
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="qcid" id="qcid" value="">
<input type="hidden" name="mate_code" id="mate_code" value="">
<input type="hidden" name="return_url" id="return_url" value="qc">
<input type="hidden" name="cid" id="cid" value="">
<table width="100%"><tr><td width="30%">
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%"><!--<input type="button" value="  New  " name="btnNew" class="buttons" onClick="javascript: document.getElementById('new_qc').style.display='inline';" />-->

    <input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='qc_status.php?mode=all&qc_status=<?php echo $_REQUEST['qc_status']; ?>
';" />
	
    </td>
    
    <td align="center" valign="middle">
   </td>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="  Search  " onclick="javascript: document.getElementById('search').style.display='inline';" /></td>
    
  </tr>
</table>
</td><td width="70%">
Status:<select onchange="javascript: location.href='qc_status.php?mode=all&qc_status='+this.value">
			<option value="pending">--Select--</option>
			<option value="all" <?php if ($_REQUEST['qc_status'] == 'all'): ?>selected<?php endif; ?>>All</option>
			<option value="pending" <?php if ($_REQUEST['qc_status'] == 'pending'): ?>selected<?php endif; ?>>Pending</option>
			<option value="process" <?php if ($_REQUEST['qc_status'] == 'process'): ?>selected<?php endif; ?>>In-Process</option>
			<option value="submit" <?php if ($_REQUEST['qc_status'] == 'submit'): ?>selected<?php endif; ?>>Submitted</option>
			<option value="released" <?php if ($_REQUEST['qc_status'] == 'released'): ?>selected<?php endif; ?>>Released</option>
			<option value="rejected" <?php if ($_REQUEST['qc_status'] == 'rejected'): ?>selected<?php endif; ?>>Rejected</option>
			<option value="cancelled" <?php if ($_REQUEST['qc_status'] == 'cancelled'): ?>selected<?php endif; ?>>Cancelled</option>
			<!--<option value="deviation" <?php if ($_REQUEST['qc_status'] == 'deviation'): ?>selected<?php endif; ?>>Deviations</option>-->
		</select>
   </td>
</tr></table>



<!--    NEW QC SELECT MATERIAL DIV  -->
<div style="clear:both;"><DIV id="new_qc" style="display: none;">
	Select a Material:
	<select name="material_code" onchange="javascript: location.href='qc.php?code='+this.value">
		<option value="0">--Select--</option>
	<?php $_from = $this->_tpl_vars['pending_qcs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['qc']):
?>
		<option value="<?php echo $this->_tpl_vars['qc']['material_code']; ?>
"><?php echo $this->_tpl_vars['qc']['material_name']; ?>
 <?php echo $this->_tpl_vars['qc']['material_code']; ?>
</option>
	<?php endforeach; endif; unset($_from); ?>
	</select>
      </div></div>

<!-- END OF NEW QC  -->

<!--  SEARCH DIV  -->
<div id="search" style="display:none;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
		<td align="left">&nbsp;</td>
	  </tr>
	   <tr>
            	 <td colspan="2" align="center"><input type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/>&nbsp;</td>
		 <td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
	  <tr>
            <td width="21%" style="padding-left:7px;" align="left"><strong>Find QC</strong></td>
            <td width="28%"></td>
            <td colspan="3" class="home_links" align="right" style="padding-right:15px;">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3" align="left" valign="top">
              <table width="80%" border="0" cellspacing="2" cellpadding="4">
              <tr>
            	<td align="left">Material Code&nbsp;:</td>
           	<td><input name="txtPo" type="text" value="" class="txtboxs" autocomplete="off" /></td>
             </tr>
             <tr>
		<td align="left">Supplier Name&nbsp;:</td>
		<td><div id=txtArea ><input type="text" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="vendor" onkeyup="specified_search_function_for_qc(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_qc');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" /></div><div id="search_vendor" style="display:none;" class="tile"></div>
		</td>
          </tr>
	  <tr>
            <td align="left">Material Name&nbsp;:</td>
            <td><div id=txtArea2 >
		<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="material" onkeyup="specified_search_function_for_qc(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','<?php if ($_REQUEST['qc_status'] == 'pending'): ?>material_pending_qc<?php elseif ($_REQUEST['qc_status'] == 'all'): ?>material_qc_all<?php else: ?>material_qc<?php endif; ?>');" value="" ><input type="hidden"  id='material_idval'  name='material_idval' /></div><div id="search_material" style="display:none;" class="tile" ></div></td>
          </tr>
	  <tr>
            <td align="left">Material ID&nbsp;:</td>
            <td>
		<input type="text" name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="search_material_id">
	    </td>
          </tr>
 	 <tr>
            <td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/>&nbsp;</td>
          </tr>
            </table>
            </td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
      </div>
<!-- END OF SEARCH DIV -->

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 <tr>
     <td colspan="11"></td>
  </tr>
<tr>
     <td class="purchaseorder_page_search_bar" colspan="11"><div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div></td>
  </tr>
  <tr>
    <td class="textbox_text_delimited"><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=qbiid<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">QC ID</a></td>
    <td class="textbox_text_delimited"><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=mmid<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Material Id</a></td>
    <td class="textbox_text_delimited"><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Material Name</a></td></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Material Code</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=date_delivery<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Delivery Date</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=date_received<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Receive Date</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=vendor_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Supplier Name</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=modified_on<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">QC Date</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=qc_status<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">QC Status</a></td>
   <?php if ($_SESSION['qc_status'] == 'released'): ?><td class="textbox_text_delimited">Location</td><?php endif; ?>
   <td class="textbox_text_delimited"><b>Operation</b></td>
  </tr>
  <?php $this->assign('count', 0); ?>
  <?php $_from = $this->_tpl_vars['qc_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['qc_info']):
?>
	<?php if ($this->_tpl_vars['qc_info']['qbiid'] != $this->_tpl_vars['count'] || ! $this->_tpl_vars['qc_info']['qbiid']): ?>
  <tr>
    <td><a href="qc.php?last_id=<?php echo $this->_tpl_vars['qc_info']['qbiid']; ?>
&code=<?php echo $this->_tpl_vars['qc_info']['material_code']; ?>
&vendor=<?php echo $this->_tpl_vars['qc_info']['vmid']; ?>
&page_action=qc&color=Y2"><?php echo $this->_tpl_vars['qc_info']['qbiid']; ?>
</a></td>
    <td><?php echo $this->_tpl_vars['qc_info']['mmid']; ?>
</td>
    <td><?php if ($this->_tpl_vars['qc_info']['mrqc'] < '2' && $this->_tpl_vars['qc_info']['mrqc'] == '1'): ?><a href="qc.php?code=<?php echo $this->_tpl_vars['qc_info']['material_code']; ?>
&page_action=qc&color=Y2" title="Perform QC"><?php echo $this->_tpl_vars['qc_info']['material_name']; ?>
</a><?php else: ?><?php echo $this->_tpl_vars['qc_info']['material_name']; ?>
<?php endif; ?></td>
    <td><a href="<?php if ($this->_tpl_vars['qc_info']['po_id'] == '0'): ?>free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['qc_info']['mrid']; ?>
&material_id=<?php echo $this->_tpl_vars['qc_info']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['qc_info']['delivery_receiver_id']; ?>
<?php else: ?>material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['qc_info']['mrid']; ?>
&material_id=<?php echo $this->_tpl_vars['qc_info']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['qc_info']['delivery_receiver_id']; ?>
<?php endif; ?>" target="_blank"><?php echo $this->_tpl_vars['qc_info']['material_code']; ?>
</td>
    <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['qc_info']['date_delivery'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
     <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['qc_info']['date_received'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
    <td><?php echo $this->_tpl_vars['qc_info']['vendor_name']; ?>
</td>
    <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['qc_info']['modified_on'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
    <td><?php if ($this->_tpl_vars['qc_info']['qc_status'] == ''): ?> Pending <?php else: ?><?php echo $this->_tpl_vars['qc_info']['qc_status']; ?>
<?php endif; ?></td>
    <?php if ($_SESSION['qc_status'] == 'released'): ?>
    <td>
	<?php if ($this->_tpl_vars['qc_info']['location'] == 0): ?>
		Not Assigned
	<?php else: ?>
		<?php $_from = $this->_tpl_vars['qc_info']['location']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['loc_info'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['loc_info']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['loc_info']):
        $this->_foreach['loc_info']['iteration']++;
?>
		<?php if (($this->_foreach['loc_info']['iteration']-1) > 0): ?> || <?php endif; ?><a href="../material/material_location_assign.php?mode=edit&qcid=<?php echo $this->_tpl_vars['loc_info']['qcid']; ?>
&mate_code=<?php echo $this->_tpl_vars['loc_info']['material_code']; ?>
&return_url=qc&cid=<?php echo $this->_tpl_vars['loc_info']['id']; ?>
&height=200&width=600" class="thickbox"><font color="Red"><b><?php echo $this->_tpl_vars['loc_info']['loc_id_num']; ?>
</b></font></a>  
		<?php endforeach; endif; unset($_from); ?>
	<?php endif; ?>
    </td>
    <?php endif; ?>
    <td align="center"><?php if ($this->_tpl_vars['qc_info']['qc_status'] != 'Released'): ?><input type="button" name="btnStart" value="Start QC" onclick="javascript: location.href='check_befor_qc.php?code=<?php echo $this->_tpl_vars['qc_info']['material_code']; ?>
&qcId=<?php echo $this->_tpl_vars['qc_info']['qbiid']; ?>
'"><?php endif; ?></td>
  </tr>
	<?php $this->assign('count', $this->_tpl_vars['qc_info']['qbiid']); ?>
	<?php endif; ?>
  <?php endforeach; else: ?>
   <tr><td colspan="11">No Record Listed</td></tr>

  <?php endif; unset($_from); ?>
<tr>
     <td class="purchaseorder_page_search_bar" colspan="11"><div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div></td>
  </tr>
</table>
</form>
<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>