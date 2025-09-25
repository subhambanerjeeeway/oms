<script type="text/javascript" src="{$smarty.config.ajax}/ajax.js"></script>
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/mkTime_date.tpl"}
{include file="js/package_batch_js.tpl"}
{include file="js/package_batch_js.tpl"}
</script>

{capture name=batchProduction}
{foreach from=$label_info item=labels_info}
{/foreach}
{foreach from=$basic_info item=basic_info}
{/foreach}

<form name="frmBatch" id="frmBatch" action="{$smarty.server.PHP_SELF}" method="post">
<input type="hidden" name="room_no" id="room_no" value="" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="demo" id="demo" value="0" />
<input type="hidden" name="batch_id" id="batch_id" value="{$smarty.request.batch_id}" />
<input type="hidden" name="room_status" id="room_status" value="" />
{include file="batch_production/path_chain.tpl" page_present=5}
<div align="center" class="txtBlackbold">Current Item Code "{$basic_info.item_number}"</div>
   {assign var=count value=0}
   {assign var=x value=1}
	<fieldset><legend><span class="txtblue">Basic Information</span></legend>
		<table width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style="text-align:left;">
			<tr>
				<td class="txtBlackbold_normal" width="13%">Item:</td>
				<td width="30%">{$basic_info.item}</td>
				<td width="14%">&nbsp;</td>
				<td>&nbsp;</td>
				<td class="txtBlackbold_normal" width="14%">Batch Code:</td>
				<td>{$basic_info.batch_code}</td>
			</tr>
			<tr>
				<td class="txtBlackbold_normal">Item Size:</td>
				<td>{$basic_info.item_size}</td>
				<td class="txtBlackbold_normal">Bonus pills/extra free:</td>
				<td>{$basic_info.bonus_qty}%</td>
				<td class="txtBlackbold_normal">Final Item Size:</td>
				<td>{$basic_info.final_item_size}</td>
			</tr>
			<tr>
				<td class="txtBlackbold_normal">Qty to Manufacture:</td>
				<td>{$basic_info.item_qty}</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td class="txtBlackbold_normal">Wastage Tolerance:</td>
				<td>{$basic_info.wastage_tolerance}%</td>
			</tr>
		</table>
	</fieldset>
	<br/>
	{*Batch Quantity Check start*}
	<fieldset style="display:none;" ><legend><span class="txtblue">Batch Quantity Check</span></legend>
	<div id="all_material" align="center">
	{if $smarty.request.batch_id}
	<table width="100%" id="tab1">
		<tr>
			<td colspan="10">Your Selected Item Code: <span class="txtBlue">{$basic_info.item_number}</span></td>
		</tr>
		<tr bgcolor="#999999">
			<td nowrap="true"><strong>Mat Id</strong></td>
			<td nowrap="true"><strong>Material Name</strong></td>
			<td nowrap="true"><strong>Material Code</strong></td>
			<td nowrap="true"><strong>Exp. Date</strong></td>
			<td nowrap="true"><strong>Inventory</strong></td>
			<td nowrap="true"><strong>Pending QC</strong></td>
			<td nowrap="true"><strong>Pending Receive</strong></td>
			<td nowrap="true"><strong>BOM QTY Per Item</strong></td>
			<td nowrap="true"><strong>QTY To Run Batch</strong></td>
			<td nowrap="true"><strong>Shortfall/excess</strong></td>
		</tr>
		{assign var=raw_mat_count value=0}
		{assign var=pack_mat_count value=0}
		{assign var=label_mat_count value=0}
		{assign var=row_count value=0}

		{foreach from=$batch_mat item=batch_material}
		{if $batch_material.material_type eq 'P' and  $pack_mat_count eq 0}	
		<tr bgcolor="#cc99ff">
			<td colspan="10"><b>Packaging Materials</b></td>
		</tr>
		{assign var=pack_mat_count value=$pack_mat_count+1}
		{elseif ($batch_material.material_type eq 'R' or $batch_material.material_type eq 'G') and $raw_mat_count eq 0}
		<tr bgcolor="#cc99ff">
			<td colspan="10"><b>Raw Materials</b></td>
		</tr>
		{assign var=raw_mat_count value=$raw_mat_count+1}
		{elseif $batch_material.material_type eq 'L' and  $label_mat_count eq 0}
		<tr bgcolor="#cc99ff">
			<td colspan="10"><b>Label Materials</b></td>
		</tr>
		{assign var=label_mat_count value=$label_mat_count+1}
		{/if}
		<tr id="{$row_count}">
			<td><input type="hidden" name="label_category{$row_count}" id="label_category{$row_count}" value="{$batch_material.mcmid}"><input type="checkbox" name="rad_button{$row_count}" id="rad_button{$row_count}" value="{$batch_material.mat_code}" checked="true">{$batch_material.mat_master_id}<input type="hidden" name="mat_master_id{$row_count}" id="mat_master_id{$row_count}" value="{$batch_material.mat_master_id}" /></td>
			<td><input type="hidden" name="material_type{$row_count}" id="material_type{$row_count}" value="{$batch_material.material_type}" />{$batch_material.mat_name}<input type="hidden" name="mat_name{$row_count}" id="mat_name{$row_count}" value="{$batch_material.mat_name}" /></td>
			<td>{$batch_material.mat_code}<input type="hidden" name="mat_code{$row_count}" id="mat_code{$row_count}" value="{$batch_material.mat_code}" /></td>
			<td>{if $batch_material.exp_date ne ''}{$batch_material.exp_date|date_format:"%m-%d-%y"}{else}Not Specified{/if}</td>
			<td>{$batch_material.inventory_qty}<input type="hidden" name="inventory_qty{$row_count}" id="inventory_qty{$row_count}" value="{$batch_material.inventory_qty}" size="11" />&nbsp;{$batch_material.inventory_qty_unit}<input type="hidden" name="inventory_qty_unit{$row_count}" id="inventory_qty_unit{$row_count}" value="{$batch_material.inventory_qty_unit}"  size="9"/></td>
			<td><input type="text" name="qc_qty{$row_count}" id="qc_qty{$row_count}" value="{$batch_material.qc_qty}" readonly=""  size="11"/></td>
			<td><input type="text" name="pending_receive_qty{$row_count}" id="pending_receive_qty{$row_count}" value="{$batch_material.pending_receive_qty}" readonly="" size="11"/></td>
			<td nowrap="true">
			<input type="text" name="bom_qty_per_item{$row_count}" id="bom_qty_per_item{$row_count}" value="{$batch_material.bom_qty_per_item}"  readonly="" size="9"/>
			<input type="hidden" name="bom_qty_per_item_unit{$row_count}" id="bom_qty_per_item_unit{$row_count}" value="{$batch_material.bom_qty_per_item_unit}" size="9"/>{$batch_material.bom_qty_per_item_unit}
			</td>
			<td nowrap="true"><input type="text" name="qty_to_run_batch{$row_count}" id="qty_to_run_batch{$row_count}" value="{$batch_material.qty_to_run_batch}" readonly="" size="15" />&nbsp;{$batch_material.qty_to_run_batch_unit }<input type="hidden" name="qty_to_run_batch_unit{$row_count}" id="qty_to_run_batch_unit{$row_count}" value="{$batch_material.qty_to_run_batch_unit}"/></td>
			<td nowrap="true"><input type="text" name="short_or_excess{$row_count}" id="short_or_excess{$row_count}" value="{$batch_material.short_or_excess}" readonly="" size="12" maxlength="12"/>
			{$batch_material.short_or_excess_unit}
			<input type="hidden" name="short_or_excess_unit{$row_count}" id="short_or_excess_unit{$row_count}" value="{$batch_material.short_or_excess_unit}"/></td>
		</tr>	
		{assign var=row_count value=$row_count+1}
		{/foreach}
		<input type="hidden" name="number_of_row" id="number_of_row" value="{$row_count}" />
	</table>
	{/if}
	</div>
	</fieldset>
	<br>
	<fieldset><legend><span class="txtblue">Final Material List</span></legend>
		<div><table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<td id="short_mat_list_id" align="center">&nbsp;</td>
			</tr>
		</table></div>
	</fieldset>
	<script language="JavaScript">
		waitAndShowLoadingImage('short_mat_list','short_mat_list_id');
	</script>
	{*Batch Quantity Check end*}
	<br/>
	<div ID="demodiv" style="left:" class="demo_div_layer">
		<table width="100%">
			<tr>
				<td width="89%" id="headerTD" class="txt_under_td" align="center">
			</td>
				<td width="11%" valign="top"><a href="#" onclick="javascript: closeToggleBox();">X Close</a></td>
			</tr>
			<tr>
				<td colspan="3" height="4px"></td>
			</tr>
			<tr>
				<td id="ID1" colspan="3"></td>
			</tr>
			<tr>
				<td id="" colspan="3"><div id="chk_room"></div></td>
			</tr>
		</table>
	</div>
	<div id="chk_room"></div>
	<br />
	<br>
	<fieldset><legend>Process Room Scheduling</legend>
		<div><table width="100%">
			<tr>
				<td width="62%"><table width="100%">
					<tr>
						<td colspan="3" class="txt_under_td">Process Room Location:
						<select name="room_id" id="room_id">
							<option value="">Select Room</option>
							<option value="1" {if $room_id eq 1}selected{/if}>Room 1</option>
							<option value="2" {if $room_id eq 2}selected{/if}>Room 2</option>
							<option value="3" {if $room_id eq 3}selected{/if}>Room 3</option>
							<option value="4" {if $room_id eq 4}selected{/if}>Room 4</option>
							<option value="5" {if $room_id eq 5}selected{/if}>Room 5</option>
							<option value="6" {if $room_id eq 6}selected{/if}>Room 6</option>
							<option value="7" {if $room_id eq 7}selected{/if}>Room 7</option>
						</select></td>
					</tr>
					<tr>
						<td width="281" class="txt_under_td">From Date & Time:
						<input name="schedule_start_time" id="schedule_start_time" value="{if $batch_room.schedule_start_time}{$batch_room.schedule_start_time|date_format:'%m-%d-%Y'} {$am}{/if}" type="text" class="" size="15" onblur="ValidateForm_date('schedule_start_time');"     onfocus="javascript:showCalendar('schedule_start_time','schedule_start_time');"/><a href="#" onClick="javascript:showCalendar('schedule_start_time','button1');"  onmouseover="javascript:showCalendar('schedule_start_time','button1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a>
										
						</td>
						<td width="289" class="txt_under_td">To Date & time:<input name="schedule_end_time" id="schedule_end_time" value="{if $batch_room.schedule_end_time}{$batch_room.schedule_end_time|date_format:'%m-%d-%Y'} {$pm}{/if}" type="text" class="textarea_text" size="15" onblur="ValidateForm_date('schedule_end_time');"  onfocus="javascript:showCalendar('schedule_end_time','schedule_end_time');"/><a href="#" onClick="showCalendar('schedule_end_time','button2');" onmouseover="showCalendar('schedule_end_time','button2')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="button2" alt="Click Here to Pick up the date" /></a></td>
					</tr>
				</table></td>
				<td width="38%"><div id="again_chk" style="display:none;"></div></td>
			</tr>
		</table></div>
	</fieldset>
	<br />
	<fieldset>
	<table width="100%">
		<tr>
			<td align="center">{include file="general/general_notes.tpl"}</td>
		</tr>
	</table>
	<br />
	<table width="100%">
		<tr>
			<td align="center">
			<fieldset><legend>Action</legend>
			&nbsp;<input type="button" name="back" value="Back" onclick="javascript: location.href='pre_production.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D2'" />&nbsp;
			{if $smarty.request.mode eq "edit"}
				<input type="button" name="btnReplan" value="Edit" onClick="javascript: edit_form();">
				&nbsp;<input type="button" name="btnReplan" value="Next" onClick="javascript: location.href='induction_page.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D4&sub_color=D41';">
			{else}
				<input type="button" name="btnReplan" value="Save" onClick="javascript: submit_form();">
			{/if}
			</fieldset></td>
		</tr>
	</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.batchProduction  title=$title}

