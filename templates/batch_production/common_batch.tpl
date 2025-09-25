{include file="js/calendar_time_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{capture name=commonbatch}
<div align="center" id="ffh">
	<fieldset>
		<legend>Batch Search</legend>
		<form name="frm_common_batch" id="frm_common_batch" method="post" action="common_batch.php?batch_status={$smarty.request.batch_status}">
			<div name="frmCommon" id="frmCommon" action="common_batch.php" method="post">
			<input type="hidden" name="mode" id="mode" value="search" />
			<table width="90%" cellspacing="3" cellpadding="3" border="0" align="center">
				<tbody>
					<tr>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head"><input type="submit" value="Search" id="" />&nbsp;<input type="submit" name="viewall" value=" View All " ></td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Batch Code</strong></td>
						<td align="left" class="head"><div id="txtAreabatchcode" >
							<input type="text" name="batch_code" id="batch_code" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_batch_code','vendor_master','pbbi.batch_code',this.value,'batch_code','txtAreabatchcode','common_batch_search');">
							<input type="hidden"  id='batch_code_idval'  name='batch_code_idval' value="" />
							</div>
							<div id="search_batch_code" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Lot No.</strong></td>
						<td align="left" class="head"><div id="txtArealotno" >
							<input type="text" name="lot_no" id="lot_no" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_lot_no','vendor_master','pbbi.lot_no',this.value,'lot_no','txtArealotno','common_batch_search');">
							<input type="hidden"  id='lot_no_idval'  name='lot_no_idval' value="" />
							</div>
							<div id="search_lot_no" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Item Name</strong></td>
						<td align="left" class="head"><div id=txtArea >
							<input type="text" name="item" id="item" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_item_name','vendor_master','im.item',this.value,'item','txtArea','common_batch_search');">
							<input type="hidden"  id='item_idval'  name='item_idval' value="" />
							</div>
							<div id="search_item_name" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Item Code</strong></td>
						<td align="left" class="head"><div id="txtAreaItemcode" >
							<input type="text" name="item_number" id="item_number" class="txtboxs" AUTOCOMPLETE=OFF value="" onkeyup="specified_search_function(this.value,'searchitem_code','vendor_master','im.item_number',this.value,'item_number','txtAreaItemcode','common_batch_search');" >
							<input type="hidden"  id='item_number_idval'  name='item_number_idval' value="" />
							</div>
							<div id="searchitem_code" style="display:none;" class="tile"></div>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Material Code</strong></td>
						<td align="left" class="head">
							<input type="text" name="mat_code" id="mat_code" class="txtboxs"/>
						</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head"><strong>Batch Status</strong></td>
						<td align="left" colspan="3" class="head">
						<select name="batch_status" id="batch_status">
							<option value="0" {if $smarty.request.batch_status eq 0}selected{/if}>All</option>
							<option value="1" {if $smarty.request.batch_status eq 1}selected{/if}>Planned</option>
							<option value="5" {if $smarty.request.batch_status eq 5}selected{/if}>Finished</option>
							<option value="6" {if $smarty.request.batch_status eq 6}selected{/if}>Cancelled</option>
						</select>
						&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
					<tr>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head"><input type="submit" value="Search" id=""/>&nbsp;<input type="submit" name="viewall" value=" View All " ></td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" class="head">&nbsp;</td>
						<td align="left" colspan="3" class="head">&nbsp;</td>
					</tr>
				</tbody>
			</table>
		</form>
	</fieldset> 
</div>
<br>
<div>
	<fieldset>
		<legend>Batch List</legend>
		<table width="100%" border="0" cellpadding="3" cellspacing="3">
			<tr>
				<td colspan="15" align="center"><img src="/oms/templates/images/loadingAnimation.gif" id="loading" style="display:none"/></td>
			</tr>
			<tr>
				<td colspan="15" align="right" class="material_receiving_search_bar">{$paging}</td>
			</tr>
			<tr>
				<td colspan="15" id="planned_batch_list"><table width="100%" border="0" cellpadding="3" cellspacing="3">
					<tr>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=batch_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Batch Code</a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=item{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Item</a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=item_number{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Item Code</a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=item_qty{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}"><strong>Qty</strong></a></td>
						<td class="textarea_number_delimited"><a style="font-weight:bold;  font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=room_id{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Room #</a></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=schedule_start_time{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Start Date</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=status_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Status</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=lot_no{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Lot No.</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=expiry_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Expiry Date</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=modified_on{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Updated On</a></strong></td>
						<td class="textarea_number_delimited"><strong><a style="font-weight:bold; font-size:11px;" href="?row_per_page={$smarty.request.row_per_page}&order_by=modified_by{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&batch_status={$smarty.request.batch_status}">Updated By</a></strong></td>
					</tr>
					{if $all_batch}
						{foreach from=$all_batch item=all_batch_info}
							<tr>
								<td>
								{if $all_batch_info.batch_status_id eq 1}
									<a href="plan_batch.php?batch_id={$all_batch_info.batch_id}&mode=edit">{$all_batch_info.batch_code}</a>
								{elseif $all_batch_info.batch_status_id eq 5}
									<a href="completed_batch.php?batch_id={$all_batch_info.batch_id}&page_action=batch&mode=accepted">{$all_batch_info.batch_code}</a>
								{elseif $all_batch_info.batch_status_id eq 6}
								        <a href="completed_batch.php?batch_id={$all_batch_info.batch_id}&page_action=batch&mode=canceled">{$all_batch_info.batch_code}</a>
								{/if}
								</td>
								<td>{$all_batch_info.item}</td>
								<td>{$all_batch_info.item_number}</td>
								<td>{$all_batch_info.item_qty}</td>
								<td>{$all_batch_info.room_id}</td>
								<td>{include file=date.tpl date=$all_batch_info.schedule_start_time}</td>
								<td>{$all_batch_info.status_name}</td>
								<td>{$all_batch_info.lot_no}</td>
								<td>{$all_batch_info.expiry_date}</td>
								<td>{include file=date.tpl date=$all_batch_info.modified_on}</td>
								<td>{$all_batch_info.modified_by}</td>
							</tr>
						{/foreach}
					{else}
						<tr>
							<td colspan="8" class="style1" align="center">No batch in this criteria.</td>
						</tr>
					{/if}
				</table></td>
			</tr>
			<tr>
				<td colspan="15" align="right" class="material_receiving_search_bar">{$paging}</td>
			</tr>
		</table>
	</fieldset>
</div>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.commonbatch  title=$smarty.request.title}
