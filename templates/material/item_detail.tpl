{include file="material/item_detail_js.tpl"}
{include file="js/test_insert_js.tpl"}
{include file="js/dropdown_search_js.tpl"}

<script type="text/javascript" src="../ajax/ajax.js"></script> 
<script type="text/javascript">
function onReadyState() 
{ldelim}
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{ldelim}
		var xmlDoc = req.responseText;
		var pos=xmlDoc.indexOf('^');
		var len=xmlDoc.length;
		var content=xmlDoc.substring(0,pos);
		var text=xmlDoc.substring(pos+1,len);
		var pos2=text.indexOf('^');
		var n2=text.substring(0,pos2);
		var topic=text.substring(pos2+1,text.length);
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);

		if(text==1)
		{ldelim}
			if(content==1 && document.getElementById("txtItemnumber").value!=document.getElementById("original").value)
			{ldelim}
				if(document.getElementById("txtItemnumber").value!=document.getElementById("original").value)
				{ldelim}
				
					alert("Item number already exist. Please enter different item number");
					document.getElementById("txtItemnumber").focus();
					return false;
				{rdelim}
			{rdelim}
			else
			{ldelim}
				if(document.getElementById("txtItemnumber").value=="" || document.getElementById("txtItemnumber").value==0)
				{ldelim}
					alert("Please enter item number");
					document.getElementById("txtItemnumber").focus();
					return false;
				{rdelim}
				if(document.getElementById("item").value=="" || document.getElementById("item").value==0)
				{ldelim}
					alert("Please enter item name");
					document.getElementById("item").focus();
					return false;
				{rdelim}
				document.frmItem.submit();
			{rdelim}
		{rdelim}
	{rdelim}
{rdelim}

function edit_save(action)
{ldelim}
   
	if(action=="save")
	{ldelim}
                 var itemNumber=document.getElementById("txtItemnumber").value;
                 var itemSize=document.getElementById("txtItemSize").value;
                 var itemUnit=document.getElementById("itemUnit").options[document.getElementById("itemUnit").selectedIndex].value;
                if(itemNumber == "" || itemSize == "" || itemUnit == "0")
                {ldelim}
                   alert(" There is some porblem with the data you have entered. \n\n 1. Add Item Number. \n\n 2. Add Item Size. \n\n 3. Select Unit type.");
                {rdelim}
                else
                {ldelim}
                sendRequest("../ajax/item_ajax.php","action_type=exist_item&item_id="+document.getElementById("txtItemnumber").value,"POST");
                {rdelim}
                
	{rdelim}

	if(action=="delete")
	{ldelim}
		if(confirm("Are you sure to delete")==true)
		{ldelim}
			document.frmItem.mode.value="delete";
			document.frmItem.submit();
		{rdelim}
	{rdelim}
        
        if(action=="clone")
	{ldelim}
		if(confirm("Are you sure you want to clone this item ?")==true)
		{ldelim}
			document.frmItem.mode.value="clone";
			document.frmItem.submit();
		{rdelim}
	{rdelim}
{rdelim}


function set_same_value(val,test_id)
{ldelim}
	document.getElementById(test_id).value=val;
{rdelim}

function open_win(url_add)
{ldelim}
	window.open(url_add+'&popup=1','welcome','width=600,height=600,menubar=no,status=no, location=no,toolbar=no,scrollbars=yes');
{rdelim}

function get_sub_category()
{ldelim}
    	html="<select name='item_sub_category' id='item_sub_category'>";
    	{if $item_sub_category}
		{foreach from=$item_sub_category item=sub_cat}
			if(document.getElementById("itemCategory").value=={$sub_cat.parent_id})
			{ldelim}
				html=html+"<option value='{$sub_cat.id}'>{$sub_cat.category_name}</option>";
			{rdelim}
		{/foreach}
	{/if}
	html=html+"</select>";
	document.getElementById("item_sub_display").innerHTML=html;
{rdelim}

