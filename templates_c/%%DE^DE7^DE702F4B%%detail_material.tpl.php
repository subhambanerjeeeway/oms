<?php /* Smarty version 2.6.18, created on 2016-06-07 11:40:57
         compiled from material/detail_material.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count_characters', 'material/detail_material.tpl', 199, false),array('modifier', 'cat', 'material/detail_material.tpl', 202, false),array('modifier', 'escape', 'material/detail_material.tpl', 212, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script type="text/javascript">
 	
	var tableid=new Array();

	tableid[2]="tab_ref";
	
	var cols=new Array();
	
	cols[2]=new Array();
	cols[2][0]='ref_row_id';
	cols[2][1]='text_box';
	cols[2][2]='mat_ref';
	cols[2][3]='insert';
	cols[2][4]='delete_second';
	
						
 	var type=new Array();
	
	type[2]=new Array();
	type[2][0]='hidden';
	type[2][1]='text';
	type[2][2]='dropdown';
	type[2][3]='image_action_insert';
	type[2][4]='image_action_delete';
	
	var extra=new Array();
	extra[2]=new Array();
	
	function checkVar(i,c1,tableindex)
	{
       		if(tableindex==2)
		{
			switch(i)
			{
			case 2:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['reference'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			}	
		}	
		
	}

	<?php echo '
	function submit_form()
	{
		if(document.getElementById("1").value=="" || document.getElementById("1").value==0)
		{
			alert("Material name should not be blank.");
			document.getElementById("1").focus();
			return false;
		}
		if(document.getElementById("3").value=="" || document.getElementById("3").value==0)
		{
			alert("Material have to select a category.");
			document.getElementById("3").focus();
			return false;
		}
		
		obj=document.getElementById(\'tab_ref\');
		
		for(i=1;i<obj.rows.length;i++)
		{
			if(document.getElementById("text_box"+i))
			{
				if(document.getElementById("text_box"+i).value!="" && document.getElementById("text_box"+i).value!=0)
				{
					if(document.getElementById("mat_ref"+i).value=="" || document.getElementById("mat_ref"+i).value==0)
					{
						alert("Please enter CTFA name");
						document.getElementById("mat_ref"+i).focus();
						return false;
						exit;
					}
				}
			}
			if(document.getElementById("mat_ref"+i))
			{
				if(document.getElementById("mat_ref"+i).value!="" && document.getElementById("mat_ref"+i).value!=0)
				{
					
					if(document.getElementById("text_box"+i).value=="" || document.getElementById("text_box"+i).value==0)
					{
						alert("Please enter reference name");
						document.getElementById("text_box"+i).focus();
						return false;
						exit;
					}
				}
			}
		}
		document.frmMaterial.mode.value="update";
		document.frmMaterial.is_saved.value="1";
		document.frmMaterial.submit();
	}
	function delete_function()
	{
		var conf=confirm("Are you sure you want to delete this material?");
		if(conf==true)
		{
			document.frmMaterial.mode.value="delete";
			document.frmMaterial.is_saved.value="1";
			document.frmMaterial.submit();
		}
		else
		{
			return false;
		}
	}
	function new_po()
	{
		window.location.href="new_material.php";
	}
	function checkPDFUpload()
	{
		if(document.getElementById("pdf_path").value=="")
		{
			alert("Plese upload a PDF file.");
			document.getElementById("pdf_path").focus();
			return false;
		}
		if(document.getElementById("descr").value=="")
		{
			alert("Plese enter the description.");
			document.getElementById("descr").focus();
			return false;
		}
		if(document.getElementById("revision_no").value=="")
		{
			alert("Plese enter the revision no.");
			document.getElementById("revision_no").focus();
			return false;
		}
		document.frmMaterial.mode.value="upload_pdf";
		document.frmMaterial.submit();
		return true;
	}
	function active_pdf()
	{
		document.frmMaterial.mode.value="active_pdf_label";
		document.frmMaterial.submit();
	}
	function waitAndShowLoadingImage(mode,loading_id,delete_id)
	{
		if(mode=="deletePdf")
		{
			var conf=confirm("Are you sure you want to delete this back label?");
			if(conf==true)
			{
				document.getElementById(loading_id).innerHTML="<image src=\'../templates/images/ajax_loader_batch.gif\' border=\'0\'><br><font color=\'red\'><b>Please Wait</b></font>";
				setTimeout("deletePdf("+delete_id+")", 1000);
			}
		}
	}
	function deletePdf(delete_id)
	{
		var mat_id=document.getElementById("mat_id").value;
		sendRequestNew("../ajax/detail_material.php","delete_id="+delete_id+"&mat_id="+mat_id+"&action_type=delete_backlabel","POST",getDeletePdfResponse);
	}
	function getDeletePdfResponse()
	{
		var data=null;
		if (req.readyState==4)
		{
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			document.getElementById("backLabelId").innerHTML=xmlArray[0];
		}
	}
 	'; ?>

</script>

<table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	<tr>
		<td align="center" valign="middle" width="33%" style="margin-left:0;">
		<input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_po();" class="buttons" /></td>
	</tr>
</table>
<div style="clear:both;"></div>
<div style="margin:20px 0 0 0; width:100%"><?php ob_start(); ?></div>
<form name="frmMaterial" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="1" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="is_saved" id="is_saved" value="0">
<input type="hidden" name="mat_id" id="mat_id" value="<?php echo $_REQUEST['mat_id']; ?>
">
<table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
	<tr>
		<td colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td width="70%" colspan="3" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="3" align="center">
			<tr>
				<td width="20%"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Material ID</span></div></td>
				<td width="1%">:</td>
				<td width="73%"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<?php $this->assign('count_digit', ((is_array($_tmp=$this->_tpl_vars['cat_id']['mmid'])) ? $this->_run_mod_handler('count_characters', true, $_tmp) : smarty_modifier_count_characters($_tmp))); ?>
				<?php $this->assign('cont', 0); ?>
				<?php unset($this->_sections['foo']);
$this->_sections['foo']['name'] = 'foo';
$this->_sections['foo']['start'] = (int)$this->_tpl_vars['count_digit'];
$this->_sections['foo']['loop'] = is_array($_loop=4) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['foo']['show'] = true;
$this->_sections['foo']['max'] = $this->_sections['foo']['loop'];
$this->_sections['foo']['step'] = 1;
if ($this->_sections['foo']['start'] < 0)
    $this->_sections['foo']['start'] = max($this->_sections['foo']['step'] > 0 ? 0 : -1, $this->_sections['foo']['loop'] + $this->_sections['foo']['start']);
else
    $this->_sections['foo']['start'] = min($this->_sections['foo']['start'], $this->_sections['foo']['step'] > 0 ? $this->_sections['foo']['loop'] : $this->_sections['foo']['loop']-1);
if ($this->_sections['foo']['show']) {
    $this->_sections['foo']['total'] = min(ceil(($this->_sections['foo']['step'] > 0 ? $this->_sections['foo']['loop'] - $this->_sections['foo']['start'] : $this->_sections['foo']['start']+1)/abs($this->_sections['foo']['step'])), $this->_sections['foo']['max']);
    if ($this->_sections['foo']['total'] == 0)
        $this->_sections['foo']['show'] = false;
} else
    $this->_sections['foo']['total'] = 0;
if ($this->_sections['foo']['show']):

            for ($this->_sections['foo']['index'] = $this->_sections['foo']['start'], $this->_sections['foo']['iteration'] = 1;
                 $this->_sections['foo']['iteration'] <= $this->_sections['foo']['total'];
                 $this->_sections['foo']['index'] += $this->_sections['foo']['step'], $this->_sections['foo']['iteration']++):
$this->_sections['foo']['rownum'] = $this->_sections['foo']['iteration'];
$this->_sections['foo']['index_prev'] = $this->_sections['foo']['index'] - $this->_sections['foo']['step'];
$this->_sections['foo']['index_next'] = $this->_sections['foo']['index'] + $this->_sections['foo']['step'];
$this->_sections['foo']['first']      = ($this->_sections['foo']['iteration'] == 1);
$this->_sections['foo']['last']       = ($this->_sections['foo']['iteration'] == $this->_sections['foo']['total']);
?>
					<?php $this->assign('cont', ((is_array($_tmp=$this->_tpl_vars['cont'])) ? $this->_run_mod_handler('cat', true, $_tmp, '0') : smarty_modifier_cat($_tmp, '0'))); ?>
				<?php endfor; endif; ?>
				<?php echo $this->_tpl_vars['cont']; ?>
<?php echo $this->_tpl_vars['cat_id']['mmid']; ?>

				</span></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="20%" nowrap="true"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Name(Including grade if any)</span></div></td>
				<td width="1%">:</td>
				<td width="73%" colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<input name="1" id="1" type="text" class="textarea_text" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['cat_id']['material_name'])) ? $this->_run_mod_handler('escape', true, $_tmp) : smarty_modifier_escape($_tmp)); ?>
"  size="51" />
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Description </span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<textarea name="2" id="2" cols="50" rows="3" class="textbox_text"><?php echo $this->_tpl_vars['cat_id']['descr']; ?>
</textarea>
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Strength</span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px"><input name="matStrength" id="matStrength" AUTOCOMPLETE=OFF type="text" class="textarea_text" value="<?php echo $this->_tpl_vars['cat_id']['mat_strength']; ?>
"  />&nbsp;<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','name' => 'strength_unit','index' => $this->_tpl_vars['cat_id']['strength_unit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Category</span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
			
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category.tpl", 'smarty_include_vars' => array('name' => '3','id' => '3','class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'index' => $this->_tpl_vars['cat_id']['mcmid'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Purchase Unit Type</span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
			
				<select name="material_unit">
				<?php $_from = $this->_tpl_vars['units_types']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['unit_type']):
?>
					<option value="<?php echo $this->_tpl_vars['unit_type']['unitType']; ?>
" <?php if ($this->_tpl_vars['cat_id']['material_unit'] == $this->_tpl_vars['unit_type']['unitType']): ?>selected <?php endif; ?>><?php echo $this->_tpl_vars['unit_type']['unitType']; ?>
</option>
				<?php endforeach; endif; unset($_from); ?> 
				</select>
				</span></td>
			</tr>
			<input type="hidden" name="ctfa" id="ctfa" value="" AUTOCOMPLETE=OFF />
			<tr>
				<td valign="middle"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">References</span></div></td>
				<td>:</td>
				<td align="left" colspan="2"><table width="60%" id="tab_ref" bgcolor="#CCCCCC">
					<?php $this->assign('count', 1); ?>
					<tr>
						<td colspan="5"></td>
					</tr>
					<?php $_from = $this->_tpl_vars['mat_ref']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mat_ref1']):
?>
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="hidden" name="ref_row_id<?php echo $this->_tpl_vars['count']; ?>
" id="ref_row_id<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['mat_ref1']['mrid']; ?>
" /></td>
							<td align="left"><input type="text" id="text_box<?php echo $this->_tpl_vars['count']; ?>
" name="text_box<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['mat_ref1']['text']; ?>
"></td>
							<td align="left">
							<?php if ($this->_tpl_vars['mat_ref']): ?>
								<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['reference'],'field' => 'name','name' => "mat_ref".($this->_tpl_vars['count']),'index' => $this->_tpl_vars['mat_ref1']['rmd'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
							<?php else: ?>
								<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['reference'],'field' => 'name','name' => "mat_ref".($this->_tpl_vars['count']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							<?php endif; ?>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,2)" title="Delete This Row" /></td>
							
						</tr>
						<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
					<?php endforeach; endif; unset($_from); ?>
				</table></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td nowrap="true"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Service Charge</span></div></td>
				<td>:</td>
				<td><input type="checkbox" name="is_service_charges" name="is_service_charges" <?php if ($this->_tpl_vars['cat_id']['is_service_charges'] == 'Y'): ?>checked<?php endif; ?> value="Y"></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td valign="middle">&nbsp;</td>
				<td>&nbsp;</td>
				<td align="left" colspan="2"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			</tr>
			<tr>
				<td valign="middle">&nbsp;</td>
				<td>&nbsp;</td>
				<td align="left" colspan="2"><table border="0" cellspacing="0" cellpadding="4">
					<tr>
						<td><input type="button" name="btnBack" value="  BACK  " onClick="javascript: location.href='material.php<?php if ($_SESSION['mode_search'] == 'search'): ?>?mode=search<?php endif; ?>'" /></td>
						<td><input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: submit_form();" /></td>
						<td><?php if ($_SESSION['delete_record'] == '1'): ?><input type="button" name="btnDelete" value="  DELETE  " onClick="javascript: delete_function();" /><?php endif; ?></td>
					</tr>
				</table>
				      <?php if ($this->_tpl_vars['err'] != ''): ?>
					    <br><span style="color:#ff0000;" colspan="3"><?php echo $this->_tpl_vars['err']; ?>
</span>
				      <?php endif; ?>
				</td>
			</tr>
		</table></td>
		<td valign="top"><table border="0" width="100%" cellpadding="3" cellspacing="3">
			<tr bgcolor="#CCCCCC">
				<td nowrap="true"><b>Item Name</b></td> 
				<td nowrap="true"><b>Item code</b></td>
				<td nowrap="true"><b>Item Size</b></td>
			</tr>
			<?php if ($this->_tpl_vars['item_cos_materiial']): ?>
			<?php $_from = $this->_tpl_vars['item_cos_materiial']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['icm']):
?>
				<tr>
					<td><?php echo $this->_tpl_vars['icm']['item']; ?>
</td> 
					<td><?php echo $this->_tpl_vars['icm']['item_number']; ?>
</td> 
					<td><?php echo $this->_tpl_vars['icm']['item_size']; ?>

					<?php $_from = $this->_tpl_vars['units']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item_unit']):
?>
						<?php if ($this->_tpl_vars['item_unit']['id'] == $this->_tpl_vars['icm']['item_unit_id']): ?>
							<?php echo $this->_tpl_vars['item_unit']['name']; ?>

						<?php endif; ?>
					<?php endforeach; endif; unset($_from); ?>
					</td>
				</tr>
			<?php endforeach; endif; unset($_from); ?>
			<?php else: ?>
				<tr>
					<td colspan="3">No item assigned</td>
				</tr>
			<?php endif; ?>
		</table></td>
	</tr>
	<tr>
		<td colspan="3">&nbsp;</td>
	</tr>
</table>
<br>
<table  width="98%" border="0" cellspacing="3" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
	<!------------------------   BACK LABEL SECTION  --------------------->
	<tr>
		<td valign="middle"><table cellspacing="3" cellpadding="3" border="0">  
			<tr>
				<td><table align="left" cellspacing="3" cellpadding="3" border="0">
					<tr>
						<td>Upload File* :</td>
						<td align="left"><input name="pdf_path" id="pdf_path" type="file"><br />(*Upload PDF,JPG,JPEG,GIF File)
					</tr>
					<tr>
						<td>Description* :</td>
						<td align="left"><input type="text" name="descr" id="descr" value=""  />
					</tr>
					<tr>
						<td>Revision Number* :</td>
						<td align="left"><input type="text" name="revision_no" id="revision_no" value="" />
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td><input name="btnBackedit" type="button" value="Save Back Label" onclick="javascript: return checkPDFUpload();"></td>
					</tr>
				</table></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td id="backLabelId" align="center"><table cellpadding="3" cellspacing="3" border="0" class="bodLogin">
				<tr bgcolor="#CCCCCC">
					<td align="center"><strong>Activated</strong></td>
					<td  align="center"><strong>Uploaded Files</strong></td>
					<td  align="center"><strong>Uploaded On</strong></td>
					<td  align="center"><strong>Description</strong></td>
					<td  align="center"><strong>Revision Number</strong></td>
					<td  align="center"><strong>Uploaded By</strong></td>
					<td  align="center"><strong>Delete</strong></td>
				</tr>
				<?php if ($this->_tpl_vars['all_id_label']): ?>
				<?php $_from = $this->_tpl_vars['all_id_label']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['pricing'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['pricing']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['result_label']):
        $this->_foreach['pricing']['iteration']++;
?>
				<tr>
					<td align="center"><input type="radio" name="label_id" id="label_id" <?php if ($this->_tpl_vars['result_label']['status'] == 1): ?> checked="checked" <?php endif; ?>value="<?php echo $this->_tpl_vars['result_label']['id']; ?>
" onclick="javascript: active_pdf()" /></td>
					<td align="center"><?php if ($this->_tpl_vars['result_label']['pdf_path'] != ""): ?><a href="../uploads/files/back_label/<?php echo $this->_tpl_vars['result_label']['pdf_path']; ?>
" >download</a><?php endif; ?></td>
					<td align="center"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['result_label']['date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['descr']; ?>
</td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['revision_no']; ?>
</td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['modified_by']; ?>
</td>
					<td align="center">
						<?php if ($this->_tpl_vars['result_label']['status'] == 0): ?>
						<a href="javascript: waitAndShowLoadingImage('deletePdf','backLabelId','<?php echo $this->_tpl_vars['result_label']['id']; ?>
')">
							<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/delete.jpeg" border="0">
						</a>
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; endif; unset($_from); ?>
				<?php else: ?>
				<tr>
					<td colspan="7" align="center">No Record found</td>
				</tr>
				<?php endif; ?>
				</table></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table></td>
	</tr>
	<!------------------------   BACK LABEL SECTION  --------------------->
</table>
</form>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

