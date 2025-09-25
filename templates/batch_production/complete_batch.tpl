{include file="js/date_check_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/mkTime_date.tpl"}
{include file="js/validation_js.tpl"}
{capture name=finishproduction}
<form name="frmBatch" action="{$smarty.server.PHP_SELF}" method="post" enctype="multipart/form-data">
	<input type="hidden" name="mode" id="mode" value="{$smarty.request.mode}" />
	<input type="hidden" name="batch_id" id="batch_id" value="{$smarty.request.batch_id}">
	<input type="hidden" name="batch_code" id="batch_code" value="{$basic_info.batch_code}">
	<input type="hidden" name="no_of_tags" id="no_of_tags" value="{$sql_batch_room.no_of_tags}">
	<input type="hidden" name="lot_no" id="lot_no" value="{$basic_info.lot_no}">
	<input type="hidden" name="expiry_date" id="expiry_date" value="{$basic_info.expiry_date}">
	<input type="hidden" name="item_name" id="item_name" value="{$basic_info.item}" />
	<input type="hidden" name="item_code" id="item_code" value="{$basic_info.item_number}" />
	<input type="hidden" name="item_size" id="item_size" value="{$basic_info.item_size} {$basic_info.name}" />
	<input type="hidden" name="qty_per_pallet" id="qty_per_pallet" value="{$sql_batch_room.qty_per_pallet}">
	
		
	{*include file="batch_production/path_chain.tpl" page_present=5*}
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td align="right"><a href="completed_batch.php?batch_id={$smarty.request.batch_id}&mode=print&batch_print_status=completed" target="_blank"><b><font color="#FF0000">Print</font></b></a></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="7">BATCH INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Batch Code</strong> : {$basic_info.batch_code}</p></td>
					<td><p><strong>Start Date</strong> : {$sql_batch_room.schedule_start_time|date_format:"%m-%d-%Y"}</p></td>
					<td><p><strong>End Date</strong> : {$sql_batch_room.schedule_end_time|date_format:"%m-%d-%Y"}</p></td>
					<td><p><strong>Qty Manufacture</strong> : {$basic_info.item_qty}</p></td>
					<td><p><strong>Lot Number</strong> : {$basic_info.lot_no}</p></td>	
				</tr>
				<tr>
					<td><p><strong>Exp. Date</strong> : {$basic_info.expiry_date}</p></td>
					<td><p><strong>Location</strong> : Room {$sql_batch_room.room_name}</p></td>
					<td><p><strong>Qty per Pallet</strong> : {$sql_batch_room.qty_per_pallet}</p></td>
					<td><p><strong>No. of Tags</strong> : {$sql_batch_room.no_of_tags}</p></td>
					<td align="center"><input type="button" onclick="javascript: return print_pallet_tags();" value="Print Pallet Tag" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="7">ITEM INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Item Name</strong> : {$basic_info.item}</p></td>
					<td><p><strong>Item No</strong> : {$basic_info.item_number}</p></td>
					<td><p><strong>Item Size</strong> : {$basic_info.item_size} {$basic_info.name}</p></td>
					<td><p><strong>Final Item Size</strong> : {$basic_info.final_item_size} {$basic_info.name}</p></td>
					<td><p><strong>UPC</strong> : {$basic_info.upc_info}</p></td>
					<td colspan="2"><p><strong>NDC</strong> : {$basic_info.ndc_info}</p></td>
					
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
				<tr>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Total Qty Req.</b></span></td>
                    <td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Materail Used');return false" onmouseout="hideTooltip()"><b>Used (U)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Wasted');return false" onmouseout="hideTooltip()"><b>Wasted (W)</b></span></td>
					<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total Material Used');return false" onmouseout="hideTooltip()"><b>Total Used (U+W)</b></span></td>
                    <td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
		    <td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Deplete the current material');return false" onmouseout="hideTooltip()"><b>Yield(%)</b></span></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td colspan="3" align="center" style="line-height:24px;"><strong>Cost</strong></td>
						</tr>
						<tr>
							<td align="right" width="33%">
<a href="#" onmouseover="showTooltip(event,'Total inventory unit consumed');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Inventory Unit</a>
							</td>
							<td align="right" width="33%">
<a href="#" onmouseover="showTooltip(event,'Cost per unit');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Unit Cost</a>
							</td>
							<td align="right" width="33%">
