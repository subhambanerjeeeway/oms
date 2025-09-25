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
<form name="frmQC" method="post" action="qc_status.php?qc_status={$smarty.request.qc_status}">
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="qcid" id="qcid" value="">
<input type="hidden" name="mate_code" id="mate_code" value="">
<input type="hidden" name="return_url" id="return_url" value="qc">
<input type="hidden" name="cid" id="cid" value="">
<table width="100%"><tr><td width="30%">
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%"><!--<input type="button" value="  New  " name="btnNew" class="buttons" onClick="javascript: document.getElementById('new_qc').style.display='inline';" />-->

    <input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='qc_status.php?mode=all&qc_status={$smarty.request.qc_status}';" />
	
    </td>
    
    <td align="center" valign="middle">
   </td>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="  Search  " onclick="javascript: document.getElementById('search').style.display='inline';" /></td>
    
  </tr>
</table>
</td><td width="70%">
Status:<select onchange="javascript: location.href='qc_status.php?mode=all&qc_status='+this.value">
			<option value="pending">--Select--</option>
			<option value="all" {if $smarty.request.qc_status eq "all"}selected{/if}>All</option>
			<option value="pending" {if $smarty.request.qc_status eq "pending"}selected{/if}>Pending</option>
			<option value="process" {if $smarty.request.qc_status eq "process"}selected{/if}>In-Process</option>
			<option value="submit" {if $smarty.request.qc_status eq "submit"}selected{/if}>Submitted</option>
			<option value="released" {if $smarty.request.qc_status eq "released"}selected{/if}>Released</option>
			<option value="rejected" {if $smarty.request.qc_status eq "rejected"}selected{/if}>Rejected</option>
			<option value="cancelled" {if $smarty.request.qc_status eq "cancelled"}selected{/if}>Cancelled</option>
			<!--<option value="deviation" {if $smarty.request.qc_status eq "deviation"}selected{/if}>Deviations</option>-->
		</select>
   </td>
</tr></table>



<!--    NEW QC SELECT MATERIAL DIV  -->
<div style="clear:both;"><DIV id="new_qc" style="display: none;">
	Select a Material:
	<select name="material_code" onchange="javascript: location.href='qc.php?code='+this.value">
		<option value="0">--Select--</option>
	{foreach from=$pending_qcs item=qc}
		<option value="{$qc.material_code}">{$qc.material_name} {$qc.material_code}</option>
	{/foreach}
	</select>
      </div></div>

<!-- END OF NEW QC  -->

<!--  SEARCH DIV  -->
<div id="search" style="display:none;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
		<td align="left">&nbsp;</td>
	  </tr>
	   <tr>
            	 <td colspan="2" align="center"><input type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/>&nbsp;</td>
		 <td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
	  <tr>
            <td width="21%" style="padding-left:7px;" align="left"><strong>Find QC</strong></td>
            <td width="28%"></td>
            <td colspan="3" class="home_links" align="right" style="padding-right:15px;">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3" align="left" valign="top">
              <table width="80%" border="0" cellspacing="2" cellpadding="4">
              <tr>
            	<td align="left">Material Code&nbsp;:</td>
           	<td><input name="txtPo" type="text" value="" class="txtboxs" autocomplete="off" /></td>
             </tr>
             <tr>
		<td align="left">Supplier Name&nbsp;:</td>
		<td><div id=txtArea ><input type="text" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="vendor" onkeyup="specified_search_function_for_qc(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_qc');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" /></div><div id="search_vendor" style="display:none;" class="tile"></div>
		</td>
          </tr>
	  <tr>
            <td align="left">Material Name&nbsp;:</td>
            <td><div id=txtArea2 >
		<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="material" onkeyup="specified_search_function_for_qc(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','{if $smarty.request.qc_status=='pending'}material_pending_qc{elseif $smarty.request.qc_status=='all'}material_qc_all{else}material_qc{/if}');" value="" ><input type="hidden"  id='material_idval'  name='material_idval' /></div><div id="search_material" style="display:none;" class="tile" ></div></td>
          </tr>
	  <tr>
            <td align="left">Material ID&nbsp;:</td>
            <td>
		<input type="text" name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="search_material_id">
	    </td>
          </tr>
 	 <tr>
            <td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/>&nbsp;</td>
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
     <td colspan="11"></td>
  </tr>
