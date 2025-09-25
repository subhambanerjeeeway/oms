<?php /* Smarty version 2.6.18, created on 2016-06-06 15:12:54
         compiled from purchaseorder/new_po.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "purchaseorder/new_po_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>


<?php echo '
<script language="javascript">

function add_value()
{
  document.getElementById("imgEdit").value=document.getElementById("vendor_idval").value;
}
function pop_up(str)
{
if(str=="")
  alert("Please select a vendor first");
 else
  window.open (\'../vendor/vendor_detail.php?id=\'+str+\'&window_type=1\',\'mywindow\',\'menubar=1,resizable=1,width=1024,height=700,scrollbars=1\');
 return false;
}
function pop_bill_to()
{
if(document.getElementById("bill_to_id").value==0)
  alert("Please select a name first");
 else
 {
   window.open (\'../billshipaddress/new_billship.php?id=\'+document.getElementById("bill_to_id").value+\'&window_type=1\',\'mywindow\',\'menubar=1,resizable=1,width=1024,height=700,scrollbars=1\');
  }
 return false;
}
function pop_ship_to()
{
if(document.getElementById("ship_to_id").value==0)
  alert("Please select a name first");
 else
 {
   window.open (\'../billshipaddress/new_billship.php?id=\'+document.getElementById("ship_to_id").value+\'&window_type=1\',\'mywindow\',\'menubar=1,resizable=1,width=1024,height=700,scrollbars=1\');
  }
 return false;
}
function get_past_name()
{
	document.getElementById("original_ven_id").value=document.getElementById("vendor_idval").value
}

function get_active_text_box(val){
	
		if(val == "4")
		{
			
				 document.getElementById("otherShip").readOnly = false;
				 document.getElementById("otherShip").value="Others";
				 document.getElementById("option_ship").value="1";
				 
		
		}else{
				 
				 document.getElementById("otherShip").value="";
				 document.getElementById("otherShip").readOnly = true;
				 document.getElementById("option_ship").value="0";
		}
	
}
</script>
<style type="text/css">
  #tabbody2 table tr td select{width:400px;}
  .textbox_class_white_background{width:80px!important;}
  #unit1{width:80px!important;}
</style>
'; ?>


<div style="width:100%;"><?php ob_start(); ?></div>



<form action="" method="post" name="frmnewpo" id="frmnewpo">
<input type="hidden"  name="mode" id="mode" value="<?php if ($this->_tpl_vars['po_array']): ?>edit<?php else: ?>add<?php endif; ?>"/>
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="ven_mat_id" id="ven_mat_id" value="" />
<input type="hidden" name="material_id" id="material_id" value="" />
<input type="hidden" name="conf_chk" id="conf_chk" value="0" />
<input type="hidden" name="max_qty_chk" id="max_qty_chk" value="0" />
<input type="hidden" name="err_no" id="err_no" value="" />
<input type="hidden" name="prints" id="prints" value="">
<input type="hidden" name="email" id="email" value="">
<?php if ($this->_tpl_vars['po_array']): ?><input type="hidden"  name="po_id" id="po_id" value="<?php echo $this->_tpl_vars['po_array']['id']; ?>
" /><?php endif; ?>
<table width="100%" border="0" cellspacing="0" cellpadding="3" align="center">
<tr>
                  <td colspan="3" class="leftHeadSub" align="left">Current Purchase Order Status: <?php if ($this->_tpl_vars['po_array']['status']): ?> <?php echo $this->_tpl_vars['po_array']['status']; ?>
<?php else: ?>You Are Creating New PO<?php endif; ?></td>
 </tr>
<!-- <?php if ($this->_tpl_vars['err_case']): ?>
 <tr>
                  <td colspan="3" class="style1" align="center"><?php echo $this->_tpl_vars['err_case']; ?>
</td>
 </tr>
 <?php endif; ?>
  <?php if ($this->_tpl_vars['err']): ?>
 <tr>
                  <td colspan="3" class="style1" align="center"><?php echo $this->_tpl_vars['err']; ?>
</td>
 </tr>
 <?php endif; ?>-->
  <tr>
    <td align="left" valign="top">
      <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tbody>
          <tr>
            <td style="font-size:12px; font-weight:bold; padding:5px 0 5px 0;">
	       <fieldset>
		<legend>General Info</legend>
              <table  width="98%" border="0" cellspacing="0" cellpadding="3" style="margin:0px 0 0 -3px;">
                <tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
                <tr>
                  <td width="134"><strong>Purchase Order No</strong></td>
                  <td width="6">:</td>
                  <td colspan="4"><input type="text"  class="txtboxs" name="po_number" id="po_number" <?php if ($this->_tpl_vars['po_array']): ?>readonly<?php endif; ?> value="<?php echo $this->_tpl_vars['po_number']; ?>
" /></td>
                </tr>
				
                <tr>
                  <td><strong>PO. Date</strong> </td>
                  <td width="6">:</td>
                  <td width="200"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
                    <input type="hidden" name="po_date" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>"} /></td>
				  <td width="146" align="right"><strong>PO Send date</strong></td>
				  <td width="13">:</td>
				  <td width="407"><?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>PO has not been sent yet.<?php else: ?><?php if ($this->_tpl_vars['po_array']['po_status_id'] == '5' || $this->_tpl_vars['po_array']['po_status_id'] == '6'): ?>This PO is <?php echo $this->_tpl_vars['po_array']['status']; ?>
<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['po_send_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?></td>
                </tr>
                <tr>
                  <td></td>
                  <td width="6"></td>
                  <td width=""></td>
				  <td align="left" colspan="2"><?php if ($this->_tpl_vars['po_array']['po_status_id'] == '8'): ?><a href="new_po.php?po_id=<?php echo $this->_tpl_vars['po_array']['id']; ?>
&mode=change">This PO Pricing information has been changed by vendor. Please click to check that.</a><?php endif; ?></td>
				  
                </tr>
                <tr>
                  <td valign="top"><strong>Vendor</strong></td>
                  <td valign="top">:</td>
                  <td colspan="4">
				  		
					
						<input type="hidden" name="original_ven_name" id="original_ven_name" value="<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>
<?php else: ?><?php echo $this->_tpl_vars['fixed_vendor_name']['vendor_name']; ?>
<?php endif; ?>" />
						<input type="hidden" name="original_ven_id" id="original_ven_id" value="<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_id']; ?>
<?php else: ?><?php echo $this->_tpl_vars['fixed_vendor_name']['id']; ?>
<?php endif; ?>" />
						<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>
<?php else: ?><?php echo $this->_tpl_vars['fixed_vendor_name']['vendor_name']; ?>
<?php endif; ?>
					
					<input type="hidden"  id='vendor_idval'  name='vendor_idval' value="<?php echo $this->_tpl_vars['fixed_vendor_name']['id']; ?>
" />
					<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onclick="javascript: window.open ('../vendor/add_vendor.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"<?php endif; ?> title="Click here to add new vendor"> [+]</a>
[<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/btn_admin_edit.gif" style="cursor: pointer;" title="Click to edit the current vendor." name="imgEdit" id="imgEdit" value="" width="19" height="15" border="0" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onclick="javascript: return pop_up(document.getElementById('vendor_idval').value);"<?php endif; ?> />]

</td>
                </tr>
                <tr>
                  <td><strong>Bill To</strong> </td>
                  <td>:</td>
                  <td colspan="3" align="left">
				  	<?php if ($this->_tpl_vars['po_array']): ?>
						<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'bill_to_id','id' => 'bill_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => $this->_tpl_vars['po_array']['bill_to_id'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						<?php else: ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'bill_to_id','id' => 'bill_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => $this->_tpl_vars['po_array']['bill_to_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						<?php endif; ?>
					<?php else: ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'bill_to_id','id' => 'bill_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => '1')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php endif; ?><!--<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"<?php endif; ?> title="Click here to add new address"> [+]</a>-->[<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/btn_admin_edit.gif" alt="Click to edit the current" width="19" title="Click to edit the current" height="15" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onclick="javascript: pop_bill_to()"<?php endif; ?> />]</td>
                </tr>
                <tr>
                  <td><strong>Ship To</strong> </td>
                  <td>:</td>
                  <td colspan="3" align="left">	
				  	<?php if ($this->_tpl_vars['po_array']): ?>
						<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'ship_to_id','id' => 'ship_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => $this->_tpl_vars['po_array']['ship_to_id'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						<?php else: ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'ship_to_id','id' => 'ship_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => $this->_tpl_vars['po_array']['ship_to_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						<?php endif; ?>
					<?php else: ?>
				  		<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'ship_to_id','id' => 'ship_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => '4')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				  	<?php endif; ?> <!--<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"<?php endif; ?> title="Click here to add new address"> [+]</a>-->[<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/btn_admin_edit.gif" alt="Click to edit the current" title="Click to edit the current" width="19" height="15" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onclick="javascript: pop_ship_to()"<?php endif; ?> />]</td>
                </tr>
              </table>
	       </fieldset>
             </td>
          </tr>
		   <tr>
  <td align="left" style="font-size:12px; font-weight:bold; padding:10px 0 0 0;">
     <fieldset>
		<legend>Shipping Info</legend>
        <table width="98%" border="0" cellspacing="0" cellpadding="3" align="center">
    <tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
	<tr>
            <td width="12%" valign="top" class="dg_header1"></td>
            <td width="1%" class="dg_header1"></td>
            <td class="dg_header1" colspan="3" align="left">
			
            		<input type="hidden"  name="otherUPS" id="otherUPS" value="0" />
			</td>
          </tr>
          <tr>
            <td width="12%" valign="top" class="dg_header1"><strong>Ship Via</strong> </td>
            <td width="1%" class="dg_header1">:</td>
            <td class="dg_header1" colspan="3" align="left">
			<?php if ($this->_tpl_vars['po_array']): ?>
				<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'shipvia_id','id' => 'shipvia_id','class' => "",'field' => 'method','var' => $this->_tpl_vars['ship_via'],'index' => $this->_tpl_vars['po_array']['shipvia_id'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php else: ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'shipvia_id','id' => 'shipvia_id','class' => "",'field' => 'method','var' => $this->_tpl_vars['ship_via'],'index' => $this->_tpl_vars['po_array']['shipvia_id'],'extra' => "onChange='get_active_text_box(this.value)'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php endif; ?>
			<?php else: ?>
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'shipvia_id','id' => 'shipvia_id','class' => "",'field' => 'method','var' => $this->_tpl_vars['ship_via'],'extra' => "onChange='get_active_text_box(this.value)'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
			<?php endif; ?>
            <input type="hidden" name="option_ship" id="option_ship" value="0" />
 			<input type="text"  name="otherShip" id="otherShip" value="<?php echo $this->_tpl_vars['po_array']['otherShip']; ?>
" <?php if ($this->_tpl_vars['po_array']['otherShip_option'] == '1'): ?>  <?php else: ?>readonly<?php endif; ?> class="textarea_text"/>  <strong>account #</strong><input type="test" name="shipacc" id="shipacc" value="<?php echo $this->_tpl_vars['po_array']['shipAcc']; ?>
" class="textarea_text" <?php if ($this->_tpl_vars['po_array']['po_status_id'] >= '2'): ?>readonly="true"<?php endif; ?> />
			</td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>FOB</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1"><div id="fob">
			<?php if ($this->_tpl_vars['po_array']): ?>
				<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'],'index' => $this->_tpl_vars['po_array']['fob_id'],'extra' => 'disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php else: ?>
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'],'index' => $this->_tpl_vars['po_array']['fob_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				<?php endif; ?>
			<?php else: ?>
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'],'index' => $this->_tpl_vars['fixed_vendor_name']['fob'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
			<?php endif; ?>
			
			</div></td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>Ship Date</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1">
			<input name="shipASAP" id="shipASAP" type="radio" value="YES"  <?php if ($this->_tpl_vars['po_array'] && $this->_tpl_vars['po_array']['shipASAP'] == 'YES'): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?> disabled="disabled"<?php endif; ?> />
              ASAP    
			  <input name="shipASAP" type="radio" id="shipDATE" value="NO"   <?php if ($this->_tpl_vars['po_array'] && $this->_tpl_vars['po_array']['shipASAP'] == 'NO'): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '1'): ?> disabled="disabled"<?php endif; ?>/>Date: 
			  <input name="ship_by_date" id="ship_by_date"  <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onClick="chek_radio_button();" onblur="ValidateForm_date('ship_by_date');timeDifference('ship_by_date');"<?php else: ?> readonly<?php endif; ?> type="text"  size="10" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['ship_by_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>" />
			  <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>
			<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>onClick="showCalendar('ship_by_date','img_to1');chek_radio_button();"<?php endif; ?>><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" onmouseover="showCalendar('ship_by_date','img_to1');"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>
                    (mm-dd-yyyy)
                    <?php endif; ?>
                    </td>
          </tr>
          <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2' && $this->_tpl_vars['po_array']['expected_shiping_date']): ?>
          <tr>
            <td valign="top" class="dg_header1"><strong>Expected Delivery Date:</strong></td>
            <td class="dg_header1"><?php echo $this->_tpl_vars['po_array']['expected_shiping_date']; ?>
</td>
            <td class="dg_header1"></td>
          </tr>
          <?php endif; ?>
        </table>
     </fieldset>
  </td>
  </tr>
  
          <tr>
            <td width="100%"  style="font-size:12px; font-weight:bold;">
	     <fieldset>
		<legend>Material Info</legend>
				<div id="tabbody2">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                	<tr>
                    	<tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
                    </tr>
                    <tr>
                    	<td align="left" valign="">
                          <table width="98%" id="tab2">
				<tr>
                  <td  align="left" class="head" width="15%"><strong>Material Name</strong></td>
		  <td  align="left" class="head" width="15%" nowrap="true"><strong>Material Id</strong></td>
		<td  align="left" class="head" width="15%"><strong>Desc</strong></td>
                  <td  align="left" class="head"  width="15%"><strong>Vendor Designation</strong></td>
                  <td  align="left" class="head" width="15%"><strong>Quantity</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Cost basis</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Unit</strong></td>
				   <td></td>
                  <td  class="head" width="15%"><strong>Price</strong></td>
                  <td  class="head" width="15%"><strong>Extension</strong></td>
				 <td  align="center" class="head" colspan="2"><strong><?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>Action<?php endif; ?></strong></td>
                </tr>
				
				
				
					
		<tr onclick="checkRow();" >
			<td align="left" width="15%">
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_po.tpl", 'smarty_include_vars' => array('name' => 'material1','class' => "",'field' => 'material_name','var' => "",'extra' => "default='0'  onchange='getExtension();'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			<td align="left" width="15%"> <span id="show_material_id1"></span> </td>
			<td align="left" width="15%">
			<textarea  class="" name="mat_des1" id="mat_des1" readonly="" /></textarea>
			</td>
			<td align="left" width="15%">
			<textarea name="itemno1" id="itemno1" readonly=""></textarea>
			</td>
			<td  align="left" width="15%"><input name="qty1" type="text"  id="qty1" value="" AUTOCOMPLETE=OFF  onkeyup="getExtension()" size="8" /></td>
			<td  align="left" width="15%"><input name="unit_amount1" type="text"  id="unit_amount1" value="" size="5" readonly  /></td>
			<td  align="left" width="15%">
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'unit1','id' => 'unit1','class' => "",'field' => 'name','var' => $this->_tpl_vars['unittypes'],'extra' => ' disabled')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
			</td>
			<td align="left">
			<input type="hidden" name="unit_edit1" id="unit_edit1" value="<?php echo $this->_tpl_vars['i']['cost_basis_id']; ?>
" />
			</td>
			<td align="left" width="15%">$<input name="price1" type="text" size="6" id="price1" value=""  readonly=""/></td>
			<td  align="left" width="15%">$<input name="extension1" size="10" type="text" id="extension1" value="" readonly=""  /></td>

			<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(0);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,0)" title="Delete This Row" /></td>
		</tr>
					<input type="hidden" name="txtRowEdit" id="txtRowEdit" value="0" />
					
				
              </table>
                        </td>
                    </tr>
                    <tr>
                    	<td align="left" valign="top">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td width="82%">&nbsp;</td>
                            <td width="3%" align="right"><strong>Total</strong></td>
                            <td width="1%"></td>
                            <td width="14%" style="padding-left:8px;">$<input type="text" name="txtTotalExt" id="txtTotalExt" value="0" size="20" readonly="" /></td>
                          </tr>
                        </table>

                        </td>
                    </tr>
                    <tr>
                    	<td>&nbsp;</td>
                    </tr>
                </table>
				
			  </div>
	     </fieldset>
               </td>
          </tr>
        </tbody>
      </table>
	 <script type="text/javascript">
						
						var on_load_state=1;
						
						getMaterials();
						
					</script>
               
      
	  <table width="98%" style="margin:10px 0 0 10px;">
	        <tr>
		<td>
         <?php if ($this->_tpl_vars['po_array']['po_status_id']): ?>
				
				<?php else: ?>
					<span style="color:#f00;">Please save the PO before sending to vendor</span><br />
				<?php endif; ?>
		<span class="leftHeadSub" style="padding-left:2px;">Current Purchase Order Status: <?php if ($this->_tpl_vars['po_array']['status']): ?> <?php echo $this->_tpl_vars['po_array']['status']; ?>
<?php else: ?>You Are Creating New PO<?php endif; ?></span></td>
		</tr>
	  	<tr>
			<td>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				
			</td>
		</tr>
	  </table>
	  
      	  </td>
  </tr>
 
  <tr>
  <td align="left"><table border="0" cellspacing="0" cellpadding="5">
    <tr>
	 <td><input type="button" name="btnBack" value="Back"onclick="javascript: location.href='purchase_order.php?<?php echo $this->_tpl_vars['query_string']; ?>
';" class="buttons" /></td>
	<?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>
     	 <td><input type="button" name="save" value="Save" onClick="SubmitTheForm();" class="buttons"  /></td>
	 <?php endif; ?>
	
	  <?php if ($_REQUEST['po_id']): ?>
	  		<?php if ($this->_tpl_vars['po_array']['po_status_id'] == '5' || $this->_tpl_vars['po_array']['po_status_id'] == '6'): ?>
			
			<?php else: ?>
			    <?php if ($this->_tpl_vars['po_array']['po_status_id'] != '7' && $this->_tpl_vars['po_array']['po_status_id'] != '9'): ?>
				  <td><input type="button" name="cancel" value="Cancel PO" onClick="submitcancel();" class="buttons"   <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?>/></td>
				 <?php endif; ?>
			<?php endif; ?>
				  <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>
				  		  <td><input type="button" name="preview" <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?> value="Preview" class="buttons"  onClick="see_preview();" /></td>
						  <td><input type="button" name="send" <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?> value="Send" class="buttons"  onClick="submitsend();" /></td>
						
						  <td><?php if ($this->_tpl_vars['vendor_email'] != ""): ?>
							
							
							
							<?php endif; ?></td>
			<?php endif; ?>
      <?php endif; ?>
    </tr>
  </table>
    </td>
  </tr>
</table>
 </form>

<script language="javascript">
//getMaterials();
</script>
<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

 <script language="javascript">beginrefresh();</script>