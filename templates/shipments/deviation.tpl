{include file="js/specified_dropdownseach.js"}
	{literal}
		<script language="javascript">
			function search_mode()
			{
				document.getElementById("mode").value="search";
			}
		</script>
	{/literal}
{capture name=content}
<form name="frmQC" method="post" action="">
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="qc_status" id="qc_status" value="{$qc_status}">
<input type="hidden" name="mate_code" id="mate_code" value="">
<input type="hidden" name="return_url" id="return_url" value="qc">
<input type="hidden" name="cid" id="cid" value="">

<!--TABLE FOR SEARCH ACTIVATION-->
<table width="100%">
	<tr>
		<td width="95%"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	  	<tr>
	    		<td align="center" valign="middle" width="33%">
				<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='deviation.php?qc_status=showdeviationlist';" />
			</td>
	    
	    		<td align="center" valign="middle">
	    		
	   		</td>
	    		<td align="center" valign="middle" width="33%">
	    			<input class="buttons" type="button" value="  Search  " onclick="javascript: document.getElementById('search').style.display='inline';" />
	    		</td>
	    
	  	</tr>
		</table></td>
		<td width="5%"><a href="{$smarty.server.REQUEST_URI}&print=print&mode=search&mat_code={$smarty.request.mat_code}&dev_log={$smarty.request.dev_log}" target="_blank"><font color="Red"><b>Print</b></font></a></td>
	</tr>
</table>
<!--END TABLE FOR SEARCH ACTIVATION-->


<!--  SEARCH DIV  -->
<div id="search" style="display:none;">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left">&nbsp;</td>
          </tr>
          <tr>
           	<td width="21%" style="padding-left:7px;" align="left"><strong>Find QC</strong></td>
            	<td width="28%"></td>
            	<td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="4">
			<tr>
		    		<td align="left">Material Code&nbsp;:</td>
		   		<td><input name="mat_code" type="text" value="" class="txtboxs" autocomplete="off" /></td>
		     	</tr>
		     	<tr>
		    		<td align="left">Deviation Log&nbsp;:</td>
		    		<td>
					<input type="text" name="dev_log" class="txtboxs" AUTOCOMPLETE=OFF  value="" >
				</td>
		  	</tr>
	 	 	<tr>
		    		<td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="submit" value="SEARCH" onclick="search_mode();"/>&nbsp;</td>
		   	</tr>
                </table>
            	</td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
</div>
<!-- END OF SEARCH DIV -->

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 	<tr>
     		<td colspan="10">
     		</td>
  	</tr>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="10">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=id{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Deviation Id</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=deviation_log{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Deviation Log</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=material_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Material Code</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=qc_id{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">QC Id</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Deviation Date</a></td>
		<td class="textbox_text_delimited" NOWRAP>Record of Events</td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=investigation_by{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Investigation By</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=approve{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Approved</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=approved_by{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Approved By</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=approved_on{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Approved On</a></td>
  	</tr>
	  {foreach from=$deviationlist item=list}
  	<tr>
  		<td valign="top">{$list.id}</td>
  		<td valign="top">{$list.deviation_log}</td>
  		<td valign="top"><a href="{if $list.po_id eq "0"}free_material_receive.php?material_receive_id={$list.mrid}&material_id={$list.mmid}&delivery_id={$list.delivery_receiver_id}{else}material_receive.php?material_receive_id={$list.mrid}&material_id={$list.mmid}&delivery_id={$list.delivery_receiver_id}{/if}" target="_blank">{$list.material_code}</a></td>
  		<td valign="top"><a href="qc.php?last_id={$list.qc_id}&code={$list.material_code}&vendor=&page_action=qc&color=Y2" target="_blank">{$list.qc_id}</a></td>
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
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div>
     		</td>
  	</tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
