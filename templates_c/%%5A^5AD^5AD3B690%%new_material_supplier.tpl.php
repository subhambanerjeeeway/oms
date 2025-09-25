<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:00
         compiled from material/new_material_supplier.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'material/new_material_supplier.tpl', 523, false),array('modifier', 'count_characters', 'material/new_material_supplier.tpl', 523, false),)), $this); ?>
<?php ob_start(); ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "material/material_supplier_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script language="javascript">
/*function show_ingredient_test(str)
{
	if(str=="Y")
	{
		document.getElementById("table_for_ingredient").style.display="inline";
		document.getElementById("table_for_test").style.display="inline";

	}
	if(str=="N")
	{
		document.getElementById("table_for_ingredient").style.display="none";
		document.getElementById("table_for_test").style.display="none";

	}

}*/
</script>
'; ?>

<table width="100%">
<?php if ($_GET['mat_v_id']): ?>
 <tr>
<td><table border="0" cellspacing="5" cellpadding="0" class="msgBGNew posLeft">
	<tr>
	   <td>
             <input type="button" name="new" value="NEW" onClick="javascript: location.href='new_material_supplier.php?vendor_id=<?php if ($_GET['ven_id']): ?><?php echo $_GET['ven_id']; ?>
<?php else: ?><?php echo $_GET['vendor_id']; ?>
<?php endif; ?>';" />
             <?php if ($_REQUEST['mat_v_id']): ?>
             <input type="button" name="delButton" value="DELETE" onclick="javascript: delete_record();">
             <?php endif; ?>
             
          </td>
	</tr>
       </table></td>
</tr>
<?php endif; ?>
<tr>
<td align="center" valign="top" colspan="3">
<br />
<table width="98%" border="0" cellspacing="0" cellpadding="0" class="bodLogin">
  <tr>
    <td align="left" valign="middle" height="35">
      <span class="leftheadSub" style="float:left; padding-left:2px;">Material Supplier Info</span> <span class="leftheadSub" style="float:right; padding-right:20px;"><a target="_blank" href="<?php echo $_SERVER['REQUEST_URI']; ?>
&screen=print">Print</a></span>
    </td>
  </tr>
  <tr>
    <td align="left" valign="top" colspan="2">
	<form action="" method="post" name="frmVMgeneral" id="frmVMgeneral" enctype="multipart/form-data">
	<input type="hidden" name="mode" id="mode" value="" />
	<input type="hidden" name="mat_id" id="mat_id" value="<?php echo $_REQUEST['mat_id']; ?>
" />
	<input type="hidden" name="mat_v_id" id="mat_v_id" value="<?php echo $_REQUEST['mat_v_id']; ?>
" />
	<input type="hidden" name="ven_id" id="ven_id" value="<?php echo $_REQUEST['ven_id']; ?>
" />
	<input type="hidden" name="radActive" id="radActive" value="">
	<input type="hidden" name="is_saved" id="is_saved" value="0">
	     <table align="left" cellpadding="2" cellspacing="2" border="0" width="99%" align="center">
	    
	     <tr>
			<td colspan="3" class="verderHead">
			<?php if ($_REQUEST['mat_v_id']): ?>
			   Vendor Material Information of vendor <span class="blue">"<a href="../vendor/vendor_page.php?id=<?php echo $_REQUEST['ven_id']; ?>
" target="_blank" title="Go to vendor details page"><?php echo $this->_tpl_vars['vendor_name']; ?>
</a>"</span> and material <span class="blue">"<a href="detail_material.php?mat_id=<?php echo $_REQUEST['mat_id']; ?>
" target="_blank" title="Go to material details page"><?php echo $this->_tpl_vars['material_name']; ?>
</a>"</span>		
			<?php endif; ?>			
			  </td>
		</tr>
		
		<?php if ($_REQUEST['mat_v_id']): ?>
		 <input type="hidden" name="vendor_mat" id="vendor_mat" value="<?php echo $this->_tpl_vars['material']['vmmid']; ?>
