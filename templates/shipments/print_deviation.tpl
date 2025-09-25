<title>Print {$title}</title>
<link href="/templates/css/main.css" rel="stylesheet" type="text/css" />

{capture name=content}
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="qc_status" id="qc_status" value="{$qc_status}">
<input type="hidden" name="mate_code" id="mate_code" value="">
<input type="hidden" name="return_url" id="return_url" value="qc">
<input type="hidden" name="cid" id="cid" value="">

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 	<tr>
     		<td colspan="10">
     		</td>
  	</tr>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="10">
     			<span align="left" width="100%" valign="top" class="leftHead">{$title}</span>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" >Deviation Id</td>
		<td class="textbox_text_delimited" >Deviation Log</td>
		<td class="textbox_text_delimited" >Material Code</td>
		<td class="textbox_text_delimited" >QC Id</td>
		<td class="textbox_text_delimited" NOWRAP>Deviation Date</td>
		<td class="textbox_text_delimited" NOWRAP>Record of Events</td>
		<td class="textbox_text_delimited" NOWRAP>Investigation By</td>
		<td class="textbox_text_delimited" NOWRAP>Approved</td>
		<td class="textbox_text_delimited" NOWRAP>Approved By</td>
		<td class="textbox_text_delimited" NOWRAP>Approved On</td>
  	</tr>
	  {foreach from=$deviationlist item=list}
  	<tr>
  		<td valign="top">{$list.id}</td>
  		<td valign="top">{$list.deviation_log}</td>
  		<td valign="top">{$list.material_code}</td>
  		<td valign="top">{$list.qc_id}</td>
  		<td valign="top">{$list.date}</td>
  		<td valign="top">{$list.record_of_events}</td>
  		<td valign="top">{$list.investigation_by}</td>
  		<td valign="top">{if $list.approve eq '1'}Accepted{elseif $list.approve eq '2'}Rejected{elseif $list.approve eq "0"} {/if}</td>
  		<td valign="top">{$list.approved_by}</td>
  		<td valign="top">{$list.approved_on}</td>
  	</tr>
	  {foreachelse}
   	<tr>
		<td colspan="9">No Record Listed</td>
   	</tr>
  	  {/foreach}
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="10">
     		</td>
  	</tr>
</table>
{/capture}
<SCRIPT language="javascript">window.print()</script>

{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
