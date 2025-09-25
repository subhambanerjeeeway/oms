<?php /* Smarty version 2.6.18, created on 2016-06-06 15:13:53
         compiled from purchaseorder/po_edit_print.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'wordwrap', 'purchaseorder/po_edit_print.tpl', 240, false),array('modifier', 'number_format', 'purchaseorder/po_edit_print.tpl', 247, false),)), $this); ?>
<html>
	<head>
		<title>Print Edit Purchase Order </title>
		<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
	</head>
	<body>
		<div style="width:100%; margin:0px 0 0 0;"><?php ob_start(); ?></div>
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
		<?php if ($this->_tpl_vars['po_array']): ?>
		<input type="hidden"  name="po_id" id="po_id" value="<?php echo $this->_tpl_vars['po_array']['id']; ?>
" /><?php endif; ?>
		<table width="100%" border="0" cellspacing="0" cellpadding="3" align="center">
		<tr>
			<td colspan="3" class="leftHeadSub" align="left">Current Purchase Order Status: 
			<?php if ($this->_tpl_vars['po_array']['status']): ?> 
				<?php echo $this->_tpl_vars['po_array']['status']; ?>

			<?php else: ?>
				You Are Creating New PO
			<?php endif; ?></td>
		</tr>
		<?php if ($this->_tpl_vars['email_opt2'] != '1'): ?>
		<tr>
			<td colspan="3" align="left"><span style="color: red;">There is no email-id corresponding to this vendor or no email-id has been assigned to get email with confirmation link.</span></td>
		</tr>
		<?php endif; ?>
		<tr>
			<td align="left" valign="top"><table width="100%" cellpadding="0" cellspacing="0" border="0">
			<tbody>
				<tr>
					<td align="center" style="font-size:12px; font-weight:bold; padding:5px 0 5px 0;"><table  width="98%" border="0" cellspacing="0" cellpadding="3" style="margin:0px 0 0 -3px;" class="bodLogin">
						<tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;">General Info</td></tr>
						<tr>
							<td width="134">Purchase Order No</td>
							<td width="6">:</td>
							<td colspan="4"><?php echo $this->_tpl_vars['po_number']; ?>
</td>
						</tr>	
						<tr>
							<td>PO. Date </td>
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
							<td width="146" align="right">PO Send date</td>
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
							<td align="left" colspan="2"><?php if ($this->_tpl_vars['po_array']['po_status_id'] == '8'): ?><a href="po_edit.php?po_id=<?php echo $this->_tpl_vars['po_array']['id']; ?>
&mode=change">This PO Pricing information has been changed by vendor. Please click to check that.</a><?php endif; ?></td>
								
						</tr>
						<tr>
							<td valign="top">Vendor</td>
							<td valign="top">:</td>
							<td colspan="4">
							<div id=txtArea >
								<?php if ($this->_tpl_vars['po_array']): ?>
									<?php echo $this->_tpl_vars['po_array']['vendor_name']; ?>

								<?php else: ?>
									<?php echo $_GET['vendor']; ?>
<?php endif; ?>
							</div></td>
						</tr>
						<tr>
							<td>Bill To </td>
							<td>:</td>
							<td colspan="2" align="left">
							<?php if ($this->_tpl_vars['po_array']): ?>
								<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
									<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'bill_to_id','id' => 'bill_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => $this->_tpl_vars['po_array']['bill_to_id'])));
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
							<?php endif; ?>
							</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<td>Ship To </td>
							<td>:</td>
							<td colspan="3" align="left">	
								<?php if ($this->_tpl_vars['po_array']): ?>
									<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
										<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_billship.tpl", 'smarty_include_vars' => array('name' => 'ship_to_id','id' => 'ship_to_id','class' => "",'field' => 'contact_name','var' => $this->_tpl_vars['address'],'index' => $this->_tpl_vars['po_array']['ship_to_id'])));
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
								<?php endif; ?> 
							</td>
						</tr>
						<tr>
							<td colspan="5">&nbsp;</td>
						</tr>
					</table></td>
				</tr>
				<tr>
					<td align="left" style="font-size:12px; font-weight:bold; padding:10px 0 0 0;"><table>
						<tr>
							<td width="60%"><table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
								<tr>
									<td colspan="3" align="left" class="leftHeadSub" style="padding-left:3px;">Shipping Info</td>
								</tr>
								<tr>
									<td width="12%" valign="top" class="dg_header1"> </td>
									<td width="1%" class="dg_header1"></td>
									<td class="dg_header1" colspan="3" align="left"><input type="hidden"  name="otherUPS" id="otherUPS" value="<?php echo $this->_tpl_vars['po_array']['UPS_Freight']; ?>
" /></td>
								</tr>
								<tr>
									<td width="12%" valign="top" class="dg_header1">Ship Via </td>
									<td width="1%" class="dg_header1">:</td>
									<td class="dg_header1" colspan="3" align="left">
									<?php if ($this->_tpl_vars['po_array']): ?>
										<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
											<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'shipvia_id','id' => 'shipvia_id','class' => "",'field' => 'method','var' => $this->_tpl_vars['ship_via'],'index' => $this->_tpl_vars['po_array']['shipvia_id'])));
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
									<?php echo $this->_tpl_vars['po_array']['otherShip']; ?>
 account# <?php echo $this->_tpl_vars['po_array']['shipAcc']; ?>

									</td>
								</tr>
								<tr>
									<td valign="top" class="dg_header1">FOB</td>
									<td class="dg_header1">:</td>
									<td class="dg_header1"><div id="fob">
									<?php if ($this->_tpl_vars['po_array']): ?>
										<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
											<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'fob_id','id' => 'fob_id','class' => "",'field' => 'name','var' => $this->_tpl_vars['fob'],'index' => $this->_tpl_vars['po_array']['fob_id'])));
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
									<td valign="top" class="dg_header1">Ship Date</td>
									<td class="dg_header1">:</td>
									<td class="dg_header1"><input name="shipASAP" id="shipASAP" type="radio" value="YES"  <?php if ($this->_tpl_vars['po_array'] && $this->_tpl_vars['po_array']['shipASAP'] == 'YES'): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?> disabled="disabled"<?php endif; ?> />ASAP<input name="shipASAP" type="radio" id="shipDATE" value="NO"   <?php if ($this->_tpl_vars['po_array'] && $this->_tpl_vars['po_array']['shipASAP'] == 'NO'): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?> disabled="disabled"<?php endif; ?>/>Date: <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'date.tpl', 'smarty_include_vars' => array('date' => $this->_tpl_vars['po_array']['ship_by_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
									</td>
								</tr>
								<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2' && $this->_tpl_vars['po_array']['expected_shiping_date']): ?>
								<tr>
									<td valign="top" class="dg_header1" NOWRAP>Expected Delivery Date:</td>
									<td class="dg_header1">:</td>
									<td class="dg_header1"><?php echo $this->_tpl_vars['po_array']['expected_shiping_date']; ?>
</td>
								</tr>
								<?php endif; ?>
							</table></td>
							<td>
							<?php if ($this->_tpl_vars['po_array']['po_status_id'] >= '2'): ?>
							<table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
								<tr>
									<td align="left" class="leftHeadSub" style="padding-left:3px;" colspan="3">Shipping cost of this PO</td>
								</tr>
								<?php if ($this->_tpl_vars['ship_present'] == '1'): ?>
								<tr>
									<td>Calculated shipping cost(Delivery)</td>
									<td>:</td>
									<td>$<?php echo $this->_tpl_vars['total_cost']; ?>
</td>
								</tr>
								<tr>
									<td>Vendor invoice</td>
									<td>:</td>
									<td>$<?php echo $this->_tpl_vars['po_array']['invoice_shipping_cost']; ?>
</td>
								</tr>
								<tr>
									<td valign="top" align="center" colspan="3"></td>
								</td>
								</tr>
								<?php endif; ?>  
								<?php if ($this->_tpl_vars['ship_present'] == '0'): ?>
								<tr>
									<td colspan="3" align="center">The delivery of this PO has not been received yet.</td>
								</tr>
								<?php endif; ?>
							</table></td>
						</tr>
					</table>
					<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td align="center" width="100%"  style="font-size:12px; font-weight:bold; padding:10px 0 0 0;">
						<div id="tabbody2">
						<table width="98%" style="margin:5px 0 0 -4px;" cellpadding="0" cellspacing="0" border="0" class="bodLogin">
						<tr>
							<tr><td colspan="2" align="left" class="leftHeadSub" style="padding-left:3px;">Material Info</td></tr>
						</tr>
						<tr>
							<td align="left" valign=""><table width="98%" id="tab2">
								<tr>
									<td  align="left" class="head" width="15%" nowrap="true"><strong>Material</strong></td>
									<td align="left" class="head" width="15%" nowrap="true"><strong>Material Id</strong></td>
									<td  align="left" class="head" width="30%"><strong>Desc</strong></td>
									<td  align="left" class="head"   nowrap><strong>Vendor Designation</strong></td>
									<td  align="left" class="head"><strong>Quantity</strong></td>
									<td  align="left" class="head"  nowrap><strong>Cost basis</strong></td>
									<td  align="left" class="head"><strong>Unit</strong></td>
									<td>&nbsp;</td>
									<td  class="head"><strong>Price </strong></td>
									<td  class="head"><strong>Extension</strong></td>
								</tr>
								<?php if ($this->_tpl_vars['po_materials']): ?>
								<?php $this->assign('matindex', 1); ?>
								<?php $this->assign('sum', 0); ?>
								<?php $_from = $this->_tpl_vars['po_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i']):
?>
								<tr>
									<td align="center" width="15%">
									<?php if ($this->_tpl_vars['po_array']['po_status_id'] > '2'): ?>
										<select disabled="true"> 
										<?php $_from = $this->_tpl_vars['materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['im']):
?>
											<?php if ($this->_tpl_vars['im']['id'] == $this->_tpl_vars['i']['material_id']): ?>
												<option selected><?php echo $this->_tpl_vars['im']['material_name']; ?>
</option>
											<?php endif; ?>
												<option><?php echo $this->_tpl_vars['im']['material_name']; ?>
</option>
										<?php endforeach; endif; unset($_from); ?>
										</selct>
									<?php else: ?>
										<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "material".($this->_tpl_vars['matindex']),'class' => "",'field' => 'material_name','var' => $this->_tpl_vars['materials'],'extra' => "disabled='true' default='0' onchange='getExtension();'",'index' => ($this->_tpl_vars['i']['material_id']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
									<?php endif; ?>	
									</td>
									<td><span id = "show_material_id<?php echo $this->_tpl_vars['matindex']; ?>
"><?php echo $this->_tpl_vars['i']['material_id']; ?>
</span></td>
									<td align="center" width="30%"><?php echo ((is_array($_tmp=$this->_tpl_vars['i']['mat_desc'])) ? $this->_run_mod_handler('wordwrap', true, $_tmp, 26, "\n", true) : smarty_modifier_wordwrap($_tmp, 26, "\n", true)); ?>
</td>
									<td align="center"><?php echo $this->_tpl_vars['i']['item_no']; ?>
</td>
									<td><?php echo $this->_tpl_vars['i']['qty_ordered']; ?>
</td>
									<td><?php echo $this->_tpl_vars['i']['unit_amount']; ?>
</td>
									<td>
									<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "unit".($this->_tpl_vars['matindex']),'id' => "unit".($this->_tpl_vars['matindex']),'class' => 'textbox_class_white_background','field' => 'name','var' => $this->_tpl_vars['unittypes'],'index' => ($this->_tpl_vars['i']['cost_basis_id']),'extra' => "disabled='true'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
									<td><input type="hidden" name="unit<?php echo $this->_tpl_vars['matindex']; ?>
" id="unit_edit<?php echo $this->_tpl_vars['matindex']; ?>
" value="<?php echo $this->_tpl_vars['i']['cost_basis_id']; ?>
"/></td>
									<td>$<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 4, ".", ",") : number_format($_tmp, 4, ".", ",")); ?>
<input name="price<?php echo $this->_tpl_vars['matindex']; ?>
" type="hidden"  id="price<?php echo $this->_tpl_vars['matindex']; ?>
" size="6" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 4, ".", ",") : number_format($_tmp, 4, ".", ",")); ?>
"/></td>
									<td>$<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['extension'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", "") : number_format($_tmp, 2, ".", "")); ?>
<input name="extension<?php echo $this->_tpl_vars['matindex']; ?>
" type="hidden"  id="extension<?php echo $this->_tpl_vars['matindex']; ?>
" size="6" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['extension'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", "") : number_format($_tmp, 2, ".", "")); ?>
"  /></td>
								</tr>
								<?php $this->assign('sum', $this->_tpl_vars['i']['extension']+$this->_tpl_vars['sum']); ?>
								<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
								<?php endforeach; endif; unset($_from); ?>	
								<?php endif; ?>
							</table></td>
						</tr>
						<tr>
							<td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
								<tr>
									<td width="72%">&nbsp;</td>
									<td width="3%" align="right">Total</td>
									<td width="1%"></td>
									<td width="14%" style="padding-left:8px;">$<?php echo $this->_tpl_vars['sum']; ?>
</td>
								</tr>
							</table></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
						</tr>
					</table></div></td>
				</tr>
			</tbody>
		</table>	
		<table width="98%" style="margin:10px 0 0 10px;">
			<tr>
				<td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array('mode' => 'print')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				<td>
				<?php if ($this->_tpl_vars['po_array']['po_status_id']): ?>
				<?php else: ?>
					<span style="color:#f00;">Please save the PO before sending to vendor</span><br />
				<?php endif; ?>
				<span class="leftHeadSub" style="padding-left:2px;">Current Purchase Order Status: 
				<?php if ($this->_tpl_vars['po_array']['status']): ?> 
					<?php echo $this->_tpl_vars['po_array']['status']; ?>

				<?php else: ?>
					You Are Creating New PO
				<?php endif; ?></span></td>
			</tr>
		</table></td>
		</form>
		<script language="javascript">window.print()</script>
	</body>
</html>