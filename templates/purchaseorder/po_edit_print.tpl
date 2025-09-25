<html>
	<head>
		<title>Print Edit Purchase Order </title>
		<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
	</head>
	<body>
		<div style="width:100%; margin:0px 0 0 0;">{capture name=content}</div>
		<form action="" method="post" name="frmnewpo" id="frmnewpo">
		<input type="hidden"  name="mode" id="mode" value="{if $po_array}edit{else}add{/if}"/>
		<input type="hidden"  name="rowsel" id="rowsel" value="" />
		<input type="hidden"  name="maxrow" id="maxrow" value="" />
		<input type="hidden" name="ven_mat_id" id="ven_mat_id" value="" />
		<input type="hidden" name="material_id" id="material_id" value="" />
		<input type="hidden" name="conf_chk" id="conf_chk" value="0" />
		<input type="hidden" name="max_qty_chk" id="max_qty_chk" value="0" />
		<input type="hidden" name="err_no" id="err_no" value="" />
		<input type="hidden" name="prints" id="prints" value="">
		<input type="hidden" name="email" id="email" value="">
		{if $po_array}
		<input type="hidden"  name="po_id" id="po_id" value="{$po_array.id}" />{/if}
		<table width="100%" border="0" cellspacing="0" cellpadding="3" align="center">
		<tr>
			<td colspan="3" class="leftHeadSub" align="left">Current Purchase Order Status: 
			{if $po_array.status} 
				{$po_array.status}
			{else}
				You Are Creating New PO
			{/if}</td>
		</tr>
		{if $email_opt2 ne "1"}
		<tr>
			<td colspan="3" align="left"><span style="color: red;">There is no email-id corresponding to this vendor or no email-id has been assigned to get email with confirmation link.</span></td>
		</tr>
		{/if}
		<tr>
			<td align="left" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0">
			<tbody>
				<tr>
					<td align="center" style="font-size:12px; font-weight:bold; padding:5px 0 5px 0;"><table  width="98%" border="0" cellspacing="0" cellpadding="3" style="margin:0px 0 0 -3px;" class="bodLogin">
						<tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;">General Info</td></tr>
						<tr>
							<td width="134">Purchase Order No</td>
							<td width="6">:</td>
							<td colspan="4">{$po_number}</td>
						</tr>	
						<tr>
							<td>PO. Date </td>
							<td width="6">:</td>
							<td width="439">{include file=date.tpl date=$po_date}
							<input type="hidden" name="po_date" value="{include file=date.tpl date=$po_date}"} /></td>
							<td width="146" align="right">PO Send date</td>
							<td width="13">:</td>
							<td width="407">{if  $po_array.po_status_id lt "2"}PO has not been sent yet.{else}{if $po_array.po_status_id eq "5" || $po_array.po_status_id eq "6"}This PO is {$po_array.status}{else}{include file="date.tpl" date=$po_array.po_send_date}{/if}{/if}</td>
						</tr>
						<tr>
							<td></td>
							<td width="6"></td>
							<td width=""></td>
							<td align="left" colspan="2">{if $po_array.po_status_id eq "8"}<a href="po_edit.php?po_id={$po_array.id}&mode=change">This PO Pricing information has been changed by vendor. Please click to check that.</a>{/if}</td>
								
						</tr>
						<tr>
							<td valign="top">Vendor</td>
							<td valign="top">:</td>
							<td colspan="4">
							<div id=txtArea >
								{if $po_array}
									{$po_array.vendor_name}
								{else}
									{$smarty.get.vendor}{/if}
							</div></td>
						</tr>
						<tr>
							<td>Bill To </td>
							<td>:</td>
							<td colspan="2" align="left">
							{if $po_array}
								{if $po_array.po_status_id gt "2" }
									{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index=$po_array.bill_to_id }
								{else}
									{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index=$po_array.bill_to_id}
								{/if}
							{else}
								{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index="1"}
							{/if}
							</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>Ship To </td>
							<td>:</td>
							<td colspan="3" align="left">	
								{if $po_array}
									{if $po_array.po_status_id gt "2" }
										{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address   index=$po_array.ship_to_id }
									{else}
										{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address   index=$po_array.ship_to_id}
									{/if}
								{else}
									{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address index="4" }
								{/if} 
							</td>
						</tr>
						<tr>
							<td colspan="5">&nbsp;</td>
						</tr>
					</table></td>
				</tr>
				<tr>
					<td align="left" style="font-size:12px; font-weight:bold; padding:10px 0 0 0;"><table>
						<tr>
							<td width="60%"><table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
								<tr>
									<td colspan="3" align="left" class="leftHeadSub" style="padding-left:3px;">Shipping Info</td>
								</tr>
								<tr>
									<td width="12%" valign="top" class="dg_header1"> </td>
									<td width="1%" class="dg_header1"></td>
									<td class="dg_header1" colspan="3" align="left"><input type="hidden"  name="otherUPS" id="otherUPS" value="{$po_array.UPS_Freight}" /></td>
								</tr>
								<tr>
									<td width="12%" valign="top" class="dg_header1">Ship Via </td>
									<td width="1%" class="dg_header1">:</td>
									<td class="dg_header1" colspan="3" align="left">
									{if $po_array}
										{if $po_array.po_status_id gt "2" }
											{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via   index=$po_array.shipvia_id }
										{else}
											{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via   index=$po_array.shipvia_id extra="onChange='get_active_text_box(this.value)'"}
										{/if}
									{else}
										{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via extra="onChange='get_active_text_box(this.value)'"}
									{/if}
									{$po_array.otherShip} account# {$po_array.shipAcc}
									</td>
								</tr>
								<tr>
									<td valign="top" class="dg_header1">FOB</td>
									<td class="dg_header1">:</td>
									<td class="dg_header1"><div id="fob">
									{if $po_array}
										{if $po_array.po_status_id gt "2" }
											{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob    	 index=$po_array.fob_id }
										{else}
											{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob    	 index=$po_array.fob_id}
										{/if}
									{else}
										{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob }
									{/if}
									</div></td>
								</tr>
								<tr>
									<td valign="top" class="dg_header1">Ship Date</td>
									<td class="dg_header1">:</td>
									<td class="dg_header1"><input name="shipASAP" id="shipASAP" type="radio" value="YES"  {if $po_array && $po_array.shipASAP eq "YES"}checked{/if} {if $po_array.po_status_id gt "2" } disabled="disabled"{/if} />ASAP<input name="shipASAP" type="radio" id="shipDATE" value="NO"   {if $po_array && $po_array.shipASAP eq "NO"}checked{/if} {if $po_array.po_status_id gt "2" } disabled="disabled"{/if}/>Date: {include file='date.tpl' date=$po_array.ship_by_date}
									</td>
								</tr>
								{if $po_array.po_status_id gt "2" && $po_array.expected_shiping_date}
								<tr>
									<td valign="top" class="dg_header1" NOWRAP>Expected Delivery Date:</td>
									<td class="dg_header1">:</td>
									<td class="dg_header1">{$po_array.expected_shiping_date}</td>
								</tr>
								{/if}
							</table></td>
							<td>
							{if $po_array.po_status_id ge "2" }
							<table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
								<tr>
									<td align="left" class="leftHeadSub" style="padding-left:3px;" colspan="3">Shipping cost of this PO</td>
								</tr>
								{if $ship_present eq "1"}
								<tr>
									<td>Calculated shipping cost(Delivery)</td>
									<td>:</td>
									<td>${$total_cost}</td>
								</tr>
								<tr>
									<td>Vendor invoice</td>
									<td>:</td>
									<td>${$po_array.invoice_shipping_cost}</td>
								</tr>
								<tr>
									<td valign="top" align="center" colspan="3"></td>
								</td>
								</tr>
								{/if}  
								{if $ship_present eq "0"}
								<tr>
									<td colspan="3" align="center">The delivery of this PO has not been received yet.</td>
								</tr>
								{/if}
							</table></td>
						</tr>
					</table>
					{/if}
					</td>
				</tr>
				<tr>
					<td align="center" width="100%"  style="font-size:12px; font-weight:bold; padding:10px 0 0 0;">
						<div id="tabbody2">
						<table width="98%" style="margin:5px 0 0 -4px;" cellpadding="0" cellspacing="0" border="0" class="bodLogin">
						<tr>
							<tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;">Material Info</td></tr>
						</tr>
						<tr>
							<td align="left" valign=""><table width="98%" id="tab2">
								<tr>
									<td  align="left" class="head" width="15%" nowrap="true"><strong>Material</strong></td>
									<td align="left" class="head" width="15%" nowrap="true"><strong>Material Id</strong></td>
									<td  align="left" class="head" width="30%"><strong>Desc</strong></td>
									<td  align="left" class="head"   nowrap><strong>Vendor Designation</strong></td>
									<td  align="left" class="head"><strong>Quantity</strong></td>
									<td  align="left" class="head"  nowrap><strong>Cost basis</strong></td>
									<td  align="left" class="head"><strong>Unit</strong></td>
									<td>&nbsp;</td>
									<td  class="head"><strong>Price </strong></td>
									<td  class="head"><strong>Extension</strong></td>
								</tr>
								{if $po_materials}
								{assign var=matindex value=1}
								{assign var=sum value=0}
								{foreach from=$po_materials item=i}
								<tr>
									<td align="center" width="15%">
									{if $po_array.po_status_id gt "2"}
										<select disabled="true"> 
										{foreach from=$materials item=im }
											{if $im.id eq $i.material_id}
												<option selected>{$im.material_name}</option>
											{/if}
												<option>{$im.material_name}</option>
										{/foreach}
										</selct>
									{else}
										{include file="dropdown.tpl" name="material`$matindex`"  class="" field="material_name"  var=$materials  extra="disabled='true' default='0' onchange='getExtension();'" index=`$i.material_id`}
									{/if}	
									</td>
									<td><span id = "show_material_id{$matindex}">{$i.material_id}</span></td>
									<td align="center" width="30%">{$i.mat_desc|wordwrap:26:"\n":true}</td>
									<td align="center">{$i.item_no}</td>
									<td>{$i.qty_ordered}</td>
									<td>{$i.unit_amount}</td>
									<td>
									{include file="dropdown.tpl" name="unit`$matindex`" id="unit`$matindex`" class="textbox_class_white_background" field="name"  var=$unittypes   index=`$i.cost_basis_id` extra="disabled='true'"}</td>
									<td><input type="hidden" name="unit{$matindex}" id="unit_edit{$matindex}" value="{$i.cost_basis_id}"/></td>
									<td>${$i.price|number_format:4:".":","}<input name="price{$matindex}" type="hidden"  id="price{$matindex}" size="6" value="{$i.price|number_format:4:".":","}"/></td>
									<td>${$i.extension|number_format:2:".":""}<input name="extension{$matindex}" type="hidden"  id="extension{$matindex}" size="6" value="{$i.extension|number_format:2:".":""}"  /></td>
								</tr>
								{assign var=sum value=$i.extension+$sum}
								{assign var=matindex value=$matindex+1}
								{/foreach}	
								{/if}
							</table></td>
						</tr>
						<tr>
							<td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
								<tr>
									<td width="72%">&nbsp;</td>
									<td width="3%" align="right">Total</td>
									<td width="1%"></td>
									<td width="14%" style="padding-left:8px;">${$sum}</td>
								</tr>
							</table></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
						</tr>
					</table></div></td>
				</tr>
			</tbody>
		</table>	
		<table width="98%" style="margin:10px 0 0 10px;">
			<tr>
				<td>{include file="general/general_notes.tpl" mode="print"}</td>
				<td>
				{if $po_array.po_status_id}
				{else}
					<span style="color:#f00;">Please save the PO before sending to vendor</span><br />
				{/if}
				<span class="leftHeadSub" style="padding-left:2px;">Current Purchase Order Status: 
				{if $po_array.status} 
					{$po_array.status}
				{else}
					You Are Creating New PO
				{/if}</span></td>
			</tr>
		</table></td>
		</form>
		<script language="javascript">window.print()</script>
	</body>
</html>
