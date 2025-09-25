<?php /* Smarty version 2.6.18, created on 2016-07-01 07:31:28
         compiled from shipments/print_deviation.tpl */ ?>
<title>Print <?php echo $this->_tpl_vars['title']; ?>
</title>
<link href="/templates/css/main.css" rel="stylesheet" type="text/css" />

<?php ob_start(); ?>
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="qc_status" id="qc_status" value="<?php echo $this->_tpl_vars['qc_status']; ?>
">
<input type="hidden" name="mate_code" id="mate_code" value="">
<input type="hidden" name="return_url" id="return_url" value="qc">
<input type="hidden" name="cid" id="cid" value="">

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 	<tr>
     		<td colspan="10">
     		</td>
  	</tr>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="10">
     			<span align="left" width="100%" valign="top" class="leftHead"><?php echo $this->_tpl_vars['title']; ?>
</span>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" >Deviation Id</td>
		<td class="textbox_text_delimited" >Deviation Log</td>
		<td class="textbox_text_delimited" >Material Code</td>
		<td class="textbox_text_delimited" >QC Id</td>
		<td class="textbox_text_delimited" NOWRAP>Deviation Date</td>
		<td class="textbox_text_delimited" NOWRAP>Record of Events</td>
		<td class="textbox_text_delimited" NOWRAP>Investigation By</td>
		<td class="textbox_text_delimited" NOWRAP>Approved</td>
		<td class="textbox_text_delimited" NOWRAP>Approved By</td>
		<td class="textbox_text_delimited" NOWRAP>Approved On</td>
  	</tr>
	  <?php $_from = $this->_tpl_vars['deviationlist']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
  	<tr>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['id']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['deviation_log']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['qc_id']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['date']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['record_of_events']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['investigation_by']; ?>
</td>
  		<td valign="top"><?php if ($this->_tpl_vars['list']['approve'] == '1'): ?>Accepted<?php elseif ($this->_tpl_vars['list']['approve'] == '2'): ?>Rejected<?php elseif ($this->_tpl_vars['list']['approve'] == '0'): ?> <?php endif; ?></td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['approved_by']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['approved_on']; ?>
</td>
  	</tr>
	  <?php endforeach; else: ?>
   	<tr>
		<td colspan="9">No Record Listed</td>
   	</tr>
  	  <?php endif; unset($_from); ?>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="10">
     		</td>
  	</tr>
</table>
<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<SCRIPT language="javascript">window.print()</script>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>