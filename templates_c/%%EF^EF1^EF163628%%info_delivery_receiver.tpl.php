<?php /* Smarty version 2.6.18, created on 2016-06-07 13:56:29
         compiled from purchaseorder/info_delivery_receiver.tpl */ ?>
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
<?php echo '
<script language="javascript">

function  receive()
{
	   document.frmReceiver.mode.value="edit_rec";
	   document.frmReceiver.submit();
}
function active_box(value,id,count)
{
		
		box_name_extra=id+count;
		if(value=="Good")
		{
			document.getElementById("note"+box_name_extra).value="";
			document.getElementById("note"+box_name_extra).disabled=true;
		}else{
			document.getElementById("note"+box_name_extra).disabled=false;
		}
}
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmReceiver" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value="">
<input type="hidden" name="mat_ids" id="mat_ids" value="" />
<input type="hidden" name="box_numbers" id="box_numbers" value="0" />
<input type="hidden" name="mat_id" id="mat_id" value="" />
<input type="hidden" name="po_id" id="po_id" value="<?php echo $this->_tpl_vars['po_id']; ?>
" />
<?php $_from = $this->_tpl_vars['result']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['delivery']):
?>
<?php endforeach; endif; unset($_from); ?>
<table width="50%" border="0" cellspacing="0" cellpadding="0" align="center" >
  <tr>
    <td height="34" colspan="4" align="center" class="txtBlackbold_normal" style="padding-bottom:3px"><?php echo $this->_tpl_vars['error']; ?>
<?php echo $_REQUEST['err']; ?>
</td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" >
  <tr>
    <td ><fieldset><legend>General Info.</legend>
<table width="91%" border="0" cellspacing="0" cellpadding="0" align="center" >

  <tr>
    <td width="44%" valign="top"><div align="right">PO. No. </div></td>
    <td width="4%" valign="top">&nbsp;</td>
    <td width="52%"  valign="top"><?php echo $this->_tpl_vars['delivery']['po_number']; ?>

	<input type="hidden" name="selPo" id="selPo" value="<?php echo $this->_tpl_vars['delivery']['poid']; ?>
" />
	    
	</td>
  </tr>
   <tr>
    <td width="44%" valign="top"><div align="right">Vendor Name</div></td>
    <td width="4%" valign="top">&nbsp;</td>
    <td width="52%"  valign="top"><?php echo $this->_tpl_vars['delivery']['vendor_name']; ?>

	
	    
	</td>
  </tr>
  <tr>
    <td width="44%" valign="top"><div align="right">Supplier Name</div></td>
    <td width="4%" valign="top">&nbsp;</td>
    <td width="52%"  valign="top"><?php echo $this->_tpl_vars['delivery']['vendor_name']; ?>

	<input type="hidden" name="selPo" id="selPo" value="<?php echo $this->_tpl_vars['delivery']['poid']; ?>
" />
	    
	</td>
  </tr>
  <tr>
		<td style="padding-top:5px;"><div align="right">Shipping Company</div></td>
		<td>&nbsp;</td>
		<td style="padding-top:5px;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'ship_comp','class' => 'textarea_text','field' => 'method','var' => $this->_tpl_vars['ship_method'],'index' => $this->_tpl_vars['delivery']['shipping_comp'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
  </tr>
   <tr>
    <td align="right" style="padding-top:5px;">Tracking No / Way Bill No</td>
    <td>&nbsp;</td>
    <td style="padding-top:5px;"><input type="text" name="selTrack" id="selTrack" value="<?php echo $this->_tpl_vars['delivery']['tracking_no']; ?>
" /></td>
  </tr>
    <tr>
    <td align="right" style="padding-top:5px;">Shipping/COD Charge</td>
    <td>&nbsp;</td><td style="padding-top:5px;"><input type="text" name="selCOD" id="selCOD" value="<?php echo $this->_tpl_vars['delivery']['shipping_charge']; ?>
" /></td>
  </tr>
<tr>
    <td align="right" style="padding-top:5px;">Delivery received By</td>
    <td>&nbsp;</td><td style="padding-top:5px;"><?php echo $this->_tpl_vars['delivery']['receive_by']; ?>
</td>
  </tr>
  <tr>
    <td align="right" style="padding-top:5px;">Receiving Report Generated on</td>
    <td>&nbsp;</td><td style="padding-top:5px;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['delivery']['receive_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
  </tr>
  <tr>
    <td colspan="4" align="center"><!--<input type="submit" name="Submit" value="RECEIVE" />--></td>
  </tr>
</table>
</fieldset></td></tr></table>
<fieldset><legend>Box/Pallet Information</legend>
<table width="100%">
<tr><td>Material Id</td><td>Material Name</td><td>Delivery Method</td><td>No. Delivered</td></tr>
	<?php $this->assign('count_total', 1); ?>
	<?php $_from = $this->_tpl_vars['result']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mat_info']):
?>
			
	
	<tr>
	<td><?php echo $this->_tpl_vars['mat_info']['mmid']; ?>
</td>
	<td><?php echo $this->_tpl_vars['mat_info']['material_name']; ?>
</td>
	<td><?php if ($this->_tpl_vars['mat_info']['delivery_method'] == 'p'): ?>By Pallet<?php endif; ?><?php if ($this->_tpl_vars['mat_info']['delivery_method'] == 'b'): ?>By Box<?php endif; ?>
	</td>
	<td><?php echo $this->_tpl_vars['mat_info']['no_of_delivered']; ?>
