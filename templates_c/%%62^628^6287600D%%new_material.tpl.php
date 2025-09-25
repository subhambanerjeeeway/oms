<?php /* Smarty version 2.6.18, created on 2016-06-07 16:10:25
         compiled from material/new_material.tpl */ ?>
<div style="width:100%; margin:20px 0 0 0"><?php ob_start(); ?></div>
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

<!--   PLEASE DONT CHANGE THIS JAVASCRIPT  -->
 <script type="text/javascript">
 	
	var tableid=new Array();
	tableid[2]="tab_ref";
	
	var cols=new Array();
	
	cols[2]=new Array();
	cols[2][0]='text_box';
	cols[2][1]='mat_ref';
	cols[2][2]='insert';
	cols[2][3]='delete_second';
	
				
 	var type=new Array();
	
	type[2]=new Array();
	type[2][0]='text';
	type[2][1]='dropdown';
	type[2][2]='image_action_insert';
	type[2][3]='image_action_delete';
	
	var extra=new Array();
	
	extra[2]=new Array();
	extra[2][0]="class='txtboxs'";
	
	
	
	 function checkVar(i,c1,tableindex)
	 {
		if(tableindex==2)
		{
			switch(i)
			{
				case 1:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['mat_ref'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			}
		}
	}
		
/***************************   FOR SECONG ROW ONLY ***********************/

/*****************************  END OF ***************************/
</script>	

<?php echo '
<script language="javascript">
 function submit_form()
 {
	if(document.getElementById("txtName").value.search(/\\S/)==-1)
	{
		alert("Please enter material name.");
		document.getElementById("txtName").focus();
		return false;
	}
	if(document.getElementById("selPatcat").value==0)
	{
		alert("Please select material category.");
		document.getElementById("selPatcat").focus();
		return false;
	}

	obj=document.getElementById(\'tab_ref\');
	for(i=1;i<obj.rows.length;i++)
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
	document.frmMaterial.mode.value="add";
	document.frmMaterial.is_saved.value="1";
    	document.frmMaterial.submit();
 }
</script>
'; ?>

<div style="width:100%; padding:0 0 10px 0;">
	<form name="frmMaterial" action="#" method="post" enctype="multipart/form-data">
	<input type="hidden" name="mode" value=" " />
	<input type="hidden"  name="rowsel" id="rowsel" value="" />
	<input type="hidden"  name="maxrow" id="maxrow" value="" />
	<input type="hidden" name="is_saved" id="is_saved" value="0">
		<table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Name(Including grade if any): </span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<input type="text"  class="txtboxs" name="txtName" id="txtName" AUTOCOMPLETE=OFF />
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Description: </span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<input type="text"  class="txtboxs"name="txtDescr" AUTOCOMPLETE=OFF />
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Strength:</span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px"><input name="matStrength" id="matStrength" type="text"  class="txtboxs" value=""  />  &nbsp; <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','name' => 'strength_unit')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Category:</span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category.tpl", 'smarty_include_vars' => array('name' => 'selPatcat','id' => 'selPatcat','class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Purchase Unit Type:</span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<select name="material_unit">
				<?php $_from = $this->_tpl_vars['units_types']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['unit_type']):
?>
					<option value="<?php echo $this->_tpl_vars['unit_type']['unitType']; ?>
"><?php echo $this->_tpl_vars['unit_type']['unitType']; ?>
</option>
				<?php endforeach; endif; unset($_from); ?> 
				</select>
				</span></td>
			</tr>
			<input type="hidden" name="ctfa" id="ctfa" value="" AUTOCOMPLETE=OFF /> 
			<tr>
				<td valign="middle"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Reference Name:</span></div></td>
			
				<td align="left">
					<table width="30%" id="tab_ref" bgcolor="#CCCCCC">
						<tr>
							<td colspan="4">&nbsp;</td>
						</tr>
						<tr onclick="checkRow(this.rowIndex);">
							<td align="left" valign="middle"><input type="text"  class="txtboxs"id="text_box1" name="text_box1" value=""></td>
							<td align="left" valign="middle"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['mat_ref'],'field' => 'name','name' => 'mat_ref1')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" style="cursor:pointer;" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,2)" style="cursor:pointer;" title="Delete This Row" /></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
			<tr>
				<td nowrap="true" align="right">Service Charge :</td>
				<td><input type="checkbox" name="is_service_charges" name="is_service_charges" value="Y"></td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
			<tr>
				<td valign="middle">&nbsp;</td>
				<td align="left" valign="top"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			</tr>
			<tr>
				<td valign="middle">&nbsp;</td>
				<td align="left" valign="top"><input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: submit_form();" class="buttons" />&nbsp;<input type="button" name="btnBack" value="  BACK  " onclick="javascript: location.href='material.php?page_action=material&color=A4'"  class="buttons" /></td>
			</tr>
			<tr>
				<td colspan="2" valign="middle">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
		</table>		 
		<table width="100%"  align="center">
			<tr>	
				<td align="center">&nbsp;</td>
			</tr>
		</table>
	</form>
</div>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

