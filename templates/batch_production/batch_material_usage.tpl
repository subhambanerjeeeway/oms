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
						<th align="center">Batch Code</th>
						<th align="left">Status</th>
					</tr>
					{foreach from=$batch_material_usage name="bmu" item="bmu"}
					
					{if $bmu.batch_code ne ""}
					 <tr>
						<td align="left">{$bmu.batch_code}</td>
						<td align="left">{$bmu.status_name}</td>
					 </tr>
					 {else}
					 <tr>
						<td colspan="2" align="center"><font color="red">Material is not used in any other batches.</font></td>
					 </tr>
					 {/if}
					{/foreach}
					</table>
					<br />
					Material receive informaton for
					{if $isFreeMaterial eq 'Y' }
					<a title="Click to view" href="../shipments/free_material_receive.php?material_receive_id={$smarty.request.material_receive_id}&material_id={$smarty.request.material_id}&delivery_id={$smarty.request.delivery_id}" target="_BLANK">
					{else}
				        <a title="Click to view" href="../shipments/material_receive.php?material_receive_id={$smarty.request.material_receive_id}&material_id={$smarty.request.material_id}&delivery_id={$smarty.request.delivery_id}" target="_BLANK">
					{/if}
					<span style="color:blue;">{$material_code}</span>
					</a>
					<br />
					<input id="close" type="button" onclick="javascript:self.parent.tb_remove()" value=" Close " name="close">
				</fieldset>
				
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>