<?php /* Smarty version 2.6.18, created on 2016-06-06 16:27:11
         compiled from shipments/qc_print.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'shipments/qc_print.tpl', 652, false),)), $this); ?>
<?php $this->assign('present_sample', $this->_tpl_vars['present_sample']); ?>
<table width="99%" border="0" cellspacing="0" cellpadding="0" align="center">
	<tr>
		<td align="center" >&nbsp;</td>
	</tr>
	<tr>
		<td align="center" class="txtBlackbold" style="font-family:Arial, Helvetica, sans-serif;"><strong>Weeks &amp; Leo Company, Inc.</strong></td>
	</tr>
	<tr>
		<td align="center" class="txtBlackbold_normal" height="30"><strong>Quality Control  Analysis</strong></td>
	</tr>
	<tr>
		<td align="center" class="leftHead"><strong>Present Status Of This QC is "<?php if ($this->_tpl_vars['qc_status_info']['qc_status']): ?><?php echo $this->_tpl_vars['qc_status_info']['qc_status']; ?>
<?php else: ?>Open<?php endif; ?>"</strong></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<?php $this->assign('basic_info', $this->_tpl_vars['basic_info']); ?>
	<tr>
		<td align="left"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td><span class="txtBlackbold_normal"><b>Quality Control Category:</b> 
				<label>
					<?php if ($this->_tpl_vars['basic_info']['qc_category']): ?>
						<input type="hidden" name="qc_category" value="<?php echo $this->_tpl_vars['basic_info']['qc_category']; ?>
" >
						<?php echo $this->_tpl_vars['basic_info']['qc_category']; ?>

					<?php else: ?>
						<?php $_from = $this->_tpl_vars['mat_category']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mat_cat100']):
?>
							
							<?php if ($this->_tpl_vars['mat_cat100']['id'] == $this->_tpl_vars['material_category_id']): ?>
								<input type="hidden" name="qc_category" value="<?php echo $this->_tpl_vars['mat_cat100']['category_name']; ?>
" ><?php echo $this->_tpl_vars['mat_cat100']['category_name']; ?>

							<?php endif; ?>
							
						<?php endforeach; endif; unset($_from); ?>
					<?php endif; ?>
				</label>
				</span></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center"><table width="100%" border="0" cellspacing="0" cellpadding="0">	
			<?php if ($this->_tpl_vars['present_sample'] == 'show'): ?>
				<?php $this->assign('check', 'checked'); ?>
				<?php $this->assign('div_show', 'block'); ?>
				<?php $this->assign('mode', 'edit'); ?>
				<?php $this->assign('vendor_id', $this->_tpl_vars['basic_info']['vmid']); ?>
			<?php else: ?>
				<?php $this->assign('check', ""); ?>
				<?php $this->assign('div_show', 'none'); ?>
				<?php $this->assign('mode', 'add'); ?>
				<?php $this->assign('vendor_info', $this->_tpl_vars['vendor_info']); ?>
				<?php $this->assign('vendor_id', $this->_tpl_vars['vendor_info']['vmid']); ?>
			<?php endif; ?>
			<tr>
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Material Name :</strong> <span class="leftHead" style="font-size:12px; padding-left:0;"><?php echo $this->_tpl_vars['basic_info']['material_name']; ?>
</span>&nbsp;<input type="hidden" name="mat_name" value="<?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
" />&nbsp;&nbsp;</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Material Id  :</strong> <?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Delivery Date : </strong><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['date_delivery'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal" colspan="2"> <strong>Material Code : </strong><?php echo $this->_tpl_vars['basic_info']['material_code']; ?>
</td>
			</tr>
			<tr>
				<td colspan="2" align="left" valign="middle" class="txtBlackbold_normal"><strong>supplier :</strong>
				<?php if ($this->_tpl_vars['vendor_info']['vendor_name']): ?>
					<?php echo $this->_tpl_vars['vendor_info']['vendor_name']; ?>

				<?php else: ?>
					<?php echo $this->_tpl_vars['basic_info']['vendor_name']; ?>

				<?php endif; ?></td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Lot No.:</strong> <?php echo $this->_tpl_vars['basic_info']['lotno']; ?>
</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Date COA Received :</strong>
				<?php if ($this->_tpl_vars['basic_info']['coa_image'] != ''): ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['coa_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php else: ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['coa_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php endif; ?>
				</td>
				<td align="left" valign="middle" class="txtBlackbold_normal"> <span class="leftHead" style="font-size:12px; padding-left:0;"></span><input type="hidden" name="exp_date" value="<?php echo $this->_tpl_vars['basic_info']['exp_date']; ?>
" /></td>
			</tr>
			<tr>
				<td colspan="5"><table width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr>
						<td class="txtBlackbold_normal">
							<table border="0" cellspacing="0" cellpadding="0">
								<tr>
									<td class="txtBlackbold_normal"><strong>References:</strong>
										<?php $this->assign('count_ref', 0); ?>
										<?php $_from = $this->_tpl_vars['material_reference_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['material_reference']):
?>
											<?php if ($this->_tpl_vars['count_ref'] > 0): ?>
												,
											<?php endif; ?>
											<?php if ($this->_tpl_vars['material_reference']['name']): ?>
												<?php echo $this->_tpl_vars['material_reference']['text']; ?>
-><?php echo $this->_tpl_vars['material_reference']['name']; ?>

											<?php endif; ?>
											<?php $this->assign('count_ref', 1); ?>
										<?php endforeach; endif; unset($_from); ?> 
									</td>
									<td>&nbsp;</td>
									<td style="padding-left:10px;">&nbsp;</td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal" colspan="3"><strong>Date Mfg:</strong> <?php if ($this->_tpl_vars['basic_info']['mfg_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['date_of_mfg'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;&nbsp;&nbsp;<strong>Exp Date:</strong><?php if ($this->_tpl_vars['basic_info']['exp_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['exp_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;&nbsp;&nbsp; 
									<strong>Bulk Expiration Date:</strong>
									<?php if ($this->_tpl_vars['basic_info']['bulk_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php if ($this->_tpl_vars['basic_info']['bulk_expiration_date'] == ""): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['bulk_expiration_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?><br>
									<strong>Repackage By  Date:</strong><?php if ($this->_tpl_vars['basic_info']['repackage_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php if ($this->_tpl_vars['basic_info']['repackage_date'] == ""): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['repackage_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?><br>
									<strong>Retest  Date:</strong><?php if ($this->_tpl_vars['basic_info']['retest_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php if ($this->_tpl_vars['basic_info']['retest_date'] == ""): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['retest_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table></td>
			</tr>
			<tr>
				<td colspan="5" class="txtBlackbold_normal">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="4" class="txtBlackbold_normal"></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td align="left"><table width="71%" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td width="59%" align="center" valign="top">
				<table width="100%" border="0" cellspacing="2" cellpadding="2" class="bodLogin">
				<tr>
					<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="3"><strong>Sampling Information :</strong></td>
				</tr>
				<?php $this->assign('count', 1); ?>
				<?php $_from = $this->_tpl_vars['sample_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['samples']):
?>
				<tr>
				<td width="42%" align="left" valign="middle" class="txtBlackbold_normal">
					<?php if ($this->_tpl_vars['samples']['lab_visual'] == 'v'): ?>
						Visual Samples
					<?php elseif ($this->_tpl_vars['samples']['lab_visual'] == 'l'): ?>
						Lab Samples
					<?php endif; ?>
					<input type="hidden" name="material_receive_sample_id<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['id']; ?>
">
					<input type="hidden" name="pkgs_to_sample<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['Pkgs_to_Sample']; ?>
">
					<input type="hidden" name="samples_pkgs<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['Samples_Pkgs']; ?>
">
				</td>
				<td width="2%">&nbsp;</td>
				<td width="56%"  align="left" valign="middle"><input type="hidden" name="total_samples<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['Total_Samples']; ?>
"><input type="hidden" name="exam_type<?php echo $this->_tpl_vars['count']; ?>
" value="<?php if ($this->_tpl_vars['samples']['lab_visual'] == 'v'): ?>v<?php else: ?>l<?php endif; ?>"><?php echo $this->_tpl_vars['samples']['Total_Samples']; ?>
</td>	 
				</tr>
				<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
				<?php endforeach; endif; unset($_from); ?>
				</table>
				<table cellspacing="2" cellpadding="2" class="bodLogin" width="99%">
					<tr>
						<td><strong><u>Test Type</u></strong></td>
						<td nowrap="true"><strong><u>Resample Amount</u></strong></td>
						<td nowrap="true"><strong><u>Performed By</u></strong></td>
					</tr>
					<tr>
						<td nowrap="true"><input type="hidden" name="sample_by" id="sample_by" value="<?php echo $this->_tpl_vars['basic_info']['perform_by']; ?>
"><input type="hidden" name="sample_on" id="sample_on" value="<?php echo $this->_tpl_vars['basic_info']['perform_on']; ?>
">
						<input type="radio" name="radRegular" value="Regular" onclick="javascript: set_name_date_sample('perform_by_on');" <?php if ($this->_tpl_vars['basic_info']['sample_test_type'] == 'Regular'): ?> checked <?php endif; ?>>Regular<input type="radio" name="radRegular" value="Retest" onclick="javascript: set_name_date_sample('perform_by_on');" <?php if ($this->_tpl_vars['basic_info']['sample_test_type'] == 'Retest'): ?> checked <?php endif; ?>>Retest</td><td><?php echo $this->_tpl_vars['basic_info']['resample_amt']; ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'lab_sample_unit','id' => 'lab_sample_unit','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['basic_info']['resample_unit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td><td id="perform_by_on"><?php echo $this->_tpl_vars['basic_info']['perform_by']; ?>
 on <?php echo $this->_tpl_vars['basic_info']['perform_on']; ?>
</td>
					</tr> 	
				</table></td>
				<td width="41%"><b>Material Image</b><br>
				<?php $this->assign('not_avail_img', $this->_tpl_vars['qc_materialImage']); ?><img src="<?php if ($this->_tpl_vars['qc_materialImage'] != '1' && $this->_tpl_vars['qc_materialImage'] != ""): ?><?php if (file_exists ( "../uploads/images/material/".($this->_tpl_vars['not_avail_img']) )): ?>../uploads/images/material/<?php echo $this->_tpl_vars['qc_materialImage']; ?>
<?php else: ?>../uploads/images/no_image.jpg<?php endif; ?><?php else: ?>../uploads/images/no_image.jpg<?php endif; ?>" height="120" width="120"></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="bodLogin">
					<tr>
						<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>Ingredients</strong></td>
					</tr>
					<?php $this->assign('active', 0); ?>
					<?php $this->assign('dietary', 0); ?>
					<?php $this->assign('inactive', 0); ?>
					<?php $this->assign('ingr_id_val', 0); ?>
			
					<?php $_from = $this->_tpl_vars['ingredient_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ingredient_info1']):
?>
						<?php if ($this->_tpl_vars['ingredient_info1']['imidm'] != $this->_tpl_vars['ingr_id_val']): ?>
							<?php if ($this->_tpl_vars['ingredient_info1']['state'] == 'ACTIVE' || $this->_tpl_vars['ingredient_info1']['state'] == 'Active'): ?>
							<tr>
								<td align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
									<?php if ($this->_tpl_vars['active'] == 0): ?>
									<tr style="background-color:#dfdfdf;">	 
										<td width="20%" align="left" valign="middle"><strong>Amount</strong>&nbsp;per <input type="text" name="txtActive1" size="4" value="<?php echo $this->_tpl_vars['basic_info']['ing_active_txt1']; ?>
">&nbsp;<input type="text" name="txtActive2" size="6" value="<?php echo $this->_tpl_vars['basic_info']['ing_active_txt2']; ?>
">&nbsp;</td>
										<td width="20%" align="left" valign="middle"><strong>Strength</strong></td>
										<td width="20%" align="left" valign="middle"><strong>Label/COA/Other</strong></td>
										<td width="20%" align="left" valign="middle"><strong>Performed By</strong></td>
									</tr>
									<tr style="background-color:#dfdfdf;">
										<td align="left" class="textbox_text_delimited"><strong>Active</strong></td>
										<td width="20%" align="center" class="textbox_text_delimited"></td>
										<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing_active" id="all_chk_ing_active" onclick="javascript: set_all_chk_active();" value="Y" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>checked<?php endif; ?>>Not specified</td>
										<td width="20%" align="center" class="textbox_text_delimited"></td>
									</tr>
									<?php endif; ?>
									<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>

											<input type="hidden" name="ingredent_state_active<?php echo $this->_tpl_vars['active']; ?>
" value="Active" />
											<input type="hidden" name="ingredent_item_active<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>
" />
											<input type="hidden" name="mat_ingr_id<?php echo $this->_tpl_vars['active']; ?>
" id="mat_ingr_id<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['miid']; ?>
" />
										</td>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>

											<input type="hidden" name="ingredent_str_active<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>
" />
										</td>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
											<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Acc'): ?>
												<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
" id="radiobutton_active1<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Acc" checked="checked" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
												<?php else: ?>
												<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
"   id="radiobutton_active1<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Acc" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');"  />
											<?php endif; ?>
											Not specified
											<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Rej'): ?>
												<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
" id="radiobutton_active2<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Rej",preform_by,perform_on checked="checked" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
												<?php else: ?>
												<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
" id="radiobutton_active2<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
											<?php endif; ?>
										Listed
										</td>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_active_<?php echo $this->_tpl_vars['active']; ?>
">
											<?php if ($this->_tpl_vars['ingredient_info1']['preform_by']): ?>	
												<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>

											<?php endif; ?>
										</td>
									</tr>
								</table><input type="hidden" name="total_active" id="total_active" value="<?php echo $this->_tpl_vars['active']; ?>
" /><input type="hidden" name="txtIngPerformed_by_act<?php echo $this->_tpl_vars['active']; ?>
" id="txtIngPerformed_by_act<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
"><input type="hidden" name="txtIngPerformed_on_act<?php echo $this->_tpl_vars['active']; ?>
" id="txtIngPerformed_on_act<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>
"></td>
							</tr>
							<?php $this->assign('active', $this->_tpl_vars['active']+1); ?>
							<?php elseif ($this->_tpl_vars['ingredient_info1']['state'] == 'DIETARY' || $this->_tpl_vars['ingredient_info1']['state'] == 'Dietary'): ?>
							<tr>
								<td align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
								<?php if ($this->_tpl_vars['dietary'] == 0): ?> 
									<tr style="background-color:#dfdfdf;">
										<td align="left" class="textbox_text_delimited"><strong>Dietary</strong></td><td width="20%" align="center" class="textbox_text_delimited"></td>
										<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing_dietary" id="all_chk_ing_dietary" onclick="javascript: set_all_chk_dietary();" value="Y" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>checked<?php endif; ?>>Not specified</td>
										<td width="20%" align="center" class="textbox_text_delimited"></td>
									</tr>
									<?php endif; ?>
									<tr>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
											<input type="hidden" name="ingredent_state_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="Dietary" />
											<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>

											<input type="hidden" name="ingredent_item_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>
" />
											<input type="hidden" name="mat_ingr_id_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="mat_ingr_id_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['miid']; ?>
" />
										</td>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
											<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>

											<input type="hidden" name="ingredent_str_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>
" />
										</td>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
											<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Acc'): ?>
											<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary1<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio" value="Acc" checked="checked"  onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
											<?php else: ?>
											<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary1<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio"  value="Acc" onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" />
											<?php endif; ?>
											Not specified
											<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Rej'): ?>
											<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary2<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
											<?php else: ?>
											<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary2<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
											<?php endif; ?>
											Listed
										</td>
										<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_die<?php echo $this->_tpl_vars['dietary']; ?>
">
										<?php if ($this->_tpl_vars['ingredient_info1']['preform_by']): ?>
											<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>

										<?php endif; ?>
										</td>
									</tr>
								</table>
								<input type="hidden" name="txtIngPerformed_by_die<?php echo $this->_tpl_vars['dietary']; ?>
" id="txtIngPerformed_by_die<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
">
								<input type="hidden" name="txtIngPerformed_on_die<?php echo $this->_tpl_vars['dietary']; ?>
" id="txtIngPerformed_on_die<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>
">
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
							</tr>
							<?php $this->assign('dietary', $this->_tpl_vars['dietary']+1); ?>
							<?php elseif ($this->_tpl_vars['ingredient_info1']['state'] == 'INACTIVE' || $this->_tpl_vars['ingredient_info1']['state'] == 'InActive' || $this->_tpl_vars['ingredient_info1']['state'] == 'Inactive'): ?>
							<tr>
								<td align="center" class="txtBlackbold_normal">
								<table width="100%" border="0" cellspacing="1" cellpadding="4">
								<?php if ($this->_tpl_vars['inactive'] == 0): ?> 
								<tr style="background-color:#dfdfdf;">
										<td align="left" class="textbox_text_delimited"><strong>Inactive</strong></td>
										<td width="20%" align="center" class="textbox_text_delimited"></td>
										<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing" id="all_chk_ing" onclick="javascript: set_all_chk();" value="Y" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>checked<?php endif; ?>>Not specified</td>
										<td width="20%" align="center" class="textbox_text_delimited"></td>
								</tr>
								<?php endif; ?>
								<tr>
									<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
										<input type="hidden" name="ingredent_state_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="Inactive" />
										<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>

										<input type="hidden" name="ingredent_item_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>
" />
										<input type="hidden" name="mat_ingr_id_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="mat_ingr_id_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['miid']; ?>
" />
									</td>
									<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
										<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>

										<input type="hidden" name="ingredent_str_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>
" />
									</td>
									
									<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
									
										<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Acc'): ?>
										<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive1<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio" value="Acc" checked="checked"  onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
										<?php else: ?>
										<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive1<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio"  value="Acc" onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" />
										<?php endif; ?>
										Not specified
										
										<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Rej'): ?>
										<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive2<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
										<?php else: ?>
										<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive2<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
										<?php endif; ?>
										Listed
									</td>
									<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_<?php echo $this->_tpl_vars['inactive']; ?>
">
									<?php if ($this->_tpl_vars['ingredient_info1']['preform_by']): ?>
										<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>

									<?php endif; ?>
									</td>
								</tr>
								</table><input type="hidden" name="txtIngPerformed_by<?php echo $this->_tpl_vars['inactive']; ?>
" id="txtIngPerformed_by<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
"><input type="hidden" name="txtIngPerformed_on<?php echo $this->_tpl_vars['inactive']; ?>
" id="txtIngPerformed_on<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>
">
								</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
							</tr>
							<?php $this->assign('inactive', $this->_tpl_vars['inactive']+1); ?>
						<?php endif; ?>
						<?php endif; ?>
					<?php $this->assign('ingr_id_val', $this->_tpl_vars['ingredient_info1']['imidm']); ?>
				<?php endforeach; endif; unset($_from); ?>
				<input type="hidden" name="total_inactive" id="total_inactive" value="<?php echo $this->_tpl_vars['inactive']; ?>
" />
				<input type="hidden" name="total_dietary" id="total_dietary" value="<?php echo $this->_tpl_vars['dietary']; ?>
" />
				</table></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center">
			<?php $this->assign('test_count', 0); ?>
			<?php $this->assign('test_id', 0); ?>
			<?php $this->assign('test_type_count', 0); ?>
			<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
				<tr>
					<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="7"><strong>Tests</strong></td>
				</tr>
				<?php $_from = $this->_tpl_vars['test_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['test_info']):
?>
				<?php if ($this->_tpl_vars['test_type_name'] != $this->_tpl_vars['test_info']['ttmatname']): ?>
				<tr>
					<td colspan="9" align="left" style="padding-bottom:5px; padding-top:15px;">
						<strong><?php echo $this->_tpl_vars['test_info']['ttmatname']; ?>
</strong>
						<input type="hidden" name="test_type<?php echo $this->_tpl_vars['test_type_count']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" />
						<input type="hidden" name="total_test_type" value="<?php echo $this->_tpl_vars['test_type_count']; ?>
" />
					</td>
					<tr>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Test Name </strong></div></td>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Specifications</strong></div></td>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Reference</strong></div></td>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>COA</strong></div></td>
						<td><!--<div><strong>Deviation</strong></div>--></td>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>W&L Results</strong></div></td>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>W&L</strong></div></td>
						<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Test Performed By</strong></div></td>
					</tr>
				</tr>
				<?php $this->assign('test_type_count', $this->_tpl_vars['test_type_count']+1); ?>
				<?php endif; ?>
				<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
					<td width="12%" align="left" valign="top" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['test_info']['testname']; ?>
</td>
					<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['test_info']['spec']; ?>
</td>
					<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['test_info']['tmatref']; ?>
</td>
					<td width="15%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><label><div align="left">
					<?php if ($this->_tpl_vars['test_info']['coa'] == 'Acc'): ?>
						<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc" checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php else: ?>
						<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
"  id="coaacc1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');"/>
					<?php endif; ?>
						Acc
					<?php if ($this->_tpl_vars['test_info']['coa'] == 'Rej'): ?>
						<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej"  checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php else: ?>
						<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php endif; ?>
					Rej
					<?php if ($this->_tpl_vars['test_info']['coa'] == "N/S"): ?>
						<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="N/S"  checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php else: ?>
						<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="N/S" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php endif; ?>
					N/S
					</div>
				</label></td>
				<td>&nbsp;</td>
				<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left"><?php echo $this->_tpl_vars['test_info']['modiv']; ?>

				</div><input type="hidden" name="total_test" value="<?php echo $this->_tpl_vars['test_count']; ?>
" /><input type="hidden" name="txtTestPerform_by<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="txtTestPerform_by<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['preform_by']; ?>
"><input type="hidden" name="txtTestPerform_on<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="txtTestPerform_on<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['perform_on']; ?>
"></td>
				<td width="17%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">
					<?php if ($this->_tpl_vars['test_info']['normal_test'] == 'Acc'): ?>
						<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc"  onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" checked="checked" />
					<?php else: ?>
						<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');"  />
					<?php endif; ?>Acc
					<?php if ($this->_tpl_vars['test_info']['normal_test'] == 'Rej'): ?>
						<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php else: ?>
						<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php endif; ?>
					Rej
					<?php if ($this->_tpl_vars['test_info']['normal_test'] == 'na'): ?>
						<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom3<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="na" checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php else: ?>
						<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom3<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="na" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
					<?php endif; ?>
					N/A
				</div></td>
				<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);" id="perform_by<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
"><?php if ($this->_tpl_vars['test_info']['preform_by']): ?><?php echo $this->_tpl_vars['test_info']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['test_info']['perform_on']; ?>
<?php endif; ?></td>
			</tr>
			<?php $this->assign('test_count', $this->_tpl_vars['test_count']+1); ?>
			<?php $this->assign('test_type_name', $this->_tpl_vars['test_info']['ttmatname']); ?>
			<?php $this->assign('test_id', $this->_tpl_vars['test_info']['testmatid']); ?>
			<?php endforeach; endif; unset($_from); ?>
		</table></td>
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="left"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			<tr><td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">Others Information</td>
			</tr>
			<tr>	
				<td><input type="checkbox" name="chkReserve" value="Y" <?php if ($this->_tpl_vars['qc_others_info']['reserver_sample']): ?> checked<?php endif; ?>>Reserve Sample Retained</td>
				<td>&nbsp;</td>
			</tr>
			<tr>	
				
				<td>Lab Notebook No.<?php echo $this->_tpl_vars['qc_others_info']['note_book_number']; ?>
</td>
			</tr>
			<tr>	
				<td>Page Number : <?php echo $this->_tpl_vars['qc_others_info']['page_number']; ?>
</td>
			</tr>
			<?php if ($this->_tpl_vars['basic_info']['qc_status'] >= 3): ?>
			<tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><u>Sticker Printing Information</u></td>
			</tr>
			<tr>
				<td>
					<table>
						<tr>
							<td>No. of release sticker to be printed:</td>
							<td><?php echo $this->_tpl_vars['qc_others_info']['release_sticker']; ?>
</td>

						</tr>
						<tr>
							<td>No. of rejected sticker to be printed:</td>
							<td><?php echo $this->_tpl_vars['qc_others_info']['reject_sticker']; ?>
</td>

						</tr>
						<tr>
							<td>No. of quarantine sticker to be printed:</td>
							<td><?php echo $this->_tpl_vars['qc_others_info']['qc_sticker']; ?>
</td>

						</tr>
						<tr>
							<td colspan="2" align="center">&nbsp;</td>

						</tr>
					</table>

				</td>
			</tr>
			<?php endif; ?>
		</table></td>
	</tr>
	<!-- Code block QC Deveation Box1-->
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			<tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>QC Deviation Box1</strong></td>
			</tr>
			<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><?php if ($this->_tpl_vars['basic_info']['deviation_log']): ?>Deviation Log No # <?php echo $this->_tpl_vars['basic_info']['deviation_log']; ?>
<?php endif; ?><input type="hidden" name="txtDevLog" value="<?php if ($this->_tpl_vars['basic_info']['deviation_log']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log']; ?>
<?php endif; ?>"></td>
			</tr>
			<tr>
				<td><?php $this->assign('count', 1); ?><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab1">
					<tr>
						<td>Date</td>
						<td>Record of Events</td>
						<td>Investigation by</td>
						<td>Approve</td>
						<td>Approved By</td>
						<td>Approved On</td>
						<td></td>
						<td></td>
					</tr>
					<?php if ($this->_tpl_vars['qc_deviation_info']): ?>
						<?php $_from = $this->_tpl_vars['qc_deviation_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deviation_info']):
?>
							<tr onclick="checkRow(this.rowIndex);">
								<td><?php echo $this->_tpl_vars['deviation_info']['date']; ?>
</td>
								<td><?php echo $this->_tpl_vars['deviation_info']['record_of_events']; ?>
</td>
								<td><?php echo $this->_tpl_vars['deviation_info']['investigation_by']; ?>
</td>
								<td>
								<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "devApprove".($this->_tpl_vars['count']),'id' => "devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'index' => $this->_tpl_vars['deviation_info']['approve'],'extra' => "onchange='set_approve(".($this->_tpl_vars['count']).")'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
								</td>
								<td><?php echo $this->_tpl_vars['deviation_info']['approved_by']; ?>
</td>
								<td><?php echo $this->_tpl_vars['deviation_info']['approved_on']; ?>
</td>
								<td>&nbsp;</td>
							</tr>	
							<?php $this->assign('count', $this->_tpl_vars['count']+1); ?> 
						<?php endforeach; endif; unset($_from); ?>
					<?php endif; ?>		
				</table></td>
			</tr>			  
			<!-- Code block QC Deveation Box2-->  			  
			<tr>
				<td align="center">&nbsp;</td>
			</tr>
			<tr>
				<td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
					<tr>
						<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>QC Deviation Box2</strong></td>
					</tr>
					<tr>
						<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><?php if ($this->_tpl_vars['basic_info']['deviation_log1']): ?>Deviation Log No # <?php echo $this->_tpl_vars['basic_info']['deviation_log1']; ?>
<?php endif; ?><input type="hidden" name="txtDevLog1" value="<?php if ($this->_tpl_vars['basic_info']['deviation_log1']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log1']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log1']; ?>
<?php endif; ?>"></td>
					</tr>
					<tr>
						<td>
							<?php $this->assign('count', 1); ?>
							<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab2">
								<tr>
									<td>Date</td>
									<td>Record of Events</td>
									<td>Investigation by</td>
									<td>Approve</td>
									<td>Approved By</td>
									<td>Approved On</td>
									<td></td>
									<td></td>
								</tr>
							<?php if ($this->_tpl_vars['qc_deviation_info2']): ?>
								<?php $_from = $this->_tpl_vars['qc_deviation_info2']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deviation_info']):
?>
									<tr onclick="checkRow(this.rowIndex);">
										<td><?php echo $this->_tpl_vars['deviation_info']['date']; ?>
</td>
										<td><?php echo $this->_tpl_vars['deviation_info']['record_of_events']; ?>
</td>
										<td><?php echo $this->_tpl_vars['deviation_info']['investigation_by']; ?>
</td>
										<td>
											<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "box2devApprove".($this->_tpl_vars['count']),'id' => "box2devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'index' => $this->_tpl_vars['deviation_info']['approve'],'extra' => "onchange='box2set_approve(".($this->_tpl_vars['count']).")'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
										</td>
										<td><?php echo $this->_tpl_vars['deviation_info']['approved_by']; ?>
</td>
										<td><?php echo $this->_tpl_vars['deviation_info']['approved_on']; ?>
</td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
									</tr>	
								<?php $this->assign('count', $this->_tpl_vars['count']+1); ?> 
								<?php endforeach; endif; unset($_from); ?>
							<?php endif; ?>		
						</table></td>
					</tr>
					<!-- Code block QC Deveation Box3-->
					<tr>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
						<td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
							<tr>
								<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>QC Deviation Box3</strong></td>
							</tr>
							<tr>
								<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><?php if ($this->_tpl_vars['basic_info']['deviation_log2']): ?>Deviation Log No # <?php echo $this->_tpl_vars['basic_info']['deviation_log2']; ?>
<?php endif; ?><input type="hidden" name="txtDevLog2" value="<?php if ($this->_tpl_vars['basic_info']['deviation_log2']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log2']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log2']; ?>
<?php endif; ?>"></td>
							</tr>
							<tr>
								<td>
									<?php $this->assign('count', 1); ?>
									<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab3">
										<tr>
											<td>Date</td>
											<td>Record of Events</td>
											<td>Investigation by</td>
											<td>Approve</td>
											<td>Approved By</td>
											<td>Approved On</td>
											<td></td>
											<td></td>
										</tr>
										<?php if ($this->_tpl_vars['qc_deviation_info3']): ?>
											<?php $_from = $this->_tpl_vars['qc_deviation_info3']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deviation_info']):
?>
												<tr onclick="checkRow(this.rowIndex);">
											<td><?php echo $this->_tpl_vars['deviation_info']['date']; ?>
</td>
											<td><?php echo $this->_tpl_vars['deviation_info']['record_of_events']; ?>
</td>
											<td><?php echo $this->_tpl_vars['deviation_info']['investigation_by']; ?>
</td>
											<td>
											<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "box3devApprove".($this->_tpl_vars['count']),'id' => "box3devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'index' => $this->_tpl_vars['deviation_info']['approve'],'extra' => "onchange='box3set_approve(".($this->_tpl_vars['count']).")'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
											</td>
											<td><?php echo $this->_tpl_vars['deviation_info']['approved_by']; ?>
</td>
											<td><?php echo $this->_tpl_vars['deviation_info']['approved_on']; ?>
</td>
											<td>&nbsp;</td><td>&nbsp;</td>
										</tr>	
											<?php $this->assign('count', $this->_tpl_vars['count']+1); ?> 
											<?php endforeach; endif; unset($_from); ?>
										<?php endif; ?>		
									</table>
								</td>
							</tr> 			  
							<!-- end of Code block QC Deveation Box3-->
							</table>
						<?php if ($this->_tpl_vars['qc_notes']): ?>
							<br>
							<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab1">
								<tr>
									<td class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;">QC Notes</td>
									
								</tr>
								<?php $_from = $this->_tpl_vars['qc_notes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['rs']):
?>
								<tr>
									<td><?php echo $this->_tpl_vars['rs']['notes']; ?>
</td>
									
								</tr>
							<?php endforeach; endif; unset($_from); ?>
							</table>
						<?php endif; ?></td>
					</tr>
					<tr>
						<td align="center"><!--<textarea name="qcMainDev" cols="100" ><?php echo $this->_tpl_vars['basic_info']['deviation']; ?>
</textarea>--></td>
					</tr>
					<tr>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
						<td align="center" class="leftHead">Present Status Of This QC is "<?php if ($this->_tpl_vars['qc_status_info']['qc_status']): ?><?php echo $this->_tpl_vars['qc_status_info']['qc_status']; ?>
<?php else: ?>Open<?php endif; ?>"</td>
					</tr>
					<tr>
						<td align="center" class="leftHead"><input type="hidden" name="txtTestPerform_by" id="txtTestPerform_by" value="<?php echo $_SESSION['myName']; ?>
"> <input type="hidden" name="txtTestPerform_on" id="txtTestPerform_on" value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"></td>
					</tr>
					<tr>
						<td> <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array('mode' => 'print')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					</tr>	
				</table></td>
			</tr>
		</table></td>
	</tr>
</table>
<script language="JavaScript">
	window.print();
</script>