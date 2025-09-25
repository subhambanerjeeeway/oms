<script type="text/javascript" src="{$smarty.config.ajax}/ajax.js"></script> 
{include file="js/date_check_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/mkTime_date.tpl"}
{include file="js/converter_js.tpl"}
{include file="js/plan_batch_js.tpl"}
{literal}
	<script language="JavaScript">
		function GetXmlHttpObject()
		{
			var xmlHttp=null;
			try
			{
				// Firefox, Opera 8.0+, Safari
				xmlHttp=new XMLHttpRequest();
			}
			catch (e)
			{
				// Internet Explorer
				try
				{
					xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch (e)
				{
					xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
				}
			}
			return xmlHttp;
		}
		function populateLocationLoading(roomid)
		{
			document.getElementById("roomPopulationId").innerHTML="<image src='../templates/images/ajax-loader.gif' border='0'>";
			setTimeout("populateLocation('"+roomid+"')",2000);
			
		}
		function populateLocation(roomid)
		{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="../material/roomPopulation.php?roomid="+roomid;
			xmlHttp.onreadystatechange=changePopulateLocation	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		function changePopulateLocation() 
		{ 
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				document.getElementById("roomPopulationId").innerHTML=responseText;
				
			} 
		}
		function checkRoomField()
		{	
			if(document.frmMaterialAssign.roomid.value.search(/\S/)==-1)
			{
				alert("Please select the room.");
				document.frmMaterialAssign.roomid.focus();
				return false;
				
			}
			if(document.getElementById("cid[]").value.search(/\S/)==-1)
			{
				alert("Please select the location.");
				document.getElementById("cid[]").focus();
				return false;
				
			}
			document.frmMaterialAssign.submit();
			return true;
		}
		function un_assign_location()
		{
			document.frmMaterialAssign.mode.value='un_assign_location';
			document.frmMaterialAssign.submit();
		}
		function unbind_event()
		{
			window.onbeforeunload=function(){
				return null;
			}
		}
	
		
	</script>
{/literal}
{if $smarty.request.mode eq "edit" || $smarty.request.page_action eq "batch" }
{literal}
	<script type="text/javascript">
		/* Show Alert before Leaving the page */
		window.onbeforeunload = function(){
		return "";
	    }
	</script>
{/literal}
{/if}
{capture name=planeBatch}

<form name="frmBatch" id="frmBatch" action="plan_batch.php" method="post" >
<input type="hidden" name="mode" id="mode"/>
<input type="hidden" name="batch_id" id="batch_id" value="{$smarty.request.batch_id}"/>
<input type="hidden" name="item_id_bom_hidden" id="item_id_bom_hidden">
<input type="hidden" name="haveQuantityError" id="haveQuantityError" value="0" />
<div ID="demodiv" class="demo_div_layer">
	<table width="100%">
		<tr>
			<td width="89%" id="headerTD" class="txt_under_td" align="center"></td>
			<td width="11%" valign="top">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="3" height="4px"></td>
		</tr>
		<tr>
			<td id="ID1" colspan="3"></td>
		</tr>
		<tr>
			<td id="" colspan="3" ><div id="all_batch" align="center"></div></td>
		</tr>
	</table>
</div>
<table width="100%" cellpadding="3" cellspacing="3">
<tr>
	<td>
		{if $smarty.request.batch_id}
			{include file="batch_production/path_chain.tpl" page_present=1}
		{else}
			{include file="batch_production/path_chain.tpl" page_present=0}
		{/if}
	</td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td id="jqueryErrorDisplay" align="center">&nbsp;</td>
</tr>
{if $error_str}
<tr>
	<td align="center"><table id="errorDisplayT">
		<tbody>
			<tr>
				<td valign="top"><img src="{$smarty.config.image_path}/error.gif" alt="error"></td>
				<td> Insufficient information to proceed: <br>
				<br>
				<div>
					<ul>
						{$error_str}
					</ul>
				</div>
				</td>
			</tr>
		</tbody>
	</table></td>
</tr>
{/if}
<tr>
	<td align="right">
		{if $smarty.request.batch_id}
		{* <a href="plan_batch.php?batch_id={$smarty.request.batch_id}&mode=print" style="color:red;aling:right;" target="_blank"><b>Print</b></a> *}
		<a href="completed_batch.php?batch_id={$smarty.request.batch_id}&mode=print&batch_print_status=planned" target="_blank"><b><font color="#FF0000">Print</font></b></a>
		{/if}
		<br/>
		{if $item_document}
		Batch Item Document : 
		<a href="../uploads/files/item_document/{$item_document.pdf_path}" target="_blank">
			{if $item_document.pdf_path} Download ({$item_document.revision_no}){/if}</a>
		{/if}
		
	</td>
</tr>
{if $smarty.request.mode eq ''}
<tr>
	<td id="bom_info_id"><fieldset>
		<legend>BOM Information Check</legend>
		<table width="100%" border="0" cellpadding="2" cellspacing="3">
			<tr>
				<td width="10%">Select By:</td>
				<td colspan="2"><input type="radio" id="itemSelect" name="itemSelect" value="item_name" onclick="javascript: populateItem('item_name')" checked="true">&nbsp;Item Name&nbsp;&nbsp;<input type="radio" id="itemSelect" name="itemSelect" value="item_id" onclick="javascript: populateItem('item_id')">&nbsp;Item Code</td>
			</tr>
			<tr>
				<td width="10%" id="selected_type">Item Name:</td>
				<td colspan="2" id="selected_value"><select name="item_id_bom" id="item_id_bom" onchange="javascript: enable_disable_dropdown('item_id_bom','disable');waitAndShowLoadingImage('all_bom_info','all_bom');">
				<option value="0">--Select--</option>
				{foreach from=$all_item_bom item=all_item_bom}
					<option value="{$all_item_bom.id}" {if $basic_info.item_id eq $all_item_bom.id}selected{/if}>{$all_item_bom.item} {$all_item_bom.item_size}&nbsp;{$all_item_bom.name}</option>
				{/foreach}
				</select>&nbsp;&nbsp;<span id="item_code_id">&nbsp;</span>&nbsp;&nbsp;<a href="javascript:enable_disable_dropdown('item_id_bom','enable')">Change Item</a></td>
			</tr>
			<tr>
				<td colspan="3" id="all_bom" align="center">&nbsp;</td>
			</tr>
		</table>
	</fieldset></td>
</tr>
{/if}
<tr>
	<td id="plan_batch_info_id" {if $smarty.request.mode eq ''}style="display:none"{/if}>
		<br>
		<fieldset>
			<legend>Basic Information Check</legend>
				<table width="100%" cellpadding="3" cellspacing="3" class="plan-batch-table">
					<tr>
						<td class="txt_under_td" nowrap="true"><label>Item:&nbsp;</label><select name="item_id" id="item_id" onchange="javascript: enable_disable_dropdown('item_id','disable');waitAndShowLoadingImage('all_material','all_material');" disabled="true">
						<option value="0">--Select--</option>
						{foreach from=$all_item item=all_item}
							<option value="{$all_item.id}" {if $basic_info.item_id eq $all_item.id}selected{/if}>{$all_item.item} {$all_item.item_size}&nbsp;{$all_item.name}</option>
						{/foreach}
						</select><input type="hidden" name="item_id_hidden" id="item_id_hidden" value="{$basic_info.item_id}">&nbsp;&nbsp;{if $smarty.request.batch_id eq ''}<a href="javascript:enable_disable_dropdown('item_id','enable'); clearFieldHideFinalMaterialList();" >Change Item</a>{/if}</td>
                        </tr>
                        <tr>
						<td class="txt_under_td" id="itemIdShow" nowrap="true"><label>Item Code:&nbsp;</label><a href="../material/item_detail.php?id={$item_details.id}" target="_blank">{$item_details.item_number}</a><input type="hidden" name="item_code" id="item_code" value="{$item_details.item_number}" /></td>
                        </tr>
                        <tr>
						<td class="txt_under_td" nowrap="true">
							<table><tr>
								<td>
									<label><strong>Batch Code:&nbsp;</strong></label><input type="text" name="batch_code" id="batch_code" size="10" maxlength="10" value="{$basic_info.batch_code}" {if $smarty.request.mode eq 'edit'} readonly='true'{/if}/>&nbsp; {if $batch_status_completed neq '5'}<a href="batch_lookup.php?action=listall&keepThis=true&TB_iframe=true&height=400&width=900" class="thickbox">LookUp</a>{/if}
								</td>
								<td>
									<strong style="margin-left: 20px;">Lot No:&nbsp;</strong><input type="text" name="lot_no" id="lot_no" size="10" maxlength="10" value="{$basic_info.lot_no}" />
								</td>
								<td>
									<strong>Expiration Date:&nbsp;</strong><input name="expiry_date" id="expiry_date" value="{$basic_info.expiry_date}" type="text" class="textarea_text" size="15" onfocus="javascript:showCalendar('expiry_date','expiry_date');"/><a href="#" onClick="showCalendar('expiry_date','button3');" onmouseover="showCalendar('expiry_date','button3')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="button3" alt="Click Here to Pick up the date" /></a>
								</td>
							</tr></table>
							
						
						</td>
                        </tr>
                        <tr>
						<td class="txt_under_td" nowrap="true"><label>Qty to Manufacture(QM):&nbsp;</label><input {if $batch_status_completed eq '5'}readonly="readonly"{/if} type="text" name="item_qty" id="item_qty" size="7" maxlength="7" value="{if isset($basic_info.item_qty)}{$basic_info.item_qty}{else}1{/if}">&nbsp;&nbsp;<input type="button" value="Refresh" onclick="refreshQM();" /></td>
					</tr>
					<tr>
						<td class="txt_under_td" nowrap="true"><label>Item Size(IS):&nbsp;</label><input type="text" name="item_size" id="item_size" readonly="true" size="7" maxlength="7" value="{$item_details.item_size}">&nbsp;&nbsp;<input type="text" name="item_unit_id" id="item_unit_id" readonly="true" size="7" maxlength="7" value="{$item_details.name}"></td>
                        </tr>
					 <tr>
						<td class="txt_under_td" nowrap="true"><label>Final Item Size(FIS):</label><input type="text" name="final_item_size" id="final_item_size" readonly="true" size="7" maxlength="7" value="{$basic_info.final_item_size}">&nbsp;&nbsp;<input type="text" name="final_item_unit_id" id="final_item_unit_id" readonly="true" value="{$item_details.name}" size="7" maxlength="7">
						<input type="hidden" name="final_item_unit_id_hidden" id="final_item_unit_id_hidden"/>
						</td>
                        </tr>
					<tr>
						<td colspan="4">&nbsp;</td>
					</tr>
				</table>
				</fieldset>
				<br />
				<fieldset><legend>Batch Quantity Check</legend>
					<div id="all_material" align="center">
					{if $smarty.request.batch_id}
					<table width="100%" id="tab1">
						<tr>
							<td colspan="12">Item id: <span class="txtBlue">{$item_details.id}</span>
							<input type="hidden" id="item_type" name="item_type" value="{$item_details.item_type}" />
							</td>
							<!-- <td colspan="1" align="right"><input type="button" value="Update Material List" onclick="unbind_event();window.location='plan_batch.php?batch_id={$smarty.request.batch_id}&mode=update_material_list';" /></td> -->
							
						</tr>
						<tr bgcolor="#999999">
					<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Select Materials on <br>FIFO basis');return false" onmouseout="hideTooltip()"><b>Select</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Mat Id</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Quantity x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>QTY Required<br/>(QR)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material <br/>Code</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is the net inventory <br> available for production');return false" onmouseout="hideTooltip()"><strong>Current Inventory <br>(CI)</strong></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material used.');return false" onmouseout="hideTooltip()"><b>Used(U)</a></b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material wasted.');return false" onmouseout="hideTooltip()"><b>Wasted(W)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total used material (Used + Wasted)');return false" onmouseout="hideTooltip()"><b>Total Used<br/>(TU=U+W)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total used material (Used + Wasted)');return false" onmouseout="hideTooltip()"><b>Remaining Inv.<br/>(CI - TU)</b></span></td>
		<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Status');return false" onmouseout="hideTooltip()"><b>Status</b></span></td>
		<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Deplete the current material');return false" onmouseout="hideTooltip()"><b>Deplete</b></span></td>
		
						</tr>
						{assign var=raw_mat_count value=0}
						{assign var=pack_mat_count value=0}
						{assign var=label_mat_count value=0}
						{assign var=row_count value=0}
						{assign var=checkMaterialChange value=0}
						
						{foreach from=$batch_mat item=batch_material}
						{if $batch_material.material_type eq 'P' and  $pack_mat_count eq 0}	
						<tr bgcolor="#cc99ff">
							<td colspan="13"><b>Packaging Materials</b></td>
						</tr>
						{assign var=pack_mat_count value=$pack_mat_count+1}
						{elseif ($batch_material.material_type eq 'R' or $batch_material.material_type eq 'G') and $raw_mat_count eq 0}
						<tr bgcolor="#cc99ff">
							<td colspan="13"><b>Raw Materials</b></td>
						</tr>
						{assign var=raw_mat_count value=$raw_mat_count+1}
						{elseif $batch_material.material_type eq 'L' and  $label_mat_count eq 0}
						<tr bgcolor="#cc99ff">
							<td colspan="13"><b>Label Materials</b></td>
						</tr>
						{assign var=label_mat_count value=$label_mat_count+1}
						{/if}
						{if $batch_material.mat_code eq 'N/A'}
						<tr bgcolor="{$batch_material.bgcolor}">
							<td><input type="checkbox" name="rad_button[]" id="rad_button{$row_count}" value="" disabled="true" onclick="return false"></td>
							<td style="text-align:right;">
								{if $checkMaterialChange ne $batch_material.mat_master_id} 
								{$batch_material.mat_master_id}
								{/if}
							    <input type="hidden" value="{$batch_material.mat_master_id}" id="mat_master_id{$row_count}" name="mat_master_id{$row_count}">

							    <input type="hidden" name="scf{$row_count}" id="scf{$row_count}" value="{if $batch_material.specific_gravity gt 0}{$batch_material.specific_gravity}{else}{$batch_material.conversion_factor}{/if}" />

							</td>
							<td>
							    <input type="hidden" name="material_type{$row_count}" id="material_type{$row_count}" value="{$batch_material.material_type}" />
							    {if $checkMaterialChange ne $batch_material.mat_master_id} 
							    {$batch_material.mat_name|wordwrap:40:"<br/>"}
							    &nbsp;<a href="../uploads/files/back_label/{$batch_material.pdf_path}" target="_blank">
								{if $batch_material.pdf_path} ({$batch_material.revision_no}){/if}</a>
							    {/if}
							</td>
							<td nowrap="true" style="text-align:right;">
							{if $checkMaterialChange ne $batch_material.mat_master_id} 
								<input type="text" name="bom_qty_per_item{$row_count}" id="bom_qty_per_item{$row_count}" value="{$batch_material.bom_qty_per_item}"  readonly="" size="9" style="text-align:right;"/>
								<input type="hidden" name="bom_qty_per_item_hidden{$row_count}" id="bom_qty_per_item_hidden{$row_count}" value="{$batch_material.bom_qty_per_item}"  size="9"/>
								{section name=unit loop=$units}
										{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
											{$units[unit].name}
										{/if}
								{/section}
							{/if}
							{php}
							  // $myvar = $this->get_template_vars('batch_material'); print_r($myvar);
							{/php}
							</td>
							<td style="text-align:right;">N/A</td>
							<td>{if $batch_material.po_number ne ''}<a href="../purchaseorder/po_edit.php?po_id={$batch_material.po_id}&vendor_id={$batch_material.vendor_id}" target="_BLANK">{$batch_material.po_number}</a>{else}N/A{/if}</td>
							<td style="text-align:right;">N/A<input type="hidden" value="" id="mat_code{$row_count}" name="mat_code{$row_count}"></td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">{$batch_material.qc_status_lable}</td>
							<td style="text-align:center;">N/A</td>
						</tr>
						{else}
							{if $batch_material.total_available gt 0 }
							<tr bgcolor="{$batch_material.bgcolor}" id="{$row_count}" {if $batch_material.short_or_excess le 0 && $batch_material.record_exist eq 'Y' && $error_str ne ''}style='background-color:red'{/if}>
								<td>
								<input type="checkbox" {$batch_material.material_qc_pending} name="rad_button{$row_count}" id="rad_button{$row_count}" class="{$batch_material.mat_master_id}" value="{$batch_material.mat_code}" onclick="return false" {if $batch_material.record_exist eq 'Y'}checked='true'{/if} />
								{if $batch_material.reason neq ''}
								    <a href="javascript:openReason({$row_count})">Reason</a>
								{/if}
								<input type="hidden" id="reasontoselect{$row_count}" name="reasontoselect{$row_count}" value="{$batch_material.reason}" />
								<input type="hidden" name="label_category{$row_count}" id="label_category{$row_count}" value="{$batch_material.mcmid}"></td>
								<td style="text-align:right;">
									{if $checkMaterialChange ne $batch_material.mat_master_id} 
									{$batch_material.mat_master_id}
									{/if}
									<input type="hidden" name="mat_master_id{$row_count}" id="mat_master_id{$row_count}" value="{$batch_material.mat_master_id}" />

<input type="hidden" name="scf{$row_count}" id="scf{$row_count}" value="{if $batch_material.specific_gravity gt 0}{$batch_material.specific_gravity}{else}{$batch_material.conversion_factor}{/if}" />

								</td>
								<td nowrap="true">
								<input type="hidden" name="material_type{$row_count}" id="material_type{$row_count}" value="{$batch_material.material_type}" />
								{if $checkMaterialChange ne $batch_material.mat_master_id} 
									{$batch_material.mat_name|wordwrap:40:"<br/>"}&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/{$batch_material.pdf_path}')">
									{if $batch_material.pdf_path} ({$batch_material.revision_no}){/if}</a>
								{/if}
								<input type="hidden" name="mat_name{$row_count}" id="mat_name{$row_count}" value="{$batch_material.mat_name}" />
								</td>
								<td nowrap="true" style="text-align:right;">
								{if $checkMaterialChange ne $batch_material.mat_master_id} 
									<input type="text" name="bom_qty_per_item{$row_count}" id="bom_qty_per_item{$row_count}" value="{$batch_material.bom_qty_per_item}"  readonly="" size="9" style="text-align:right;"/>
									{section name=unit loop=$units}
										{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
											{$units[unit].name}
										{/if}
									{/section}
								{else}
								<input type="hidden" name="bom_qty_per_item{$row_count}" id="bom_qty_per_item{$row_count}" value="{$batch_material.bom_qty_per_item}" />
								{/if}
									<input type="hidden" name="bom_qty_per_item_hidden{$row_count}" id="bom_qty_per_item_hidden{$row_count}" value="{$batch_material.bom_qty_per_item_hidden}"/>
									<input type="hidden" name="bom_qty_per_item_unit{$row_count}" id="bom_qty_per_item_unit{$row_count}" value="{$batch_material.bom_qty_per_item_unit}" size="9"/>
									
									<input type="hidden" name="bom_qty_per_item_unit_name{$row_count}" id="bom_qty_per_item_unit_name{$row_count}" value="{$batch_material.bom_qty_per_item_unit_name}"  readonly="" />
									<input type="hidden" name="bom_qty_per_item_unit_type{$row_count}" id="bom_qty_per_item_unit_type{$row_count}" value="{$batch_material.bom_qty_per_item_unit_type}"  readonly="" />
								
								</td>
								<td nowrap="true" style="text-align:right;">
								{if $checkMaterialChange ne $batch_material.mat_master_id} 	
									<input type="text" name="qty_to_run_batch{$row_count}" id="qty_to_run_batch{$row_count}" value="{if $batch_material.qty_to_run_batch eq ""}{assign var=qty_to_run_batch value=$batch_material.bom_qty_per_item*$basic_info.item_qty}{$qty_to_run_batch}{else}{$batch_material.qty_to_run_batch}{/if}" readonly="" size="10" style="text-align:right;" />&nbsp;
									{section name=unit loop=$units}
										{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
											{$units[unit].name}
										{/if}
									{/section}
								{else}
								<input type="hidden" name="qty_to_run_batch{$row_count}" id="qty_to_run_batch{$row_count}" value="{if $batch_material.qty_to_run_batch eq ""}{assign var=qty_to_run_batch value=$batch_material.bom_qty_per_item*$basic_info.item_qty}{$qty_to_run_batch}{else}{$batch_material.qty_to_run_batch}{/if}"/>	
								{/if}
								<input type="hidden" name="qty_to_run_batch_unit{$row_count}" id="qty_to_run_batch_unit{$row_count}" value="{$batch_material.bom_qty_per_item_unit}"/>
								
								</td>
								<td>
								<a class="thickbox" href="../batch_production/batch_material_usage.php?material_code={$batch_material.mat_code}&amp;batch_id={$basic_info.pbid}&amp;batch_code={$basic_info.batch_code}&amp;material_receive_id={$batch_material.mrid}&amp;material_id={$batch_material.material_master_id}&amp;delivery_id={$batch_material.delivery_receiver_id}&amp;height=250&amp;width=400">
								{$batch_material.mat_code}
								</a>&nbsp;
								<a title="Unit Conversion Calculator" onclick="window.open('../unit_conversion/unit_calculator.php?material_code={$batch_material.mat_code}&fromQty={$batch_material.total_available}&fromMaterialUnit={$batch_material.inventory_qty_unit}&specific_gravity={$batch_material.specific_gravity}&toMaterialUnit={$batch_material.bom_qty_per_item_unit}','unitCalculator','width=500,height=250')"><img src="../uploads/images/calculator.png" /></a>
								<input type="hidden" name="mat_code{$row_count}" id="mat_code{$row_count}" value="{$batch_material.mat_code}" /></td>
								<td style="text-align:right;">{$batch_material.total_available}<input type="hidden" name="inventory_qty{$row_count}" id="inventory_qty{$row_count}" value="{$batch_material.total_available}" size="11" />&nbsp;
								{section name=unit loop=$units}
								{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
								{$units[unit].name}
								{/if}
								{/section}
								<input type="hidden" name="total_available{$row_count}" id="total_available{$row_count}" value="{$batch_material.total_available}"  size="9"/>
								<input type="hidden" name="inv_unit_type{$row_count}" id="inv_unit_type{$row_count}" value="{$batch_material.inv_unit_type}"  size="9"/>
								<input type="hidden" name="inventory_unitType{$row_count}" id="inventory_unitType{$row_count}" value="{$batch_material.inventory_unitType}"  size="9"/>
								</td>
								<td style="text-align:right;">
									<input type="text" {$batch_material.material_qc_pending} name="used_qty{$row_count}" id="used_qty{$row_count}" value="{$batch_material.used_qty|string_format:"%.3f"}" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity({$row_count},event);" />&nbsp;
									{section name=unit loop=$units}
									{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
									{$units[unit].name}
									{/if}
									{/section}
								</td>
								<td style="text-align:right;">
									<input type="text" {$batch_material.material_qc_pending} name="wasted_qty{$row_count}" id="wasted_qty{$row_count}" value="{$batch_material.wasted_qty|string_format:"%.3f"}" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity({$row_count},event);" />&nbsp;
									{section name=unit loop=$units}
									{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
									{$units[unit].name}
									{/if}
									{/section}
								</td>
								
								<td nowrap="true" style="text-align:right;">
									<input type="text" {$batch_material.material_qc_pending} name="total_used_qty{$row_count}" id="total_used_qty{$row_count}" value="{$batch_material.total_used_qty|string_format:"%.3f"}" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity({$row_count},event);" readonly />&nbsp;
									{section name=unit loop=$units}
									{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
									{$units[unit].name}
									{/if}
									{/section}
								</td>
								<td nowrap="true" style="text-align:right;">
									<input type="text" {$batch_material.material_qc_pending} name="total_remaining_qty{$row_count}" id="total_remaining_qty{$row_count}" value="{$batch_material.total_remaining_qty|string_format:"%.3f"}" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity({$row_count},event);" readonly />&nbsp;
									{section name=unit loop=$units}
									{if $units[unit].id eq $batch_material.bom_qty_per_item_unit or $units[unit].name eq $batch_material.bom_qty_per_item_unit}
									{$units[unit].name}
									{/if}
									{/section}
								</td>
								<td align="center">
									{$batch_material.qc_status_lable}
								</td>
								<td align="center">
									{if $batch_material.total_available le 0}
									Depleted
									{else}
										{if $batch_material.material_qc_pending eq ""}
										<input type="checkbox" name="consumed_material[]" value="{$batch_material.mat_code}" title="Check this box to consume material {$batch_material.mat_code}"/>
										{else}
										N/A
										{/if}
									{/if}
								</td>
							</tr>
							{assign var=checkMaterialChange value=$batch_material.mat_master_id}
							{/if}
						{/if}
						{assign var=row_count value=$row_count+1}
						
						{/foreach}
						
						<input type="text" name="number_of_row" id="number_of_row" value="{$row_count}" style="visibility: hidden;"/>
						<input type="text" name="back_number_of_row" id="back_number_of_row" value="" style="visibility: hidden" />
						<input type="text" name="back_room" id="back_room" value="" style="visibility: hidden;"/>
						<input type="text" name="back_from_date" id="back_from_date" value="" style="visibility: hidden;"/>
						<input type="text" name="back_to_date" id="back_to_date" value="" style="visibility: hidden;"/>
						<input type="text" name="back_processing_line_id" id="back_processing_line_id" value="" style="visibility: hidden;"/>
						<input type="text" name="back_qty_per_pallet" id="back_qty_per_pallet" value="" style="visibility: hidden;"/>
						<input type="text" name="back_generalNote" id="back_generalNote" value="" style="visibility: hidden;"/>
					</table>
					{/if}
					</div>
				</fieldset>
				<br>
				<fieldset><legend>Final Material List</legend>
					<div><table width="100%" cellpadding="0" cellspacing="0">
						<tr>
							<td id="short_mat_list_id" align="center">&nbsp;</td>
						</tr>
					</table></div>
				</fieldset>
				{if $smarty.request.batch_id}
				<script language="JavaScript">
					waitAndShowLoadingImage('short_mat_list','short_mat_list_id');
				</script>
				{/if}
				<fieldset>
					<legend>Process Room Scheduling Check</legend>
					<table width="100%">
					<tr>
						<td width="100%"><table width="100%">
						<tr>
							<td colspan="2" class="txt_under_td"> Process Room Location:
							<select name="room_id" id="room_id" {if $batch_status_completed eq '5'}disabled="disabled"{/if}>
								<option value="">Select Room</option>
	{foreach from=$inventory_room item=k name=inventory_room}
		<option value="{$k.id}" {if $k.id eq $sql_batch_room.room_id}selected{/if}>&nbsp;{$k.room_name}</option>
	{/foreach}
							</select>
							{if $batch_status_completed neq '5'}
							&nbsp;&nbsp;<a href="../ajax/batch_processing.php?action_type=all_room_location&TB_iframe=true&height=400&width=700&keepThis=true" class="thickbox">LookUp</a>{/if}</td>
							<td class="txt_under_td">
								 Processing Line:
							<select name="processing_line_id" id="processing_line_id" {if $batch_status_completed eq '5'}disabled="disabled"{/if}>
								<option value="">Select Line</option>
	{foreach from=$processing_line item=k name=processing_line}
		<option value="{$k.id}" {if $k.id eq $sql_batch_room.processing_line_id}selected{/if}>&nbsp;{$k.name}</option>
	{/foreach}
							</select>
								
							</td>
							<td class="txt_under_td">
								Qty per Pallet : <input type="text" name="qty_per_pallet" id="qty_per_pallet" maxlength="7" onkeyup="javascript: return calculate_pallet_tags();" value="{if $sql_batch_room.qty_per_pallet eq 0}{if isset($basic_info.item_qty)}{$basic_info.item_qty}{else}1{/if}{else}{$sql_batch_room.qty_per_pallet}{/if}" />
								No. of Tags : <input type="text" name="no_of_tags" id="no_of_tags" value="{if $sql_batch_room.no_of_tags eq 0}1{else}{$sql_batch_room.no_of_tags}{/if}" readonly="true"/>
								<input type="button" onclick="javascript: return print_pallet_tags();" value="Print Pallet Tag" />
							</td>
						</tr>
						<tr>
							<td width="281" class="txt_under_td">From Date:
							<input {if $batch_status_completed eq '5'}readonly="readonly"{/if} name="schedule_start_time" id="schedule_start_time" value="{if $sql_batch_room.schedule_start_time}{$sql_batch_room.schedule_start_time|date_format:'%m-%d-%Y'} {$am}{/if}" type="text" class="" size="15" {if $batch_status_completed neq '5'}onfocus="javascript:showCalendar('schedule_start_time','schedule_start_time');"{/if}/>{if $batch_status_completed neq '5'}<a href="#" onClick="javascript:showCalendar('schedule_start_time','button1');"  onmouseover="javascript:showCalendar('schedule_start_time','button1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a>{/if}				
							</td>
							<td width="289" class="txt_under_td">To Date:<input name="schedule_end_time" id="schedule_end_time" value="{if $sql_batch_room.schedule_end_time}{$sql_batch_room.schedule_end_time|date_format:'%m-%d-%Y'} {$pm}{/if}" type="text" class="textarea_text" size="15" {if $batch_status_completed eq '5'}readonly="readonly"{/if} {if $batch_status_completed neq '5'}onfocus="javascript:showCalendar('schedule_end_time','schedule_end_time');"{/if}/>{if $batch_status_completed neq '5'}<a href="#" onClick="showCalendar('schedule_end_time','button2');" onmouseover="showCalendar('schedule_end_time','button2')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="button2" alt="Click Here to Pick up the date" /></a>{/if}</td>
						</tr>
					</table></td>
					<td width="38%">&nbsp;</td>
				</tr>
			</table>
		</fieldset>
		<fieldset>
		<table width="100%">
			<tr>
				<td align="center">{include file="general/general_notes.tpl"}</td>
			</tr>
		</table>
		<br />
		<fieldset>
			<legend>Action</legend>
			<table width="100%">
				<tr>
					<td width="45%" align="right">
<input type="button" id="btnValidate" name="btnValidate" value=" Validate " onClick="javascript: return recalculate_form();">
					{if $smarty.request.batch_id}
						<input type="button" name="btnCancel" value=" Cancel Batch" onclick="javascript: unbind_event();cancel_form();" />
						<input type="button" name="btnEdit" value=" Save " onclick="javascript: unbind_event();return edit_form();" />
						<input type="button" name="btnFinish" id="btnFinish" value=" Finish " onclick="javascript: unbind_event();plan_batch_check();">
					{else}
						<input type="button" id="btnMat" name="btnMat" value=" Save " onClick="javascript: unbind_event();return submit_form();">
						<img id="load_plan_n_save" src="../templates/images/ajax_loader_batch.gif" style="display: none;">
					{/if}
					</td><td width="55%" align="left"></td>
				</tr>
			</table>
		</fieldset>
	</fieldset>
	</td>
</tr>
</table>
<input id="all_batch_codes" type="hidden" value="{$all_batch_codes}" />
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.planeBatch  title=$title}
