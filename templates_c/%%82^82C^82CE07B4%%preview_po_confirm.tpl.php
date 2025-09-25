<?php /* Smarty version 2.6.18, created on 2016-06-07 13:54:00
         compiled from purchaseorder/preview_po_confirm.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'number_format', 'purchaseorder/preview_po_confirm.tpl', 122, false),)), $this); ?>
<script language="javascript">opener.location.reload(true);</script>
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
            <td width="100%" bgcolor="#CCCCCC"><b class="Stil1">To</b></td>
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
	<td bgcolor="#FFFFFF">
	<table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr class="Stil1">
            <td width="100%" bgcolor="#CCCCCC"><b class="Stil1">This email has been sent to:-</b></td>
          </tr>
          <tr class="Stil1">
            <td bgcolor="#FFFFFF"><br>
	     <?php echo $_SESSION['email_goes_to']; ?>

            </td> 
            </tr>
        </table>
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
            <th width="45%" bgcolor="#CCCCCC">MATERIAL</th>
            <th width="15%" bgcolor="#CCCCCC">SUPPLIER ITEM NO </th>
            <th width="6%" bgcolor="#CCCCCC">PRICE</th>
            <th width="10%" bgcolor="#CCCCCC">BASIS</th>
            <th width="10%" bgcolor="#CCCCCC">EXTENSION</th>
          </tr>
	 
     <?php $this->assign('max_basis_val', 0); ?>
     <?php $this->assign('total', 0); ?>
	<?php $_from = $this->_tpl_vars['po_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i']):
?>
    
		<tr class="Stil1">
		  
		  <td bgcolor="#FFFFFF"><?php echo ((is_array($_tmp=$this->_tpl_vars['i']['qty_ordered'])) ? $this->_run_mod_handler('number_format', true, $_tmp, ",") : number_format($_tmp, ",")); ?>
</td>
		  <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['i']['material_name']; ?>
<br><?php echo $this->_tpl_vars['i']['mat_desc']; ?>
</td>
	     <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['i']['item_no']; ?>
</td>
		  <td bgcolor="#FFFFFF">$<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 4, ".", ",") : number_format($_tmp, 4, ".", ",")); ?>
</td>
          <td bgcolor="#FFFFFF">per <?php echo $this->_tpl_vars['i']['unit_amount']; ?>

          
          <?php $_from = $this->_tpl_vars['unittypes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['price_basis']):
?>
         
          	<?php if ($this->_tpl_vars['price_basis']['id'] == $this->_tpl_vars['i']['cost_basis_id']): ?>
             <?php echo $this->_tpl_vars['price_basis']['name']; ?>

              
            <?php endif; ?>
          <?php endforeach; endif; unset($_from); ?>
         
         
          </td>
		  <td bgcolor="#FFFFFF">$<?php echo ((is_array($_tmp=$this->_tpl_vars['i']['extension'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
</td>
		</tr>
			<?php $this->assign('total', $this->_tpl_vars['total']+$this->_tpl_vars['i']['extension']); ?>
	<?php endforeach; endif; unset($_from); ?>
	      
    <tr class="Stil1">
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF">&nbsp;</td>
            <td bgcolor="#FFFFFF"><strong>TOTAL</strong></td>
            <td bgcolor="#FFFFFF">$<?php echo ((is_array($_tmp=$this->_tpl_vars['total'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
</td>
    </tr>
	
	</table></td>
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
    <td><table border="0" align="right" cellpadding="0" cellspacing="0">
      <tr>
        <td align="center">
           
            <p class="Stil1"><?php echo $_SESSION['logged_in_user_name']; ?>
<br>(<?php echo $_SESSION['logged_in_user_designation']; ?>
)</p></td>
      </tr>
    </table></td>
  </tr>
  <tr class="sectiontableheader">
    <td bgcolor="#999999"><table width=100% cellspacing=1 cellpadding=5 border=0>
          <tr align=left class="Stil1">
            <th colspan="5" bgcolor="#CCCCCC">General Notes</th>
            
          </tr>
	 
	<?php $_from = $this->_tpl_vars['general_notes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['gn']):
?>
		<tr class="Stil1">
		  
		  <td bgcolor="#FFFFFF" colspan="5"><?php echo $this->_tpl_vars['gn']['notes']; ?>
</td>
		  
		</tr>
			
	<?php endforeach; endif; unset($_from); ?>
	      
   </table></td>
  </tr>
  <?php if ($this->_tpl_vars['po_array']['confirm_by']): ?>
  <tr class="sectiontableheader">
    <td>
  <fieldset><legend>Confirmation</legend>
<table>
	<tr><td align="left"><?php echo $this->_tpl_vars['po_array']['confirm_by']; ?>
(<?php echo $this->_tpl_vars['po_array']['vendor_designation']; ?>
) received this purchase order <?php echo $this->_tpl_vars['accept_info']; ?>
</td></tr>
	<tr><td align="left">Expected Shipping date: <?php echo $this->_tpl_vars['po_array']['expected_shiping_date']; ?>
</td>
	</tr>
	
</table>
</fieldset>
    </td></tr>
  <?php endif; ?>
  <tr>
	<td><input type="button" name="btnBack" value="Back" onclick="javascript: location.href='purchase_order.php'">

  </tr>
</table>
<?php $this->_smarty_vars['capture']['mail_prev'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['mail_prev'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>




