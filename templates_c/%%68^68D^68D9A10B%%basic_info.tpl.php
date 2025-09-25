<?php /* Smarty version 2.6.18, created on 2016-06-06 16:02:11
         compiled from shipments/basic_info.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'string_format', 'shipments/basic_info.tpl', 458, false),array('modifier', 'strpos', 'shipments/basic_info.tpl', 637, false),)), $this); ?>
<script language="javascript">
function get_unit(val,to_name)
{
	<?php $_from = $this->_tpl_vars['costbasis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['cost']):
?>
		if(<?php echo $this->_tpl_vars['cost']['id']; ?>
==val)
			document.getElementById(to_name).value=document.getElementById(to_name).value+" "+"<?php echo $this->_tpl_vars['cost']['name']; ?>
";
	<?php endforeach; endif; unset($_from); ?>

//alert(to_name);
}
function set_date_not(date_field,click_val,img)
{
	if(document.getElementById(click_val).checked==true)
	{
		document.getElementById(date_field).value="Not Specified";
		document.getElementById(date_field).readOnly=true;
		document.getElementById(img).style.display="none";
	}
	if(document.getElementById(click_val).checked==false)
	{
		document.getElementById(date_field).value="";
		document.getElementById(date_field).readOnly=false;
		document.getElementById(img).style.display="inline";
	}

}
function submitPage(doc_type)
{
	if(doc_type=='Shipping')
	{
        
                if(document.getElementById("del_shippingticket") != null)
                {
                    if(document.getElementById("del_shippingticket").checked==false)
                    {
                            if(document.getElementById("shippingticket").value.search(/\S/)==-1)
                            {
                                    alert("Please upload the shipping docs");
                                    document.getElementById("shippingticket").focus();
                                    return false;	
                            }
                            return true;
                    }
                }
                else
                 {
                       
                       if(document.getElementById("shippingticket").value.search(/\S/)!=-1)
                            {
                                    return true;	
                            }
                    
                    return false;
                 }
	}
	if(doc_type=='Packing')
	{
        if(document.getElementById("del_packingslip") != null)
                {
		if(document.getElementById("del_packingslip").checked==false)
		{
			if(document.getElementById("packingslip").value.search(/\S/)==-1)
			{
				alert("Please upload the packing slip");
				document.getElementById("packingslip").focus();
				return false;	
			}
			return true;
		}
                }
                else
                 {
                 
                       if(document.getElementById("packingslip").value.search(/\S/)!=-1)
                            {
                                    return true;	
                            }
                    return false;
                 }
	}
	if(doc_type=='box_label')
	{
        if(document.getElementById("del_boxlabel") != null)
                {
		if(document.getElementById("del_boxlabel").checked==false)
		{
			if(document.getElementById("boxlabel").value.search(/\S/)==-1)
			{
				alert("Please upload the box label");
				document.getElementById("boxlabel").focus();
				return false;	
			}
			return true;
		}
                }
                else
                 {
                 
                      if(document.getElementById("boxlabel").value.search(/\S/)!=-1)
                            {
                                    return true;	
                            }
                    return false;
                 }
	}
	if(doc_type=='msds')
	{
        if(document.getElementById("del_msds") != null)
                {
		if(document.getElementById("del_msds").checked==false)
		{
			if(document.getElementById("msds").value.search(/\S/)==-1)
			{
				alert("Please upload the MSDS Doc");
				document.getElementById("msds").focus();
				return false;	
			}
			return true;
		}
                }
                else
                 {
                 
                        if(document.getElementById("msds").value.search(/\S/)!=-1)
                            {
                                    return true;	
                            }
                    return false;
                 }
	}
	if(doc_type=='coa')
	{
        if(document.getElementById("del_coa") != null)
                {
		if(document.getElementById("del_coa").checked==false)
		{
			if(document.getElementById("coa").value.search(/\S/)==-1)
			{
				alert("Please upload the coa Doc");
				document.getElementById("coa").focus();
				return false;	
			}
			return true;
		}
                }
                else
                 {
                 
                         if(document.getElementById("coa").value.search(/\S/)!=-1)
                            {
                                    return true;	
                            }
                    return false;
                 }
	}
}
</script>

<form name="frmbasicinfo" action="" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" id="mode" value="<?php echo $this->_tpl_vars['mode']; ?>
" />
<input type="hidden" name="po_id" id="po_id" value="<?php echo $this->_tpl_vars['basicInfo']['po_id']; ?>
" />
<input type="hidden" name="delivery_id" value="<?php if ($this->_tpl_vars['delivery_id']): ?><?php echo $this->_tpl_vars['delivery_id']; ?>
<?php else: ?><?php echo $_REQUEST['delivery_id']; ?>
<?php endif; ?>" />
<input type="hidden" name="material_id" value="<?php if ($this->_tpl_vars['material_id']): ?><?php echo $this->_tpl_vars['material_id']; ?>
<?php else: ?><?php echo $_REQUEST['material_id']; ?>
<?php endif; ?>" />
<input type="hidden" name="vendor_id" value="<?php if ($this->_tpl_vars['basicInfo']['vendor_id']): ?><?php echo $this->_tpl_vars['basicInfo']['vendor_id']; ?>
<?php else: ?><?php echo $_REQUEST['vendor_id']; ?>
<?php endif; ?>" />
<input type="hidden" name="query_str" value="<?php echo $this->_tpl_vars['query_string']; ?>
" />
<input type="hidden" name="permission" id="permission" value="0">
<input type="hidden" name="check_qc" id="check_qc" value="<?php echo $this->_tpl_vars['check_qc_required']; ?>
">
<input type="hidden" name="prev_remaining_qty" id="prev_remaining_qty" value="<?php echo $this->_tpl_vars['prev_remaining']['remaining_qty']; ?>
">
<input type="hidden" name="qc_status" id="qc_status" value="<?php echo $this->_tpl_vars['basicInfo']['qc_status']; ?>
" />
<table width="100%" border="0" cellspacing="2" cellpadding="2">
		
         
		<tr>
		<td colspan="3" align="center">The fields marked as <span class="style1">*</span> are required </td>
		</tr>
</table>
<fieldset><legend><strong>General Information</strong></legend>
<table width="100%" border="0" cellspacing="2" cellpadding="2">
		<?php if ($this->_tpl_vars['message']): ?>
			<tr>
				<td colspan="3" align="center"><span class="style1"> <?php echo $this->_tpl_vars['message']; ?>
<?php if ($this->_tpl_vars['error']): ?><br><?php echo $this->_tpl_vars['error']; ?>
<?php endif; ?></span></td>
			</tr>
		<?php endif; ?>
		<tr>
		<td width="16%" align="left" class="txtBlackbold_normal">Material Code #:</td>
		<td width="23%"><?php echo $this->_tpl_vars['material_code']; ?>
</td>
  		</tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal">Material Id :  </td> 
            <td colspan="3"><?php echo $this->_tpl_vars['basicInfo']['mmid']; ?>
</td>    
          </tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal">Material Name :  </td> 
            <td colspan="3"><?php echo $this->_tpl_vars['basicInfo']['material_name']; ?>
</td>    
          </tr>
		  <tr>
            <td width="16%" class="txtBlackbold_normal">Receiving Report Generated on:  </td> 
            <td width="23%"><input name="date_received" type="hidden" class="textarea_text" id="date_received" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['date_received'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>"  /><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['date_received'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>    
            <td width="61%" class="txtBlackbold_normal">W&L Item Nos :<input type="hidden" name="wlitem_no" value="<?php if ($this->_tpl_vars['basicInfo']['item_id']): ?><?php echo $this->_tpl_vars['basicInfo']['item_id']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['wl_item_no']; ?>
<?php endif; ?>" id="wlitem_no"  class="textarea_text"/>   
		<?php if ($this->_tpl_vars['basicInfo']['item_id']): ?>
			<?php echo $this->_tpl_vars['basicInfo']['item_id']; ?>

		<?php else: ?>
			<?php echo $this->_tpl_vars['basicInfo']['wl_item_no']; ?>

		<?php endif; ?>
		                <?php if ($this->_tpl_vars['basicInfo']['material_receive_status_id'] >= '3'): ?>
			<br><br><input type="button" name="btnPermission" value="Request Edit Permission" onclick="javascript: set_permission();">
		<?php endif; ?>
		<?php if ($this->_tpl_vars['basicInfo']['material_receive_status_id'] >= '1'): ?>
			&nbsp;&nbsp;<a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&print=Print" target="_BLANK">  <font color="red">Print</font></a>
		<?php endif; ?>
	     </td>
          </tr>
          
          <tr>
            <td class="txtBlackbold_normal">Material Supplied As : </td>
			<td colspan="3" align="left"><!--<select name="form_when_received_id" id="form_when_received_id">
			<option value="Bulk">Bulk</option>
			<option value="casks">casks</option>
			<option value="Partially Labeled">Partially Labeled</option>
			<option value="Prepackaged">Prepackaged</option>
			<option value="Needs">Needs</option>
			<option value="Finished">Finished</option>
			</select>--><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['form_of_material'],'field' => 'from_name','name' => 'form_when_received_id1','index' => $this->_tpl_vars['basicInfo']['from_when_id'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><input type="hidden" name="form_when_received_id" id="form_when_received_id" value="<?php echo $this->_tpl_vars['basicInfo']['from_when_id']; ?>
" />
			
		   </td>
          </tr>
	<tr>
		<td class="txtBlackbold_normal">Delivery Date : </td>
		<td colspan="3" align="left">
			<input type="hidden" name="txtDeliver_Rec_by" id="txtDeliver_Rec_by" value="<?php if ($this->_tpl_vars['basicInfo']['receive_by']): ?><?php echo $this->_tpl_vars['basicInfo']['receive_by']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['receive_by']; ?>
<?php echo $this->_tpl_vars['basicInfo']['received_by_id']; ?>
<?php endif; ?>" />
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['delivery_date']['receive_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>&nbsp;<strong>Delivery ID: <a  <?php if ($this->_tpl_vars['delivery_date']['freematerial']): ?> href="../purchaseorder/info_free_delivery_receiver.php?last_id=<?php echo $this->_tpl_vars['delivery_date']['id']; ?>
" <?php else: ?> href="../purchaseorder/info_delivery_receiver.php?last_id=<?php echo $this->_tpl_vars['delivery_date']['id']; ?>
" <?php endif; ?> target="_blank">&nbsp;<?php echo $this->_tpl_vars['delivery_date']['id']; ?>
</a></strong>
		</td>
	</tr> 
	<tr>
            <td class="txtBlackbold_normal">Description : </td>
			<td colspan="3" align="left"><input name="descr" type="text" class="textarea_text" id="descr" value="<?php if ($this->_tpl_vars['basicInfo']['supplier_description']): ?><?php echo $this->_tpl_vars['basicInfo']['supplier_description']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['descr']; ?>
<?php endif; ?>" size="80" readonly="" /> </td>
		   </tr>
		   <tr>
			<td width="16%" class="txtBlackbold_normal">Supplier: </td>
			<td  align="left"><?php echo $this->_tpl_vars['basicInfo']['vendor_name']; ?>
&nbsp;&nbsp;&nbsp;<span class="txtBlackbold_normal">Manufacturer<input type="hidden" name="manf_name" value="<?php echo $this->_tpl_vars['basicInfo']['manf_id']; ?>
"></span>:
				<?php if ($this->_tpl_vars['basicInfo']['same_as_vendor_name'] == '1'): ?><?php echo $this->_tpl_vars['basicInfo']['vendor_name']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['manf_id']; ?>
<?php endif; ?> </td>
					
		    </tr>
		    <tr>
			<td width="16%" class="txtBlackbold_normal">Supplier Designation: </td>
			<td  align="left"><?php if ($this->_tpl_vars['basicInfo']['item_no']): ?><?php echo $this->_tpl_vars['basicInfo']['item_no']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['supplier_item_number']; ?>
<?php endif; ?>
			<input type="hidden" name="supplier_item_no" value="<?php if ($this->_tpl_vars['basicInfo']['item_no']): ?><?php echo $this->_tpl_vars['basicInfo']['item_no']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['supplier_item_number']; ?>
<?php endif; ?>">
			
				</td>
					
		    </tr>
		    <tr>
		    	<td class="txtBlackbold_normal" align="left" width="16%">Formula No: </td>
			<td align="left">
			<input type="text" name="txtFormulaNo" id="txtFormulaNo"  value="<?php echo $this->_tpl_vars['basicInfo']['formula_no']; ?>
" /></td>
		    
		    </tr>
		    
		   <tr>
           
			<td width="20%" class="txtBlackbold_normal">Product conforms to description:<span class="style1">*</span> </td>
			<td width="47%" align="left">
		    <input type="radio" name="conforms" id="conforms_y" value="Y" <?php if ($this->_tpl_vars['basicInfo']['Product_conforms'] == 'Y'): ?>checked<?php endif; ?> />Yes
		     &nbsp;&nbsp;<input type="radio" id="conforms_n" name="conforms" value="N" <?php if ($this->_tpl_vars['basicInfo']['Product_conforms'] == 'N'): ?>checked<?php endif; ?> />No  </td>
		     
         
		  <tr>
		  
					<td  class="txtBlackbold_normal">Certificate of Analysis/Compliance Conforms: </td>
					<td  align="left" valign="middle"><input type="radio" id="rad_ana_button" name="rad_ana_button" value="Yes" <?php if ($this->_tpl_vars['basicInfo']['add_certificate'] == 'Yes'): ?>checked="checked"<?php endif; ?>/>Yes&nbsp;<input type="radio" id="rad_ana_button" name="rad_ana_button" value="No" <?php if ($this->_tpl_vars['basicInfo']['add_certificate'] == 'No'): ?>checked="checked"<?php endif; ?> />No&nbsp;<input type="radio" id,mr.qty_received="rad_ana_button" name="rad_ana_button" value="N/A" <?php if ($this->_tpl_vars['basicInfo']['add_certificate'] == "N/A"): ?>checked="checked"<?php endif; ?>/>N/A</td>
					
		    
   			</td>
		  </tr>
		  <tr>
			<td  class="txtBlackbold_normal">Specific Gravity: </td>
			<td  align="left" valign="middle"><input type="text" name="specific_gravity" id="specific_gravity"  value="<?php if ($this->_tpl_vars['basicInfo']['specific_gravity']): ?><?php echo $this->_tpl_vars['basicInfo']['specific_gravity']; ?>
<?php else: ?>1<?php endif; ?>" /></td>
		  </tr>
		  <tr>
			<td  class="txtBlackbold_normal">Conversion Factor: </td>
			<td  align="left" valign="middle">
			  <input type="text" name="conversion_factor" id="conversion_factor"  value="<?php if ($this->_tpl_vars['basicInfo']['conversion_factor']): ?><?php echo $this->_tpl_vars['basicInfo']['conversion_factor']; ?>
<?php else: ?>0<?php endif; ?>" />
			</td>
		  </tr>
</table>
</fieldset>
<fieldset><legend><strong>Date & Lot Information</strong></legend>
<table >
			<tr>
			
					
					<td  class="txtBlackbold_normal">Date Mfg:			   
					  <input type="text" name="mfgDate" id="mfgDate" size="15" onblur="ValidateForm_date('mfgDate');" <?php if ($this->_tpl_vars['basicInfo']['mfg_date_not_specified'] != 'Y'): ?> value="<?php if ($this->_tpl_vars['basicInfo']['date_of_mfg']): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['date_of_mfg'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php else: ?><?php echo $this->_tpl_vars['mfg_date']; ?>
<?php endif; ?>"<?php else: ?>readonly<?php endif; ?> onClick="" /><a href="#" onClick="showCalendar('mfgDate','img_to3');" ><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to3" alt="Click Here to Pick up the date" onmouseover="showCalendar('mfgDate','img_to3');" /></a><input type="checkbox" id="chkDateOfMfg" name="chkDateOfMfg" <?php if ($this->_tpl_vars['basicInfo']['mfg_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> value="Y" onclick="javascript: set_date_not('mfgDate','chkDateOfMfg','img_to3');">Not Specified</td> 
			</tr>		  
			<tr>
			
					<td  class="txtBlackbold_normal">Bulk Expiration Date:			   
					  <input type="text" name="mfgBulkExp" id="mfgBulkExp" size="15" <?php if ($this->_tpl_vars['basicInfo']['bulk_date_not_specified'] != 'Y'): ?> value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['bulk_expiration_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>"<?php else: ?>readonly<?php endif; ?> onClick="" onblur="ValidateForm_date('mfgBulkExp');" /><a href="#" onClick="showCalendar('mfgBulkExp','img_to1');" onmouseover="showCalendar('mfgBulkExp','img_to1');" ><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a><input type="checkbox" name="chkDateOfMfg1" value="Y" id="chkDateOfMfg1" <?php if ($this->_tpl_vars['basicInfo']['bulk_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('mfgBulkExp','chkDateOfMfg1','img_to1');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal">Repackage By Date:			   
					  <input type="text" name="repackage_date" id="repackage_date" size="15" <?php if ($this->_tpl_vars['basicInfo']['repackage_date_not_specified'] != 'Y'): ?> value="<?php echo $this->_tpl_vars['basicInfo']['repackage_date']; ?>
"<?php else: ?>readonly<?php endif; ?> onClick="" />
                                          <a href="#" onClick="showCalendar('repackage_date','img_to123');" onmouseover="showCalendar('repackage_date','img_to123');" >
                                          <img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to123" alt="Click Here to Pick up the date" /></a>
                                          <input type="checkbox" name="repackage_date1" value="Y" id="repackage_date1" <?php if ($this->_tpl_vars['basicInfo']['repackage_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('repackage_date','repackage_date1','img_to123');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal">Retest Date:			   
					  <input type="text" name="retest_date" id="retest_date" size="15" <?php if ($this->_tpl_vars['basicInfo']['retest_date_not_specified'] != 'Y'): ?> value="<?php echo $this->_tpl_vars['basicInfo']['retest_date']; ?>
"<?php else: ?>readonly<?php endif; ?>  onClick="" />
                                        <a href="#" onClick="showCalendar('retest_date','img_to122');" >
                                        <img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to122" alt="Click Here to Pick up the date" onmouseover="showCalendar('retest_date','img_to122');"/></a>
                                        <input type="checkbox" name="retest1" value="Y" id="retest1" <?php if ($this->_tpl_vars['basicInfo']['retest_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('retest_date','retest1','img_to122');">Not Specified</td>  
		  </tr>	  
			<tr>		   
					<td  class="txtBlackbold_normal">Exp Date:			   
						 <input type="text" name="exp_date"  id="exp_date" size="15" onblur="ValidateForm_date('exp_date');" <?php if ($this->_tpl_vars['basicInfo']['exp_date_not_specified'] != 'Y'): ?>value="<?php if ($this->_tpl_vars['basicInfo']['exp_date']): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['exp_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php else: ?>12-31-2020<?php endif; ?>"<?php else: ?>readonly<?php endif; ?> onClick=""/><a href="#" onClick="showCalendar('exp_date','img_to2');" onmouseover="showCalendar('exp_date','img_to2');" ><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to2" alt="Click Here to Pick up the date"  /></a><input type="checkbox" id="chkDateOfMfg2" name="chkDateOfMfg2" value="Y" <?php if ($this->_tpl_vars['basicInfo']['exp_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('exp_date','chkDateOfMfg2','img_to2');">Not Specified
					</td>       
		  </tr>
		  
		  <tr>
		  <td align="left" class="txtBlackbold_normal">Lot#<span class="txtBlackbold_normal"></span>
		  <input type="text" name="lotno" id="lotno" value="<?php echo $this->_tpl_vars['basicInfo']['lotno']; ?>
" class="textarea_,mr.qty_receivedtext" size="25"/>
		</td></tr>
		  
		  
		  
			  
		  </table>
<!--  kunal -->
</fieldset>
<table width="100%" >        
	  <tr>
          	<td colspan="3">
			<?php $this->assign('totBox', 0); ?>
			<?php $this->assign('totDamagedBox', 0); ?>
			<?php $_from = $this->_tpl_vars['from_delivery_box']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['dbc']):
?>
			<?php if ($this->_tpl_vars['dbc']['delivery_id'] == $this->_tpl_vars['delivery_id'] && $this->_tpl_vars['dbc']['material_id'] == $this->_tpl_vars['material_id']): ?>
				<?php $this->assign('totBox', $this->_tpl_vars['totBox']+$this->_tpl_vars['dbc']['number_of_boxes']); ?>
				<?php $this->assign('totDamagedBox', $this->_tpl_vars['totDamagedBox']+$this->_tpl_vars['dbc']['damaged_box_no']); ?>
			<?php else: ?>
			<?php endif; ?>
			<?php endforeach; endif; unset($_from); ?>
			<fieldset><legend><strong>Material Box Information</strong></legend>
			<table width="100%" style="border:1px solid #000;">
			<tr bgcolor="#CCff99">
				<td colspan="10" align="left">GOOD BOXES</td>
			</tr>
                         <tr bgcolor="#CCCCCC">
				<td></td>
				<td>Total Boxes(A)</td>
				<td>No. Pkgs/Box(B)</td>
				<td>Total Pkgs(C=AXB)</td>
				<td>Qty/Pkg(D)</td>
				<td>Total Qty(E=CXD)</td>
				<td>Weight/pkg(F)</td>
				<td>Total weight(G=CXF)</td>
				<td>No. Pkg rejected(H)</td>
				<td>Reason(I)</td>
			</tr>
			<tr>
				<td>FULL</td>
				<td><input type="text" name="totGoodBox" id="totGoodBox" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totBox']; ?>
<?php endif; ?>" size="10" readonly="readonly">
                <input type="hidden" name="totGoodBox12" id="totGoodBox12" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totBox']; ?>
<?php endif; ?>" size="10" readonly="readonly">
                
                </td>
				<td><input type="text" name="txtPkgs" id="txtPkgs" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][3]; ?>
<?php else: ?>1<?php endif; ?>" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtGoodPkgs','totGoodBox','good_full');"></td>
				<td>
					
					<input type="text" name="txtGoodPkgs" id="txtGoodPkgs" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][4]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totBox']; ?>
<?php endif; ?>" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs" id="txtqtyPkgs" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][5]; ?>
<?php endif; ?>" size="9" onKeyup="calculate_total_good_qty(this.value);"></td>
				<td><input type="text" name="totGoodQty" id="totGoodQty" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][6]; ?>
<?php endif; ?>" readonly> <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="totGoodQtyweight" id="totGoodQtyweight" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][13]; ?>
<?php else: ?>0<?php endif; ?>" onkeyup="get_weight('');"  size="10"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'good_full_weight','id' => 'good_full_weight','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][0][7],'extra' => "onchange='get_weight(this.value);'",'filter' => 'Weight')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><input type="text" name="txtGoodWeight" id="txtGoodWeight" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][8]; ?>
<?php endif; ?>" readonly></td>
				<td><input type="text" name="good_rejected" id="good_rejected" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][9]; ?>
<?php endif; ?>" size="9" onKeyup="calculate_rejected_val(this.value,'txtGoodPkgs','good_rejected','txtqtyPkgs','good_full');"></td>
				<td><input type="text" name="goodRemark" id="goodRemark" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][10]; ?>
<?php endif; ?>"></td>
			</tr>
			
			
			
			<tr>
				<td>PARTIAL</td>
				<td><input type="text" name="totGoodBox1" id="totGoodBox1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][2]; ?>
<?php else: ?>0<?php endif; ?>" size="10" onkeyup="javascript: partial_receive(this.value,'totGoodBox','txtPkgs','txtGoodPkgs');"></td>
				<td><input type="text" name="txtPkgs1" id="txtPkgs1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][3]; ?>
<?php else: ?>1<?php endif; ?>" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtGoodPkgs1','totGoodBox1','good_partial');"></td>
				<td>
				<input type="text" name="txtGoodPkgs1" id="txtGoodPkgs1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][4]; ?>
<?php else: ?>0<?php endif; ?>" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs1" id="txtqtyPkgs1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][5]; ?>
<?php else: ?>0<?php endif; ?>" size="9" onKeyup="calculate_total_good_qty1(this.value);"></td>
				<td><input type="text" name="totGoodQty1" id="totGoodQty1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][6]; ?>
<?php else: ?>0<?php endif; ?>" readonly> <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="totGoodQtyweight1" id="totGoodQtyweight1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][13]; ?>
<?php else: ?>0<?php endif; ?>" onkeyup="get_weight1('');" size="10"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'good_full_weight1','id' => 'good_full_weight1','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][1][7],'extra' => "onchange='get_weight1(this.value);'",'filter' => 'Weight')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><input type="text" name="txtGoodWeight1" id="txtGoodWeight1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][8]; ?>
<?php else: ?>0<?php endif; ?>" readonly></td>
				<td><input type="text" name="good_rejected1" id="good_rejected1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][9]; ?>
<?php else: ?>0<?php endif; ?>" size="9" onKeyup="calculate_rejected_val(this.value,'txtGoodPkgs1','good_rejected1','txtqtyPkgs1');"></td>
				<td><input type="text" name="goodRemark1" id="goodRemark1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][10]; ?>
<?php else: ?>0<?php endif; ?>"></td>
			</tr>
			</table><br>
			<table width="100%" style="border:1px solid #000;">
			<tr bgcolor="#ccff99" >
				<td colspan="10">DAMAGED BOXES</td>
			</tr>
                         <tr bgcolor="#CCCCCC">
				<td></td>
				<td>Total Boxes(A)</td>
				<td>No. Pkgs/Box(B)</td>
				<td>Total Pkgs(C=AXB)</td>
				<td>Qty/Pkg(D)</td>
				<td>Total Qty(E=CXD)</td>
				<td>Weight/pkg(F)</td>
				<td>Total weight(G=CXF)</td>
				<td>No. Pkg rejected(H)</td>
				<td>Reason(I)</td>
			</tr>
			<tr>
				<td>FULL</td>
				<td><input type="text" name="totDamagedBox" id="totDamagedBox" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totDamagedBox']; ?>
<?php endif; ?>" readonly="readonly" size="10">
                <input type="hidden" name="totDamagedBox12" id="totDamagedBox12" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totDamagedBox']; ?>
<?php endif; ?>" readonly="readonly" size="10">
                </td>
				<td><input type="text" name="txtDamagedPkgs" id="txtDamagedPkgs" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][3]; ?>
<?php else: ?>1<?php endif; ?>" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtDMPkgs','totDamagedBox','damage_full');"></td>
				<td>
					
					<input type="text" name="txtDMPkgs" id="txtDMPkgs" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][4]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totDamagedBox']; ?>
<?php endif; ?>" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs_damaged" id="txtqtyPkgs_damaged" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][5]; ?>
<?php else: ?>0<?php endif; ?>" size="9" onKeyup="calculate_total_damaged_qty(this.value);"></td>
				<td><input type="text" name="totDamagedQty" id="totDamagedQty" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][6]; ?>
<?php else: ?>0<?php endif; ?>" readonly> <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="totDamagedQtyweight" id="totDamagedQtyweight" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][13]; ?>
<?php else: ?>0<?php endif; ?>" onkeyup="get_weight_damaged('');"  size="10"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'damaged_full_weight','id' => 'damaged_full_weight','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][2][7],'extra' => "onchange='get_weight_damaged(this.value);'",'filter' => 'Weight')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><input type="text" name="txtDamagedWeight" id="txtDamagedWeight" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][8]; ?>
<?php else: ?>0<?php endif; ?>" readonly></td>
				<td><input type="text" name="damaged_rejected" id="damaged_rejected" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][9]; ?>
<?php else: ?>0<?php endif; ?>" size="9" onKeyup="calculate_rejected_val(this.value,'txtDamagedPkgs','damaged_rejected','txtqtyPkgs_damaged');"></td>
				<td><input type="text" name="damagedRemark" id="damagedRemark" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][10]; ?>
<?php else: ?>0<?php endif; ?>"></td>
			</tr>
			<tr>
				<td>PARTIAL</td>
				<td><input type="text" name="totDamagedBox1" id="totDamagedBox1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][2]; ?>
<?php else: ?>0<?php endif; ?>" size="10" onkeyup="javascript: partial_receive(this.value,'totDamagedBox','txtDamagedPkgs','txtDMPkgs','damage_partial');"></td>
				<td><input type="text" name="txtDamagedPkgs1" id="txtDamagedPkgs1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][3]; ?>
<?php else: ?>1<?php endif; ?>" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtDMPkgs1','totDamagedBox1');"></td>
				<td>
					
					<input type="text" name="txtDMPkgs1" id="txtDMPkgs1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][4]; ?>
<?php else: ?>0<?php endif; ?>" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs_damaged1" id="txtqtyPkgs_damaged1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][5]; ?>
<?php else: ?>0<?php endif; ?>" size="9" onKeyup="calculate_total_damaged_qty1(this.value);"></td>
				<td><input type="text" name="totDamagedQty1" id="totDamagedQty1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][6]; ?>
<?php else: ?>0<?php endif; ?>" readonly> <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="totDamagedQtyweight1" id="totDamagedQtyweight1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][13]; ?>
<?php else: ?>0<?php endif; ?>" onkeyup="get_weight_damaged1('');" size="10" ><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'damaged_full_weight1','id' => 'damaged_full_weight1','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][3][7],'extra' => "onchange='get_weight_damaged1(this.value);'",'filter' => 'Weight')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><input type="text" name="txtDamagedWeight1" id="txtDamagedWeight1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][8]; ?>
<?php else: ?>0<?php endif; ?>" readonly></td>
				<td><input type="text" name="damaged_rejected1" id="damaged_rejected1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][9]; ?>
<?php else: ?>0<?php endif; ?>" size="9" onKeyup="calculate_rejected_val(this.value,'txtDamagedPkgs1','damaged_rejected1','txtqtyPkgs_damaged1');"></td>
				<td><input type="text" name="damagedRemark1" id="damagedRemark1" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][10]; ?>
<?php else: ?>0<?php endif; ?>"></td>
			</tr>
			</table>
			<br>
			<table width="100%" style="border:1px solid #000;">
			
                         <tr bgcolor="#CCff99">
				<td><?php if (! $this->_tpl_vars['material_receive_id'] && $this->_tpl_vars['left_over_qty'] > 0): ?>Left over qty<?php else: ?>Qty Ordered<?php endif; ?></td>
				<td>Qty Received</td>
				<td>Qty Rejected</td>
				<td>Qty Accepted</td>
				<td>Qty Remaining</td>
				<?php if ($_GET['material_receive_id']): ?><td>PO Complete?</td><?php endif; ?>
			</tr>
			<tr>
				<td><input type="text" name="txtTotal_po_qty" id="txtTotal_po_qty" value="<?php if (! $this->_tpl_vars['material_receive_id'] && $this->_tpl_vars['prev_remaining']['remaining_qty'] > 0): ?><?php echo $this->_tpl_vars['prev_remaining']['remaining_qty']; ?>
<?php else: ?><?php echo ((is_array($_tmp=$this->_tpl_vars['basicInfo']['qty_ordered'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%d") : smarty_modifier_string_format($_tmp, "%d")); ?>
<?php endif; ?>" readonly><?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="txtTotalRecQty" id="txtTotalRecQty" value="<?php echo $this->_tpl_vars['basicInfo']['qty_received']; ?>
" readonly><?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="txtTotalRegQty" id="txtTotalRegQty" value="<?php echo $this->_tpl_vars['basicInfo']['qty_rejected']; ?>
" readonly><?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="txtQtyAcc" id="txtQtyAcc" value="<?php echo $this->_tpl_vars['basicInfo']['qty_accepted']; ?>
" readonly><?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><input type="text" name="remain_qty" id="remain_qty" value="<?php echo $this->_tpl_vars['basicInfo']['remaining_qty']; ?>
" readonly><?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<?php if ($_GET['material_receive_id']): ?>
				<td>
				<!--<input type="checkbox" name="confPO" id="confPO" value="<?php echo $_GET['material_receive_id']; ?>
" onClick="javascript: set_po_complete(<?php echo $this->_tpl_vars['basicInfo']['po_id']; ?>
);" >Yes-->
				<?php if ($this->_tpl_vars['basicInfo']['po_status_id'] == '7'): ?>
					PO has been completed.
				<?php else: ?>
					<?php if ($this->_tpl_vars['basicInfo']['po_id']): ?>
				<a href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/po_edit.php?po_id=<?php echo $this->_tpl_vars['basicInfo']['po_id']; ?>
&vendor_id=<?php if ($this->_tpl_vars['basicInfo']['vendor_id']): ?><?php echo $this->_tpl_vars['basicInfo']['vendor_id']; ?>
<?php else: ?><?php echo $_REQUEST['vendor_id']; ?>
<?php endif; ?>">Click here to complete PO</a><?php endif; ?>
				<!--<input type="button" name="btnComplete" value="Yes" onClick="javascript: set_po_complete12('<?php echo $this->_tpl_vars['basicInfo']['po_id']; ?>
');">-->
				<?php endif; ?>
				</td>
				<?php endif; ?>
			</tr>
			<?php if ($_GET['material_receive_id']): ?>
			<tr>
				<td colspan="6" align="center">
				<?php if ($_REQUEST['mail'] == 'send'): ?>
					Notification has sent to vendor.
				<?php else: ?>
				<a href="material_receive.php?material_receive_id=<?php echo $_GET['material_receive_id']; ?>
&material_id=<?php echo $_GET['material_id']; ?>
&delivery_id=<?php echo $_GET['delivery_id']; ?>
&page_action=mr&color=Z2&mode=send_mail&vendor_id=<?php if ($this->_tpl_vars['basicInfo']['vendor_id']): ?><?php echo $this->_tpl_vars['basicInfo']['vendor_id']; ?>
<?php else: ?><?php echo $_REQUEST['vendor_id']; ?>
<?php endif; ?>">Notify Vendor About Rejected</a>		
				<?php endif; ?>
				</td>			
			
			</tr>
			<?php endif; ?>
			</table>
			<br>
			<fieldset>
				<legend><strong>Receiving History</strong></legend>
				<table width="100%" style="border:1px solid #000;">
					<tr bgcolor="#CCff99">
						<td>PO Qty</td>
						<td>Mat Code</td>
						<td>Qty Received</td>
						<td>Qty Accepted</td>
						<td>Qty Rejected</td>
						<td>Qty Remaining</td>
					</tr>
					<?php if ($this->_tpl_vars['prev_receiving_array']): ?>
					<?php $_from = $this->_tpl_vars['prev_receiving_array']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['prev_receiving']):
?>
					<tr>
						<td><?php echo $this->_tpl_vars['prev_receiving']['qty_ordered']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
						<td><?php echo $this->_tpl_vars['prev_receiving']['material_code']; ?>
</td>
						<td><?php echo $this->_tpl_vars['prev_receiving']['qty_received']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
						<td><?php echo $this->_tpl_vars['prev_receiving']['qty_accepted']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
						<td><?php if ($this->_tpl_vars['prev_receiving']['qty_rejected'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['prev_receiving']['qty_rejected']; ?>
<?php endif; ?> <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
						<td><?php echo $this->_tpl_vars['prev_receiving']['remaining_qty']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
					</tr>
					<?php endforeach; endif; unset($_from); ?>
					<?php else: ?>
					<tr>
						<td colspan="6">No Record Found</td>
					</tr>
					<?php endif; ?>
				</table>
			</fieldset>
			<br>
			<table width="80%" style="border:1px solid #000;">
			
                         <tr bgcolor="#CCff99">
				<td colspan="7">Sampling</td>
				
			</tr>
			<tr>
				<td><strong>Visual Exam</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td><input type="text" name="vsamplepack" id="vsamplepack" value="<?php echo $this->_tpl_vars['sample_info_vb']['Pkgs_to_Sample']; ?>
" size="5"></td>
				<td> Sampled amt./Pkgs</td>
				<td><input type="text" name="vsample" id="vsample" value="<?php echo $this->_tpl_vars['sample_info_vb']['Samples_Pkgs']; ?>
" onKeyup="calculate_sample_exam(this.value,'vsamplepack','vtotsample','visual_sample_unit');" size="5"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'visual_sample_unit','id' => 'visual_sample_unit','class' => "",'field' => 'name','index' => $this->_tpl_vars['sample_info_vb']['sample_unit'],'var' => $this->_tpl_vars['costbasis'],'extra' => "onchange='get_unit(this.value,\"vtotsample\");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td> Total Samples</td>
				<td><input type="text" name="vtotsample" id="vtotsample" value="<?php if ($this->_tpl_vars['sample_info_vb']): ?><?php echo $this->_tpl_vars['sample_info_vb']['Total_Samples']; ?>
<?php endif; ?>" size="5"></td>
			</tr>
			<tr>
				<td><strong>Lab</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td><input type="text" name="lsamplepack" id="lsamplepack" value="<?php if ($this->_tpl_vars['sample_info_lab']): ?><?php echo $this->_tpl_vars['sample_info_lab']['Pkgs_to_Sample']; ?>
<?php endif; ?>" size="5"></td>
				<td> Sampled amt./Pkgs</td>
				<td><input type="text" name="lsample" id="lsample" value="<?php if ($this->_tpl_vars['sample_info_lab']): ?><?php echo $this->_tpl_vars['sample_info_lab']['Samples_Pkgs']; ?>
<?php endif; ?>" onKeyup="calculate_sample_exam(this.value,'lsamplepack','ltotsample','lab_sample_unit');" size="5"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'lab_sample_unit','id' => 'lab_sample_unit','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['sample_info_lab']['sample_unit'],'extra' => "onchange='get_unit(this.value,\"ltotsample\");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td> Total Samples</td>
				<td><input type="text" name="ltotsample" id="ltotsample" value="<?php if ($this->_tpl_vars['sample_info_lab']): ?><?php echo $this->_tpl_vars['sample_info_lab']['Total_Samples']; ?>
<?php endif; ?>" size="5"></td>
			</tr>
			</table>
			
		</td></tr>
</table>
	<table width="100%">
          <tr>
            <td colspan="3">
            
		 
<!--<fieldset><legend><strong>Room location to store</strong></legend>
		 <table width="100%">
		 	<tr bgcolor="#CCCCCC">
				<td width="20%">Room No</td><td width="20%">Rack No</td><td width="20%">Section Of Rack</td><td width="20%">Row Of Section</td><td width="20%">Column Of Row</td>
			</tr>
			<tr>
					<td class="txtBlackbold_normal"  align="left" valign="top">					
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['location_room'],'field' => 'number','name' => 'location_room','index' => $this->_tpl_vars['basicInfo']['room_id'],'extra' => "onchange='get_ajax_result(this.value,0,0);'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					</td>
			
					<td class="txtBlackbold_normal" align="left" valign="top">
						<div id="room1">
						<select name="rack" id="rack" onchange="get_ajax_result('<?php echo $this->_tpl_vars['basicInfo']['room_id']; ?>
',this.value,0);">
								  <?php $_from = $this->_tpl_vars['rack']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['getRack']):
?>
									   <?php if ($this->_tpl_vars['getRack']['raid'] == $this->_tpl_vars['basicInfo']['rack_id']): ?>
											<option value="<?php echo $this->_tpl_vars['getRack']['raid']; ?>
" selected="selected"><?php echo $this->_tpl_vars['getRack']['rack_no']; ?>
</option>
									   <?php else: ?>
											<option value="<?php echo $this->_tpl_vars['getRack']['raid']; ?>
"><?php echo $this->_tpl_vars['getRack']['rack_no']; ?>
</option>
									   <?php endif; ?>
								  <?php endforeach; endif; unset($_from); ?>
						</select>
							
						</div>
					</td>
			
					<td class="txtBlackbold_normal" align="left" valign="top">
						<div id="room2">
						
						<select name="shelf" id="shelf" onchange="get_ajax_result('<?php echo $this->_tpl_vars['basicInfo']['room_id']; ?>
','<?php echo $this->_tpl_vars['rack_id']; ?>
',this.value,0);">
								  <?php $_from = $this->_tpl_vars['shelf']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['getRack']):
?>
									   <?php if ($this->_tpl_vars['getRack']['raid'] == $this->_tpl_vars['basicInfo']['shelf_id']): ?>
											<option value="<?php echo $this->_tpl_vars['getRack']['raid']; ?>
" selected="selected"><?php echo $this->_tpl_vars['getRack']['shelf_no']; ?>
</option>
										<?php else: ?>
											<option value="<?php echo $this->_tpl_vars['getRack']['raid']; ?>
"><?php echo $this->_tpl_vars['getRack']['shelf_no']; ?>
</option>
										<?php endif; ?>
									<?php endforeach; endif; unset($_from); ?>
							</select>
						
						</div>
					</td>
		
					<td class="txtBlackbold_normal" align="left" valign="top">
					     					  
						<div id="room3" >
							
							<select name="slot" id="slot">
								  <?php $_from = $this->_tpl_vars['slot']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['getslot']):
?>
								  	
									   <?php if ($this->_tpl_vars['getslot']['raid'] == $this->_tpl_vars['basicInfo']['slot_id']): ?>
									   		
											<option value="<?php echo $this->_tpl_vars['getslot']['raid']; ?>
" selected="selected"><?php echo $this->_tpl_vars['getslot']['slot_no']; ?>
</option>
										<?php else: ?>
											<option value="<?php echo $this->_tpl_vars['getslot']['raid']; ?>
"><?php echo $this->_tpl_vars['getslot']['slot_no']; ?>
</option>
										<?php endif; ?>
								  <?php endforeach; endif; unset($_from); ?>
						</select>
							
						</div>
					</td>
					<td class="txtBlackbold_normal" align="left" valign="top">
					     						  
						<div id="room4">
							
							<select name="slot_column[]" id="slot_column[]" multiple="multiple" size="5">
								  <?php $_from = $this->_tpl_vars['section_column']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['getslot']):
?>
									<option value="<?php echo $this->_tpl_vars['getslot']['id']; ?>
" <?php if ($this->_tpl_vars['getslot']['sel'] == 'y'): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['getslot']['column_number']; ?>
</option>
								  <?php endforeach; endif; unset($_from); ?>
						    </select>
							
						</div>
					</td>
			 
			 </tr></table>
		 
		 </fieldset>-->
		 <?php if ($_REQUEST['material_receive_id']): ?>
		 <fieldset><legend><strong>Shipping Docs</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal">Select Image:</td>
					<td valign="middle">
						<?php if ($this->_tpl_vars['basicInfo']['shipping_ticket_image'] != ""): ?>
							<a href="../uploads/images/material_received/shipping_ticket/<?php echo $this->_tpl_vars['basicInfo']['shipping_ticket_image']; ?>
" target="_blank" style="text-decoration:none;">
							<img src="<?php if ($this->_tpl_vars['basicInfo']['shipping_ticket_image'] && $this->_tpl_vars['basicInfo']['shipping_ticket_image'] != '1'): ?>
                                                            <?php if (((is_array($_tmp=$this->_tpl_vars['basicInfo']['shipping_ticket_image'])) ? $this->_run_mod_handler('strpos', true, $_tmp, 'pdf') : strpos($_tmp, 'pdf')) > 0): ?>
                                                            ../uploads/images/file_pdf.png
                                                            <?php else: ?>
                                                            ../uploads/images/material_received/shipping_ticket/<?php echo $this->_tpl_vars['basicInfo']['shipping_ticket_image']; ?>

                                                            <?php endif; ?>
                                                        <?php else: ?>../uploads/images/no_image.jpg<?php endif; ?>"  width="100" height="100" title="Click here to view the document" border="0"/></a>&nbsp;
						<?php else: ?>
                                                <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                                <?php endif; ?>
						<input type="file" name="shippingticket" id="shippingticket"  class="textarea_text" value="<?php if ($this->_tpl_vars['basicInfo']['shipping_ticket_image']): ?><?php echo $this->_tpl_vars['basicInfo']['shipping_ticket_image']; ?>
<?php endif; ?>"/>
						&nbsp;&nbsp;<input type="submit" value="Save Shipping Docs"  name="shipp_doc" id="shipp_doc" onclick="javascript: return submitPage('Shipping');"/>&nbsp;&nbsp;
                                                <?php if ($this->_tpl_vars['basicInfo']['shipping_ticket_image'] && $this->_tpl_vars['basicInfo']['shipping_ticket_image'] != '1'): ?>
							<input type="checkbox" name="del_shippingticket" id="del_shippingticket"  value="Y" onchange="javascript: return submitPageDelete('shipp_doc');"/>&nbsp;Delete this image
						<?php endif; ?>
						<br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
			</table>
		 </fieldset>
		 <fieldset><legend><strong>Packing Slip</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal">
						Select Image:
					</td>
					<td>
						<?php if ($this->_tpl_vars['basicInfo']['packing_slip_image'] != ""): ?>
							<a href="../uploads/images/material_received/packing_slip/<?php echo $this->_tpl_vars['basicInfo']['packing_slip_image']; ?>
" target="_blank" style="text-decoration:none;"><img src="
                                                        <?php if ($this->_tpl_vars['basicInfo']['packing_slip_image'] && $this->_tpl_vars['basicInfo']['packing_slip_image'] != '1'): ?>
                                                            <?php if (((is_array($_tmp=$this->_tpl_vars['basicInfo']['packing_slip_image'])) ? $this->_run_mod_handler('strpos', true, $_tmp, 'pdf') : strpos($_tmp, 'pdf')) > 0): ?>
                                                            ../uploads/images/file_pdf.png
                                                            <?php else: ?>
                                                            ../uploads/images/material_received/packing_slip/<?php echo $this->_tpl_vars['basicInfo']['packing_slip_image']; ?>

                                                            <?php endif; ?>
                                                        <?php else: ?>../uploads/images/no_image.jpg<?php endif; ?>"   width="100" height="100"  title="Click here to view the document"  border="0"/></a>&nbsp;
						
                                                <?php else: ?>
                                                    <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                                <?php endif; ?>
						<input type="file" name="packingslip" id="packingslip"   class="textarea_text"  value="<?php if ($this->_tpl_vars['basicInfo']['packing_slip_image']): ?><?php echo $this->_tpl_vars['basicInfo']['packing_slip_image']; ?>
<?php endif; ?>">
						&nbsp;&nbsp;<input type="submit" value="Save Packing Slip"  name="pack_doc" id="pack_doc" onclick="javascript: return submitPage('Packing');"/>&nbsp;&nbsp;
						<?php if ($this->_tpl_vars['basicInfo']['packing_slip_image'] && $this->_tpl_vars['basicInfo']['packing_slip_image'] != '1'): ?>
						<input type="checkbox" name="del_packingslip" id="del_packingslip"  value="Y" onchange="javascript: return submitPageDelete('pack_doc');"/>&nbsp;Delete this image<?php endif; ?>
                                                <br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
				<tr>
					<td class="txtBlackbold_normal">
						Reference No:
					</td>
					<td>
						<input type="text" name="packing_slip_referenceno"   value="<?php echo $this->_tpl_vars['basicInfo']['packing_slip_reference_no']; ?>
" class="textarea_text"/>
					</td>
				</tr>
			</table>
		</fieldset>
		<fieldset><legend><strong>Box Label</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal">Select Image:</td>
					<td>
					<?php if ($this->_tpl_vars['basicInfo']['box_label_image'] != ""): ?>
						<a href="../uploads/images/material_received/box_label/<?php echo $this->_tpl_vars['basicInfo']['box_label_image']; ?>
" target="_blank" style="text-decoration:none;">
						<img src="<?php if ($this->_tpl_vars['basicInfo']['box_label_image'] && $this->_tpl_vars['basicInfo']['box_label_image'] != '1'): ?>
                                                    <?php if (((is_array($_tmp=$this->_tpl_vars['basicInfo']['box_label_image'])) ? $this->_run_mod_handler('strpos', true, $_tmp, 'pdf') : strpos($_tmp, 'pdf')) > 0): ?>
                                                    ../uploads/images/file_pdf.png
                                                    <?php else: ?>
                                                    ../uploads/images/material_received/box_label/<?php echo $this->_tpl_vars['basicInfo']['box_label_image']; ?>

                                                    <?php endif; ?>
                                                <?php else: ?>../uploads/images/no_image.jpg<?php endif; ?>"   width="100" height="100" title="Click here to view the document"   border="0"/>
						</a>
					<?php else: ?>
                                        <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                        <?php endif; ?>
					<input type="file" name="boxlabel" id="boxlabel"  class="textarea_text" value="<?php if ($this->_tpl_vars['basicInfo']['box_label_image']): ?><?php echo $this->_tpl_vars['basicInfo']['box_label_image']; ?>
<?php endif; ?>"/>
					&nbsp;&nbsp;<input type="submit" value="Save Box Label"  name="box_label" id="box_label" onclick="javascript: return submitPage('box_label');"/>&nbsp;&nbsp;
					<?php if ($this->_tpl_vars['basicInfo']['box_label_image'] && $this->_tpl_vars['basicInfo']['box_label_image'] != '1'): ?>
						<input type="checkbox" name="del_boxlabel" id="del_boxlabel"  value="Y" onchange="javascript: return submitPageDelete('box_label');"/>&nbsp;Delete this image
					<?php endif; ?>
                                        <br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
			</table>
		</fieldset>
		<!-- start code block for MSDS (Material Safety Data Sheet) -->		
		<fieldset><legend><strong>MSDS (Material Safety Data Sheet)</strong></legend>
		<table width="100%">
			 <tr>
				<td class="txtBlackbold_normal">Select Image:</td>
				<td>	
				<?php if ($this->_tpl_vars['basicInfo']['msds'] != ""): ?>
					<a href="../uploads/images/material_received/msds/<?php echo $this->_tpl_vars['basicInfo']['msds']; ?>
" target="_blank" style="text-decoration:none;">
					<img src="<?php if ($this->_tpl_vars['basicInfo']['msds'] && $this->_tpl_vars['basicInfo']['msds'] != '1'): ?>
                                           <?php if (((is_array($_tmp=$this->_tpl_vars['basicInfo']['msds'])) ? $this->_run_mod_handler('strpos', true, $_tmp, 'pdf') : strpos($_tmp, 'pdf')) > 0): ?>
                                            ../uploads/images/file_pdf.png
                                           <?php else: ?>
                                           ../uploads/images/material_received/msds/<?php echo $this->_tpl_vars['basicInfo']['msds']; ?>

                                           <?php endif; ?>
                                        <?php else: ?>../uploads/images/no_image.jpg<?php endif; ?>"   width="100" height="100"  title="Click here to view the document" border="0"/>
					</a>
                                <?php else: ?>
                                <img src="../uploads/images/no_image.jpg"   width="100" height="100"   border="0"/>
				<?php endif; ?>
					<input type="file" name="msds" id="msds"  class="textarea_text" value="<?php if ($this->_tpl_vars['basicInfo']['msds']): ?><?php echo $this->_tpl_vars['basicInfo']['msds']; ?>
<?php endif; ?>"/>
				&nbsp;&nbsp;<input type="submit" value="Save MSDS Doc"  name="msds_label" id="msds_label" onclick="javascript: return submitPage('msds');"/>&nbsp;&nbsp;
				<?php if ($this->_tpl_vars['basicInfo']['msds'] && $this->_tpl_vars['basicInfo']['msds'] != '1'): ?>
					<input type="checkbox" name="del_msds" id="del_msds"  value="Y" onchange="javascript: return submitPageDelete('msds_label');" />&nbsp;Delete MSDS
				<?php endif; ?>
                                <br>Upload only PDF,JPEG,GIF,JPG files
				</td>
			 </tr>
		</table>
		</fieldset>
		<!-- end code block for MSDS (Material Safety Data Sheet) -->			
		<fieldset><legend><strong>COA</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal"> Select Image:</td>
					<td>
					<?php if ($this->_tpl_vars['basicInfo']['coa_image'] != ""): ?>
					<a href="../uploads/images/material_received/coa/<?php echo $this->_tpl_vars['basicInfo']['coa_image']; ?>
" target="_blank">
					<img src="<?php if ($this->_tpl_vars['basicInfo']['coa_image'] && $this->_tpl_vars['basicInfo']['coa_image'] != 1): ?>
                                            <?php if (((is_array($_tmp=$this->_tpl_vars['basicInfo']['coa_image'])) ? $this->_run_mod_handler('strpos', true, $_tmp, 'pdf') : strpos($_tmp, 'pdf')) > 0): ?>
                                             ../uploads/images/file_pdf.png
                                            <?php else: ?>
                                            ../uploads/images/material_received/coa/<?php echo $this->_tpl_vars['basicInfo']['coa_image']; ?>

                                            <?php endif; ?>
                                        <?php else: ?>
                                        ../uploads/images/no_image.jpg
                                        <?php endif; ?>"   width="100" height="100" title="Click here to view the document"   border="0"/></a>&nbsp;<input type="hidden" name="if_img" id="if_img" value="1" />
                                        <?php else: ?>
                                        <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                        <input type="hidden" name="if_img" id="if_img" value="0" />
                                        <?php endif; ?><br />
					<input type="file" name="coa" id="coa"  class="textarea_text" value=""/>
					&nbsp;&nbsp;<input type="submit" value="Save COA Doc"  name="coa_doc" id="coa_doc" onclick="javascript: return submitPage('coa');"/>&nbsp;&nbsp;
					<?php if ($this->_tpl_vars['basicInfo']['coa_image'] && $this->_tpl_vars['basicInfo']['coa_image'] != '1'): ?>
						<input type="checkbox" name="del_coa" id="del_coa"  value="Y" onchange="javascript: return submitPageDelete('coa_doc');" />&nbsp;Delete this image
					<?php endif; ?>
					<br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
				<tr>
					<td class="txtBlackbold_normal"> Date COA Received: </td>
					<td> <input type="text" name="coa_Date" id="coa_Date" size="10"  value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['coa_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>" onBlur="ValidateForm_date('coa_Date');"/>
					<a href="#" onClick="showCalendar('coa_Date','img_to11');" onmouseover="showCalendar('coa_Date','img_to11');"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to11" alt="Click Here to Pick up the date" /></a><br /></td>
				</tr>
			</table>
		</fieldset>
		<?php endif; ?>
		<table width="100%">
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table>
		 <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	<table width="100%">
          <tr>
            <td colspan="2" align="center">
            <?php if ($_REQUEST['color'] == 'A21'): ?>
            	<input type="button" name="Back" value="Back" onclick="javascript: location.href='received_material.php?page_action=material&color=A21'" />
            <?php else: ?>
            	<?php if ($this->_tpl_vars['basicInfo']['po_id']): ?>
            	<input type="button" name="Back" value="Back" onclick="javascript: location.href='shipments.php?<?php echo $this->_tpl_vars['query_string']; ?>
'" />
            	<?php else: ?>
            		<input type="button" name="Back" value="Back" onclick="javascript: location.href='free_shipments.php?<?php echo $this->_tpl_vars['query_string']; ?>
'" />
            	<?php endif; ?>
            <?php endif; ?>
<?php if ($this->_tpl_vars['basicInfo']['material_receive_status_id']): ?><?php if ($this->_tpl_vars['basicInfo']['material_receive_status_id'] < '3'): ?>&nbsp;<input type="submit" value="Save"  name="submit" onclick="return chk_validation();"/>&nbsp;<?php if ($_REQUEST['material_receive_id']): ?><input type="submit" value="Receive"  name="Receive" onclick="return final_receive();"/><?php endif; ?><?php endif; ?><?php else: ?>&nbsp;<input type="submit" value="Save"  name="submit" onclick="return chk_validation();"/>&nbsp;<?php if ($_REQUEST['material_receive_id']): ?><input type="submit" value="Receive"  name="Receive" onclick="return final_receive();"/><?php endif; ?><?php endif; ?>

<?php if ($this->_tpl_vars['basicInfo']['material_receive_status_id'] >= '3'): ?>
<div id="permission_button" style="display: none;">
<input type="submit" value="Save"  name="submit" onclick="return chk_validation();"/>
</div>
<?php endif; ?>
</td>
          </tr>
          </table>
		 
</form>
		<div id="search_material"></div>
		<div id="search_vendor"></div>
<?php if ($this->_tpl_vars['basicInfo']['material_receive_status_id'] >= '3'): ?>		
<script language="javascript">

disable_all();
function disable_all()
{
//alert(document.frmbasicinfo.elements);
for(i=0;i<document.frmbasicinfo.elements.length;i++)
{
	if(document.frmbasicinfo.elements[i].type!="button" && document.frmbasicinfo.elements[i].type!="submit" && document.frmbasicinfo.elements[i].type!="fieldset")
	document.frmbasicinfo.elements[i].disabled = true;
}
}
function set_permission()
{
	for(i=0;i<document.frmbasicinfo.elements.length;i++)
	{
		if(document.frmbasicinfo.elements[i].type!="button" && document.frmbasicinfo.elements[i].type!="submit")
			document.frmbasicinfo.elements[i].disabled = false;
	}
	document.getElementById("permission").value="1";
	document.getElementById("permission_button").style.display="inline";
}
function submitPageDelete(doc_type)
{
	document.getElementById(doc_type).click();
}
</script>		
<?php endif; ?>