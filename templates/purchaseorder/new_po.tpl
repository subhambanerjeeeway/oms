{include file="js/calendar_js.tpl"}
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
</script>
<style type="text/css">
  #tabbody2 table tr td select{width:400px;}
  .textbox_class_white_background{width:80px!important;}
  #unit1{width:80px!important;}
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
<table width="100%" border="0" cellspacing="0" cellpadding="3" align="center">
<tr>
                  <td colspan="3" class="leftHeadSub" align="left">Current Purchase Order Status: {if $po_array.status} {$po_array.status}{else}You Are Creating New PO{/if}</td>
 </tr>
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
                  <td><strong>PO. Date</strong> </td>
                  <td width="6">:</td>
                  <td width="200">{include file=date.tpl date=$po_date}
                    <input type="hidden" name="po_date" value="{include file=date.tpl date=$po_date}"} /></td>
				  <td width="146" align="right"><strong>PO Send date</strong></td>
				  <td width="13">:</td>
				  <td width="407">{if  $po_array.po_status_id lt "2"}PO has not been sent yet.{else}{if $po_array.po_status_id eq "5" || $po_array.po_status_id eq "6"}This PO is {$po_array.status}{else}{include file="date.tpl" date=$po_array.po_send_date}{/if}{/if}</td>
                </tr>
                <tr>
                  <td></td>
                  <td width="6"></td>
                  <td width=""></td>
				  <td align="left" colspan="2">{if $po_array.po_status_id eq "8"}<a href="new_po.php?po_id={$po_array.id}&mode=change">This PO Pricing information has been changed by vendor. Please click to check that.</a>{/if}</td>
				  
                </tr>
                <tr>
                  <td valign="top"><strong>Vendor</strong></td>
                  <td valign="top">:</td>
                  <td colspan="4">
				  		
					
						<input type="hidden" name="original_ven_name" id="original_ven_name" value="{if $po_array}{$po_array.vendor_name}{else}{$fixed_vendor_name.vendor_name}{/if}" />
						<input type="hidden" name="original_ven_id" id="original_ven_id" value="{if $po_array}{$po_array.vendor_id}{else}{$fixed_vendor_name.id}{/if}" />
						{if $po_array}{$po_array.vendor_name}{else}{$fixed_vendor_name.vendor_name}{/if}
					
					<input type="hidden"  id='vendor_idval'  name='vendor_idval' value="{$fixed_vendor_name.id}" />
					<a href="#" {if $po_array.po_status_id lt "2" }onclick="javascript: window.open ('../vendor/add_vendor.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"{/if} title="Click here to add new vendor"> [+]</a>
[<img src="{$smarty.config.image_path}/btn_admin_edit.gif" style="cursor: pointer;" title="Click to edit the current vendor." name="imgEdit" id="imgEdit" value="" width="19" height="15" border="0" {if $po_array.po_status_id lt "2" }onclick="javascript: return pop_up(document.getElementById('vendor_idval').value);"{/if} />]

