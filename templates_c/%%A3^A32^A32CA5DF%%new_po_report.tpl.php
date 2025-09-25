<?php /* Smarty version 2.6.18, created on 2016-06-08 08:34:23
         compiled from purchaseorder/new_po_report.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'number_format', 'purchaseorder/new_po_report.tpl', 254, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_time_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script language="javascript">
function active_price_box()
{
  is_present=0;
  is_valid=0;
  if(document.getElementById("changePrice_need").checked==true)
  {
	for(ino=1;ino<=document.getElementById("total_row").value;ino++)
		{
		
		if(document.getElementById("newPrice"+ino).value=="" || document.getElementById("newPrice"+ino).value==0)
		{
			
		
		}else{
			
			is_present=1;
		}
		}
		if(document.getElementById("venNewName").value=="" || document.getElementById("venNewName").value==0)
			{
				alert("Please enter your name.");
				is_valid=1;
				return false;
			}
			if(document.getElementById("venDesig").value=="" || document.getElementById("venDesig").value==0)
			{
				alert("Please enter your designation.");
				is_valid=1;
				return false;
			}
			if(document.getElementById("venESD").value=="" || document.getElementById("venESD").value==0)
			{
				alert("Please enter Expected Shipping Date.");
				is_valid=1;
				return false;
			}
  }
  if(is_present==0)
  {
  	is_valid=0;
   if(document.getElementById("venNewName").value=="" || document.getElementById("venNewName").value==0)
			{
				alert("Please enter your name.");
				is_valid=1;
				return false;
			}
			if(document.getElementById("venDesig").value=="" || document.getElementById("venDesig").value==0)
			{
				alert("Please enter your designation.");
				is_valid=1;
				return false;
			}
			if(document.getElementById("venESD").value=="" || document.getElementById("venESD").value==0)
			{
				alert("Please enter Expected Shipping Date.");
				is_valid=1;
				return false;
			}
  
  
  	var where_to=confirm("Thank you for acknowledging this PO. We appreciate your services.");
  	if(where_to== true && is_valid==0)
 	{
		document.getElementById("mode").value="accept-price";
  		document.frmEditPrice.submit();
	
	}
  }
   
  if(is_present==1 && is_valid==0)
  {
   
    var where_to=confirm("Do you wish to update the prices?");
  	if(where_to== true)
 	{
	  	document.getElementById("mode").value="edit-price";
	  	document.frmEditPrice.submit();
	 }
  }
}
function set_new_price(row_no,new_price)
{
	if(isNaN(new_price))
	{
		alert("please enter integer number");
		document.getElementById("newPrice"+row_no).value="";
		return false;
	}else{
		if(new_price !="" && new_price !=0)
		{
			val=0;
			current_price=(document.getElementById("qtyOrdered"+row_no).value*new_price)/document.getElementById("qtyPer"+row_no).value;
			document.getElementById("tdid"+row_no).innerHTML="$"+current_price.toFixed(2);
			document.getElementById("newExt"+row_no).value=current_price.toFixed(2);
			
			for(ino=1;ino<=document.getElementById("total_row").value;ino++)
			{
			 var id=(document.getElementById("tdid"+ino).innerHTML).split('$');
			 var id1=id[1].split(',');
			 
			 var id2=id1[0]+id1[1];
			 //alert(id2);
			 val=val+parseFloat(id2);
			 //alert(val);
			}
			
			document.getElementById("newtotal").value=val.toFixed(2);
			document.getElementById("total_pp").innerHTML="$"+(val.toFixed(2));
		}
	}
}

</script>
<?php echo '
<style type="text/css">
<!--
.Stil1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.Stil2 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style1 {font-family: Verdana, Arial, Helvetica, sans-serif; font-weight: bold; }
-->

</style>
'; ?>

<?php ob_start(); ?>
<form name="frmEditPrice" action="" method="POST">
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="po_id" id="po_id" value="<?php echo $this->_tpl_vars['po_array']['id']; ?>
">
<table width="100%" align="center" border="0" cellspacing="0" cellpadding="10">
  <tr valign="top"> 
    <td width=53% align="left" class="Stil1"><h3 class="Stil2">Purchase Order</h3>
      PHONE 515/276-1586 &nbsp;FAX 515/276-6613&nbsp;EMAIL purchase@weeksandleo.com</td>
    <td width="47%" align="right" class="Stil1"><img src="http://oms.weeksandleo.com/templates/images/admin_xlogo.gif" border="0"></td>
  </tr>
 
</table>

<table border=0 cellspacing=1 cellpadding=5 width=100%>
<tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999">
        <table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="50%" bgcolor="#CCCCCC"><b class="Stil1">To</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
            <?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>
<br />
            <?php echo $this->_tpl_vars['po_array']['vmaddr']; ?>
<br />
            <?php echo $this->_tpl_vars['po_array']['vmcity']; ?>
, <?php echo $this->_tpl_vars['po_array']['vmstate']; ?>
 <?php echo $this->_tpl_vars['po_array']['vmzip']; ?>

            </td> 
            </tr>
        </table></td>
<td bgcolor="#999999">
	<!--<table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="100%" bgcolor="#CCCCCC"><b class="Stil1">This email has been sent to:-</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
	    <?php if ($this->_tpl_vars['po_array']['vendor_email']): ?>
            	<?php echo $this->_tpl_vars['po_array']['vendor_email']; ?>
<br />
	    <?php endif; ?>
	    <?php if ($this->_tpl_vars['po_array']['alternate_contact_email']): ?>
            	<?php echo $this->_tpl_vars['po_array']['alternate_contact_email']; ?>
<br />
	    <?php endif; ?>
	    <?php if ($this->_tpl_vars['po_array']['rep_contact_email']): ?>
            	<?php echo $this->_tpl_vars['po_array']['rep_contact_email']; ?>

	    <?php endif; ?>
            </td> 
            </tr>
        </table>-->


</td>
      </tr>
    </table></td>
  </tr>
  <tr valign=top>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="50%" bgcolor="#CCCCCC"><b class="Stil1">BILL TO </b></td>
            <td width="50%" bgcolor="#CCCCCC"><b class="Stil1">SHIP TO </b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF">
            Weeks &amp; Leo <br />
				<?php echo $this->_tpl_vars['po_array']['billto_address']; ?>
<br />
				<?php echo $this->_tpl_vars['po_array']['billcity']; ?>
, <?php echo $this->_tpl_vars['po_array']['billstate']; ?>
 <?php echo $this->_tpl_vars['po_array']['billzip']; ?>
<br />
				
				
				</td>
            <td bgcolor="#FFFFFF">Weeks &amp; Leo <br>
<?php echo $this->_tpl_vars['po_array']['shipto_address']; ?>
<br /><?php echo $this->_tpl_vars['po_array']['shipcity']; ?>
, <?php echo $this->_tpl_vars['po_array']['shipstate']; ?>
 <?php echo $this->_tpl_vars['po_array']['shipzip']; ?>
<br />
				</td></tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
  
  <tr class="sectiontableheader">
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr align=left class="Stil1">
            <th width="10%" bgcolor="#CCCCCC">PO#</th>
            <th width="20%" bgcolor="#CCCCCC">DATE</th>
            <th width="30%" bgcolor="#CCCCCC">SHIP VIA</th>
            <th width="20%" bgcolor="#CCCCCC">FOB</th>
            <th width="20%" bgcolor="#CCCCCC">SHIP DATE</th>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['po_array']['po_number']; ?>
</td>
            <td bgcolor="#FFFFFF"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['order_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
            <td bgcolor="#FFFFFF"><?php if ($this->_tpl_vars['po_array']['ship_method'] != 'Others'): ?><?php echo $this->_tpl_vars['po_array']['ship_method']; ?>
-><?php endif; ?><?php if ($this->_tpl_vars['po_array']['otherShip_option'] == '1'): ?><?php echo $this->_tpl_vars['po_array']['otherShip']; ?>
-><?php endif; ?> Acc# <?php echo $this->_tpl_vars['po_array']['shipAcc']; ?>
</td>
            <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['po_array']['fob_name']; ?>
</td>
            <td bgcolor="#FFFFFF"><?php if ($this->_tpl_vars['po_array']['shipASAP'] == 'YES'): ?>ASAP<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['ship_by_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?></td>
          </tr>
        </table>
      </td>
      </tr>
      <tr><td style="cursor:text;"></td></tr>
    </table></td>
  </tr>
  <tr class="sectiontableheader">
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr align=left class="Stil1">
            <th width="10%" bgcolor="#CCCCCC">QUANTITY</th>
            <th width="30%" bgcolor="#CCCCCC">MATERIAL</th>
            <th width="15%" bgcolor="#CCCCCC">SUPPLIER ITEM NO </th>
            <th width="10%" bgcolor="#CCCCCC">W&L PRICE</th>
            <th width="10%" bgcolor="#CCCCCC"><?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>
 PRICE</th>
            <th width="10%" bgcolor="#CCCCCC">BASIS</th>
            <th width="10%" bgcolor="#CCCCCC">EXTENSION</th>
            <th></th>
          </tr>
	 
     <?php $this->assign('max_basis_val', 0); ?>
     <?php $this->assign('total', 0); ?>
     <?php $this->assign('material_row', 0); ?>
	<?php $_from = $this->_tpl_vars['po_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i']):
?>
    <?php $this->assign('material_row', $this->_tpl_vars['material_row']+1); ?>
		<tr class="Stil1">
		  
		  <td bgcolor="#FFFFFF"><?php echo ((is_array($_tmp=$this->_tpl_vars['i']['qty_ordered'])) ? $this->_run_mod_handler('number_format', true, $_tmp, ",") : number_format($_tmp, ",")); ?>

		  <input name="qtyOrdered<?php echo $this->_tpl_vars['material_row']; ?>
" id="qtyOrdered<?php echo $this->_tpl_vars['material_row']; ?>
" type="hidden" value="<?php echo $this->_tpl_vars['i']['qty_ordered']; ?>
">
		  <input name="pmid<?php echo $this->_tpl_vars['material_row']; ?>
" id="pmid<?php echo $this->_tpl_vars['material_row']; ?>
" type="hidden" value="<?php echo $this->_tpl_vars['i']['pmid']; ?>
">
		  </td>
		  <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['i']['material_name']; ?>
<br><?php echo $this->_tpl_vars['i']['mat_desc']; ?>

		  
		  <input type="hidden" name="mat_po_name<?php echo $this->_tpl_vars['material_row']; ?>
" value="<?php echo $this->_tpl_vars['i']['material_name']; ?>
">
		  
		  </td>
	     <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['i']['item_no']; ?>
</td>
		  <td bgcolor="#FFFFFF">$<?php echo $this->_tpl_vars['i']['price']; ?>
</td>
		  <td bgcolor="#FFFFFF">$<input type="text" name="newPrice<?php echo $this->_tpl_vars['material_row']; ?>
" id="newPrice<?php echo $this->_tpl_vars['material_row']; ?>
" value="<?php echo $this->_tpl_vars['i']['price']; ?>
" size="6" onkeyup="javascript: set_new_price(<?php echo $this->_tpl_vars['material_row']; ?>
,this.value);"></td>
          <td bgcolor="#FFFFFF">per <?php echo $this->_tpl_vars['i']['unit_amount']; ?>

           <input name="qtyPer<?php echo $this->_tpl_vars['material_row']; ?>
" id="qtyPer<?php echo $this->_tpl_vars['material_row']; ?>
" type="hidden" value="<?php echo $this->_tpl_vars['i']['unit_amount']; ?>
">
          <?php $_from = $this->_tpl_vars['unittypes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['price_basis']):
?>
          	<?php if ($this->_tpl_vars['price_basis']['id'] == $this->_tpl_vars['i']['cost_basis_id']): ?>
             <?php echo $this->_tpl_vars['price_basis']['name']; ?>

              
            <?php endif; ?>
          <?php endforeach; endif; unset($_from); ?>
         
         
          </td>
		  <td bgcolor="#FFFFFF" id="tdid<?php echo $this->_tpl_vars['material_row']; ?>
">$<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['extension'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
</td>
		  <td bgcolor="#FFFFFF"><input type="hidden" name="newExt<?php echo $this->_tpl_vars['material_row']; ?>
" id="newExt<?php echo $this->_tpl_vars['material_row']; ?>
" value="<?php echo $this->_tpl_vars['i']['extension']; ?>
" readonly></td>
		</tr>
			<?php $this->assign('total', $this->_tpl_vars['total']+$this->_tpl_vars['i']['extension']); ?>
	<?php endforeach; endif; unset($_from); ?>
	      
    <tr class="Stil1">
            <td bgcolor="#FFFFFF"><input name="total_row" id="total_row" type="hidden" value="<?php echo $this->_tpl_vars['material_row']; ?>
"> </td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF"><strong>TOTAL</strong></td>
            <td bgcolor="#FFFFFF" id="total_pp">$<?php echo ((is_array($_tmp=$this->_tpl_vars['total'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
</td>
    </tr>
	
	</table>
	<input type="hidden" name="newtotal" id="newtotal" value="" readonly>
	</td>
      </tr>
    </table></td>
  </tr>
   <tr class="sectiontableheader">
    <td>&nbsp;</td>
  </tr>
  <tr class="sectiontableheader">
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td bgcolor="#999999"></td>
      </tr>
    </table></td>
  </tr>
  <tr class="sectiontableheader">
    <td>&nbsp;</td>
  </tr>
  
 
  <tr class="sectiontableheader">
    <td>
  
  </td></tr>
  
  
</table>
<fieldset><legend>Confirmation</legend>
<table width="100%">
	<tr>
	<td align="left">I hereby acknowledge receipt of this purchase order: <strong>Name:</strong> <input type="text" name="venNewName" id="venNewName" value="">&nbsp;<strong>Designation:</strong> <input type="text" name="venDesig" id="venDesig" value=""></td>
	</tr>
	<tr>
	<td align="left">Expected Shipping date: <input type="text" name="venESD" id="venESD" value=""><a href="#" onClick="showCalendar('venESD','img_to1');"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" onmouseover="showCalendar('venESD','img_to1');"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>(mm-dd-yyyy)</td>
	</tr>
	<tr>
	<td align="left"><input type="radio" name="changePrice" id="changePrice" value="P"> Price OK.<br>

	<input type="radio" name="changePrice" id="changePrice_need" value="PC">Price needs change (please update price above).


	</td>
	</tr>
	
	<tr>
	<td align="center"><input type="button" name="change" value="Send" onclick="javascript: active_price_box();">
	</td>
	</tr>
</table>
</fieldset>


</form>
<?php $this->_smarty_vars['capture']['mail_prev'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['mail_prev'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>




