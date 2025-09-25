<?php /* Smarty version 2.6.18, created on 2016-06-16 16:18:46
         compiled from shipments/deviation.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	<?php echo '
		<script language="javascript">
			function search_mode()
			{
				document.getElementById("mode").value="search";
			}
		</script>
	'; ?>

<?php ob_start(); ?>
<form name="frmQC" method="post" action="">
<input type="hidden" name="mode" id="mode" value="">
<input type="hidden" name="qc_status" id="qc_status" value="<?php echo $this->_tpl_vars['qc_status']; ?>
">
<input type="hidden" name="mate_code" id="mate_code" value="">
<input type="hidden" name="return_url" id="return_url" value="qc">
<input type="hidden" name="cid" id="cid" value="">

<!--TABLE FOR SEARCH ACTIVATION-->
<table width="100%">
	<tr>
		<td width="95%"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	  	<tr>
	    		<td align="center" valign="middle" width="33%">
				<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='deviation.php?qc_status=showdeviationlist';" />
			</td>
	    
	    		<td align="center" valign="middle">
	    		
	   		</td>
	    		<td align="center" valign="middle" width="33%">
	    			<input class="buttons" type="button" value="  Search  " onclick="javascript: document.getElementById('search').style.display='inline';" />
	    		</td>
	    
	  	</tr>
		</table></td>
		<td width="5%"><a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&print=print&mode=search&mat_code=<?php echo $_REQUEST['mat_code']; ?>
&dev_log=<?php echo $_REQUEST['dev_log']; ?>
" target="_blank"><font color="Red"><b>Print</b></font></a></td>
	</tr>
</table>
<!--END TABLE FOR SEARCH ACTIVATION-->


<!--  SEARCH DIV  -->
<div id="search" style="display:none;">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left">&nbsp;</td>
          </tr>
          <tr>
           	<td width="21%" style="padding-left:7px;" align="left"><strong>Find QC</strong></td>
            	<td width="28%"></td>
            	<td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="4">
			<tr>
		    		<td align="left">Material Code&nbsp;:</td>
		   		<td><input name="mat_code" type="text" value="" class="txtboxs" autocomplete="off" /></td>
		     	</tr>
		     	<tr>
		    		<td align="left">Deviation Log&nbsp;:</td>
		    		<td>
					<input type="text" name="dev_log" class="txtboxs" AUTOCOMPLETE=OFF  value="" >
				</td>
		  	</tr>
	 	 	<tr>
		    		<td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="submit" value="SEARCH" onclick="search_mode();"/>&nbsp;</td>
		   	</tr>
                </table>
            	</td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
</div>
<!-- END OF SEARCH DIV -->

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 	<tr>
     		<td colspan="10">
     		</td>
  	</tr>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="10">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=id<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Deviation Id</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=deviation_log<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Deviation Log</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Material Code</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=qc_id<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">QC Id</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Deviation Date</a></td>
		<td class="textbox_text_delimited" NOWRAP>Record of Events</td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=investigation_by<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Investigation By</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=approve<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Approved</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=approved_by<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Approved By</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=approved_on<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&qc_status=<?php if ($_REQUEST['qc_status']): ?><?php echo $_REQUEST['qc_status']; ?>
<?php else: ?><?php echo $_SESSION['qc_status']; ?>
<?php endif; ?>">Approved On</a></td>
  	</tr>
	  <?php $_from = $this->_tpl_vars['deviationlist']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
  	<tr>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['id']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['deviation_log']; ?>
</td>
  		<td valign="top"><a href="<?php if ($this->_tpl_vars['list']['po_id'] == '0'): ?>free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['list']['mrid']; ?>
&material_id=<?php echo $this->_tpl_vars['list']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['list']['delivery_receiver_id']; ?>
<?php else: ?>material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['list']['mrid']; ?>
&material_id=<?php echo $this->_tpl_vars['list']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['list']['delivery_receiver_id']; ?>
<?php endif; ?>" target="_blank"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</a></td>
  		<td valign="top"><a href="qc.php?last_id=<?php echo $this->_tpl_vars['list']['qc_id']; ?>
&code=<?php echo $this->_tpl_vars['list']['material_code']; ?>
&vendor=&page_action=qc&color=Y2" target="_blank"><?php echo $this->_tpl_vars['list']['qc_id']; ?>
</a></td>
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
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div>
     		</td>
  	</tr>
</table>
</form>
<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>