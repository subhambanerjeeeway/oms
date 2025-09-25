{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}

<script language="javascript">
function new_po()
{ldelim}
	if(document.getElementById("vendor_name").value>0)
	{ldelim}
		vendor_id=document.getElementById("vendor_name").value;
		window.location.href="new_po.php?vendor_id="+vendor_id;
	{rdelim}else{ldelim}
		alert("Please select a vendor.");
		document.getElementById("vendor_name").focus();
		return false;
	{rdelim}
{rdelim}
function make_po_confirm(po_id,po_number,vendor)
{ldelim}
       
		conf=confirm("Do you want to confirm this PO "+po_number+" for "+vendor);
		if(conf==true)
		{ldelim}
			//alert(conf);
			location.href="make_po_confirm.php?po_id="+po_id;
		{rdelim}
		else
		{ldelim}
			document.getElementById("chkPOConf"+po_id).checked=false;
		{rdelim}
	

{rdelim}
function search_mode()
{ldelim}
   document.frmPoreport.mode.value="search";
{rdelim}
function view_all(str)
{ldelim}
	if(str=="main"){ldelim}
	    
	{rdelim}else{ldelim}
	    document.getElementById("findPO").style.display="block";
		document.frmPoreport.mode.value=" ";
		document.frmPoreport.submit();
	{rdelim}
{rdelim}
function hide_div(str)
{ldelim}
    document.getElementById(str).style.display="none"; 
{rdelim}

function show_div(str)
{ldelim}
document.getElementById(str).style.display="inline";
document.getElementById("new_po").style.display="none";
{rdelim}
function new_po_div_active()
{ldelim}
//new_po();
	//alert("test");
	document.getElementById("search").style.display="none";
	document.getElementById("new_po").style.display="inline";
{rdelim}
</script>
<div style="margin:20px 0 0 0; width:100%">{capture name=vendor}</div>
<form name="frmPoreport" action="{if $smarty.get.mode eq "search" || $smarty.request.status eq ""}purchase_order.php?mode=all{else}purchase_order.php?status={$smarty.request.status}{/if}" method="post">
<input type="hidden" name="mode" value="" />
{if $smarty.get.mode ne "search" && $smarty.get.mode ne "new"}
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
 <tr><td><table width="10%">
  <tr>
    <td align="center" valign="middle" width="33%"><input type="button" value="  New  " name="btnNew" class="buttons" onClick="javascript: new_po_div_active();" />
	
    </td>
    
    <td align="center" valign="middle">{if $smarty.session.mode_in_session eq "search_po"}
    <input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='purchase_order.php?mode=all&page_action=po&color=B3&page=1';" />{/if}</td>
    <td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="  Search  " onclick="javascript: show_div('search');" /></td>
  </tr></table></td><td width="70%">
	Status:<select onchange="javascript: location.href='purchase_order.php?status='+this.value+'&result=clear'">
			<option value="0">--Select--</option>
			<option value="" {if $smarty.request.status eq ""}selected{/if}>All</option>
			<option value="1" {if $smarty.request.status eq "1"}selected{/if}>Open</option>
			<option value="2" {if $smarty.request.status eq "2"}selected{/if}>Sent</option>
			<option value="8" {if $smarty.request.status eq "8"}selected{/if}>Confirm(New Price)</option>
			<option value="9" {if $smarty.request.status eq "9"}selected{/if}>Confirm(Old Price)</option>
			<option value="7" {if $smarty.request.status eq "7"}selected{/if}>Completed</option>
			<option value="5" {if $smarty.request.status eq "5"}selected{/if}>Cancelled</option>
		</select>

  </td></tr>
</table>
{/if}
<!--  SELECT YOUR VENDOR TO GO TO THE NEXT STEP FOR CREATING po-->
      
<div style="clear:both;"><DIV id="new_po" style="display: none;">
	Select a vendor: {include file="dropdown.tpl" name="vendor_name" id="vendor_name" class="" field="vendor_name"  var=$vendor_sel}
	<input type="button" name="btnNext" value="  Next >>  " onclick="javascript: new_po();">
      </div></div>
