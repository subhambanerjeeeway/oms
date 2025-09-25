<?php /* Smarty version 2.6.18, created on 2016-06-14 13:36:08
         compiled from shipments/adjustment_reason_detail.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
		<script language="javascript">
		function validateEdit()
			{
				
				if(document.getElementById("editreason").value.search(/\\S/)==-1 )
				{
					alert("Please enter a reason ");
					document.getElementById("editreason").value =""
					document.getElementById("editreason").focus();
					return false;
				}
								
				return true;
			}
		</script>
'; ?>


<form name="frmstockAdjSearch" id="frmstockAdjSearch" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>
?action=edit" onSubmit="return validateEdit();">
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
		   			<input type="text" name="editid" id="editid" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" value="<?php echo $this->_tpl_vars['editid']; ?>
" readonly>
					
		   		</td>
		     	</tr>
		     	<tr>
		    		<td align="left">Reason&nbsp;:</td>
		    		<td>
					
					<input name="editreason" id="editreason" type="text" value="<?php echo $this->_tpl_vars['editreason']; ?>
" class="txtboxs" autocomplete="off" />
				</td>
		  	</tr>
		  	<tr>
		    		<td align="left">Status&nbsp;:</td>
		    		<td>
					<select name="editstatus" id="editstatus">
					<option <?php if ($this->_tpl_vars['editstatus'] == 'Y'): ?>selected<?php endif; ?> value="Y"> Active </option>
					<option <?php if ($this->_tpl_vars['editstatus'] == 'N'): ?>selected<?php endif; ?> value="N"> Inctive </option>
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
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>