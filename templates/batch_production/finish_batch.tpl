{include file="js/date_check_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/mkTime_date.tpl"}
{include file="js/validation_js.tpl"}
{include file="js/converter_js.tpl"}
{capture name=finishproduction}
<form name="frmBatch" action="{$smarty.server.PHP_SELF}" method="post">
	<input type="hidden" name="mode" id="mode" value="{$smarty.request.mode}" />
	<input type="hidden" name="batch_id" id="batch_id" value="{$smarty.request.batch_id}">
	{include file="batch_production/path_chain.tpl" page_present=$basic_info.batch_status_id}
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td align="right"><a href="finish_batch.php?batch_id={$smarty.request.batch_id}&mode=print" target="_blank"><b><font color="#FF0000">Print</font></b></a></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="4">BATCH INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Batch Code</strong> : {$basic_info.batch_code}
					  <input type="hidden" name="batch_code" id="batch_code" value="{$basic_info.batch_code}" />
					</p></td>
					<td><p><strong>Start Date</strong> : {$sql_batch_room.schedule_start_time|date_format:"%m-%d-%Y"}</p></td>
					<td><p><strong>End Date</strong> : {$sql_batch_room.schedule_end_time|date_format:"%m-%d-%Y"}</p></td>
					<td><p><strong>Location</strong> : Room {$sql_batch_room.room_id}</p></td>
				</tr>
				<tr>
					<td><p><strong>Bonus/extra free</strong> : {$basic_info.bonus_qty}%
					<input type="hidden" name="bonus_qty" id="bonus_qty" value="{$basic_info.bonus_qty}" />
					</p></td>
					<td><p><strong>Final Item Size</strong> : {$basic_info.final_item_size} {$basic_info.name}</p>
					<input type="hidden" name="final_item_size" id="final_item_size" value="{$basic_info.final_item_size}" />
					</td>
					<td><p><strong>Qty to Manufacture</strong> : {$basic_info.item_qty}
					<input type="hidden" name="item_qty" id="item_qty" value="{$basic_info.item_qty}" />
					</p></td>
					<td><p><strong>Wastage Tolerance</strong> : {$basic_info.wastage_tolerance}%
					<input type="hidden" name="wastage_tolerance" id="wastage_tolerance" value="{$basic_info.wastage_tolerance}" />
					</p></td>
				</tr>
				  {if $smarty.request.mode eq 'edit'}
				<tr>
					<td colspan="4"><p><strong>Actual Qty Manufactured</strong> : 
					<input type="text" name="actQtyManu" id="actQtyManu" value="" size="10" {if $batch_status_completed gt '4'} disabled="disabled"{/if}/> <input type="button" name="btnCalculate" id="btnCalculate" value="Calculate" onclick="calculateFinal();" {if $batch_status_completed gt '4'} disabled="disabled"{/if}/>
					</p></td>
					
				</tr>	{/if}
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
			    <input type="hidden" name="rows_count" id="rows_count" value="{$all_bom_count}" />
			    <table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="6">ITEM INFORMATION</th>
				</tr>
				<tr>
					<td><p><strong>Item Name</strong> : {$basic_info.item}</p></td>
					<td><p><strong>Item No</strong> : {$basic_info.item_number}</p></td>
					<td><p><strong>Item Desc</strong> : {$basic_info.descr}</p></td>
					<td><p><strong>Item Size</strong> : {$basic_info.item_size} {$basic_info.name}</p></td>
					<td><p><strong>UPC</strong> : {$basic_info.upc_info}</p></td>
					<td><p><strong>NDC</strong> : {$basic_info.ndc_info}</p></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
			   
			    <table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="7">BOM INFORMATION</th>
				</tr>
				<tr>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Material ID</b></span></td>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material Code</b></span></td>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Qty x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>Qty Required</b></span></td>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'This quantity is avilable <br> in inventory');return false" onmouseout="hideTooltip()"><b>Current Inventory</b></span></td>
					<td><span style="cursor:pointer;" onmouseover="showTooltip(event,'Location where the material is kept in the warehouse');return false" onmouseout="hideTooltip()"><b>Material Location</b></span></td>
				</tr>
				{assign var=raw_mat_count value=0}
				{assign var=pack_mat_count value=0}
				{assign var=label_mat_count value=0}
				{foreach from=$all_bom name="all_bom" item="all_bom"}
				  {if $all_bom.material_type eq 'P' and  $pack_mat_count eq 0}
				  <tr bgcolor="#cc99ff">
					  <td colspan="7"><b>Package Materials</b></td>
				  </tr>
				  {assign var=pack_mat_count value=$pack_mat_count+1}
				  {elseif (($all_bom.material_type eq 'R' || $batch_material.material_type eq '') and $raw_mat_count eq 0)}
				  <tr bgcolor="#cc99ff">
					  <td colspan="7"><b>Raw Materials</b></td>
				  </tr>
				  {assign var=raw_mat_count value=$raw_mat_count+1}
				  {elseif $all_bom.material_type eq 'L' and  $label_mat_count eq 0}
				  <tr bgcolor="#cc99ff">
					  <td colspan="7"><b>Label Materials</b></td>
				  </tr>
				  {assign var=label_mat_count value=$label_mat_count+1}
				  {/if}
				  <tr>
					  <td style="text-align:right; padding-right:10px;">{$all_bom.mat_master_id}
					  <input type="hidden" name="mat_master_id{$smarty.foreach.all_bom.iteration}" id="mat_master_id{$smarty.foreach.all_bom.iteration}" value="{$all_bom.mat_master_id}" />
					  <input type="hidden" name="mat_type{$smarty.foreach.all_bom.iteration}" id="mat_type{$smarty.foreach.all_bom.iteration}" value="{$all_bom.material_type}" />
					  </td>
					  <td>{$all_bom.material_name}
					  <input type="hidden" name="material_name{$smarty.foreach.all_bom.iteration}" id="material_name{$smarty.foreach.all_bom.iteration}" value="{$all_bom.material_name}" />
					  </td>
					  <td>{$all_bom.mat_code}
					  {if $smarty.request.mode eq 'edit' || $smarty.request.mode eq 'add'}
					  
					  {* if $all_bom.inventory_qty_cu < $all_bom.qty_to_run_batch *}
					  
					  {* assign var=qty_required value=$all_bom.inventory_qty_cu-$all_bom.qty_to_run_batch *}
					  {if $batch_status_completed lt '5'}
						 &nbsp;&nbsp;&nbsp;&nbsp;<a class="thickbox" href="../batch_production/final_material_assign.php?mode=assign&amp;matid={$all_bom.mat_master_id}&amp;item_id={$basic_info.id}&amp;batch_item_qty={$basic_info.item_qty}&amp;mate_code={$all_bom.mat_code}&amp;return_url=fb&amp;inv_unit={$all_bom.inventory_qty_unit}&amp;cid=&amp;height=250&amp;width=600&amp;page=&amp;batch_id={$basic_info.pbid}&amp;batch_code={$basic_info.batch_code}">Add</a> | 
						<a class="thickbox" href="../batch_production/final_material_assign.php?mode=remove&amp;matid={$all_bom.mat_master_id}&amp;mate_code={$all_bom.mat_code}&amp;mate_id={$all_bom.pbmiid}&amp;batch_id={$basic_info.pbid}&amp;batch_code={$basic_info.batch_code}&amp;height=150&amp;width=600">Remove</a>
					  {/if}
					  {* /if *}
					  {/if}
					  <input type="hidden" name="mat_code{$smarty.foreach.all_bom.iteration}" id="mat_code{$smarty.foreach.all_bom.iteration}" value="{$all_bom.mat_code}" />
					  </td>
					  <td style="text-align:right; padding-right:10px;">{$all_bom.bom_qty_per_item}
					  <input type="hidden" name="bom_qty_per_item{$smarty.foreach.all_bom.iteration}" id="bom_qty_per_item{$smarty.foreach.all_bom.iteration}" value="{$all_bom.bom_qty_per_item}" />
					  {$all_bom.bom_qty_per_item_unit}
					  <input type="hidden" name="bom_qty_per_item_unit{$smarty.foreach.all_bom.iteration}" id="bom_qty_per_item_unit{$smarty.foreach.all_bom.iteration}" value="{$all_bom.bom_qty_per_item_unit}" />
					  </td>
					  <td style="text-align:right; padding-right:10px;"><label id="new_qty_to_run_batch{$smarty.foreach.all_bom.iteration}" >{$all_bom.qty_to_run_batch}</label>
					  <input type="hidden" name="qty_to_run_batch{$smarty.foreach.all_bom.iteration}" id="qty_to_run_batch{$smarty.foreach.all_bom.iteration}" value="{$all_bom.qty_to_run_batch}" />
					  <input type="hidden" name="oldqty_to_run_batch{$smarty.foreach.all_bom.iteration}" id="oldqty_to_run_batch{$smarty.foreach.all_bom.iteration}" value="{$all_bom.qty_to_run_batch}" />
					  {$all_bom.qty_to_run_batch_unit}
					  <input type="hidden" name="qty_to_run_batch_unit{$smarty.foreach.all_bom.iteration}" id="qty_to_run_batch_unit{$smarty.foreach.all_bom.iteration}" value="{$all_bom.qty_to_run_batch_unit}" />
					  <input type="hidden" name="qty_to_run_batch_unit_type{$smarty.foreach.all_bom.iteration}" id="qty_to_run_batch_unit_type{$smarty.foreach.all_bom.iteration}" value="{$all_bom.bom_unit_type}" />

					  <input type="hidden" name="spgt{$smarty.foreach.all_bom.iteration}" id="spgt{$smarty.foreach.all_bom.iteration}" value="{$all_bom.sgcf}" />

					  <input type="hidden" name="qtyRequiredUnitID{$smarty.foreach.all_bom.iteration}" id="qtyRequiredUnitID{$smarty.foreach.all_bom.iteration}" value="{$all_bom.qtyRequiredUnitID}" />

					  </td>
					  <td style="text-align:right; padding-right:10px;">{$all_bom.inventory_qty}
					  <input type="hidden" name="inventory_qty{$smarty.foreach.all_bom.iteration}" id="inventory_qty{$smarty.foreach.all_bom.iteration}" value="{$all_bom.inventory_qty}" />
					  
					  {$all_bom.inventory_qty_unit} {if $all_bom.inventory_qty_unit ne $all_bom.bom_qty_per_item_unit} / {$all_bom.inventory_qty_cu|string_format:"%.5f"} {$all_bom.bom_qty_per_item_unit} {/if}
					  <input type="hidden" name="inventory_qty_unit{$smarty.foreach.all_bom.iteration}" id="inventory_qty_unit{$smarty.foreach.all_bom.iteration}" value="{$all_bom.inventory_qty_unit}" />
					  <input type="hidden" name="inventory_qty_unit_type{$smarty.foreach.all_bom.iteration}" id="inventory_qty_unit_type{$smarty.foreach.all_bom.iteration}" value="{$all_bom.inventory_unit_type}" />
					  <input type="hidden" name="invUnitID{$smarty.foreach.all_bom.iteration}" id="invUnitID{$smarty.foreach.all_bom.iteration}" value="{$all_bom.invUnitID}" />
					  </td>
					  <td>
					      
					      {if $all_bom.loc_id_num neq ''}
						  {foreach from=$all_bom.location item=loc_info name=loc_info}
							  {if $smarty.foreach.loc_info.index gt 0} || {/if}<a href="../material/material_location_assign.php?mode=edit&qcid=&mate_code={$all_bom.mat_code}&return_url=fb&cid={$loc_info.incid}&height=200&width=600&amp;page={$smarty.request.page}&amp;batch_id={$basic_info.pbid}" class="thickbox"><font color="Red"><b>{$loc_info.loc_id_num}</b></font></a> 
						  {/foreach}
					      {else}
	    <a class="thickbox" href="../material/material_location_assign.php?mode=assign&amp;qcid=&amp;mate_code={$all_bom.mat_code}&amp;return_url=fb&amp;cid=&amp;height=200&amp;width=800&amp;page=&amp;batch_id={$basic_info.pbid}">Set Location</a>
					      {/if}

					  </td>
				  </tr>
				{/foreach}
			</table></td>
		</tr>	
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
				<tr>
					<th colspan="8">MATERIAL USAGE </th>
				</tr>
				<tr class="alter">
					<td><strong>Material Name</strong></td>
					<td><strong>Material Code</strong></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0" >
						<tr>
							<td colspan="3" align="center" style="line-height:24px;"><strong>Quantity used</strong></td>
						</tr>
						<tr>
							<td align="left" style="padding-left:5px;">Good</td>
							<td align="center">Bad</td>
							<td align="right" style="padding-right:5px;">Total</td>
						</tr>
					</table></td>
					<td align="center"><strong>In-Process Inventory</strong></td>
					<td align="center"><strong>Remaining Inventory</strong></td>
					<td align="center"><strong>Initial Received Inventory</strong></td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td colspan="2" align="center" style="line-height:24px;"><strong>% Yield</strong></td>
						</tr>
						<tr>
							<td align="center">
