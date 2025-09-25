<?php /* Smarty version 2.6.18, created on 2016-06-07 08:47:04
         compiled from shipments/free_shipments.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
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
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script language="javascript">
function show_div(div_id)
{
  if(document.getElementById(div_id).style.display == "block")
  {
	  document.getElementById(div_id).style.display="none";
	}
	else
	{
	  document.getElementById(div_id).style.display="block";
	}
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
  /*  document.frmDshipments.mode.value="sel_search";
	document.frmDshipments.sel_search.value=val;
	document.frmDshipments.action="shipments.php";
	document.frmDshipments.submit();*/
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
	   document.frmDshipments.action="free_material_receive.php?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&page_action=mr&order_by=<?php echo $_REQUEST['order_by']; ?>
&order=<?php echo $_REQUEST['order']; ?>
&color=z2&page=<?php echo $_REQUEST['page']; ?>
";
	   document.frmDshipments.submit();
	}
</script>
<?php ob_start(); ?>
<form name="frmDshipments" id="frmDshipments" action="free_shipments.php" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="vendor_id" value="" />
<input type="hidden" name="material_id" value="" />
<input type="hidden" name="delivery_id" value="" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="sel_search" value="<?php echo $this->_tpl_vars['action']; ?>
">
<input type="hidden" name="query_str" value="<?php echo $this->_tpl_vars['query_string']; ?>
" />
<input type="hidden" name="year" value="<?php echo $_REQUEST['year']; ?>
" />
<table width="100%" cellpadding="0" cellspacing="0">
	<tr>
		<td><input class="buttons" type="button" value="  Search  " onclick="javascript: show_div('search');" />&nbsp;<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='free_shipments.php';" /></td><td  align="right" width="50%"><b><input type="radio" name="radGo" onclick="javascript: location.href='free_shipments.php';" checked></td><td><b> Free material</b><br></td>
	</td>
	<td>
	  <span>Select Records Till : </span>
			<select id="yearSelect" name="yearSelect" onchange="javascript: location.href='free_shipments.php?year='+this.value;">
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
	</tr>
	<tr>
		<td>&nbsp;</td><td  align="right" width="50%"><b><input type="radio" name="radGo" onclick="javascript: location.href='shipments.php';"></td><td><b> PO material</b><br></td>
	
	</tr>
</table>
<br/>

<div id="search" style="display:none;">
<table width="80%">

	    <tr>
				 <td>Vendor Name:</td><td colspan="2"><div id=txtArea >
					  <input type="text" name="vendor" class="txtboxs" AUTOCOMPLETE=OFF id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','only_vendor');" value="" >
            <input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
					  </div>
					  <div id="search_vendor" style="display:none;" class="tile"></div></td>
				 <td ><a style="cursor: pointer; cursor: hand;" onclick="javascript: show_div('search')"><strong>XCLOSE</strong></a>&nbsp;</td>
      </tr>
		  <tr>
			     <td>Material:</td><td colspan="2"><div id=txtArea2 >
			      <input type="text" class="txtboxs"  name="material" cols="20" rows="1" AUTOCOMPLETE=OFF id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			      <input type="hidden"  id='material_idval'  name='material_idval' />
					  </div>
					  <div id="search_material" style="display:none;" class="tile" ></div></td>
			     <td width="34%"></td>
		  </tr>
		  <tr>
			     <td>Material ID:</td>
			     <td colspan="2">
				    <input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
		       </td>
			     <td width="34%"></td>
		  </tr>
		  <?php if ($_SESSION['mr_status'] == 'r'): ?>
		  <tr>
			<td>Material Code:</td>
			<td colspan="2"><input type="text" name="search_mat_code" value="" class="txtboxs" ></td>
			<td width="34%"></td>
		  </tr>
		  <?php endif; ?>
	    <tr>	   
        <td>&nbsp;</td>	   
        <td align="left" colspan="2">
		 		 <input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="javascript: submit_form();" />
		    </td>
		    <td >&nbsp;</td>
      </tr>	 
</table>
 </div>

<table width="100%" border="0" cellspacing="1" cellpadding="4">
<tr>
   <td colspan="14" align="right" class="material_receiving_search_bar">
         <?php echo $this->_tpl_vars['paging']; ?>
   </td>
