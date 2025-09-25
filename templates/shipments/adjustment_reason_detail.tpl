{include file="js/specified_dropdownseach.js"}
{literal}
		<script language="javascript">
		function validateEdit()
			{
				
				if(document.getElementById("editreason").value.search(/\S/)==-1 )
				{
					alert("Please enter a reason ");
					document.getElementById("editreason").value =""
					document.getElementById("editreason").focus();
					return false;
				}
								
				return true;
			}
		</script>
{/literal}

<form name="frmstockAdjSearch" id="frmstockAdjSearch" method="post" action="{$smarty.server.PHP_SELF}?action=edit" onSubmit="return validateEdit();">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left">&nbsp;</td>
          </tr>
          <tr>
           	<td width="21%" style="padding-left:7px;" align="left"><strong>Edit Adjustment Reason</strong></td>
            	<td width="28%"></td>
            	<td colspan="3" class="home_links" align="right" style="padding-right:15px;"></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="4">
			<tr>
		    		<td align="left">Reason Id&nbsp;:</td>
		   		<td>
		   			<input type="text" name="editid" id="editid" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" value="{$editid}" readonly>
					
		   		</td>
		     	</tr>
		     	<tr>
		    		<td align="left">Reason&nbsp;:</td>
		    		<td>
					
					<input name="editreason" id="editreason" type="text" value="{$editreason}" class="txtboxs" autocomplete="off" />
				</td>
		  	</tr>
		  	<tr>
		    		<td align="left">Status&nbsp;:</td>
		    		<td>
					<select name="editstatus" id="editstatus">
					<option {if $editstatus eq "Y"}selected{/if} value="Y"> Active </option>
					<option {if $editstatus eq "N"}selected{/if} value="N"> Inctive </option>
					</select>
				</td>
		  	</tr>
		  	<tr>
	 	 		<td colspan="3">&nbsp;</td>
	 	 		
		   	</tr>
		  	
	 	 	<tr>
	 	 		<td>&nbsp;</td>
	 	 		<td style="padding-top:3px"><input type="submit" name="submit" value="  Edit  " />&nbsp;&nbsp;<input type="button" name="Back" value="  Cancel  " onclick="javascript:history.back(-1);" /></td>
		    		<td style="padding-top:3px"></td>
		    		
		   	</tr>
                </table>
            	</td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
</table>
</form> 
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
