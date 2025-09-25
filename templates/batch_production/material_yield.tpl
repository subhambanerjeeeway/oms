{literal}
        <style type="text/css">
	    .matgrid {width:100%;}
	    .matgrid, .matgrid td, .matgrid th{border:solid 1px grey;}
	    .matgrid td, .matgrid th{padding:2px;}
	    .matgrid tr th{background-color:#99ccff;}
	    p{padding: 2px 0px 2px 0px!important;text-align:left;}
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
					 <div>
					    <p><strong>Material ID :</strong> {$mr.mat_id}</p>
					    <p><strong>Material Name :</strong> {$mr.material_name}</p>
					    <p><strong>Material Code :</strong> {$mr.material_code}</p>
					 </div>
					<table width="100%" class="matgrid" cellpadding="0" cellspacing="0">
					<tr>
						<th align="center">Batch Code</th>
						<th align="left">Status</th>
						<th align="left">Total Used</th>
					</tr>
					{foreach from=$batch_material_usage name="bmu" item="bmu"}
					
					{if $bmu.batch_code ne ""}
					 <tr>
						<td align="left">{$bmu.batch_code}</td>
						<td align="left">{$bmu.status_name}</td>
						<td align="left">{$bmu.total_used_qty} {$bmu.bom_qty_per_item_unit}</td>
					 </tr>
					 {else}
					 <tr>
						<td colspan="2" align="center"><font color="red">Material is not used in any other batches.</font></td>
					 </tr>
					 {/if}
					{/foreach}
					</table>
					<div>
					<p><strong>Inventory Received :</strong> {$mr.qty_received} {$inventory_unit}</p>
					<p><strong>Total Used :</strong> {$total_used_batch_qty} {$inventory_unit}</p>
					<p><strong>Total Yield(%) :</strong> {$total_yeild}%</p>
					</div>
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
				</fieldset>
				
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>