<a href="#"  onmouseover="showTooltip(event,'Batch Actual Cost . Formula = Total unit used X Cost per unit');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;" title=""/>Actual Cost</a>
							</td>
						</tr>
					</table></td>
					
				</tr>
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
                          <td align="center">
                            {if $all_bom.inventory_qty_cu le 0}
			    <a class="thickbox" href="../batch_production/material_yield.php?material_code={$all_bom.mat_code}&amp;height=250&amp;width=400">
                            {$all_bom.total_yeild}%
			    </a>
                            {else}
                            <input type="button" name="btnBack" value=" Consumed " onclick="consumeMaterial('{$all_bom.mat_code}','{$basic_info.pbid}','{$basic_info.batch_code}','{$all_bom.material_name}');"/>
                            {/if}
                          </td>
			  <td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td align="right" width="33%">{$all_bom.total_converted} {$all_bom.inventory_qty_unit}</td>
							<td align="right" width="33%">${$all_bom.price}</td>
							<td align="right" width="34%">${$all_bom.actual_cost}</td>
						</tr>
					</table></td>
                      </tr>
                        {assign var=row_count value=$row_count+1}
				{/foreach}
				<tr>
					<th colspan="11" style="text-align:right">Total Cost : ${$total_cost_of_batch}</th>
				</tr>
			</table></td>
		</tr>
		<tr>
				<td>&nbsp;</td>
			</tr>
		<tr>
			<td>
				<table  width="100%" border="0" cellspacing="3" cellpadding="3" align="center" class="bodLogin">
	<!------------------------   Batch Document Section  --------------------->
	<tr>
		<td valign="middle"><table cellspacing="3" cellpadding="3" border="0">
		{if !$all_id_label}
			<tr>
				<td>Final Batch Document</td>
			</tr>
			<tr>
				<td><table align="left" cellspacing="3" cellpadding="3" border="0">
					<tr>
						<td>Upload File* :</td>
						<td align="left"><input name="pdf_path" id="pdf_path" type="file"><br />(*Upload PDF,JPG,JPEG,GIF File)
					</tr>
					<tr>
						<td>Description* :</td>
						<td align="left"><input type="text" name="descr" id="descr" value=""  />
					</tr>
					<tr>
						<td>Revision Number* :</td>
						<td align="left"><input type="text" name="revision_no" id="revision_no" value="" />
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td><input name="btnBackedit" type="button" value="Save Final Batch Document" onclick="javascript: return checkPDFUpload();"></td>
					</tr>
				</table></td>
			</tr>
			
			{else}
			<tr>
				<td>Final Batch Document</td>
			</tr>
			<tr>
				<td id="backLabelId" align="center"><table cellpadding="3" cellspacing="3" border="0" class="bodLogin">
				<tr bgcolor="#CCCCCC">
					<td  align="center"><strong>Uploaded Files</strong></td>
					<td  align="center"><strong>Uploaded On</strong></td>
					<td  align="center"><strong>Description</strong></td>
					<td  align="center"><strong>Revision Number</strong></td>
					<td  align="center"><strong>Uploaded By</strong></td>
				</tr>
				{if $all_id_label}
				{foreach from=$all_id_label item=result_label name="pricing"}
				<tr>
					<td align="center">{if $result_label.pdf_path ne ""}<a href="../uploads/files/batch_document/{$result_label.pdf_path}" target="_blank" >download</a>{/if}</td>
					<td align="center">{include file="date.tpl" date=$result_label.date}</td>
					<td align="center">{$result_label.descr}</td>
					<td align="center">{$result_label.revision_no}</td>
					<td align="center">{$result_label.modified_by}</td>
				</tr>
				{/foreach}
				{else}
				<tr>
					<td colspan="7" align="center">No Record found</td>
				</tr>
				{/if}
				</table></td>
			</tr>
			{/if}
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table></td>
	</tr>
	<!------------------------   Batch Document Section  --------------------->
</table>

			</td>
		</tr>
		
		<tr>
			<td>&nbsp;</td>
		</tr>
		{* if $basic_info.batch_status_id ne 6}
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="7">MATERIAL USAGE </th>
				</tr>
				<tr class="alter">
					<td><strong>Material Name</strong></td>
					<td><strong>Material Code</strong></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0" >
						<tr>
							<td colspan="3" align="center" style="line-height:24px;"><strong>Quantity used</strong></td>
						</tr>
						<tr>
							<td align="center">Good</td>
							<td align="center">Bad</td>
							<td align="center">Total</td>
						</tr>
					</table></td>
					<!-- <td align="center"><strong>Remaining 
					Inventory</strong></td> -->
					<td align="center"><strong>Initial Received Inventory</strong></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td colspan="2" align="center" style="line-height:24px;"><strong>% Yield</strong></td>
						</tr>
						<tr>
							<td align="center">Batch</td>
							<td align="center">Overall</td>
						</tr>
					</table></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td colspan="3" align="center" style="line-height:24px;"><strong>Cost</strong></td>
						</tr>
						<tr>
							<td align="center" width="33%">
<a href="#" onmouseover="showTooltip(event,'Total inventory unit consumed');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Consumed Unit</a>
							</td>
							<td align="center" width="33%">
<a href="#" onmouseover="showTooltip(event,'Cost per unit');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Unit Cost</a>
							</td>
							<td align="center" width="33%">
