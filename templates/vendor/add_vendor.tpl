{include file="js/calendar_js.tpl"}
{include file="js/phone_number_validation.tpl"}
{include file="js/email_validation_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{literal}
   <script src="/templates/js/jquery-latest.js"></script>

  <script type="text/javascript" src="/templates/js/jquery.validate.js"></script>
	<style type="text/css">
	* { font-family: Verdana; font-size: 96%; }
	label { width: 10em; float: left; }
	label.error { float: none; color: red; padding-left: .5em; vertical-align: top; }
	p { clear: both; }
	.submit { margin-left: 12em; }
	em { font-weight: bold; padding-right: 1em; vertical-align: top; }
	</style>
	  <script>
	  $(document).ready(function(){
	    $("#frmVendor").validate();
	  });
	  </script>
	  <script language="javascript">
	  function check_email(field,check_field)
	  {
	     count=0;
	     if(document.getElementById(check_field).checked==true)
	       {
	       		email_val=document.getElementById(field).value;
	       		if(echeck(email_val)==false)
	       		{
	       		  document.getElementById(check_field).checked=false;
	       		  
	       		}else{
	       			  document.getElementById(field).readOnly=true;
	       		}
	       	    count=1;
	       }
          if(document.getElementById(check_field).checked==false && count==0)
	       {
	       		
	       		document.getElementById(field).readOnly=false;
	       		
	       }
	     
	  }
	  
	  </script>
{/literal}
<div style="margin:20px 0 0 0; width:100%">{capture name=vendor}</div>

<form id="frmVendor" action="#?{if $window_type eq 1}window_type=1{/if}" method="post">
<input type="hidden" name="is_saved" id="is_saved" value="0">
<input type="hidden" name="mode" value="add" />
{if $window_type eq 1}
	<input type="hidden" name="window_type" id="window_type" value="{$window_type}" />
{/if}
<div style="width:100%;">
<table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
<tr><td colspan="3">&nbsp;</td></tr>
<tr>
	<td align="left">
		<span class="style1">*</span> Mandatory fields
	</td>
	<td align="center">&nbsp;</td>
	<td align="center">&nbsp;</td>
</tr>
  <tr>
    <td width="190" align="left" valign="top"><div align="left">Vendor Name<span class="style1">*</span> </div></td>
    <td width="5" align="center" valign="top">:</td>
    <td valign="top"><input name="vname" id="vname" type="text" size="43" class="required" /></td>
  </tr>
  <tr>
    
  </tr>
 <tr>
    
  </tr>
  <tr>
   
  </tr>
  <tr>
  <td colspan="3">
  <table width="100%">
     <tr><td colspan="2" align="center"></td><td align="center"><b>Name</b></td><td align="center"><b>Email</b></td><td><b>Send PO via email</b></td><td><b>Send PO confirmation link</b></td></tr>
     <tr><td align="left" valign="top"><div align="left">Key Contact <span class="style1">*</span> </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="kname" id="kname" type="text"  class="required" size="30" /></td>
    <td valign="top">
    	<input name="email" id="email" type="text"  class="" size="25" />
    </td>
    <td>
    	<input type="checkbox" name="keyemail" id="keyemail" value="key" onclick="javascript: check_email('email','keyemail');">
    </td>
    <td>
    	<input type="radio" name="confEmail" id="confEmail" value="key">
    </td></tr>
    <tr><td align="left" valign="top"><div align="left">Alternate Contact</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="aname" id="aname" type="text"  class="" value="" size="30" /></td>
    <td valign="top">
    	<input name="altEmail" id="altEmail" type="text" class="" size="25" />
    </td>
    <td>
    	<input type="checkbox" name="altemail" id="altemail" value="alt" onclick="javascript: check_email('altEmail','altemail');">
    </td>
    <td>
    	<input type="radio" name="confEmail" id="confEmail" value="alt">
    </td></tr>
    <tr> <td align="left" valign="top"><div align="left">Rep Contact</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="rname" id="rname" type="text"  class="" value="" size="30" /></td>
    <td valign="top">
    	<input name="repEmail" id="repEmail" type="text" class="" size="25" />
    </td><td>
    	<input type="checkbox" name="repemail" id="repemail"  value="rep" onclick="javascript: check_email('repEmail','repemail');"></td><td>
    	<input type="radio" name="confEmail" id="confEmail" value="rep">
    </td></tr>
    </table>
  </td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Address<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="vaddr" id="vaddr" type="text" class="required" size="43" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">City<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text"  class="required" name="vcity" id="vcity" size="43" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">State<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text"  class="required" name="vstate" id="vstate" size="43" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Country<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"> 
    {include file="dropdown_country.tpl" name="vcountry" id="vcountry" extra='class="required"'}</td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Zip<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text"  class="required" name="vzip" id="vzip" size="43" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Phone1<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text"  class="required" name="phone1" id="phone1" size="43" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Phone2</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text"  class="txtboxs" name="phone2" id="phone2" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Fax</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text"  class="txtboxs" name="fax" id="fax" /></td>
  </tr>
  <tr>
    <td align="left" valign="top" colspan="3">
    
    </td>
    
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Web Site </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="web-site" id="web-site" type="text"  class="txtboxs" value="" size="40" /></td>
  </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Vendor Since </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="txtDate" id="18" type="text"  class="textarea_text" size="12" value="01-23-2007" onblur="ValidateForm_date('18');" />
      <a href="#" onClick="showCalendar('18','button1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a>(mm-dd-yyyy)
		
	</td>
  </tr>
  <tr>
  <td align="left" valign="top"><div align="left">FOB</div></td>
  <td valign="top"><div align="center">:</div></td>
  <td valign="top">
  {include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob }
			
 </td>
 </tr>
  <tr>
    <td align="left" valign="top"><div align="left">Vendor Type </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><select name="19">
	<option value="M">Manufacturer</option>
	<option value="S">Supplier</option>
	</select>
	</td>
  </tr>
  <tr>
    <td align="left" valign="middle"><div align="left">Other Details </div></td>
    <td valign="middle"><div align="center">:</div></td>
    <td valign="middle"><textarea name="20" id="20" cols="30" rows="3" class="txtboxs"></textarea></td>
  </tr>
  <tr>
    <td align="left" valign="middle">General Note</td>
    <td align="center" valign="middle">:</td>
    <td align="left" valign="middle">{include file="general/general_notes.tpl"}</td>
  </tr>
  <tr>
    <td align="left" valign="top">&nbsp;</td>
    <td align="center" valign="top">&nbsp;</td>
    <td align="left" valign="top">
     <table border="0" cellspacing="0" cellpadding="0" width="14%">
  <tr>
    <td width="23%"><input type="submit" name="btnEdit" value="  SAVE  " onclick="javascript: submit_form();" />&nbsp;</td>
    {if $window_type ne 1}
			<td width="28%"><input type="button" name="btnBack" value="  BACK  "onclick="javascript: location.href='vendor_page.php';" /></td>
	{/if}
  </tr>
</table>
    </td>
  </tr>
  <tr>
    <td colspan="3" align="right" valign="top">&nbsp;</td>
    </tr>
</table>
<br />
</div>
</form>

{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}

