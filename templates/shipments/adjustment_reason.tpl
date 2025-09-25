{include file="js/specified_dropdownseach.js"}
{literal}
	<script language="javascript">
		function GetXmlHttpObject()
		{
			var xmlHttp=null;
			try
			{
				// Firefox, Opera 8.0+, Safari
				xmlHttp=new XMLHttpRequest();
			}
			catch (e)
			{
				// Internet Explorer
				try
				{
					xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch (e)
				{
					xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
				}
			}
			return xmlHttp;
		}
		function getReasonDetails()
		{
			var editid = document.getElementById("editid").value;
			
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="adjustment_reason.php?action=ajax&editid="+editid;
			xmlHttp.onreadystatechange=changeReasonDetails	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
	
		function changeReasonDetails() 
		{ 
			
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				var responseTextArray=responseText.split("^#^");
				if(responseTextArray[3] != undefined)
				document.getElementById("editreason").value = responseTextArray[2];
				else
				document.getElementById("editreason").value = "";
				
				if(responseTextArray[3] != undefined)
				document.getElementById("editstatus").value = responseTextArray[3].trim();
				
			}
		}
				
		function validateStockAdd()
		{
			if(document.getElementById("reason").value.search(/\S/)==-1)
			{
				alert("Please enter a reason");
				document.getElementById("reason").focus();
				return false;
			}
			if(document.getElementById("status").value.search(/\S/)==-1)
			{
				alert("Please enter a status");
				document.getElementById("status").focus();
				return false;
			}
			
			return true;
		}
		
		function validateEdit()
		{
			if(document.getElementById("editid").value.search(/\S/)==-1)
			{
				alert("Please enter a reason id");
				document.getElementById("editid").focus();
				return false;
			}
			if(document.getElementById("editreason").value.search(/\S/)==-1 || document.getElementById("editreason").value == "" || document.getElementById("editreason").value == "undefined" )
			{
				alert("Please enter a correct reason id");
				document.getElementById("editid").value =""
				document.getElementById("editreason").value =""
				document.getElementById("editstatus").value =""
				document.getElementById("editid").focus();
				return false;
			}
			if(document.getElementById("editstatus").value.search(/\S/)==-1 || document.getElementById("editstatus").value == "" || document.getElementById("editstatus").value == "undefined")
			{
				alert("Please enter a correct reason id");
				document.getElementById("editid").value =""
				document.getElementById("editreason").value =""
				document.getElementById("editstatus").value =""
				document.getElementById("editid").focus();
				return false;
			}
			
			return true;
		}
	</script>
{/literal}
{capture name=content}


<!--TABLE FOR SEARCH ACTIVATION-->
<table width="100%">
	<tr>
		<td width="30%"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	  	<tr>
	    		<td align="center" valign="middle" width="33%">
				<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='adjustment_reason.php?action=list';" />
			</td>
	    
	    		<td align="center" valign="middle">
	    			<input class="buttons" type="button" value="  Add  " onclick="javascript: document.getElementById('add').style.display='inline';hide_div('edit');" />
	   		</td>
	    		<td align="center" valign="middle" width="33%"></td>
		</tr>
		</table></td>
		<td width="70%"><a href="{$smarty.server.REQUEST_URI}&print=print&mode=search&mat_code={$smarty.request.mat_code}&dev_log={$smarty.request.dev_log}" target="_blank"></a></td>
	</tr>
</table>
<!--END TABLE FOR SEARCH ACTIVATION-->

<form name="frmstockAdjSearch" id="frmstockAdjSearch" method="post" action="{$smarty.server.PHP_SELF}?action=edit" onSubmit="return validateEdit();">
<!--  SEARCH DIV  -->
<div id="edit" style="display:none;">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left">&nbsp;</td>
          </tr>
          <tr>
           	<td width="21%" style="padding-left:7px;" align="left"><strong>Edit Adjustment Reason</strong></td>
            	<td width="28%"></td>
            	<td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('edit');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="4">
			<tr>
		    		<td align="left">Reason Id&nbsp;:</td>
		   		<td>
		   			<input type="text" name="editid" id="editid" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" onkeyup="getReasonDetails();" value="" >
					
		   		</td>
		     	</tr>
		     	<tr>
		    		<td align="left">Reason&nbsp;:</td>
		    		<td>
					
					<input name="editreason" id="editreason" type="text" value="" class="txtboxs" autocomplete="off" />
				</td>
		  	</tr>
		  	<tr>
		    		<td align="left">Status&nbsp;:</td>
		    		<td>
					<select name="editstatus" id="editstatus">
					<option value="Y"> Active </option>
					<option value="N"> Inctive </option>
					</select>
				</td>
		  	</tr>
		  	
	 	 	<tr>
		    		<td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="submit" value="Edit" />&nbsp;</td>
		   	</tr>
                </table>
            	</td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
</div>
<!-- END OF SEARCH DIV -->
</form>
<form name="frmstockAdjAdd" id="frmstockAdjAdd" method="post" action="{$smarty.server.PHP_SELF}?action=add" onSubmit="return validateStockAdd();">
<!--  ADD DIV  -->
<div id="add" style="display:none;">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left">&nbsp;</td>
          </tr>
          <tr>
           	<td width="21%" align="left"><strong>Adjustment Reason</strong></td>
            	<td width="28%"></td>
            	<td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('add');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="2">
			<tr>
		    		<td align="left" nowrap>Reason&nbsp;:</td>
		   		<td><input name="reason" id = "reason" type="text" value="" class="txtboxs" autocomplete="off" /></td>
		     	</tr>
		     	<tr>
				<td align="left" nowrap>Status&nbsp;:</td>
				<td><select name="status" id = "status" >
					<option value="Y"> Active </option>
					<option value="N"> Inctive </option>
				</select></td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
	 	 	<tr>
		    		<td colspan="2" align="left" style="padding-top:3px;padding-left:80px"><input type="submit" name="submit" value="  Add  " />&nbsp;</td>
		   	</tr>
                </table>
            	</td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
</div>
</form>
<!-- END OF ADD DIV -->

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 	<tr>
     		<td colspan="4">&nbsp;</td>
  	</tr>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="4">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" width="8%"><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=reason_id{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Reason Id</a></td>
		<td class="textbox_text_delimited" width="40%"><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=reason{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Reason</a></td>
		<td class="textbox_text_delimited" width="5%"> Status </td>
		<td class="textbox_text_delimited" width="47%"> Delete </td>
  	</tr>
	  {foreach from=$stockAdjlist item=list}
  	<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
  		<td valign="top" align="center"><a href="?action=editdetail&id={$list.reason_id}" title="edit">{$list.reason_id}</a></td>
  		<td valign="top"><a href="?action=editdetail&id={$list.reason_id}" title="edit">{$list.reason}</a></td>
  		<td valign="top">{if $list.is_active eq "Y"} Active {else} Inactive {/if}</td>
  		<td valign="top"><a href="?action=del&id={$list.reason_id}" onclick="return confirm('Do you want to delete this reason ?')" title="Delete this reason?"> X </a></td>
  	</tr>
	  {foreachelse}
   	<tr>
		<td colspan="4">No Record Listed</td>
   	</tr>
  	  {/foreach}
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="4">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div>
     		</td>
  	</tr>
</table>

{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
