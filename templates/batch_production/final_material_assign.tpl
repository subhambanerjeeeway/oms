{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{include file="js/converter_js.tpl"}
{literal}
        <style type="text/css">
	    .matgrid, .matgrid td, .matgrid th{border:solid 1px grey;}
	    .matgrid td, .matgrid th{padding:2px;}
	    .matgrid tr th{background-color:#99ccff;}
	</style>
	<script type="text/javascript" >
		
		function checkMaterial()
		{
			var status=false;
		
			var radios = document.getElementsByTagName('input');
			var material_code="";
			for (var i = 0; i < radios.length; i++) {
			    if (radios[i].type === 'radio' && radios[i].checked) {
				// get value, set checked flag or do whatever you need to
				material_code = radios[i].value;       
			    }
			}
		
			if(material_code=="")
			{
				alert("Please select material from the list.");
			}
			else if(document.getElementById("qty_required").value=="")
			{
				alert("Please enter the quantity.");
			}
			else if(isNaN(document.getElementById("qty_required").value))
			{
				alert("Please enter numeric values for quantity.");
			}
			else
			{
				document.getElementById('material_code').value=material_code;
				document.getElementById('mat_master_id_final').value=document.getElementById('material_master_id_'+material_code).value;
				document.getElementById('inventory_qty_final').value=document.getElementById('inventory_qty_'+material_code).value;
				document.getElementById('in_production_qty_final').value=document.getElementById('in_production_qty_'+material_code).value;
				//document.getElementById('used_final').value=document.getElementById('qty_required').value;
				
				document.getElementById('material_name').value=document.getElementById('material_name_'+material_code).value;
				document.getElementById('vendor_id').value=document.getElementById('vendor_id_'+material_code).value;
				
				document.getElementById('material_receive_id').value=document.getElementById('material_receive_id_'+material_code).value;
				document.getElementById('inventory_qty_unit').value=document.getElementById('inventory_qty_unit_'+material_code).value;
				document.getElementById('inventory_unit_type').value=document.getElementById('inventory_unit_type_'+material_code).value;
				document.getElementById('bom_qty_per_item').value=document.getElementById('bom_qty_per_item_'+material_code).value;
				document.getElementById('bom_qty_per_item_unit').value=document.getElementById('bom_qty_per_item_unit_'+material_code).value;
				document.getElementById('bom_qty_per_item_unit_type').value=document.getElementById('bom_qty_per_item_unit_type_'+material_code).value;
				document.getElementById('qc_qty').value=document.getElementById('qc_qty_'+material_code).value;
				document.getElementById('mat_name').value=document.getElementById('mat_name_'+material_code).value;
				document.getElementById('pending_receive_qty').value=document.getElementById('pending_receive_qty_'+material_code).value;
				document.getElementById('sgcf').value=document.getElementById('sgcf_'+material_code).value;
				document.getElementById('material_type').value=document.getElementById('material_type_'+material_code).value;
				document.getElementById('bom_unit_name').value=document.getElementById('bom_unit_name_'+material_code).value;
				document.getElementById('inventory_unit_name').value=document.getElementById('inventory_unit_name_'+material_code).value;

				convertedInventory=convertInputValue(document.getElementById('inventory_qty_final').value,document.getElementById('bom_unit_name').value,document.getElementById('bom_qty_per_item_unit_type').value,document.getElementById('inventory_unit_name').value,document.getElementById('inventory_unit_type').value,document.getElementById('sgcf').value);
				
				qty_required = parseFloat(document.getElementById('qty_required').value); 				     
				balanceInventory=convertedInventory - qty_required;
				
				balanceInventory = balanceInventory.toFixed(5);
				
				balanceInventoryPU=convertInputValue(balanceInventory,document.getElementById('inventory_unit_name').value,document.getElementById('inventory_unit_type').value,document.getElementById('bom_unit_name').value,document.getElementById('bom_qty_per_item_unit_type').value,document.getElementById('sgcf').value);
				
				document.getElementById('balance_final').value = balanceInventoryPU.toFixed(5);
				
				used_finalPU = document.getElementById('inventory_qty_final').value - balanceInventoryPU;
				
				used_finalPU = used_finalPU.toFixed(5);
				
				document.getElementById('used_final').value = document.getElementById('qty_required').value;
				
				//alert("Converter Inventory CU : "+convertedInventory+" Balance Inventory CU : "+balanceInventory+" Balance Inventory PU : "+balanceInventoryPU+" Used Inventory PU : "+used_finalPU);
				
				if(convertedInventory < qty_required)
				{
				    alert("Add Qty must be less than Net Inventory Qty "+ convertedInventory);
				}
				else
				{
				    status = true;	
				}
				
				
				//alert(document.getElementById('balance_final').value);
				
			}
		
		return status;
		
		}
		
	</script>
{/literal}

{if $mode eq "assign"}
<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
			    {if $material_info }
				<fieldset style="padding-top:3px;">
					<legend>{$title}</legend>
					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr><td align="left" width="20%" valign="top"><strong>Material Id</strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top">{$material_id}</td></tr>
						{if $material_info[0].material_code ne ""}<tr><td align="left" width="20%" valign="top"><strong>Material Name</strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top">{$material_name|wordwrap:50:"<br/>"}</td></tr>{/if}
					</table>
					<br>
					<table width="100%" class="matgrid" cellpadding="0" cellspacing="0">
					<tr>
						<th align="center">Select</th>
						<th align="left">Material Code</th>
						<th align="left">Qty in Stock</th>
						<th align="left">Qty in Production</th>
						<th align="left">Net Inventory</th>
						<th align="left">Vendor</th>
					</tr>
					{foreach from=$material_info name="mat_info" item="mat_info"}
					
					{if $mat_info.material_code ne ""}
					 <tr>
					    {assign var="net_inventory" value=$mat_info.inventory_qty-$mat_info.in_production_qty}
						<td align="center"><input name="material_code" id="material_code_{$mat_info.material_code}" type="radio" value="{$mat_info.material_code}" /></td>
						<td align="left">{$mat_info.material_code}</td>
						<td align="left">{$mat_info.inventory_qty} {$mat_info.inventory_unit_name}</td>
						<td align="left">{$mat_info.in_production_qty|string_format:"%f"} {$mat_info.inventory_unit_name}</td>
						<td align="left">{$net_inventory|string_format:"%f"} {$mat_info.inventory_unit_name}</td>
						<td align="left">{$mat_info.vendor_name|wordwrap:"20":"<br>"}</td>
						<input type="hidden" name="material_master_id_{$mat_info.material_code}" value="{$mat_info.material_master_id}" id="material_master_id_{$mat_info.material_code}" />
						<input type="hidden" name="in_production_qty_{$mat_info.material_code}" value="{$mat_info.in_production_qty}" id="in_production_qty_{$mat_info.material_code}" />
						<input type="hidden" name="inventory_qty_{$mat_info.material_code}" value="{$net_inventory}" id="inventory_qty_{$mat_info.material_code}" />
						<input type="hidden" name="material_receive_id_{$mat_info.material_code}" value="{$mat_info.material_receive_id}" id="material_receive_id_{$mat_info.material_code}" />
						
						<input type="hidden" name="material_name_{$mat_info.material_code}" value="{$mat_info.material_name}" id="material_name_{$mat_info.material_code}" />
						<input type="hidden" name="vendor_id_{$mat_info.material_code}" value="{$mat_info.vendor_id}" id="vendor_id_{$mat_info.material_code}" />
						

						<input type="hidden" name="inventory_qty_unit_{$mat_info.material_code}" value="{$mat_info.inventory_qty_unit}" id="inventory_qty_unit_{$mat_info.material_code}" />
						<input type="hidden" name="inventory_unit_type_{$mat_info.material_code}" value="{$mat_info.inventory_unit_type}" id="inventory_unit_type_{$mat_info.material_code}" />
						<input type="hidden" name="material_receive_id_{$mat_info.material_code}" value="{$mat_info.material_receive_id}" id="material_receive_id_{$mat_info.material_code}" />
						<input type="hidden" name="bom_qty_per_item_{$mat_info.material_code}" value="{$mat_info.bom_qty_per_item}" id="bom_qty_per_item_{$mat_info.material_code}" />
						<input type="hidden" name="bom_qty_per_item_unit_{$mat_info.material_code}" value="{$mat_info.bom_qty_per_item_unit}" id="bom_qty_per_item_unit_{$mat_info.material_code}" />
						<input type="hidden" name="bom_qty_per_item_unit_type_{$mat_info.material_code}" value="{$mat_info.bom_unit_type}" id="bom_qty_per_item_unit_type_{$mat_info.material_code}" />
						<input type="hidden" name="qc_qty_{$mat_info.material_code}" value="{$mat_info.qc_qty}" id="qc_qty_{$mat_info.material_code}" />
						<input type="hidden" name="mat_name_{$mat_info.material_code}" value="{$mat_info.mat_name}" id="mat_name_{$mat_info.material_code}" />
						<input type="hidden" name="pending_receive_qty_{$mat_info.material_code}" value="{$mat_info.pending_receive_qty}" id="pending_receive_qty_{$mat_info.material_code}" />
						<input type="hidden" name="sgcf_{$mat_info.material_code}" value="{$mat_info.sgcf}" id="sgcf_{$mat_info.material_code}" />
						<input type="hidden" name="material_type_{$mat_info.material_code}" value="{$mat_info.material_type}" id="material_type_{$mat_info.material_code}" />
					        <input type="hidden" name="bom_unit_name_{$mat_info.material_code}" value="{$mat_info.bom_unit_name}" id="bom_unit_name_{$mat_info.material_code}" />
						<input type="hidden" name="inventory_unit_name_{$mat_info.material_code}" value="{$mat_info.inventory_unit_name}" id="inventory_unit_name_{$mat_info.material_code}" />
						
					 </tr>
					 {else}
					 <tr>
						<td colspan="5" align="center"><font color="red">No material variant found.</font></td>
					 </tr>
					 {/if}
					{/foreach}
					</table>
					
					<br>
			
					<form name="frmMaterialAssign" id="frmMaterialAssign" action="{$smarty.server.PHP_SELF}" method="post" onsubmit="return checkMaterial();">
						
					<input type="hidden" name="mode" value="{$mode}" />
					<input type="hidden" name="qcid" value="{$qcid}" />
					<input type="hidden" name="cid_prev" value="{$cid_prev}" />
					<input type="hidden" name="batch_id" value="{$batch_id}" />
					<input type="hidden" name="item_id" value="{$item_id}" />
					<input type="hidden" name="material_code" id="material_code" value="" />
					<input type="hidden" name="mat_master_id_final" id="mat_master_id_final" value="" />
					<input type="hidden" name="inventory_qty_final" id="inventory_qty_final"value="" />
					<input type="hidden" name="in_production_qty_final" id="in_production_qty_final"value="" />
					<input type="hidden" name="inventory_qty_unit" value="" id="inventory_qty_unit" />
					<input type="hidden" name="inventory_unit_type" value="" id="inventory_unit_type" />
					<input type="hidden" name="used_final" id="used_final" value="" />
					<input type="hidden" name="balance_final" id="balance_final" value="" />
					<input type="hidden" name="material_receive_id" value="" id="material_receive_id" />
					<input type="hidden" name="bom_qty_per_item" value="" id="bom_qty_per_item" />
					<input type="hidden" name="bom_qty_per_item_unit" value="" id="bom_qty_per_item_unit" />
					<input type="hidden" name="bom_qty_per_item_unit_type" value="" id="bom_qty_per_item_unit_type" />
					<input type="hidden" name="qc_qty" value="" id="qc_qty" />
					<input type="hidden" name="mat_name" value="" id="mat_name" />
					<input type="hidden" name="pending_receive_qty" value="" id="pending_receive_qty" />
					<input type="hidden" name="sgcf" value="" id="sgcf" />
					<input type="hidden" name="material_type" value="" id="material_type" />
					<input type="hidden" name="bom_unit_name" value="" id="bom_unit_name" />
					<input type="hidden" name="inventory_unit_name" value="" id="inventory_unit_name" />
					<input type="hidden" name="batch_code" id="batch_code" value="{$batch_code}" />
					<input type="hidden" name="material_name" value="" id="material_name" />
					<input type="hidden" name="vendor_id" value="" id="vendor_id" />
					
					{if $mat_info.material_code ne ""}
					<lable>Add Qty :</lable>
					<input name="qty_required" id="qty_required" value="{if $qty_required > 0 } {$qty_required} {/if}" />
					<input type="hidden" name="return_url" id="return_url" value="{$return_url}">
					<input type="hidden" name="page" id="page" value="{if $page ne ''}{$page}{else}1{/if}">
					<input type="submit" value="Add Material">&nbsp;&nbsp;
					{/if}
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
					</form>
				</fieldset>
				{else}
				    <div style="height:100;"><div style="margin-top:100px;color:red;">No material variant found.</div></div>
				{/if}
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>
{else}
<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset style="padding-top:3px;">
					<legend>{$title}</legend>
					{if $material_count gt 1}
					You are about to delete material code <strong>{$material_code}</strong> <br/>
					Are you sure you want to continue with this operation?<br/><br/>
					<form name="frmMaterialAssign" id="frmMaterialAssign" action="{$smarty.server.PHP_SELF}" method="post">
					<input type="hidden" name="mode" value="{$mode}" />
					<input type="hidden" name="plan_material_id" value="{$plan_material_id}" />
					<input type="hidden" name="material_id" value="{$material_id}" />
					<input type="hidden" name="batch_id" value="{$batch_id}" />
					<input type="hidden" name="batch_code" value="{$batch_code}" />
					<input type="hidden" name="material_code" value="{$material_code}" />
					<input type="hidden" name="plan_material_id" value="{$plan_material_id}" />
					<input type="submit" value=" Confirm &amp; Delete ">&nbsp;&nbsp;
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close"> 
					</form>
					{else}
					You cannot delete the material code <strong>{$material_code}</strong> <br/>
					The material is required in BOM.<br/><br/>
					 <input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">    
					{/if}
				</fieldset> 
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>
{/if}