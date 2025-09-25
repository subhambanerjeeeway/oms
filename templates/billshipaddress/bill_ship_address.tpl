{capture name=billshipaddress}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
<script language="javascript">
function new_billship()
{
   window.location.href="new_billship.php";
}
/*function search_mode()
{
   document.frmPoreport.mode.value="search";
}
function view_all(str)
{
    //alert("kunal");
	if(str=="main"){
		document.getElementById("findPO").style.display="none";
		document.frmPoreport.mode.value="main";
		document.frmPoreport.submit();
	}else{
	    document.getElementById("findPO").style.display="block";
		document.frmPoreport.mode.value=" ";
		document.frmPoreport.submit();
	}
}
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
document.getElementById(str).style.display="block";
}*/
</script>
{/literal}


<form name="frmBillship" action="" method="post">
<input type="hidden" name="mode" value="" />
<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  <tr style="display:none;">
    <td width="98%" align="center" >{$title}</td>
    <td width="2%">&nbsp;</td>
  </tr>
   <tr>
    <td width="98%" align="left" >
    <TABLE cellSpacing=1 cellPadding=1 width=100%>
        <TBODY>
        <tr>
        <td align="left" valign="top">
        <table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
          <tr>
            <td align="center" valign="middle">
              <div id="addBtn"><input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_billship();" />&nbsp;<input type="button" name="btnView" id="" value=" VIEW ALL "></div>
            </td>
          </tr>
        </table>
        </td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" style="padding-top:15px">
		
		<!--<div id="search" style="display:none;" ><fieldset><legend>FIND  PO</legend><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="21%">&nbsp;</td>
            <td width="28%">&nbsp;</td>
            <td colspan="3" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="center">PO Number </td>
            <td><input name="txtPo" type="text" value="" autocomplete="off" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="center">Vendor</td>
            <td>
					<div id=txtArea ><textarea name="vendor" cols="26" rows="2" class="txtbox" id="vendor" onkeyup="search_like_gmail(this.value);" ></textarea><input type="hidden"  id='vendor_idval'  name='vendor_idval' />
					</div>
					<div id="search_gmail" style="display:none;" ></div>
			</td>
          </tr>
		   <tr>
            <td>&nbsp;</td>
            <td align="center">Material Name </td>
            <td><input name="textarea" type="text" value="" /></td>
          </tr>
          <tr>
            <td align="center" colspan="3">
			<fieldset><legend>Status</legend>
              <!--  <table width="100%" border="0" cellspacing="0" cellpadding="0">
				 <tr>
                    <td width="4%" >&nbsp;</td>
                    <td width="32%" >Status</td>
                    <td width="31%" >From</td>
                    <td width="33%" >To</td>
                  </tr>
                  <tr>
                    <td width="4%"><input type="radio" name="checkbox" value="1" /></td>
                    <td width="32%">Open</td>
                    <td width="31%"><input name="txtDate1" onClick="hideCalendars();" type="text" value="" size="15" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtDate1,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                    <td width="33%"><input name="txtToDate1" onClick="hideCalendars();" type="text" value="" size="15" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtToDate1,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="2" /></td>
                    <td>Sent</td>
                    <td><input name="txtDate2" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtDate2,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                    <td><input name="txtToDate2" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtToDate2,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="3" /></td>
                    <td>Partially Received</td>
                    <td><input name="txtDate3" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtDate3,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                    <td><input name="txtToDate3" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtToDate3,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="4" /></td>
                    <td>Received</td>
                    <td><input name="txtDate4" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtDate4,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                    <td><input name="txtToDate4" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtToDate4,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
                  <tr>
                    <td><input type="radio" name="checkbox" value="5" /></td>
                    <td>Closed</td>
                    <td><input name="txtDate5" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtDate5,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                    <td><input name="txtToDate5" onClick="hideCalendars();" type="text" value="" size="15" />
                      <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmPoreport.txtToDate5,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
                </table>
             
			</fieldset>
			</td>
          </tr>
         
          <tr>
            <td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="Submit" value="SEARCH" onclick="search_mode();"/>&nbsp;<input type="reset" name="btnReset" value="  CLEAR  " /></td>
            
          </tr>
        </table></fieldset></div>-->
		
		</td>
      </tr>
	  
      <tr>
        <td align="center"  style="padding-top:15px" width="100%">
          <table width="100%" border="0">
            <tr>
              <td width="25%" align="left" valign="middle" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Contact Name</strong></td>
              <td width="20%" align="left" valign="middle" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Contact Phone</strong></td>
              <td width="25%" align="left" valign="middle" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Company Name</strong></td>
              <td width="10%" align="left" valign="middle" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>City </strong></td>
              <td width="10%" align="left" valign="middle" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>State</strong></td>
              <td width="10%" align="left" valign="middle" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><strong>Zip </strong></td>
            </tr>
			{foreach from=$all_detail item=k}
            <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
              <td height="27" align="left" valign="middle" class="td_sub" style="padding-left:2px; border:1px solid #eee;"><a href="new_billship.php?id={$k.id}">{$k.contact_name}</a></td>
              <td align="left" valign="middle" class="td_sub" style="padding-left:2px; border:1px solid #eee;">{$k.contact_phone}</td>
              <td align="left" valign="middle" class="td_sub" style="padding-left:2px; border:1px solid #eee;">{if $k.company_name eq ""}&nbsp;{else}{$k.company_name}{/if}</td>
              <td align="left" valign="middle" class="td_sub" style="padding-left:2px; border:1px solid #eee;">{$k.city}</td>
              <td align="left" valign="middle" class="td_sub" style="padding-left:2px; border:1px solid #eee;">{$k.state}</td>
              <td align="left" valign="middle" class="td_sub" style="padding-left:2px; border:1px solid #eee;">{$k.zip}</td>
             </tr>
              {foreachelse}
			       <tr><td colspan="3">No items were found in the search</td></tr>
               {/foreach}
        </table>
       </td>
      </tr>
  </table>

</form>
 
  {/capture}
{include file="dialog.tpl" content=$smarty.capture.billshipaddress  title=$dialog_title}
