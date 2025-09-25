{include file="js/calendar_js.tpl"}
{include file="js/tooltip_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{include file="purchaseorder/new_po_js.tpl"}


{literal}
<script language="javascript">

function add_value()
{
  document.getElementById("imgEdit").value=document.getElementById("vendor_idval").value;
}
function pop_up(str)
{
if(str=="")
  alert("Please select a vendor first");
 else
  window.open ('../vendor/vendor_detail.php?id='+str+'&window_type=1','mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');
 return false;
}
function pop_bill_to()
{
if(document.getElementById("bill_to_id").value==0)
  alert("Please select a name first");
 else
 {
   window.open ('../billshipaddress/new_billship.php?id='+document.getElementById("bill_to_id").value+'&window_type=1','mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');
  }
 return false;
}
function pop_ship_to()
{
if(document.getElementById("ship_to_id").value==0)
  alert("Please select a name first");
 else
 {
   window.open ('../billshipaddress/new_billship.php?id='+document.getElementById("ship_to_id").value+'&window_type=1','mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');
  }
 return false;
}
function get_past_name()
{
	document.getElementById("original_ven_id").value=document.getElementById("vendor_idval").value
}

function get_active_text_box(val){
	
		if(val == "4")
		{
			
				 document.getElementById("otherShip").readOnly = false;
				 document.getElementById("otherShip").value="Others";
				 document.getElementById("option_ship").value="1";
				 
		
		}else{
				 
				 document.getElementById("otherShip").value="";
				 document.getElementById("otherShip").readOnly = true;
				 document.getElementById("option_ship").value="0";
		}
	
}
function set_shipping_cost()
{
	document.getElementById("mode").value="addShipping";
	document.frmnewpo.submit();
	
}
// function for complete PO through ajax
function set_po_complete12(po_id)
{
     document.getElementById("displaybox-ajax").style.display="block";
     sendRequest("../ajax/material_receive.php","topic=complete_po&po_id="+po_id,"POST");
}


function onReadyState() 
{
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{
		var xmlDoc = req.responseText;
		//alert(xmlDoc);
		var pos=xmlDoc.indexOf('^');
		var len=xmlDoc.length;
		var content=xmlDoc.substring(0,pos);
		
		var text=xmlDoc.substring(pos+1,len);
		var pos2=text.indexOf('^');
		var n2=text.substring(0,pos2);
		var topic=text.substring(pos2+1,text.length);
		
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		
		if(text==5) 
		{
		      document.getElementById("displaybox-ajax").style.display="none";
			  if(content==0)
			  {
			    alert("One or more material for this purchase order has not been received or partially received. So you can not complete this purchase order now. ");
			  }
			  if(content>0)
			  {
			    alert("PO has successfully completed.");
			    window.location.reload();
			    //document.getElementById("po_id").value=content;
				//document.getElementById("mode").value="confirmed_po";
				//document.frmbasicinfo.submit();
			  }
		}
		
	}
}


</script>

<style type="text/css">
  #tabbody2 table tr td select{width:400px;}
  .textbox_class_white_background{width:80px!important;}
</style>
{/literal}



<div style="width:100%;">{capture name=content}</div>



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
{if $po_array}<input type="hidden"  name="po_id" id="po_id" value="{$po_array.id}" />{/if}
<table width="99%" border="0" cellspacing="0" cellpadding="3" align="center">
<tr>
	<td colspan="3" class="leftHeadSub" align="left">Current Purchase Order Status: {if $po_array.status} {$po_array.status}{else}You Are Creating New PO{/if} &nbsp;&nbsp;&nbsp;<a href="{$smarty.server.REQUEST_URI}&mode_print=Y" target="_BLANK">  <font color="red">Print</font> </a></td>
		
 </tr>
{if $email_opt2 ne "1"}
 <tr>
                  <td colspan="3" align="left"><span style="color: red;">There is no email-id corresponding to this vendor or no email-id has been assigned to get email with confirmation link.</span></td>
 </tr>
{/if}
<!-- {if $err_case}
 <tr>
                  <td colspan="3" class="style1" align="center">{$err_case}</td>
 </tr>
 {/if}
  {if $err}
 <tr>
                  <td colspan="3" class="style1" align="center">{$err}</td>
 </tr>
 {/if}-->
  <tr>
    <td align="left" valign="top">
      <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tbody>
          <tr>
            <td style="font-size:12px; font-weight:bold; padding:5px 0 5px 0;">
	      <fieldset>
		<legend>General Info</legend>
              <table  width="98%" border="0" cellspacing="0" cellpadding="3" style="margin:0px 0 0 -3px;">
                <tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
                <tr>
                  <td width="134"><strong>Purchase Order No</strong></td>
                  <td width="6">:</td>
                  <td colspan="4"><input type="text"  class="txtboxs" name="po_number" id="po_number" {if $po_array}readonly{/if} value="{$po_number}" /></td>
                </tr>
				
                <tr>
                  <td><strong>PO. Date</strong></td>
                  <td width="6">:</td>
                  <td width="439">{include file=date.tpl date=$po_date}
                    <input type="hidden" name="po_date" value="{include file=date.tpl date=$po_date}"} /></td>
				  <td width="407" align="left"><strong>PO Send date</strong> : {if  $po_array.po_status_id lt "2"}PO has not been sent yet.{else}{if $po_array.po_status_id eq "5" || $po_array.po_status_id eq "6"}This PO is {$po_array.status}{else}{include file="date.tpl" date=$po_array.po_send_date}{/if}{/if}</td>
				  <td width="146"></td>
				   <td width="30"></td>
	        </tr>
                <tr>
                  <td></td>
                  <td width="6"></td>
                  <td width=""></td>
				  <td align="left" colspan="2">{if $po_array.po_status_id eq "8"}<a href="po_edit.php?po_id={$po_array.id}&mode=change">This PO Pricing information has been changed by vendor. Please click to check that.</a>{/if}</td>
				  
                </tr>
                <tr>
                  <td valign="top"><strong>Vendor</strong></td>
                  <td valign="top">:</td>
                  <td colspan="4">
				  		
					
						<input type="hidden" name="original_ven_name" id="original_ven_name" value="{if $po_array}{$po_array.vendor_name}{else}0{/if}" />
						<input type="hidden" name="original_ven_id" id="original_ven_id" value="{if $po_array}{$po_array.vendor_id}{else}0{/if}" />
					
					<div id=txtArea >
						<input type="text"  class="txtboxs" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtbox" id="vendor" {if $po_array.po_status_id lt "3" } onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_supplier');"{/if} value="{if $po_array}{$po_array.vendor_name}{else}{$smarty.get.vendor}{/if}"  readonly><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="{if $po_array}{$po_array.vendor_id}{/if}" />
					</div>
					<div id="search_vendor" style="display:none;" class="tile" ></div>
					<a href="#" {if $po_array.po_status_id lt "3" }onclick="javascript: window.open ('../vendor/add_vendor.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"{/if} title="Click here to add new vendor"> [+]</a>
