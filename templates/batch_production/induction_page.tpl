<script type="text/javascript" src="{$smarty.config.ajax}/ajax.js"></script>
{include file="js/dropdown_search_js.tpl"}
{capture name=preeproductionchk}
{foreach from=$batch_info item=batch_info}
{/foreach}
{include file="js/induction_page_js.tpl"}
<form name="frmInduction" method="post" action="">
	<input type="hidden" name="mX" value="0" size="4">
	<input type="hidden" name="mY" id="mY" value="0" size="4">
	<input type="hidden"  name="rowsel" id="rowsel" value="" />
	<input type="hidden"  name="maxrow" id="maxrow" value="" />
	<input type="hidden" name="mode" id="mode" value="" />
	{include file="batch_production/path_chain.tpl" page_present=3}
	<br />
	<div ID="demodiv" class="demo_div_layer">
		<form name="frmAjax" method="post" action="">
			<table width="100%">
				<tr>
					<td width="89%" id="headerTD" class="txt_under_td" align="center"></td>
					<td width="11%" valign="top"><a href="#" onclick="javascript: closeToggleBox();">X Close</a></td>
				</tr>
				<tr>
					<td colspan="3" height="4px"></td>
				</tr>
				<tr>
					<td id="errorLoginId" colspan="3" align="center"></td>
				</tr>
				<tr>
					<td id="" colspan="3" ><div id="loginBoxID"></div></td>
				</tr>
			</table>
		</form>
	</div>
	<br>
	<fieldset><legend><span class="txtblue">Basic Information</span></legend>
		<table width="100%" cellpadding="2" cellspacing="3" border="0" align="center" style="text-align:left;" class="table_class">
			<tr>
				<td class="txtBlackbold_normal" width="13%">Item:</td>
				<td width="30%">{$batch_info.item}</td>
				<td width="14%">&nbsp;</td>
				<td>&nbsp;</td>
				<td class="txtBlackbold_normal" width="14%">Batch Code:</td>
				<td>{$batch_info.batch_code}</td>
			</tr>
			<tr>
				<td class="txtBlackbold_normal">Item Size:</td>
				<td>{$batch_info.item_size} {$batch_info.unitname}</td>
				<td class="txtBlackbold_normal" nowrap="true">Bonus pills/extra free:</td>
				<td>{$batch_info.bonus_qty}%</td>
				<td class="txtBlackbold_normal">Final Item Size:</td>
				<td>{$batch_info.final_item_size}</td>
			</tr>
			<tr>
				<td class="txtBlackbold_normal" nowrap="true">Qty to Manufacture:</td>
				<td>{$batch_info.item_qty}</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				<td class="txtBlackbold_normal">Wastage Tolerance:</td>
				<td>{$batch_info.wastage_tolerance}%</td>
			</tr>
		</table>
	</fieldset>
	<br>
	<table width="100%" class="table_class">
		<tr>
			<td colspan="2" class="txtBlackbold_small" align="center"><u><span class="txtblue">Documentation &nbsp;Of&nbsp;"<i>{$batch_info.item}</i>"</span></u></td>
			
		</tr>
		<tr>
			<td class="txtBlackbold_small" align="center" width="50%">Count Verification Machine #</td>
			<td class="txtBlackbold_small" align="center" width="50%">Induction</td>
		</tr>
		<tr>
			<td align="center" width="50%"><table width="100%" class="table_class">
				<tr class="plusminus_small">
					<td width="15%">Time</td>
					<td width="40%">Sig.</td>
					<td width="20%">Count</td>
					<td width="25%">Date</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
				    <td colspan="4" id="countID1" align="center"><table width="100%" cellpadding="0" cellspacing="0">
				      {foreach from=$induction item=ind}
					{if $ind.type eq 1}
					  <tr>
					    <td width="15%">{include file=only_time.tpl date=$ind.date_time}</td>
					    <td width="46%">{$ind.signature}</td>
					    <td width="20%">
{if $ind.nozzleids neq ''}
<a class="thickbox" href="../batch_production/set_nozzle.php?mode=edit&amp;batch_id={$smarty.request.batch_id}&amp;return_url=fb&amp;cid=&amp;height=300&amp;width=800&amp;nozzleids={$ind.nozzleids}">
{/if}

					  {$ind.count_val} {$batch_info.unitname}
{if $ind.nozzleids neq ''}</a>{/if}
</td>
					    <td width="25%">{include file=date.tpl date=$ind.date_time}</td>
					    <td><a href="induction_page.php?mode=delete&amp;nid={$ind.id}&amp;batch_id={$smarty.request.batch_id}" onclick="return confirmDelete();">[Delete]</a></td>
					  </tr>
					{/if}
				      {/foreach}
				      {if $cAvg gt 0}
					<tr>
						<td colspan="5"><div class="hor_line"></div></td>
					</tr>
					<tr>
					  <td colspan="2" align="center"><strong>Average</strong></td>
					  <td colspan="3">{$cAvg} {$batch_info.unitname}</td>
					</tr>
				      {/if}
				    </table>
				    {literal}
					<script>
					    function confirmDelete(){
						  conf = confirm("Are you sure to delete this entry of count verification?");
						  return conf;
					    }
					</script>
				    {/literal}
				    </td>
				</tr>
{if $batch_status_completed neq '5'}
				<tr>
					<td colspan="4"><div class="hor_line"></div></td>
				</tr>
				<tr>
					<td width="15%" colspan="2" align="center">
			<select name="done_by1" id="done_by1" onchange="showPasswordBox('1',1, this.value)">
			    <option value="">Signin</option>
			    {foreach from=$all_user_list item=userInfo}
				    <option value="{$userInfo.id}" {if $induction_userid eq $userInfo.id} selected{/if}>{$userInfo.loginname}</option>
			    {/foreach}
			</select>
			<input type="button" name="btnSigndone" value="Signin" onclick="checkIsSignInOrPasswordRequired(1);">

					</td>
					<td width="20%" colspan="2"><input type="text" name="count_val" size="10" id="count_val" value="" />
