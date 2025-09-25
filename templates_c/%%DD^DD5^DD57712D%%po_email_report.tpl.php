<?php /* Smarty version 2.6.18, created on 2016-09-21 10:32:05
         compiled from purchaseorder/po_email_report.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'number_format', 'purchaseorder/po_email_report.tpl', 117, false),)), $this); ?>
<?php ob_start(); ?>
<table width="100%" align="center" border="0" cellspacing="0" cellpadding="10">
  <tr valign="top"> 
    <td width=53% align="left" class="Stil1"><h3 class="Stil2">Purchase Order</h3>
      <strong></strong><br>
      PHONE 515/276-1586 &nbsp;FAX 515/276-6613&nbsp;EMAIL purchase@weeksandleo.com</td>
    <td width="47%" align="right" class="Stil1"><img src="data:image/gif;base64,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" border="0"></td>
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
        </table>
	</td>
      
	<td bgcolor="#999999">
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
	    <th width="10%" bgcolor="#CCCCCC">MATERIAL ID</th>
            <th width="35%" bgcolor="#CCCCCC">MATERIAL</th>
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
		  
		  <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['i']['qty_ordered']; ?>
</td>
		  <td bgcolor="#FFFFFF"><?php echo $this->_tpl_vars['i']['material_id']; ?>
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
<br>(
          <?php echo $_SESSION['logged_in_user_designation']; ?>
)</p></td>
      </tr>
    </table></td>
  </tr>
<tr class="sectiontableheader">
    <td  bgcolor="#FFFFFF"> 
   	<table>
		<tr>
			<td bgcolor="red" align="center" width="60"><a href="http://oms.weeksandleo.com/purchaseorder/new_po_report.php?po_id=<?php echo $this->_tpl_vars['po_array']['id']; ?>
" style="color: #fff">Acknowledge<br>this PO</b></a></td>
		</tr>
	</table>
	<br>
    </td></tr>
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
  <tr class="sectiontableheader">
    <td>
  </td></tr>
  
  
  
</table>
<?php $this->_smarty_vars['capture']['mail_prev'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['mail_prev'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>