</tr>

  
      <tr class="material_receiving_search_bar">
			
		<td>PO Number</td> 
		<td>PO Date</td>
		<td>Vendor</td>
		<td>Delivery Id</td>
		<td>Delivery Date</td>
		<td>Material ID</td>
		<td>Material Code</td>
                <td>Material Name</td>
	   	<td>Qty Ordered</td>
		<td>Qty Received</td>
		<td>Qty Rejected</td>
		<td>Qty Accepted</td>
		<td>Qty in Stock</td>
		<?php if ($this->_tpl_vars['title'] != 'Free Material received'): ?><td>Action </td><?php endif; ?>
      </tr>
					
  
 
  <?php $this->assign('ship_val', -1); ?>
  <?php $this->assign('ship_no', -1); ?>
  <?php $this->assign('mat_val', -1); ?>
  <?php $this->assign('po_number', -1); ?>
  <?php $this->assign('prev_dbcid', -1); ?>
  <?php $this->assign('mat_name', ""); ?>
  <?php $this->assign('mmid_val', ""); ?>
  <?php $_from = $this->_tpl_vars['shipments']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['shipment']):
?>
  		
  		<tr>
		<td><?php echo $this->_tpl_vars['shipment']['ponumber']; ?>
</td>
		<td><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['shipment']['order_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
		<td><?php echo $this->_tpl_vars['shipment']['vendor_name']; ?>
</td>
	  	<TD><a target="_blank" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/info_free_delivery_receiver.php?last_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
"><?php echo $this->_tpl_vars['shipment']['drid']; ?>
</a></TD>
		<TD><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['shipment']['pdrdate'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></TD>
		<td><?php echo $this->_tpl_vars['shipment']['mmid']; ?>
</td>
		<TD><a target="_blank" href="free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['shipment']['mmrid']; ?>
&material_id=<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
"><?php echo $this->_tpl_vars['shipment']['material_code']; ?>
</a></TD>
		<td><?php echo $this->_tpl_vars['shipment']['mmname']; ?>
</td>
		
		<TD><?php echo $this->_tpl_vars['shipment']['qty_ordered']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
</TD>
		<TD><?php if ($this->_tpl_vars['shipment']['qty_received']): ?><?php echo $this->_tpl_vars['shipment']['qty_received']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></TD>
		<TD><?php if ($this->_tpl_vars['shipment']['qty_rejected']): ?> <?php echo $this->_tpl_vars['shipment']['qty_rejected']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></TD>
		<TD><?php if ($this->_tpl_vars['shipment']['qty_accepted']): ?><?php echo $this->_tpl_vars['shipment']['qty_accepted']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></TD>
		<TD><?php if ($this->_tpl_vars['shipment']['qty_in_stock']): ?><?php echo $this->_tpl_vars['shipment']['inventory_qty']; ?>
 <?php echo $this->_tpl_vars['shipment']['name']; ?>
<?php endif; ?></TD>
		<?php if ($this->_tpl_vars['title'] != 'Free Material received'): ?>
		<td>
			<?php if ($this->_tpl_vars['shipment']['material_receive_status_id'] < '2'): ?>
			<input type="button" name="btnReceive" value="  RECEIVE  " onclick="javascript: go_to_next_page('<?php echo $this->_tpl_vars['shipment']['free_delivery_code']; ?>
',<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
,<?php echo $this->_tpl_vars['shipment']['drid']; ?>
,<?php echo $this->_tpl_vars['shipment']['vendor_id']; ?>
)">
			<?php endif; ?>	

						<!--<input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: location.href='free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['shipment']['mmrid']; ?>
&material_id=<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
'">-->
										<!--<input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: location.href='free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['shipment']['mmrid']; ?>
&material_id=<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
'">&nbsp;<input type="button" name="btnQC" value="  QC  " onclick="javascript: location.href='qc.php?code=<?php echo $this->_tpl_vars['shipment']['material_code']; ?>
'">-->
				
										<!--<input type="button" name="btnEdit" value="  EDIT  " onclick="javascript: location.href='free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['shipment']['mmrid']; ?>
&material_id=<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['shipment']['drid']; ?>
'">-->&nbsp;<!--<input type="button" name="btnQC" value=" Start QC Again " onclick="javascript: location.href='check_befor_qc.php?code=<?php echo $this->_tpl_vars['shipment']['material_code']; ?>
'">-->
				
			
		</td><?php endif; ?>
	 	 </tr> 
		
  <?php endforeach; endif; unset($_from); ?>
  <tr>
     <td colspan="14" align="center" class="xtext"><?php echo $this->_tpl_vars['no_record']; ?>
</td>
  </tr>
  <tr>
   <td colspan="14" align="right" class="material_receiving_search_bar">
         <?php echo $this->_tpl_vars['paging']; ?>
   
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