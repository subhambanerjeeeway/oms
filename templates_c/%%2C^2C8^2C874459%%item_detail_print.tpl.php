<?php /* Smarty version 2.6.18, created on 2016-06-10 10:33:48
         compiled from material/item_detail_print.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'str_pad', 'material/item_detail_print.tpl', 125, false),)), $this); ?>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "material/item_detail_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/test_insert_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script type="text/javascript" src="../ajax/ajax.js"></script> 
<script type="text/javascript">
function get_sub_category_edit(id)
{
    html="<select name='item_sub_category' id='item_sub_category'>";
    <?php if ($this->_tpl_vars['item_sub_category']): ?>
	<?php $_from = $this->_tpl_vars['item_sub_category']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['sub_cat']):
?>
		if(document.getElementById("itemCategory").value==<?php echo $this->_tpl_vars['sub_cat']['parent_id']; ?>
)
		{
		 if(id==<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
)
		 	html=html+"<option value='<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
' selected><?php echo $this->_tpl_vars['sub_cat']['category_name']; ?>
</option>";
		 else
		 	html=html+"<option value='<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
'><?php echo $this->_tpl_vars['sub_cat']['category_name']; ?>
</option>";
		}
	<?php endforeach; endif; unset($_from); ?>
	<?php endif; ?>
	html=html+"</select>";
	document.getElementById("item_sub_display").innerHTML=html;
}
</script>
<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:0px 0 0 10px;" class="bodLogin">
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td align="left" width="50%"><table width="100%">
			<tr>
				<td >Item #</td>
				<td >:</td>
				<td align="left"><?php echo $this->_tpl_vars['item']['item_number']; ?>
</td>
			</tr>
			<tr>
				<td>Output</td>
				<td>:</td>
				<td>
					<?php if ($this->_tpl_vars['item']['week_leo_material_id'] == '-1'): ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_weeks_leo_material.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['wlitem'],'field' => 'material_name','name' => 'week_leo_material_id','id' => 'week_leo_material_id','extra' => "<option value='-1' selected> SKU Item</option>",'index' => $this->_tpl_vars['item']['week_leo_material_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php else: ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_weeks_leo_material.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['wlitem'],'field' => 'material_name','name' => 'week_leo_material_id','id' => 'week_leo_material_id','extra' => "<option value='-1'> SKU Item</option>",'index' => $this->_tpl_vars['item']['week_leo_material_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<td>Size</td>
				<td>:</td>
				<td align="left"><?php echo $this->_tpl_vars['item']['item_size']; ?>

				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'itemUnit','field' => 'name','id' => 'itemUnit','var' => $this->_tpl_vars['cost_basis_master'],'index' => $this->_tpl_vars['item']['item_unit_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php echo $this->_tpl_vars['item']['name']; ?>

				</td>
			</tr>
			<tr>
				<td >Item Name</td>
				<td >:</td>
				<td align="left"><?php echo $this->_tpl_vars['item']['item']; ?>
</td>
			</tr>
			<tr>
				<td >Item Category</td>
				<td >:</td>
				<td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['item_category'],'field' => 'category_name','name' => 'itemCategory','id' => 'itemCategory','extra' => "onchange='javascript: get_sub_category();'",'index' => $this->_tpl_vars['item']['item_category_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			</tr>
			<tr>
				<td >Item Sub Category</td>
				<td >:</td>
				<td align="left" id="item_sub_display"><?php if ($this->_tpl_vars['item']['item_sub_category_id']): ?><script language="javascript">get_sub_category_edit(<?php echo $this->_tpl_vars['item']['item_sub_category_id']; ?>
);</script> <?php endif; ?></td>
			</tr>
			<tr>
				<td >Package Type</td>
				<td >:</td>
				<td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['package_type'],'field' => 'name','name' => 'txtItempack','id' => 'txtItempack','index' => $this->_tpl_vars['item']['package_type'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			</tr>
			<tr>
				<td >National Brand Equivalent</td>
				<td >:</td>
				<td align="left"><?php echo $this->_tpl_vars['item']['national_brand']; ?>
</td>
			</tr>
			<tr>
				<td >NDC Information</td>
				<td >:</td>
				<td align="left"><?php echo $this->_tpl_vars['ndc_info']; ?>
</td>
			</tr>
			<tr>
				<td >UPC Information</td>
				<td >:</td>
				<td align="left"><?php echo $this->_tpl_vars['upc_info']; ?>
</td>
			</tr>
			<tr>
				<td>Item Type</td>
				<td >:</td>
				<td align="left"><select name="itemType" id="itemType">
						<option value="M" <?php if ($this->_tpl_vars['item']['item_type'] == 'M'): ?>selected<?php endif; ?>>Manufactured</option>
						<option value="R" <?php if ($this->_tpl_vars['item']['item_type'] == 'R'): ?>selected<?php endif; ?>>Repackaged</option>
				</select></td>
			</tr>
			<tr>
				<td style="padding-top:10px;">Statement of Identity</td>
				<td style="padding-top:10px;">:</td>
				<td style="padding-top:10px;" align="left"><?php echo $this->_tpl_vars['item']['descr']; ?>
</td>
			</tr>
			<tr>
				<td style="padding-top:10px;">Uses</td>
				<td style="padding-top:10px;">:</td>
				<td style="padding-top:10px;" align="left"><?php echo $this->_tpl_vars['item']['uses']; ?>
</td>
			</tr>
		</td></table></td>
		<td align="left" valign="top"><table width="100%" cellpadding="0" cellspacing="2">
			<tr>
				<td height="27" colspan="2" align="left" class="padLeftCom">&nbsp;</td>
			</tr>
			<tr bgcolor="#d2d6dc">
				<td width="60%" height="27" align="left" class="padLeftCom"><strong>Raw Material</strong></td>
				<td width="20%" ><strong>Material Id</strong></td>
				<td align="left" width="30%" class="padLeftCom"><strong>Quantity</strong></td>
			</tr>
			<tr>
				<td height="2"></td>
			</tr>
			<?php if ($this->_tpl_vars['bom']): ?>
				<?php $_from = $this->_tpl_vars['bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['bom1']):
?>
					<?php if ($this->_tpl_vars['bom1']['is_package'] != 'Y'): ?>
						<tr>
							<td align="left" width="50%" class="padLeftCom"><?php echo $this->_tpl_vars['bom1']['material_name']; ?>
<?php if ($this->_tpl_vars['bom1']['backlabel']): ?>&nbsp;<a target="_blank" href="../uploads/files/back_label/<?php echo $this->_tpl_vars['bom1']['backlabel'][0]['pdf_path']; ?>
">(<?php echo $this->_tpl_vars['bom1']['backlabel'][0]['revision_no']; ?>
)</a><?php endif; ?></td>
							<td width="20%"><?php echo ((is_array($_tmp=$this->_tpl_vars['bom1']['id'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>
							<td align="left" width="30%" class="padLeftCom"><?php echo $this->_tpl_vars['bom1']['qty']; ?>
 <?php echo $this->_tpl_vars['bom1']['name']; ?>
</td>
						</tr>
					<?php endif; ?>
				<?php endforeach; endif; unset($_from); ?>
				<?php else: ?>
				<tr>
					<td height="27" colspan="3" align="center">This item has no Raw material information</td>
				</tr>
			<?php endif; ?>
			<tr>
				<td width="70%" colspan="3" align="left" class="padLeftCom"><?php $this->assign('matindex', 1); ?></td>
			</tr>
			<tr>
				<td align="left" width="70%" colspan="3"><table id="tab10" width="100%">
					<tr bgcolor="#d2d6dc">
						<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Packaging Material </strong></td>
						<td width="20%"><strong>Material Id</strong></td>
						<td width="30%" align="left" class="padLeftCom"><strong>Quantity</strong></td>	
					</tr>
					<?php $this->assign('prev_id', 0); ?>
					<?php $this->assign('prev_id_count', 1); ?>
					<?php if ($this->_tpl_vars['packed_bom']): ?>
						<?php $_from = $this->_tpl_vars['packed_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['packed_bom1']):
?>
							<?php if ($this->_tpl_vars['prev_id'] != $this->_tpl_vars['packed_bom1']['packed_bom_id']): ?>
								<tr>
									<td colspan="3" align="left" class="padLeftCom"><u>Package BOM <?php echo $this->_tpl_vars['prev_id_count']; ?>
</u></td>
								</tr>
								<?php $this->assign('prev_id', $this->_tpl_vars['packed_bom1']['packed_bom_id']); ?>
								<?php $this->assign('prev_id_count', $this->_tpl_vars['prev_id_count']+1); ?>
							<?php endif; ?>
							<tr>
								<td align="left" width="60%" class="padLeftCom"><?php echo $this->_tpl_vars['packed_bom1']['material_name']; ?>
<?php if ($this->_tpl_vars['packed_bom1']['backlabel']): ?>&nbsp;<a target="_blank" href="../uploads/files/back_label/<?php echo $this->_tpl_vars['packed_bom1']['backlabel'][0]['pdf_path']; ?>
">(<?php echo $this->_tpl_vars['packed_bom1']['backlabel'][0]['revision_no']; ?>
)</a><?php endif; ?></td>
								<td><?php echo ((is_array($_tmp=$this->_tpl_vars['packed_bom1']['id'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>
								<td align="left" width="20%" class="padLeftCom"><?php echo $this->_tpl_vars['packed_bom1']['qty']; ?>
  <?php echo $this->_tpl_vars['packed_bom1']['name']; ?>
</td>
							</tr>
							<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
						<?php endforeach; endif; unset($_from); ?>
					<?php else: ?>
						<tr>
							<td height="27" colspan="3" align="center">This item has no packaging material information</td>
						</tr>
			
					<?php endif; ?>
				</table></td>
			</tr>
			<tr>
				<td align="left" width="70%" colspan="3"><table id="tab10" width="100%">
					<tr bgcolor="#d2d6dc">
						<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Label Material </strong></td>
						<td width="20%"><strong>Material Id</strong></td>
						<td width="30%" align="left" class="padLeftCom"><strong>Quantity</strong></td>	
					</tr>
					<?php $this->assign('prev_id', 0); ?>
					<?php $this->assign('prev_id_count', 1); ?>
					<?php if ($this->_tpl_vars['label_bom']): ?>
						<?php $_from = $this->_tpl_vars['label_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['label_bom']):
?>
							<tr>
								<td align="left" width="60%" class="padLeftCom"><?php echo $this->_tpl_vars['label_bom']['material_name']; ?>
<?php if ($this->_tpl_vars['label_bom']['backlabel']): ?>&nbsp;<a target="_blank" href="../uploads/files/back_label/<?php echo $this->_tpl_vars['label_bom']['backlabel'][0]['pdf_path']; ?>
">(<?php echo $this->_tpl_vars['label_bom']['backlabel'][0]['revision_no']; ?>
)</a><?php endif; ?></td>
								<td><?php echo ((is_array($_tmp=$this->_tpl_vars['label_bom']['id'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>
								<td align="left" width="20%" class="padLeftCom"><?php echo $this->_tpl_vars['label_bom']['qty']; ?>
  <?php echo $this->_tpl_vars['label_bom']['name']; ?>
</td>
							</tr>
							<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
						<?php endforeach; endif; unset($_from); ?>
					<?php else: ?>
						<tr>
							<td height="27" colspan="3" align="center">This item has no labeling material information</td>
						</tr>
					<?php endif; ?>
				</table></td>
			</tr>
		</table></td>
	</tr>
</table>

<table width="98%" cellpadding="0" cellspacing="2"  id="tab1" style="margin:20px 0 0 10px;">
	<tr>
		<td align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 0;"></td>
		<td width="80%" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>Step</strong></td>
		<td width="9%"  colspan="2"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>S.Value</strong></td>
		<td width="7%"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;"></td>
	</tr>
	<?php $this->assign('sub_label', 0); ?>
	<?php $this->assign('letter_count', 0); ?>
	<?php if ($this->_tpl_vars['test_result']): ?>
		<?php $this->assign('count', 1); ?>
		<?php $_from = $this->_tpl_vars['test_result']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item_test']):
?>
		<tr id="<?php echo $this->_tpl_vars['count']; ?>
" <?php if ($this->_tpl_vars['count'] == 1): ?><?php endif; ?>>
			<?php if ($this->_tpl_vars['item_test']['parent_id'] > 0): ?>
				<?php if ($this->_tpl_vars['sub_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
					<?php $this->assign('serial', 'b'); ?>
				<?php else: ?>
					<?php if ($this->_tpl_vars['pat_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
						<?php $this->assign('sub_id', $this->_tpl_vars['item_test']['id']); ?>
							<?php if ($this->_tpl_vars['prev_letter']): ?>
								<?php $this->assign('serial', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
								<?php $this->assign('space', "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"); ?>
								<?php $this->assign('prev_letter', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
							<?php else: ?>
								<?php $this->assign('serial', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
								<?php $this->assign('prev_letter', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
								<?php $this->assign('space', "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"); ?>
							<?php endif; ?>
							<?php $this->assign('letter_count', $this->_tpl_vars['letter_count']+1); ?>

					<?php endif; ?>
				<?php endif; ?>
			<?php else: ?>
				<?php $this->assign('pat_id', $this->_tpl_vars['item_test']['id']); ?>
				<?php if ($this->_tpl_vars['past_pat_sel']): ?>
					<?php $this->assign('serial', $this->_tpl_vars['past_pat_sel']); ?>
					<?php $this->assign('past_pat_sel', $this->_tpl_vars['past_pat_sel']+1); ?>
					<?php $this->assign('letter_count', 0); ?>
					<?php $this->assign('prev_letter', ""); ?>
					<?php $this->assign('space', ""); ?>
				<?php else: ?>
					<?php $this->assign('serial', $this->_tpl_vars['count']); ?>
					<?php $this->assign('past_pat_sel', $this->_tpl_vars['count']+1); ?>
					<?php $this->assign('letter_count', 0); ?>
					<?php $this->assign('prev_letter', ""); ?>
					<?php $this->assign('space', ""); ?>
				<?php endif; ?>

			<?php endif; ?>
			<td style="padding:5px;" valign="top"><?php echo $this->_tpl_vars['space']; ?>
<?php echo $this->_tpl_vars['serial']; ?>
</td>
			<td style="padding:5px;" width="76%" valign="top" class="" align="left">
			<?php if ($this->_tpl_vars['item_test']['parent_id'] > 0): ?>
				<?php if ($this->_tpl_vars['sub_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<?php $this->assign('sub_label', 2); ?>
				<?php else: ?>
					<?php if ($this->_tpl_vars['pat_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
						<?php $this->assign('sub_id', $this->_tpl_vars['item_test']['id']); ?>
						<?php $this->assign('sub_label', 1); ?>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<?php endif; ?>
				<?php endif; ?>
			<?php else: ?>
				<?php $this->assign('pat_id', $this->_tpl_vars['item_test']['id']); ?>
				<?php $this->assign('sub_label', 0); ?>
			<?php endif; ?>
			<?php echo $this->_tpl_vars['item_test']['question']; ?>
</td>
			<td style="padding:5px;"  valign="top" align="center"><?php echo $this->_tpl_vars['item_test']['s_value']; ?>
</td>
			<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue<?php echo $this->_tpl_vars['count']; ?>
" id="txtAvalue<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['item_test']['a_value']; ?>
"></td>
			<td style="padding:5px;" align="center"><input type="hidden" name="txtPat<?php echo $this->_tpl_vars['count']; ?>
" id="txtPat<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['sub_label']; ?>
" ></td>
		</tr>
		<?php $this->assign('sub_label', $this->_tpl_vars['item_test']['parent_id']); ?>
		<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
		<?php endforeach; endif; unset($_from); ?>
	<?php else: ?>
		<tr id="1" onclick="checkRow();">
			<td style="padding:5px;" valign="top">1</td>
			<td style="padding:5px;" width="76%" valign="top" class="" align="left"><input type="text" name="txtQuestion1" id="txtQuestion1" value="" class="textarea_text" size="70"  /></td>
			<td style="padding:5px;"  valign="top" align="center">   <input type="text" name="txtSvalue1" id="txtSvalue1" class="textarea_text" value="">  </td>
			<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue1" id="txtAvalue1" value=""></td>
			<td style="padding:5px;" align="center"><input type="hidden" name="txtPat1" id="txtPat1" value="0" ></td>
		</tr>
	<?php endif; ?>
</table>
<table width="98%" border="0" cellspacing="0" cellpadding="0" style="margin-left:10px;">
	<tr>
		<td align="left" valign="top" style="padding-left:26px;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array('mode' => 'print')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
	</tr>
	<tr>
		<td align="left" valign="top" style="padding:6px 0 6px 19px;">&nbsp;</td>
	</tr>
</table>
<script language="JavaScript">
	window.print();
</script>