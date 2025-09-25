<?php /* Smarty version 2.6.18, created on 2023-10-12 07:08:56
         compiled from shipments/production_stock.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'string_format', 'shipments/production_stock.tpl', 174, false),)), $this); ?>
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

function select_material(val)
{
	document.frmDshipments.sel_search.value=val;
	document.getElementById("mode").value="";
	document.frmDshipments.submit();
}
function show_div(div_id)
{
	document.getElementById(div_id).style.display="block";
}

function submit_form()
{
	document.getElementById("mode").value="search";
	document.frmDshipments.submit();
}
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmDshipments" action="production_stock.php" method="post" enctype="multipart/form-data" onsubmit="submit_form()">
<input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>
" />
<input type="hidden" name="sel_search" value="<?php echo $_REQUEST['sel_search']; ?>
" />
<input type="hidden" name="order_by" value="<?php echo $_REQUEST['order_by']; ?>
" />
<input type="hidden" name="order" value="<?php echo $_REQUEST['order']; ?>
" />
<input type="hidden" name="page_action" value="<?php echo $_REQUEST['page_action']; ?>
" />
<input type="hidden" name="color" value="<?php echo $_REQUEST['color']; ?>
" />
<input type="hidden" name="row_per_page" value="<?php echo $_REQUEST['row_per_page']; ?>
" />
<input type="hidden" name="page" value="<?php echo $_REQUEST['page']; ?>
" />
<!--search activity -->
<table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle"><input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='production_stock.php?mode=all';" /></td>
    <td align="center" valign="middle" width="33%"><input type="button" value=" Search " onclick="show_div('search')"" /></td>
  </tr>
</table><br>
<div id="search" style="display:none;">
<table width="80%">
	<tr>
		<td align="left" style="padding-top: 5px; padding-left: 200px;" colspan="2"><input type="button" name="btnSearch" id="btnSearch" value="Search" onclick="submit_form()" /><input type="reset" value="  CLEAR  " name="btnReset" class="buttons"></td>
		<td><a href="#" onclick = "javascript: document.getElementById('search').style.display='none';"><b>XCLOSE</b></a></td>
	</tr>
	<tr>
		<td>Material:</td>
		<td colspan="2"><div id=txtArea2 >
			<input type="text" class="txtboxs"  name="material" AUTOCOMPLETE=OFF cols="20" rows="1" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_production');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
				</div>
			<div id="search_material" style="display:none;" class="tile" ></div>
		</td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td>Material ID:</td>
		<td colspan="2">
		<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
		</td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td>Material Code:</td>
		<td colspan="2">
		<div id="txtArea3">
			<input type="text" class="txtboxs"  name="material_code" AUTOCOMPLETE=OFF cols="20" rows="1" id="material_code" onkeyup="specified_search_function(this.value,'search_material_code','material_receive','material_code',this.value,'material_code','txtArea3','material_code_production');" value="" >
			<input type="hidden"  id='material_code_idval'  name='material_code_idval' /></div>
			<div id="search_material_code" style="display:none;" class="tile" ></div></td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td align="left" style="padding-top: 5px; padding-left: 200px;" colspan="2">
			<input type="submit" name="btnSearch" id="btnSearch" value="Search" />
			<input type="reset" value="  CLEAR  " name="btnReset" class="buttons">
		</td>
	</tr>

</table>
 </div>
<!-- End of search activity -->
<table width="100%" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" value="qc" onclick="javascript:select_material(this.value)" <?php if ($_SESSION['sel_search'] == 'qc'): ?>checked<?php endif; ?>></td>
		<td><b>QC Item</b><br></td>
	</td>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" value="non_qc" onclick="javascript:select_material(this.value)" <?php if ($_SESSION['sel_search'] == 'non_qc'): ?>checked<?php endif; ?>></td>
		<td><b>NON-QC Item</b><br></td>
	</tr>
	<tr>
		<td align="right" width="70%"><b><input type="radio" name="radGo" value="" onclick="javascript:select_material(this.value)" <?php if ($_SESSION['sel_search'] == ''): ?>checked<?php endif; ?>></td>
		<td><b>All Item</b><br></td>
	</tr>
</table>

<table width="100%" border="0" cellspacing="1" cellpadding="4">
<tr>
   <td colspan="15" align="right" class="material_receiving_search_bar">
         <?php echo $this->_tpl_vars['paging']; ?>
</td>
</tr>


      <tr class="material_receiving_search_bar">
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=mmid<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Material ID</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Material Code</a></td>
		<td><a style="font-weight:bold; color:#000; font-size:11px;" href="?sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=mmname<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Material Name</a></td>
		<td>Unit</td>
		<td>Starting Inventory (SI)</td>
		<td>Net Inventory (NI)</td>
		<td>Set Location</td>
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
			<td>
			<a class="thickbox" title="Material Status" href="../shipments/material_status.php?material_id=<?php echo $this->_tpl_vars['shipment']['mmid']; ?>
&amp;height=250&amp;width=400">
				<?php echo $this->_tpl_vars['shipment']['mmid']; ?>

			</a>
			</td>
			<td>
			<a class="thickbox" title="Material Usage History" href="../shipments/material_usage_history.php?action=search&amp;material_code=<?php echo $this->_tpl_vars['shipment']['material_code']; ?>
&amp;height=300&amp;width=850">
			<?php echo $this->_tpl_vars['shipment']['material_code']; ?>

			</a>
			</td>
			<td><?php echo $this->_tpl_vars['shipment']['mmname']; ?>
</td>
			<td><?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
&nbsp;
				<a title="Unit Conversion Calculator" onclick="window.open('../unit_conversion/unit_calculator.php?material_code=<?php echo $this->_tpl_vars['shipment']['material_code']; ?>
&fromQty=<?php echo $this->_tpl_vars['shipment']['net_inventory']; ?>
&fromMaterialUnit=<?php echo $this->_tpl_vars['shipment']['convertedUnitId']; ?>
&specific_gravity=<?php echo $this->_tpl_vars['shipment']['specific_gravity']; ?>
&conversion_factor=<?php echo $this->_tpl_vars['shipment']['conversion_factor']; ?>
&toMaterialUnit=<?php echo $this->_tpl_vars['shipment']['name']; ?>
','unitCalculator','width=500,height=250')"><img src="../uploads/images/calculator.png" /></a>
			</td>
			<td align="right"><?php echo ((is_array($_tmp=$this->_tpl_vars['shipment']['qty_accepted'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%.3f") : smarty_modifier_string_format($_tmp, "%.3f")); ?>
</td>
			<td align="right"><?php echo ((is_array($_tmp=$this->_tpl_vars['shipment']['net_inventory'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%.3f") : smarty_modifier_string_format($_tmp, "%.3f")); ?>
</td>
			<td align="right">
				<?php if ($this->_tpl_vars['shipment']['location'] != 0): ?>
					<?php $_from = $this->_tpl_vars['shipment']['location']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['loc_info'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['loc_info']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['loc_info']):
        $this->_foreach['loc_info']['iteration']++;
?>
						<?php if (($this->_foreach['loc_info']['iteration']-1) > 0): ?> || <?php endif; ?><a href="../shipments/new_inventory_location.php?material_code=<?php echo $this->_tpl_vars['shipment']['material_code']; ?>
&amp;process=Info" target="_blank"><font color="Red"><b><?php echo $this->_tpl_vars['loc_info']['loc_id_num']; ?>
</b></font></a>
					<?php endforeach; endif; unset($_from); ?>
				<?php else: ?>
					<a href="../shipments/new_inventory_location.php?material_code=<?php echo $this->_tpl_vars['shipment']['material_code']; ?>
&amp;process=Info" title="Add a new location to the material" target="_blank">Set Location</a>
				<?php endif; ?>
			</td>
	 	 </tr>

  <?php endforeach; endif; unset($_from); ?>
  <tr>
     <td colspan="11" align="center" class="xtext"><?php echo $this->_tpl_vars['no_record']; ?>
</td>
  </tr>
  <tr>
   <td colspan="15" align="right" class="material_receiving_search_bar">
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