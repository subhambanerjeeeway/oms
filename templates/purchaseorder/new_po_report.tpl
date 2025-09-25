{include file="js/calendar_time_js.tpl"}
<script language="javascript">
function active_price_box()
{ldelim}
  is_present=0;
  is_valid=0;
  if(document.getElementById("changePrice_need").checked==true)
  {ldelim}
	for(ino=1;ino<=document.getElementById("total_row").value;ino++)
		{ldelim}
		
		if(document.getElementById("newPrice"+ino).value=="" || document.getElementById("newPrice"+ino).value==0)
		{ldelim}
			
		
		{rdelim}else{ldelim}
			
			is_present=1;
		{rdelim}
		{rdelim}
		if(document.getElementById("venNewName").value=="" || document.getElementById("venNewName").value==0)
			{ldelim}
				alert("Please enter your name.");
				is_valid=1;
				return false;
			{rdelim}
			if(document.getElementById("venDesig").value=="" || document.getElementById("venDesig").value==0)
			{ldelim}
				alert("Please enter your designation.");
				is_valid=1;
				return false;
			{rdelim}
			if(document.getElementById("venESD").value=="" || document.getElementById("venESD").value==0)
			{ldelim}
				alert("Please enter Expected Shipping Date.");
				is_valid=1;
				return false;
			{rdelim}
  {rdelim}
  if(is_present==0)
  {ldelim}
  	is_valid=0;
   if(document.getElementById("venNewName").value=="" || document.getElementById("venNewName").value==0)
			{ldelim}
				alert("Please enter your name.");
				is_valid=1;
				return false;
			{rdelim}
			if(document.getElementById("venDesig").value=="" || document.getElementById("venDesig").value==0)
			{ldelim}
				alert("Please enter your designation.");
				is_valid=1;
				return false;
			{rdelim}
			if(document.getElementById("venESD").value=="" || document.getElementById("venESD").value==0)
			{ldelim}
				alert("Please enter Expected Shipping Date.");
				is_valid=1;
				return false;
			{rdelim}
  
  
  	var where_to=confirm("Thank you for acknowledging this PO. We appreciate your services.");
  	if(where_to== true && is_valid==0)
 	{ldelim}
		document.getElementById("mode").value="accept-price";
  		document.frmEditPrice.submit();
	
	{rdelim}
  {rdelim}
   
  if(is_present==1 && is_valid==0)
  {ldelim}
   
    var where_to=confirm("Do you wish to update the prices?");
  	if(where_to== true)
 	{ldelim}
	  	document.getElementById("mode").value="edit-price";
	  	document.frmEditPrice.submit();
	 {rdelim}
  {rdelim}
{rdelim}
function set_new_price(row_no,new_price)
{ldelim}
	if(isNaN(new_price))
	{ldelim}
		alert("please enter integer number");
		document.getElementById("newPrice"+row_no).value="";
		return false;
	{rdelim}else{ldelim}
		if(new_price !="" && new_price !=0)
		{ldelim}
			val=0;
			current_price=(document.getElementById("qtyOrdered"+row_no).value*new_price)/document.getElementById("qtyPer"+row_no).value;
			document.getElementById("tdid"+row_no).innerHTML="$"+current_price.toFixed(2);
			document.getElementById("newExt"+row_no).value=current_price.toFixed(2);
			
			for(ino=1;ino<=document.getElementById("total_row").value;ino++)
			{ldelim}
			 var id=(document.getElementById("tdid"+ino).innerHTML).split('$');
			 var id1=id[1].split(',');
			 
			 var id2=id1[0]+id1[1];
			 //alert(id2);
			 val=val+parseFloat(id2);
			 //alert(val);
			{rdelim}
			
			document.getElementById("newtotal").value=val.toFixed(2);
			document.getElementById("total_pp").innerHTML="$"+(val.toFixed(2));
		{rdelim}
	{rdelim}
{rdelim}

</script>
{literal}
<style type="text/css">
<!--
.Stil1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.Stil2 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style1 {font-family: Verdana, Arial, Helvetica, sans-serif; font-weight: bold; }
-->

