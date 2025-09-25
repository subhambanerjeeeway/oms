<?php /* Smarty version 2.6.18, created on 2025-09-19 08:07:02
         compiled from purchaseorder/po_edit.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'number_format', 'purchaseorder/po_edit.tpl', 436, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/tooltip_js.tpl", 'smarty_include_vars' => array()));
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
function set_shipping_cost()
{
	document.getElementById("mode").value="addShipping";
	document.frmnewpo.submit();
	
}
// function for complete PO through ajax
function set_po_complete12(po_id)
{
     document.getElementById("displaybox-ajax").style.display="block";
     sendRequest("../ajax/material_receive.php","topic=complete_po&po_id="+po_id,"POST");
}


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
		
		var text=xmlDoc.substring(pos+1,len);
		var pos2=text.indexOf(\'^\');
		var n2=text.substring(0,pos2);
		var topic=text.substring(pos2+1,text.length);
		
		var num=parseInt(topic);
		var pos3=topic.indexOf(\'^\');
		var n3=topic.substring(0,pos3);
		
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		
		if(text==5) 
		{
		      document.getElementById("displaybox-ajax").style.display="none";
			  if(content==0)
			  {
			    alert("One or more material for this purchase order has not been received or partially received. So you can not complete this purchase order now. ");
			  }
			  if(content>0)
			  {
			    alert("PO has successfully completed.");
			    window.location.reload();
			    //document.getElementById("po_id").value=content;
				//document.getElementById("mode").value="confirmed_po";
				//document.frmbasicinfo.submit();
			  }
		}
		
	}
}


</script>

<style type="text/css">
  #tabbody2 table tr td select{width:400px;}
  .textbox_class_white_background{width:80px!important;}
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
<table width="99%" border="0" cellspacing="0" cellpadding="3" align="center">
<tr>
	<td colspan="3" class="leftHeadSub" align="left">Current Purchase Order Status: <?php if ($this->_tpl_vars['po_array']['status']): ?> <?php echo $this->_tpl_vars['po_array']['status']; ?>
<?php else: ?>You Are Creating New PO<?php endif; ?> &nbsp;&nbsp;&nbsp;<a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&mode_print=Y" target="_BLANK">  <font color="red">Print</font> </a></td>
		
 </tr>
<?php if ($this->_tpl_vars['email_opt2'] != '1'): ?>
 <tr>
                  <td colspan="3" align="left"><span style="color: red;">There is no email-id corresponding to this vendor or no email-id has been assigned to get email with confirmation link.</span></td>
 </tr>
<?php endif; ?>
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
                  <td><strong>PO. Date</strong></td>
                  <td width="6">:</td>
                  <td width="439"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
                    <input type="hidden" name="po_date" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>"} /></td>
				  <td width="407" align="left"><strong>PO Send date</strong> : <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>PO has not been sent yet.<?php else: ?><?php if ($this->_tpl_vars['po_array']['po_status_id'] == '5' || $this->_tpl_vars['po_array']['po_status_id'] == '6'): ?>This PO is <?php echo $this->_tpl_vars['po_array']['status']; ?>
<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['po_send_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?></td>
				  <td width="146"></td>
				   <td width="30"></td>
	        </tr>
                <tr>
                  <td></td>
                  <td width="6"></td>
                  <td width=""></td>
				  <td align="left" colspan="2"><?php if ($this->_tpl_vars['po_array']['po_status_id'] == '8'): ?><a href="po_edit.php?po_id=<?php echo $this->_tpl_vars['po_array']['id']; ?>
&mode=change">This PO Pricing information has been changed by vendor. Please click to check that.</a><?php endif; ?></td>
				  
                </tr>
                <tr>
                  <td valign="top"><strong>Vendor</strong></td>
                  <td valign="top">:</td>
                  <td colspan="4">
				  		
					
						<input type="hidden" name="original_ven_name" id="original_ven_name" value="<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>
<?php else: ?>0<?php endif; ?>" />
						<input type="hidden" name="original_ven_id" id="original_ven_id" value="<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_id']; ?>
<?php else: ?>0<?php endif; ?>" />
					
					<div id=txtArea >
						<input type="text"  class="txtboxs" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtbox" id="vendor" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?> onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_supplier');"<?php endif; ?> value="<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>
<?php else: ?><?php echo $_GET['vendor']; ?>
<?php endif; ?>"  readonly><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="<?php if ($this->_tpl_vars['po_array']): ?><?php echo $this->_tpl_vars['po_array']['vendor_id']; ?>
<?php endif; ?>" />
					</div>
					<div id="search_vendor" style="display:none;" class="tile" ></div>
					<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onclick="javascript: window.open ('../vendor/add_vendor.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"<?php endif; ?> title="Click here to add new vendor"> [+]</a>
[<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/btn_admin_edit.gif" style="cursor: pointer;" title="Click to edit the current vendor." name="imgEdit" id="imgEdit" value="" width="19" height="15" border="0" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onclick="javascript: return pop_up(document.getElementById('vendor_idval').value);"<?php endif; ?> />]

</td>
                </tr>
                <tr>
                  <td><strong>Bill To</strong></td>
                  <td>:</td>
                  <td colspan="1" align="left">
				  	<?php if ($this->_tpl_vars['po_array']): ?>
						<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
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
					<?php endif; ?><!--<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"<?php endif; ?> title="Click here to add new address"> [+]</a>-->[<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/btn_admin_edit.gif" alt="Click to edit the current" width="19" title="Click to edit the current" height="15" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onclick="javascript: pop_bill_to()"<?php endif; ?> />]</td>
					<td><?php if ($this->_tpl_vars['po_array']['po_status_id'] == 8 || $this->_tpl_vars['po_array']['po_status_id'] == 9): ?><input type="button" name="btnComplete" value="Click here to complete PO" onClick="javascript: set_po_complete12('<?php echo $this->_tpl_vars['po_array']['id']; ?>
');"><?php endif; ?></td>
                </tr>
                <tr>
                  <td><strong>Ship To</strong></td>
                  <td>:</td>
                  <td colspan="3" align="left">	
				  	<?php if ($this->_tpl_vars['po_array']): ?>
						<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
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
				  	<?php endif; ?> <!--<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onclick="javascript: window.open ('../billshipaddress/new_billship.php?window_type=1',
'mywindow','menubar=1,resizable=1,width=1024,height=700,scrollbars=1');"<?php endif; ?> title="Click here to add new address"> [+]</a>-->[<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/btn_admin_edit.gif" alt="Click to edit the current" title="Click to edit the current" width="19" height="15" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onclick="javascript: pop_ship_to()"<?php endif; ?> />]</td>
                </tr>
              </table>
	      </fieldset>
             </td>
          </tr>
		   <tr>
  <td align="left" style="font-size:12px;font-weight:bold;" width="100%">
  
    <table  width="100%">
     <tr><td width="50%">  
        <fieldset style="height:120px;">
	<legend>Shipping Info</legend>
        <table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" >
    <tr><td colspan="3" align="left" class="leftHeadSub" style="padding-left:3px;"></td></tr>
	<tr>
            <td width="12%" valign="top" class="dg_header1"> </td>
            <td width="1%" class="dg_header1"></td>
            <td class="dg_header1" colspan="3" align="left">
			
            		<input type="hidden"  name="otherUPS" id="otherUPS" value="<?php echo $this->_tpl_vars['po_array']['UPS_Freight']; ?>
" />
			</td>
          </tr>
          <tr>
            <td width="12%" valign="top" class="dg_header1"><strong>Ship Via</strong></td>
            <td width="1%" class="dg_header1">:</td>
            <td class="dg_header1" colspan="3" align="left">
			<?php if ($this->_tpl_vars['po_array']): ?>
				<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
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
" <?php if ($this->_tpl_vars['po_array']['otherShip_option'] == '1'): ?>  <?php else: ?>readonly<?php endif; ?> class="textarea_text"/> <strong>account#</strong><input type="test" name="shipacc" id="shipacc" value="<?php echo $this->_tpl_vars['po_array']['shipAcc']; ?>
" class="textarea_text" <?php if ($this->_tpl_vars['po_array']['po_status_id'] >= '2'): ?>readonly="true"<?php endif; ?> size="20" />
			</td>
          </tr>
          <tr>
            <td valign="top" class="dg_header1"><strong>FOB</strong></td>
            <td class="dg_header1">:</td>
            <td class="dg_header1"><div id="fob">
			<?php if ($this->_tpl_vars['po_array']): ?>
				<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'])));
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
			<input name="shipASAP" id="shipASAP" type="radio" value="YES"  <?php if ($this->_tpl_vars['po_array'] && $this->_tpl_vars['po_array']['shipASAP'] == 'YES'): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?> disabled="disabled"<?php endif; ?> />
              ASAP    
			  <input name="shipASAP" type="radio" id="shipDATE" value="NO"   <?php if ($this->_tpl_vars['po_array'] && $this->_tpl_vars['po_array']['shipASAP'] == 'NO'): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?> disabled="disabled"<?php endif; ?>/>Date: 
			  <input name="ship_by_date" id="ship_by_date"  <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onClick="chek_radio_button();" onblur="ValidateForm_date('ship_by_date');timeDifference('ship_by_date');"<?php else: ?> readonly<?php endif; ?> type="text"  size="10" value="<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['ship_by_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>" />
			  <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>
			<a href="#" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>onClick="showCalendar('ship_by_date','img_to1');chek_radio_button();"<?php endif; ?>><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" onmouseover="showCalendar('ship_by_date','img_to1');"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a>
                    (mm-dd-yyyy)
                    <?php endif; ?>
                    </td>
          </tr>
          <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2' && $this->_tpl_vars['po_array']['expected_shiping_date']): ?>
          <tr>
            <td valign="top" class="dg_header1"><strong>Expected Delivery Date</strong>:</td>
            <td class="dg_header1"></td>
            <td class="dg_header1"><?php echo $this->_tpl_vars['po_array']['expected_shiping_date']; ?>
</td>
          </tr>
          <?php endif; ?>
        </table>
	</fieldset>
       </td>
       
       <td width="50%" valign="top"><?php if ($this->_tpl_vars['po_array']['po_status_id'] >= '2'): ?>
       <fieldset style="height:120px;">
	<legend>Shipping cost of this PO</legend>
       <table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;">
    <tr><td align="left" class="leftHeadSub" style="padding-left:3px;" colspan="3"></td></tr>
      <?php if ($this->_tpl_vars['ship_present'] == '1'): ?>
          <tr>
            <td><strong>Calculated shipping cost(Delivery)</strong></td>
            <td>:</td>
            <td>$<input type="text" name="txtShipCost1" value="<?php echo $this->_tpl_vars['total_cost']; ?>
" readonly></td>
          </tr>
          <tr>
            <td><strong>Vendor invoice</strong></td>
            <td>:</td>
            <td>$<input type="text" name="txtShipCost2" value="<?php echo $this->_tpl_vars['po_array']['invoice_shipping_cost']; ?>
"></td>
          </tr>
          <tr>
            <td valign="top" align="center" colspan="3"><input type="button" name="btnShipping" value="  Go  " onclick="javascript: set_shipping_cost();"></td>
            
            </td>
          </tr>
	  <tr><td>&nbsp;</td></tr>
	   <tr><td>&nbsp;</td></tr>
	    <tr><td>&nbsp;</td></tr>
        <?php endif; ?>  
        <?php if ($this->_tpl_vars['ship_present'] == '0'): ?>
        <tr>
            <td colspan="3" align="center">The delivery of this PO has not been received yet.</td>
            
          </tr>
	 <tr><td>&nbsp;</td></tr>
	   <tr><td>&nbsp;</td></tr>
	    <tr><td>&nbsp;</td></tr>
	     <tr><td>&nbsp;</td></tr>
	      <tr><td>&nbsp;</td></tr>
        <?php endif; ?>
        </table>
       </fieldset>
       </td>
       
      </tr>
     </table>
     <?php endif; ?>
  </td>
  </tr>
  
          <tr>
            <td width="100%"  style="font-size:12px; font-weight:bold; padding:10px 0 0 0;">
            <fieldset>
	    <legend>Material Info</legend>
				<div id="tabbody2">
                <table width="98%" style="margin:5px 0 0 -4px;" cellpadding="0" cellspacing="0" border="0">
                	
                    <tr>
                    	<td align="left" valign="">
                          <table width="98%" id="tab2">
				<tr>
                  <td  align="left" class="head" width="15%"><strong>Material Name</strong></td>
		  <td  align="left" class="head" width="15%" nowrap="true"><strong>Material Id&nbsp;&nbsp;</strong></td>
		  <td  align="left" class="head" width="15%"><strong>Desc</strong></td>
                  <td  align="left" class="head"  width="15%"><strong>Vendor Designation</strong></td>
                  <td  align="left" class="head" width="15%"><strong>Quantity</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Cost basis</strong></td>
				  <td  align="left" class="head" width="15%"><strong>Unit</strong></td>
				   <td></td>
                  <td  class="head" width="15%"><strong>Price</strong></td>
                  <td  class="head" width="15%"><strong>Extension</strong></td>
				 <td  align="center" class="head" colspan="2"><strong><?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?>Action<?php endif; ?></strong></td>
                </tr>
				
				
				<?php if ($this->_tpl_vars['po_materials']): ?>
					<?php $this->assign('matindex', 1); ?>
					<?php $_from = $this->_tpl_vars['po_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i']):
?>
					
					<tr onclick="checkRow(this.rowIndex);"  >
						  <td align="left" width="15%">
						  <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
						  	<select id="material<?php echo $this->_tpl_vars['matindex']; ?>
" disabled="true"> 
						  	<?php $_from = $this->_tpl_vars['materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['im']):
?>
						  		<?php if ($this->_tpl_vars['im']['id'] == $this->_tpl_vars['i']['material_id']): ?>
						  			<option value="<?php echo $this->_tpl_vars['im']['id']; ?>
" selected><?php echo $this->_tpl_vars['im']['material_name']; ?>
</option>
						  		<?php endif; ?>
						  			<option value="<?php echo $this->_tpl_vars['im']['id']; ?>
"><?php echo $this->_tpl_vars['im']['material_name']; ?>
</option>
						  	<?php endforeach; endif; unset($_from); ?>
						  	</selct>
						  <?php else: ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "material".($this->_tpl_vars['matindex']),'class' => "",'field' => 'material_name','var' => $this->_tpl_vars['materials'],'extra' => "default='0' onchange='getExtension();'",'index' => ($this->_tpl_vars['i']['material_id']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						  <?php endif; ?>
							
						   </td>
						   <td align="left"><span id = "show_material_id<?php echo $this->_tpl_vars['matindex']; ?>
"><?php echo $this->_tpl_vars['i']['material_id']; ?>
</span></td>
						   <td align="left" width="15%">
							<textarea  class="" name="mat_des<?php echo $this->_tpl_vars['matindex']; ?>
" id="mat_des<?php echo $this->_tpl_vars['matindex']; ?>
" readonly="" /><?php echo $this->_tpl_vars['i']['mat_desc']; ?>
</textarea>
						   </td>
						  <td align="left" width="15%">
							<textarea name="itemno<?php echo $this->_tpl_vars['matindex']; ?>
" id="itemno<?php echo $this->_tpl_vars['matindex']; ?>
" readonly=""><?php echo $this->_tpl_vars['i']['item_no']; ?>
</textarea>
						  </td>
						  <td  width="15%" align="left"><input name="qty<?php echo $this->_tpl_vars['matindex']; ?>
" type="text"  id="qty<?php echo $this->_tpl_vars['matindex']; ?>
" size="8" value="<?php echo $this->_tpl_vars['i']['qty_ordered']; ?>
" <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?> onkeyup="getExtension()" <?php else: ?> readonly <?php endif; ?> /></td>
						   <td  width="15%" align="left"><input name="unit_amount<?php echo $this->_tpl_vars['matindex']; ?>
" type="text"  class="textbox_class_white_background" id="unit_amount<?php echo $this->_tpl_vars['matindex']; ?>
" value="<?php echo $this->_tpl_vars['i']['unit_amount']; ?>
"  readonly size="5" /></td>
						  <td width="15%" align="left">
						  <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "unit".($this->_tpl_vars['matindex']),'id' => "unit".($this->_tpl_vars['matindex']),'class' => 'textbox_class_white_background','field' => 'name','var' => $this->_tpl_vars['unittypes'],'extra' => 'disabled','index' => ($this->_tpl_vars['i']['cost_basis_id']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						  </td>
						
						  <td align="left">
						  <input type="hidden" name="unit<?php echo $this->_tpl_vars['matindex']; ?>
" id="unit_edit<?php echo $this->_tpl_vars['matindex']; ?>
" value="<?php echo $this->_tpl_vars['i']['cost_basis_id']; ?>
" /></td>
						  <td width="15%" align="left">$<br/><input name="price<?php echo $this->_tpl_vars['matindex']; ?>
" type="text"  id="price<?php echo $this->_tpl_vars['matindex']; ?>
" size="6" readonly="" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 4, ".", ",") : number_format($_tmp, 4, ".", ",")); ?>
"/></td>
						  <td  width="15%" align="left">$<br/><input name="extension<?php echo $this->_tpl_vars['matindex']; ?>
" type="text"  id="extension<?php echo $this->_tpl_vars['matindex']; ?>
" size="6" readonly="" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['extension'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", "") : number_format($_tmp, 2, ".", "")); ?>
"  /></td>
						
						  <td><?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?><a href="javascript:insertRow(0);"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" title="Add Another Row"  /></a><?php endif; ?></td>
						  <td><?php if ($this->_tpl_vars['po_array']['po_status_id'] < '3'): ?><a href="javascript:deleteRow_onclick_image(<?php echo $this->_tpl_vars['matindex']; ?>
,0)"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" title="Delete This Row" /></a><?php endif; ?></td>
						</tr>
							<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
						
					<?php endforeach; endif; unset($_from); ?>
					<script type="text/javascript">
						var on_load_state=1;
						getMaterials();
					</script>
									
				<?php else: ?>
					
					<tr onclick="checkRow();" >
					  <td align="left" width="15%">
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_po.tpl", 'smarty_include_vars' => array('name' => 'material1','class' => "",'field' => 'material_name','var' => $this->_tpl_vars['materials'],'extra' => "default='0'  onchange='getExtension();'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					  <td align="left" width="15%">
						<input type="text"  class="" name="itemno1" id="itemno1" readonly="" />
					  </td>
					  <td align="left" width="15%"><input name="qty1" type="text"  id="qty1" value="" AUTOCOMPLETE=OFF  onkeyup="getExtension()" /></td>
					  <td  align="left" width="15%"><input name="unit_amount1" type="text"  id="unit_amount1" value="" size="5" readonly  /></td>
					  <td align="left" width="15%">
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
					  <td align="left" width="15%">$<input name="price1" type="text" size="10" id="price1" value=""  readonly=""/></td>
					  <td  align="left" width="15%">$<input name="extension1" size="10" type="text" id="extension1" value="" readonly=""  /></td>
	
					 <td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(0);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,0)" title="Delete This Row" /></td>
					</tr>
					<input type="hidden" name="txtRowEdit" id="txtRowEdit" value="0" />
					<script type="text/javascript">
						var on_load_state=1;
						getMaterials();
					</script>
                <?php endif; ?>
				
              </table>
                        </td>
                    </tr>
                    <tr>
                    	<td align="left" valign="top">
                          <table width="100%" border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td width="72%">&nbsp;</td>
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
<?php if ($this->_tpl_vars['email_opt2'] == '1'): ?> 
				  <td><input type="button" name="cancel" value="Cancel PO" onClick="submitcancel();" class="buttons"   <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?>/></td>
<?php endif; ?>
				 <?php endif; ?>
			<?php endif; ?>
				  <?php if ($this->_tpl_vars['po_array']['po_status_id'] < '2'): ?>
 					<?php if ($this->_tpl_vars['email_opt2'] == '1'): ?>
				  		  <td><input type="button" name="preview" <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?> value="Preview" class="buttons"  onClick="see_preview();" /></td>
						  <td><input type="button" name="send" <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?> value="Send" class="buttons"  onClick="submitsend();" /></td>
						  <td></td>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ($this->_tpl_vars['po_array']['po_status_id'] == '2'): ?>
 					<?php if ($this->_tpl_vars['email_opt2'] == '1'): ?>
						  <td><input type="button" name="saveandsend" <?php if (! $this->_tpl_vars['po_array']): ?>disabled="disabled"<?php endif; ?> value="Save and Send" class="buttons"  onClick="SaveAndSend();" /></td>
						  <td></td>
					<?php endif; ?>
				<?php endif; ?>
      <?php endif; ?>
    </tr>
  </table>
    </td>
  </tr>
</table>
 </form>

 <SCRIPT language="javascript">beginrefresh();</script>
<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>