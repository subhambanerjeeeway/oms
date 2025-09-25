<?php /* Smarty version 2.6.18, created on 2016-06-07 13:54:12
         compiled from purchaseorder/delivery_receiver.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'purchaseorder/delivery_receiver.tpl', 351, false),)), $this); ?>
<script type="text/javascript" src="../ajax/ajax.js"></script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/common_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '

<script language="javascript">
function  receive()
{

if(document.getElementById("selPo").value==0)
	   {
	   		alert("Please select a PO number first.");
			document.getElementById("selPo").focus();
			return false;
	   }
	    if(document.getElementById("ship_comp").value==0)
	   {
	   		alert("Please select a ship company.");
			document.getElementById("ship_comp").focus();
			return false;
	   }
	    if(document.getElementById("txtTicketno").value==0 || document.getElementById("txtTicketno").value=="")
	   {
	   		
	   }
	    if(document.getElementById("txtCharge").value==0 || document.getElementById("txtCharge").value=="")
	   {
	   		
	   }else{
	   		if(!Number(document.getElementById("txtCharge").value))
			{
				alert("Please enter only numeric value");
				document.getElementById("txtCharge").focus();
				return false;
			}
	   }
	    if(document.getElementById("txtRecby").value==0 || document.getElementById("txtRecby").value=="")
	   {
	   		alert("Please enter received by name.");
			document.getElementById("txtRecby").focus();
			return false;
	   }
	    if(document.getElementById("delivery_date").value==0 || document.getElementById("delivery_date").value=="")
	   {
	   		alert("Date field must not be blank.");
			document.getElementById("delivery_date").focus();
			return false;
	   }
	   if(document.getElementById("material_check").value==0 )
	   {
	   		alert("Please select the material for which this delivery is received.");
			document.getElementById("material_check").focus();
			return false;
	   }
	  if(document.getElementById("receive_method").value=="p")
			{
			   for(num=1;num<=document.getElementById("txtNo").value;num++)
			   {
			   		
					
					
										if(document.getElementById("noBox"+num).value=="")
										{
											alert("Please enter number of boxes.");
											document.getElementById("noBox"+num).focus();
											return false;
											break;
										}else{
										if(validatePosInt("noBox"+num)==0 && document.getElementById("noBox"+num).value!=0)
										{
											alert("Please enter number of boxes or integer number.");
											document.getElementById("noBox"+num).focus();
											return false;
											break;
										}
										
									}
						    
					}
			}
		if(document.getElementById("receive_method").value=="b")
			{
				    if(document.getElementById("txtNoB").value=="")
										{
											alert("Please enter number of boxes.");
											document.getElementById("txtNoB").focus();
											return false;
											
										}else{
										if(validatePosInt("txtNoB")==0 && document.getElementById("txtNoB").value!=0)
										{
											alert("Please enter number of boxes or integer number.");
											document.getElementById("txtNoB").focus();
											return false;
											
										}
										}
	   }
	   
	   document.frmReceiver.mode.value="new_rece";
	   document.frmReceiver.submit();
	   
}
function number_box(str)
{
	
var no_box=document.frmReceiver.elements[\'txtNo\'].value;
  inn=\'<tr><td align="left" valign="top">No. of delivered boxes: &nbsp;<input type="text" name="txtNo" id="txtNo" onkeyup="javascript: number_box(this.value);" value="\'+no_box+\'" ></td></tr>\';
  if(document.getElementById("receive_method").value=="b") 
  {
  		  document.getElementById("noBox").value=document.getElementById("txtNoB").value-document.getElementById("damagedBox").value;
  		 // document.getElementById("damagedBox").value=document.getElementById("txtNo").value-document.getElementById("noBox").value;
  }else{
		  if(str <= 99 )
		  {
		  
		      net=str;
			  for(i=1;i<=str;i++)
			  {
			  	//k=String(mat_id)+String(div_number)+String(i);
				num=String(i);
				
				if(typeof(document.frmReceiver.elements[\'condition\'+num])!="undefined")
				{
					
					var box_good_value=(document.frmReceiver.elements[\'condition\'+num].value=="g"?"selected":"");
					var box_damaged_value=(document.frmReceiver.elements[\'condition\'+num].value=="d"?"selected":"");
					var txtNote_value_pallet=document.frmReceiver.elements[\'paletText\'+num].value;
					
					var txt_no_box=document.frmReceiver.elements[\'noBox\'+num].value;
					var txt_no_box_damaged=document.frmReceiver.elements[\'damagedBox\'+num].value;
					var image_value=document.frmReceiver.elements[\'Image\'+num].value;
					var image_src=document.frmReceiver.elements[\'Image\'+num].src;
					var txtNote_box=document.frmReceiver.elements[\'note\'+num].value;
					
					
					inn=inn+\'<tr><td>Pallet\'+i+\':<select name="condition\'+num+\'" id="condition\'+num+\'"><option value="g" \'+box_good_value+\'>Good</option><option value="d"\'+box_damaged_value+\'>Damaged</option></select>Note:<textarea name="paletText\'+num+\'" id="paletText\'+num+\'" cols="20" rows="2">\'+txtNote_value_pallet+\'</textarea></td></tr>\';
					inn=inn+\'<tr><td>no.of good boxes<input type="text" name="noBox\'+num+\'" id="noBox\'+num+\'" value="\'+txt_no_box+\'">no.of damaged<input type="text" name="damagedBox\'+num+\'" id="damagedBox\'+num+\'" value="\'+txt_no_box_damaged+\'">note<input type="text" name="note\'+num+\'" id="note\'+num+\'" value="\'+txtNote_box+\'">Image<input type="file" name="Image\'+num+\'" id="Image\'+num+\'" value="\'+image_value+\'" src="\'+image_src+\'" accept="image/jpeg"></td></tr>\';
				}else{
					inn=inn+\'<tr><td>Pallet\'+i+\':<select name="condition\'+num+\'" id="condition\'+num+\'"><option value="g">Good</option><option value="d">Damaged</option></select>Note:<textarea name="paletText\'+num+\'" id="paletText\'+num+\'" cols="20" rows="2"></textarea></td></tr>\';
					inn=inn+\'<tr><td>no.of good boxes<input type="text" name="noBox\'+num+\'" id="noBox\'+num+\'" value="">no.of damaged<input type="text" name="damagedBox\'+num+\'" id="damagedBox\'+num+\'" value="">note<input type="text" name="note\'+num+\'" id="note\'+num+\'" value="">Image<input type="file" name="Image\'+num+\'" id="Image\'+num+\'" value="" accept="image/jpeg"></td></tr>\';
		
				}
			
			}
			}
		   //alert(inn);
		  document.getElementById("dyanamic_info").innerHTML=inn;
	}
 }
</script>
'; ?>

 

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
		
		

		/*  FOR MATERIAL SECTION ***********************************/
		if(text==1) 
		{
			document.getElementById("material_names").innerHTML=content;
		}
		
	}	
}
function show_div(val)
{
	if(val=="p")
    {
		document.getElementById("receive_method").value="p";
        document.getElementById("Pallet_info").style.display="inline";
	    document.getElementById("box_info").style.display="none";
	}else{
		document.getElementById("receive_method").value="b";
	    document.getElementById("box_info").style.display="inline";
	    document.getElementById("Pallet_info").style.display="none";
	}
}
</script>

