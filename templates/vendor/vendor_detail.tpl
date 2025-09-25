{include file="js/calendar_js.tpl"}
{include file="js/phone_number_validation.tpl"}
{include file="js/email_validation_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}



{literal}
<script type="text/javascript" src="../ajax/ajax.js"></script>

<script language="javascript">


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
		//alert(content);
		
		var text=xmlDoc.substring(pos+1,len);
		//alert(text);
		var pos2=text.indexOf('^');
		var n2=text.substring(0,pos2);
		//alert(n2);
		var topic=text.substring(pos2+1,text.length);
		
		//alert(topic);
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		
		if(text==1)
		{
			
			if(content == 0)
			{
				var where_to= confirm("Are you sure you want to delete this vendor?");
				if(where_to==true)
				  {
					  document.frmVendor.mode.value="delete";
					  document.frmVendor.submit();
				  }
			 }else{
			 	  alert("This vendor is associated with some materials.You can not delete this vendor now.");
			 	  return false;
			 }
		}
	}
}


</script>

<script type="text/javascript">
<!--
function edit_save(action,str)
{
 
   if(action=="delete")
   {
      document.getElementById("is_saved").value="1";
      sendRequest("../ajax/ajax_vendor.php","action_type=search_vendor_in_vendor_material_table&vendor_id="+document.getElementById("vendorId").value,"POST");
      
   }
   if(action=="clone")
   {
      /*for(var i=1;i<=str;i++)
	  {
		 document.getElementById(i).disabled=false;
	  }*/
      document.frmVendor.mode.value="clone";
      document.getElementById("is_saved").value="1";
	  document.frmVendor.submit();
   }
}

</script>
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
{capture name=vendor}
<form id="frmVendor" name="frmVendor" action="vendor_detail.php?{if $window_type eq 1}window_type=1{/if}" method="post">
<input type="hidden" name="mode" value="editSave" />
<input type="hidden" name="vendorId" id="vendorId" value="{$vendorId}" />
<input type="hidden" name="id" value="{$vendorId}" />
<input type="hidden" name="row_per_page" value="{$row_per_page}" />
<input type="hidden" name="page" value="{$page}" />
<input type="hidden" name="is_saved" id="is_saved" value="0">
{if $window_type eq 1}
	<input type="hidden" name="window_type" id="window_type" value="{$window_type}" />
{/if}