<table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin:20px 0 0 0;">
  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2" class="purchaseorder_page_search_bar">

   <tr>
    <td align="left"  style="padding:0 0 0 10px;">
    </td>
    <td class="purchaseorder_page_search_bar"><div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div></td>
  </tr>
</table>
</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" style="padding-top:15px">
		
	<div id="search" style="display:none;">
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr><td align="left">&nbsp;</td></tr>
          <tr>
            <td width="21%" style="padding-left:7px;" align="left"><strong>Find PO</strong></td>
            <td width="28%">&nbsp;</td>
            <td colspan="3" class="home_links" align="right" style="padding-right:15px;">{if $smarty.get.mode ne "search"}<a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a>{/if}</td>
          </tr>
	  <tr>
            <td colspan="3" align="center" style="padding-top:10px">
             <table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
              <tr>
                <td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/></td>
                <td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
              </tr>
            </table>
            </td>           
          </tr>
	  <tr>
		<td colspan="3">&nbsp;</td>
	  </tr>
          <tr>
            <td colspan="3" align="left" valign="top">
              <table width="55%" border="0" cellspacing="2" cellpadding="4">
              <tr>
            <td align="left">PO Number&nbsp;:</td>
            <td><input name="txtPo" type="text" value="" class="txtboxs" autocomplete="off" /></td>
          </tr>
          <tr>
            <td align="left">Vendor&nbsp;:</td>
            <td>		<div id=txtArea >
					
					<input type="text" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_supplier');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
					</div>
					<div id="search_vendor" style="display:none;" class="tile"></div>
			</td>
          </tr>
		   <tr>
            <td align="left">Material Name&nbsp;:</td>
            <td><div id=txtArea2 >
			<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
						</div>
						<div id="search_material" style="display:none;" class="tile" ></div></td>
          </tr>
	  <tr>
		<td align="left">Vendor Designation&nbsp;:</td>
		<td><div id=txtArea2 ><input type="text" name="designation" cols="20" rows="1"/></td>
            </tr>
	     <tr>
			<td align="left">Material ID&nbsp;:</td>
			<td>
				<input type="text" name="search_material_id" id="search_material_id" cols="20" rows="1"/>
			</td>
             </tr>
            </table>
            </td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td align="left" valign="top" colspan="6"></td></tr>
          <tr><td></td></tr>
          <tr>
            <td align="center" colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3" align="center" style="padding-top:10px">
             <table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
              <tr>
                <td align="left" valign="middle"><input class="buttons" type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/></td>
                <td align="left" valign="middle"><input class="buttons" type="reset" name="btnReset" value="  CLEAR  " /></td>
              </tr>
            </table>
            </td>           
          </tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
      </div>
		
      </td>
      </tr>
      {if $smarty.get.mode ne "search" && $smarty.get.mode ne "new"}	  
	  <tr>
	    <td align="center" width="100%">
	      <table width="100%" border="0" cellspacing="1" cellpadding="4" >
    
		<tr>
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;" href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=po_number{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">PO Number{if $smarty.request.order_by eq 'po_number'}{if $smarty.request.order eq 'asc'}<img src="{$smarty.config.image_path}/up1.gif" border="0" align="absmiddle" style="margin-left:5px;">{else}<img src="{$smarty.config.image_path}/down1.gif" border="0" align="absmiddle" style="margin-left:5px;">{/if}{/if}</a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=order_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">PO Date{if $smarty.request.order_by eq 'order_date'}{if $smarty.request.order eq 'asc'}<img src="{$smarty.config.image_path}/up1.gif" border="0" align="absmiddle" style="margin-left:5px;">{else}<img src="{$smarty.config.image_path}/down1.gif" border="0" align="absmiddle" style="margin-left:5px;">{/if}{/if}</a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=send_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Send Date{if $smarty.request.order_by eq 'send_date'}{if $smarty.request.order eq 'asc'}<img src="{$smarty.config.image_path}/up1.gif" border="0" align="absmiddle" style="margin-left:5px;">{else}<img src="{$smarty.config.image_path}/down1.gif" border="0" align="absmiddle" style="margin-left:5px;">{/if}{/if}</a> </td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px; font-weight:bold; color:#000; font-size:11px;">Received Date </td>
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px; font-weight:bold; color:#000; font-size:11px;">Complete Date </td>
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=vendor_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Vendor Name{if $smarty.request.order_by eq 'vendor_name'}{if $smarty.request.order eq 'asc'}<img src="{$smarty.config.image_path}/up1.gif" border="0" align="absmiddle" style="margin-left:5px;">{else}<img src="{$smarty.config.image_path}/down1.gif" border="0" align="absmiddle" style="margin-left:5px;">{/if}{/if}</a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=spe{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Value/Amount{if $smarty.request.order_by eq 'spe'}{if $smarty.request.order eq 'asc'}<img src="{$smarty.config.image_path}/up1.gif" border="0" align="absmiddle" style="margin-left:5px;">{else}<img src="{$smarty.config.image_path}/down1.gif" border="0" align="absmiddle" style="margin-left:5px;">{/if}{/if}</a></td>
			      
		  <td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;"><a  style="font-weight:bold; color:#000; font-size:11px;"  href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Status{if $smarty.request.order_by eq 'name'}{if $smarty.request.order eq 'asc'}<img src="{$smarty.config.image_path}/up1.gif" border="0" align="absmiddle" style="margin-left:5px;">{else}<img src="{$smarty.config.image_path}/down1.gif" border="0" align="absmiddle" style="margin-left:5px;">{/if}{/if}</a></td>
		    {if $smarty.session.is_admin_or_not eq "y"}<td class="textarea_number_delimited_small" width="10%" style="background:#dfdfdf; border:none; padding:5px;">Confirm PO</td>{/if}
		</tr>
			    {foreach from=$results item=k}
			    {assign var="ext_cal" value=0}
		<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >
		    <a href="po_edit.php?po_id={$k.id}&vendor_id={$k.vmsid}" onmouseout="hideTooltip()" onmouseover="showTooltip(event,'{$k.short_desc}');return false">{$k.po_number}</a>
		 </td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{include file="date.tpl" date=$k.order_date}&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{if $k.name eq "Sent"}{include file="date.tpl" date=$k.send_date}{/if}&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{if $k.status eq "R"}{include file="date.tpl" date=$k.received_on}{/if}&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{if $k.po_complete_date neq 0}{include file="date.tpl" date=$k.po_complete_date}{/if}&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{$k.vendor_name}&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >
		  {foreach from=$all_ext item=ext}
		   {if $ext.po_id eq $k.id}
		   {assign var="ext_cal" value=$ext_cal+$ext.extension}
		   {/if}
		  {/foreach}
		  {$ext_cal}&nbsp;</td>
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{$k.name}&nbsp;</td>
		 {if $smarty.session.is_admin_or_not eq "y"}
		  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;">
		    {if $k.name eq "Change" || $k.name eq "Sent"}
			    <input type="button" value="Confirm" name="chkPOConf{$k.id}" id="chkPOConf{$k.id}" value="{$k.id}" onclick="javascript: make_po_confirm('{$k.id}','{$k.po_number}','{$k.vendor_name}');">
		    {/if}
		  </td>
		 {/if}
		</tr>
		  {foreachelse}
				   <tr><td colspan="4" style="padding-left:2px; border:1px solid #eee;" >No items were found in the search</td></tr>
		   {/foreach}
			      <tr>
		  <tr><td>&nbsp;</td></tr>
			<td colspan="10" align="right" class="purchaseorder_page_search_bar">
				   {$paging}
			    </td>
		      </tr>
	    </table>
	    </td>
	  </tr>
      {/if}
  </table>

</form>
{if $smarty.get.mode eq "search"}

<script type="text/javascript">
     show_div('search');
</script>

{/if}
{if $smarty.get.mode eq "new"}

<script type="text/javascript">
     new_po_div_active();
</script>

{/if}
  {if $smarty.post.mode eq "main"}
	{$smarty.post.mode}
	<script type="text/javascript">
				  document.getElementById("findPO").style.display="none";
	</script>
	{/if}
  {/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}