<a href="#" onmouseover="showTooltip(event,'Batch yield tracks wastage per batch. Formula = Good Used QTY / Total Used QTY');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;"/>Batch</a>
							</td>
							<td align="center">
<a href="#"  onmouseover="showTooltip(event,'Batch yield tracks wastage per batch. Formula = Good Used QTY / Total Used QTY');return false" onmouseout="hideTooltip()" class="title" style="text-decoration:none;" title=""/>Overall</a>
							</td>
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
							<td align="left" style="padding-left:5px;">
							    <input type="hidden" name="good{$mat_info.pbmiid}" id="good{$mat_info.pbmiid}" size="10" maxlength="10" value="{$mat_info.good}">

<input type="hidden" name="matID{$mat_info.mat_master_id}" id="matID{$mat_info.mat_master_id}" value="{$mat_info.pbmiid}">

							    <input type="hidden" id="material_use_unit{$mat_info.pbmiid}" name="material_use_unit{$mat_info.pbmiid}" value="{$mat_info.material_use_unit}">
							    <span id="lbl_good{$mat_info.pbmiid}">{$mat_info.good}</span>
							    &nbsp;
							    {$mat_info.material_use_unit_name}
							</td>
							<td align="center"><input type="hidden" name="bad{$mat_info.pbmiid}" id="bad{$mat_info.pbmiid}" size="10" maxlength="10" onkeyup="javascript: calculateTotal({$mat_info.pbmiid})" required="1" realname="Bad" value="{if $mat_info.bad neq ''}{$mat_info.bad}{else}0{/if}">
							{if $smarty.request.mode eq 'edit' || $smarty.request.mode eq 'add'}
								<a href="batch_bad_calculation.php?{if $batch_status_completed gt '4'}save=0&{/if}height=225&width=200&modal=true&material_info_id={$mat_info.pbmiid}&batch_id={$smarty.request.batch_id}" class="thickbox">{$mat_info.bad}&nbsp;{$mat_info.material_use_unit_name}</a>
							{/if}
							</td>
							<td align="right" style="padding-right:5px;">
							  <input type="hidden" name="total{$mat_info.pbmiid}" id="total{$mat_info.pbmiid}"  size="10" maxlength="10" value="{$mat_info.total}">
							  <span id="totalId{$mat_info.pbmiid}">
							    {$mat_info.total}
							  </span>
							  &nbsp;{$mat_info.material_use_unit_name}
							</td>
						</tr>
					</table></td>
					<td align="right" style="padding-right:5px;">
					    <label id="lbl_inprocess_inventory{$mat_info.pbmiid}">
					    {if $mat_info.inprocess_inventory lt '0'}0
					    {else}{$mat_info.inprocess_inventory}{/if}
					    </label>

					    &nbsp;{$mat_info.inventory_qty_unit_name}

					</td>
					<td align="right" style="padding-right:5px;">

					    <input type="hidden" id="remaining_inventory{$mat_info.pbmiid}" name="remaining_inventory{$mat_info.pbmiid}" value="{$mat_info.remaining_inventory}">

					    <input type="hidden" id="old_remaining_inventory{$mat_info.pbmiid}" name="old_remaining_inventory{$mat_info.pbmiid}" value="{$mat_info.remaining_inventory}">

					    <input type="hidden" id="inventory_qty_unit_usage{$mat_info.pbmiid}" name="inventory_qty_unit_usage{$mat_info.pbmiid}" value="{$mat_info.inventory_qty_unit}">
					    <label id="lbl_remaining_inventory{$mat_info.pbmiid}">
					    {if $mat_info.remaining_inventory lt '0'}0
					    {else}{$mat_info.remaining_inventory}{/if}
					    </label>

					    &nbsp;{$mat_info.inventory_qty_unit_name}
					  {if $batch_status_completed gt '4'}
						{if $mat_info.remaining_inventory gt '0'}
						    <input type="button" value="Consumed" onclick="consumeMaterial('{$mat_info.mat_code}','{$basic_info.pbid}','{$basic_info.batch_code}','{$mat_info.mat_name}','{$mat_info.other_batch_usage}');"/>
						{/if}
					  {/if}
					</td>
					<td align="right" style="padding-right:5px;">
					    <input type="hidden" id="initial_inventory{$mat_info.pbmiid}" name="initial_inventory{$mat_info.pbmiid}" value="{$mat_info.initial_actual_material_received}">
					    {*$mat_info.initial_inventory*}
					    {$mat_info.initial_actual_material_received}&nbsp;
					    {$mat_info.inventory_qty_unit_name}
					    <input type="hidden" id="initial_actual_material_received{$mat_info.pbmiid}" name="initial_actual_material_received{$mat_info.pbmiid}" value="{$mat_info.initial_actual_material_received}">
					</td>
					<td style="padding:0;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td align="center" width="50%"><input type="hidden" name="batch{$mat_info.pbmiid}" id="batch{$mat_info.pbmiid}" size="10" maxlength="10" value="{$mat_info.batch}">{$mat_info.batch}</td>
							<td align="center" width="50%"><input type="hidden" name="overall{$mat_info.pbmiid}" id="overall{$mat_info.pbmiid}" size="10" maxlength="10" value="{$mat_info.overall}">{$mat_info.overall}</td>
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
					<th colspan="8" style="text-align:right">Total Cost : ${$total_cost_of_batch}</th>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>
			<fieldset>
				<table width="100%">
					<tr>
						<td align="center">{include file="general/general_notes.tpl"}</td>
					</tr>
				</table>
			</fieldset>
			<fieldset>
				<legend>Action</legend>
				<div align="center">
				<input type="button" name="back" value="Back" onclick="javascript: location.href='induction_page.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D4&sub_color=D41&mode=edit'" />
{if $batch_status_completed neq '5'}
				{if $batch_finish.finish_status_id eq 1 && $smarty.request.mode eq 'edit' || $smarty.request.mode eq 'add'}
					<input type="submit" name="btnFinish" id="btnFinish" value="Save" onclick="javascript:validateForm();">
					<input type="submit" name="btnFinish" value="Submit Batch" onclick="javascript:saveandsubmit();">
				{/if}
				{if $batch_finish.finish_status_id eq 2 && $smarty.request.mode ne 'add'}
					<input type="submit" name="btnFinish" value="Accept" onclick="javascript:acceptreject();">
					<input type="submit" name="btnFinish" value="Reject" onclick="javascript:acceptreject();">
				{/if}
{else}
	<input type="button" name="btnNext" value="Next" onclick="javascript: location.href='completed_batch.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D4&sub_color=D41'">
{/if}
			</fieldset></td>
		</tr>
	</table>
</form>
{if $smarty.request.mode eq 'add'}
<script type="text/javascript">
	$("#btnFinish").click();	
</script>
{/if}
{/capture}
{include file="dialog.tpl" content=$smarty.capture.finishproduction  title=$title}
{include file="js/finish_batch_js.tpl"}

