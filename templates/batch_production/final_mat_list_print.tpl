<script type="text/javascript" src="{$smarty.config.ajax}/ajax.js"></script> 
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/mkTime_date.tpl"}
{include file="js/converter_js.tpl"}
{include file="js/plan_batch_js.tpl"}
{capture name=planeBatch}
<Title>Print</title>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
<input type="hidden" name="mode" id="mode"/>
<table width="100%" cellpadding="3" cellspacing="3">
<tr>
	<td></td>
</tr>
<tr>
	<td id="plan_batch_info_id">
		<br>
		<fieldset>
			<legend><b>Basic Information Check</b></legend>
			<table width="100%" cellpadding="3" cellspacing="3">
				<tr>
					<td class="txt_under_td">Item:&nbsp;{$item_details.item} {$item_details.item_size}&nbsp;{$item_details.name}</td>
					<td class="txt_under_td">Item Code:&nbsp;{$item_details.item_number}</td>
					<td class="txt_under_td">Batch Code:&nbsp;{$basic_info.batch_code}</td>
					<td class="txt_under_td">Qty to Manufacture:&nbsp;{$basic_info.item_qty}</td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4" align="center"><table width="100%">
						<tr>
							<td align="center" colspan="4"><hr width="100%" /></td>
						</tr>
						<tr>
							<td align="left" class="txt_under_td">Item Size:&nbsp;{$item_details.item_size}&nbsp;&nbsp;{$item_details.name}</td>
							<td align="right" class="txt_under_td">Bonus pills/extra free:&nbsp;{if $basic_info.bonus_qty eq ''}0{else}{$basic_info.bonus_qty}{/if}(%)&nbsp;&nbsp;{$item_details.name}</td>
							<td align="center" class="txt_under_td">Final Item Size:&nbsp;{$basic_info.final_item_size}&nbsp;&nbsp;{$item_details.name}</td>
							<td class="txt_under_td">Wastage Tolerance:&nbsp;{if $basic_info.wastage_tolerance eq ''}0{else}{$basic_info.wastage_tolerance}{/if} (%)</td>
						</tr>
					</table></td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
			</table>
			</fieldset>
			<fieldset><legend><b>Final Material List</b></legend>
				<div><table width="100%" cellpadding="0" cellspacing="0" border=0>
					<tr>
						<td id="short_mat_list_id" align="center">
							<table width="100%" id="tab1" cellspacing="2" cellpadding="3">
							<tr bgcolor="#999999">
								<td nowrap="true"><b>Mat Id</b></td>
								<td nowrap="true"><b>Material Name</b></td>
								<td nowrap="true"><b>BOM Qty</b></td>
								<td nowrap="true"><b>Qty Required</b></td>
								<td nowrap="true"><b>Material Code</b></td>
								<td nowrap="true"><b>Location ID</b></td>
								<td nowrap="true"><b>Inventory</b></td>
								<td nowrap="true"><b>Pick</b></td>
								<td nowrap="true"><b>Balance</b></td>
							</tr>
							{*section name=finallist  loop=$final_batch_material_list*}
							{foreach from=$final_batch_material_list item=final_list name=list}
							<tr >
							
								<td nowrap="true">{$final_list.material_id}</td>
								<td nowrap="true">{$final_list.material_name}</td>
								<td nowrap="true">{$final_list.bom_qty_per_item} {$final_list.bom_UnitName} </td>

								<td nowrap="true">{$final_list.inventory_required} {$final_list.bom_UnitName}</td>

								<td nowrap="true">{$final_list.material_code}</td>
								<td nowrap="true">{$final_list.loc_id_num}</td>
								<td nowrap="true">{$final_list.inventory_qty} {$final_list.inventory_UnitName}</td>
								<td nowrap="true">{$final_list.used}  {$final_list.bom_UnitName}</td>
								<td nowrap="true">{$final_list.balance} {$final_list.inventory_UnitName}</td>
							</tr>
							{/foreach}
							{*/section*}
							</table>
						</td>
					</tr>
				</table></div>
			</fieldset>
			<br>
			<br>
			<fieldset><legend><b>Process Room Scheduling</b></legend>
				<div><table width="100%" align="center" cellpadding="2" cellspacing="3" border="0">
					<tr>
						<td colspan="2" class="txt_under_td">Process Room Location: Room {$sql_batch_room.room_name}
						</td>
					</tr>
					<tr>
						<td class="txt_under_td" align="left">From Date & Time:
						{if $sql_batch_room.schedule_start_time}
							{$sql_batch_room.schedule_start_time|date_format:'%m-%d-%Y'}
						{/if}
						</td>
						<td class="txt_under_td" align="right">To Date & time: 
						{if $sql_batch_room.schedule_end_time}
							{$sql_batch_room.schedule_end_time|date_format:'%m-%d-%Y'}
						{/if}</td>
					</tr>
				</table></div>
			</fieldset>
			<br />
			<fieldset>
			<table width="100%">
				<tr>
					<td align="center">{include file="general/general_notes.tpl" mode="print"}</td>
				</tr>
			</table>
			<br />
		</fieldset></td>
	</tr>
</div>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.planeBatch  title=$title}
{literal}
<script language="JavaScript">
	printOption();
</script>
{/literal}
