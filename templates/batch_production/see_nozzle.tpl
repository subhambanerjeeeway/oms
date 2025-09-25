<br/>
<h2>{$title}</h2>
<br/>
<form name="frmNozzle" action="set_nozzle.php" method="POST">
    <input type="hidden" name="mode" value="{$mode}" />    
    <table width="70%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	    <td><b>Batch Code</b></td>
	    <td>
		{$batchinfo.batch_code}
		<input type="hidden" name="batch_id" id="batch_id" value="{$batchinfo.id}" size="8" readonly />
	    </td>
	</tr>
	<tr>
	    <td><b>Specific Gravity</b></td>
	    <td>
		<input type="text" name="spg" id="spg" value="{$spgr}" size="8"  style="text-align:right;" readonly="readonly" />
		
	    </td>
	</tr>
	<tr>
	    <td><b>Fill Requirement</b></td><td><input type="text" name="itemsize" id="itemsize" value="{$itemsize}" size="8" readonly   style="text-align:right;"/> {$itemUnitName}<input type="hidden" name="itemUnitId" id="itemUnitId" value="{$itemUnitId}" /><input type="hidden" name="itemUnitType" id="itemUnitType" value="{$itemUnitType}" /></td>
	    <td><b>Minimum Wt.</b></td><td><input type="text" name="minWeight" id="minWeight" value="{$minWeight}" size="8"  style="text-align:right;" readonly="readonly" /> gram</td>
	</tr>
    </table>

    <table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	    <td colspan="9">&nbsp;</td>
	</tr>
	<tr>
	    <td><b>Check#</b></td>
	    <td colspan="8">Checked By/Date/Time</td>
	</tr>
	<tr>
	    <td><b>Head No.</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
	    <td align="center">{$smarty.section.nozzleindex.index}</td>
	    {/section}
	    <td align="center"><b>Total</b></td>
	    <td align="center"><b>Average</b></td>
	</tr>
	<tr>
	    <td><b>Gross Wt. (g)</b></td>

	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		{assign var='nzid' value=$smarty.section.nozzleindex.index-1}
		<td align="center">
		    <input type="text" name="grwt[]" id="grwt{$smarty.section.nozzleindex.index}" value="{$inductionNozzle.$nzid.grosswtgm}" size="8" readonly  style="text-align:right;" />
		</td>
	    {/section}
	    
	    <td align="center"><input type="text" name="total03" readonly id="total03" value="{$totalOfAveragesGrossWt}" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg03" readonly id="avg03" value="{$GrossWtAVG}" size="8"  style="text-align:right;" /></td>
	</tr>
	<tr>
	    <td><b>Empty Wt. (g)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		{assign var='nzid' value=$smarty.section.nozzleindex.index-1}
		<td align="center"><input type="text" name="empwt[]" id="empwt{$smarty.section.nozzleindex.index}" value="{$inductionNozzle.$nzid.emptywtgm}" size="8" readonly  style="text-align:right;" /></td>
	    {/section}

	    <td align="center"><input type="text" name="total04" readonly id="total04" value="{$totalOfAveragesEmptyWt}" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg04" readonly id="avg04" value="{$EmptyWtAVG}" size="8"  style="text-align:right;" /></td>
	</tr>
	<tr>
	    <td><b>Net Wt. (g)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		{assign var='nzid' value=$smarty.section.nozzleindex.index-1}
		<td align="center"><input type="text" name="netwt[]" id="netwt{$smarty.section.nozzleindex.index}" value="{$inductionNozzle.$nzid.netwtgm}" size="8" readonly  style="text-align:right;" /></td>
	    {/section}
	    <td align="center"><input type="text" name="total05" readonly id="total05" value="{$totalOfAveragesNetWt}" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg05" readonly id="avg05" value="{$NetWtAVG}" size="8"  style="text-align:right;" /></td>
	</tr>


	<tr>
	    <td><b>Net Wt. (oz)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center"><input type="text" name="netwtoz[]" id="netwtoz{$smarty.section.nozzleindex.index}" value="{$inductionNozzle.$nzid.netwtoz}" size="8" readonly   style="text-align:right;"/></td>
	    {/section}    
	    <td align="center"><input type="text" name="total06" readonly id="total06" value="{$totalOfAveragesNetOz}" size="8"   style="text-align:right;"/></td>
	    <td align="center"><input type="text" name="avg06" readonly id="avg06" value="{$NetWtOzAVG}" size="8"   style="text-align:right;"/></td>
	</tr>



	<tr>
	    <td><b>Net Vol. (mL)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		{assign var='nzid' value=$smarty.section.nozzleindex.index-1}
		<td align="center"><input type="text" name="netvolml[]" id="netvolml{$smarty.section.nozzleindex.index}" value="{$inductionNozzle.$nzid.netvolml}" size="8" readonly  style="text-align:right;" /></td>
	    {/section}
	    <td align="center"><input type="text" name="total01" readonly id="total01" value="{$totalOfAveragesMl}" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg01" readonly id="avg01" value="{$MlWtAVG}" size="8"  style="text-align:right;" /></td>
	</tr>
	<tr>
	    <td><b>Net Vol. (fl oz)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		{assign var='nzid' value=$smarty.section.nozzleindex.index-1}
		<td align="center"><input type="text" name="netvolfl[]" id="netvolfl{$smarty.section.nozzleindex.index}" value="{$inductionNozzle.$nzid.netvolfloz}" size="8" readonly  style="text-align:right;" /></td>
	    
	    {/section}

	    <td align="center"><input type="text" name="total02"  id="total02" readonly value="{$totalOfAveragesFlOz}" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg02" id="avg02" readonly value="{$FlOzWtAVG}" size="8"  style="text-align:right;" /></td>
	</tr>
    </table>
</form>