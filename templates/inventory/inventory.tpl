{literal}
<script language="javascript">
function show_div(div_name)
{
    if(document.getElementById(div_name).checked==true)
	{
		//alert(div_name);
		document.getElementById("Quarantined1").style.display="none";
		document.getElementById("Returned1").style.display="none";
		document.getElementById("Available1").style.display="none";
		document.getElementById("Consumed1").style.display="none";
		
		document.getElementById(div_name+"1").style.display="block";
	}

}

function take_action(str)
{
	
	var pos=str.indexOf('^');
	var len=str.length;
	var content=str.substring(0,pos);
	var text=str.substring(pos+1,len);
	document.frmInventory.action_name.value=content;
	document.frmInventory.action_id.value=text;
	document.frmInventory.mode.value="search";
	document.frmInventory.submit();

}
</script>
{/literal}

<div style="margin:20px 0 0 0; width:100%">{capture name=inventory}</div>
<form name="frmInventory" action="" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="action_name" value="" />
<input type="hidden" name="action_id" value="" />
<input type="hidden" name="mode" value="" />
<input type="hidden" name="sel_search" value="">
<table>
	<tr>
		<td>
			Select:
			<select name="selectInv" onchange="javascript: take_action(this.value);">
				<option value="">--Select--</option>
				<optgroup label="Quarantined">
					<option value="Good^5" {if $smarty.request.action_name eq "Good"}selected{/if}>Pending Receiption</option>
					<option value="Quarantined^1" {if $smarty.request.action_name eq "Quarantined" && $smarty.request.action_id eq "1"}selected{/if}>Received(Pending QC)</option>
					<option value="Quarantined^2" {if $smarty.request.action_name eq "Quarantined" && $smarty.request.action_id eq "2"}selected{/if}>Damaged</option>
					<option value="Quarantined^4" {if $smarty.request.action_name eq "Quarantined" && $smarty.request.action_id eq "4"}selected{/if}>QC in Process</option>
					<option value="Quarantined^3" {if $smarty.request.action_name eq "Quarantined" && $smarty.request.action_id eq "3"}selected{/if}>QC Submitted</option>
				</optgroup>
				<optgroup label="Returned">
					<option value="Returned^5" {if $smarty.request.action_name eq "Returned" && $smarty.request.action_id eq "5"}selected{/if}>QC Failed</option>
					<option value="Returned^2" {if $smarty.request.action_name eq "Returned" && $smarty.request.action_id eq "2"}selected{/if}>Damaged</option>
				</optgroup>
				<optgroup label="Available">
					<option value="Available^6" {if $smarty.request.action_name eq "Available" && $smarty.request.action_id eq "6"}selected{/if}>In Stock</option>
					<option value="Available^4" {if $smarty.request.action_name eq "Available" && $smarty.request.action_id eq "4"}selected{/if}>In QC</option>
					<option value="Available^1" {if $smarty.request.action_name eq "Available" && $smarty.request.action_id eq "1"}selected{/if}>Received & not QC'ed</option>
				</optgroup>
				<optgroup label="Consumed">
					<option value="">Item In Stock</option>
					<option value="Consumed^4" {if $smarty.request.action_name eq "Consumed" && $smarty.request.action_id eq "4"}selected{/if}>Item Sold</option>
					<option value="Consumed^2" {if $smarty.request.action_name eq "Consumed" && $smarty.request.action_id eq "2"}selected{/if}>Item returned</option>
				</optgroup>
			</select>
		</td>
	</tr>
</table>
<!-- <table width="100%" style="margin:20px 0 0 0;">
<tr>
	<td  class="plusminus_material-inventory">
		<input type="radio" name="inventory" id="Quarantined" value="Quarantined" onClick="javascript: show_div(this.value)" >Quarantined
	</td>
	<td class="plusminus_material-inventory">
		<input type="radio" name="inventory" id="Returned" value="Returned" onClick="javascript: show_div(this.value)">Returned
	</td>
	<td class="plusminus_material-inventory">
		<input type="radio" name="inventory" id="Available" value="Available" onClick="javascript: show_div(this.value)">Available
	</td>
	<td class="plusminus_material-inventory">
		<input type="radio" name="inventory" id="Consumed" value="Consumed" onClick="javascript: show_div(this.value)">Consumed
	</td>
</tr>
</table>-->

