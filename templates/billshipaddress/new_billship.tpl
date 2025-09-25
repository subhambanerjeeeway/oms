{capture name=billshipaddress}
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
    $("#frmBillship").validate();
  });
  </script>
{/literal}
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
}*/
function view_all()
{
	window.location.href="bill_ship_address.php";
}
/*function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
document.getElementById(str).style.display="block";
}*/
function save_record(str)
{
   if(str==0)
   {
	   document.getElementById("mode").value="save";
	  // document.frmBillship.submit();
   }else{
       document.getElementById("mode").value="edit";
	  // document.frmBillship.submit();
   }
}
function delete_record()
{
        var where_to= confirm("Do you really want to delete??");
        if (where_to== true)
 		{
                document.getElementById("mode").value="delete";
	    		document.frmBillship.submit();
	    }
}
</script>
{/literal}


<form class="cmxform" name="frmBillship" id="frmBillship" action="#?{if $window_type eq 1}window_type=1{/if}" method="post">
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="id" id="id" value="{$id}">
{if $window_type eq 1}
	<input type="hidden" name="window_type" id="window_type" value="{$window_type}" />
{/if}

<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  <tr style="display:none;">
    <td width="98%" align="center" >{$title}</td>
    <td width="2%">&nbsp;</td>
  </tr>
  {if $window_type ne 1}
   <tr>
    <td width="98%" align="left" >
    <table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
          <tr>
            <td align="center" valign="middle">
              <div id="addBtn"><input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_billship();" />&nbsp;<input type="button" name="btnView" id="" value=" VIEW ALL " onClick="view_all();"></div>
            </td>
          </tr>
        </table>
        </td>
    <td width="2%">&nbsp;</td>
  </tr>
 {/if}
</table>
</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td align="center"  style="padding-top:15px" width="100%">
          <table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
		<!--<tr><td class="td_head" align="right">Company Name</td><td>:</td><td class="td_sub"  align="left">{include file="dropdown.tpl" name="company_id" id="company_id" class="" field="company_name"  var=$company_info index=$all_detail.company_info_id}</td></tr>-->
              <tr><td>&nbsp;</td></tr>
              <tr><td width="113" align="right">Contact Name</td>
              <td width="8">:</td>
              <td align="left" class="td_sub"><em>*</em><input type="text" name="txtName" id="txtName" value="{$all_detail.contact_name}" class="required"></td></tr>
              <tr><td align="right">Contact Phone</td><td>:</td><td align="left"><em>*</em><input type="text" name="txtPhone" id="txtPhone" value="{$all_detail.contact_phone}" class="required"></td></tr>
              <tr><td align="right">Company Name</td><td>:</td><td align="left"><em>*</em><input type="text" name="company_name" id="company_name" value="{$all_detail.company_name}" class="required"></td></tr>
			  <tr><td align="right">Address</td><td>:</td><td  align="left"><em>*</em><input type="text" name="txtAddr" id="txtAddr" value="{$all_detail.address}" class="required"></td></tr>
              <tr><td align="right">City </td><td>:</td><td align="left"><em>*</em><input type="text" name="txtCity" id="txtCity" value="{$all_detail.city}" class="required"></td></tr>
              <tr><td align="right">State </td><td>:</td><td align="left"><em>*</em><input type="text" name="txtState" id="txtState" value="{$all_detail.state}" class="required"></td></tr>
              <tr><td align="right">Zip </td><td>:</td><td align="left"><em>*</em><input type="text" name="txtZip" id="txtZip" value="{$all_detail.zip}" class="required"></td></tr>
			  <tr><td align="right">&nbsp; </td> 
              <td></td>
              <td align="left" valign="top">
              <table width="18%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td align="left" valign="top"><input type="button" name="btnBack" id="btnBack" value=" Back " onClick="javascript: location.href='bill_ship_address.php';"></td>
                <td align="left" valign="top"><input type="submit" name="btnSave" id="btnSave" value=" Save " onClick="javascript: save_record({$id});"></td>
                {if $window_type ne 1}<td  align="left">{if $id ne ""}<input type="button" name="btnDelete" value="Delete" onClick="javascript: delete_record();">{/if}</td>{/if}
              </tr>
            </table>

               
              </td>
              
              
              
              
              </tr>
			  <tr>
			    <td align="right">&nbsp;</td>
			    <td></td>
			    <td align="left" valign="top">&nbsp;</td>
		    </tr>
          </table>
        </td>
      </tr>
  </table>

</form>
 
  {/capture}
{include file="dialog.tpl" content=$smarty.capture.billshipaddress  title=$dialog_title}

