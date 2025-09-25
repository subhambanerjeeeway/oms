{include file="js/calendar_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{include file="js/tooltip_js.tpl"}
{include file="js/lightbox.tpl"}
{literal}
<script language="javascript">
function show_div(div_id)
{
	document.getElementById(div_id).style.display="block";
}
function close_div(div_id)
{
	document.getElementById(div_id).style.display="none";
}
function submit_form()
{
	document.getElementById("mode").value="search";
	document.frmDshipments.submit();
}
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

function select_rad(val)
{
	location.href="shipments.php?page_action=mr&color=Z2&sel_search="+val+"&mode=sel_search";
}
</script>
{/literal}
<script language="javascript">
	function go_to_next_page(po_number,material_id,dreceive_id,vendor_id)
	{ldelim}
	   document.frmDshipments.po_number.value=po_number;
	   document.frmDshipments.material_id.value=material_id;
	   document.frmDshipments.vendor_id.value=vendor_id;
	   document.frmDshipments.delivery_id.value=dreceive_id;
	   document.frmDshipments.action="material_receive.php?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&page_action=mr&order_by={$smarty.request.order_by}&order={$smarty.request.order}&color=z2&page={$smarty.request.page}";
	   document.frmDshipments.submit();
	{rdelim}
</script>
{capture name=content}
<form name="frmDshipments" action="shipments.php?status={$smarty.request.status}" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="vendor_id" value="" />
<input type="hidden" name="material_id" value="" />
<input type="hidden" name="delivery_id" value="" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="sel_search" value="{$action}">
<input type="hidden" name="query_str" value="{$query_string}" />
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	<tr>
		<td align="center" valign="middle">{if $smarty.request.mode ne "all"}<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='shipments.php?mode=all&status={$smarty.request.status}';" />{/if}</td>
		<td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="  Search  " onclick="javascript: show_div('search');" /></td>
	</tr>
</table>
<br>
<div id="search" style="display:none;">
	<table width="80%">
		<tr>
			<td>&nbsp;</td>
			<td colspan="2" align="left"><input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" /></td>
			<td align="right"><a href="#" onclick="javascript: close_div('search')"><strong>XCLOSE</strong></a></td>
		</tr>
		<tr>
			<td align="left" style="padding-top:15px; padding-left:15px;">PO Number :  </td>
			<td colspan="2"><input type="text" name="txtPO" class="txtboxs" id="txtPO" AUTOCOMPLETE=OFF value="" /></td>
			<td align="right">&nbsp;</td>
		</tr>
		<tr>
			<td>Vendor Name:</td>
			<td colspan="2"><div id="txtArea"><input type="text" name="vendor" class="txtboxs" AUTOCOMPLETE=OFF id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','only_vendor');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
			</div>
			<div id="search_vendor" style="display:none;" class="tile"></div></td>
			<td></td>
		</tr>
		<tr>
			<td>Material:</td>
			<td colspan="2"><div id="txtArea2"><input type="text" class="txtboxs"  name="material" cols="20" rows="1" AUTOCOMPLETE=OFF id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" ><input type="hidden"  id='material_idval'  name='material_idval' />
			</div>
			<div id="search_material" style="display:none;" class="tile" ></div></td>
			<td width="34%"></td>
		</tr>
		{if $smarty.request.status neq "p"}
		<tr>
			<td>Material Code:</td>
			<td colspan="2"><input type="text" name="search_mat_code" value="" class="txtboxs" ></td>
			<td width="34%"></td>
		</tr>
		{/if}
		<tr>
			<td>Material ID:</td>
			<td colspan="2">
			<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
			</td>
			<td width="34%"></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td align="left" colspan="2"><input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" /></td>
		</tr>
	</table>
 </div>
{if $smarty.session.mr_status ne "rep"}
<table width="100%" cellpadding="0" cellspacing="0">
    	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" onclick="javascript: location.href='free_shipments.php';" ></td>
		<td><b> Free Material</b><br></td>
		<td>
			<span>Select Records Till : </span>
			<select id="yearSelect" name="yearSelect" onchange="javascript: location.href='shipments.php?year='+this.value;">
				<option value="2016" {if $smarty.request.year eq "2016"}selected{/if}>2016</option>
				<option value="2015" {if $smarty.request.year eq "2015"}selected{/if}>2015</option>
				<option value="2014" {if $smarty.request.year eq "2014"}selected{/if}>2014</option>
				<option value="2013" {if $smarty.request.year eq "2013"}selected{/if}>2013</option>
				<option value="2012" {if $smarty.request.year eq "2012"}selected{/if}>2012</option>
				<option value="2011" {if $smarty.request.year eq "2011"}selected{/if}>2011</option>
				<option value="2010" {if $smarty.request.year eq "2010"}selected{/if}>2010</option>
				<option value="2009" {if $smarty.request.year eq "2009"}selected{/if}>2009</option>
			</select>
		</td>
	</td>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" onclick="javascript: location.href='shipments.php';" checked></td>
		<td><b> PO Material</b><br></td>
	
	</tr>
</table>
{/if}
<table width="100%" border="0" cellspacing="1" cellpadding="4">
	<tr>
		<td colspan="14" align="right" class="material_receiving_search_bar">{$paging}</td>
	</tr>
      	<tr class="material_receiving_search_bar">
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=ponumber{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">PO Number</a></td> 
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=order_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">PO Date</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=vendor_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">Vendor</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=drid{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">Delivery Id</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=pdrdate{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">Delivery Date</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=mmid{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">Material ID</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=material_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">Material Code</a></td>
        	<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=mmname{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&status={if $smarty.request.status}{$smarty.request.status}{else}{$smarty.session.status}{/if}">Material Name</a></td>
	   	<td>Qty Ordered</td>
		<td>Qty Received</td>
		<td>Qty Rejected</td>
		<td>Qty Accepted</td>
		<td>Status</td>
		{if $title ne "Received material" and $title ne "Partiallly Received material" }
		<td>Action</td>
		{/if}
      </tr>
	{assign var=ship_val value=-1}
	{assign var=ship_no value=-1}
	{assign var=mat_val value=-1}
	{assign var=po_number value=-1}
	{assign var=prev_dbcid value=-1}
	{assign var=mat_name value=""}
	{assign var=mmid_val value=""}
	{assign var=material_code value=""}
	{assign var=status value=""}
	{foreach from=$shipments item=shipment}
	<tr>
		<td><a target="_blank" href="{$smarty.config.purchase_order}/po_edit.php?po_id={$shipment.poid}&vendor_id={$shipment.vendor_id}">{$shipment.ponumber}</a></td>
		<td>{include file="date.tpl" date=$shipment.order_date}</td>
		<td>{$shipment.vendor_name}</td>
		<td><a target="_blank" href="{$smarty.config.purchase_order}/info_delivery_receiver.php?last_id={$shipment.drid}">{$shipment.drid}</a></td>
		<td>{include file="date.tpl" date=$shipment.pdrdate}</td>
		<td>{$shipment.mmid}</td>
		<td><a target="_blank" href="material_receive.php?material_receive_id={$shipment.mmrid}&material_id={$shipment.mmid}&delivery_id={$shipment.drid}">{$shipment.material_code}</a></td>
		<td>{$shipment.mmname}</td>
		<td>{$shipment.qty_ordered} {$shipment.name}</td>
		<td>{if $shipment.qty_received}{$shipment.qty_received} {$shipment.name}{/if}</td>
		<td>{if $shipment.qty_rejected} {$shipment.qty_rejected} {$shipment.name}{/if}</td>
		<td>{if $shipment.qty_accepted}{$shipment.qty_accepted} {$shipment.name}{/if}</td>
		<td>
			{if $shipment.material_receive_status_id ge "3"}
				Received
			{/if}
		</td>
		{if $title ne "Received material" and $title ne "Partiallly Received material"}
		<td>
			{if $shipment.material_receive_status_id lt "2"}
				<input type="button" name="btnReceive" value="  RECEIVE  " onclick="javascript: go_to_next_page({$shipment.ponumber},{$shipment.mmid},{$shipment.drid},{$shipment.vendor_id});">				
			{/if}
		</td>
		{/if}
	</tr> 
  	{/foreach}
	<tr>
		<td colspan="14" align="center" class="xtext">{$no_record}</td>
	</tr>
	<tr>
		<td colspan="14" align="right" class="material_receiving_search_bar">{$paging}</td>
	</tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}