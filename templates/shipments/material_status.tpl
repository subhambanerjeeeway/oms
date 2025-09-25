{literal}
        <style type="text/css">
	    .matgrid {width:250px;}
	    .matgrid, .matgrid td, .matgrid th{border:solid 1px grey;}
	    .matgrid td, .matgrid th{padding:2px;}
	    .matgrid tr th{background-color:#99ccff;}
	</style>
{/literal}
<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset style="padding-top:3px;">
					<legend>{$title}</legend>
					 <br />
					<table width="100%" class="matgrid" cellpadding="0" cellspacing="0">
					<tr>
						<th align="center">PO</th>
						<th align="center">Material Code</th>
						<th align="left">Status</th>
						<th align="left">Inventory Qty</th>
						<th align="left">Planned Qty</th>
					</tr>
					{foreach from=$material_usage name="mu" item="mu"}
					
					
					 <tr>
						<td align="left">{$mu.ponumber}</td>
						<td align="left">{$mu.material_code}</td>
						<td align="left">
						    {if $mu.material_receive_status_id eq 1}
						    Open
						    {elseif $mu.material_receive_status_id eq 2}
						    Sent
						    {elseif $mu.material_receive_status_id eq 3}
						    Partially Received
						    {elseif $mu.material_receive_status_id eq 4}
						    Received
						    {elseif $mu.material_receive_status_id eq 5}
						    Cancelled
						    {else}
						    Closed
						    {/if}
						</td>
						<td align="left">
						    {$mu.converted_inventory_qty} {$mu.convertedUnit}
						</td>
						<td align="left">
						    {$mu.converted_planned_qty} {$mu.convertedUnit}
						</td>
					 </tr>
					 
					{/foreach}
					</table>
					<br />
					
					{if $material_code|substr:0:1 eq 'F'}
					<a title="Click to view" href="../shipments/free_material_receive.php?material_receive_id={$smarty.request.material_receive_id}&material_id={$smarty.request.material_id}&delivery_id={$smarty.request.delivery_id}" target="_BLANK">
					{else}
				        <a title="Click to view" href="../shipments/material_receive.php?material_receive_id={$smarty.request.material_receive_id}&material_id={$smarty.request.material_id}&delivery_id={$smarty.request.delivery_id}" target="_BLANK">
					{/if}
					<span style="color:blue;">{$material_code}</span>
					</a>
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
				</fieldset>
				
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>