{include file="js/dropdown_search_js.tpl"}
{include file="js/pre_production_js.tpl"}
{capture name=preeproductionchk}
<form name="frmPreproductionchk" method="post" action="">
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden"  name="batch_id" id="batch_id" value="{$smarty.request.batch_id}" />
<input type="hidden" name="mX" value="0" size="4">
<input type="hidden" name="mY" id="mY" value="0" size="4">
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
{include file="batch_production/path_chain.tpl" page_present=2}
<table width="100%" class="table_class">
	<tr>
		<td colspan="3" class="txtBlackbold" align="center">Weeks & Leo Co.,Inc.</td>
	</tr>
	<tr>
		<td colspan="3" class="txtBlackbold_normal" align="center">Repackaging Document : Solid Oral Dosage Forms</td>
	</tr>
</table>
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
		<td>{$batch_info.item_size}</td>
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
<div ID="demodiv" class="demo_div_layer">
	<form name="frmAjax" method="post" action="#">
		<table width="100%">
			<tr>
				<td width="89%" id="headerTD" class="txt_under_td" align="center"></td>
				<td width="11%" valign="top"><a href="#" onclick="javascript: closeToggleBox();">X Close</a></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="3" id="errorLoginId" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="3" ><div id="loginDivId">&nbsp;</div></td>
			</tr>
		</table>
	</form>
</div>
<table width="100%" class="table_class1"  id="tab1">
	<tr class="tab_td_bg">
		<td class="tab_td_bg">#Count</td>
		<td class="tab_td_bg">Test Name</td>
		<td class="tab_td_bg">S.Value</td>
		<td class="tab_td_bg">A.value</td>
		<td class="tab_td_bg" align="center" nowrap="true">Done By/Date</td>
		<td class="tab_td_bg" align="center" nowrap="true">Checked By/Date</td>
	</tr>
	{assign var=sub_label value=0}
	{assign var=letter_count value=0}
	{assign var=count value=1}
	{if $test_detail}
		{foreach from=$test_detail item=test_details}
				<tr id="{$count}" {if $count eq 1}{/if}>
					{if $test_details.parent_id gt 0}
						{if $sub_id eq $test_details.parent_id}
							{assign var=serial value=b}
						{else}
							{if $pat_id eq $test_details.parent_id}
								{assign var=sub_id value=$test_details.id}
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
						{assign var=pat_id value=$test_details.pptid}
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
				<td style="padding:5px;" valign="top">
					{$space}{$serial}
					<input type="hidden" name="id{$count}" id="id{$count}" value="{$test_details.id}">
					<input type="hidden" name="test_id{$count}" id="test_id{$count}" value="{$test_details.pptid}">
					
				</td>
				<td style="padding:5px;" width="60%" valign="top" class="" align="left">{if $test_details.parent_id gt 0}
						{if $sub_id eq $test_details.parent_id}
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							{assign var=sub_label value=2}
						{else}
							{if $pat_id eq $test_details.parent_id}
								{assign var=sub_id value=$test_details.id}
								{assign var=sub_label value=1}
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							{/if}
						{/if}
					{else}
						{assign var=pat_id value=$test_details.pptid}
						{assign var=sub_label value=0}
					{/if}
					{$test_details.question}
				</td>
				<td width="5%" style="text-align:right;">{$test_details.s_value}</td>
				<td width="10%" align="center"><input type="text" name="a_value{$count}" id="a_value{$count}" value="{$test_details.a_value}" style="text-align:right;"></td>
				<td align="center"  valign="top" width="10%" nowrap="true">
				    
				{if $test_details.done_by}
					<font color="red"><i>{$test_details.done_by}/{include file=date_time.tpl date=$test_details.done_date}</i></font>
					<input type="hidden" name="done_by_date_is_check{$count}" id="done_by_date_is_check{$count}" value="Y">
				{else}
					
					<div id="done{$test_details.pptid}">
					<select name="done_by{$count}" id="done_by{$count}" realname="Done By"  onchange="javascript:showPasswordBox('done','{$test_details.pptid}',{$count}, this.value)">
					    <option value="">Signin</option>
					    {foreach from=$all_user_list item=userInfo}
						    <option {if $third_party_login_done_by eq $userInfo.id} selected{/if} value="{$userInfo.id}" {if $data_set.data.0.plaint_supervisor_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
					    {/foreach}
					</select>
					<!--input type="button" name="btnSigncheck" value="Sign" onclick="javascript:showSignInBox('done','{$test_details.pptid}',{$count})"-->
					<input type="button" name="btnSigncheck" value="Sign" onclick="javascript:doSignIn('done','{$test_details.pptid}',{$count})">
					</div><input type="hidden" name="done_by_date_is_check{$count}" id="done_by_date_is_check{$count}" value="N">
				{/if}
				</td>
				<td align="center"  valign="top" width="10%" nowrap="true">
				    
				{if $test_details.checked_by}
					<font color="blue"><i>{$test_details.checked_by}/{include file=date_time.tpl date=$test_details.checked_date}</i></font>
					<input type="hidden" name="checked_by_date_is_check{$count}" id="checked_by_date_is_check{$count}" value="Y">
				{else}
					
					<div id="check{$test_details.pptid}">
					<select name="checked_by{$count}" id="checked_by{$count}" realname="Checked By" onchange="javascript:showPasswordBox('check','{$test_details.pptid}',{$count}, this.value)">
					    <option value="">Signin</option>
					    {foreach from=$all_user_list item=userInfo}
						    <option {if $third_party_login_checked_by eq $userInfo.id} selected{/if} value="{$userInfo.id}" {if $data_set.data.0.plaint_supervisor_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
					    {/foreach}
					</select>
					<!--input type="button" name="btnSigncheck" value="Sign" onclick="javascript:showSignInBox('check','{$test_details.pptid}',{$count})"-->
					<input type="button" name="btnSigncheck" value="Sign" onclick="javascript:doSignIn('check','{$test_details.pptid}',{$count})">
					</div>
					<input type="hidden" name="checked_by_date_is_check{$count}" id="checked_by_date_is_check{$count}" value="N">
				{/if}
				</td>
			</tr>
			{assign var=sub_label value=$test_details.parent_id}
			{assign var=count value=$count+1}
		{/foreach}
		
	{else}
		<tr>
			<td align="center" colspan="6"><font color="red">No Test Found for This Item</font></td>
		</tr> 
	{/if}
	<input type="hidden" name="number_of_row" id="number_of_row" value="{$count}" />
</table>
<br />
<table width="100%">
	<tr>
		<td align="center">
		<!-- <input type="button" name="back" value="Back" onclick="javascript: window.location.href='plan_batch.php?batch_id={$smarty.request.batch_id}&mode=edit'" />&nbsp; -->
{if $batch_status_completed neq '5'}
		<input type="button" name="btnEdit" value="Update" onClick="javascript: edit_form();">&nbsp;<input type="button" name="btnNext" value="Next" onclick="validateNext();" >
		<!-- onClick="javascript: location.href='pre_production.php?batch_id={$smarty.request.batch_id}&mode=saveandsubmit'" -->
{else}
	<input type="button" name="btnNext" value="Next" onClick="javascript: location.href='induction_page.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D4&sub_color=D41&mode=edit'">
{/if}
		</td>
	</tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.preeproductionchk  title=$title}
