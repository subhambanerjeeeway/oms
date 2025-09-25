<?php /* Smarty version 2.6.18, created on 2016-06-06 14:37:44
         compiled from shipments/shipments.tpl */ ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/tooltip_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/lightbox.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script language="javascript">
function show_div(div_id)
{
	document.getElementById(div_id).style.display="block";
}
function close_div(div_id)
{
	document.getElementById(div_id).style.display="none";
}
function submit_form()
{
	document.getElementById("mode").value="search";
	document.frmDshipments.submit();
}
function show(src,cap,owner) 
{
	var a=document.getElementById(\'large\');
	var b="{#home#}/modules/prodimg/";
	a.src = b + src;
	if(owner!=\'admin\' && owner!=\'\')
	{
		if(cap!=\'\')
		{ 
		     document.getElementById("idcap").innerHTML=\'<strong>\'+cap+\'<br> By <br>\'+owner+\'<strong>\';
		}
		else
		{
		    document.getElementById("idcap").innerHTML=\'<strong>By <br>\'+owner+\'<strong>\';
		}
	}
	else
	{
		if(cap!=\'\')
		{
		document.getElementById("idcap").innerHTML=\'<strong>\'+cap+\'<strong>\';
		}
		else
		{
		document.getElementById("idcap").innerHTML=\'\';
		}
	}	
}

function select_rad(val)
{
	location.href="shipments.php?page_action=mr&color=Z2&sel_search="+val+"&mode=sel_search";
}
</script>
'; ?>

<script language="javascript">
	function go_to_next_page(po_number,material_id,dreceive_id,vendor_id)
	{
	   document.frmDshipments.po_number.value=po_number;
	   document.frmDshipments.material_id.value=material_id;
	   document.frmDshipments.vendor_id.value=vendor_id;
	   document.frmDshipments.delivery_id.value=dreceive_id;
	   document.frmDshipments.action="material_receive.php?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&page_action=mr&order_by=<?php echo $_REQUEST['order_by']; ?>
&order=<?php echo $_REQUEST['order']; ?>
&color=z2&page=<?php echo $_REQUEST['page']; ?>
";
	   document.frmDshipments.submit();
	}
</script>
<?php ob_start(); ?>
<form name="frmDshipments" action="shipments.php?status=<?php echo $_REQUEST['status']; ?>
" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="vendor_id" value="" />
<input type="hidden" name="material_id" value="" />
<input type="hidden" name="delivery_id" value="" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="sel_search" value="<?php echo $this->_tpl_vars['action']; ?>
">
<input type="hidden" name="query_str" value="<?php echo $this->_tpl_vars['query_string']; ?>
" />
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	<tr>
		<td align="center" valign="middle"><?php if ($_REQUEST['mode'] != 'all'): ?><input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='shipments.php?mode=all&status=<?php echo $_REQUEST['status']; ?>
';" /><?php endif; ?></td>
		<td align="center" valign="middle" width="33%"><input class="buttons" type="button" value="  Search  " onclick="javascript: show_div('search');" /></td>
	</tr>
</table>
<br>
<div id="search" style="display:none;">
	<table width="80%">
		<tr>
			<td>&nbsp;</td>
			<td colspan="2" align="left"><input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" /></td>
			<td align="right"><a href="#" onclick="javascript: close_div('search')"><strong>XCLOSE</strong></a></td>
		</tr>
		<tr>
			<td align="left" style="padding-top:15px; padding-left:15px;">PO Number :  </td>
			<td colspan="2"><input type="text" name="txtPO" class="txtboxs" id="txtPO" AUTOCOMPLETE=OFF value="" /></td>
			<td align="right">&nbsp;</td>
		</tr>
		<tr>
			<td>Vendor Name:</td>
			<td colspan="2"><div id="txtArea"><input type="text" name="vendor" class="txtboxs" AUTOCOMPLETE=OFF id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','only_vendor');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
			</div>
			<div id="search_vendor" style="display:none;" class="tile"></div></td>
			<td></td>
		</tr>
		<tr>
			<td>Material:</td>
			<td colspan="2"><div id="txtArea2"><input type="text" class="txtboxs"  name="material" cols="20" rows="1" AUTOCOMPLETE=OFF id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" ><input type="hidden"  id='material_idval'  name='material_idval' />
			</div>
			<div id="search_material" style="display:none;" class="tile" ></div></td>
			<td width="34%"></td>
		</tr>
		<?php if ($_REQUEST['status'] != 'p'): ?>
		<tr>
			<td>Material Code:</td>
			<td colspan="2"><input type="text" name="search_mat_code" value="" class="txtboxs" ></td>
			<td width="34%"></td>
		</tr>
		<?php endif; ?>
		<tr>
			<td>Material ID:</td>
			<td colspan="2">
			<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
			</td>
			<td width="34%"></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td align="left" colspan="2"><input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" /></td>
		</tr>
	</table>
 </div>
<?php if ($_SESSION['mr_status'] != 'rep'): ?>
<table width="100%" cellpadding="0" cellspacing="0">
    	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" onclick="javascript: location.href='free_shipments.php';" ></td>
		<td><b> Free Material</b><br></td>
		<td>
			<span>Select Records Till : </span>
			<select id="yearSelect" name="yearSelect" onchange="javascript: location.href='shipments.php?year='+this.value;">
				<option value="2016" <?php if ($_REQUEST['year'] == '2016'): ?>selected<?php endif; ?>>2016</option>
				<option value="2015" <?php if ($_REQUEST['year'] == '2015'): ?>selected<?php endif; ?>>2015</option>
				<option value="2014" <?php if ($_REQUEST['year'] == '2014'): ?>selected<?php endif; ?>>2014</option>
				<option value="2013" <?php if ($_REQUEST['year'] == '2013'): ?>selected<?php endif; ?>>2013</option>
				<option value="2012" <?php if ($_REQUEST['year'] == '2012'): ?>selected<?php endif; ?>>2012</option>
				<option value="2011" <?php if ($_REQUEST['year'] == '2011'): ?>selected<?php endif; ?>>2011</option>
				<option value="2010" <?php if ($_REQUEST['year'] == '2010'): ?>selected<?php endif; ?>>2010</option>
				<option value="2009" <?php if ($_REQUEST['year'] == '2009'): ?>selected<?php endif; ?>>2009</option>
			</select>
		</td>
	</td>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" onclick="javascript: location.href='shipments.php';" checked></td>
		<td><b> PO Material</b><br></td>
	
	</tr>
</table>
<?php endif; ?>
<table width="100%" border="0" cellspacing="1" cellpadding="4">
	<tr>
		<td colspan="14" align="right" class="material_receiving_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
	</tr>
      	<tr class="material_receiving_search_bar">
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=ponumber<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">PO Number</a></td> 
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=order_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">PO Date</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=vendor_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">Vendor</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=drid<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">Delivery Id</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=pdrdate<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">Delivery Date</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=mmid<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">Material ID</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">Material Code</a></td>
        	<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=mmname<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&status=<?php if ($_REQUEST['status']): ?><?php echo $_REQUEST['status']; ?>
<?php else: ?><?php echo $_SESSION['status']; ?>
<?php endif; ?>">Material Name</a></td>
	   	<td>Qty Ordered</td>
		<td>Qty Received</td>
		<td>Qty Rejected</td>
		<td>Qty Accepted</td>
		<td>Status</td>
		<?php if ($this->_tpl_vars['title'] != 'Received material' && $this->_tpl_vars['title'] != 'Partiallly Received material'): ?>
		<td>Action</td>
		<?php endif; ?>
      </tr>
	<?php $this->assign('ship_val', -1); ?>
	<?php $this->assign('ship_no', -1); ?>
	<?php $this->assign('mat_val', -1); ?>
	<?php $this->assign('po_number', -1); ?>
	<?php $this->assign('prev_dbcid', -1); ?>
	<?php $this->assign('mat_name', ""); ?>
	<?php $this->assign('mmid_val', ""); ?>
	<?php $this->assign('material_code', ""); ?>
	<?php $this->assign('status', ""); ?>
	<?php $_from = $this->_tpl_vars['shipments']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['shipment']):
?>
	<tr>
		<td><a target="_blank" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/po_edit.php?po_id=<?php echo $this->_tpl_vars['shipment']['poid']; ?>
&vendor_id=<?php echo $this->_tpl_vars['shipment']['vendor_id']; ?>
"><?php echo $this->_tpl_vars['shipment']['ponumber']; ?>
</a></td>
		<td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['shipment']['order_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
		<td><?php echo $this->_tpl_vars['shipment']['vendor_name']; ?>
</td>
		<td><a target="_blank" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/info_delivery_receiver.php?last_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
"><?php echo $this->_tpl_vars['shipment']['drid']; ?>
</a></td>
		<td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['shipment']['pdrdate'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
		<td><?php echo $this->_tpl_vars['shipment']['mmid']; ?>
</td>
		<td><a target="_blank" href="material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['shipment']['mmrid']; ?>
&material_id=<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
"><?php echo $this->_tpl_vars['shipment']['material_code']; ?>
</a></td>
		<td><?php echo $this->_tpl_vars['shipment']['mmname']; ?>
</td>
		<td><?php echo $this->_tpl_vars['shipment']['qty_ordered']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
</td>
		<td><?php if ($this->_tpl_vars['shipment']['qty_received']): ?><?php echo $this->_tpl_vars['shipment']['qty_received']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></td>
		<td><?php if ($this->_tpl_vars['shipment']['qty_rejected']): ?> <?php echo $this->_tpl_vars['shipment']['qty_rejected']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></td>
		<td><?php if ($this->_tpl_vars['shipment']['qty_accepted']): ?><?php echo $this->_tpl_vars['shipment']['qty_accepted']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></td>
		<td>
			<?php if ($this->_tpl_vars['shipment']['material_receive_status_id'] >= '3'): ?>
				Received
			<?php endif; ?>
		</td>
		<?php if ($this->_tpl_vars['title'] != 'Received material' && $this->_tpl_vars['title'] != 'Partiallly Received material'): ?>
		<td>
			<?php if ($this->_tpl_vars['shipment']['material_receive_status_id'] < '2'): ?>
				<input type="button" name="btnReceive" value="  RECEIVE  " onclick="javascript: go_to_next_page(<?php echo $this->_tpl_vars['shipment']['ponumber']; ?>
,<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
,<?php echo $this->_tpl_vars['shipment']['drid']; ?>
,<?php echo $this->_tpl_vars['shipment']['vendor_id']; ?>
);">				
			<?php endif; ?>
		</td>
		<?php endif; ?>
	</tr> 
  	<?php endforeach; endif; unset($_from); ?>
	<tr>
		<td colspan="14" align="center" class="xtext"><?php echo $this->_tpl_vars['no_record']; ?>
</td>
	</tr>
	<tr>
		<td colspan="14" align="right" class="material_receiving_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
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