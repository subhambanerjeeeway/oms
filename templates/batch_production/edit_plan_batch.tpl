{capture name=planeBatch}
{foreach from=$basic_info item=basic_info}
{/foreach}
<fieldset><legend><span class="txtblue">Basic Information</span></legend>
		<table width="100%">
			<tr><td width="5%" class="txtBlackbold_normal">Item:</td><td width="18%">{$basic_info.item}</td>
			<td width="10%" class="txtBlackbold_normal">Target Qty:</td><td width="17%">{$basic_info.item_qty}</td>
			</tr>
			<tr>
			<td width="10%" class="txtBlackbold_normal">Batch Code:</td>
			<td width="17%">{$basic_info.batch_code}</td>
			<td width="14%" class="txtBlackbold_normal">Wastage Tolerance:</td>
			<td width="9%">0{$basic_info.wastage_tolerance}%</td>
			</tr>
		</table>
</fieldset>
<fieldset><legend><span class="txtblue">Batch Material Info</span></legend>
 <table width="100%" id="tab1">
	<tr bgcolor="#999999"><td>Mat Id</td><td>Material Name</td><td>Material Code</td><td>Inventory</td><td>Pending QC</td><td>Pending Receive</td><td>BOM QTY Per Item</td><td>QTY To Run Batch</td><td>Shortfall/excess</td></tr>
	{foreach from=$batch_material item=mat_info}
		<tr>
			<td>{$mat_info.mat_master_id}</td><td>{$mat_info.mat_name}</td><td>{$mat_info.mat_code}</td><td>{$mat_info.inventory_qty}</td><td>{$mat_info.qc_qty}</td><td>{$mat_info.pending_receive_qty}</td><td>{$mat_info.bom_qty_per_item}</td><td>{$mat_info.qty_to_run_batch}</td><td>{$mat_info.short_or_excess}</td>
		</tr>
	{/foreach}					
</table>
</fieldset>
<fieldset><legend><span class="txtblue">Batch Production Room Information</span></legend>
{foreach from=$production_room item=room_info}
{/foreach}
	<table width="100%">
		<tr>
			<td>Production Room Number</td><td>:</td><td>{$room_info.number}</td>
		</tr>
		<tr>
			<td>Production Start Date</td><td>:</td><td>{include file="date.tpl" date=$room_info.sechedule_start_datetime}</td>
		</tr>
		<tr>
			<td>Production Start Date</td><td>:</td><td>{include file="date.tpl" date=$room_info.schedule_end_datetime}</td>
		</tr>
	</table>
</fieldset>
<fieldset><legend><span class="txtblue">Action</span></legend>
<table width="100%">
	<tr><td align="right"><input type="button" name="btnMat" value=" Replan" onClick="javascript: location.href='plan_batch.php?page_action=batch&color=D2';"></td><td><input type="button" name="btnLabel" value=" Request Label" onClick="javascript: location.href='request_labels.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D2&mode={$smarty.request.mode}';"></td></tr>
</table>
</fieldset>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.planeBatch  title=$title}