<table width="98%" border="0" cellspacing="0" cellpadding="3" class="bodLogin" style="margin-left:10px;">
<tr><td colspan="3">&nbsp;</td></tr>
<tr>
    <td width="190" valign="top"><span class="style1">*</span> Mandatory fields</td>
  </tr>
{foreach from=$result item=results}
  <tr>
    <td width="190" valign="top"><div align="left">Vendor Name<span class="style1">*</span> </div></td>
    <td width="5" align="center" valign="top">:</td>
    <td valign="top"><input name="vname" id="vname" type="text" value="{$results.vendor_name}" size="43" class="required" /></td>
  </tr>
   <tr>
  <td colspan="3">
  <table width="100%">
     <tr><td colspan="2" align="center"></td><td align="center"><b>Name</b></td><td align="center"><b>Email</b></td><td><b>Send PO via email</b></td><td><b>Send PO confirmation link</b></td></tr>
  <tr>
    <td valign="top"><div align="left">Key Contact<span class="style1">*</span> </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="kname" id="kname" type="text"  value="{$results.Key_contact_name}" class="required" size="30" /></td>
    <td valign="top">
    	<input name="email" id="email" type="text"  class="" size="25" value="{$results.email}" />
    </td>
    <td>
    	<input type="checkbox" name="keyemail" id="keyemail" value="key" onclick="javascript: check_email('email','keyemail');" {if $key eq "key"} checked{/if}>
    </td>
    <td>
    	<input type="radio" name="confEmail" id="confEmail" value="key" {if $conf_email eq "key"} checked{/if}>
    </td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Alternate Contact</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="aname" id="aname" type="text"  value="{$results.Alternate_contact_name}" class="" size="30"  /></td>
    <td valign="top">
    	<input name="altEmail" id="altEmail" type="text" class="" size="25" value="{$results.alternate_contact_email}" />
    </td>
    <td>
    	<input type="checkbox" name="altemail" id="altemail" value="alt" onclick="javascript: check_email('altEmail','altemail');" {if $alt eq "alt"} checked{/if}>
    </td>
    <td>
    	<input type="radio" name="confEmail" id="confEmail" value="alt" {if $conf_email eq "alt"} checked{/if}>
    </td>
  </tr>
 
  <tr>
    <td align="left" valign="top"><div align="left">Rep Contact</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="rname" id="rname" type="text"  class="" value="{$results.rep_contact_name}" size="30" /></td>
     <td valign="top">
    	<input name="repEmail" id="repEmail" type="text" class="" size="25" value="{$results.rep_contact_email}" />
    </td><td>
    	<input type="checkbox" name="repemail" id="repemail"  value="rep" onclick="javascript: check_email('repEmail','repemail');" {if $rep eq "rep"} checked{/if}></td><td>
    	<input type="radio" name="confEmail" id="confEmail" value="rep" {if $conf_email eq "rep"} checked{/if} >
    </td>
  </tr>
  </table>
  </td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Address<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="vaddr" id="vaddr" type="text"  value="{$results.address}" size="43" class="required"  /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">City<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="vcity" id="vcity"  value="{$results.city}" size="43" class="required" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">State<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="vstate" id="vstate"  value="{$results.state}" size="43" class="required" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Country<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top">
    
    {include file="dropdown_country.tpl" name="vcountry" id="vcountry" index=$results.country extra="class='required'"}
    </td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Zip<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="vzip" id="vzip"  value="{$results.zip}" size="43" class="required" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Phone1</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="phone1" id="phone1"  value="{$results.phone1}" class="txtboxs" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Phone2</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="phone2" id="phone2"  value="{$results.phone2}" class="txtboxs" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Fax</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="fax" id="fax"  value="{$results.fax}" class="txtboxs" /></td>
  </tr>
  
 
  <tr>
    <td valign="top"><div align="left">Web Site </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="web-site" id="web-site" type="text" value="{$results.web}" class="txtboxs"  /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Vendor Since </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input  class="txtboxs" type="text" name="txtDate" id="18" onblur="ValidateForm_date('18');"  value="{include file="date.tpl" date=$results.Supplier_since}" /><a href="#" onClick="showCalendar('18','button1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a>(mm-dd-yyyy)</td>
  </tr>
<tr>
  <td align="left" valign="top"><div align="left">FOB</div></td>
  <td valign="top"><div align="center">:</div></td>
  <td valign="top">
 
				{if $results.fob }
					{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob index=$results.fob}
				{else}
					{include file="dropdown.tpl" name="fob_id" id="fob_id" class="" field="name"  var=$fob }
				{/if}
			
				
			
 </td>
 </tr>
  <tr>
    <td valign="top"><div align="left">Vendor Type </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top">
	<select name="19" id="19" >
	{if $results.vndor_type == 'M'}
	<option value="M" selected="selected">Manufacturer</option>
	<option value="S" >Supplier</option>
	{else}
	<option value="S" selected="selected">Supplier</option>
	<option value="M">Manufacturer</option>
	{/if}
	</select>
	</td>
  </tr>
  <tr>
    <td valign="middle"><div align="left">Other Details </div></td>
    <td valign="middle"><div align="center">:</div></td>
    <td valign="middle"><textarea name="20" id="20" cols="30" rows="3"  class="txtboxs" >{$results.Other_details}</textarea></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
    <td valign="middle" align="left">{include file="general/general_notes.tpl"}</td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
    <td valign="top" align="left">
      {if $window_type eq 1}
	 	<table border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<!--<td><input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: txt_active('20');" /></td>-->
			<td><input type="submit" name="btnEdit" value="  SAVE  " /></td>
			<td><input type="button" name="btnEdit" value="  CLONE  " onclick="javascript: edit_save('clone','20');" /></td>
		  </tr>
		</table>
	 {else}
		<table border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td><input type="submit" name="btnEdit" value="  SAVE  " />&nbsp;</td>
			<td>&nbsp;<input type="button" name="btnEdit" value="  CLONE  " onclick="javascript: edit_save('clone','20');" />&nbsp;</td>
			
			<td>&nbsp;{if $smarty.session.delete_record eq "1"}<input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete','20');" />
			{/if}&nbsp;
			</td>
			<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='vendor_page.php{if $smarty.request.mode eq 'search'}?mode=search{/if}';"/></td>
		  </tr>
		</table>
    {/if}
    </td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
    <td valign="top" align="left">&nbsp;</td>
  </tr>  
  {/foreach}
</table>
<br />


<br />

   

</form>

{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}