<tr>
     <td class="purchaseorder_page_search_bar" colspan="11"><div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div></td>
  </tr>
  <tr>
    <td class="textbox_text_delimited"><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=qbiid{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">QC ID</a></td>
    <td class="textbox_text_delimited"><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=mmid{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Material Id</a></td>
    <td class="textbox_text_delimited"><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=material_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Material Name</a></td></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=material_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Material Code</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=date_delivery{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Delivery Date</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=date_received{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Receive Date</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=vendor_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">Supplier Name</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=modified_on{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">QC Date</a></td>
    <td class="textbox_text_delimited"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=qc_status{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&qc_status={if $smarty.request.qc_status}{$smarty.request.qc_status}{else}{$smarty.session.qc_status}{/if}">QC Status</a></td>
   {if $smarty.session.qc_status eq 'released'}<td class="textbox_text_delimited">Location</td>{/if}
   <td class="textbox_text_delimited"><b>Operation</b></td>
  </tr>
  {assign var=count value=0}
  {foreach from=$qc_info item=qc_info}
	{if $qc_info.qbiid ne $count || !$qc_info.qbiid}
  <tr>
    <td><a href="qc.php?last_id={$qc_info.qbiid}&code={$qc_info.material_code}&vendor={$qc_info.vmid}&page_action=qc&color=Y2">{$qc_info.qbiid}</a></td>
    <td>{$qc_info.mmid}</td>
    <td>{if $qc_info.mrqc lt "2" && $qc_info.mrqc eq "1"}<a href="qc.php?code={$qc_info.material_code}&page_action=qc&color=Y2" title="Perform QC">{$qc_info.material_name}</a>{else}{$qc_info.material_name}{/if}</td>
    <td><a href="{if $qc_info.po_id eq "0"}free_material_receive.php?material_receive_id={$qc_info.mrid}&material_id={$qc_info.mmid}&delivery_id={$qc_info.delivery_receiver_id}{else}material_receive.php?material_receive_id={$qc_info.mrid}&material_id={$qc_info.mmid}&delivery_id={$qc_info.delivery_receiver_id}{/if}" target="_blank">{$qc_info.material_code}</td>
    <td>{include file="date.tpl" date=$qc_info.date_delivery}</td>
     <td>{include file="date.tpl" date=$qc_info.date_received}</td>
    <td>{$qc_info.vendor_name}</td>
    <td>{include file="date.tpl" date=$qc_info.modified_on}</td>
    <td>{if $qc_info.qc_status eq ''} Pending {else}{$qc_info.qc_status}{/if}</td>
    {if $smarty.session.qc_status eq 'released'}
    <td>
	{if $qc_info.location eq 0}
		Not Assigned
	{else}
		{foreach from=$qc_info.location item=loc_info name=loc_info}
		{if $smarty.foreach.loc_info.index gt 0} || {/if}<a href="../material/material_location_assign.php?mode=edit&qcid={$loc_info.qcid}&mate_code={$loc_info.material_code}&return_url=qc&cid={$loc_info.id}&height=200&width=600" class="thickbox"><font color="Red"><b>{$loc_info.loc_id_num}</b></font></a>  
		{/foreach}
	{/if}
    </td>
    {/if}
    <td align="center">{if $qc_info.qc_status != "Released"}<input type="button" name="btnStart" value="Start QC" onclick="javascript: location.href='check_befor_qc.php?code={$qc_info.material_code}&qcId={$qc_info.qbiid}'">{/if}</td>
  </tr>
	{assign var=count value=$qc_info.qbiid}
	{/if}
  {foreachelse}
   <tr><td colspan="11">No Record Listed</td></tr>

  {/foreach}
<tr>
     <td class="purchaseorder_page_search_bar" colspan="11"><div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div></td>
  </tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
