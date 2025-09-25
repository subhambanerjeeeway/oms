<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
{include file="material/item_detail_js.tpl"}
{include file="js/test_insert_js.tpl"}
<script type="text/javascript" src="../ajax/ajax.js"></script> 
<script type="text/javascript">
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
				<td align="left">{$item.item_number}</td>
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
				<td>Size</td>
				<td>:</td>
				<td align="left">{$item.item_size}
				{include file="dropdown_unit.tpl" name="itemUnit" field="name" id="itemUnit" var=$cost_basis_master index=$item.item_unit_id}
				{$item.name}
				</td>
			</tr>
			<tr>
				<td >Item Name</td>
				<td >:</td>
				<td align="left">{$item.item}</td>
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
				<td >National Brand Equivalent</td>
				<td >:</td>
				<td align="left">{$item.national_brand}</td>
			</tr>
			<tr>
				<td >NDC Information</td>
				<td >:</td>
				<td align="left">{$ndc_info}</td>
			</tr>
			<tr>
				<td >UPC Information</td>
				<td >:</td>
				<td align="left">{$upc_info}</td>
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
				<td style="padding-top:10px;" align="left">{$item.descr}</td>
			</tr>
			<tr>
				<td style="padding-top:10px;">Uses</td>
				<td style="padding-top:10px;">:</td>
				<td style="padding-top:10px;" align="left">{$item.uses}</td>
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
			{if $bom}
				{foreach from=$bom item=bom1}
					{if $bom1.is_package ne "Y"}
						<tr>
							<td align="left" width="50%" class="padLeftCom">{$bom1.material_name}{if $bom1.backlabel}&nbsp;<a target="_blank" href="../uploads/files/back_label/{$bom1.backlabel[0].pdf_path}">({$bom1.backlabel[0].revision_no})</a>{/if}</td>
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
				<td align="left" width="70%" colspan="3"><table id="tab10" width="100%">
					<tr bgcolor="#d2d6dc">
						<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Packaging Material </strong></td>
						<td width="20%"><strong>Material Id</strong></td>
						<td width="30%" align="left" class="padLeftCom"><strong>Quantity</strong></td>	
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
								<td>{$packed_bom1.id|str_pad:5:"0":$smarty.const.STR_PAD_LEFT}</td>
								<td align="left" width="20%" class="padLeftCom">{$packed_bom1.qty}  {$packed_bom1.name}</td>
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

<table width="98%" cellpadding="0" cellspacing="2"  id="tab1" style="margin:20px 0 0 10px;">
	<tr>
		<td align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 0;"></td>
		<td width="80%" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>Step</strong></td>
		<td width="9%"  colspan="2"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>S.Value</strong></td>
		<td width="7%"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;"></td>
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
			{$item_test.question}</td>
			<td style="padding:5px;"  valign="top" align="center">{$item_test.s_value}</td>
			<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue{$count}" id="txtAvalue{$count}" value="{$item_test.a_value}"></td>
			<td style="padding:5px;" align="center"><input type="hidden" name="txtPat{$count}" id="txtPat{$count}" value="{$sub_label}" ></td>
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
		</tr>
	{/if}
</table>
<table width="98%" border="0" cellspacing="0" cellpadding="0" style="margin-left:10px;">
	<tr>
		<td align="left" valign="top" style="padding-left:26px;">{include file="general/general_notes.tpl" mode='print'}</td>
	</tr>
	<tr>
		<td align="left" valign="top" style="padding:6px 0 6px 19px;">&nbsp;</td>
	</tr>
</table>
<script language="JavaScript">
	window.print();
</script>