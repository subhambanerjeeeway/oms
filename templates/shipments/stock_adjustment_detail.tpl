{if $smarty.request.print eq "print"}
<title>{$title}</title>
<link href="templates/css/main.css" rel="stylesheet" type="text/css" />
<SCRIPT language="javascript">window.print()</script>
<div align="left" width="100%" valign="top" class="leftHead">
	{$title}
</div>
{else}
<div>
	<a href="{$smarty.server.REQUEST_URI}&print=print" target="_blank">Print</a>
</div>
{/if}
<table width="100%" >
	<tr><td colspan="2" class="purchaseorder_page_search_bar"></td></tr>
	{foreach from=$stockAdjlist item=list}
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Stock History Id</td><td>{$list.stock_history_id}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Material Code</td><td>{$list.material_code}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Material Name</td><td>{$list.material_name}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Vendor Name</td><td>{$list.vendor_name}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Unit Type</td><td>{$list.unit_type}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Last Quantity In Stock</td><td>{$list.last_qty_in_stock}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>New Quantity In Stock</td><td>{$list.new_qty_in_stock}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Changed Value</td><td>{if $list.change_status eq 'A'}+{else}-{/if}{$list.change}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Reason</td><td>{$list.reason}{if $list.batch_code ne ''}(Code #{$list.batch_code}){/if}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Approved By</td><td>{$list.reason_by}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Approved On</td><td>{$list.reason_date|date_format}</td></tr>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';"><td>Comment</td><td>{$list.comment}</td></tr>
		<tr><td></td><td></td></tr>
	{/foreach}
	<tr><td colspan="2" class="purchaseorder_page_search_bar"></td></tr>
</table>
