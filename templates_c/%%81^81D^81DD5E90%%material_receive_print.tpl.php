<?php /* Smarty version 2.6.18, created on 2016-08-10 16:05:02
         compiled from shipments/material_receive_print.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'string_format', 'shipments/material_receive_print.tpl', 261, false),)), $this); ?>
<title>Print <?php echo $this->_tpl_vars['title']; ?>
</title>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
<table width="100%" border="0" cellspacing="2" cellpadding="2">
	<tr>
		<td colspan="3" align="left"><b> Material Receive </b> </td>
	</tr>
</table>
<fieldset><legend><strong>General Information</strong></legend>
<table width="100%" border="0" cellspacing="2" cellpadding="2">
		<tr>
		<td width="16%" align="left" class="txtBlackbold_normal"><b>Material Code #:</b></td>
		<td width="23%"><?php echo $this->_tpl_vars['material_code']; ?>
</td>
  		</tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal"><b>Material Id :  </b></td> 
            <td colspan="3"><?php echo $this->_tpl_vars['basicInfo']['mmid']; ?>
</td>    
          </tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal"><b>Material Name :  </b></td> 
            <td colspan="3"><?php echo $this->_tpl_vars['basicInfo']['material_name']; ?>
</td>    
          </tr>
		  <tr>
            <td width="16%" class="txtBlackbold_normal"><b>Delivery Received Date:  </b></td> 
            <td width="23%"><input name="date_received" type="hidden" class="textarea_text" id="date_received" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['date_received'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>"  /><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['date_received'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>    
            <td width="61%" class="txtBlackbold_normal"><b>W&L Item Nos :</b><input type="hidden" name="wlitem_no" value="<?php if ($this->_tpl_vars['basicInfo']['item_id']): ?><?php echo $this->_tpl_vars['basicInfo']['item_id']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['wl_item_no']; ?>
<?php endif; ?>" id="wlitem_no"  class="textarea_text"/>
	   <?php if ($this->_tpl_vars['basicInfo']['item_id']): ?><?php echo $this->_tpl_vars['basicInfo']['item_id']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['wl_item_no']; ?>
<?php endif; ?>

	    </td>
          </tr>
          
          <tr>
            <td class="txtBlackbold_normal" ><b>Material Supplied As :</b></td>
			<td colspan="3" align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['form_of_material'],'field' => 'from_name','name' => 'form_when_received_id1','index' => $this->_tpl_vars['basicInfo']['from_when_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><input type="hidden" name="form_when_received_id" id="form_when_received_id" value="<?php echo $this->_tpl_vars['basicInfo']['from_when_id']; ?>
" />
			
		   </td>
          </tr>
		   <tr>
            <td class="txtBlackbold_normal"><b>Delivery Date : </b></td>
			<td colspan="3" align="left">
				<input type="hidden" name="txtDeliver_Rec_by" id="txtDeliver_Rec_by" value="<?php if ($this->_tpl_vars['basicInfo']['receive_by']): ?><?php echo $this->_tpl_vars['basicInfo']['receive_by']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['receive_by']; ?>
<?php echo $this->_tpl_vars['basicInfo']['received_by_id']; ?>
<?php endif; ?>" />
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['delivery_date']['receive_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>&nbsp;<strong>Delivery ID: <?php echo $this->_tpl_vars['delivery_date']['id']; ?>
</strong>
			</td>
		   </tr>
		  
		     <tr>
            <td class="txtBlackbold_normal"><b>Description : </b></td>
			<?php if ($this->_tpl_vars['basicInfo']['supplier_description']): ?><?php echo $this->_tpl_vars['basicInfo']['supplier_description']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['descr']; ?>
<?php endif; ?></td>
		   </tr>
		   <tr>
					<td width="16%" class="txtBlackbold_normal"><b>Supplier: </b></td>
					<td  align="left"><?php echo $this->_tpl_vars['basicInfo']['vendor_name']; ?>
&nbsp;&nbsp;&nbsp;<span class="txtBlackbold_normal">Manufacturer<input type="hidden" name="manf_name" value="<?php echo $this->_tpl_vars['basicInfo']['manf_id']; ?>
"></span>:
					 <?php if ($this->_tpl_vars['basicInfo']['same_as_vendor_name'] == '1'): ?><?php echo $this->_tpl_vars['basicInfo']['vendor_name']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['manf_id']; ?>
<?php endif; ?> </td>
					
		    </tr>
		    <tr>
					<td width="16%" class="txtBlackbold_normal"><b>Supplier Designation: </b></td>
					<td  align="left"><?php if ($this->_tpl_vars['basicInfo']['item_no']): ?><?php echo $this->_tpl_vars['basicInfo']['item_no']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['supplier_item_number']; ?>
<?php endif; ?>
					<input type="hidden" name="supplier_item_no" value="<?php if ($this->_tpl_vars['basicInfo']['item_no']): ?><?php echo $this->_tpl_vars['basicInfo']['item_no']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basicInfo']['supplier_item_number']; ?>
<?php endif; ?>">
					
					 </td>
					
		    </tr>
		    <tr>
		    <td class="txtBlackbold_normal" align="left" width="16%"><b>Formula No: </b></td>
					<td align="left">
					<?php echo $this->_tpl_vars['basicInfo']['formula_no']; ?>
</td>
		    
		    </tr>
		    
		   <tr>
           
			<td width="20%" class="txtBlackbold_normal"><b>Product conforms to description:</b><span class="style1">*</span> </td>
			<td width="47%" align="left">
		   <?php if ($this->_tpl_vars['basicInfo']['Product_conforms'] == 'Y'): ?>Yes<?php endif; ?>
		   <?php if ($this->_tpl_vars['basicInfo']['Product_conforms'] == 'N'): ?>No<?php endif; ?> </td>
		     
         
		  <tr>
		  
					<td  class="txtBlackbold_normal"><b>Certificate of Analysis/Compliance Conforms: </b></td>
					<td  align="left" valign="middle"><?php echo $this->_tpl_vars['basicInfo']['add_certificate']; ?>
</td>
					
		    
   			</td>
		  </tr>
		   <tr>
			<td  class="txtBlackbold_normal">Specific Gravity: </td>
			<td  align="left" valign="middle"><?php if ($this->_tpl_vars['basicInfo']['specific_gravity']): ?><?php echo $this->_tpl_vars['basicInfo']['specific_gravity']; ?>
<?php else: ?>1<?php endif; ?></td>
		  </tr>
		  <tr>
			<td  class="txtBlackbold_normal">Conversion Factor: </td>
			<td  align="left" valign="middle"><?php if ($this->_tpl_vars['basicInfo']['conversion_factor']): ?><?php echo $this->_tpl_vars['basicInfo']['conversion_factor']; ?>
<?php else: ?>0<?php endif; ?></td>
		  </tr>
</table>
</fieldset>
<fieldset><legend><strong>Date & Lot Information</strong></legend>
<table >
			<tr>
			
					
					<td  class="txtBlackbold_normal"><b>Date Mfg:	</b>		   
					  <?php if ($this->_tpl_vars['basicInfo']['mfg_date_not_specified'] != 'Y'): ?><?php if ($this->_tpl_vars['basicInfo']['date_of_mfg']): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['date_of_mfg'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php else: ?><?php echo $this->_tpl_vars['mfg_date']; ?>
<?php endif; ?><?php else: ?><?php endif; ?><input type="checkbox" id="chkDateOfMfg" name="chkDateOfMfg" <?php if ($this->_tpl_vars['basicInfo']['mfg_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> value="Y" onclick="javascript: set_date_not('mfgDate','chkDateOfMfg','img_to3');">Not Specified</td> 
			</tr>		  
			<tr>
			
					<td  class="txtBlackbold_normal"><b>Bulk Expiration Date:</b>			   
					  <?php if ($this->_tpl_vars['basicInfo']['bulk_date_not_specified'] != 'Y'): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['bulk_expiration_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php else: ?><?php endif; ?><input type="checkbox" name="chkDateOfMfg1" value="Y" id="chkDateOfMfg1" <?php if ($this->_tpl_vars['basicInfo']['bulk_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('mfgBulkExp','chkDateOfMfg1','img_to1');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal"><b>Repackage By Date:</b>			   
					  <?php if ($this->_tpl_vars['basicInfo']['repackage_date_not_specified'] != 'Y'): ?> <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['repackage_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php else: ?><?php endif; ?><input type="checkbox" name="repackage_date1" value="Y" id="repackage_date1" <?php if ($this->_tpl_vars['basicInfo']['repackage_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('repackage_date','repackage_date1','img_to123');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal"><b>Retest Date:</b>			   
					  <?php if ($this->_tpl_vars['basicInfo']['retest_date_not_specified'] != 'Y'): ?> <?php echo $this->_tpl_vars['basicInfo']['retest_date']; ?>
<?php else: ?><?php endif; ?>

<input type="checkbox" name="retest1" value="Y" id="retest1" <?php if ($this->_tpl_vars['basicInfo']['retest_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('retest_date','retest1','img_to122');">Not Specified</td>  
		  </tr>	  
			<tr>		   
					<td  class="txtBlackbold_normal"><b>Exp Date:</b>			   
						  <?php if ($this->_tpl_vars['basicInfo']['exp_date_not_specified'] != 'Y'): ?><?php if ($this->_tpl_vars['basicInfo']['exp_date']): ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['exp_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php else: ?>12-31-2020<?php endif; ?><?php else: ?>readonly<?php endif; ?><input type="checkbox" id="chkDateOfMfg2" name="chkDateOfMfg2" value="Y" <?php if ($this->_tpl_vars['basicInfo']['exp_date_not_specified'] == 'Y'): ?>checked<?php endif; ?> onclick="javascript: set_date_not('exp_date','chkDateOfMfg2','img_to2');">Not Specified
					</td>       
		  </tr>
		  
		  <tr>
		  <td align="left" class="txtBlackbold_normal"><b>Lot#</b><span class="txtBlackbold_normal"></span>
		  <?php echo $this->_tpl_vars['basicInfo']['lotno']; ?>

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
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totBox']; ?>
<?php endif; ?>
                <input type="hidden" name="totGoodBox12" id="totGoodBox12" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totBox']; ?>
<?php endif; ?>" size="10" readonly="readonly">
                
                </td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][3]; ?>
<?php else: ?>1<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][4]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totBox']; ?>
<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][5]; ?>
<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][6]; ?>
<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][13]; ?>
<?php else: ?>0<?php endif; ?>
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'good_full_weight','id' => 'good_full_weight','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][0][7],'extra' => "onchange='get_weight(this.value);'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][8]; ?>
<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][9]; ?>
<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][0][10]; ?>
<?php endif; ?></td>
			</tr>
			
			
			
			<tr>
				<td>PARTIAL</td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][2]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][3]; ?>
<?php else: ?>1<?php endif; ?></td>
				<td>
				<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][4]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][5]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][6]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][13]; ?>
<?php else: ?>0<?php endif; ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'good_full_weight1','id' => 'good_full_weight1','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][1][7],'extra' => "onchange='get_weight1(this.value);'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][8]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][9]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][1][10]; ?>
<?php else: ?>0<?php endif; ?></td>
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
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totDamagedBox']; ?>
<?php endif; ?>
                <input type="hidden" name="totDamagedBox12" id="totDamagedBox12" value="<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][2]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totDamagedBox']; ?>
<?php endif; ?>" readonly="readonly" size="10">
                </td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][3]; ?>
<?php else: ?>1<?php endif; ?></td>
				<td>
					
					<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][4]; ?>
<?php else: ?><?php echo $this->_tpl_vars['totDamagedBox']; ?>
<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][5]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][6]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][13]; ?>
<?php else: ?>0<?php endif; ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'damaged_full_weight','id' => 'damaged_full_weight','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][2][7],'extra' => "onchange='get_weight_damaged(this.value);'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][8]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][9]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][2][10]; ?>
<?php else: ?>0<?php endif; ?></td>
			</tr>
			<tr>
				<td>PARTIAL</td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][2]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][3]; ?>
<?php else: ?>1<?php endif; ?></td>
				<td>
					
					<?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][4]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][5]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][6]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][13]; ?>
<?php else: ?>0<?php endif; ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'damaged_full_weight1','id' => 'damaged_full_weight1','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['box_all_info'][3][7],'extra' => "onchange='get_weight_damaged1(this.value);'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][8]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][9]; ?>
<?php else: ?>0<?php endif; ?></td>
				<td><?php if ($this->_tpl_vars['box_all_info']): ?><?php echo $this->_tpl_vars['box_all_info'][3][10]; ?>
<?php else: ?>0<?php endif; ?></td>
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
				<td><?php if (! $this->_tpl_vars['material_receive_id'] && $this->_tpl_vars['left_over_qty'] > 0): ?><?php echo $this->_tpl_vars['left_over_qty']; ?>
<?php else: ?><?php echo ((is_array($_tmp=$this->_tpl_vars['basicInfo']['qty_ordered'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%d") : smarty_modifier_string_format($_tmp, "%d")); ?>
<?php endif; ?> <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><?php echo $this->_tpl_vars['basicInfo']['qty_received']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><?php echo $this->_tpl_vars['basicInfo']['qty_rejected']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><?php echo $this->_tpl_vars['basicInfo']['qty_accepted']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
</td>
				<td><?php echo $this->_tpl_vars['basicInfo']['remaining_qty']; ?>
 <?php echo $this->_tpl_vars['basicInfo']['cbm_name']; ?>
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
				        PO not completed
				        <?php endif; ?>
				<!--<input type="button" name="btnComplete" value="Yes" onClick="javascript: set_po_complete12('<?php echo $this->_tpl_vars['basicInfo']['po_id']; ?>
');">-->
				<?php endif; ?>
				</td>
				<?php endif; ?>
			</tr>
			
			</table>
			<br>
			<table width="80%" style="border:1px solid #000;">
			
                         <tr bgcolor="#CCff99">
				<td colspan="7">Sampling</td>
				
			</tr>
			<tr>
				<td><strong>Visual Exam</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td><?php echo $this->_tpl_vars['sample_info_vb']['Pkgs_to_Sample']; ?>
</td>
				<td> Sampled amt./Pkgs</td>
				<td><?php echo $this->_tpl_vars['sample_info_vb']['Samples_Pkgs']; ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'visual_sample_unit','id' => 'visual_sample_unit','class' => "",'field' => 'name','index' => $this->_tpl_vars['sample_info_vb']['sample_unit'],'var' => $this->_tpl_vars['costbasis'],'extra' => "onchange='get_unit(this.value,\"vtotsample\");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td> Total Samples</td>
				<td><?php if ($this->_tpl_vars['sample_info_vb']): ?><?php echo $this->_tpl_vars['sample_info_vb']['Total_Samples']; ?>
<?php endif; ?></td>
			</tr>
			<tr>
				<td><strong>Lab</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td><?php if ($this->_tpl_vars['sample_info_lab']): ?><?php echo $this->_tpl_vars['sample_info_lab']['Pkgs_to_Sample']; ?>
<?php endif; ?></td>
				<td> Sampled amt./Pkgs</td>
				<td><?php if ($this->_tpl_vars['sample_info_lab']): ?><?php echo $this->_tpl_vars['sample_info_lab']['Samples_Pkgs']; ?>
<?php endif; ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'lab_sample_unit','id' => 'lab_sample_unit','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['sample_info_lab']['sample_unit'],'extra' => "onchange='get_unit(this.value,\"ltotsample\");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td> Total Samples</td>
				<td><?php if ($this->_tpl_vars['sample_info_lab']): ?><?php echo $this->_tpl_vars['sample_info_lab']['Total_Samples']; ?>
<?php endif; ?></td>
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
				<table width="100%">
					<tr>
						<td class="txtBlackbold_normal">Image:</td>
						<td >
							<?php echo $this->_tpl_vars['basicInfo']['shipping_ticket_image']; ?>

							
							
							<br>
						</td>
					</tr>
				</table>
			</fieldset>
		 	<fieldset><legend><strong>Packing Slip</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>
							<?php echo $this->_tpl_vars['basicInfo']['packing_slip_image']; ?>

														
							<br>
						</td>
					</tr>
					<tr>
						<td class="txtBlackbold_normal">Reference No:</td>
						<td>
							<?php echo $this->_tpl_vars['basicInfo']['packing_slip_reference_no']; ?>

						</td>
					</tr>
				</table>
			</fieldset>
			<fieldset><legend><strong>Box Label</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>
						<?php echo $this->_tpl_vars['basicInfo']['box_label_image']; ?>

						
						
						<br>
						</td>
					</tr>
				</table>
			</fieldset>
			<!-- start code block for MSDS (Material Safety Data Sheet) -->		
			<fieldset><legend><strong>MSDS (Material Safety Data Sheet)</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>	
							<?php echo $this->_tpl_vars['basicInfo']['msds']; ?>

							
							
							<br>
						</td>
					</tr>
				</table>
			</fieldset>
			<!-- end code block for MSDS (Material Safety Data Sheet) -->			
			<fieldset><legend><strong>COA</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>
							<?php echo $this->_tpl_vars['basicInfo']['coa_image']; ?>

							
							<br />
							
						<br>
						</td>
					</tr>
					<tr>
						<td class="txtBlackbold_normal"> Date COA Received: </td>
						<td> <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['basicInfo']['coa_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><br /></td>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array('mode' => 'print')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		<table width="100%">
          <tr>
            <td colspan="2" align="center">
            
		
</td>
          </tr>
          </table>
<script language="javascript">
window.print();
</script>		 