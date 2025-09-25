{if $total_info}
	{foreach from=$total_info item=total_info2}
		{assign var=bomid value=$total_info2.bomid}
		{assign var=itemType value=$total_info2.itemtype}
	{/foreach}
{/if}

{*For Showing item code/size/item On 26/08/10*}
{if $bomItemInfo}
	{foreach from=$bomItemInfo item=itemInfo}
		{assign var=item_size value=$itemInfo.item_size}
		{assign var=item_size_unit value=$itemInfo.name}
		{assign var=item_number2 value=$itemInfo.item_number}
	{/foreach}
{/if}
{*For Showing item code/size/item On 26/08/10*}

{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/common_js.tpl"}
<script type="text/javascript" src="{$smarty.config.menu_js}/str_pad.js"></script>
<script language="javascript">

function show_div(str)
{ldelim}
	if(str!=0)
	{ldelim}
		document.getElementById("bom_mat").style.display="block";
		{foreach from=$item item=item2}
			if(str=={$item2.id})
			{ldelim}
				{if $item2.itemType eq "R"}
					document.getElementById("itemType").value="R";
					document.getElementById("itemId").value=str;
				{/if}
			{rdelim}
		{/foreach}
	{rdelim}
	else
	document.getElementById("bom_mat").style.display="none";
{rdelim}

function submit_form()
{ldelim}
	if(document.getElementById("item_pr").value=='' || document.getElementById("item_pr").value==0)
	{ldelim}
		alert("Pelase select an Item first");
		document.getElementById("item_pr").focus();
		return false;
	{rdelim}
	else
	{ldelim}
		document.getElementById("mode").value="add";
	{rdelim}
{rdelim}


function edit_form()
{ldelim}
	if(document.getElementById("item_pr").value=='' || document.getElementById("item_pr").value==0)
	{ldelim}
		alert("Pelase select an Item first");
		document.getElementById("item_pr").focus();
		return false;
	{rdelim}
	else
	{ldelim}
		document.getElementById("mode").value="edit";
	{rdelim}
{rdelim}

function second_row(str)
{ldelim}
	if(document.getElementById("setActive"+str).checked==true)
	document.getElementById("set_rad").value=str;
{rdelim}

function open_win(url_add)
{ldelim}	
	window.open(url_add+'&popup=1','welcome','width=600,height=600,menubar=no,status=no, location=no,toolbar=no,scrollbars=yes');
{rdelim}

 function confirm_before_delete(pack_id)
 {ldelim}
     conf=confirm("Are you sure you want to delete?");
     if(conf == true)
        location.href="pack_bom.php?item_id={$smarty.request.item_id}&pack_id="+pack_id+"&popup=1&action=delete";
     else
     	return false;
 {rdelim}

 function show_material(mat_id,row_no)
{ldelim}
	html_cont="";
	{foreach from=$material_category_detail item=mcd}
		if({$mcd.id} == mat_id)
		{ldelim}
			var str1='{$mcd.material_name|escape:'html'}';
			html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		{rdelim} 
	{/foreach}
	document.getElementById("material_id"+row_no).innerHTML=html_cont;
	
	/*****************************27/09/10****************************/
	html_cont="";
		{foreach from=$material_category_detail item=mcd}
			if({$mcd.id} == mat_id)
				{ldelim}
						
					var str1='{$mcd.mmid}';
					html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
					html_cont=html_cont+str1;
					html_cont=html_cont+"</option>";
				{rdelim} 
		{/foreach}
	document.getElementById("mat_id_view"+row_no).innerHTML=html_cont;
	/*****************************27/09/10****************************/
{rdelim}

function show_material_id(mat_id,row_no,mat_type)
 {ldelim}
	var strpad=str_pad(mat_id,5, '0','STR_PAD_LEFT');
	document.getElementById(mat_type+"_mat_id"+row_no).innerHTML=strpad;
 {rdelim}


function show_material_pack(mat_id,row_no)
{ldelim}
	html_cont="";
	{foreach from=$material_category_detail item=mcd}	
		if({$mcd.id} == mat_id)
		{ldelim}
			var str1='{$mcd.material_name|escape:'html'}';
			html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		{rdelim} 
	{/foreach}
	document.getElementById("material_id_pack"+row_no).innerHTML=html_cont;
	
	/*****************************27/09/10****************************/
	html_cont="";
	{foreach from=$material_category_detail_ids item=mcd}	
		if({$mcd.id} == mat_id)
		{ldelim}
			var str1='{$mcd.mmid}';
			html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		{rdelim} 
	{/foreach}
	document.getElementById("mat_id_view_pack"+row_no).innerHTML=html_cont;
   /*****************************************************************/
{rdelim}

 function show_material_label(mat_id,row_no)
 {ldelim}
	html_cont="";
	{foreach from=$material_category_detail item=mcd}
		
	if({$mcd.id} == mat_id)
	{ldelim}
		var str1='{$mcd.material_name|escape:'html'}';
		html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
		html_cont=html_cont+str1;
		html_cont=html_cont+"</option>";
	{rdelim} 
	{/foreach}
   	document.getElementById("material_id_label"+row_no).innerHTML=html_cont;

   /*****************************27/09/10****************************/
	html_cont="";
	{foreach from=$material_category_detail_ids item=mcd}	
		if({$mcd.id} == mat_id)
		{ldelim}
			var str1='{$mcd.mmid}';
			html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		{rdelim} 
	{/foreach}
   document.getElementById("mat_id_view_label"+row_no).innerHTML=html_cont;
   /*****************************************************************/
 {rdelim}


 /*****************************27/09/10****************************/
 function select_material_id(id_str,val,row_no)
 {ldelim}
 	document.getElementById(id_str+row_no).value= val;
 {rdelim}
 /*****************************27/09/10****************************/

</script>
{include file="bom/detail_bom_js.tpl"}
{capture name=bom}
<br />
<br />


<form name="detailBOM" action="" method="post">
<input type="hidden"  name="mode" id="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden"  name="set_rad" id="set_rad" value="" />
	<table width="100%">
		<tr>
			<td width="9%"  align="left" style="padding-left:9px;"><strong>Item Code&nbsp;:</strong></td>
			<td width="91%" align="left"><strong>{$item_number2}</strong></td>
		</tr>
		<tr>	
			<td width="9%"  align="left" style="padding-left:9px;"><strong>Size&nbsp;:</strong></td>
			<td width="91%" align="left"><strong><a href="{$smarty.config.material}/item_detail.php?id={$smarty.request.item_id}&row_per_page={$row_per_page}&page={$page}&mode={$mode}&page_action=item&color=Z1">{$item_size}</a>&nbsp;{if $item_size_unit eq ''}unit{else}{$item_size_unit}{/if}</strong></td>			
		</tr>
		<tr>	
			<td width="9%"  align="left" style="padding-left:9px;"><strong>Item&nbsp;: </strong></td>
			<td width="91%" align="left"><strong>
			{if $total_info}
				{include file="dropdown.tpl" var=$item field="imitem" name="item_pr" extra="disabled onchange=show_div(this.value)" index=$bomid} 
			{else}
				{include file="dropdown.tpl" var=$item field="imitem" name="item_pr" extra="onchange=show_div(this.value)" index=$smarty.request.item_id } 
			{/if}
			</strong></td>		
		</tr>
	</table>
	
	{assign var=matindex value=1}
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td align="left" valign="top" class="leftheadSub" style="padding-left:5px;">Add Raw Material Details</td>
		</tr>
		<tr>
			<td align="left" valign="top"><table id="tab1" width="100%">
				<tr>
					<td width="20%" height="20"  align="left" style="background:#dfdfdf;"><strong>Material Category</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Material </strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;" nowrap=""><strong>Material Id </strong></td>
					<td width="20%" align="left" style="background:#dfdfdf;"><strong> Quantity </strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Unit</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Unit Type</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Cost</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Action</strong></td>	
				</tr>
				{if $total_info}
				{foreach from=$total_info item=total_info2}
				<tr >
					<td width="20%" height="27" align="left">{include file=dropdown_category_bom.tpl name="material_category$matindex" id="material_category$matindex" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category index=$total_info2.mcmId extra="onchange='show_material(this.value,$matindex);'"}</td>
					<td align="left" width="20%">{include file="dropdown_bom.tpl" var="$material" field="mmname" cat_id=$total_info2.material_category name="material_id$matindex" index=$total_info2.mid extra="onchange=\"select_material_id('mat_id_view',this.value,$matindex);\""}</td>
					<td><span id="raw_mat_id{$matindex}">{*$total_info2.mid|str_pad:5:"0":$smarty.const.STR_PAD_LEFT*}
					{include file="dropdown_bom.tpl" var="$material" field="id" cat_id=$total_info2.material_category name="mat_id_view$matindex" index=$total_info2.mid extra="onchange=\"select_material_id('material_id',this.value,$matindex);\""}
					</span></td>
					<td align="left" width="20%"><input type="text" name="qty{$matindex}" id="qty{$matindex}" value="{$total_info2.bomqty}" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty{$matindex}');" /></td>
					<td align="left" width="20%">
					{if $total_info2.unit_id eq 0}
						{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id$matindex" index=21}
					{else}
						{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id$matindex" index=$total_info2.unit_id}
					{/if}
					</td>
					<td align="center">{$total_info2.name}</td>
					<td><a href="{$smarty.config.purchase_order}/po_edit.php?po_id={$total_info2.po_id}&vendor_id={$total_info2.vendor_id}">{if $total_info2.price ne ''}{$total_info2.price|number_format:2:".":","}{/if}</a></td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},0)"></td>
				</tr>
				{assign var=matindex value=$matindex+1}
				{/foreach}
				{/if}
				<tr onclick="checkRow(this.rowIndex);" >
					<td width="20%" height="27" align="left">
					{include file=dropdown_category_bom.tpl name="material_category$matindex" id="material_category$matindex" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category extra="onchange='insertRow(0);show_material(this.value,$matindex);'"}</td>
					<td align="left" width="20%">{include file="dropdown.tpl" var="" field="" name="material_id$matindex" extra="onchange=\"select_material_id('mat_id_view',this.value,$matindex);\""}</td>
					<td><span id="raw_mat_id{$matindex}">&nbsp;
					{include file="dropdown_bom.tpl" var="" field="mmname" cat_id=$total_info2.material_category name="mat_id_view$matindex" index=$total_info2.mid extra="onchange=\"select_material_id('material_id',this.value,$matindex);\""}
					</span></td>
					<td align="left" width="20%"><input type="text" name="qty{$matindex}"  id="qty{$matindex}" value="" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty{$matindex}');" /></td>
					<td align="left" width="20%">
					{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id$matindex" index=21}</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},0)" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	
	{assign var=matindex value=1}
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td align="left" valign="top" class="leftheadSub" style="padding-left:5px;">Package Material Details</td>
		</tr>
		<tr>
			<td align="left" valign="top"><table id="tab2" width="100%">
				<tr>
					<td width="20%" height="20"  align="left" style="background:#dfdfdf;"><strong>Material Category</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Material </strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;" nowrap=""><strong>Material Id </strong></td>
					<td width="20%" align="left" style="background:#dfdfdf;"><strong> Quantity </strong></td>
					<td width="20%" align="left" style="background:#dfdfdf;"><strong>Unit</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Unit Type</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Cost</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Action</strong></td>
				</tr>
				{if $packed_bom}
				{foreach from=$packed_bom item=total_info2}
				<tr>
					<td width="20%" height="27" align="left">{include file=dropdown_category_bom.tpl name="material_category_pack$matindex" id="material_category$matindex" class="textarea_text" field="category_name"  var=$category_pack parent_cat=$parent_category index=$total_info2.material_category extra="onchange='show_material_pack(this.value,$matindex);'"}</td>
					<td align="left" width="20%">{include file="dropdown_bom.tpl" var="$material" field="mmname" cat_id=$total_info2.material_category1 name="material_id_pack$matindex" index=$total_info2.mid extra="onchange=\"select_material_id('mat_id_view_pack',this.value,$matindex);\""}</td>
					<td><span id="pack_mat_id{$matindex}">{include file="dropdown_bom.tpl" var="$material" field="id" cat_id=$total_info2.material_category1 name="mat_id_view_pack$matindex" index=$total_info2.mid extra="onchange=\"select_material_id('material_id_pack',this.value,$matindex);\""}</span></td>
					<td align="left" width="20%"><input type="text" name="qty_pack{$matindex}" id="qty{$matindex}" value="{$total_info2.bomqty}" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty{$matindex}');" /></td>
					<td align="left" width="20%">
					{if $total_info2.unit_id eq 0}
						{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id_pack$matindex" index=21}
					{else}
						{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id_pack$matindex" index=$total_info2.unit_id}
					{/if}
					</td>
					<td align="center">{$total_info2.name}</td>
					<td><a href="{$smarty.config.purchase_order}/po_edit.php?po_id={$total_info2.po_id}&vendor_id={$total_info2.vendor_id}">{if $total_info2.price ne ''}{$total_info2.price|number_format:2:".":","}{/if}</a></td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_pack{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},1)" /></td>
				</tr>
				{assign var=matindex value=$matindex+1}
				{/foreach}
				{/if}
				<tr onclick="checkRow(this.rowIndex);" >
					<td align="left" width="20%">{include file=dropdown_category_bom.tpl name="material_category_pack$matindex" id="material_category$matindex" class="textarea_text" field="category_name"  var=$category_pack parent_cat=$parent_category extra="onchange='insertRow(1);show_material_pack(this.value,$matindex);'"}</td>
					<td align="left" width="20%">{include file="dropdown.tpl" var="" field="" name="material_id_pack$matindex" extra="onchange=\"select_material_id('mat_id_view_pack',this.value,$matindex);\""}</td>
					<td><span id="pack_mat_id{$matindex}">&nbsp;{include file="dropdown_bom.tpl" var="" field="" name="mat_id_view_pack$matindex" extra="onchange=\"select_material_id('material_id_pack',this.value,$matindex);\""}</span></td>
					<td align="left" width="20%"><input type="text" name="qty_pack{$matindex}"  id="qty_pack{$matindex}" value="" AUTOCOMPLETE=OFF />
					</td>
					<td align="left" width="20%">{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id_pack$matindex" index=21}</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_pack{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},1)" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	{assign var=matindex value=1}
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td align="left" valign="top" class="leftheadSub" style="padding-left:5px;">Label Material Details</td>
		</tr>
		<tr>
			<td align="left" valign="top"><table id="tab3" width="100%">
				<tr>
					<td width="20%" height="20"  align="left" style="background:#dfdfdf;"><strong>Material Category</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Material </strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;" nowrap=""><strong>Material Id </strong></td>
						<td width="20%" align="left" style="background:#dfdfdf;"><strong> Quantity </strong></td>
						<td width="20%" align="left" style="background:#dfdfdf;"><strong>Unit</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Unit Type</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Cost</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Action</strong></td>
						
				</tr>
				{if $label_bom}
				{foreach from=$label_bom item=label_bom}
				<tr>
					<td width="20%" height="27" align="left">{include file=dropdown_category_bom.tpl name="material_category_label$matindex" id="material_category_label$matindex" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category index=$label_bom.material_category extra="onchange='show_material_label(this.value,$matindex);'"}</td>
					<td align="left" width="20%">{include file="dropdown_bom.tpl" var="$material" field="mmname" cat_id=$label_bom.material_category1 name="material_id_label$matindex" index=$label_bom.mid extra="onchange=\"select_material_id('mat_id_view_label',this.value,$matindex);\""}</td>
					<td><span id="label_mat_id{$matindex}">{include file="dropdown_bom.tpl" var="$material" field="id" cat_id=$label_bom.material_category1 name="mat_id_view_label$matindex" index=$label_bom.mid extra="onchange=\"select_material_id('material_id_label',this.value,$matindex);\""}</span></td>
					<td align="left" width="20%"><input type="text" name="qty_label{$matindex}" id="qty{$matindex}" value="{$label_bom.bomqty}" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty{$matindex}');" /></td>
					<td align="left" width="20%">
					{if $label_bom.unit_id eq 0}
						{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id_label$matindex" index=21}
					{else}
						{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id_label$matindex" index=$label_bom.unit_id}
					{/if}
					</td>
					<td align="center">{$label_bom.name}</td>
					<td><a href="{$smarty.config.purchase_order}/po_edit.php?po_id={$label_bom.po_id}&vendor_id={$label_bom.vendor_id}">{if $label_bom.price ne ''}{$label_bom.price|number_format:2:".":","}{/if}</a></td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_label{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},2)" /></td>
				</tr>
				{assign var=matindex value=$matindex+1}
				{/foreach}
				{/if}
				<tr onclick="checkRow(this.rowIndex);" >
					<td align="left" width="20%">{include file=dropdown_category_bom.tpl name="material_category_label$matindex" id="material_category$matindex" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category extra="onchange='insertRow(2);show_material_label(this.value,$matindex);'"}</td>
					<td align="left" width="20%">{include file="dropdown.tpl" var="" field="" name="material_id_label$matindex" extra="onchange=\"select_material_id('mat_id_view_label',this.value,$matindex);\""}</td>
					<td><span id="pack_mat_id{$matindex}">&nbsp;{include file="dropdown_bom.tpl" var="" field="" name="mat_id_view_label$matindex" extra="onchange=\"select_material_id('material_id_label',this.value,$matindex);\""}</span></td>
					<td align="left" width="20%"><input type="text" name="qty_label{$matindex}"  id="qty_label{$matindex}" value="" AUTOCOMPLETE=OFF /></td>
					<td align="left" width="20%">{include file="dropdown_unit.tpl" var=$units field="name" index="mmid" name="unit_id_label$matindex" index=21}</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_label{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},2)" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td> {include file="general/general_notes.tpl"}</td>
		</tr>
	</table>
	<table width="10%" align="left" cellpadding="0" cellspacing="0" border="0" style="padding-left:5px; padding-top:20px;">
		<tr>
			<td width="40%" align="right">
			{if !$smarty.request.popup} 
			<input type="reset" name="Back" value="BACK" onclick="javascript: location.href='bom.php?page_action=item&color=Z2'" class="buttons" />
			{/if}</td>
			<td align="left">
			{if $smarty.request.item_id}
			<input type="submit" name="submit" value="SUBMIT" onclick="javascript: return edit_form();" class="buttons" /> 
			{else}	
			<input type="submit" name="submit" value="SUBMIT" onclick="javascript: return submit_form();" class="buttons" />
			{/if}
			</td><td width="55%" align="left">{if $total_info} {else}
			<input type="reset" name="reset" value="RESET" class="buttons" />{/if}</td>
		</tr>
	</table>
</form>
{/capture}
 {include file="dialog.tpl" content=$smarty.capture.bom title= $title}
