{include file="js/calendar_js.tpl"}
{*include file="js/dropdown_search_js.tpl"*}
{include file="js/specified_dropdownseach.js"}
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

function select_material(val)
{
	document.frmDshipments.sel_search.value=val;
	document.getElementById("mode").value="";
	document.frmDshipments.submit();
}
function show_div(div_id)
{
	document.getElementById(div_id).style.display="block";
}

function submit_form()
{
	document.getElementById("mode").value="search";
	document.frmDshipments.submit();
}
</script>
{/literal}
{capture name=content}
<form name="frmDshipments" action="production_stock.php" method="post" enctype="multipart/form-data" onsubmit="submit_form()">
<input type="hidden" name="mode" id="mode" value="{$smarty.request.mode}" />
<input type="hidden" name="sel_search" value="{$smarty.request.sel_search}" />
<input type="hidden" name="order_by" value="{$smarty.request.order_by}" />
<input type="hidden" name="order" value="{$smarty.request.order}" />
<input type="hidden" name="page_action" value="{$smarty.request.page_action}" />
<input type="hidden" name="color" value="{$smarty.request.color}" />
<input type="hidden" name="row_per_page" value="{$smarty.request.row_per_page}" />
<input type="hidden" name="page" value="{$smarty.request.page}" />
<!--search activity -->
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle"><input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='production_stock.php?mode=all';" /></td>
    <td align="center" valign="middle" width="33%"><input type="button" value=" Search " onclick="show_div('search')"" /></td>
  </tr>
</table><br>
<div id="search" style="display:none;">
<table width="80%">
	<tr>
		<td align="left" style="padding-top: 5px; padding-left: 200px;" colspan="2"><input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="submit_form()" /><input type="reset" value="  CLEAR  " name="btnReset" class="buttons"></td>
		<td><a href="#" onclick = "javascript: document.getElementById('search').style.display='none';"><b>XCLOSE</b></a></td>
	</tr>
	<tr>
		<td>Material:</td>
		<td colspan="2"><div id=txtArea2 >
			<input type="text" class="txtboxs"  name="material" AUTOCOMPLETE=OFF cols="20" rows="1" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_production');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
				</div>
			<div id="search_material" style="display:none;" class="tile" ></div>
		</td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td>Material ID:</td>
		<td colspan="2">
		<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
		</td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td>Material Code:</td>
		<td colspan="2">
		<div id="txtArea3">
			<input type="text" class="txtboxs"  name="material_code" AUTOCOMPLETE=OFF cols="20" rows="1" id="material_code" onkeyup="specified_search_function(this.value,'search_material_code','material_receive','material_code',this.value,'material_code','txtArea3','material_code_production');" value="" >
			<input type="hidden"  id='material_code_idval'  name='material_code_idval' /></div>
			<div id="search_material_code" style="display:none;" class="tile" ></div></td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td align="left" style="padding-top: 5px; padding-left: 200px;" colspan="2">
			<input type="submit" name="btnSearch" id="btnSearch" value="Search" />
			<input type="reset" value="  CLEAR  " name="btnReset" class="buttons">
		</td>
	</tr>

</table>
 </div>
<!-- End of search activity -->
<table width="100%" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" value="qc" onclick="javascript:select_material(this.value)" {if $smarty.session.sel_search eq 'qc'}checked{/if}></td>
		<td><b>QC Item</b><br></td>
	</td>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" value="non_qc" onclick="javascript:select_material(this.value)" {if $smarty.session.sel_search eq 'non_qc'}checked{/if}></td>
		<td><b>NON-QC Item</b><br></td>
	</tr>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" value="" onclick="javascript:select_material(this.value)" {if $smarty.session.sel_search eq ''}checked{/if}></td>
		<td><b>All Item</b><br></td>
	</tr>
</table>

<table width="100%" border="0" cellspacing="1" cellpadding="4">
<tr>
   <td colspan="15" align="right" class="material_receiving_search_bar">
         {$paging}</td>
</tr>


      <tr class="material_receiving_search_bar">
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=mmid{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Material ID</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=material_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Material Code</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=mmname{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Material Name</a></td>
		<td>Unit</td>
		<td>Starting Inventory (SI)</td>
		<td>Net Inventory (NI)</td>
		<td>Set Location</td>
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
			<td>
			<a class="thickbox" title="Material Status" href="../shipments/material_status.php?material_id={$shipment.mmid}&amp;height=250&amp;width=400">
				{$shipment.mmid}
			</a>
			</td>
			<td>
			<a class="thickbox" title="Material Usage History" href="../shipments/material_usage_history.php?action=search&amp;material_code={$shipment.material_code}&amp;height=300&amp;width=850">
			{$shipment.material_code}
			</a>
			</td>
			<td>{$shipment.mmname}</td>
			<td>{$shipment.convertedUnit}&nbsp;
				<a title="Unit Conversion Calculator" onclick="window.open('../unit_conversion/unit_calculator.php?material_code={$shipment.material_code}&fromQty={$shipment.net_inventory}&fromMaterialUnit={$shipment.convertedUnitId}&specific_gravity={$shipment.specific_gravity}&conversion_factor={$shipment.conversion_factor}&toMaterialUnit={$shipment.name}','unitCalculator','width=500,height=250')"><img src="../uploads/images/calculator.png" /></a>
			</td>
			<td align="right">{$shipment.qty_accepted|string_format:"%.3f"}</td>
			<td align="right">{$shipment.net_inventory|string_format:"%.3f"}</td>
			<td align="right">
				{if $shipment.location ne 0}
					{foreach from=$shipment.location item=loc_info name=loc_info}
						{if $smarty.foreach.loc_info.index gt 0} || {/if}<a href="../shipments/new_inventory_location.php?material_code={$shipment.material_code}&amp;process=Info" target="_blank"><font color="Red"><b>{$loc_info.loc_id_num}</b></font></a>
					{/foreach}
				{else}
					<a href="../shipments/new_inventory_location.php?material_code={$shipment.material_code}&amp;process=Info" title="Add a new location to the material" target="_blank">Set Location</a>
				{/if}
			</td>
	 	 </tr>

  {/foreach}
  <tr>
     <td colspan="11" align="center" class="xtext">{$no_record}</td>
  </tr>
  <tr>
   <td colspan="15" align="right" class="material_receiving_search_bar">
         {$paging}
   </td>
</tr>
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}