<script type="text/javascript" src="{$smarty.config.ajax}/ajax.js"></script> 
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/mkTime_date.tpl"}
{include file="js/converter_js.tpl"}
{include file="js/plan_batch_js.tpl"}
{capture name=planeBatch}


<form name="frmBatch" id="frmBatch" action="#" method="post" >
<input type="hidden" name="mode" id="mode"/>
<table width="100%" cellpadding="3" cellspacing="3">
<tr>
	<td>{include file="batch_production/path_chain.tpl" page_present=2}</td>
</tr>
<tr>
	<td id="plan_batch_info_id">
		<br>
		<fieldset>
		<legend>Basic Information</legend>
		<table width="100%" cellpadding="3" cellspacing="3">
			<tr>
				<td class="txt_under_td" width="5%">Item:</td>
				<td nowrap="true" width="20%">{$item_details.item} {$item_details.item_size}&nbsp;{$item_details.name}</td>
				<td width="25%">&nbsp;</td>
				<td width="25%">&nbsp;</td>
				<td class="txt_under_td" width="8%">Batch Code:</td>
				<td width="17%">{$basic_info.batch_code}</td>
			</tr>
			<tr>
				<td colspan="6">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="6" align="center"><table width="100%">
					<tr>
						<td align="center" colspan="6"><hr width="100%" /></td>
					</tr>
					<tr>
						<td colspan="2" align="left" class="txt_under_td">Item Size:&nbsp;{$item_details.item_size}&nbsp;&nbsp;{$item_details.name}</td>
						<td colspan="2" align="right" class="txt_under_td">Bonus pills/extra free:&nbsp;{if $basic_info.bonus_qty eq ''}0{else}{$basic_info.bonus_qty}{/if}(%)&nbsp;&nbsp;{$item_details.name}</td>
						<td align="center" colspan="2" class="txt_under_td">Final Item Size:&nbsp;{$basic_info.final_item_size}&nbsp;&nbsp;{$item_details.name}</td>
					</tr>
				</table></td>
			</tr>
			<tr>
				<td colspan="6">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="6" align="center"><table width="100%">
					<tr>
						<td align="center" colspan="6"><hr width="100%" /> </td>
					</tr>
					<tr>
						<td colspan="2" align="left" class="txt_under_td">Qty to Manufacture:&nbsp;{$basic_info.item_qty}</td>
						<td colspan="2" align="right" class="txt_under_td">Wastage Tolerance:&nbsp;{if $basic_info.wastage_tolerance eq ''}3{else}{$basic_info.wastage_tolerance}{/if}(%)</td>
						<td align="center" colspan="2">&nbsp;</td>
					</tr>
				</table></td>
			</tr>
		</table>
		</fieldset>
		<br>
		<fieldset><legend>Final Material List</legend>
		<div><table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<td align="center"><table width="100%" id="tab1" cellspacing="2" cellpadding="3">
					<tr bgcolor="#999999">
						<td nowrap="true"><b>Mat Id</b></td>
						<td nowrap="true"><b>Material Name</b></td>
						<td nowrap="true"><b>Inventory Required</b></td>
						<td colspan="7">&nbsp;</td>
					</tr>
					<tr id="<?=$mat_id?>">
						<td nowrap="true"><?=$mat_id?></td>
						<td nowrap="true"><?=$material_info['material_name']?></td>
						<td nowrap="true"><input type="text" name="qty_to_run_batch_final<?=$mat_id?>" id="qty_to_run_batch_final<?=$mat_id;?>" value="0" readonly="" size="15" /></td>
						<td colspan="7"><table width="100%" cellspacing="2" cellpadding="3">
							<tr>
								<td nowrap="true"><b>Material Code</b></td>
								<td nowrap="true"><b>Exp Date</b></td>
								<td nowrap="true"><b>Location ID</b></td>
								<td nowrap="true"><b>BOM Qty</b></td>
								<td nowrap="true"><b>Inventory</b></td>
								<td nowrap="true"><b>Used</b></td>
								<td nowrap="true"><b>Balance</b></td>
							</tr>
							<tr>
								<td><?=$result_info['material_code'];?></td>
								<td nowrap="true"></td>
								<td><font color="red"><?=$sql_location_info['loc_id_num']?></font></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
							</tr>
						</table></td>
					</tr>
				</table></td>
			</tr>
		</table></div>
		</fieldset>
		<br>
		{if $smarty.request.batch_id}
		<fieldset><legend>Label quantity Check</legend>
			<div><table width="40%" cellpadding="0" cellspacing="0">
				<tr>
					<td class="txt_under_td">Label quantity</td>
					<td>:</td>
					<td><input type="text" name="label_quantity" id="label_quantity" onmouseover="javascript:calculate_total_labels()" value="{$basic_info.item_qty}" disabled="true"></td>
				</tr>
				<tr>
					<td class="txt_under_td">Wastage Tolerance</td>
					<td>:</td>
					<td><input type="text" name="label_tolerance" id="label_tolerance" size="5" value="{ if $batch_label_info.label_tolerance ne ''}{$batch_label_info.label_tolerance}{else}4{/if}" onmouseover="javascript:calculate_total_labels()"/>%</td>
				</tr>
				<tr>
					<td class="txt_under_td">Total Labels</td>
					<td>:</td>
					<td><input type="text" name="requested_amt" id="requested_amt" size="5"  onmouseover="javascript:calculate_total_labels()" value="{$batch_label_info.requested_amt}"/></td>
				</tr>
			</table></div>
		</fieldset>
		{/if}
		<br>
		<fieldset><legend>Process Room Scheduling</legend>
			<div><table width="100%">
				<tr>
					<td width="62%"><table width="100%">
						<tr>
							<td colspan="3" class="txt_under_td">Process Room Location:
							<select name="room_id" id="room_id">
								<option value="">Select Room</option>
								<option value="1" {if $sql_batch_room.room_id eq 1}selected{/if}>Room 1</option>
								<option value="2" {if $sql_batch_room.room_id eq 2}selected{/if}>Room 2</option>
								<option value="3" {if $sql_batch_room.room_id eq 3}selected{/if}>Room 3</option>
								<option value="4" {if $sql_batch_room.room_id eq 4}selected{/if}>Room 4</option>
								<option value="5" {if $sql_batch_room.room_id eq 5}selected{/if}>Room 5</option>
								<option value="6" {if $sql_batch_room.room_id eq 6}selected{/if}>Room 6</option>
								<option value="7" {if $sql_batch_room.room_id eq 7}selected{/if}>Room 7</option>
							</select>
							&nbsp;&nbsp;<a href="javascript:void(0);" onclick="javascript:showAll(1,'all_room_location');">See LookUp</a></td>
						</tr>
						<tr>
							<td width="281" class="txt_under_td">From Date & Time:
							<input name="schedule_start_time" id="schedule_start_time" value="{if $sql_batch_room.schedule_start_time}{$sql_batch_room.schedule_start_time|date_format:'%m-%d-%Y'} {$am}{/if}" type="text" class="" size="15" onblur="ValidateForm_date('schedule_start_time');"     onfocus="javascript:showCalendar('schedule_start_time','schedule_start_time');"/><a href="#" onClick="javascript:showCalendar('schedule_start_time','button1');"  onmouseover="javascript:showCalendar('schedule_start_time','button1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a>
											
							</td>
							<td width="289" class="txt_under_td">To Date & time:<input name="schedule_end_time" id="schedule_end_time" value="{if $sql_batch_room.schedule_end_time}{$sql_batch_room.schedule_end_time|date_format:'%m-%d-%Y'} {$pm}{/if}" type="text" class="textarea_text" size="15" onblur="ValidateForm_date('schedule_end_time');"  onfocus="javascript:showCalendar('schedule_end_time','schedule_end_time');"/><a href="#" onClick="showCalendar('schedule_end_time','button2');" onmouseover="showCalendar('schedule_end_time','button2')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="button2" alt="Click Here to Pick up the date" /></a></td>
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
		<fieldset>
			<legend>Action</legend>
			<table width="100%">
				<tr>
					<td width="45%" align="right">
					{if $smarty.request.batch_id}
						{if $basic_info.batch_status_id le 4}
							<input type="button" name="btnEdit" value=" Back " onclick="javascript: window.location.href='plan_batch.php?batch_id={$smarty.request.batch_id}&mode=edit';" />
						{/if}
						{if $batch_label_info|@count gt 1}
							<input type="button" name="btnNext" value="Edit" onclick="javascript:return edit_request_label();" />
							&nbsp;&nbsp;<input type="button" name="Next" value="Next" onclick="javascript: location.href='batch_production.php?batch_id={$smarty.request.batch_id}&mode=edit&color=D2 &sub_color=D21'" />
						{else}
							<input type="button" name="btnNext" value="Request Label" onclick="javascript:return request_label();" />
						{/if}
					{else}
						<input type="button" name="btnMat" value=" Plan " onClick="javascript: return submit_form();">
					{/if}
					</td><td width="55%" align="left"></td>
				</tr>
			</table>
		</fieldset>
		</fieldset></td>
	</tr>
</div>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.planeBatch  title=$title}
