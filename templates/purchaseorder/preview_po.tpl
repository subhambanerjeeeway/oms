<script language="javascript">opener.location.reload(true);</script>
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
            <td width="100%" bgcolor="#CCCCCC"><b class="Stil1">To</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
            {$po_array.vendor_name}<br />
            {$po_array.vmaddr}<br />
            {$po_array.vmcity}, {$po_array.vmstate} {$po_array.vmzip}
            </td> 
            </tr>
        </table>
	</td><td bgcolor="#999999">
	<table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="100%" bgcolor="#CCCCCC"><b class="Stil1">This email has been sent to:-</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
	    {*$smarty.session.email_goes_to*}
	    {$po_array.vendor_email}
            </td> 
            </tr>
        </table>


</td>
      </tr>
    </table></td>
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
	    <th width="10%" bgcolor="#CCCCCC">MATERIAL ID</th>
            <th width="35%" bgcolor="#CCCCCC">MATERIAL</th>
            <th width="15%" bgcolor="#CCCCCC">SUPPLIER ITEM NO </th>
            <th width="6%" bgcolor="#CCCCCC">PRICE</th>
            <th width="10%" bgcolor="#CCCCCC">BASIS</th>
            <th width="10%" bgcolor="#CCCCCC">EXTENSION</th>
          </tr>
	 
     {assign var=max_basis_val value=0}
     {assign var=total value=0}
	{foreach from=$po_materials item=i }
    
		<tr class="Stil1">
		  
		  <td bgcolor="#FFFFFF">{$i.qty_ordered}</td>
		  <td bgcolor="#FFFFFF">{$i.material_id}</td>
		  <td bgcolor="#FFFFFF">{$i.material_name}<br>{$i.mat_desc}</td>
	     <td bgcolor="#FFFFFF">{$i.item_no}</td>
		  <td bgcolor="#FFFFFF">${$i.price|number_format:4:".":","}</td>
          <td bgcolor="#FFFFFF">per {$i.unit_amount}
          
          {foreach from=$unittypes item=price_basis}
         
          	{if $price_basis.id eq $i.cost_basis_id}
             {$price_basis.name}
              
            {/if}
          {/foreach}
         
         
          </td>
		  <td bgcolor="#FFFFFF">${$i.extension|number_format:2:".":","}</td>
		</tr>
			{assign var=total value=$total+$i.extension}
	{/foreach}
	      
    <tr class="Stil1">
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
	    <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF"><strong>TOTAL</strong></td>
            <td bgcolor="#FFFFFF">${$total|number_format:2:".":","}</td>
    </tr>
	
	</table></td>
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
    <td><table border="0" align="right" cellpadding="0" cellspacing="0">
      <tr>
        <td align="center">
           
            <p class="Stil1">{$smarty.session.logged_in_user_name}<br>
          ({$smarty.session.logged_in_user_designation})</p></td>
      </tr>
    </table></td>
  </tr>
  <tr class="sectiontableheader">
    <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr align=left class="Stil1">
            <th colspan="5" bgcolor="#CCCCCC">General Notes</th>
            
          </tr>
	 
	{foreach from=$general_notes item=gn}
		<tr class="Stil1">
		  
		  <td bgcolor="#FFFFFF" colspan="5">{$gn.notes}</td>
		  
		</tr>
			
	{/foreach}
	      
   </table></td>
  </tr>
  {if $po_array.confirm_by}
  <tr class="sectiontableheader">
    <td>
  <fieldset><legend>Confirmation</legend>
<table>
	<tr><td align="left">{$po_array.confirm_by}({$po_array.vendor_designation}) received this purchase order {$accept_info}</td></tr>
	<tr><td align="left">Expected Shipping date: {$po_array.expected_shiping_date}</td>
	</tr>
	
</table>
</fieldset>
    </td></tr>
  {/if}
  
</table>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.mail_prev  title=$title}





