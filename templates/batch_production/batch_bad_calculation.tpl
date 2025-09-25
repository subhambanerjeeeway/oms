<form name="frmBadCalculation" id="frmBadCalculation" method="POST" action="{$smarty.server.PHP_SELF}">
	<input type="hidden" name="mode" id="mode" value="update">
	<input type="hidden" name="batch_id" id="batch_id" value="{$smarty.request.batch_id}">
	<input type="hidden" name="material_info_id" id="material_info_id" value="{$smarty.request.material_info_id}">
	<input type="hidden" name="good" id="good" value="{$basic_info.good}">
	<input type="hidden" name="bad_total" id="bad_total" value="{$basic_info.bad}">
	<table align="center" cellpadding="3" cellspacing="3" border="0">
		<tr>
			<td><b>Good</b></td>
			<td><input type="text" name="good" id="good" value="{$basic_info.good}" size="8" maxlength="18" onkeyup="javascript: calculateBad()"  onblur="javascript: calculateBad()" readonly />&nbsp;{$basic_info.material_use_unit_name}</td>
		</tr>
		<tr>
			<td>Defective</td>
			<td><input type="text" name="defective" id="defective" value="{$basic_info.defective}" {if $save eq '0'}readonly{/if} size="8" maxlength="18" onkeyup="javascript: calculateBad()"  onchange="javascript: calculateBad()">&nbsp;{$basic_info.material_use_unit_name}</td>
		</tr>
		<tr>
			<td>Dropped</td>
			<td><input type="text" name="dropped" id="dropped" value="{$basic_info.dropped}" {if $save eq '0'}readonly{/if} size="8" maxlength="18" onkeyup="javascript: calculateBad()"  onchange="javascript: calculateBad()">&nbsp;{$basic_info.material_use_unit_name}</td>
		</tr>
		<tr>
			<td>Other</td>
			<td><input type="text" name="other" id="other" value="{$basic_info.other}" {if $save eq '0'}readonly{/if} size="8" maxlength="18" onkeyup="javascript: calculateBad()"  onchange="javascript: calculateBad()">&nbsp;{$basic_info.material_use_unit_name}</td>
		</tr>
		<tr>
			<td><b>Total Bad</b></td>
			<td><input type="text" name="bad" id="bad" value="{$basic_info.bad}" readonly size="8" maxlength="18" onkeyup="javascript: calculateBad()"  onchange="javascript: calculateBad()">&nbsp;{$basic_info.material_use_unit_name}</td>
		</tr>
		<tr>
			<td><b>Total Used</b></td>
			<td><input type="text" name="used" id="used" value="{$basic_info.totalUsed}" readonly size="8" maxlength="18"  onkeyup="javascript: calculateBad()" onchange="javascript: calculateBad()">&nbsp;{$basic_info.material_use_unit_name}</td>
		</tr>
		<tr>
			<td colspan="2"><div id="message" style="color:red;"></div></td>
		</tr>
		
		<tr>
			<td colspan="2" align="center">{if $save eq '1'}<input type="submit" name="submit" id="submit" value="Submit">&nbsp;{/if}<input type="button" name="close" id="close" value=" close " onclick="javascript:self.parent.tb_remove()"></td>
		</tr>
		
	</table>
</form>
{literal}
<script language="JavaScript">
	function calculateBad()
	{
		
		if(isNaN(document.getElementById("defective").value)==true)
		{
			alert("Defective will be numeric");
			document.getElementById("defective").value='';
			document.getElementById("defective").focus();
			return false;
		}
		if(isNaN(document.getElementById("dropped").value)==true)
		{
			alert("Dropped will be numeric");
			document.getElementById("dropped").value='';
			document.getElementById("dropped").focus();
			return false;
		}
		if(isNaN(document.getElementById("other").value)==true)
		{
			alert("Other will be numeric");
			document.getElementById("other").value='';
			document.getElementById("other").focus();
			return false;
		}
		if(isNaN(document.getElementById("bad").value)==true)
		{
			alert("Bad will be numeric");
			document.getElementById("bad").value='';
			document.getElementById("bad").focus();
			return false;
		}

		var defective=document.getElementById("defective").value;
		var dropped=document.getElementById("dropped").value;
		var other=document.getElementById("other").value;
		var bad_total=document.getElementById("bad_total").value;
		var bad=parseFloat(Number(defective)+Number(dropped)+Number(other));
		document.getElementById("bad").value=bad;
		var good = parseFloat(document.getElementById("good").value);
		var totalUsed = good + bad;
		document.getElementById("used").value = totalUsed;
		
		var total_inventory = {/literal}{$basic_info.inventory_qty}{literal};
		
		if(totalUsed > total_inventory)
		{
			document.getElementById("message").innerHTML="Total used quantity cannot be greater than current inventory("+total_inventory+" un) ";
			document.getElementById("submit").disabled = true;
			return false;
		}
		else
		{
			document.getElementById("message").innerHTML="";
		       	document.getElementById("submit").disabled = false;
		}
		
		
	}
</script>
{/literal}