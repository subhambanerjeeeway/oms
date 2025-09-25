{capture name=vendor}
{literal}
<script language="javascript">
function receive_material(str)
{
//alert(str);
     if(document.getElementById("checkbox"+str).checked==true)
	{
	    //alert(str);
		document.poDetail.mode.value="receive";
		document.poDetail.rec_id.value=str;
		document.poDetail.submit();
	}

}
</script>
{/literal}
<form name="poDetail" method="post" action="#">
<input type="hidden" name="mode" value="" />
<input type="hidden" name="rec_id" value="" />
<p class="style1">Detail Of Purchase Order</p>
<p><fieldset><legend>Basic Info</legend>
{foreach from=$results item=k}
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>PO Number </td>
    <td>{$k.po_number}</td>
    <td>PO Date </td>
    <td>{include file="date.tpl" date=$k.order_date}</td>
  </tr>
  <tr>
    <td>Vendor</td>
    <td>{$k.vendor_id}</td>
    <td>Bill To: </td>
    <td>{$bill_to.address} , {$bill_to.city} , {$bill_to.state} , {$bill_to.zip}</td>
  </tr>
  <tr>
    <td valign="top">Terms</td>
    <td valign="top">03G</td>
    <td valign="top">Shipping Info: </td>
    <td valign="top">
	                    {$ship_to.address} , {$ship_to.city} , {$ship_to.state} , {$ship_to.zip}
	
	   </td>
  </tr>
</table>
</fieldset></p>
<p><fieldset><legend>Material Info</legend>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td align="center">Material Name </td>
    <td align="center">Material Code </td>
    <td align="center">Item Code </td>
    <td align="center">Price</td>
    <td align="center">Qty</td>
    <td align="center">Total</td>
    <td align="center" >Action</td>
  </tr>
  {foreach from=$material item=m}
  <tr>
    <td align="center">{$m.material_name}</td>
    <td align="center">
	    
	                          {if $m.material_code ne ""}
	                              {$m.material_code}
								 {else}
								   {foreach from=$material_id_array key=x item=marray}
								      {if $marray eq $m.material_id}
									     {foreach from=$material_code_array key=k item=mcode}
										   {if $x eq $k}
										       {$mcode}
											   <input type="hidden" id="txtMatcode{$m.material_id}" name="txtMatcode{$m.material_id}" value="{$mcode}" />
											   <input type="hidden" id="txtMatid{$m.material_id}" name="txtMatid{$m.material_id}" value="{$marray}" />
											   <input type="hidden" id="txtId{$m.material_id}" name="txtId{$m.material_id}" value="{$m.material_id}" />
										   {/if}
										 {/foreach}
									  {/if}
								   {/foreach}
								   
								  {/if}
								  
	</td>
	<td align="center">02361</td>
    <td align="center">{$m.price}</td>
    <td align="center">{$m.qty_ordered}</td>
    <td align="center">{$m.extension}</td>
    <td align="center">{if $m.material_code eq ""}<input type="checkbox" name="checkbox{$m.material_id}" id="checkbox{$m.material_id}" onclick="javascript: receive_material('{$m.material_id}');" />
      Receive {else}Received{/if}
    <!--  <input type="checkbox" name="cancel" id="cancel" value="checkbox" onclick="javascript: receive_material('-2');" />
    Cancel--></td></tr>
  {/foreach}
  <!--<input type="hidden" id="txtCount" name="txtCount" value="{$m.material_id}" />-->
  <input type="hidden" id="txtPocode" name="txtPocode" value="{$m.id}" />
</table>
</fieldset></p>
<p align="center"><fieldset><legend>Notes</legend>
<textarea name="textarea3" cols="60" rows="5">{$k.specialNote}</textarea>
</fieldset></p>
 {/foreach}
 </form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$dialog_title}