">
		<?php else: ?>
		<tr>
		  <td align="left" width="190">Vendor</td>
		  <td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'vendor_mat1','id' => 'vendor_mat1','class' => 'textarea_text','field' => 'vendor_name','var' => $this->_tpl_vars['vendor'],'index' => $_REQUEST['vendor_id'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		      <input type="hidden" name="vendor_mat" id="vendor_mat" value="<?php if ($_REQUEST['ven_id']): ?><?php echo $_REQUEST['ven_id']; ?>
<?php else: ?><?php echo $_REQUEST['vendor_id']; ?>
<?php endif; ?>">
		  </td>
		</tr>
		<tr>
		  <td  align="left" width="190" class="headerbar_links" >Material</td>
		  <td  align="left" >
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'material1','id' => 'material1','class' => 'textarea_text','field' => 'material_name','var' => $this->_tpl_vars['material'],'extra' => "onChange='chk_same_record();material_info();get_vendore_related_material();'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		  </td>
		</tr>
		<tr id="vendor_copy_from">
		  <td  align="left" width="190" class="headerbar_links" >Copy ingridents and tests from</td>
		  <td  align="left" >
			<select name="material_copy_vendore" id="material_copy_vendore">
			   <option value="none">No Vendor</value>
			</select>
		  </td>
		</tr>
		 
		<?php endif; ?>
		<tr>
		  <td  align="left" width="" class="headerbar_links" ></td>
		  <td  align="left" ><input type="radio" name="qc_mat" value="Y" <?php if ($this->_tpl_vars['material']['qc_material_or_not'] == 'Y'): ?>checked="checked"<?php endif; ?> />QC material<input type="radio" name="qc_mat" value="N" <?php if ($this->_tpl_vars['material']['qc_material_or_not'] == 'N'): ?>checked<?php endif; ?> />Non QC material</td>
		</tr>
		<tr>
		  <td  align="left" class="headerbar_links"  >Strength/Size</td>
		  <td  align="left" class="">
			<input name="strength1" type="text" id="strength1" value="<?php echo $this->_tpl_vars['material']['strength_size']; ?>
" readonly="" />&nbsp;<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'strength_unit1','id' => 'strength_unit1','class' => 'textarea_text','field' => 'name','index' => $this->_tpl_vars['material']['material_unit_id'],'var' => $this->_tpl_vars['costbasis'],'extra' => "onChange='keep_same(this.value);' disabled")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>			  
			<input name="strength_unit" type="hidden" id="strength_unit" value="<?php echo $this->_tpl_vars['material']['material_unit_id']; ?>
" readonly="" />
		  </td>
		</tr>
		<tr>
		   <td  align="left" class="headerbar_links"  >Description</td>
		   <td  align="left" class="" id="sdescription_td">
			<textarea name="sdescription1" id="sdescription1" readonly=""><?php echo $this->_tpl_vars['material']['descr']; ?>
</textarea></td>
		</tr>
		<tr>
		   <td class="headerbar_links" align="left" >Material Supplied As</td>
		   <td align="left" >
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'formwhen1','id' => 'formwhen1','class' => 'textarea_text','field' => 'from_name','var' => $this->_tpl_vars['formwhen'],'index' => $this->_tpl_vars['material']['fwmid'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	  	  </td> 

		</tr>
		<tr>
		   <td  align="left" class="headerbar_links" width="190">Vendor Designation</td>
		   <td  align="left" class="" id="sdescription_td">
			<textarea name="describe_supplier" id="describe_supplier" ><?php echo $this->_tpl_vars['material']['supplier_description1']; ?>
</textarea>
					
		   </td>
		</tr>
		<!-- <tr>
		  <td  align="left" class="headerbar_links"  >Supplier Item No.</td>
		  <td  align="left" class="">
			<input name="itemNo1" type="text" id="itemNo1" value="<?php echo $this->_tpl_vars['material']['item_no']; ?>
"/></td>
		 </tr>-->
		  <tr>
			  <td  class="headerbar_links" align="left" >Supplier Formula No</td>
			  <td align="left" ><input name="fNo1" type="text" id="fNo1" value="<?php echo $this->_tpl_vars['material']['formula_no']; ?>
"/></td>
		  </tr>
		 <tr>
		  <td  align="left" class="headerbar_links"  >Manufacturer</td>
		  <td  align="left" class="" valign="baseline">
			 <input type="radio" name="is_same_vendor" id="is_same_vendor1" onclick="javascript: show_text_box();" value="1" <?php if ($this->_tpl_vars['material']['same_as_vendor_name'] == '1'): ?>checked="checked"<?php endif; ?>>Same As Vendor&nbsp;
			 
			 <input type="radio" name="is_same_vendor" id="is_same_vendor2" <?php if ($this->_tpl_vars['material']['same_as_vendor_name'] == '0'): ?>checked="checked"<?php endif; ?> value="0" onclick="javascript: show_text_box();">Others:
			
			   <div id="show_text_box" <?php if ($this->_tpl_vars['material']['same_as_vendor_name'] == '1'): ?>Style="display: none;"<?php endif; ?>>
					 <input type="text" name="manufacturer" id="manufacturer" value="<?php echo $this->_tpl_vars['material']['manufacturer_id']; ?>
">
					 <img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/browser.png" align="middle" border="0" onClick="javascript: vendor_popup();" title="Browse For Vendor"  />
					 </div>
			</td>
		 </tr>
		 <tr>
		  <td  align="left" class="headerbar_links"  >Manufacturer Item Number</td>
		  <td  align="left" class="">
			<input type="radio" name="is_same_vendor_item" id="is_same_vendor_item1" onclick="javascript: show_text_box2();" value="1" <?php if ($this->_tpl_vars['material']['same_as_vendor_item'] == '1'): ?>checked="checked"<?php endif; ?>>Same As Vendor&nbsp;
					 
					 <input type="radio" name="is_same_vendor_item" id="is_same_vendor_item2" <?php if ($this->_tpl_vars['material']['same_as_vendor_item'] == '0'): ?>checked="checked"<?php endif; ?> value="0" onclick="javascript: show_text_box2();">Others:<div id="show_text_box2" <?php if ($this->_tpl_vars['material']['same_as_vendor_item'] == '1'): ?>Style="display: none;"<?php endif; ?>><input type="text" name="manufacturer_item" id="manufacturer_item" value="<?php echo $this->_tpl_vars['material']['manufacturer_item']; ?>
">
					 </div>
			 
			</td>
		 </tr>
		 		<?php if ($this->_tpl_vars['material']['file_type'] == 'I' && $this->_tpl_vars['material']['image_or_pdf_file'] != '' && $this->_tpl_vars['material']['image_or_pdf_file'] != '0'): ?>
		<tr>
			<td align="left"></td>
			<td align="left">
				<?php if ($this->_tpl_vars['material']['image_or_pdf_file']): ?>
					<img src="../uploads/images/material/<?php echo $this->_tpl_vars['material']['image_or_pdf_file']; ?>
" height="100" width="100" /><a href="#" onClick="javascript: delete_image();" title="Delete this Image.">X</a>
				<?php endif; ?>
			 </td>
		</tr>
		<?php endif; ?>
		<tr>
		        <td  class="headerbar_links" align="left" >Upload PDF OR Image</td>
			<td align="left"><input name="image_or_pdf_file" type="file" id="image_or_pdf_file" value=""  />
				<?php if ($this->_tpl_vars['material']['file_type'] == 'P' && $this->_tpl_vars['material']['image_or_pdf_file'] != '' && $this->_tpl_vars['material']['image_or_pdf_file'] != '0'): ?>
					<?php if ($this->_tpl_vars['material']['image_or_pdf_file']): ?>
						<span style="margin-left:5px"><a href="../uploads/files/vendor_material_pdf/<?php echo $this->_tpl_vars['material']['image_or_pdf_file']; ?>
">Download</a></span>
					<?php endif; ?>
				<?php endif; ?>
			</td>
		</tr>
				
		<TR>
	    <TD COLSPAN="3" align="left" valign="top">
        <span class="leftheadSub" style="float:left; padding-left:0;"><br />Material Cost Basis and Units Information<br /></span>
        <div style="clear:both; width:100%;"></div>
			  	 <table width="40%" cellpadding="0" cellspacing="0" border="0" style="padding-bottom:30px;">
			  	   <tr><td align="left" valign="top">Cost Basis</td>
			  	       <td><input type="text" name="matCostBasis" id="matCostBasis" size="5" value="<?php echo $this->_tpl_vars['material']['fix_costBasis']; ?>
"></td><td></td>
			  	       <td  align="left" valign="top"> Unit</td>
			  	       <td id="material_unit">
			  	       <select name='fix_unit' id='fix_unit'>
						
						<?php $_from = $this->_tpl_vars['material_costBasis_unit']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['select_costBasis_unit']):
?>
							<?php if ($this->_tpl_vars['select_costBasis_unit']['mmid'] == $this->_tpl_vars['material']['mmid']): ?>
							
								<option value='<?php echo $this->_tpl_vars['select_costBasis_unit']['cmid']; ?>
' <?php if ($this->_tpl_vars['material']['fix_costBasis_unit'] == $this->_tpl_vars['select_costBasis_unit']['cmid']): ?>selected <?php endif; ?>><?php echo $this->_tpl_vars['select_costBasis_unit']['name']; ?>
</option>
							
							<?php endif; ?>
						<?php endforeach; endif; unset($_from); ?>
						</select>
			  	       </td>
			  	   </tr>
			  	   
			  	 
			  	 </table>
  
	      </TD></TR> 
	      
	      
	    <TR>
	    <TD COLSPAN="2" align="left" valign="top">
        <span class="leftheadSub" style="float:left; padding-left:0;"><br />Material Consumption Information<br /></span>
        <div style="clear:both; width:100%;"></div>
			  	<?php $_from = $this->_tpl_vars['consumption_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['conp1']):
?>
                 <?php endforeach; endif; unset($_from); ?>
			  	 <table width="55%" cellpadding="0" cellspacing="0" border="0" style="padding-bottom:30px;">
			  	   <tr><td align="left" valign="top">Consumption Rate</td>
			  	       <td><input type="text" name="txtConsumption" id="txtConsumption" value="<?php echo $this->_tpl_vars['conp1']['consumption_rate']; ?>
" size="10"></td><td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'consumption_unit','id' => 'consumption_unit','class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['conp1']['consumption_unit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			  	       <td align="left" valign="top"> Time</td>
			  	       <td align="left" valign="top"><input type="text" name="txtConsumption_time" id="txtConsumption__time" value="<?php echo $this->_tpl_vars['conp1']['lead_time']; ?>
" size="5"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'leadConp','id' => 'leadConp','class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['leadtime'],'index' => $this->_tpl_vars['conp1']['lead_time_basis'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
			  	       </td>
			  	   </tr>
			  	   <tr><td align="left" valign="top">Minimum Inventory Quantity</td>
			  	       <td align="left" valign="top"><input type="text" name="txtMininv" id="txtMininv" value="<?php echo $this->_tpl_vars['conp1']['min_inv_qty']; ?>
" size="10"></td>
			  	       <td colspan="3"  align="left" valign="top"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'mininv_unit','id' => 'mininv_unit','class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['conp1']['mininv_unit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			  	   </tr>
			  	   <tr>
      		<td><?php if ($_REQUEST['mat_v_id']): ?>
      		<input type="button" name="save" value="Save General Info" onClick="javascript: return SubmitEditForm();" />
      		<?php else: ?>
      		<input type="button" name="save" value="Save General Info" onClick="javascript: return SubmitTheForm();"/>
      		<?php endif; ?> 
      		</td>
    		 
	
    		</tr>
			  	 </table>
    </td>
  </tr>
</table>
</td>
</tr>
	      
	      
	     
	       </table>  
	       
	</form>
</td></tr>

<?php if ($_REQUEST['mat_v_id']): ?>
<tr><td align="left" valign="top">




<tr><td style="padding:0 1%;" align="left">
<!--/**************   vendor pricing information  **///-->
<fieldset>
<span class="leftheadSub" style="padding-left:1px;">Vendor Material Pricing Information<br /><br /></span>
<div style="clear:both;"></div>
<form name="frmPricing" action="" method="post"	 onsubmit="javascript: get_prev_max_val();" >				
<input type="hidden"  name="mode" id="mode" value="vfsdgfsdg" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="<?php echo $_REQUEST['mat_id']; ?>
" />
<input type="hidden" name="mat_v_id" value="<?php echo $this->_tpl_vars['mat_v_id']; ?>
">
<input type="hidden" name="ven_id" id="ven_id" value="<?php echo $_REQUEST['ven_id']; ?>
" />
<input type="hidden" name="add_row" id="add_row" value="" />
<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td>
<table align="left" width="100%" id="tab10" style="width:100%;">
			<tr>
				  <td  align="center" class="head">Min Quantity</td>
				  <td  align="center" class="head"></td>
				  <td  align="center" class="head" >Max Quantity</td>
				  <td  align="center" class="head"></td>
				  <td align="center" class="head">Lead Time</td>
				  <td align="center" class="head">Lead Time Basis</td>
				  <td  align="center" class="head">Cost Basis</td>
				  <td  align="center" class="head">Unit</td>
				  <td></td>
				   <td  align="center" class="head">Cost</td>
				  <td  align="center" class="head">From(mm-dd-yyyy)</td>
				  <td  align="center" class="head">To(mm-dd-yyyy)</td>
				
			</tr>
<?php $this->assign('i', 0); ?>
<?php $_from = $this->_tpl_vars['all_id_pricing']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['pricing'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['pricing']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['result_pricing']):
        $this->_foreach['pricing']['iteration']++;
?>
<?php $this->assign('prev_row_count', ($this->_foreach['pricing']['iteration']-1)); ?>
			<tr>
				  <td align="center"><input name="minQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" type="text" id="minQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php echo $this->_tpl_vars['result_pricing']['vmmq']; ?>
" AUTOCOMPLETE=OFF onkeyup="javascript: chk_validation('minQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
',0,1);" size="13"></td>
				   <td><input type="hidden" name="min_unit_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" id="min_unit_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" size="6" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
" readonly="" class="textbox_class_white_background" /></td>
				  <td align="center"><input name="maxQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" type="text" id="maxQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php echo $this->_tpl_vars['result_pricing']['vmm']; ?>
" AUTOCOMPLETE=OFF onkeyup="javascript: chk_validation('maxQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
','minQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
',2);" size="13"  /></td>
				  <td><input type="hidden" name="max_unit_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" readonly="" id="max_unit_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" size="6" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
" class="textbox_class_white_background" /></td>
				  <td align="center"><input name="lTime_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" type="text" id="lTime_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php echo $this->_tpl_vars['result_pricing']['vml']; ?>
" AUTOCOMPLETE=OFF onkeyup="javascript: chk_validation('lTime_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
','minQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
,maxQty_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
',3);" size="10"  /></td>
				  <td align="center">
				  <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "lTimeBasis_edit".(($this->_foreach['pricing']['iteration']-1)),'id' => "lTimeBasis_edit".(($this->_foreach['pricing']['iteration']-1)),'class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['leadtime'],'index' => $this->_tpl_vars['result_pricing']['lemid'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				  </td>
				  <td><input type="text" name="unit_amount_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" id="unit_amount_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" size="10" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis']; ?>
" readonly /></td>
				   <td align="center">
				  <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "costBasis_edit111".(($this->_foreach['pricing']['iteration']-1)),'id' => "costBasis_edit111".(($this->_foreach['pricing']['iteration']-1)),'class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['cost_basis'],'index' => $this->_tpl_vars['info_arr']['fix_costBasis_unit'],'extra' => "onchange='show_unit_in_td(this.value,10,".(($this->_foreach['pricing']['iteration']-1)).");' disabled")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				 
				  </td>
				  <td><input type="hidden" name="costBasis_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" id="costBasis_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
"></td>
				  <td align="center">
				 
					$<input name="cost_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" type="text" size="10" id="cost_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php echo $this->_tpl_vars['result_pricing']['vmcost']; ?>
"  />						 
				  </td>
				  <td align="center">
				 
					
					<input name="cost_from_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" size="15" type="text" id="cost_from_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['result_pricing']['vpmf'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>" onblur="ValidateForm_date('cost_from_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
');" />
					<a href="#" onClick="showCalendar('cost_from_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
','button1')" onmouseover="showCalendar('cost_from_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
','button<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" alt="Click Here to Pick up the date" /></a>				 
				  </td>
				   <td align="center">
				 
					<input name="cost_to_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
"  size="15" type="text" id="cost_to_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['result_pricing']['vpmt'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>" onblur="ValidateForm_date('cost_to_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
');" />
					
					<a href="#" onClick="showCalendar('cost_to_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
','button0')" onmouseover="showCalendar('cost_to_edit<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
','button<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
1')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button<?php echo ($this->_foreach['pricing']['iteration']-1); ?>
1" alt="Click Here to Pick up the date" /></a>			 
				  </td>
		   </tr>
<?php endforeach; endif; unset($_from); ?>

</table>
<input type="hidden" name="prev_row_value" id="prev_row_value" value="<?php echo $this->_tpl_vars['prev_row_count']; ?>
" />
</td></tr><tr><td>
<div id="addrow" align="right">
<a href="#" onClick="sow_add_div();">Add More Pricing</a>
</div>
<div id="tabbody3" style="display:none;" align="left">
<table id="tab3" cellspacing="" width="100%">
				<tr>
					<td  align="center" class="head">Min Quantity</td>
					<td  align="center" class="head" ></td>
					<td  align="center" class="head" >Max Quantity</td>
					<td  align="center" class="head" ></td>
					<td align="center" class="head">Lead Time</td>
					<td align="center" class="head">Lead Time Basis</td>
					<td  align="center" class="head">Cost Basis</td>
					<td  align="center" class="head">Unit</td>
					<td></td>
					<td  align="center" class="head">Cost($)</td>
					<td  align="center" class="head">From(mm-dd-yyyy)</td>
					<td  align="center" class="head">To(mm-dd-yyyy)</td>
					<td  align="center" class="head" colspan="2">Action</td>
                </tr>
                <tr onclick="checkRow();">
					  <td align="center"><input name="minQty1" type="text" id="minQty1" value="" size="13"></td>
					  <td align="center"><input name="min_unit1" type="hidden" id="min_unit1" readonly="" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
" size="6" class="textbox_class_white_background"></td>
					  <td align="center"><input name="maxQty1" type="text" id="maxQty1" value="" onkeyup="javascript: get_prev_max_val();" size="13" /></td>
					  <td align="center"><input name="max_unit1" type="hidden" id="max_unit1" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
" readonly="" size="6" class="textbox_class_white_background"></td>
					  <td align="center"><input name="lTime1" type="text" id="lTime1" value="" size="10" /></td>
					  
					  <td align="left">
					  <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'lTimeBasis1','id' => 'lTimeBasis1','class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['leadtime'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					  </td>
					  <td><input type="text" name="unit_amount1" id="unit_amount1" size="10" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis']; ?>
" readonly /></td>
					 <td align="center"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'costBasis111','id' => 'costBasis111','index' => $this->_tpl_vars['info_arr']['fix_costBasis_unit'],'class' => 'textarea_text','field' => 'name','var' => $this->_tpl_vars['cost_basis'],'extra' => "onchange='show_unit_in_td(this.value,3,1);' disabled")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					 </td>
					 

				  <td><input type="hidden" name="costBasis1" id="costBasis1" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
"></td>
					 <td align="center"  ><input name="cost1" type="text" id="cost1" value="" size="10"  /></td>
					 <td align="center"  ><input name="from1" type="text" id="from1" value="" size="10" onblur="ValidateForm_date('from1');" /><a href="#" onClick="showCalendar('from1','img_from1')" onmouseover="showCalendar('from1','img_from1')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_from1" alt="Click Here to Pick up the date" /></a></td>
					 <td align="center"  ><input name="to1" type="text" id="to1" value="" size="10" onblur="ValidateForm_date('to1');"  /><a href="#" onClick="showCalendar('to1','img_to1')" onmouseover="showCalendar('to1','img_to1')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a></td>
					 
					  <td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow_price(1);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_pice_image(1,1)" title="Delete This Row" /></td>
                </tr>
                
              </table>
       
       </div>
        <table width="100%">
        <tr>
<td  align="left" style="padding-top:10px"><input name="btnPriceedit" type="button" value="Save Pricing Info" onClick="javascript: return submitForm();">
</tr>
        </table>
        </td></tr>
        </table>
        
        </form></fieldset>
        <!--/***************   end of pricing section  ***********/-->
        </td></tr>
        
        
        


</td></tr>
<tr><td>
</td></tr>



<tr><td align="left" style="padding:0 1%;" id="table_for_ingredient">
<?php if ($this->_tpl_vars['material']['qc_material_or_not'] == 'Y'): ?>
<!-- ****************** INGREDIENT SECTION   ---------------->

<fieldset>
<span class="leftheadSub" style="padding-left:1px;">Material Ingredient details<br /><br /></span>
<div style="clear:both;"></div>
<form name="frmIngredient" action="" method="post" >				
<input type="hidden"  name="mode" id="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="<?php echo $_REQUEST['mat_id']; ?>
" />
<input type="hidden" name="mat_v_id" value="<?php echo $this->_tpl_vars['mat_v_id']; ?>
">
<input type="hidden" name="add_row" id="add_row" value="" />
<input type="hidden" name="ven_id" id="ven_id" value="<?php echo $_REQUEST['ven_id']; ?>
" />
		     <table width="100%" border="0" cellpadding="o" cellspacing="0"  id="tab4">
               <tr  class="head">
			    	
					<td  align="left"><strong>Amount  </strong>&nbsp;per <input type="text" name="txtActive1" size="4" value="<?php echo $this->_tpl_vars['material']['ing_per_txt1']; ?>
">&nbsp;<input type="text" name="txtActive2" size="6" value="<?php echo $this->_tpl_vars['material']['ing_per_txt2']; ?>
">&nbsp;</td>
                 	<td align="left"><strong> Strength </strong></td>
                 	<td ><strong> Assay Specs </strong></td>
                 	<td ><strong> Reference</strong></td>
					<td  align="left"><strong>Type</strong></td>
					<td  align="left" colspan="2"><strong>Action</strong></td>
					
               </tr>
			   <?php $this->assign('count', 1); ?>
			           <?php if ($this->_tpl_vars['material_ingredients']): ?>
				   <?php $_from = $this->_tpl_vars['material_ingredients']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
				  
					<tr>
						
						 <td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['indredient'],'field' => 'item','name' => "ingradient_id".($this->_tpl_vars['count']),'index' => $this->_tpl_vars['k']['ingredient_id'],'extra' => "")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
						 <td align="left"><input type="text" size="35" name="ingredient_strength<?php echo $this->_tpl_vars['count']; ?>
" id="ingredient_strength<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['k']['strength']; ?>
" AUTOCOMPLETE=OFF /></td>
						 <td><input type="text" size="35" name="assay_specs<?php echo $this->_tpl_vars['count']; ?>
" id="assay_specs<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['k']['spec']; ?>
"  ></td>
					    <td><input type="text" size="35" name="assay_reference<?php echo $this->_tpl_vars['count']; ?>
" id="assay_reference<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['k']['reference']; ?>
"  ></td>
						 <td align="left">
						 
						 
						 <select name="ingredient_state<?php echo $this->_tpl_vars['count']; ?>
" id="ingredient_state<?php echo $this->_tpl_vars['count']; ?>
" onchange="javascript: get_assay_info(<?php echo $this->_tpl_vars['count']; ?>
);">
							  
								<option value="INACTIVE" <?php if ($this->_tpl_vars['k']['state'] == 'INACTIVE'): ?>selected<?php endif; ?>>INACTIVE</option>
								<option value="ACTIVE" <?php if ($this->_tpl_vars['k']['state'] == 'ACTIVE'): ?>selected<?php endif; ?>>ACTIVE</option>
								<option value="DIETARY" <?php if ($this->_tpl_vars['k']['state'] == 'DIETARY'): ?>selected<?php endif; ?>>DIETARY</option>
						 </select>
						
						 </td>
						
						 <td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,2)" title="Delete This Row" /></td>
					</tr>
					
					<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
				 
				   <?php endforeach; endif; unset($_from); ?>
			        <?php endif; ?>
				<input type="hidden" name="count_ingredient" id="count_ingredient" value="<?php echo $this->_tpl_vars['count']; ?>
" />
				<tr onclick="checkRow(this.rowIndex);">
					
					 <td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['indredient'],'field' => 'item','name' => "ingradient_id".($this->_tpl_vars['count']),'extra' => "onchange='check_same_val(".($this->_tpl_vars['count']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					 <td align="left"><input type="text" size="35" name="ingredient_strength<?php echo $this->_tpl_vars['count']; ?>
"   id="ingredient_strength<?php echo $this->_tpl_vars['count']; ?>
" value="" AUTOCOMPLETE=OFF /></td>
					  <td><input type="text" size="35" name="assay_specs<?php echo $this->_tpl_vars['count']; ?>
" id="assay_specs<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['ingredient']['spec']; ?>
" ></td>
					    <td><input type="text" size="35" name="assay_reference<?php echo $this->_tpl_vars['count']; ?>
" id="assay_reference<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['ingredient']['reference']; ?>
" ></td>
					 <td align="left">
		
					 <select name="ingredient_state<?php echo $this->_tpl_vars['count']; ?>
" id="ingredient_state<?php echo $this->_tpl_vars['count']; ?>
" onchange="javascript: get_assay_info(<?php echo $this->_tpl_vars['count']; ?>
);">
					        <option value="0">--Select--</option>
					 		<option value="INACTIVE">INACTIVE</option>
							<option value="ACTIVE">ACTIVE</option>
							<option value="DIETARY">DIETARY</option>
					 </select>
					
					 </td>
					  <td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,2)" title="Delete This Row" /></td>
					
				</tr>
			
             </table>
             <table width="100%">
             <tr>
             <td align="left"><input name="btnIngedit" type="button" value="Save Ingredient Info" onClick="javascript: return submitIngForm();"></td>
             </tr>
      </table>
             </form>
</fieldset>
<?php endif; ?>
<!--  ***********  ENDS OF INDG SECTION   ------>

</td></tr>

<tr><td align="left" valign="top" style="padding:4px 1%;" id="table_for_test">
<?php if ($this->_tpl_vars['material']['qc_material_or_not'] == 'Y'): ?>
<fieldset>
<span class="leftheadSub" style="padding-left:1px;">Material Test details<br /><br /></span>
<div style="clear:both;"></div>
<form action="" method="post" name="frmTest" id="frmTest" enctype="multipart/form-data">
<input type="hidden"  name="mode" id="mode" value="addTest" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="<?php echo $_REQUEST['mat_id']; ?>
" />
<input type="hidden" name="mat_v_id" value="<?php echo $this->_tpl_vars['mat_v_id']; ?>
">
<input type="hidden" name="ven_id" id="ven_id" value="<?php echo $_REQUEST['ven_id']; ?>
" />
<input type="hidden" name="radActive" id="radActive" value="">
 <table width="100%" border="0" cellpadding="o" cellspacing="0"  id="tab5">
   <tr class="head">
	<td  align="left"><strong>Test Category  </strong></td>
	<td  align="left"><strong>Material's Test  </strong></td>
 	<td align="left"><strong> Specification </strong></td>
	<td  align="left"><strong>Reference</strong></td>
	<td align="left"><strong>Order</strong></td>
	<td  align="left" colspan="2"><strong>Action</strong></td>
					
					
               </tr>
			   <?php $this->assign('count', 1); ?>
			    <?php if ($this->_tpl_vars['test']): ?>
				   <?php $_from = $this->_tpl_vars['test']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['p']):
?>
					<tr>
						<td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['test_type'],'index' => $this->_tpl_vars['p']['test_category_id'],'field' => 'name','name' => "testCategory".($this->_tpl_vars['count']),'extra' => "onchange='getExtension(this.value,".($this->_tpl_vars['count']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
						 <td align="left">
						 <select name="test_name<?php echo $this->_tpl_vars['count']; ?>
" id="test_name<?php echo $this->_tpl_vars['count']; ?>
" onchange="javascript:get_spec_val(this.value,'<?php echo $this->_tpl_vars['count']; ?>
');" style="width:270px">
						 
						<?php $_from = $this->_tpl_vars['test_name']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['x']):
?>
						
						  <?php if ($this->_tpl_vars['p']['test_category_id'] == $this->_tpl_vars['x']['ttmid'] && $this->_tpl_vars['x']['tmid'] > 0): ?>
						  <option value="<?php echo $this->_tpl_vars['x']['tmid']; ?>
" <?php if ($this->_tpl_vars['p']['test_id'] == $this->_tpl_vars['x']['tmid']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['x']['ttmname']; ?>
</option>
						  <?php endif; ?>
						 
						<?php endforeach; endif; unset($_from); ?>
						 </select> 
						 </td>
						 <td align="left"><textarea id="spec<?php echo $this->_tpl_vars['count']; ?>
" name="spec<?php echo $this->_tpl_vars['count']; ?>
" rows="<?php echo smarty_function_math(array('equation' => "x/y",'x' => ((is_array($_tmp=$this->_tpl_vars['p']['spec'])) ? $this->_run_mod_handler('count_characters', true, $_tmp) : smarty_modifier_count_characters($_tmp)),'y' => 30,'format' => "%.0f"), $this);?>
" cols="30"><?php echo $this->_tpl_vars['p']['spec']; ?>
</textarea></td>
						 <td align="left"><input type="text" id="reference<?php echo $this->_tpl_vars['count']; ?>
" name="reference<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['p']['reference']; ?>
"> </td>

						 <td><input type="text" name="order_no<?php echo $this->_tpl_vars['count']; ?>
" id="order_no<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['p']['order_no']; ?>
" maxlength="10" size="10"></td>	

						 <td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(3);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,3)" title="Delete This Row" /></td>
					</tr>
					
					<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
				   
				   <?php endforeach; endif; unset($_from); ?>
			   <?php endif; ?>
					<tr onclick="checkRow(this.rowIndex);">
						<td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['test_type'],'field' => 'name','name' => "testCategory".($this->_tpl_vars['count']),'extra' => "onchange='getExtension(this.value,".($this->_tpl_vars['count']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
						 <td align="left">
						 
						 <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['test_name'],'field' => 'test_name','name' => "test_name".($this->_tpl_vars['count']),'extra' => "onchange='javascript:get_spec_val(this.value,".($this->_tpl_vars['count']).");' style='width:270px'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						 
						 </td>
						 <td align="left"><textarea id="spec<?php echo $this->_tpl_vars['count']; ?>
" name="spec<?php echo $this->_tpl_vars['count']; ?>
"  rows="4" cols="30"></textarea></td>
						 <td align="left">
						 <input type="text" id="reference<?php echo $this->_tpl_vars['count']; ?>
" name="reference<?php echo $this->_tpl_vars['count']; ?>
" value="">
						 </td>
						 <td><input type="text" name="order_no<?php echo $this->_tpl_vars['count']; ?>
" id="order_no<?php echo $this->_tpl_vars['count']; ?>
" value="" maxlength="10" size="10"></td>
						  <td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(3);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,3)" title="Delete This Row" /></td>
						
					</tr>
					
			
             </table>
             <input type="hidden" name="test_count" value="<?php echo $this->_tpl_vars['count']; ?>
">
             <table width="100%">
             <tr>
             <td align="left"><input name="btnTest" type="button" value="Save Test" onClick="javascript: return submitTestForm();"></td>
             </tr>
             </table>
</form>
</fieldset>
<?php endif; ?>
</td>
</tr>
<?php endif; ?>
</table>