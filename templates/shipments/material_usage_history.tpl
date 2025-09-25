<table width="100%" border="1" cellpadding="1" cellspacing="1">
 	<tr>
     		<td colspan="11">
			Material Name : {$material_info.material_name}<br/>
			Material Code : {$material_info.material_code}<br/>
			Material ID   : {$material_info.id}
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" >Stock History ID</td>
		<td class="textbox_text_delimited" >Material Code</td>
		<td class="textbox_text_delimited" >Material Name</td>
		<td class="textbox_text_delimited" >Vendor Name</td>
		<td class="textbox_text_delimited" >Unit Type</td>
		<td class="textbox_text_delimited" >Last Qty in Stock</td>
		<td class="textbox_text_delimited" >New Qty in Stock</td>
		<td class="textbox_text_delimited" NOWRAP>Change</td>
		<td class="textbox_text_delimited" NOWRAP>Reason</td>
		<td class="textbox_text_delimited" NOWRAP>Performed By</td>
		<td class="textbox_text_delimited" NOWRAP>Performed On</td>
  	</tr>
	  {foreach from=$stockAdjlist item=list}
  	<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
  		<td valign="top"><a href="stock_adjustment_list.php?action=detail-view&id={$list.stock_history_id}" target="_blank">{$list.stock_history_id}</a></td>
  		<td valign="top">{$list.material_code}</td>
  		<td valign="top">{$list.material_name}</td>
  		<td valign="top">{$list.vendor_name}</td>
  		<td valign="top">{$list.unit_type}</td>
  		<td valign="top">{$list.last_qty_in_stock}</td>
  		<td valign="top">{$list.new_qty_in_stock}</td>
  		<td valign="top">{if $list.change_status eq 'A'}+{else}-{/if}{$list.change}</td>
  		<td valign="top">{$list.reason}{if $list.batch_code ne ''}(Code #{$list.batch_code}){/if}</td>
  		<td valign="top">{$list.reason_by}</td>
  		<td valign="top">{$list.reason_date|date_format}</td>
  	</tr>
	  {foreachelse}
   	<tr>
		<td colspan="11">No Record Listed</td>
   	</tr>
  	  {/foreach}
</table>