</td>
                </tr>
                <tr>
                  <td><strong>Bill To</strong> </td>
                  <td>:</td>
                  <td colspan="3" align="left">
				  	{if $po_array}
						{if $po_array.po_status_id gt "1" }
							{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index=$po_array.bill_to_id extra="disabled"}
						{else}
							{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index=$po_array.bill_to_id}
						{/if}
					{else}
						{include file="dropdown_billship.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"  var=$address index="1"}
					{/if}<!--<a href="#" {if $po_array.po_status_id lt "2" }onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"{/if} title="Click here to add new address"> [+]</a>-->[<img src="{$smarty.config.image_path}/btn_admin_edit.gif" alt="Click to edit the current" width="19" title="Click to edit the current" height="15" {if $po_array.po_status_id lt "2" }onclick="javascript: pop_bill_to()"{/if} />]</td>
                </tr>
                <tr>
                  <td><strong>Ship To</strong> </td>
                  <td>:</td>
                  <td colspan="3" align="left">	
				  	{if $po_array}
						{if $po_array.po_status_id gt "1" }
							{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address   index=$po_array.ship_to_id extra="disabled"}
						{else}
							{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address   index=$po_array.ship_to_id}
						{/if}
					{else}
				  		{include file="dropdown_billship.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address index="4" }
				  	{/if} <!--<a href="#" {if $po_array.po_status_id lt "2" }onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"{/if} title="Click here to add new address"> [+]</a>-->[<img src="{$smarty.config.image_path}/btn_admin_edit.gif" alt="Click to edit the current" title="Click to edit the current" width="19" height="15" {if $po_array.po_status_id lt "2" }onclick="javascript: pop_ship_to()"{/if} />]</td>
                </tr>
              </table>
	       </fieldset>
             </td>
          </tr>
		   <tr>
  <td align="left" style="font-size:12px; font-weight:bold; padding:10px 0 0 0;">
     <fieldset>
		<legend>Shipping Info</legend>
        <table width="98%" border="0" cellspacing="0" cellpadding="3" align="center">
    <tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
	<tr>
            <td width="12%" valign="top" class="dg_header1"></td>
            <td width="1%" class="dg_header1"></td>
            <td class="dg_header1" colspan="3" align="left">
			
            		<input type="hidden"  name="otherUPS" id="otherUPS" value="0" />
			</td>
          </tr>
          <tr>
            <td width="12%" valign="top" class="dg_header1"><strong>Ship Via</strong> </td>
            <td width="1%" class="dg_header1">:</td>
            <td class="dg_header1" colspan="3" align="left">
			{if $po_array}
				{if $po_array.po_status_id gt "1" }
					{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via   index=$po_array.shipvia_id extra="disabled"}
				{else}
					{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via   index=$po_array.shipvia_id extra="onChange='get_active_text_box(this.value)'"}
				{/if}
			{else}
				{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via extra="onChange='get_active_text_box(this.value)'"  }
			{/if}
            <input type="hidden" name="option_ship" id="option_ship" value="0" />
 			<input type="text"  name="otherShip" id="otherShip" value="{$po_array.otherShip}" {if $po_array.otherShip_option eq "1"}  {else}readonly{/if} class="textarea_text"/>  <strong>account #</strong><input type="test" name="shipacc" id="shipacc" value="{$po_array.shipAcc}" class="textarea_text" {if $po_array.po_status_id ge "2"}readonly="true"{/if} />
			</td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>FOB</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1"><div id="fob">
			{if $po_array}
				{if $po_array.po_status_id gt "1" }
					{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob    	 index=$po_array.fob_id extra="disabled"}
				{else}
					{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob    	 index=$po_array.fob_id}
				{/if}
			{else}
				{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob index=$fixed_vendor_name.fob }
			{/if}
			
			</div></td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>Ship Date</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1">
			<input name="shipASAP" id="shipASAP" type="radio" value="YES"  {if $po_array && $po_array.shipASAP eq "YES"}checked{/if} {if $po_array.po_status_id gt "1" } disabled="disabled"{/if} />
              ASAP    
			  <input name="shipASAP" type="radio" id="shipDATE" value="NO"   {if $po_array && $po_array.shipASAP eq "NO"}checked{/if} {if $po_array.po_status_id gt "1" } disabled="disabled"{/if}/>Date: 
			  <input name="ship_by_date" id="ship_by_date"  {if $po_array.po_status_id lt "2"}onClick="chek_radio_button();" onblur="ValidateForm_date('ship_by_date');timeDifference('ship_by_date');"{else} readonly{/if} type="text"  size="10" value="{include file='date.tpl' date=$po_array.ship_by_date}" />
			  {if $po_array.po_status_id lt "2"}
			<a href="#" {if $po_array.po_status_id lt "2" }onClick="showCalendar('ship_by_date','img_to1');chek_radio_button();"{/if}><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onmouseover="showCalendar('ship_by_date','img_to1');"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>
                    (mm-dd-yyyy)
                    {/if}
                    </td>
          </tr>
          {if $po_array.po_status_id gt "2" && $po_array.expected_shiping_date}
          <tr>
            <td valign="top" class="dg_header1"><strong>Expected Delivery Date:</strong></td>
            <td class="dg_header1">{$po_array.expected_shiping_date}</td>
            <td class="dg_header1"></td>
          </tr>
          {/if}
        </table>
     </fieldset>
  </td>
  </tr>
  
          <tr>
            <td width="100%"  style="font-size:12px; font-weight:bold;">
	     <fieldset>
		<legend>Material Info</legend>
				<div id="tabbody2">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                	<tr>
                    	<tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
                    </tr>
                    <tr>
                    	<td align="left" valign="">
                          <table width="98%" id="tab2">
				<tr>
                  <td  align="left" class="head" width="15%"><strong>Material Name</strong></td>
		  <td  align="left" class="head" width="15%" nowrap="true"><strong>Material Id</strong></td>
		<td  align="left" class="head" width="15%"><strong>Desc</strong></td>
                  <td  align="left" class="head"  width="15%"><strong>Vendor Designation</strong></td>
                  <td  align="left" class="head" width="15%"><strong>Quantity</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Cost basis</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Unit</strong></td>
				   <td></td>
                  <td  class="head" width="15%"><strong>Price</strong></td>
                  <td  class="head" width="15%"><strong>Extension</strong></td>
				 <td  align="center" class="head" colspan="2"><strong>{if $po_array.po_status_id lt "2"}Action{/if}</strong></td>
                </tr>
				
				
				
					
		<tr onclick="checkRow();" >
			<td align="left" width="15%">
			{include file="dropdown_po.tpl" name="material1" class="" field="material_name"  var=""  extra="default='0'  onchange='getExtension();'"}</td>
			<td align="left" width="15%"> <span id="show_material_id1"></span> </td>
			<td align="left" width="15%">
			<textarea  class="" name="mat_des1" id="mat_des1" readonly="" /></textarea>
			</td>
			<td align="left" width="15%">
			<textarea name="itemno1" id="itemno1" readonly=""></textarea>
			</td>
			<td  align="left" width="15%"><input name="qty1" type="text"  id="qty1" value="" AUTOCOMPLETE=OFF  onkeyup="getExtension()" size="8" /></td>
			<td  align="left" width="15%"><input name="unit_amount1" type="text"  id="unit_amount1" value="" size="5" readonly  /></td>
			<td  align="left" width="15%">
			{include file="dropdown.tpl" name="unit1" id="unit1" class="" field="name"  var=$unittypes extra=" disabled" }
			</td>
			<td align="left">
			<input type="hidden" name="unit_edit1" id="unit_edit1" value="{$i.cost_basis_id}" />
			</td>
			<td align="left" width="15%">$<input name="price1" type="text" size="6" id="price1" value=""  readonly=""/></td>
			<td  align="left" width="15%">$<input name="extension1" size="10" type="text" id="extension1" value="" readonly=""  /></td>

			<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(0);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,0)" title="Delete This Row" /></td>
		</tr>
					<input type="hidden" name="txtRowEdit" id="txtRowEdit" value="0" />
					
				
              </table>
                        </td>
                    </tr>
                    <tr>
                    	<td align="left" valign="top">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td width="82%">&nbsp;</td>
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
	 <script type="text/javascript">
						
						var on_load_state=1;
						
						getMaterials();
						
					</script>
               
      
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
				  <td><input type="button" name="cancel" value="Cancel PO" onClick="submitcancel();" class="buttons"   {if !$po_array}disabled="disabled"{/if}/></td>
				 {/if}
			{/if}
				  {if $po_array.po_status_id lt "2" }
				  		  <td><input type="button" name="preview" {if !$po_array}disabled="disabled"{/if} value="Preview" class="buttons"  onClick="see_preview();" /></td>
						  <td><input type="button" name="send" {if !$po_array}disabled="disabled"{/if} value="Send" class="buttons"  onClick="submitsend();" /></td>
						
						  <td>{if $vendor_email ne ""}
							
							
							
							{/if}</td>
			{/if}
      {/if}
    </tr>
  </table>
    </td>
  </tr>
</table>
 </form>

<script language="javascript">
//getMaterials();
</script>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}

 <script language="javascript">beginrefresh();</script>