[<img src="{$smarty.config.image_path}/btn_admin_edit.gif" style="cursor: pointer;" title="Click to edit the current vendor." name="imgEdit" id="imgEdit" value="" width="19" height="15" border="0" {if $po_array.po_status_id lt "3" }onclick="javascript: return pop_up(document.getElementById('vendor_idval').value);"{/if} />]

</td>
                </tr>
                <tr>
                  <td><strong>Bill To</strong></td>
                  <td>:</td>
                  <td colspan="1" align="left">
				  	{if $po_array}
						{if $po_array.po_status_id gt "2" }
							{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index=$po_array.bill_to_id extra="disabled"}
						{else}
							{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index=$po_array.bill_to_id}
						{/if}
					{else}
						{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index="1"}
					{/if}<!--<a href="#" {if $po_array.po_status_id lt "3" }onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"{/if} title="Click here to add new address"> [+]</a>-->[<img src="{$smarty.config.image_path}/btn_admin_edit.gif" alt="Click to edit the current" width="19" title="Click to edit the current" height="15" {if $po_array.po_status_id lt "3" }onclick="javascript: pop_bill_to()"{/if} />]</td>
					<td>{if $po_array.po_status_id eq 8 || $po_array.po_status_id eq 9}<input type="button" name="btnComplete" value="Click here to complete PO" onClick="javascript: set_po_complete12('{$po_array.id}');">{/if}</td>
                </tr>
                <tr>
                  <td><strong>Ship To</strong></td>
                  <td>:</td>
                  <td colspan="3" align="left">	
				  	{if $po_array}
						{if $po_array.po_status_id gt "2" }
							{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address   index=$po_array.ship_to_id extra="disabled"}
						{else}
							{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address   index=$po_array.ship_to_id}
						{/if}
					{else}
				  		{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address index="4" }
				  	{/if} <!--<a href="#" {if $po_array.po_status_id lt "3" }onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"{/if} title="Click here to add new address"> [+]</a>-->[<img src="{$smarty.config.image_path}/btn_admin_edit.gif" alt="Click to edit the current" title="Click to edit the current" width="19" height="15" {if $po_array.po_status_id lt "3" }onclick="javascript: pop_ship_to()"{/if} />]</td>
                </tr>
              </table>
	      </fieldset>
             </td>
          </tr>
		   <tr>
  <td align="left" style="font-size:12px;font-weight:bold;" width="100%">
  
    <table  width="100%">
     <tr><td width="50%">  
        <fieldset style="height:120px;">
	<legend>Shipping Info</legend>
        <table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" >
    <tr><td colspan="3" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
	<tr>
            <td width="12%" valign="top" class="dg_header1"> </td>
            <td width="1%" class="dg_header1"></td>
            <td class="dg_header1" colspan="3" align="left">
			
            		<input type="hidden"  name="otherUPS" id="otherUPS" value="{$po_array.UPS_Freight}" />
			</td>
          </tr>
          <tr>
            <td width="12%" valign="top" class="dg_header1"><strong>Ship Via</strong></td>
            <td width="1%" class="dg_header1">:</td>
            <td class="dg_header1" colspan="3" align="left">
			{if $po_array}
				{if $po_array.po_status_id gt "2" }
					{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via   index=$po_array.shipvia_id extra="disabled"}
				{else}
					{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via   index=$po_array.shipvia_id extra="onChange='get_active_text_box(this.value)'"}
				{/if}
			{else}
				{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via extra="onChange='get_active_text_box(this.value)'"  }
			{/if}
            <input type="hidden" name="option_ship" id="option_ship" value="0" />
 			<input type="text"  name="otherShip" id="otherShip" value="{$po_array.otherShip}" {if $po_array.otherShip_option eq "1"}  {else}readonly{/if} class="textarea_text"/> <strong>account#</strong><input type="test" name="shipacc" id="shipacc" value="{$po_array.shipAcc}" class="textarea_text" {if $po_array.po_status_id ge "2"}readonly="true"{/if} size="20" />
			</td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>FOB</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1"><div id="fob">
			{if $po_array}
				{if $po_array.po_status_id gt "2" }
					{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob    	 index=$po_array.fob_id extra="disabled"}
				{else}
					{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob    	 index=$po_array.fob_id}
				{/if}
			{else}
				{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob }
			{/if}
			
			</div></td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>Ship Date</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1">
			<input name="shipASAP" id="shipASAP" type="radio" value="YES"  {if $po_array && $po_array.shipASAP eq "YES"}checked{/if} {if $po_array.po_status_id gt "2" } disabled="disabled"{/if} />
              ASAP    
			  <input name="shipASAP" type="radio" id="shipDATE" value="NO"   {if $po_array && $po_array.shipASAP eq "NO"}checked{/if} {if $po_array.po_status_id gt "2" } disabled="disabled"{/if}/>Date: 
			  <input name="ship_by_date" id="ship_by_date"  {if $po_array.po_status_id lt "3"}onClick="chek_radio_button();" onblur="ValidateForm_date('ship_by_date');timeDifference('ship_by_date');"{else} readonly{/if} type="text"  size="10" value="{include file='date.tpl' date=$po_array.ship_by_date}" />
			  {if $po_array.po_status_id lt "3"}
			<a href="#" {if $po_array.po_status_id lt "3" }onClick="showCalendar('ship_by_date','img_to1');chek_radio_button();"{/if}><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onmouseover="showCalendar('ship_by_date','img_to1');"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>
                    (mm-dd-yyyy)
                    {/if}
                    </td>
          </tr>
          {if $po_array.po_status_id gt "2" && $po_array.expected_shiping_date}
          <tr>
            <td valign="top" class="dg_header1"><strong>Expected Delivery Date</strong>:</td>
            <td class="dg_header1"></td>
            <td class="dg_header1">{$po_array.expected_shiping_date}</td>
          </tr>
          {/if}
        </table>
	</fieldset>
       </td>
       
       <td width="50%" valign="top">{if $po_array.po_status_id ge "2" }
       <fieldset style="height:120px;">
	<legend>Shipping cost of this PO</legend>
       <table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;">
    <tr><td align="left" class="leftHeadSub" style="padding-left:3px;" colspan="3"></td></tr>
      {if $ship_present eq "1"}
          <tr>
            <td><strong>Calculated shipping cost(Delivery)</strong></td>
            <td>:</td>
            <td>$<input type="text" name="txtShipCost1" value="{$total_cost}" readonly></td>
          </tr>
          <tr>
            <td><strong>Vendor invoice</strong></td>
            <td>:</td>
            <td>$<input type="text" name="txtShipCost2" value="{$po_array.invoice_shipping_cost}"></td>
          </tr>
          <tr>
            <td valign="top" align="center" colspan="3"><input type="button" name="btnShipping" value="  Go  " onclick="javascript: set_shipping_cost();"></td>
            
            </td>
          </tr>
	  <tr><td>&nbsp;</td></tr>
	   <tr><td>&nbsp;</td></tr>
	    <tr><td>&nbsp;</td></tr>
        {/if}  
        {if $ship_present eq "0"}
        <tr>
            <td colspan="3" align="center">The delivery of this PO has not been received yet.</td>
            
          </tr>
	 <tr><td>&nbsp;</td></tr>
	   <tr><td>&nbsp;</td></tr>
	    <tr><td>&nbsp;</td></tr>
	     <tr><td>&nbsp;</td></tr>
	      <tr><td>&nbsp;</td></tr>
        {/if}
        </table>
       </fieldset>
       </td>
       
      </tr>
     </table>
     {/if}
  </td>
  </tr>
  
          <tr>
            <td width="100%"  style="font-size:12px; font-weight:bold; padding:10px 0 0 0;">
            <fieldset>
	    <legend>Material Info</legend>
				<div id="tabbody2">
                <table width="98%" style="margin:5px 0 0 -4px;" cellpadding="0" cellspacing="0" border="0">
                	
                    <tr>
                    	<td align="left" valign="">
                          <table width="98%" id="tab2">
				<tr>
                  <td  align="left" class="head" width="15%"><strong>Material Name</strong></td>
		  <td  align="left" class="head" width="15%" nowrap="true"><strong>Material Id&nbsp;&nbsp;</strong></td>
		  <td  align="left" class="head" width="15%"><strong>Desc</strong></td>
                  <td  align="left" class="head"  width="15%"><strong>Vendor Designation</strong></td>
                  <td  align="left" class="head" width="15%"><strong>Quantity</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Cost basis</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Unit</strong></td>
				   <td></td>
                  <td  class="head" width="15%"><strong>Price</strong></td>
                  <td  class="head" width="15%"><strong>Extension</strong></td>
				 <td  align="center" class="head" colspan="2"><strong>{if $po_array.po_status_id lt "3"}Action{/if}</strong></td>
                </tr>
				
				
				{if $po_materials}
					{assign var=matindex value=1}
					{foreach from=$po_materials item=i }
					
					<tr onclick="checkRow(this.rowIndex);"  >
						  <td align="left" width="15%">
						  {if $po_array.po_status_id gt "2"}
						  	<select id="material{$matindex}" disabled="true"> 
						  	{foreach from=$materials item=im }
						  		{if $im.id eq $i.material_id}
						  			<option value="{$im.id}" selected>{$im.material_name}</option>
						  		{/if}
						  			<option value="{$im.id}">{$im.material_name}</option>
						  	{/foreach}
						  	</selct>
						  {else}
							{include file="dropdown.tpl" name="material`$matindex`"  class="" field="material_name"  var=$materials  extra="default='0' onchange='getExtension();'" index=`$i.material_id`}
						  {/if}
							
						   </td>
						   <td align="left"><span id = "show_material_id{$matindex}">{$i.material_id}</span></td>
						   <td align="left" width="15%">
							<textarea  class="" name="mat_des{$matindex}" id="mat_des{$matindex}" readonly="" />{$i.mat_desc}</textarea>
						   </td>
						  <td align="left" width="15%">
							<textarea name="itemno{$matindex}" id="itemno{$matindex}" readonly="">{$i.item_no}</textarea>
						  </td>
						  <td  width="15%" align="left"><input name="qty{$matindex}" type="text"  id="qty{$matindex}" size="8" value="{$i.qty_ordered}" {if $po_array.po_status_id lt "3"} onkeyup="getExtension()" {else} readonly {/if} /></td>
						   <td  width="15%" align="left"><input name="unit_amount{$matindex}" type="text"  class="textbox_class_white_background" id="unit_amount{$matindex}" value="{$i.unit_amount}"  readonly size="5" /></td>
						  <td width="15%" align="left">
						  {include file="dropdown.tpl" name="unit`$matindex`" id="unit`$matindex`" class="textbox_class_white_background" field="name"  var=$unittypes  extra="disabled " index=`$i.cost_basis_id` extra="disabled"}
						  </td>
						
						  <td align="left">
						  <input type="hidden" name="unit{$matindex}" id="unit_edit{$matindex}" value="{$i.cost_basis_id}" /></td>
						  <td width="15%" align="left">$<br/><input name="price{$matindex}" type="text"  id="price{$matindex}" size="6" readonly="" value="{$i.price|number_format:4:".":","}"/></td>
						  <td  width="15%" align="left">$<br/><input name="extension{$matindex}" type="text"  id="extension{$matindex}" size="6" readonly="" value="{$i.extension|number_format:2:".":""}"  /></td>
						
						  <td>{if $po_array.po_status_id lt "3"}<a href="javascript:insertRow(0);"><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" title="Add Another Row"  /></a>{/if}</td>
						  <td>{if $po_array.po_status_id lt "3"}<a href="javascript:deleteRow_onclick_image({$matindex},0)"><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" title="Delete This Row" /></a>{/if}</td>
						</tr>
							{assign var=matindex value=$matindex+1}
						
					{/foreach}
					<script type="text/javascript">
						var on_load_state=1;
						getMaterials();
					</script>
									
				{else}
					
					<tr onclick="checkRow();" >
					  <td align="left" width="15%">
						{include file="dropdown_po.tpl" name="material1" class="" field="material_name"  var=$materials  extra="default='0'  onchange='getExtension();'"}</td>
					  <td align="left" width="15%">
						<input type="text"  class="" name="itemno1" id="itemno1" readonly="" />
					  </td>
					  <td align="left" width="15%"><input name="qty1" type="text"  id="qty1" value="" AUTOCOMPLETE=OFF  onkeyup="getExtension()" /></td>
					  <td  align="left" width="15%"><input name="unit_amount1" type="text"  id="unit_amount1" value="" size="5" readonly  /></td>
					  <td align="left" width="15%">
					  {include file="dropdown.tpl" name="unit1" id="unit1" class="" field="name"  var=$unittypes extra=" disabled" }
					  </td>
					  <td align="left">
					  <input type="hidden" name="unit_edit1" id="unit_edit1" value="{$i.cost_basis_id}" />
					  </td>
					  <td align="left" width="15%">$<input name="price1" type="text" size="10" id="price1" value=""  readonly=""/></td>
					  <td  align="left" width="15%">$<input name="extension1" size="10" type="text" id="extension1" value="" readonly=""  /></td>
	
					 <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(0);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,0)" title="Delete This Row" /></td>
					</tr>
					<input type="hidden" name="txtRowEdit" id="txtRowEdit" value="0" />
					<script type="text/javascript">
						var on_load_state=1;
						getMaterials();
					</script>
                {/if}
				
              </table>
                        </td>
                    </tr>
                    <tr>
                    	<td align="left" valign="top">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td width="72%">&nbsp;</td>
                            <td width="3%" align="right"><strong>Total</strong></td>
                            <td width="1%"></td>
                            <td width="14%" style="padding-left:8px;">$<input type="text" name="txtTotalExt" id="txtTotalExt" value="0" size="20" readonly="" /></td>
                          </tr>
                        </table>

                        </td>
                    </tr>
                    <tr>
                    	<td>&nbsp;</td>
                    </tr>
                </table>
				
			  </div>
	    </fieldset>
               </td>
          </tr>
        </tbody>
      </table>
	 
      
	  <table width="98%" style="margin:10px 0 0 10px;">
	        <tr>
		  
		   <td>
         {if $po_array.po_status_id}
				
				{else}
					<span style="color:#f00;">Please save the PO before sending to vendor</span><br />
				{/if}
		<span class="leftHeadSub" style="padding-left:2px;">Current Purchase Order Status: {if $po_array.status} {$po_array.status}{else}You Are Creating New PO{/if}</span></td>
 		
		  
		</tr>
	  	<tr>
			<td>
			{include file="general/general_notes.tpl"}
				
			</td>
		
        	</tr>
	  </table>
	  
      	  </td>
  </tr>
 
  <tr>
  <td align="left"><table border="0" cellspacing="0" cellpadding="5">
    <tr>
	 <td><input type="button" name="btnBack" value="Back"onclick="javascript: location.href='purchase_order.php?{$query_string}';" class="buttons" /></td>
	{if $po_array.po_status_id lt "2" }
     	 <td><input type="button" name="save" value="Save" onClick="SubmitTheForm();" class="buttons"  /></td>
	 {/if}
	
	  {if $smarty.request.po_id}
	  		{if $po_array.po_status_id eq "5" || $po_array.po_status_id eq "6"}
			
			{else}
			    {if $po_array.po_status_id ne "7" && $po_array.po_status_id ne "9"}
{if $email_opt2 eq "1"} 
				  <td><input type="button" name="cancel" value="Cancel PO" onClick="submitcancel();" class="buttons"   {if !$po_array}disabled="disabled"{/if}/></td>
{/if}
				 {/if}
			{/if}
				  {if $po_array.po_status_id lt "2" }
 					{if $email_opt2 eq "1"}
				  		  <td><input type="button" name="preview" {if !$po_array}disabled="disabled"{/if} value="Preview" class="buttons"  onClick="see_preview();" /></td>
						  <td><input type="button" name="send" {if !$po_array}disabled="disabled"{/if} value="Send" class="buttons"  onClick="submitsend();" /></td>
						  <td></td>
					{/if}
				{/if}
				{if $po_array.po_status_id eq "2" }
 					{if $email_opt2 eq "1"}
						  <td><input type="button" name="saveandsend" {if !$po_array}disabled="disabled"{/if} value="Save and Send" class="buttons"  onClick="SaveAndSend();" /></td>
						  <td></td>
					{/if}
				{/if}
      {/if}
    </tr>
  </table>
    </td>
  </tr>
</table>
 </form>

 <SCRIPT language="javascript">beginrefresh();</script>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
