{include file="js/calendar_js.tpl"}
{include file="js/insertRow_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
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
	{ldelim}
       		if(tableindex==2)
		{ldelim}
			switch(i)
			{ldelim}
			case 2:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$reference return="yes"}
				break;
			{rdelim}	
		{rdelim}	
		
	{rdelim}

	{literal}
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
		
		obj=document.getElementById('tab_ref');
		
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
				document.getElementById(loading_id).innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'><br><font color='red'><b>Please Wait</b></font>";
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
 	{/literal}
</script>

<table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	<tr>
		<td align="center" valign="middle" width="33%" style="margin-left:0;">
		<input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_po();" class="buttons" /></td>
	</tr>
</table>
<div style="clear:both;"></div>
<div style="margin:20px 0 0 0; width:100%">{capture name=vendor}</div>
<form name="frmMaterial" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="1" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="is_saved" id="is_saved" value="0">
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}">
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
				{assign var=count_digit value=$cat_id.mmid|count_characters}
				{assign var=cont value=0}
				{section name=foo start=$count_digit loop=4}
					{assign var=cont value=$cont|cat:'0'}
				{/section}
				{$cont}{$cat_id.mmid}
				</span></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="20%" nowrap="true"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Name(Including grade if any)</span></div></td>
				<td width="1%">:</td>
				<td width="73%" colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<input name="1" id="1" type="text" class="textarea_text" value="{$cat_id.material_name|escape}"  size="51" />
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Description </span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
				<textarea name="2" id="2" cols="50" rows="3" class="textbox_text">{$cat_id.descr}</textarea>
				</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Strength</span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px"><input name="matStrength" id="matStrength" AUTOCOMPLETE=OFF type="text" class="textarea_text" value="{$cat_id.mat_strength}"  />&nbsp;{include file="dropdown_unit.tpl" var=$units  field="name" name="strength_unit" index=$cat_id.strength_unit}</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Category</span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
			
				{include file=dropdown_category.tpl name="3" id="3" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category index=$cat_id.mcmid}</span></td>
			</tr>
			<tr>
				<td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Purchase Unit Type</span></div></td>
				<td>:</td>
				<td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
			
				<select name="material_unit">
				{foreach from=$units_types item=unit_type}
					<option value="{$unit_type.unitType}" {if $cat_id.material_unit eq $unit_type.unitType}selected {/if}>{$unit_type.unitType}</option>
				{/foreach} 
				</select>
				</span></td>
			</tr>
			<input type="hidden" name="ctfa" id="ctfa" value="" AUTOCOMPLETE=OFF />
			<tr>
				<td valign="middle"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">References</span></div></td>
				<td>:</td>
				<td align="left" colspan="2"><table width="60%" id="tab_ref" bgcolor="#CCCCCC">
					{assign var=count value=1}
					<tr>
						<td colspan="5"></td>
					</tr>
					{foreach from=$mat_ref item=mat_ref1}
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="hidden" name="ref_row_id{$count}" id="ref_row_id{$count}" value="{$mat_ref1.mrid}" /></td>
							<td align="left"><input type="text" id="text_box{$count}" name="text_box{$count}" value="{$mat_ref1.text}"></td>
							<td align="left">
							{if $mat_ref}
								{include file="dropdown.tpl" var=$reference field="name" name="mat_ref$count" index=$mat_ref1.rmd}</td>
							{else}
								{include file="dropdown.tpl" var=$reference field="name" name="mat_ref$count"}
							{/if}
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
							
						</tr>
						{assign var=count value=$count+1}
					{/foreach}
				</table></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td nowrap="true"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Service Charge</span></div></td>
				<td>:</td>
				<td><input type="checkbox" name="is_service_charges" name="is_service_charges" {if $cat_id.is_service_charges eq 'Y'}checked{/if} value="Y"></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td valign="middle">&nbsp;</td>
				<td>&nbsp;</td>
				<td align="left" colspan="2">{include file="general/general_notes.tpl"}</td>
			</tr>
			<tr>
				<td valign="middle">&nbsp;</td>
				<td>&nbsp;</td>
				<td align="left" colspan="2"><table border="0" cellspacing="0" cellpadding="4">
					<tr>
						<td><input type="button" name="btnBack" value="  BACK  " onClick="javascript: location.href='material.php{if $smarty.session.mode_search eq 'search'}?mode=search{/if}'" /></td>
						<td><input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: submit_form();" /></td>
						<td>{if $smarty.session.delete_record eq "1"}<input type="button" name="btnDelete" value="  DELETE  " onClick="javascript: delete_function();" />{/if}</td>
					</tr>
				</table>
				      {if $err neq ''}
					    <br><span style="color:#ff0000;" colspan="3">{$err}</span>
				      {/if}
				</td>
			</tr>
		</table></td>
		<td valign="top"><table border="0" width="100%" cellpadding="3" cellspacing="3">
			<tr bgcolor="#CCCCCC">
				<td nowrap="true"><b>Item Name</b></td> 
				<td nowrap="true"><b>Item code</b></td>
				<td nowrap="true"><b>Item Size</b></td>
			</tr>
			{if $item_cos_materiial}
			{foreach from=$item_cos_materiial item=icm}
				<tr>
					<td>{$icm.item}</td> 
					<td>{$icm.item_number}</td> 
					<td>{$icm.item_size}
					{foreach from=$units item=item_unit}
						{if $item_unit.id eq $icm.item_unit_id}
							{$item_unit.name}
						{/if}
					{/foreach}
					</td>
				</tr>
			{/foreach}
			{else}
				<tr>
					<td colspan="3">No item assigned</td>
				</tr>
			{/if}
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
				{if $all_id_label}
				{foreach from=$all_id_label item=result_label name="pricing"}
				<tr>
					<td align="center"><input type="radio" name="label_id" id="label_id" {if $result_label.status eq 1} checked="checked" {/if}value="{$result_label.id}" onclick="javascript: active_pdf()" /></td>
					<td align="center">{if $result_label.pdf_path ne ""}<a href="../uploads/files/back_label/{$result_label.pdf_path}" >download</a>{/if}</td>
					<td align="center">{include file="date.tpl" date=$result_label.date}</td>
					<td align="center">{$result_label.descr}</td>
					<td align="center">{$result_label.revision_no}</td>
					<td align="center">{$result_label.modified_by}</td>
					<td align="center">
						{if $result_label.status eq 0}
						<a href="javascript: waitAndShowLoadingImage('deletePdf','backLabelId','{$result_label.id}')">
							<img src="{$smarty.config.image_path}/delete.jpeg" border="0">
						</a>
						{/if}
					</td>
				</tr>
				{/foreach}
				{else}
				<tr>
					<td colspan="7" align="center">No Record found</td>
				</tr>
				{/if}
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
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}