<script language="javascript">
function get_ship_via(po_id)
{
	
	<?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['po_result']):
?>
		
		if(po_id == <?php echo $this->_tpl_vars['po_result']['id']; ?>
)
		{
		
		<?php if (! $_REQUEST['material_id']): ?>	
		document.getElementById("ship_comp").value=<?php echo $this->_tpl_vars['po_result']['shipvia_id']; ?>
;
		document.getElementById("vendor_drop").value=<?php echo $this->_tpl_vars['po_result']['vmid']; ?>
;
		
		document.getElementById("txtSupplier_name").value=<?php echo $this->_tpl_vars['po_result']['vmid']; ?>
;
		
		//document.getElementById("all_info").style.display="inline";
		<?php endif; ?>
		sendRequest("../ajax/ajax_delivery_receiver.php","topic=set_material&po_id="+po_id,"POST");
		}
	<?php endforeach; endif; unset($_from); ?>
	
}
function calculate_damage(str,i)
{
	exact_val=document.getElementById("palletNo"+str).value;
	current_val=document.getElementById("noBox1"+str+i.toString()).value;
	
	if(isNaN(document.getElementById("noBox1"+str+i.toString()).value))
	{
		alert("please enter integer value.");
		document.getElementById("noBox1"+str+i.toString()).value="";
	}else{
	    if(parseInt(current_val)>parseInt(exact_val))
	    {
	    	
			document.getElementById("palletNo"+str).value=document.getElementById("noBox1"+str+i.toString()).value;
		}
		val=document.getElementById("palletNo"+str).value-document.getElementById("noBox1"+str+i.toString()).value;
		if(val>0)
			document.getElementById("damagedBox1"+str+i.toString()).value=val;
		else
		{
		    document.getElementById("damagedBox1"+str+i.toString()).value=0;
		 	
		 	
		 }
	}
}
function set_active_material()
{
  
   	document.getElementById("material_check").value=1;
  
   	
}
function set_po_material_id(id)
{
   	document.getElementById("po_material_id").value=id;	
}
function set_active_material_po()
{
   
     document.getElementById("material_check").value=0;
   	
}
</script>

