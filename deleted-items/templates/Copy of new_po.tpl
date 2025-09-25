{capture name=purchase}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}


 <script type="text/javascript">
 	
	var tableid="tab2";
	
	var cols=new Array();
	cols[0]='material';
	cols[1]='itemno';
	cols[2]='qty';
	cols[3]='unit';
	cols[4]='price';
	cols[5]='extension';
	cols[6]='delete';
	
 	var type=new Array();
	type[0]='dropdown';
	type[1]='dropdown';
	type[2]='text';
	type[3]='dropdown';
	type[4]='text';
	type[5]='text';
	type[6]='button';
	
	
	function checkVar(i,c1)
	{ldelim}
		switch(i)
		{ldelim}
			case 0:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[i]+(obj.rows.length-1)+'" id="'+cols[i]+(obj.rows.length-1)+'" class="" field="material_name"  var=$materials  extra="onblur=\"insertRow()\"" return="yes"}
				break;
			case 1:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[i]+(obj.rows.length-1)+'" id="'+cols[i]+(obj.rows.length-1)+'" class="" field="product_name"  var=$products  extra="onblur=\"insertRow()\"" return="yes"}
				break;
			case 3:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[i]+(obj.rows.length-1)+'" id="'+cols[i]+(obj.rows.length-1)+'" class="" field="name"  var=$unittypes  extra="onchange=\"getExtension()\"" return="yes"}
		{rdelim}		
	{rdelim}
		
	function getExtension()
	{ldelim}
		i=document.frmnewpo.rowsel.value;
		{foreach from=$unittypes item=f name=foo}
			if(parseInt(document.getElementById("unit"+i).selectedIndex)-1=={$smarty.foreach.foo.index})
			{ldelim}
				var factor={$f.factor};
			{rdelim}
		{/foreach}
		obj=document.getElementById("extension"+i);
		qty=document.getElementById("qty"+i).value;
		price=document.getElementById("price"+i).value;
		
		var value=parseFloat(qty)*parseFloat(price)*parseFloat(factor);
		if (!isNaN(value)) 
			obj.value=value;
		else
			obj.value="0";
	{rdelim}
	
	function no_div()
	{ldelim}
		document.getElementById("search_gmail").style.display="none";
	{rdelim}
</script>

{include file="js/insertRow_js.tpl"}

<script>
	function SubmitTheForm()
	{ldelim}
		obj=document.getElementById(tableid);
		document.frmnewpo.maxrow.value=obj.rows.length;
		document.frmnewpo.submit();
	{rdelim}
</script>