function get_sub_category_edit(id)
{ldelim}
    	html="<select name='item_sub_category' id='item_sub_category'>";
    	{if $item_sub_category}
		{foreach from=$item_sub_category item=sub_cat}
			if(document.getElementById("itemCategory").value=={$sub_cat.parent_id})
			{ldelim}
			if(id=={$sub_cat.id})
				html=html+"<option value='{$sub_cat.id}' selected>{$sub_cat.category_name}</option>";
			else
				html=html+"<option value='{$sub_cat.id}'>{$sub_cat.category_name}</option>";
			{rdelim}
		{/foreach}
	{/if}
	html=html+"</select>";
	document.getElementById("item_sub_display").innerHTML=html;
{rdelim}

function print_this_page()
{ldelim}
	document.getElementById("mode").value='print';
	document.frmItem.submit();
{rdelim}
</script>
<script type="text/javascript">
    {literal}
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
		document.frmItem.mode.value="upload_pdf";
		document.frmItem.submit();
		return true;
	}
	function active_pdf()
	{
		document.frmItem.mode.value="active_pdf_label";
		document.frmItem.submit();
	}
	function waitAndShowLoadingImage(mode,loading_id,delete_id)
	{
		if(mode=="deletePdf")
		{
			var conf=confirm("Are you sure you want to delete this item document?");
			if(conf==true)
			{
				document.getElementById(loading_id).innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'><br><font color='red'><b>Please Wait</b></font>";
				setTimeout("deletePdf("+delete_id+")", 1000);
			}
		}
	}
	function deletePdf(delete_id)
	{
		var mat_id=document.getElementById("item-id").value;
		sendRequestNew("../ajax/item_detail.php","delete_id="+delete_id+"&mat_id="+mat_id+"&action_type=delete_backlabel","POST",getDeletePdfResponse);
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

<div style="width:100%; margin:20px 0 0 0;">{capture name=item}</div>
<form name="frmItem" action="" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" id="mode" value="{$mode}" />
<input type="hidden" name="row_per_page" value="{$row_per_page}" />
<input type="hidden" name="page" value="{$page}" />
<input type="hidden"  name="rowsel" id="rowsel" value="{if $total_row}{$total_row}{/if}" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="item-id" id="item-id" value="{$smarty.request.id}" />
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:0px 0 0 10px;" class="bodLogin">
		<tr>
			<td colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td align="left" width="50%"><table width="100%">
                        (<span style="color:red;">*</span>) Required fields.<br/><br/>
				<tr>
					<td ><span style="color:red;">*</span>Item #</td>
					<td >:</td>
					<td align="left"><input type="text" name="txtItemnumber" id="txtItemnumber" value="{$item.item_number}"  size="9" class="textarea_text" />
					<input type="hidden" name="original" id="original" value="{$item.item_number}"  /></td>
				</tr>
				<tr>
					<td>Output</td>
					<td>:</td>
					<td>
						{if $item.week_leo_material_id eq '-1'}
							{include file="dropdown_weeks_leo_material.tpl" var=$wlitem field="material_name" name="week_leo_material_id" id="week_leo_material_id" extra="<option value='-1' selected> SKU Item</option>" index=$item.week_leo_material_id}
						{else}
							{include file="dropdown_weeks_leo_material.tpl" var=$wlitem field="material_name" name="week_leo_material_id" id="week_leo_material_id" extra="<option value='-1'> SKU Item</option>" index=$item.week_leo_material_id}	
						{/if} 
					</td>
				</tr>
				<tr>
					<td ><span style="color:red;">*</span>Size</td>
					<td >:</td>
					<td align="left"><input type="text" name="txtItemSize" id="txtItemSize" value="{$item.item_size}" size="20" class="textarea_text" />
					{include file="dropdown_unit.tpl" name="itemUnit" field="name" id="itemUnit" var=$cost_basis_master index=$item.item_unit_id}
					</td>
				</tr>
				<tr>
					<td >Item Name</td>
					<td >:</td>
					<td align="left"><input name="item" id="item"  type="text"  value="{$item.item}" size="50" class="textarea_text" /></td>
				</tr>
				<tr>
					<td >Item Category</td>
					<td >:</td>
					<td align="left">{include file="dropdown.tpl" var=$item_category field="category_name" name="itemCategory" id="itemCategory" extra="onchange='javascript: get_sub_category();'" index=$item.item_category_id}</td>
				</tr>
				<tr>
					<td >Item Sub Category</td>
					<td >:</td>
					<td align="left" id="item_sub_display">{if $item.item_sub_category_id}<script language="javascript">get_sub_category_edit({$item.item_sub_category_id});</script> {/if}</td>
				</tr>
				<tr>
					<td >Package Type</td>
					<td >:</td>
					<td align="left">{include file="dropdown.tpl" var=$package_type field="name" name="txtItempack" id="txtItempack" index=$item.package_type}</td>
				</tr>
				<tr>
					<td>National Brand Equivalent</td>
					<td >:</td>
					<td align="left"><input type="text" name="txtNationalBrand" id="txtNationalBrand" value="{$item.national_brand}" size="20" class="textarea_text" /></td>
				</tr>
				<tr>
					<td >NDC Information</td>
					<td >:</td>
					<td align="left"><input type="text" name="ndc_info" id="ndc_info" AUTOCOMPLETE="OFF" value="{$ndc_info}" maxlength="20" size="20" class="textarea_text" onkeyup="" /></td></td>
				</tr>
				<tr>
					<td >UPC Information</td>
					<td >:</td>
					<td align="left"><!--732363--><input type="text" name="upc_info" id="upc_info" value="{$upc_info}" maxlength="20" size="20" class="textarea_text" /></td>
				</tr>
				<tr>
					<td>Item Type</td>
					<td >:</td>
					<td align="left"><select name="itemType" id="itemType">
						<option value="M" {if $item.item_type eq 'M'}selected{/if}>Manufactured</option>
						<option value="R" {if $item.item_type eq 'R'}selected{/if}>Repackaged</option>
					</select></td>
				</tr>
				<tr>
					<td style="padding-top:10px;">Statement of Identity</td>
					<td style="padding-top:10px;">:</td>
					<td style="padding-top:10px;" align="left"><textarea name="description" cols="50" rows="3" class="textarea_text">{$item.descr}</textarea></td>
				</tr>
				<tr>
					<td style="padding-top:10px;">Uses</td>
					<td style="padding-top:10px;">:</td>
					<td style="padding-top:10px;" align="left"><textarea name="uses" id="uses" cols="50" rows="3" class="textarea_text">{$item.uses}</textarea></td>
				</tr>
				{*if $item.week_leo_material_id eq '-1'*}
                                    <input type="hidden" name="batch_prefix" id="batch_prefix" value=""/>
                                    <input type="hidden" name="isBulk" value="0" />
				{*/if*}
			</table></td>
			<td align="left" valign="top"><table width="100%" cellpadding="0" cellspacing="2">
				<tr>
					<td height="27" colspan="2" align="left" class="padLeftCom"><strong>BOM information of</strong> "{$item.item}" <input type="button" name="btnEdit" value="Edit BOM" class="buttons" onclick="javascript: document.location.href='{$smarty.config.bom}/detail_bom.php?item_id={$smarty.request.id}';" />
					{if $mode eq 'edit'}
					&nbsp;&nbsp;<a href="{$smarty.server.REQUEST_URI}&mode=print" target="_BLANK"> <font color="red"><b>Print</b></font></a>
					{/if}
					</td>
				</tr>
				<tr bgcolor="#d2d6dc">
					<td width="60%" height="27" align="left" class="padLeftCom"><strong>Raw Material</strong></td>
					<td width="20%"><strong>Material Id</strong></td>
					<td align="left" width="30%" class="padLeftCom"><strong>Quantity</strong></td>
				</tr>
				<tr>
					<td height="3"></td>
				</tr>
				{if $bom}
				{foreach from=$bom item=bom1}
				{if $bom1.is_package ne "Y"}
				<tr>
					<td align="left" width="60%" class="padLeftCom">{$bom1.material_name}{if $bom1.backlabel}&nbsp;<a target="_blank" href="../uploads/files/back_label/{$bom1.backlabel[0].pdf_path}">({$bom1.backlabel[0].revision_no})</a>{/if}</td>
					<td width="20%">{$bom1.id|str_pad:5:"0":$smarty.const.STR_PAD_LEFT}</td>
					<td align="left" width="30%" class="padLeftCom">{$bom1.qty} {$bom1.name}</td>
				</tr>
				{/if}
				{/foreach}
				{else}
				<tr>
					<td height="27" colspan="3" align="center">This item has no Raw material information</td>
				</tr>
				{/if}
				<tr>
					<td width="70%" colspan="3" align="left" class="padLeftCom">{assign var=matindex value=1}</td>
				</tr>
				<tr>
					<td align="left" width="70%" colspan="3">
					<table id="tab10" width="100%">
						<tr bgcolor="#d2d6dc">
							<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Packaging Material </strong></td>
							<td width="20%"><strong>Material Id</strong></td>
							<td width="30%" align="left" class="padLeftCom"><strong> Quantity </strong></td>
						</tr>
						{assign var=prev_id value=0}
						{assign var=prev_id_count value=1}
						{if $packed_bom}
						{foreach from=$packed_bom item=packed_bom1}
						{if $prev_id ne $packed_bom1.packed_bom_id}
						<tr>
							<td colspan="3" align="left" class="padLeftCom"><u>Package BOM {$prev_id_count}</u></td>
						</tr>
							{assign var=prev_id value=$packed_bom1.packed_bom_id}
							{assign var=prev_id_count value=$prev_id_count+1}
						{/if}
						<tr>
							<td align="left" width="60%" class="padLeftCom">{$packed_bom1.material_name}{if $packed_bom1.backlabel}&nbsp;<a target="_blank" href="../uploads/files/back_label/{$packed_bom1.backlabel[0].pdf_path}">({$packed_bom1.backlabel[0].revision_no})</a>{/if}</td>
							<td width="20%">{$packed_bom1.id|str_pad:5:"0":$smarty.const.STR_PAD_LEFT}</td>
							<td align="left" width="30%" class="padLeftCom">{$packed_bom1.qty}  {$packed_bom1.name}</td>
						</tr>
							{assign var=matindex value=$matindex+1}
						{/foreach}
						{else}
						<tr>
							<td height="27" colspan="3" align="center">This item has no packaging material information</td>
						</tr>
						{/if}
					</table></td>
				</tr>
				<tr>
					<td align="left" width="70%" colspan="3"><table id="tab10" width="100%">
						<tr bgcolor="#d2d6dc">
							<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Label Material </strong></td>
							<td width="20%"><strong>Material Id</strong></td>
							<td width="30%" align="left" class="padLeftCom"><strong>Quantity</strong></td>	
						</tr>
						{assign var=prev_id value=0}
						{assign var=prev_id_count value=1}
						{if $label_bom}
							{foreach from=$label_bom item=label_bom}
								<tr>
									<td align="left" width="60%" class="padLeftCom">{$label_bom.material_name}{if $label_bom.backlabel}&nbsp;<a target="_blank" href="../uploads/files/back_label/{$label_bom.backlabel[0].pdf_path}">({$label_bom.backlabel[0].revision_no})</a>{/if}</td>
									<td>{$label_bom.id|str_pad:5:"0":$smarty.const.STR_PAD_LEFT}</td>
									<td align="left" width="20%" class="padLeftCom">{$label_bom.qty}  {$label_bom.name}</td>
								</tr>
								{assign var=matindex value=$matindex+1}
							{/foreach}
						{else}
							<tr>
								<td height="27" colspan="3" align="center">This item has no labeling material information</td>
							</tr>
						{/if}
					</table></td>
				</tr>
			</table></td>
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
						<td><input name="btnBackedit" type="button" value="Save Master Batch Record" onclick="javascript: return checkPDFUpload();"></td>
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
					<td align="center">{if $result_label.pdf_path ne ""}<a href="../uploads/files/item_document/{$result_label.pdf_path}" target="_blank" >download</a>{/if}</td>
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

        
	<table width="98%" cellpadding="0" cellspacing="2"  id="tab1" style="margin:20px 0 0 10px;">
		<tr>
			<td align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 0;"></td>
			<td width="80%" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>Step</strong></td>
			<td width="9%"  colspan="2"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>S.Value</strong></td>
			<td width="7%"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;"></td>
			<td colspan="4" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;"></td>
			<td colspan="2" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 5px 5px 6px;" class="padLeftCom"><strong>Remove</strong></td>
		</tr>
		{assign var=sub_label value=0}
		{assign var=letter_count value=0}
		{if $test_result}
			{assign var=count value=1}
			{foreach from=$test_result item=item_test}
				<tr id="{$count}" {if $count eq 1}{/if}>
					{if $item_test.parent_id gt 0}
						{if $sub_id eq $item_test.parent_id}
							{assign var=serial value=b}
						{else}
							{if $pat_id eq $item_test.parent_id}
								{assign var=sub_id value=$item_test.id}
									{if $prev_letter}
										{assign var=serial value=$lowerCase_letter.$letter_count}
										{assign var=space value="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"}
										{assign var=prev_letter value=$lowerCase_letter.$letter_count}
									{else}
										{assign var=serial value=$lowerCase_letter.$letter_count}
										{assign var=prev_letter value=$lowerCase_letter.$letter_count}
										{assign var=space value="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"}
									{/if}
			
									{assign var=letter_count value=$letter_count+1}
			
							{/if}
						{/if}
					{else}
						{assign var=pat_id value=$item_test.id}
						{if $past_pat_sel}
							{assign var=serial value=$past_pat_sel}
							{assign var=past_pat_sel value=$past_pat_sel+1}
							{assign var=letter_count value=0}
							{assign var=prev_letter value=""}
							{assign var=space value=""}
						{else}
							{assign var=serial value=$count}
							{assign var=past_pat_sel value=$count+1}
							{assign var=letter_count value=0}
							{assign var=prev_letter value=""}
							{assign var=space value=""}
						{/if}
			
					{/if}
					<td style="padding:5px;" valign="top">{$space}{$serial}</td>
					<td style="padding:5px;" width="76%" valign="top" class="" align="left">
					{if $item_test.parent_id gt 0}
						{if $sub_id eq $item_test.parent_id}
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							{assign var=sub_label value=2}
						{else}
							{if $pat_id eq $item_test.parent_id}
								{assign var=sub_id value=$item_test.id}
								{assign var=sub_label value=1}
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							{/if}
						{/if}
					{else}
						{assign var=pat_id value=$item_test.id}
						{assign var=sub_label value=0}
					{/if}
					<input type="text" name="txtQuestion{$count}" id="txtQuestion{$count}" value="{$item_test.question}" size="70" /></td>
					<td style="padding:5px;"  valign="top" align="center">   <input type="text" name="txtSvalue{$count}" id="txtSvalue{$count}" value="{$item_test.s_value}">  </td>
					<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue{$count}" id="txtAvalue{$count}" value="{$item_test.a_value}"></td>
			
					<td style="padding:5px;" align="center">
						<input type="hidden" name="txtPat{$count}" id="txtPat{$count}" value="{$sub_label}" >
			
					</td>
					<td style="padding:5px;" align="absmiddle">
					<img src="{$smarty.config.image_path}/arrow_right.gif" id="1" onclick="javascript: move_function('{$count}','1');" />
					</td>
			
					<td style="padding:5px;" align="absmiddle">
					<img src="{$smarty.config.image_path}/arrow_left.gif"  id="2"  onclick="javascript: move_function('{$count}','2');" /></td>
					<td style="padding:5px;" align="absmiddle">
					<img src="{$smarty.config.image_path}/arrow_up.gif"  id="3" onclick="javascript: move_function('{$count}','3');" /></td>
					<td style="padding:5px;" align="absmiddle">
					<img src="{$smarty.config.image_path}/arrow_down.gif"  id="4"  onclick="javascript: move_function('{$count}','4');" /></td>
					
					<td style="padding:5px;"><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td>
					<td style="padding:5px;"><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow('{$count}',1)" title="Delete This Row" /></td>
			
				</tr>
				{assign var=sub_label value=$item_test.parent_id}
				{assign var=count value=$count+1}
			{/foreach}
		{else}
			<tr id="1" onclick="checkRow();">
				<td style="padding:5px;" valign="top">1</td>
				<td style="padding:5px;" width="76%" valign="top" class="" align="left"><input type="text" name="txtQuestion1" id="txtQuestion1" value="" class="textarea_text" size="70"  /></td>
				<td style="padding:5px;"  valign="top" align="center">   <input type="text" name="txtSvalue1" id="txtSvalue1" class="textarea_text" value="">  </td>
				<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue1" id="txtAvalue1" value=""></td>
		
				<td style="padding:5px;" align="center"><input type="hidden" name="txtPat1" id="txtPat1" value="0" ></td>
				<td style="padding:5px;" align="absmiddle">
				<img src="{$smarty.config.image_path}/arrow_right.gif" id="1" onclick="javascript: move_function('1','1');" />
				</td>
		
				<td style="padding:5px;" align="absmiddle">
				<img src="{$smarty.config.image_path}/arrow_left.gif"  id="2"  onclick="javascript: move_function('1','2');" /></td>
				<td style="padding:5px;" align="absmiddle">
				<img src="{$smarty.config.image_path}/arrow_up.gif"  id="3" onclick="javascript: move_function('1','3');" /></td>
				<td style="padding:5px;" align="absmiddle">
				<img src="{$smarty.config.image_path}/arrow_down.gif"  id="4"  onclick="javascript: move_function('1','4');" /></td>
				
				<td style="padding:5px;"><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td>
				<td style="padding:5px;"><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow(1,1)" title="Delete This Row" /></td>
		
			</tr>
		{/if}
	</table>
	<table width="98%" border="0" cellspacing="0" cellpadding="0" style="margin-left:10px;">
		<tr>
			<td align="left" valign="top" style="padding-left:26px;">{include file="general/general_notes.tpl"}</td>
		</tr>
		<tr>
			<td align="left" valign="top" style="padding:6px 0 6px 19px;"><table border="0" cellspacing="0" cellpadding="2">
				<tr>
					<td><input type="button" name="btnEdit" value="  SAVE  " class="buttons" onclick="javascript: edit_save('save');" /></td>
					<td><input type="reset" name="btnEdit" value="REFRESH" class="buttons"  /></td>
					<td>{if $smarty.session.delete_record eq "1"}<input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" class="buttons"  />{/if}</td>
					<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='item.php?row_per_page={$row_per_page}&page={$page}&mode={$mode_search}&page_action=item&color=Z1';" class="buttons" /></td>
                                        <td><input type="button" name="btnEdit" value="  CLONE  " class="buttons" onclick="javascript: edit_save('clone');" /></td>
				</tr>
			</table></td>
		</tr>
	</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.item  title=$title}