<?php ob_start(); ?>
<form name="frmReceiver" id="frmReceiver" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="po_material_id" id="po_material_id" value="">
<input type="hidden" name="mode" value="">
<input type="hidden" name="mat_ids" id="mat_ids" value="" />
<input type="hidden" name="box_numbers" id="box_numbers" value="0" />
<input type="hidden" name="mat_id" id="mat_id" value="" />
<input type="hidden" name="po_id" id="po_id" value="<?php echo $this->_tpl_vars['po_id']; ?>
" />
<input type="hidden" name="receive_method" id="receive_method" value="p" >
<input type="hidden" name="material_check" id="material_check" value="0" >
<table width="50%" border="0" cellspacing="0" cellpadding="0" align="center" >
  <tr>
    <td height="34" colspan="4" align="center" class="txtBlackbold_normal" style="padding-bottom:3px"><?php echo $this->_tpl_vars['error']; ?>

    
    </td>
  </tr>
</table>

  <!-----   GENERAL INFOMATION SECTION ------->
	<table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
 	 <tr><td colspan="3" align="left" class="leftHeadSub" style="padding-left:3px;">General Info</td></tr>
 	 <tr>
    <td width="190" align="left" valign="middle"><div align="left">PO. No. </div></td>
    <td width="5" align="center" valign="middle">:</td>
    <td valign="top">
	<?php if ($this->_tpl_vars['action_mode'] == 'detail'): ?>
		<?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['results']):
?>
		<?php endforeach; endif; unset($_from); ?>
		<input type="hidden" name="selPo" id="selPo" value="<?php echo $this->_tpl_vars['results']['id']; ?>
" />
		<?php echo $this->_tpl_vars['results']['po_number']; ?>

		<script language="javascript">
			get_ship_via('<?php echo $this->_tpl_vars['results']['id']; ?>
');
		</script>
		
	<?php else: ?>
	  <select name="selPo" id="selPo" onChange='get_ship_via(this.value);set_active_material_po();'>
		<option value="">--Select--</option>
		<?php $_from = $this->_tpl_vars['results']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['results_po']):
?>
		   <option value="<?php echo $this->_tpl_vars['results_po']['id']; ?>