<a href="#"  onmouseover="showTooltip(event,'Batch Actual Cost . Formula = Total unit used X Cost per unit');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;" title=""/>Actual Cost</a>
							</td>
						</tr>
					</table></td>
					
				</tr>
				{foreach from=$material_info item=mat_info}
				<tr class="alter">
					<td>{$mat_info.mat_name}</td>
					<td>{$mat_info.mat_code}</td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0" >
						<tr>
							<td align="center"><input type="hidden" name="good{$mat_info.pbmiid}" id="good{$mat_info.pbmiid}" size="10" maxlength="10" value="{$mat_info.good}">
							<input type="hidden" id="material_use_unit{$mat_info.pbmiid}" name="material_use_unit{$mat_info.pbmiid}" value="{$mat_info.material_use_unit}">{$mat_info.good}&nbsp;{$mat_info.material_use_unit_name}</td>
							<td align="center"><input type="hidden" name="bad{$mat_info.pbmiid}" id="bad{$mat_info.pbmiid}" size="10" maxlength="10" onkeyup="javascript: calculateTotal({$mat_info.pbmiid})" required="1" realname="Bad" value="{$mat_info.bad}">
							
								<a href="batch_bad_calculation.php?save=0&height=200&width=200&modal=true&material_info_id={$mat_info.pbmiid}&batch_id={$smarty.request.batch_id}" class="thickbox">{$mat_info.bad}&nbsp;{$mat_info.material_use_unit_name}</a>
							
							</td>
							<td align="center"><input type="hidden" name="total{$mat_info.pbmiid}" id="total{$mat_info.pbmiid}"  size="10" maxlength="10" value="{$mat_info.total}"><span id="totalId{$mat_info.pbmiid}">{$mat_info.total}&nbsp;{$mat_info.material_use_unit_name}</span></td>
						</tr>
					</table></td>
					<!-- <td align="right">
<input type="hidden" id="remaining_inventory{$mat_info.pbmiid}" name="remaining_inventory{$mat_info.pbmiid}" value="{if $mat_info.remaining_inventory gt 0}{$mat_info.remaining_inventory}{else}0{/if}">
<input type="hidden" id="inventory_qty_unit{$mat_info.pbmiid}" name="inventory_qty_unit{$mat_info.pbmiid}" value="{$mat_info.inventory_qty_unit}">{if $mat_info.remaining_inventory gt 0}{$mat_info.remaining_inventory}{else}0{/if}&nbsp;{$mat_info.inventory_qty_unit_name}
</td> -->
					<td align="right"><input type="hidden" id="initial_inventory{$mat_info.pbmiid}" name="initial_actual_material_received{$mat_info.pbmiid}" value="{$mat_info.initial_actual_material_received}">{$mat_info.initial_actual_material_received}&nbsp;{$mat_info.inventory_qty_unit_name}</td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td align="center"><input type="hidden" name="batch{$mat_info.pbmiid}" id="batch{$mat_info.pbmiid}" size="10" maxlength="10" value="{$mat_info.batch}">{$mat_info.batch}</td>
							<td align="center"><input type="hidden" name="overall{$mat_info.pbmiid}" id="overall{$mat_info.pbmiid}" size="10" maxlength="10" value="{$mat_info.overall}">{$mat_info.overall}</td>
						</tr>
					</table></td>
			<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td align="center" width="33%">{$mat_info.total_converted} {$mat_info.inventory_qty_unit_name}</td>
							<td align="center" width="33%">${$mat_info.price}</td>
							<td align="center" width="33%">${$mat_info.actual_cost}</td>
						</tr>
					</table></td>
				</tr>
				{/foreach}
				<tr>
					<th colspan="7" style="text-align:right">Total Cost : ${$total_cost_of_batch}</th>
				</tr>
			</table></td>
		</tr>
		{/if *}
		<tr><td>&nbsp;</td></tr>
		
		<tr>
		    <td colspan="3" align="center">
			
			 <!-- <input type="button" name="btnBack" value="Back" onclick="javascript: location.href='finish_batch.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D4&sub_color=D41&mode=edit'" /> -->
			 <input type="button" name="btnBack" value=" Cancel " style="color:grey;" disabled />
			 <input type="button" name="btnBack" value=" Save " style="color:grey;" disabled />
			 <input type="button" name="btnBack" value=" Finish " style="color:grey;" disabled />
			 <input type="button" name="btnBack" value=" Make Material " onclick="javascript: makeMaterial('{$smarty.request.batch_id}');" {if $basic_info.converted_to_material eq 1} style="color:grey;" disabled {/if}/>
			
		    </td>
		</tr>
		{/if}
		<tr><td>&nbsp;</td></tr>
		
	</table>
	<fieldset>
		<table width="100%">
			<tr>
				<td align="center">{include file="general/general_notes.tpl"}</td>
			</tr>
		</table>
	</fieldset>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.finishproduction  title=$title}
{include file="js/finish_batch_js.tpl"}

