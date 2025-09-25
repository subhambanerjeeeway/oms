{include file="js/specified_dropdownseach.js"}
{literal}
<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
<style>
div.tile {
	height:10em;
}
.txtboxs{
	width:150px;
}
</style>
<script>
$(document).ready(function() {
$('#material_code').bind('keypress', function(e) {
	if(e.keyCode==13){
		submitprocess('Info');
	}
});

$('#search_loc').bind('keypress', function(e) {
	if(e.keyCode==13){
		submitprocess('Add');
	}
});
});
show_hide(5);
</script>

<style type="text/css">
	#roomlist li {display:inline;margin:10px;cursor: pointer;}
</style>
<script type="text/javascript">
	
	function del_loc(url)
	{
		var choice=confirm("Are you sure you want to remove the location ?");
		if(choice)
		{
			window.location=url;
		}
	}
	
	function submitprocess(val)
	{
		if(val=="Info"){
			
			document.getElementById("process").value = val;
			document.frm_new_inv_loc.submit();
			
		}
		else
		{
			if(document.getElementById("search_loc").value != "")
			{
				document.getElementById("process").value = val;
				document.frm_new_inv_loc.submit();
			}
			else
			{
				alert("Location cannot be left blank");
				document.getElementById("material_code").focus();
			}
			
		}	
	}
	
</script>
{/literal}
<center>
<form method="get" name="frm_new_inv_loc" id="frm_new_inv_loc">
<div>
	{if $message}
	<fieldset style="width:480px;"><div style="color:red">{$message}</div></fieldset>
	{/if}
	<fieldset style="width:480px;"><legend>Material Info</legend>
		<table cellspacing="10" style="width:350px;">
			<tr>
				<td width="100px"><span style="color:red;">*</span>Material Code </td>
				<td>
				<div id="txtArea3">
			<input type="text" class="txtboxs" value="{$mat_info.material_code}" name="material_code" id="material_code" />
			</div></td>
			<td><input type="button" name="process_info" id="process_info" onclick="submitprocess('Info');" value="Info"/> </td>
				
			</tr>
			<tr>
				<td valign="top">Material Name </td>
				<td colspan="2">{$mat_info.material_name}</td>
			</tr>
			<tr>
				<td>Material ID </td>
				<td colspan="2">{$mat_info.id}</td>
			</tr>
			
			<tr>
				<td>Inventory Qty </td>
				<td colspan="2">{$planned_qty_detail.converted_inventory_qty} {$planned_qty_detail.convertedUnit}</td>
			</tr>
			
			<tr>
				<td>Planned Qty </td>
				<td colspan="2">{$planned_qty_detail.converted_planned_qty} {$planned_qty_detail.convertedUnit}</td>
			</tr>
			{if $planned_qty_detail.deficit_qty }
			<tr>
				<td colspan="2" align="center"><span style="color:red"> Stock deficit : {$planned_qty_detail.deficit_qty} {$planned_qty_detail.convertedUnit}</span></td>
			</tr>
			{/if}
		</table>
		<input type="hidden" name="process" value="{$process}" id="process" />
	</fieldset>
	<fieldset style="width:480px;" {if empty($mat_info.id)} disabled="disabled" {/if}><legend>Location Assignment</legend>
	<table cellspacing="10">
		
		        <tr>
				<td><span style="color:red;">*</span>Location</td>
				<td>
				<input name="search_loc" id="search_loc" title="Tips : Use location format F101-A as F101A" required />
				<input style="margin-left: 50px;" type="button" name="process_add" id="process_add" value="Add" onclick="submitprocess('Add');" title="Assign a new location to the selected material.">
				</td>
			</tr>
			<tr>
				<td colspan="2">
					
				</td>
			</tr>
			<tr>
				<td colspan="2" align="center">
					<input type="button" name="process_submit" id="process_submit" value="Submit & Finish" title="Assign and finish adding location for the selected material." onclick="submitprocess('Submit');"/>
					<input type="reset" name="reset_form" id="reset_form" value="Cancel"/> 
				</td>
			</tr>
			
		</table>
		Fields with (<span style="color:red;">*</span>) cannot be left blank.
	</fieldset>
	
	<fieldset style="width:480px;" {if empty($mat_info.id)} disabled="disabled" {/if}><legend>Material Locations</legend>
		(Click on material location to remove them)
		{if $mat_info.material_code }
		<ul id="roomlist">
		{foreach from=$selected_inventory_cell item=inventory_cell}
		   <li><a onclick="del_loc('new_inventory_location.php?material_code={$mat_info.material_code}&cell_id={$inventory_cell.id}&process=remove_mat');">{$inventory_cell.loc_id_num}</a></li>
		{/foreach}
		</ul>
		{/if}
	</fieldset>
</div></form>
</center>