"><?php echo $this->_tpl_vars['results_po']['po_number']; ?>
 <?php echo $this->_tpl_vars['results_po']['vendor_name']; ?>
</option>
	    <?php endforeach; endif; unset($_from); ?>
	  </select>
	  <?php endif; ?>
	
	</td>
  </tr>
   <tr>
		<td align="left" valign="middle" style="padding-top:5px;"><div align="left">Supplier Name</div></td>
		<td align="center" valign="middle">:</td>
		<td style="padding-top:5px;">
		<?php if ($this->_tpl_vars['action_mode'] == 'detail'): ?>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'vendor_drop','class' => 'textarea_text','field' => 'vendor_name','var' => $this->_tpl_vars['vendor_list'],'extra' => 'disabled','index' => $this->_tpl_vars['results']['vmid'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		<?php else: ?>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'vendor_drop','class' => 'textarea_text','field' => 'vendor_name','var' => $this->_tpl_vars['vendor_list'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		<?php endif; ?>
		<input name="txtSupplier_name" id="txtSupplier_name" type="hidden" value=" <?php echo $this->_tpl_vars['results']['vmid']; ?>
" class="textarea_text" /></td>
  </tr>
   <tr>
		<td align="left" valign="middle" style="padding-top:5px;"><div align="left">Shipping Company</div></td>
		<td align="center" valign="middle">:</td>
		<td style="padding-top:5px;">
		<?php if ($this->_tpl_vars['action_mode'] == 'detail'): ?>
			<?php echo $this->_tpl_vars['results']['method']; ?>

			<input type="hidden" name="ship_comp" id="ship_comp" value="<?php echo $this->_tpl_vars['results']['shipvia_id']; ?>
" />
		<?php else: ?>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'ship_comp','class' => 'textarea_text','field' => 'method','var' => $this->_tpl_vars['ship_method'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		<?php endif; ?>
		</td>
  </tr>
   <tr>
		<td align="left" valign="middle" style="padding-top:5px;"><div align="left">Tracking No / Way Bill No</div></td>
		<td align="center" valign="middle">:</td>
		<td style="padding-top:5px;"><input name="txtTicketno" id="txtTicketno" type="text" value="" class="txtboxs" /></td>
  </tr>
    <tr>
		<td align="left" valign="middle" style="padding-top:5px;">Shipping/COD Charge</td>
		<td align="center" valign="middle">:</td><td style="padding-top:5px;"><input name="txtCharge" id="txtCharge" type="text" value="" /></td>
  </tr>
  <tr >
	<td align="left" valign="middle" style="padding-top:5px;">Delivery received By</td>
	<td align="center" valign="middle">:</td><td style="padding-top:5px;"><?php echo $this->_tpl_vars['received_by']; ?>
<input name="txtRecby" id="txtRecby" type="hidden" value="<?php echo $this->_tpl_vars['received_by']; ?>
" class="txtboxs" /></td>
  </tr>
  <tr>
	<td align="left" valign="middle" style="padding-top:5px;">Date</td>
	<td align="center" valign="middle" style="padding-top:5px;">:</td><td style="padding-top:5px;"><input name="delivery_date" id="delivery_date" onblur="ValidateForm_date('delivery_date');" type="text" value='<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, "%m-%d-%Y") : smarty_modifier_date_format($_tmp, "%m-%d-%Y")); ?>
' size="10" <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?> readonly=""<?php endif; ?> />
                    <a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onClick="showCalendar('delivery_date','img_to1');chek_radio_button();"<?php endif; ?>><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>
    </td>
  </tr>
  
</table>
<!---   END OF GENERAL INFOMATION SECTION  -->
<!--    MATERIAL NAME ---->
<br>
<div id="material_names"></div>
</br>
<!--    END OF MATERIAL NAME  -->
<!---  BOX AND PALLET INFORMATION SECTION  --->
<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
	<tr>
	 <td align="left" valign="top" class="leftHeadSub" style="padding-left:3px;">
	   Box/Pallet Information
	 </td>
	</tr>
	<tr>
	<td><u>Delivery Method:</u><input type="radio" id="radPal" name="radPal" onClick="javascript: show_div(this.value);" value="p" checked>By Pallet&nbsp;&nbsp;<input type="radio" id="radPal" name="radPal" value="b" onClick="javascript: show_div(this.value);">By Box
	</td></tr>
	
	
    <tr><td>
    <!--------------   PALLET INFOMATION  ---->
    <div id="Pallet_info">
	    <table width="100%" id="dyanamic_info">
	    <tr>
		<td align="left" valign="top">
	
	      No. of delivered boxes: &nbsp;<input type="text" name="txtNo" id="txtNo" onkeyup="javascript: number_box(this.value);" value="2" ></td>
    </tr>
		<tr><td>Pallet 1:<select name="condition1" id="condition1"><option value="g">Good</option><option value="d">Damaged</option></select>Note:<textarea name="paletText1" id="paletText1" cols="20" rows="2"></textarea>
		</td></tr>
		<tr><td>  
		No.of good boxes<input type="text" name="noBox1" id="noBox1" value="">No.of damaged<input type="text" name="damagedBox1" id="damagedBox1" value="">Note
	<input type="text" name="note1" id="note1" value="">Image<input type="file" name="Image1" id="Image1" value="" src="" accept="image/jpeg">
	   </td></tr>
	   <tr><td>Pallet 2:<select name="condition2" id="condition2"><option value="g">Good</option><option value="d">Damaged</option></select>Note:<textarea name="paletText2" id="paletText2" cols="20" rows="2"></textarea>
		</td></tr>
		<tr><td>  
		No.of good boxes<input type="text" name="noBox2" id="noBox2" value="">No.of damaged<input type="text" name="damagedBox2" id="damagedBox2" value="">Note
	<input type="text" name="note2" id="note2" value="">Image<input type="file" name="Image2" id="Image2" value="" src="" accept="image/jpeg">
	   </td></tr>
	   </table>
   </div>
   <!----   END OF PALLET INFORMATION  ---->
   <!----    BOX INFORMATION   --->
    <div id="box_info" style="display: none;">
	    <table width="100%">
		<tr>
		<td align="left" valign="top">
	
	      No. of delivered boxes: &nbsp;<input type="text" name="txtNoB" id="txtNoB" onkeyup="javascript: number_box(this.value);" value="2" ></td>
    </tr>
		
		<tr><td>  
		No.of good boxes<input type="text" name="noBox" id="noBox" value="2" readonly>No.of damaged<input type="text" name="damagedBox" id="damagedBox" value="0" onkeyup="javascript: number_box(this.value);" >Note
	<input type="text" name="note" id="note" value="">Image<input type="file" name="Image" id="Image" value="" src="" accept="image/jpeg">
	   </td></tr>
	   
	   </table>
   </div>
   
   <!----   END OF BOX INFORMATION  ---->
   </td></tr>   
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
</table>
<!--- END BOX AND PALLET INFORMATION SECTION  --->
<br />
<table width="98%" border="0" cellspacing="0" cellpadding="0" style="margin-left:10px;">
  <tr>
    <td align="left" valign="top"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
  </tr>
  <tr>
    <td height="40" align="left" valign="middle">
	    <table width="10%" border="0" cellspacing="0" cellpadding="0">
		    <tr>
		    <td width="43%" align="right">
		    	<input type="button" name="btnBack" value="BACK" onclick="javascript: location.href='delivery_receive_report.php?<?php echo $this->_tpl_vars['query_string']; ?>
'" />
		    </td>
		    <td width="57%" align="center" >
		    	<input  type="button" value="SAVE" style="width: 140px" onclick="javascript: receive();" />
		    </td>
		  </tr>
		</table>
    </td>
  </tr>
</table>

<br />

</form>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>