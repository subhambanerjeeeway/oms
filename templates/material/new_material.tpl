<div style="width:100%; margin:20px 0 0 0">{capture name=vendor}</div>
{include file="js/calendar_js.tpl"}
{include file="js/insertRow_js.tpl"}
{include file="js/dropdown_search_js.tpl"}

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
	 {ldelim}
		if(tableindex==2)
		{ldelim}
			switch(i)
			{ldelim}
				case 1:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$mat_ref return="yes"}
				break;
			{rdelim}
		{rdelim}
	{rdelim}
		
/***************************   FOR SECONG ROW ONLY ***********************/

/*****************************  END OF ***************************/
</script>	

{literal}
<script language="javascript">
 function submit_form()
 {
	if(document.getElementById("txtName").value.search(/\S/)==-1)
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

	obj=document.getElementById('tab_ref');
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
{/literal}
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
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px"><input name="matStrength" id="matStrength" type="text"  class="txtboxs" value=""  />  &nbsp; {include file="dropdown_unit.tpl" var=$units  field="name" name="strength_unit"}</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Category:</span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
					{include file=dropdown_category.tpl name="selPatcat" id="selPatcat" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category}
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Purchase Unit Type:</span></div></td>
				<td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<select name="material_unit">
				{foreach from=$units_types item=unit_type}
					<option value="{$unit_type.unitType}">{$unit_type.unitType}</option>
				{/foreach} 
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
							<td align="left" valign="middle">{include file="dropdown.tpl" var=$mat_ref field="name" name="mat_ref1"}</td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" style="cursor:pointer;" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td>
							<td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,2)" style="cursor:pointer;" title="Delete This Row" /></td>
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
				<td align="left" valign="top">{include file="general/general_notes.tpl"}</td>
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
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}