<form action="" method="post" name="frmnewpo" id="frmnewpo">
<input type="hidden"  name="mode" value="add" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
      <span class="txtBlackbold">New Purchase Order</span>
      <table cellspacing="1" cellpadding="1" width="100%">
        <tbody>
          <tr>
            <td align="center"><fieldset><legend>General Info</legend>
              <table cellspacing="1" cellpadding="1">
                <tr>
                  <td width="134">Purchase Order No</td>
                  <td width="6">:</td>
                  <td width="304">{$po_number}<input type="hidden" name="vendor_id" value="{$po_number}" /></td>
                </tr>
                <tr>
                  <td>PO. Date </td>
                  <td width="6">:</td>
                  <td>{include file=date.tpl date=$po_date}<input type="hidden" name="po_date" value="{include file=date.tpl date=$po_date}"} /></td>
                </tr>
                <tr>
                  <td>Vendor</td>
                  <td>:</td>
                  <td>
				  		<div id=txtArea ><textarea name="txtDirector" cols="26" rows="2" class="txtbox" id="textarea2" onkeyup="search_like_gmail(this.value);" ></textarea><input type="hidden" name="vendor_id" id="vendor_id" />
					</div>
					<div id="search_gmail" style="display:none;" ></div>
					
				  
	                     <a href="#" onclick="javascript: window.open ('../vendor/add_vendor.php',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');" title="Click here to add new vendor"> [+]</a></td>
                </tr>
                <tr>
                  <td>Bill To </td>
                  <td>:</td>
                  <td>
				 	{include file="dropdown.tpl" name="bill_to_id" id="bill_to_id" class="" field="contact_name"   var=$address}
					
                    [+][<img src="{$smarty.config.image_path}/btn_admin_edit.gif" alt="Click to edit the current" width="19" height="15" />]</td>
                </tr>
                <tr>
                  <td>Ship To </td>
                  <td>:</td>
                  <td>	{include file="dropdown.tpl" name="ship_to_id" id="ship_to_id" class="" field="contact_name"   var=$address  }
                    [+][<img src="{$smarty.config.image_path}/btn_admin_edit.gif" alt="Click to edit the current" width="19" height="15" />]</td>
                </tr>
              </table>
            </fieldset>
              <p>&nbsp;</p></td>
          </tr>
		   <tr>
  <td align="center">
  
  <fieldset>
        <legend>Shipping Info</legend>
        <table width="50%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="33%" valign="top" class="dg_header"><div align="right">Ship Via </div></td>
            <td width="4%" class="dg_header">&nbsp;</td>
            <td width="63%" class="dg_header">
			{include file="dropdown.tpl" name="shipvia_id" id="shipvia_id" class="" field="method"   var=$ship_via  }</td>
          </tr>
          <tr>
            <td valign="top" class="dg_header"><div align="right">FOB</div></td>
            <td class="dg_header">&nbsp;</td>
            <td class="dg_header"><div id="fob">
			{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob }</div></td>
          </tr>
          <tr>
            <td valign="top" class="dg_header"><div align="right">Ship Date </div></td>
            <td class="dg_header">&nbsp;</td>
            <td class="dg_header"><input name="shipASAP" type="radio" value="YES" />
              ASAP    <input name="shipASAP" type="radio" value="NO" />Date: <input name="ship_by_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.ship_by_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
          </tr>
        </table>
  </fieldset>
  </td>
  </tr>
  
          <tr>
            <td align="center" width="100%" >
			
			<fieldset>
        <legend>Material Info</legend>
			
				
				<div id="tabbody2">
				<table width="70%" id="tab2">
				<tr>
                  <td  align="center" class="head" width="15%">Material Name </td>
                  <td  align="center" class="head"  width="15%">Your Item No </td>
                  <td class="head" width="15%">Quantity</td>
				  <td class="head" width="15%">Unit</td>
                  <td  class="head" width="15%">Price</td>
                  <td  class="head" width="15%"><div align="center">Extension</div></td>
				  <td  class="head" width="15%">Action</td>
                </tr>
                <tr onclick="checkRow();" >
                  <td align="center" width="15%">
					{include file="dropdown.tpl" name="material1" id="material1" class="" field="material_name"  var=$materials  extra="onblur='insertRow();'"}</td>
                  <td align="center" width="15%">
				  	{include file="dropdown.tpl" name="itemno1" id="itemno1" class="" field="product_name"  var=$products }
				  </td>
                  <td  width="15%"><input name="qty1" type="text" id="qty1" value=""  onkeyup="getExtension()" /></td>
				  
				  <td width="15%">{include file="dropdown.tpl" name="unit1" id="unit1" class="" field="name"  var=$unittypes  extra="onchange=\"getExtension()\"" }</td>
                  <td width="15%"><input name="price1" type="text" id="price1" value=""  onkeyup="getExtension()"/></td>
                  <td  width="15%"><input name="extension1" type="text" id="extension1" value=""  /></td>
				  <td  width="15%"><input type="button" value="Remove"  id="delete1" style="width:77px;" onClick="deleteRow(1)"></td>
                </tr>
                
              </table>
			  </div>
			  
			  </fieldset>
               </td>
          </tr>
        </tbody>
      </table>
     
	 
	 
	 
	 
	 
	 
      	<br />
      <br />    </td>
  </tr>
 
  <tr>
  <td align="center"><table border="0" cellspacing="0" cellpadding="5">
    <tr>
      <td><input type="button" name="save" value="Save" onClick="SubmitTheForm();" /></td>
      <td><input type="button" name="cancel" value="Cancel" onClick="return SubmitTheForm();" /></td>
      <td><input type="button" name="send" value="Send" onClick="return SubmitTheForm();" /></td>
	  <td><input type="button" name="btnBack" value="Back"onclick="javascript: location.href='purchase_order.php';" /></td>
      <td><input type="checkbox" name="print" value="1" />
        Print</td>
      <td><input type="checkbox" name="email" value="1" />
        Email</td>
    </tr>
  </table>
    </td>
  </tr>
</table>
 </form>
