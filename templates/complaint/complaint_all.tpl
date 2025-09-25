<form name="frmAllComplaint" id="frmAllComplaint" action="{$smarty.server.PHP_SELF}" method="post">
	<input type="hidden" name="mode" value="search" />
	<table width="98%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew">
		<tr>
			<td><table width="30%" cellpadding="0" cellspacing="0" border="0">
				<tr>
					<td align="center" valign="middle" width="33%"><input type="button" value="New" name="complaint_new" id="complaint_new" class="buttons"/></td>
					<td align="center" valign="middle"><input class="buttons" name="view_all" id="view_all" type="button" value="View All"/></td>
					<td align="center" valign="middle" width="33%"><input class="buttons" name="search" id="search" type="button" value="Search"/></td>
				</tr>
			</table></td>
			<td width="70%" align="right">&nbsp;
			<select name="statusid" id="statusid">
				<option value="" {if $smarty.request.statusid eq ""}selected{/if}>All</option>
				<option value="1" {if $smarty.request.statusid eq "1"}selected{/if}>New</option>
				<option value="2" {if $smarty.request.statusid eq "2"}selected{/if}>Inprocess</option>
				<option value="3" {if $smarty.request.statusid eq "3"}selected{/if}>Submitted</option>
				<option value="4" {if $smarty.request.statusid eq "4"}selected{/if}>Closed</option>
				<option value="5" {if $smarty.request.statusid eq "5"}selected{/if}>Cancel</option>
			</select>&nbsp;</td>
		</tr>
	</table>
	<br><br>
	<!--  SELECT YOUR VENDOR TO GO TO THE NEXT STEP FOR CREATING po-->
	<table width="98%" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td align="center">
			<div id="searchId" style="display:none;">
			<table width="100%" cellspacing="3" cellpadding="4" border="0" style="border:1px solid #000">
				<tr>
					<td colspan="3" align="right"><a href="javascript:void(0)" style="text-decoration:none;" class="closX" id="closeId">X Closed</a></td>
				</tr>
				<tr>
					<td align="left" colspan="3"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew">
						<tr>
							<td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/></td>
							<td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
						</tr>
					</table></td>           
				</tr>
				<tr>
					<td colspan="3" align="left">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="3" align="left"><table width="60%" border="0" cellspacing="3" cellpadding="4">
						<tr>
							<td align="left">Complaint No&nbsp;:</td>
							<td><input name="comp_num" id="comp_num" type="text" class="txtboxs"/></td>
						</tr>
						<tr>
							<td align="left">Batch Code&nbsp;:</td>
							<td><input type="text" name="batch_code" cols="20" rows="1" class="txtboxs" id="material_id"></td>
						</tr>
						<tr>
							<td align="left">Status&nbsp;:</td>
							<td><select name="status_id" id="status_id">
								<option value="1">New</option>
								<option value="2">Inprocess</option>
								<option value="3">Submitted</option>
								<option value="4">Close</option>
								<option value="5">Cancel</option>
							</select></td>
						</tr>
					</table></td>
				</tr>
				<tr>
					<td colspan="3">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="3" align="left"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew">
						<tr>
							<td align="left" valign="middle"><input class="buttons" type="submit" name="search_submit" id="search_submit" value="SEARCH"/></td>
							<td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
						</tr>
					</table></td>           
				</tr>
				<tr>
					<td colspan="3">&nbsp;</td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td align="center" width="100%"><table width="100%" border="0" cellspacing="3" cellpadding="4">
				<tr>
					<td class="purchaseorder_page_search_bar" align="right" colspan="10">{$paging}</td>
				</tr>
				<tr>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=comp_num{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Complaint No
					  </a>
					</td>	
					<td width="10%" nowrap="true" class="cellHead">
					    <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=received_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					    Received Date
					    </a>
					</td>

					<td width="10%" nowrap="true" class="cellHead">
					    <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=batch_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					    Batch Code
					    </a>
					</td>


					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=taken_by_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Taken By
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=management_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Management Date
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=qc_by_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Quaqlity Control
					  </a>
					</td>	
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=qc_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Quality Control Date
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=plaint_supervisor_by_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Plaint Supervisor
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">
					  <a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=plaint_supervisor_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">
					  Plaint Supervisor Date
					  </a>
					</td>
					<td width="10%" nowrap="true" class="cellHead">Status</td>
				</tr>
				{foreach from=$complain_all item=complain}
				<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
					<td width="10%"><a href="complaint_new.php?mode=edit&complaint_id={$complain.complaint_id}">{$complain.comp_num}</a></td>
					<td width="10%">{$complain.received_date|date_format}</td>
					<td width="10%">{$complain.batch_code}</td>
					<td width="10%">{$complain.taken_by_name}</td>
					<td width="10%">{$complain.management_date|date_format}</td>
					<td width="10%">{$complain.qc_by_name}</td>
					<td width="10%">{$complain.quality_control_date|date_format}</td>
					<td width="10%">{$complain.plaint_supervisor_by_name}</td>
					<td width="10%">{$complain.plaint_supervisor_date|date_format}</td>
					<td width="10%">{$complain.status_name}</td>
				</tr>
				{foreachelse}
				<tr>
					<td colspan="10" style="padding-left:2px; border:1px solid #eee;" align="center">No items were found in the search</td>
				</tr>
				{/foreach}
				<tr>
					<td colspan="10">&nbsp;</td>
				</tr>
				<tr>
					<td class="purchaseorder_page_search_bar" align="right" colspan="10">{$paging}</td>
				</tr>
			</table></td>
		</tr>
	</table>
</form>
{include file="js/complaint_all_js.tpl"}