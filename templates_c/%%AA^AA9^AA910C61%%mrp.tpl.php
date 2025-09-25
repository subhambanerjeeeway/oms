<?php /* Smarty version 2.6.18, created on 2018-04-07 12:25:57
         compiled from shipments/mrp.tpl */ ?>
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
<form name="frmDshipments" action="mrp.php" method="post" enctype="multipart/form-data" onsubmit="submit_form()"> 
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
<div id="search">
<table width="80%">
	<tr>
		<td>Material ID:</td>
		<td colspan="2">
		<input type="text" class="txtboxs"  name="search_material_id" cols="20" rows="1" AUTOCOMPLETE=OFF id="search_material_id"  value="" >
		</td>
		<td width="34%"></td>
	</tr>
	
	<tr>
		<td>Material Name:</td>
		<td colspan="2"><div id=txtArea2 >
			<input type="text" class="txtboxs"  name="material" AUTOCOMPLETE=OFF cols="20" rows="1" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_production');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
				</div>
			<div id="search_material" style="display:none;" class="tile" ></div>
		</td>
		<td width="34%"></td>
	</tr>
	<tr>
		<td>Item Code:</td>		
		<td align="left" valign="top"><div id="Item_code_div" >
		<input type="text" name="Item_number" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item_number" onkeyup="specified_search_function(this.value,'item_code','item_master','item_number',this.value,'Item_number','Item_code_div','different_table');" value=""><input type="hidden"  id='Item_idval'  name='Item_idval' />
		</div>
		<div id="item_code" style="display:none;" class="tile" ></div></td>
	</tr>
	<tr>
		<td>Item Name:</td>
		<td align="left" valign="top"><div id="Item_div" >
		<input type="text" name="Item" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item" onkeyup="specified_search_function(this.value,'item_item','item_master','item',this.value,'Item','Item_div','different_table');" value="">
		</div>
		<div id="item_item" style="display:none;" class="tile"></div></td>
	</tr>
	<tr>  
		<td align="left" style="padding-top: 5px; padding-left: 200px;" colspan="2">
			<input type="submit" name="btnSearch" id="btnSearch" value="Search" />
			<input type="reset" value="  CLEAR  " name="btnReset" class="buttons">
		</td>
	</tr>
	 
</table>
 </div>

<table width="100%" border="0" cellspacing="1" cellpadding="4">
  
      <tr class="material_receiving_search_bar">
		<td>Material ID</td>
		<td align="right">Current Inventory</td>
		<td align="right">Total Planned</td>
		<td align="right">Available to use</td>
		<td align="right">Open PO#</td>
		<td align="center">Material Name</td>
      </tr>
      
      <?php if ($this->_tpl_vars['item_shipments']): ?>
      
	<?php $_from = $this->_tpl_vars['item_shipments']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['shipments']):
?>
      
		<?php $_from = $this->_tpl_vars['shipments']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['shipment']):
?>
			
				<tr style="vertical-align: top;">
					<td align="left"><?php echo $this->_tpl_vars['shipment']['mmid']; ?>
</td>
					<td align="right"><?php echo $this->_tpl_vars['shipment']['currentInventory']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
					<td align="right"><?php echo $this->_tpl_vars['shipment']['totalPlanned']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
					<td align="right"><?php echo $this->_tpl_vars['shipment']['availableToUse']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
					<td align="right"><?php echo $this->_tpl_vars['shipment']['openPO']; ?>
</td>
					<td align="left"><?php echo $this->_tpl_vars['shipment']['materialName']; ?>
</td>
				</tr>
				<tr>
					<th colspan="6" style="text-align: left;padding-top:10px">Material code</th>
				</tr>
				
				<?php if ($this->_tpl_vars['shipment']['allinfo'] != 0): ?>
					<?php $_from = $this->_tpl_vars['shipment']['allinfo']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['mat_info'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['mat_info']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['mat_info']):
        $this->_foreach['mat_info']['iteration']++;
?>
					<tr>
						<td><?php echo $this->_tpl_vars['mat_info']['material_code']; ?>
</td>
						<td align="right"><?php echo $this->_tpl_vars['mat_info']['inventory_qty']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
						<td align="right"><?php echo $this->_tpl_vars['mat_info']['planned_qty']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
						<td align="right"><?php echo $this->_tpl_vars['mat_info']['available_to_use']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
						<td></td>
						<td></td>
					</tr>
					<?php endforeach; endif; unset($_from); ?>
					<tr>
					<th colspan="6" style="text-align: left;padding-top:10px">&nbsp;</th>
					</tr>
				<?php endif; ?>
				
			
		  <?php endforeach; endif; unset($_from); ?>
	<?php endforeach; endif; unset($_from); ?>
      
      <?php else: ?>
	<?php $_from = $this->_tpl_vars['shipments']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['shipment']):
?>
	      
		      <tr style="vertical-align: top;">
			      <td align="left"><?php echo $this->_tpl_vars['shipment']['mmid']; ?>
</td>
			      <td align="right"><?php echo $this->_tpl_vars['shipment']['currentInventory']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
			      <td align="right"><?php echo $this->_tpl_vars['shipment']['totalPlanned']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
			      <td align="right"><?php echo $this->_tpl_vars['shipment']['availableToUse']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
			      <td align="right"><?php echo $this->_tpl_vars['shipment']['openPO']; ?>
</td>
			      <td align="left"><?php echo $this->_tpl_vars['shipment']['materialName']; ?>
</td>
		      </tr>
		      <tr>
			      <th colspan="6" style="text-align: left;padding-top:10px">Material code</th>
		      </tr>
		      
		      <?php if ($this->_tpl_vars['shipment']['allinfo'] != 0): ?>
			      <?php $_from = $this->_tpl_vars['shipment']['allinfo']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['mat_info'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['mat_info']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['mat_info']):
        $this->_foreach['mat_info']['iteration']++;
?>
			      <tr>
				      <td><?php echo $this->_tpl_vars['mat_info']['material_code']; ?>
</td>
				      <td align="right"><?php echo $this->_tpl_vars['mat_info']['inventory_qty']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
				      <td align="right"><?php echo $this->_tpl_vars['mat_info']['planned_qty']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
				      <td align="right"><?php echo $this->_tpl_vars['mat_info']['available_to_use']; ?>
 <?php echo $this->_tpl_vars['shipment']['convertedUnit']; ?>
</td>
				      <td></td>
				      <td></td>
			      </tr>
			      <?php endforeach; endif; unset($_from); ?>
		      <?php endif; ?>
	      
	<?php endforeach; endif; unset($_from); ?>
  <?php endif; ?>
  <tr>
     <td colspan="11" align="center" class="xtext"><?php echo $this->_tpl_vars['no_record']; ?>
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