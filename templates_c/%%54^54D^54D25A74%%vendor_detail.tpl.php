<?php /* Smarty version 2.6.18, created on 2016-06-07 15:07:24
         compiled from vendor/vendor_detail.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/phone_number_validation.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/email_validation_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/tooltip_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>



<?php echo '
<script type="text/javascript" src="../ajax/ajax.js"></script>

<script language="javascript">


function onReadyState() 
{
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{
		var xmlDoc = req.responseText;
		//alert(xmlDoc);
		var pos=xmlDoc.indexOf(\'^\');
		var len=xmlDoc.length;
		var content=xmlDoc.substring(0,pos);
		//alert(content);
		
		var text=xmlDoc.substring(pos+1,len);
		//alert(text);
		var pos2=text.indexOf(\'^\');
		var n2=text.substring(0,pos2);
		//alert(n2);
		var topic=text.substring(pos2+1,text.length);
		
		//alert(topic);
		var num=parseInt(topic);
		var pos3=topic.indexOf(\'^\');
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
'; ?>

<?php ob_start(); ?>
<form id="frmVendor" name="frmVendor" action="vendor_detail.php?<?php if ($this->_tpl_vars['window_type'] == 1): ?>window_type=1<?php endif; ?>" method="post">
<input type="hidden" name="mode" value="editSave" />
<input type="hidden" name="vendorId" id="vendorId" value="<?php echo $this->_tpl_vars['vendorId']; ?>
" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['vendorId']; ?>
" />
<input type="hidden" name="row_per_page" value="<?php echo $this->_tpl_vars['row_per_page']; ?>
" />
<input type="hidden" name="page" value="<?php echo $this->_tpl_vars['page']; ?>
" />
<input type="hidden" name="is_saved" id="is_saved" value="0">
<?php if ($this->_tpl_vars['window_type'] == 1): ?>
	<input type="hidden" name="window_type" id="window_type" value="<?php echo $this->_tpl_vars['window_type']; ?>
" />
<?php endif; ?>

<table width="98%" border="0" cellspacing="0" cellpadding="3" class="bodLogin" style="margin-left:10px;">
<tr><td colspan="3">&nbsp;</td></tr>
<tr>
    <td width="190" valign="top"><span class="style1">*</span> Mandatory fields</td>
  </tr>
<?php $_from = $this->_tpl_vars['result']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['results']):
?>
  <tr>
    <td width="190" valign="top"><div align="left">Vendor Name<span class="style1">*</span> </div></td>
    <td width="5" align="center" valign="top">:</td>
    <td valign="top"><input name="vname" id="vname" type="text" value="<?php echo $this->_tpl_vars['results']['vendor_name']; ?>
" size="43" class="required" /></td>
  </tr>
   <tr>
  <td colspan="3">
  <table width="100%">
     <tr><td colspan="2" align="center"></td><td align="center"><b>Name</b></td><td align="center"><b>Email</b></td><td><b>Send PO via email</b></td><td><b>Send PO confirmation link</b></td></tr>
  <tr>
    <td valign="top"><div align="left">Key Contact<span class="style1">*</span> </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="kname" id="kname" type="text"  value="<?php echo $this->_tpl_vars['results']['Key_contact_name']; ?>
" class="required" size="30" /></td>
    <td valign="top">
    	<input name="email" id="email" type="text"  class="" size="25" value="<?php echo $this->_tpl_vars['results']['email']; ?>
" />
    </td>
    <td>
    	<input type="checkbox" name="keyemail" id="keyemail" value="key" onclick="javascript: check_email('email','keyemail');" <?php if ($this->_tpl_vars['key'] == 'key'): ?> checked<?php endif; ?>>
    </td>
    <td>
    	<input type="radio" name="confEmail" id="confEmail" value="key" <?php if ($this->_tpl_vars['conf_email'] == 'key'): ?> checked<?php endif; ?>>
    </td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Alternate Contact</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="aname" id="aname" type="text"  value="<?php echo $this->_tpl_vars['results']['Alternate_contact_name']; ?>
" class="" size="30"  /></td>
    <td valign="top">
    	<input name="altEmail" id="altEmail" type="text" class="" size="25" value="<?php echo $this->_tpl_vars['results']['alternate_contact_email']; ?>
" />
    </td>
    <td>
    	<input type="checkbox" name="altemail" id="altemail" value="alt" onclick="javascript: check_email('altEmail','altemail');" <?php if ($this->_tpl_vars['alt'] == 'alt'): ?> checked<?php endif; ?>>
    </td>
    <td>
    	<input type="radio" name="confEmail" id="confEmail" value="alt" <?php if ($this->_tpl_vars['conf_email'] == 'alt'): ?> checked<?php endif; ?>>
    </td>
  </tr>
 
  <tr>
    <td align="left" valign="top"><div align="left">Rep Contact</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="rname" id="rname" type="text"  class="" value="<?php echo $this->_tpl_vars['results']['rep_contact_name']; ?>
" size="30" /></td>
     <td valign="top">
    	<input name="repEmail" id="repEmail" type="text" class="" size="25" value="<?php echo $this->_tpl_vars['results']['rep_contact_email']; ?>
" />
    </td><td>
    	<input type="checkbox" name="repemail" id="repemail"  value="rep" onclick="javascript: check_email('repEmail','repemail');" <?php if ($this->_tpl_vars['rep'] == 'rep'): ?> checked<?php endif; ?>></td><td>
    	<input type="radio" name="confEmail" id="confEmail" value="rep" <?php if ($this->_tpl_vars['conf_email'] == 'rep'): ?> checked<?php endif; ?> >
    </td>
  </tr>
  </table>
  </td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Address<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="vaddr" id="vaddr" type="text"  value="<?php echo $this->_tpl_vars['results']['address']; ?>
" size="43" class="required"  /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">City<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="vcity" id="vcity"  value="<?php echo $this->_tpl_vars['results']['city']; ?>
" size="43" class="required" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">State<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="vstate" id="vstate"  value="<?php echo $this->_tpl_vars['results']['state']; ?>
" size="43" class="required" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Country<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top">
    
    <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_country.tpl", 'smarty_include_vars' => array('name' => 'vcountry','id' => 'vcountry','index' => $this->_tpl_vars['results']['country'],'extra' => "class='required'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
    </td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Zip<span class="style1">*</span></div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="vzip" id="vzip"  value="<?php echo $this->_tpl_vars['results']['zip']; ?>
" size="43" class="required" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Phone1</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="phone1" id="phone1"  value="<?php echo $this->_tpl_vars['results']['phone1']; ?>
" class="txtboxs" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Phone2</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="phone2" id="phone2"  value="<?php echo $this->_tpl_vars['results']['phone2']; ?>
" class="txtboxs" /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Fax</div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input type="text" name="fax" id="fax"  value="<?php echo $this->_tpl_vars['results']['fax']; ?>
" class="txtboxs" /></td>
  </tr>
  
 
  <tr>
    <td valign="top"><div align="left">Web Site </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input name="web-site" id="web-site" type="text" value="<?php echo $this->_tpl_vars['results']['web']; ?>
" class="txtboxs"  /></td>
  </tr>
  <tr>
    <td valign="top"><div align="left">Vendor Since </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top"><input  class="txtboxs" type="text" name="txtDate" id="18" onblur="ValidateForm_date('18');"  value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['results']['Supplier_since'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>" /><a href="#" onClick="showCalendar('18','button1')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a>(mm-dd-yyyy)</td>
  </tr>
<tr>
  <td align="left" valign="top"><div align="left">FOB</div></td>
  <td valign="top"><div align="center">:</div></td>
  <td valign="top">
 
				<?php if ($this->_tpl_vars['results']['fob']): ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'],'index' => $this->_tpl_vars['results']['fob'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php else: ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php endif; ?>
			
				
			
 </td>
 </tr>
  <tr>
    <td valign="top"><div align="left">Vendor Type </div></td>
    <td valign="top"><div align="center">:</div></td>
    <td valign="top">
	<select name="19" id="19" >
	<?php if ($this->_tpl_vars['results']['vndor_type'] == 'M'): ?>
	<option value="M" selected="selected">Manufacturer</option>
	<option value="S" >Supplier</option>
	<?php else: ?>
	<option value="S" selected="selected">Supplier</option>
	<option value="M">Manufacturer</option>
	<?php endif; ?>
	</select>
	</td>
  </tr>
  <tr>
    <td valign="middle"><div align="left">Other Details </div></td>
    <td valign="middle"><div align="center">:</div></td>
    <td valign="middle"><textarea name="20" id="20" cols="30" rows="3"  class="txtboxs" ><?php echo $this->_tpl_vars['results']['Other_details']; ?>
</textarea></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
    <td valign="middle" align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
    <td valign="top" align="left">
      <?php if ($this->_tpl_vars['window_type'] == 1): ?>
	 	<table border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<!--<td><input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: txt_active('20');" /></td>-->
			<td><input type="submit" name="btnEdit" value="  SAVE  " /></td>
			<td><input type="button" name="btnEdit" value="  CLONE  " onclick="javascript: edit_save('clone','20');" /></td>
		  </tr>
		</table>
	 <?php else: ?>
		<table border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td><input type="submit" name="btnEdit" value="  SAVE  " />&nbsp;</td>
			<td>&nbsp;<input type="button" name="btnEdit" value="  CLONE  " onclick="javascript: edit_save('clone','20');" />&nbsp;</td>
			
			<td>&nbsp;<?php if ($_SESSION['delete_record'] == '1'): ?><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete','20');" />
			<?php endif; ?>&nbsp;
			</td>
			<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='vendor_page.php<?php if ($_REQUEST['mode'] == 'search'): ?>?mode=search<?php endif; ?>';"/></td>
		  </tr>
		</table>
    <?php endif; ?>
    </td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
    <td valign="top" align="left">&nbsp;</td>
  </tr>  
  <?php endforeach; endif; unset($_from); ?>
</table>
<br />


<br />

   

</form>

<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>