&nbsp;<a class="thickbox" href="../batch_production/set_nozzle.php?mode=assign&amp;batch_id={$smarty.request.batch_id}&amp;return_url=fb&amp;cid=&amp;height=300&amp;width=800">Assign Nozzle</a>

					</td>
				</tr>
{/if}
			</table></td>
			<td  align="center" width="50%" valign="top"><table width="100%" class="table_class">
				<tr class="plusminus_small">
					<td width="15%">Time</td>
					<td width="40%">Sig.</td>
					<td width="25%">Date</td>
				</tr>
				<tr>
					<td colspan="4" id="countID2" align="center"><table width="100%" cellpadding="0" cellspacing="0">
						{foreach from=$induction item=ind}
							{if $ind.type eq 2}
								<tr>
									<td width="15%">{include file=only_time.tpl date=$ind.date_time}</td>
									<td width="40%">{$ind.signature}</td>
									<td width="25%">{include file=date.tpl date=$ind.date_time}</td>
								</tr>
							{/if}
						{/foreach}
					</table></td></tr>
{if $batch_status_completed neq '5'}
				<tr>
					<td colspan="4"><div class="hor_line"></div></td>
				</tr>
				<tr>
					<td width="15%" colspan="2" align="center">
			<select name="done_by2" id="done_by2" onchange="showPasswordBox('2',1, this.value)">
			    <option value="">Signin</option>
			    {foreach from=$all_user_list item=userInfo}
				    <option value="{$userInfo.id}" {if $induction_userid eq $userInfo.id} selected{/if}>{$userInfo.loginname}</option>
			    {/foreach}
			</select>
			<input type="button" name="btnSigndone" value="Signin" onclick="checkIsSignInOrPasswordRequired(2)">
					</td>
					<td width="20%" colspan="2"><input type="hidden" name="txtCount2" size="10" id="txtCount2" value="" /></td>
				</tr>
{/if}
			</table></td>
		</tr>
	</table>
	<br />
	
	<br>

	<table width="100%">
		<tr>
			<td align="center"><input type="button" name="back" value="Back" onClick="javascript: location.href='pre_production.php?page_action=batch&batch_id={$smarty.request.batch_id}&mode_sel=edit'" />&nbsp;
{if $batch_status_completed neq '5'}
			{if $smarty.request.mode_sel eq "edit"}
				<input type="button" name="btnEdit" value="Edit" onClick="javascript: submit_form();">&nbsp;<input type="button" name="btnNext" value="Next" onClick="javascript: location.href='finish_batch.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D5&sub_color=D51'">
			{else}
				{if $batch_info.batch_status_id lt 4}
				<input type="button" name="btnReplan" value="Next" onClick="javascript: location.href='finish_batch.php?batch_id={$smarty.request.batch_id}&mode=add&color=D5&sub_color=D51';">
				{else}
				<input type="button" name="btnReplan" value="Next" onClick="javascript: location.href='finish_batch.php?batch_id={$smarty.request.batch_id}&mode=edit&color=D5&sub_color=D51';">
				{/if}
			{/if}
{else}
	<input type="button" name="btnNext" value="Next" onClick="javascript: location.href='finish_batch.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D4&sub_color=D41&mode=edit'">
{/if}
			</td>
		</tr>
	</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.preeproductionchk  title=$title}
