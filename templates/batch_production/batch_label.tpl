{include file="js/calendar_time_js.tpl"}
<script language="javascript">
function submit_form()
{ldelim}
	document.getElementById("mode").value="add_new";
	document.frmLabel.submit();
{rdelim}
function edit_form()
{ldelim}
	document.getElementById("mode").value="edit_screen";
	document.frmLabel.submit();
{rdelim}
</script>
{capture name=batchLabel}
{foreach from=$user_label_info item=used_label}
{/foreach}
{foreach from=$basic_info item=basic_info}
{/foreach}
<form name="frmLabel" action="#" method="post">
<input type="hidden" name="mode" id="mode" value="" />
<fieldset><legend><span class="txtblue">Basic Information</span></legend>
		<table width="100%">
			<tr><td width="5%" class="txtBlackbold_normal">Item:</td><td width="18%">{$basic_info.item}</td>
			<td width="10%" class="txtBlackbold_normal">Target Qty:</td><td width="17%">{$basic_info.item_qty}</td>
			</tr>
			<tr>
			<td width="10%" class="txtBlackbold_normal">Batch Code:</td>
			<td width="17%">{$basic_info.batch_code}</td>
			<!--<td width="14%" class="txtBlackbold_normal">Material Wastage Tolerance:</td>
			<td width="9%">0{$basic_info.wastage_tolerance}%</td>-->
			</tr>
		</table>
	</fieldset>
<!--<br /><br />
	<u>Printing Data:</u>-->
<!--<table width="100%">
		<tr class="textbox_text_delimited">
			<td>Label Code</td>
			<td>Rolls verified</td>
			<td>Good</td>
			<td>Blank</td>
			<td>Mis-printed</td>
			<td>Total</td>
			<td>Printed By</td>
			<td>Printed On</td>
		</tr>
		<tr >
			<td >08001E</td><td><input type="checkbox" name="chk1" />1&nbsp;<input type="checkbox" name="chk2" />2&nbsp;<input type="checkbox" name="chk3" />3&nbsp;<input type="checkbox" name="chk4" />4</td>
			<td><input type="text" name="txtGood" value="998" size="10"/></td>
			<td><input type="text" name="txtBlank" value="1" size="10"/></td>
			<td><input type="text" name="txtMisprinted" value="1" size="10" /></td>
			<td class="textbox_text_delimited"></td>
			<td><select ><option value="">Person1</option><option value="">Person2</option></select></td>
			<td><input type="text" name="Print_date" id="Print_date" value="07-12-2008" size="10"/></td>
			
		</tr>
		<tr><td colspan="2" align="right">Total</td><td colspan="4" class="textbox_text_delimited">999</td></tr>
	</table>-->
<br />
<br />



<legend><span class="txtblue">Back/Front Label Information</span></legend>
	<table width="100%">
	  <tr bgcolor="#999999">
		<td>Mat Id</td>
		<td>Material Name</td>
		<td>Label Category</td>
		<td>Material Code</td>
		<td>Remaining Qty</td>
	  </tr>
	  {assign var=count value=0}
	  {if $label_info1}
	  {foreach from=$label_info1 item=label_info}
	  <tr>
		<td>{$label_info.label_id }<input type="hidden" name="txtMatid{$count}" id="txtMatid{$count}" value="{$label_info.label_id}" /></td>
		<td>{$label_info.label_name}<input type="hidden" name="txtMatname{$count}" id="txtMatname{$count}" value="{$label_info.label_name}" /></td>
		<td>{$label_info.category_name}<input type="hidden" name="txtMatcategory{$count}" id="txtMatcategory{$count}" value="{$label_info.mcmid}" /></td>
		<td>
		<!--{if $count eq 0}
				<input name="radiobutton{$count}" type="checkbox" value="{$label_info.material_code}" checked="checked" />
				{assign var=bom_qty value=$label_info.qty}
		{else}
				<input name="radiobutton{$count}" type="checkbox" value="{$label_info.material_code}" />
		{/if}-->
		  {$label_info.Label_code}
	    </td>
		<td>
			{assign var=toty_inv value=$label_info.requested_amt+$label_info.requested_amt*$label_info.label_tolerance/100}
			{math equation=$label_info.in_stock-$toty_inv format="%.0f"}
		</td>
	  </tr>
	  {/foreach}
	  {else}
	  <tr><td colspan="9">No Label Infomation for this Item</td></tr>
	  {/if}
	</table>

</fieldset>


<br />
<br />


	<u>Usage Data:</u>
	<table width="100%"><tr>
		<td>
		     <table width="100%">
			 <tr>
				  <td width="37%">Requested</td>
				  <td width="3%">:</td>
				  <td width="22%">{math equation=$label_info.requested_amt+$label_info.requested_amt*$label_info.label_tolerance/100 format="%.0f"}<input type="hidden" name="txtAmt" id="txtAmt" value="{math equation=$label_info.requested_amt+$label_info.requested_amt*$label_info.label_tolerance/100 format="%.0f"}" /></td>
				 <!-- <td width="16%">Wastage Tolerance:</td>
				  <td width="22%">{$label_info1.label_tolerance}%<input type="hidden" name="txtTol" id="txtTol" value="{$label_info1.label_tolerance}" /></td>-->
			 </tr>
				<tr>
				  <td width="37%">Rolls Used</td>
				  <td width="3%">:</td>
				  <td colspan="2"><input type="text" name="txtUsed" id="txtUsed" value="{$label_info.used_roll}" /></td></tr>
				<tr>
				  <td>Misprinted</td>
				  <td>:</td><td colspan="2"><input type="text" name="txtWasted" id="txtWasted" value="{$label_info.wasted_roll}" /></td></tr>
				<tr>
				  <td>Samples</td>
				  <td>:</td><td colspan="2"><input type="text" name="txtSamples" id="txtSamples" value="{$label_info.samples_roll}" /></td></tr>
				<!--<tr>
				  <td>Unused</td>
				  <td>:</td><td colspan="2"><input type="text" name="txtUnused" id="txtUnused" value="{$used_label.unused_roll}" /></td></tr>-->
				<tr>
				  <td>Blank</td>
				  <td>:</td><td colspan="2"><input type="text" name="txtBlanks" id="txtBlanks" value="{$label_info.blank_roll}" /></td></tr>
			
		  </table>
		</td>
		<td>&nbsp;</td>
	</tr></table>
	</fieldset><br />
<table width="100%">
	<tr>
		<td align="center">{include file="general/general_notes.tpl"}</td>
	</tr>
</table>	<br />
	<fieldset><legend>Action</legend><table width="100%">
	<tr>
		<td align="center">{$smarty.request.select_mode}
		&nbsp;&nbsp;
		{if $select_mode eq "edit"}
			<input type="button" name="btnEdit" value="Save" onClick="javascript: edit_form();">
		{else}
			<input type="button" name="btnReplan" value="Printing Done" onClick="javascript: submit_form();">
		{/if}
		{if $smarty.request.is_sub}
		<input type="button" name="back" value="Back" onClick="javascript: location.href='common_batch.php?is_sub=1&page_action=batch&color=D3&title=Planned(Scheduled)%20Batches&mode={$smarty.request.filter}'">
		{/if}
		
	</td></tr></table>
	
	</fieldset>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.batchLabel  title=$title}
