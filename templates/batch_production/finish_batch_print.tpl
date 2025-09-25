{config_load file='config1.conf.txt'}
<title>Batch Print</title>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
{capture name=finishbatchprint}
<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td align="center">
			<img src="{$smarty.config.image_path}/admin_xlogo.gif" border="0">
				<br>
			{if $smarty.request.batch_print_status eq 'planned'}
			       <strong>(Planned Stage)</strong>
			{else}
				<strong>(Completed Stage)</strong>
			{/if}
		</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="5">BATCH INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Batch Code</strong> : <span style="font-size: large;">{$basic_info.batch_code}</span></p></td>
					<td colspan="2"><p><strong>Lot Number</strong> : <span style="font-size: large;">{$basic_info.lot_no}</span></p></td>
					<td colspan="2"><p><strong>Exp Date</strong> : <span style="font-size: large;">{$basic_info.expiry_date}</span></p></td>
				</tr>
				<tr>
					<td><p><strong>Qty</strong> : {$basic_info.item_qty}</p></td>
					<td><p><strong>Start Date</strong> : {$sql_batch_room.schedule_start_time|date_format:"%m-%d-%Y"}</p></td>
					<td><p><strong>End Date</strong> : {$sql_batch_room.schedule_end_time|date_format:"%m-%d-%Y"}</p></td>
					<td><p><strong>Location</strong> : Room {$sql_batch_room.room_name}</p></td>
					<td><p><strong>Line</strong> : {$sql_batch_room.plname}</p></td>
					
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="6">ITEM INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Item Name</strong> : {$basic_info.item}</p></td>
					<td><p><strong>Item No</strong> : {$basic_info.item_number}</p></td>
					<!-- <td><p><strong>Item Desc</strong> : {$basic_info.descr}</p></td> -->
					<td><p><strong>Item Size</strong> : {$basic_info.item_size} {$basic_info.name}</p></td>
					<td><p><strong>Final Item Size</strong> : {$basic_info.final_item_size} {$basic_info.name}</p></td>
					<td><p><strong>UPC</strong> : {$basic_info.upc_info}</p></td>
					<td><p><strong>NDC</strong> : {$basic_info.ndc_info}</p></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		{if $all_bom }
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="11">BOM INFORMATION</th>
				</tr>
				{if $smarty.request.batch_print_status eq 'planned'}
				<tr>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Qty Required</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Materail Used');return false" onmouseout="hideTooltip()"><b>Used (U)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Wasted');return false" onmouseout="hideTooltip()"><b>Wasted (W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Total Used (U+W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Material Location</b></span></td>
				</tr>
				{else}
				<tr>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Qty Required</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Materail Used');return false" onmouseout="hideTooltip()"><b>Used (U)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Wasted');return false" onmouseout="hideTooltip()"><b>Wasted (W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Total Used (U+W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Yeild %');return false" onmouseout="hideTooltip()"><b>Yeild (%)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Material Location</b></span></td>
				</tr>
				{/if}
				{assign var=raw_mat_count value=0}
				{assign var=pack_mat_count value=0}
				{assign var=label_mat_count value=0}
                    {assign var=row_count value=0}
				{foreach from=$all_bom name="all_bom" item="all_bom"}
				  {if $all_bom.material_type eq 'P' and  $pack_mat_count eq 0}
				  <tr bgcolor="#cc99ff">
					  <td colspan="11"><b>Package Materials</b></td>
				  </tr>
				  {assign var=pack_mat_count value=$pack_mat_count+1}
				  {elseif (($all_bom.material_type eq 'R' || $batch_material.material_type eq '') and $raw_mat_count eq 0)}
				  <tr bgcolor="#cc99ff">
					  <td colspan="11"><b>Raw Materials</b></td>
				  </tr>
				  {assign var=raw_mat_count value=$raw_mat_count+1}
				  {elseif $all_bom.material_type eq 'L' and  $label_mat_count eq 0}
				  <tr bgcolor="#cc99ff">
					  <td colspan="11"><b>Label Materials</b></td>
				  </tr>
				  {assign var=label_mat_count value=$label_mat_count+1}
				  {/if}
                        {assign var=reminder value=$row_count%2}
			{if $smarty.request.batch_print_status eq 'planned'}
				<tr bgcolor="{if $reminder gt 0}#ffffff{else}#edeceb{/if}">
				  <td>{$all_bom.mat_master_id}</td>
				  <td>{$all_bom.material_name}&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/{$all_bom.pdf_path}')">{if $all_bom.pdf_path} ({$all_bom.revision_no}){/if}</a></td>
				  <td align="right">{$all_bom.bom_qty_per_item} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.qty_to_run_batch} {$all_bom.qty_to_run_batch_unit}</td>
				  <td>{$all_bom.mat_code}</td>
				  <td align="right">{$all_bom.inventory_qty_cu} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.used_qty} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.wasted_qty} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.total_used_qty} {$all_bom.bom_qty_per_item_unit}</td>
				  <td>
				      {if $all_bom.loc_id_num neq ''}
				      {foreach from=$all_bom.location item=loc_info name=loc_info}
					  {if $smarty.foreach.loc_info.index gt 0} || {/if}<b>{$loc_info.loc_id_num}</b>
				      {/foreach}
				      {else}
					Not Provided
				      {/if}
				  </td>
				</tr>
			{else}
				<tr bgcolor="{if $reminder gt 0}#ffffff{else}#edeceb{/if}">
				  <td>{$all_bom.mat_master_id}</td>
				  <td>{$all_bom.material_name}&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/{$all_bom.pdf_path}')">{if $all_bom.pdf_path} ({$all_bom.revision_no}){/if}</a></td>
				  <td align="right">{$all_bom.bom_qty_per_item} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.qty_to_run_batch} {$all_bom.qty_to_run_batch_unit}</td>
				  <td>{$all_bom.mat_code}</td>
				  <td align="right">{$all_bom.used_qty} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.wasted_qty} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.total_used_qty} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">{$all_bom.inventory_qty_cu} {$all_bom.bom_qty_per_item_unit}</td>
				  <td align="right">
					{if $all_bom.inventory_qty_cu le 0}
					{$all_bom.total_yeild}%
					{else}
					N/A
					{/if}
			    </a></td>
				  <td>
				      {if $all_bom.loc_id_num neq ''}
				      {foreach from=$all_bom.location item=loc_info name=loc_info}
					  {if $smarty.foreach.loc_info.index gt 0} || {/if}<b>{$loc_info.loc_id_num}</b>
				      {/foreach}
				      {else}
					Not Provided
				      {/if}
				  </td>
				</tr>
			{/if}
                        {assign var=row_count value=$row_count+1}
				{/foreach}
			</table></td>
		</tr>	
		
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr><td>&nbsp;</td></tr>
		{/if}		
	</table>
	<fieldset>
		<table width="100%">
			<tr>
				<td align="center">{include file="general/general_notes.tpl"}</td>
			</tr>
		</table>
	</fieldset>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.finishbatchprint  title=$title}
<script language="JavaScript">
	window.print();
</script>
