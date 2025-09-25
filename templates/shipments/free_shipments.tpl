{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{include file="js/lightbox.tpl"}
{include file="js/specified_dropdownseach.js"}
{literal}
<script language="javascript">
function show_div(div_id)
{
  if(document.getElementById(div_id).style.display == "block")
  {
	  document.getElementById(div_id).style.display="none";
	}
	else
	{
	  document.getElementById(div_id).style.display="block";
	}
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
  /*  document.frmDshipments.mode.value="sel_search";
	document.frmDshipments.sel_search.value=val;
	document.frmDshipments.action="shipments.php";
	document.frmDshipments.submit();*/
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
	   document.frmDshipments.action="free_material_receive.php?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&page_action=mr&order_by={$smarty.request.order_by}&order={$smarty.request.order}&color=z2&page={$smarty.request.page}";
	   document.frmDshipments.submit();
	{rdelim}
</script>
{capture name=content}
<form name="frmDshipments" id="frmDshipments" action="free_shipments.php" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="vendor_id" value="" />
<input type="hidden" name="material_id" value="" />
<input type="hidden" name="delivery_id" value="" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="sel_search" value="{$action}">
<input type="hidden" name="query_str" value="{$query_string}" />
<input type="hidden" name="year" value="{$smarty.request.year}" />
<table width="100%" cellpadding="0" cellspacing="0">
	<tr>
		<td><input class="buttons" type="button" value="  Search  " onclick="javascript: show_div('search');" />&nbsp;<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='free_shipments.php';" /></td><td  align="right" width="50%"><b><input type="radio" name="radGo" onclick="javascript: location.href='free_shipments.php';" checked></td><td><b> Free material</b><br></td>
	</td>
	<td>
	  <span>Select Records Till : </span>
			<select id="yearSelect" name="yearSelect" onchange="javascript: location.href='free_shipments.php?year='+this.value;">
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
	</tr>
	<tr>
		<td>&nbsp;</td><td  align="right" width="50%"><b><input type="radio" name="radGo" onclick="javascript: location.href='shipments.php';"></td><td><b> PO material</b><br></td>
	
	</tr>
</table>
<br/>

<div id="search" style="display:none;">
<table width="80%">

	    <tr>
				 <td>Vendor Name:</td><td colspan="2"><div id=txtArea >
					  <input type="text" name="vendor" class="txtboxs" AUTOCOMPLETE=OFF id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','only_vendor');" value="" >
            <input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
					  </div>
					  <div id="search_vendor" style="display:none;" class="tile"></div></td>
				 <td ><a style="cursor: pointer; cursor: hand;" onclick="javascript: show_div('search')"><strong>XCLOSE</strong></a>&nbsp;</td>
      </tr>
		  <tr>
			     <td>Material:</td><td colspan="2"><div id=txtArea2 >
			      <input type="text" class="txtboxs"  name="material" cols="20" rows="1" AUTOCOMPLETE=OFF id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			      <input type="hidden"  id='material_idval'  name='material_idval' />
					  </div>
					  <div id="search_material" style="display:none;" class="tile" ></div></td>
			     <td width="34%"></td>
		  </tr>
		  <tr>
			     <td>Material ID:</td>
			     <td colspan="2">
				    <input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
		       </td>
			     <td width="34%"></td>
		  </tr>
		  {if $smarty.session.mr_status eq "r"}
		  <tr>
			<td>Material Code:</td>
			<td colspan="2"><input type="text" name="search_mat_code" value="" class="txtboxs" ></td>
			<td width="34%"></td>
		  </tr>
		  {/if}
	    <tr>	   
        <td>&nbsp;</td>	   
        <td align="left" colspan="2">
		 		 <input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" />
		    </td>
		    <td >&nbsp;</td>
      </tr>	 
</table>
 </div>

<table width="100%" border="0" cellspacing="1" cellpadding="4">
<tr>
   <td colspan="14" align="right" class="material_receiving_search_bar">
         {$paging}   </td>
</tr>

  
      <tr class="material_receiving_search_bar">
			
		<td>PO Number</td> 
		<td>PO Date</td>
		<td>Vendor</td>
		<td>Delivery Id</td>
		<td>Delivery Date</td>
		<td>Material ID</td>
		<td>Material Code</td>
                <td>Material Name</td>
	   	<td>Qty Ordered</td>
		<td>Qty Received</td>
		<td>Qty Rejected</td>
		<td>Qty Accepted</td>
		<td>Qty in Stock</td>
		{if $title ne "Free Material received"}<td>Action </td>{/if}
      </tr>
					
  
 
  {assign var=ship_val value=-1}
  {assign var=ship_no value=-1}
  {assign var=mat_val value=-1}
  {assign var=po_number value=-1}
  {assign var=prev_dbcid value=-1}
  {assign var=mat_name value=""}
  {assign var=mmid_val value=""}
  {foreach from=$shipments item=shipment}
  		
  		<tr>
		<td>{$shipment.ponumber}</td>
		<td>{include file="date.tpl" date=$shipment.order_date}</td>
		<td>{$shipment.vendor_name}</td>
	  	<TD><a target="_blank" href="{$smarty.config.purchase_order}/info_free_delivery_receiver.php?last_id={$shipment.drid}">{$shipment.drid}</a></TD>
		<TD>{include file="date.tpl" date=$shipment.pdrdate}</TD>
		<td>{$shipment.mmid}</td>
		<TD><a target="_blank" href="free_material_receive.php?material_receive_id={$shipment.mmrid}&material_id={$shipment.mmid}&delivery_id={$shipment.drid}">{$shipment.material_code}</a></TD>
		<td>{$shipment.mmname}</td>
		
		<TD>{$shipment.qty_ordered} {$shipment.name}</TD>
		<TD>{if $shipment.qty_received}{$shipment.qty_received} {$shipment.name}{/if}</TD>
		<TD>{if $shipment.qty_rejected} {$shipment.qty_rejected} {$shipment.name}{/if}</TD>
		<TD>{if $shipment.qty_accepted}{$shipment.qty_accepted} {$shipment.name}{/if}</TD>
		<TD>{if $shipment.qty_in_stock}{$shipment.inventory_qty} {$shipment.name}{/if}</TD>
		{if $title ne "Free Material received"}
		<td>
			{if $shipment.material_receive_status_id lt "2"}
			<input type="button" name="btnReceive" value="  RECEIVE  " onclick="javascript: go_to_next_page('{$shipment.free_delivery_code}',{$shipment.mmid},{$shipment.drid},{$shipment.vendor_id})">
			{/if}	

			{* if $shipment.material_receive_status_id eq "2" *}
			<!--<input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: location.href='free_material_receive.php?material_receive_id={$shipment.mmrid}&material_id={$shipment.mmid}&delivery_id={$shipment.drid}'">-->
			{* /if *}
			{* if $shipment.material_receive_status_id eq "3" && $shipment.qc_status ne "3" *}
				<!--<input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: location.href='free_material_receive.php?material_receive_id={$shipment.mmrid}&material_id={$shipment.mmid}&delivery_id={$shipment.drid}'">&nbsp;<input type="button" name="btnQC" value="  QC  " onclick="javascript: location.href='qc.php?code={$shipment.material_code}'">-->
				
			{* /if *}
			{* if $shipment.material_receive_status_id gt "3" *}
				<!--<input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: location.href='free_material_receive.php?material_receive_id={$shipment.mmrid}&material_id={$shipment.mmid}&delivery_id={$shipment.drid}'">-->&nbsp;<!--<input type="button" name="btnQC" value=" Start QC Again " onclick="javascript: location.href='check_befor_qc.php?code={$shipment.material_code}'">-->
				
			{* /if *}

		</td>{/if}
	 	 </tr> 
		
  {/foreach}
  <tr>
     <td colspan="14" align="center" class="xtext">{$no_record}</td>
  </tr>
  <tr>
   <td colspan="14" align="right" class="material_receiving_search_bar">
         {$paging}   
   </td>
</tr>
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}