</style>
{/literal}
{capture name=mail_prev}
<form name="frmEditPrice" action="" method="POST">
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="po_id" id="po_id" value="{$po_array.id}">
<table width="100%" align="center" border="0" cellspacing="0" cellpadding="10">
  <tr valign="top"> 
    <td width=53% align="left" class="Stil1"><h3 class="Stil2">Purchase Order</h3>
      PHONE 515/276-1586 &nbsp;FAX 515/276-6613&nbsp;EMAIL purchase@weeksandleo.com</td>
    <td width="47%" align="right" class="Stil1"><img src="http://oms.weeksandleo.com/templates/images/admin_xlogo.gif" border="0"></td>
  </tr>
 
</table>

<table border=0 cellspacing=1 cellpadding=5 width=100%>
<tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999">
        <table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="50%" bgcolor="#CCCCCC"><b class="Stil1">To</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
            {$po_array.vendor_name}<br />
            {$po_array.vmaddr}<br />
            {$po_array.vmcity}, {$po_array.vmstate} {$po_array.vmzip}
            </td> 
            </tr>
        </table></td>
<td bgcolor="#999999">
	<!--<table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="100%" bgcolor="#CCCCCC"><b class="Stil1">This email has been sent to:-</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
	    {if $po_array.vendor_email}
            	{$po_array.vendor_email}<br />
	    {/if}
	    {if $po_array.alternate_contact_email}
            	{$po_array.alternate_contact_email}<br />
	    {/if}
	    {if $po_array.rep_contact_email}
            	{$po_array.rep_contact_email}
	    {/if}
            </td> 
            </tr>
        </table>-->


