{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{include file="js/lightbox.tpl"}
{literal}
<script language="javascript">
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
	   document.frmDshipments.action="material_receive.php?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&page_action=mr&order_by={$smarty.request.order_by}&order={$smarty.request.order}&color=z2&page={$smarty.request.page}";
	   document.frmDshipments.submit();
	{rdelim}
</script>
{capture name=content}
<form name="frmDshipments" action="shipments.php" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="vendor_id" value="" />
<input type="hidden" name="material_id" value="" />
<input type="hidden" name="delivery_id" value="" />
<input type="hidden" name="mode" value="" />
<input type="hidden" name="sel_search" value="{$action}">
<input type="hidden" name="query_str" value="{$query_string}" />
{if $smarty.session.mr_status ne "rep"}
<table width="100%" cellpadding="0" cellspacing="0">
	
    <tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" onclick="javascript: location.href='free_shipments.php';" ></td>
		<td><b> Free Item</b><br></td>
	</td>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" onclick="javascript: location.href='shipments.php';" checked></td>
		<td><b> PO Item</b><br></td>
	
	</tr>
</table>
{/if}
<table width="100%" border="0" cellspacing="1" cellpadding="4">
<tr>
   <td colspan="16" align="right" class="material_receiving_search_bar">
         {$paging}   </td>
</tr>

  
      <tr class="material_receiving_search_bar">
		<td>PO Number</td> 
		<td>PO Date</td>
		<td>Vendor</td>
		<td>Receive Id</td>
		<td>Receive Date</td>
		<td>Material ID</td>
		<td>Material Code</td>
                <td>Material Name</td>
	   	<td>Qty Ordered</td>
		<td>Qty Received</td>
		<td>Qty Rejected</td>
		<td>Qty Accepted</td>
		<td>Qty in Stock</td>
		<td>Receive Status</td>
		<td>QC Status</td>
		<td>Action </td>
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
		<td>{$shipment.ponumber}</td>
		<td>{include file="date.tpl" date=$shipment.order_date}</td>
		<td>{$shipment.vendor_name}</td>
	  	<TD>{$shipment.drid}</TD>
		<TD>{include file="date.tpl" date=$shipment.pdrdate}</TD>
		<td>{$shipment.mmid}</td>
		<TD>{$shipment.material_code}</TD>
		<td>{$shipment.mmname}</td>
		
		<TD>{$shipment.qty_ordered} {$shipment.name}</TD>
		<TD>{if $shipment.qty_received}{$shipment.qty_received} {$shipment.name}{/if}</TD>
		<TD>{if $shipment.qty_rejected} {$shipment.qty_rejected} {$shipment.name}{/if}</TD>
		<TD>{if $shipment.qty_accepted}{$shipment.qty_accepted} {$shipment.name}{/if}</TD>
		<TD>{if $shipment.qty_in_stock}{$shipment.inventory_qty} {$shipment.name}{/if}</TD>
		<TD>
			
				Received
				
				
		</TD>
		<TD>
			
				{$shipment.qc_status}
				
				
		</TD>
		<td>
			
			{* if $shipment.material_receive_status_id eq "3" && $shipment.qc_status ne "3" *}
				<input type="button" name="btnQC" value="  QC  " onclick="javascript: location.href='qc.php?code={$shipment.material_code}'">
				
			{* /if *}
			
			
		</td>
	 	 </tr> 
	
	
	  
  {/foreach}
  <tr>
     <td colspan="11" align="center" class="xtext">{$no_record}</td>
  </tr>
  <tr>
   <td colspan="16" align="right" class="material_receiving_search_bar">
         {$paging}   
   </td>
</tr>
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}