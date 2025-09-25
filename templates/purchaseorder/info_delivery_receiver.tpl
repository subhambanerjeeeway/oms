{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
<script language="javascript">

function  receive()
{
	   document.frmReceiver.mode.value="edit_rec";
	   document.frmReceiver.submit();
}
function active_box(value,id,count)
{
		
		box_name_extra=id+count;
		if(value=="Good")
		{
			document.getElementById("note"+box_name_extra).value="";
			document.getElementById("note"+box_name_extra).disabled=true;
		}else{
			document.getElementById("note"+box_name_extra).disabled=false;
		}
}
</script>
{/literal}
{capture name=vendor}
<form name="frmReceiver" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value="">
<input type="hidden" name="mat_ids" id="mat_ids" value="" />
<input type="hidden" name="box_numbers" id="box_numbers" value="0" />
<input type="hidden" name="mat_id" id="mat_id" value="" />
<input type="hidden" name="po_id" id="po_id" value="{$po_id}" />
{foreach from=$result item=delivery}
{/foreach}
<table width="50%" border="0" cellspacing="0" cellpadding="0" align="center" >
  <tr>
    <td height="34" colspan="4" align="center" class="txtBlackbold_normal" style="padding-bottom:3px">{$error}{$smarty.request.err}</td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" >
  <tr>
    <td ><fieldset><legend>General Info.</legend>
<table width="91%" border="0" cellspacing="0" cellpadding="0" align="center" >

  <tr>
    <td width="44%" valign="top"><div align="right">PO. No. </div></td>
    <td width="4%" valign="top">&nbsp;</td>
    <td width="52%"  valign="top">{$delivery.po_number}
	<input type="hidden" name="selPo" id="selPo" value="{$delivery.poid}" />
	    
	</td>
  </tr>
   <tr>
    <td width="44%" valign="top"><div align="right">Vendor Name</div></td>
    <td width="4%" valign="top">&nbsp;</td>
    <td width="52%"  valign="top">{$delivery.vendor_name}
	
	    
	</td>
  </tr>
  <tr>
    <td width="44%" valign="top"><div align="right">Supplier Name</div></td>
    <td width="4%" valign="top">&nbsp;</td>
    <td width="52%"  valign="top">{$delivery.vendor_name}
	<input type="hidden" name="selPo" id="selPo" value="{$delivery.poid}" />
	    
	</td>
  </tr>
  <tr>
		<td style="padding-top:5px;"><div align="right">Shipping Company</div></td>
		<td>&nbsp;</td>
		<td style="padding-top:5px;">{include file="dropdown.tpl" name="ship_comp" class="textarea_text" field="method"  var=$ship_method index=$delivery.shipping_comp}</td>
  </tr>
   <tr>
    <td align="right" style="padding-top:5px;">Tracking No / Way Bill No</td>
    <td>&nbsp;</td>
    <td style="padding-top:5px;"><input type="text" name="selTrack" id="selTrack" value="{$delivery.tracking_no}" /></td>
  </tr>
    <tr>
    <td align="right" style="padding-top:5px;">Shipping/COD Charge</td>
    <td>&nbsp;</td><td style="padding-top:5px;"><input type="text" name="selCOD" id="selCOD" value="{$delivery.shipping_charge}" /></td>
  </tr>
<tr>
    <td align="right" style="padding-top:5px;">Delivery received By</td>
    <td>&nbsp;</td><td style="padding-top:5px;">{$delivery.receive_by}</td>
  </tr>
  <tr>
    <td align="right" style="padding-top:5px;">Receiving Report Generated on</td>
    <td>&nbsp;</td><td style="padding-top:5px;">{include file=date.tpl date=$delivery.receive_date}</td>
  </tr>
  <tr>
    <td colspan="4" align="center"><!--<input type="submit" name="Submit" value="RECEIVE" />--></td>
  </tr>
</table>
</fieldset></td></tr></table>
<fieldset><legend>Box/Pallet Information</legend>
<table width="100%">
<tr><td>Material Id</td><td>Material Name</td><td>Delivery Method</td><td>No. Delivered</td></tr>
	{assign var=count_total value=1}
	{foreach from=$result item=mat_info}
			
	
	<tr>
	<td>{$mat_info.mmid}</td>
	<td>{$mat_info.material_name}</td>
	<td>{if $mat_info.delivery_method eq "p"}By Pallet{/if}{if $mat_info.delivery_method eq "b"}By Box{/if}
	</td>
	<td>{$mat_info.no_of_delivered}</td>
    </tr>
    <tr>	
    
	{assign var=count value=1}
	<td colspan="4">
               {if $mat_info.delivery_method eq "p"}
		<div id="Pallet_info" >
			<fieldset><legend>Delivery Detail</legend>
			
			<table width="100%" border="0">
			<tr>
			<td><b>Pallet</b></td><td><b>Condition</b></td><td><b>Note</b></td><td><b>Good Box</b></td><td><b>Damaged Box</b></td><td><b>Condition Note</b></td><td><b>Image</b></td>
			</tr>
				{foreach from=$box_detail item=box_info}
				{if $box_info.material_id eq $mat_info.mmid && $mat_info.delivery_method eq "p"}
				<tr>
					<td width="12%">Pallet{$count}</td>
					<td width="12%">{if $box_info.pallet_cond eq "g"}Good{/if}{if $box_info.pallet_cond eq "d"}Damaged{/if}</td>
					<td width="12%">
					{$box_info.pallet_note}
					</td>
				<td width="12%">{$box_info.number_of_boxes}
								</td>
					<td width="12%">
							{$box_info.damaged_box_no}</td>
				<td width="40%">
							{$box_info.box_note}</td>
				<td width="12%">
							{if $box_info.image}
							<a href="../uploads/images/box_condition/{$box_info.image}" target="_blank"><img src="../uploads/images/box_condition/{$box_info.image}" height="80" width="80"></a>
							{else}
							<img src="../uploads/images/no_image.jpg" height="80" width="80">
							{/if}
							
							</td>
				</tr>
				{/if}
				{/foreach}
                               
			</table>
			
			</fieldset>

		</div>
		{/if}
		{if $mat_info.delivery_method eq "b"}
		<div id="box_info">
		<fieldset><legend>Delivery Detail</legend>
			
			<table width="100%" border="0">
			   <tr>
			   <td><b>Good Box</b></td><td><b>Damaged Box</b></td><td><b>Condition Note</b></td><td><b>Image</b></td>
			</tr>
			  
				{assign var="bxt" value=0}
				{foreach from=$box_detail item=box_info}
				{if $box_info.material_id eq $mat_info.mmid && $mat_info.delivery_method eq "b" && $box_info.number_of_boxes}
				{if $bxt eq 0}
				{assign var="bxt" value=1}
				<tr>
							
							<td>{$box_info.number_of_boxes}</td>
							
							<td>{$box_info.damaged_box_no}</td>
							
							<td>{$box_info.box_note}</td>
							
							<td>
							{if $box_info.image}
							<a href="../uploads/images/box_condition/{$box_info.image}" target="_blank"><img src="../uploads/images/box_condition/{$box_info.image}" height="80" width="80"></a>
							{else}
							<img src="../uploads/images/no_image.jpg" height="80" width="80">
							{/if}
							
							</td>
						</td>
				</tr>
				{/if}
 				{/if}
				{/foreach}
                               
			</table>
			
			</fieldset>
		
	        </div>
		{/if}
			</td>
		
		
		</tr>
	{/foreach}	
		<input type="hidden" name="total_count" value="">
		</table>
	
</fieldset>
	<input type="hidden" name="txtTotalrow" id="txtTotalrow" value="{$count_total}" />

<br />
{include file="general/general_notes.tpl"}<br />
<table width="50%" border="0" cellspacing="0" cellpadding="0" align="center" >
  
<tr>
    <td width="43%" align="right" style="padding-right:10px"><input type="button" name="btnBack" value="BACK" onclick="javascript: location.href='delivery_receive_report.php?{$query_string}'" /></td>
	<td width="57%" align="left" ><input type="button" name="Submit" value="SAVE" onClick="javascript: receive();" /></td>
  </tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}