</td>
      </tr>
    </table></td>
  </tr>
  <tr valign=top>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="50%" bgcolor="#CCCCCC"><b class="Stil1">BILL TO </b></td>
            <td width="50%" bgcolor="#CCCCCC"><b class="Stil1">SHIP TO </b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
            Weeks &amp; Leo <br />
				{$po_array.billto_address}<br />
				{$po_array.billcity}, {$po_array.billstate} {$po_array.billzip}<br />
				
				
				</td>
            <td bgcolor="#FFFFFF">Weeks &amp; Leo <br>
{$po_array.shipto_address}<br />{$po_array.shipcity}, {$po_array.shipstate} {$po_array.shipzip}<br />
				</td></tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
  
  <tr class="sectiontableheader">
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr align=left class="Stil1">
            <th width="10%" bgcolor="#CCCCCC">PO#</th>
            <th width="20%" bgcolor="#CCCCCC">DATE</th>
            <th width="30%" bgcolor="#CCCCCC">SHIP VIA</th>
            <th width="20%" bgcolor="#CCCCCC">FOB</th>
            <th width="20%" bgcolor="#CCCCCC">SHIP DATE</th>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">{$po_array.po_number}</td>
            <td bgcolor="#FFFFFF">{include file="date.tpl" date=$po_array.order_date}</td>
            <td bgcolor="#FFFFFF">{if $po_array.ship_method ne "Others"}{$po_array.ship_method}->{/if}{if $po_array.otherShip_option eq "1"}{$po_array.otherShip}->{/if} Acc# {$po_array.shipAcc}</td>
            <td bgcolor="#FFFFFF">{$po_array.fob_name}</td>
            <td bgcolor="#FFFFFF">{if $po_array.shipASAP eq "YES"}ASAP{else}{include file="date.tpl" date=$po_array.ship_by_date}{/if}</td>
          </tr>
        </table>
      </td>
      </tr>
      <tr><td style="cursor:text;"></td></tr>
    </table></td>
  </tr>
  <tr class="sectiontableheader">
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr align=left class="Stil1">
            <th width="10%" bgcolor="#CCCCCC">QUANTITY</th>
            <th width="30%" bgcolor="#CCCCCC">MATERIAL</th>
            <th width="15%" bgcolor="#CCCCCC">SUPPLIER ITEM NO </th>
            <th width="10%" bgcolor="#CCCCCC">W&L PRICE</th>
            <th width="10%" bgcolor="#CCCCCC">{$po_array.vendor_name} PRICE</th>
            <th width="10%" bgcolor="#CCCCCC">BASIS</th>
            <th width="10%" bgcolor="#CCCCCC">EXTENSION</th>
            <th></th>
          </tr>
	 
     {assign var=max_basis_val value=0}
     {assign var=total value=0}
     {assign var=material_row value=0}
	{foreach from=$po_materials item=i }
    {assign var=material_row value=$material_row+1}
		<tr class="Stil1">
		  
		  <td bgcolor="#FFFFFF">{$i.qty_ordered|number_format:","}
		  <input name="qtyOrdered{$material_row}" id="qtyOrdered{$material_row}" type="hidden" value="{$i.qty_ordered}">
		  <input name="pmid{$material_row}" id="pmid{$material_row}" type="hidden" value="{$i.pmid}">
		  </td>
		  <td bgcolor="#FFFFFF">{$i.material_name}<br>{$i.mat_desc}
		  
		  <input type="hidden" name="mat_po_name{$material_row}" value="{$i.material_name}">
		  
		  </td>
	     <td bgcolor="#FFFFFF">{$i.item_no}</td>
		  <td bgcolor="#FFFFFF">${$i.price}</td>
		  <td bgcolor="#FFFFFF">$<input type="text" name="newPrice{$material_row}" id="newPrice{$material_row}" value="{$i.price}" size="6" onkeyup="javascript: set_new_price({$material_row},this.value);"></td>
          <td bgcolor="#FFFFFF">per {$i.unit_amount}
           <input name="qtyPer{$material_row}" id="qtyPer{$material_row}" type="hidden" value="{$i.unit_amount}">
          {foreach from=$unittypes item=price_basis}
          	{if $price_basis.id eq $i.cost_basis_id}
             {$price_basis.name}
              
            {/if}
          {/foreach}
         
         
          </td>
		  <td bgcolor="#FFFFFF" id="tdid{$material_row}">${$i.extension|number_format:2:".":","}</td>
		  <td bgcolor="#FFFFFF"><input type="hidden" name="newExt{$material_row}" id="newExt{$material_row}" value="{$i.extension}" readonly></td>
		</tr>
			{assign var=total value=$total+$i.extension}
	{/foreach}
	      
    <tr class="Stil1">
            <td bgcolor="#FFFFFF"><input name="total_row" id="total_row" type="hidden" value="{$material_row}"> </td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF"><strong>TOTAL</strong></td>
            <td bgcolor="#FFFFFF" id="total_pp">${$total|number_format:2:".":","}</td>
    </tr>
	
	</table>
	<input type="hidden" name="newtotal" id="newtotal" value="" readonly>
	</td>
      </tr>
    </table></td>
  </tr>
   <tr class="sectiontableheader">
    <td>&nbsp;</td>
  </tr>
  <tr class="sectiontableheader">
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"></td>
      </tr>
    </table></td>
  </tr>
  <tr class="sectiontableheader">
    <td>&nbsp;</td>
  </tr>
  
 
  <tr class="sectiontableheader">
    <td>
  
  </td></tr>
  
  
</table>
<fieldset><legend>Confirmation</legend>
<table width="100%">
	<tr>
	<td align="left">I hereby acknowledge receipt of this purchase order: <strong>Name:</strong> <input type="text" name="venNewName" id="venNewName" value="">&nbsp;<strong>Designation:</strong> <input type="text" name="venDesig" id="venDesig" value=""></td>
	</tr>
	<tr>
	<td align="left">Expected Shipping date: <input type="text" name="venESD" id="venESD" value=""><a href="#" onClick="showCalendar('venESD','img_to1');"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onmouseover="showCalendar('venESD','img_to1');"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>(mm-dd-yyyy)</td>
	</tr>
	<tr>
	<td align="left"><input type="radio" name="changePrice" id="changePrice" value="P"> Price OK.<br>

	<input type="radio" name="changePrice" id="changePrice_need" value="PC">Price needs change (please update price above).


	</td>
	</tr>
	
	<tr>
	<td align="center"><input type="button" name="change" value="Send" onclick="javascript: active_price_box();">
	</td>
	</tr>
</table>
</fieldset>


</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.mail_prev  title=$title}





