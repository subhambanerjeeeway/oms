{include file="js/calendar_js.tpl"}
{*include file="js/dropdown_search_js.tpl"*}
{include file="js/specified_dropdownseach.js"}
{include file="js/tooltip_js.tpl"}
{include file="js/lightbox.tpl"}

{literal}
<script language="javascript">
function show(src,cap,owner) 
{
	var a=document.getElementById('large');
	var b="{#home#}/modules/prodimg/";
	a.src = b + src;
	if(owner!='admin' && owner!='')
	{
		if(cap!='')
		{ 
		     document.getElementById("idcap").innerHTML='<strong>'+cap+'<br> By <br>'+owner+'<strong>';
		}
		else
		{
		    document.getElementById("idcap").innerHTML='<strong>By <br>'+owner+'<strong>';
		}
	}
	else
	{
		if(cap!='')
		{
		document.getElementById("idcap").innerHTML='<strong>'+cap+'<strong>';
		}
		else
		{
		document.getElementById("idcap").innerHTML='';
		}
	}	
}

function select_material(val)
{
	document.frmDshipments.sel_search.value=val;
	document.getElementById("mode").value="";
	document.frmDshipments.submit();
}
function show_div(div_id)
{
	document.getElementById(div_id).style.display="block";
}

function submit_form()
{
	document.getElementById("mode").value="search";
	document.frmDshipments.submit();
}
</script>
{/literal}
{capture name=content}
<form name="frmDshipments" action="mrp.php" method="post" enctype="multipart/form-data" onsubmit="submit_form()"> 
<input type="hidden" name="mode" id="mode" value="{$smarty.request.mode}" />
<input type="hidden" name="sel_search" value="{$smarty.request.sel_search}" />
<input type="hidden" name="order_by" value="{$smarty.request.order_by}" />
<input type="hidden" name="order" value="{$smarty.request.order}" />
<input type="hidden" name="page_action" value="{$smarty.request.page_action}" />
<input type="hidden" name="color" value="{$smarty.request.color}" />
<input type="hidden" name="row_per_page" value="{$smarty.request.row_per_page}" />
<input type="hidden" name="page" value="{$smarty.request.page}" />
<!--search activity -->
<div id="search">
<table width="80%">
	<tr>
		<td>Material ID:</td>
		<td colspan="2">
		<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
		</td>
		<td width="34%"></td>
	</tr>
	
	<tr>
		<td>Material Name:</td>
		<td colspan="2"><div id=txtArea2 >
			<input type="text" class="txtboxs"  name="material" AUTOCOMPLETE=OFF cols="20" rows="1" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_production');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
				</div>
			<div id="search_material" style="display:none;" class="tile" ></div>
		</td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td>Item Code:</td>		
		<td align="left" valign="top"><div id="Item_code_div" >
		<input type="text" name="Item_number" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item_number" onkeyup="specified_search_function(this.value,'item_code','item_master','item_number',this.value,'Item_number','Item_code_div','different_table');" value=""><input type="hidden"  id='Item_idval'  name='Item_idval' />
		</div>
		<div id="item_code" style="display:none;" class="tile" ></div></td>
	</tr>
	<tr>
		<td>Item Name:</td>
		<td align="left" valign="top"><div id="Item_div" >
		<input type="text" name="Item" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item" onkeyup="specified_search_function(this.value,'item_item','item_master','item',this.value,'Item','Item_div','different_table');" value="">
		</div>
		<div id="item_item" style="display:none;" class="tile"></div></td>
	</tr>
	<tr>  
		<td align="left" style="padding-top: 5px; padding-left: 200px;" colspan="2">
			<input type="submit" name="btnSearch" id="btnSearch" value="Search" />
			<input type="reset" value="  CLEAR  " name="btnReset" class="buttons">
		</td>
	</tr>
	 
</table>
 </div>

<table width="100%" border="0" cellspacing="1" cellpadding="4">
  
      <tr class="material_receiving_search_bar">
		<td>Material ID</td>
		<td align="right">Current Inventory</td>
		<td align="right">Total Planned</td>
		<td align="right">Available to use</td>
		<td align="right">Open PO#</td>
		<td align="center">Material Name</td>
      </tr>
      
      {if $item_shipments}
      
	{foreach from=$item_shipments item=shipments}
      
		{foreach from=$shipments item=shipment}
			
				<tr style="vertical-align: top;">
					<td align="left">{$shipment.mmid}</td>
					<td align="right">{$shipment.currentInventory} {$shipment.convertedUnit}</td>
					<td align="right">{$shipment.totalPlanned} {$shipment.convertedUnit}</td>
					<td align="right">{$shipment.availableToUse} {$shipment.convertedUnit}</td>
					<td align="right">{$shipment.openPO}</td>
					<td align="left">{$shipment.materialName}</td>
				</tr>
				<tr>
					<th colspan="6" style="text-align: left;padding-top:10px">Material code</th>
				</tr>
				
				{if $shipment.allinfo ne 0}
					{foreach from=$shipment.allinfo item=mat_info name=mat_info}
					<tr>
						<td>{$mat_info.material_code}</td>
						<td align="right">{$mat_info.inventory_qty} {$shipment.convertedUnit}</td>
						<td align="right">{$mat_info.planned_qty} {$shipment.convertedUnit}</td>
						<td align="right">{$mat_info.available_to_use} {$shipment.convertedUnit}</td>
						<td></td>
						<td></td>
					</tr>
					{/foreach}
					<tr>
					<th colspan="6" style="text-align: left;padding-top:10px">&nbsp;</th>
					</tr>
				{/if}
				
			
		  {/foreach}
	{/foreach}
      
      {else}
	{foreach from=$shipments item=shipment}
	      
		      <tr style="vertical-align: top;">
			      <td align="left">{$shipment.mmid}</td>
			      <td align="right">{$shipment.currentInventory} {$shipment.convertedUnit}</td>
			      <td align="right">{$shipment.totalPlanned} {$shipment.convertedUnit}</td>
			      <td align="right">{$shipment.availableToUse} {$shipment.convertedUnit}</td>
			      <td align="right">{$shipment.openPO}</td>
			      <td align="left">{$shipment.materialName}</td>
		      </tr>
		      <tr>
			      <th colspan="6" style="text-align: left;padding-top:10px">Material code</th>
		      </tr>
		      
		      {if $shipment.allinfo ne 0}
			      {foreach from=$shipment.allinfo item=mat_info name=mat_info}
			      <tr>
				      <td>{$mat_info.material_code}</td>
				      <td align="right">{$mat_info.inventory_qty} {$shipment.convertedUnit}</td>
				      <td align="right">{$mat_info.planned_qty} {$shipment.convertedUnit}</td>
				      <td align="right">{$mat_info.available_to_use} {$shipment.convertedUnit}</td>
				      <td></td>
				      <td></td>
			      </tr>
			      {/foreach}
		      {/if}
	      
	{/foreach}
  {/if}
  <tr>
     <td colspan="11" align="center" class="xtext">{$no_record}</td>
  </tr>
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}