<!--<div id="Quarantined1" {if $smarty.request.action_name eq "Quarantined"}{else}style="display:none;"{/if}>
  <table width="100%" bgcolor="">
  	<tr>
		
		<td class="tab_td_bg">
			<input type="radio" name="Quarantined" id="Quarantined" value="Good" onClick="">Pending Receiption
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Quarantined" id="Quarantined" value="Quarantined^1" onClick="javascript: take_action(this.value);">Received(Pending QC)
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Quarantined" id="Quarantined" value="Quarantined^2" onClick="javascript: take_action(this.value);">Damaged
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Quarantined" id="Quarantined" value="Quarantined^4" onClick="javascript: take_action(this.value);">QC in Process
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Quarantined" id="Quarantined" value="Quarantined^3" onClick="javascript: take_action(this.value);">QC Submitted
		</td>
	</tr>
  
  </table>

</div>

<div id="Returned1" {if $smarty.request.action_name eq "Returned"}{else}style="display:none;"{/if}>
 <table width="100%">
  	<tr>
		
		<td class="tab_td_bg">
			<input type="radio" name="Returned" id="Returned" value="Returned^5" onClick="javascript: take_action(this.value); ">QC Failed
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Returned" id="Returned" value="Returned^2" onClick="javascript: take_action(this.value); ">Damaged
		</td>
	</tr>
  
  </table>

</div>

<div id="Available1" {if $smarty.request.action_name eq "Available"}{else}style="display:none;"{/if}><table width="100%"><tr>
  		<td  class="tab_td_bg">
		<input type="radio" name="Available" id="Available" value="Available^6" onClick="javascript: take_action(this.value);" >In Stock
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Available" id="Available" value="Available^4" onClick="javascript: take_action(this.value);">In QC
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Available" id="Available" value="Available^1" onClick="javascript: take_action(this.value);">Received & not QC'ed
		</td>
</tr></table>
</div>

<div id="Consumed1" {if $smarty.request.action_name eq "Consumed"}{else}style="display:none;"{/if}><table width="100%"><tr>
		<td  class="tab_td_bg">
		<input type="radio" name="Consumed" id="Consumed" value="all" onClick="" >Item In Stock
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Consumed" id="Consumed" value="Consumed^4" onClick="javascript: take_action(this.value);">Item Sold
		</td>
		<td class="tab_td_bg">
			<input type="radio" name="Consumed" id="Consumed" value="Consumed^2" onClick="javascript: take_action(this.value);">Item returned
		</td>
</tr></table>
</div>
-->

<table width="100%" border="0" cellspacing="1" cellpadding="4" style="margin:20px 0 0 0; background:#fff;">
<tr>
   <td colspan="9" align="right" class="material_page_search_bar">
         {$paging}
   </td>
</tr>
<tr><td>&nbsp;</td></tr>

  <tr>
    <tr>
        <td width="20%" class="textbox_number_delimitedNew" style="font-weight:bold; border:none; background:#dfdfdf;">Name</td>
	    <td width="10%" valign="middle" class="textbox_number_delimitedNew" style="background:#dfdfdf; font-weight:bold; border:none;">Material Code  </td>
    <td width="10%" align="left" valign="middle" class="textbox_number_delimitedNew" style="background:#dfdfdf; font-weight:bold; border:none;">Qty </td>
    
    <td width="15%" align="left" valign="middle" class="textbox_number_delimitedNew" style="background:#dfdfdf; font-weight:bold; border:none;">Vendor</td>
    <td width="15%" class="textbox_number_delimitedNew" style="background:#dfdfdf; font-weight:bold; border:none;">Min Inv Quantity</td>
    <td width="15%" class="textbox_number_delimitedNew" style="background:#dfdfdf; font-weight:bold; border:none;">Last Order Quantity</td>
   <!-- <td width="15%" class="textbox_number_delimitedNew" style="background:#dfdfdf; font-weight:bold; border:none;">Location room</td>-->
  </tr>
  {foreach from=$results item=result}
  <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
    <td style="border:1px solid #eee;">{$result.mmname}</td>
    <td valign="middle" style="border:1px solid #eee;">{$result.material_code}</td>
    
    <td valign="top" style="border:1px solid #eee;">{$result.mrqty}</td>
	<td valign="top" style="border:1px solid #eee;">{$result.vmname}</td>
	<td valign="top" style="border:1px solid #eee;">
	
	{foreach from=$consumption_report item=cr}
		{if $cr.vendor_material_id eq $result.vmsid}
		   {assign var=min_qty value=$cr.min_inv_qty}
		{/if}
	{/foreach}
	{$min_qty}&nbsp;</td>
	<td valign="top" style="border:1px solid #eee;">{$result.qty_ordered}{$result.name}</td>
	<!--<td valign="top" style="border:1px solid #eee;"><a href="location_room.php?mat_id={$result.material_code}&popup=1" target=_blank>Show</a></td>-->
  </tr>
  {foreachelse}
	 <tr><td colspan="4">No items were found in the search</td></tr>
  {/foreach}
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.inventory  title=$title}