</td>
    </tr>
    <tr>	
    
	<?php $this->assign('count', 1); ?>
	<td colspan="4">
               <?php if ($this->_tpl_vars['mat_info']['delivery_method'] == 'p'): ?>
		<div id="Pallet_info" >
			<fieldset><legend>Delivery Detail</legend>
			
			<table width="100%" border="0">
			<tr>
			<td><b>Pallet</b></td><td><b>Condition</b></td><td><b>Note</b></td><td><b>Good Box</b></td><td><b>Damaged Box</b></td><td><b>Condition Note</b></td><td><b>Image</b></td>
			</tr>
				<?php $_from = $this->_tpl_vars['box_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['box_info']):
?>
				<?php if ($this->_tpl_vars['box_info']['material_id'] == $this->_tpl_vars['mat_info']['mmid'] && $this->_tpl_vars['mat_info']['delivery_method'] == 'p'): ?>
				<tr>
					<td width="12%">Pallet<?php echo $this->_tpl_vars['count']; ?>
</td>
					<td width="12%"><?php if ($this->_tpl_vars['box_info']['pallet_cond'] == 'g'): ?>Good<?php endif; ?><?php if ($this->_tpl_vars['box_info']['pallet_cond'] == 'd'): ?>Damaged<?php endif; ?></td>
					<td width="12%">
					<?php echo $this->_tpl_vars['box_info']['pallet_note']; ?>

					</td>
				<td width="12%"><?php echo $this->_tpl_vars['box_info']['number_of_boxes']; ?>

								</td>
					<td width="12%">
							<?php echo $this->_tpl_vars['box_info']['damaged_box_no']; ?>
</td>
				<td width="40%">
							<?php echo $this->_tpl_vars['box_info']['box_note']; ?>
</td>
				<td width="12%">
							<?php if ($this->_tpl_vars['box_info']['image']): ?>
							<a href="../uploads/images/box_condition/<?php echo $this->_tpl_vars['box_info']['image']; ?>
" target="_blank"><img src="../uploads/images/box_condition/<?php echo $this->_tpl_vars['box_info']['image']; ?>
" height="80" width="80"></a>
							<?php else: ?>
							<img src="../uploads/images/no_image.jpg" height="80" width="80">
							<?php endif; ?>
							
							</td>
				</tr>
				<?php endif; ?>
				<?php endforeach; endif; unset($_from); ?>
                               
			</table>
			
			</fieldset>

		</div>
		<?php endif; ?>
		<?php if ($this->_tpl_vars['mat_info']['delivery_method'] == 'b'): ?>
		<div id="box_info">
		<fieldset><legend>Delivery Detail</legend>
			
			<table width="100%" border="0">
			   <tr>
			   <td><b>Good Box</b></td><td><b>Damaged Box</b></td><td><b>Condition Note</b></td><td><b>Image</b></td>
			</tr>
			  
				<?php $this->assign('bxt', 0); ?>
				<?php $_from = $this->_tpl_vars['box_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['box_info']):
?>
				<?php if ($this->_tpl_vars['box_info']['material_id'] == $this->_tpl_vars['mat_info']['mmid'] && $this->_tpl_vars['mat_info']['delivery_method'] == 'b' && $this->_tpl_vars['box_info']['number_of_boxes']): ?>
				<?php if ($this->_tpl_vars['bxt'] == 0): ?>
				<?php $this->assign('bxt', 1); ?>
				<tr>
							
							<td><?php echo $this->_tpl_vars['box_info']['number_of_boxes']; ?>
</td>
							
							<td><?php echo $this->_tpl_vars['box_info']['damaged_box_no']; ?>
</td>
							
							<td><?php echo $this->_tpl_vars['box_info']['box_note']; ?>
</td>
							
							<td>
							<?php if ($this->_tpl_vars['box_info']['image']): ?>
							<a href="../uploads/images/box_condition/<?php echo $this->_tpl_vars['box_info']['image']; ?>
" target="_blank"><img src="../uploads/images/box_condition/<?php echo $this->_tpl_vars['box_info']['image']; ?>
" height="80" width="80"></a>
							<?php else: ?>
							<img src="../uploads/images/no_image.jpg" height="80" width="80">
							<?php endif; ?>
							
							</td>
						</td>
				</tr>
				<?php endif; ?>
 				<?php endif; ?>
				<?php endforeach; endif; unset($_from); ?>
                               
			</table>
			
			</fieldset>
		
	        </div>
		<?php endif; ?>
			</td>
		
		
		</tr>
	<?php endforeach; endif; unset($_from); ?>	
		<input type="hidden" name="total_count" value="">
		</table>
	
</fieldset>
	<input type="hidden" name="txtTotalrow" id="txtTotalrow" value="<?php echo $this->_tpl_vars['count_total']; ?>
" />

<br />
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><br />
<table width="50%" border="0" cellspacing="0" cellpadding="0" align="center" >
  
<tr>
    <td width="43%" align="right" style="padding-right:10px"><input type="button" name="btnBack" value="BACK" onclick="javascript: location.href='delivery_receive_report.php?<?php echo $this->_tpl_vars['query_string']; ?>
'" /></td>
	<td width="57%" align="left" ><input type="button" name="Submit" value="SAVE" onClick="javascript: receive();" /></td>
  </tr>
</table>
</form>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>