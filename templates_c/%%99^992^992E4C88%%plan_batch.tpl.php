<?php /* Smarty version 2.6.18, created on 2020-06-25 08:18:00
         compiled from batch_production/plan_batch.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'wordwrap', 'batch_production/plan_batch.tpl', 318, false),array('modifier', 'string_format', 'batch_production/plan_batch.tpl', 423, false),array('modifier', 'date_format', 'batch_production/plan_batch.tpl', 535, false),)), $this); ?>
<script type="text/javascript" src="<?php echo $this->_config[0]['vars']['ajax']; ?>
/ajax.js"></script> 
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/date_check_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/mkTime_date.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/converter_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/plan_batch_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
	<script language="JavaScript">
		function GetXmlHttpObject()
		{
			var xmlHttp=null;
			try
			{
				// Firefox, Opera 8.0+, Safari
				xmlHttp=new XMLHttpRequest();
			}
			catch (e)
			{
				// Internet Explorer
				try
				{
					xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch (e)
				{
					xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
				}
			}
			return xmlHttp;
		}
		function populateLocationLoading(roomid)
		{
			document.getElementById("roomPopulationId").innerHTML="<image src=\'../templates/images/ajax-loader.gif\' border=\'0\'>";
			setTimeout("populateLocation(\'"+roomid+"\')",2000);
			
		}
		function populateLocation(roomid)
		{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="../material/roomPopulation.php?roomid="+roomid;
			xmlHttp.onreadystatechange=changePopulateLocation	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		function changePopulateLocation() 
		{ 
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				document.getElementById("roomPopulationId").innerHTML=responseText;
				
			} 
		}
		function checkRoomField()
		{	
			if(document.frmMaterialAssign.roomid.value.search(/\\S/)==-1)
			{
				alert("Please select the room.");
				document.frmMaterialAssign.roomid.focus();
				return false;
				
			}
			if(document.getElementById("cid[]").value.search(/\\S/)==-1)
			{
				alert("Please select the location.");
				document.getElementById("cid[]").focus();
				return false;
				
			}
			document.frmMaterialAssign.submit();
			return true;
		}
		function un_assign_location()
		{
			document.frmMaterialAssign.mode.value=\'un_assign_location\';
			document.frmMaterialAssign.submit();
		}
		function unbind_event()
		{
			window.onbeforeunload=function(){
				return null;
			}
		}
	
		
	</script>
'; ?>

<?php if ($_REQUEST['mode'] == 'edit' || $_REQUEST['page_action'] == 'batch'): ?>
<?php echo '
	<script type="text/javascript">
		/* Show Alert before Leaving the page */
		window.onbeforeunload = function(){
		return "";
	    }
	</script>
'; ?>

<?php endif; ?>
<?php ob_start(); ?>

<form name="frmBatch" id="frmBatch" action="plan_batch.php" method="post" >
<input type="hidden" name="mode" id="mode"/>
<input type="hidden" name="batch_id" id="batch_id" value="<?php echo $_REQUEST['batch_id']; ?>
"/>
<input type="hidden" name="item_id_bom_hidden" id="item_id_bom_hidden">
<input type="hidden" name="haveQuantityError" id="haveQuantityError" value="0" />
<div ID="demodiv" class="demo_div_layer">
	<table width="100%">
		<tr>
			<td width="89%" id="headerTD" class="txt_under_td" align="center"></td>
			<td width="11%" valign="top">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="3" height="4px"></td>
		</tr>
		<tr>
			<td id="ID1" colspan="3"></td>
		</tr>
		<tr>
			<td id="" colspan="3" ><div id="all_batch" align="center"></div></td>
		</tr>
	</table>
</div>
<table width="100%" cellpadding="3" cellspacing="3">
<tr>
	<td>
		<?php if ($_REQUEST['batch_id']): ?>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "batch_production/path_chain.tpl", 'smarty_include_vars' => array('page_present' => 1)));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		<?php else: ?>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "batch_production/path_chain.tpl", 'smarty_include_vars' => array('page_present' => 0)));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		<?php endif; ?>
	</td>
</tr>
<tr>
	<td>&nbsp;</td>
</tr>
<tr>
	<td id="jqueryErrorDisplay" align="center">&nbsp;</td>
</tr>
<?php if ($this->_tpl_vars['error_str']): ?>
<tr>
	<td align="center"><table id="errorDisplayT">
		<tbody>
			<tr>
				<td valign="top"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/error.gif" alt="error"></td>
				<td> Insufficient information to proceed: <br>
				<br>
				<div>
					<ul>
						<?php echo $this->_tpl_vars['error_str']; ?>

					</ul>
				</div>
				</td>
			</tr>
		</tbody>
	</table></td>
</tr>
<?php endif; ?>
<tr>
	<td align="right">
		<?php if ($_REQUEST['batch_id']): ?>
				<a href="completed_batch.php?batch_id=<?php echo $_REQUEST['batch_id']; ?>
&mode=print&batch_print_status=planned" target="_blank"><b><font color="#FF0000">Print</font></b></a>
		<?php endif; ?>
		<br/>
		<?php if ($this->_tpl_vars['item_document']): ?>
		Batch Item Document : 
		<a href="../uploads/files/item_document/<?php echo $this->_tpl_vars['item_document']['pdf_path']; ?>
" target="_blank">
			<?php if ($this->_tpl_vars['item_document']['pdf_path']): ?> Download (<?php echo $this->_tpl_vars['item_document']['revision_no']; ?>
)<?php endif; ?></a>
		<?php endif; ?>
		
	</td>
</tr>
<?php if ($_REQUEST['mode'] == ''): ?>
<tr>
	<td id="bom_info_id"><fieldset>
		<legend>BOM Information Check</legend>
		<table width="100%" border="0" cellpadding="2" cellspacing="3">
			<tr>
				<td width="10%">Select By:</td>
				<td colspan="2"><input type="radio" id="itemSelect" name="itemSelect" value="item_name" onclick="javascript: populateItem('item_name')" checked="true">&nbsp;Item Name&nbsp;&nbsp;<input type="radio" id="itemSelect" name="itemSelect" value="item_id" onclick="javascript: populateItem('item_id')">&nbsp;Item Code</td>
			</tr>
			<tr>
				<td width="10%" id="selected_type">Item Name:</td>
				<td colspan="2" id="selected_value"><select name="item_id_bom" id="item_id_bom" onchange="javascript: enable_disable_dropdown('item_id_bom','disable');waitAndShowLoadingImage('all_bom_info','all_bom');">
				<option value="0">--Select--</option>
				<?php $_from = $this->_tpl_vars['all_item_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['all_item_bom']):
?>
					<option value="<?php echo $this->_tpl_vars['all_item_bom']['id']; ?>
" <?php if ($this->_tpl_vars['basic_info']['item_id'] == $this->_tpl_vars['all_item_bom']['id']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['all_item_bom']['item']; ?>
 <?php echo $this->_tpl_vars['all_item_bom']['item_size']; ?>
&nbsp;<?php echo $this->_tpl_vars['all_item_bom']['name']; ?>
</option>
				<?php endforeach; endif; unset($_from); ?>
				</select>&nbsp;&nbsp;<span id="item_code_id">&nbsp;</span>&nbsp;&nbsp;<a href="javascript:enable_disable_dropdown('item_id_bom','enable')">Change Item</a></td>
			</tr>
			<tr>
				<td colspan="3" id="all_bom" align="center">&nbsp;</td>
			</tr>
		</table>
	</fieldset></td>
</tr>
<?php endif; ?>
<tr>
	<td id="plan_batch_info_id" <?php if ($_REQUEST['mode'] == ''): ?>style="display:none"<?php endif; ?>>
		<br>
		<fieldset>
			<legend>Basic Information Check</legend>
				<table width="100%" cellpadding="3" cellspacing="3" class="plan-batch-table">
					<tr>
						<td class="txt_under_td" nowrap="true"><label>Item:&nbsp;</label><select name="item_id" id="item_id" onchange="javascript: enable_disable_dropdown('item_id','disable');waitAndShowLoadingImage('all_material','all_material');" disabled="true">
						<option value="0">--Select--</option>
						<?php $_from = $this->_tpl_vars['all_item']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['all_item']):
?>
							<option value="<?php echo $this->_tpl_vars['all_item']['id']; ?>
" <?php if ($this->_tpl_vars['basic_info']['item_id'] == $this->_tpl_vars['all_item']['id']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['all_item']['item']; ?>
 <?php echo $this->_tpl_vars['all_item']['item_size']; ?>
&nbsp;<?php echo $this->_tpl_vars['all_item']['name']; ?>
</option>
						<?php endforeach; endif; unset($_from); ?>
						</select><input type="hidden" name="item_id_hidden" id="item_id_hidden" value="<?php echo $this->_tpl_vars['basic_info']['item_id']; ?>
">&nbsp;&nbsp;<?php if ($_REQUEST['batch_id'] == ''): ?><a href="javascript:enable_disable_dropdown('item_id','enable'); clearFieldHideFinalMaterialList();" >Change Item</a><?php endif; ?></td>
                        </tr>
                        <tr>
						<td class="txt_under_td" id="itemIdShow" nowrap="true"><label>Item Code:&nbsp;</label><a href="../material/item_detail.php?id=<?php echo $this->_tpl_vars['item_details']['id']; ?>
" target="_blank"><?php echo $this->_tpl_vars['item_details']['item_number']; ?>
</a><input type="hidden" name="item_code" id="item_code" value="<?php echo $this->_tpl_vars['item_details']['item_number']; ?>
" /></td>
                        </tr>
                        <tr>
						<td class="txt_under_td" nowrap="true">
							<table><tr>
								<td>
									<label><strong>Batch Code:&nbsp;</strong></label><input type="text" name="batch_code" id="batch_code" size="10" maxlength="10" value="<?php echo $this->_tpl_vars['basic_info']['batch_code']; ?>
" <?php if ($_REQUEST['mode'] == 'edit'): ?> readonly='true'<?php endif; ?>/>&nbsp; <?php if ($this->_tpl_vars['batch_status_completed'] != '5'): ?><a href="batch_lookup.php?action=listall&keepThis=true&TB_iframe=true&height=400&width=900" class="thickbox">LookUp</a><?php endif; ?>
								</td>
								<td>
									<strong style="margin-left: 20px;">Lot No:&nbsp;</strong><input type="text" name="lot_no" id="lot_no" size="10" maxlength="10" value="<?php echo $this->_tpl_vars['basic_info']['lot_no']; ?>
" />
								</td>
								<td>
									<strong>Expiration Date:&nbsp;</strong><input name="expiry_date" id="expiry_date" value="<?php echo $this->_tpl_vars['basic_info']['expiry_date']; ?>
" type="text" class="textarea_text" size="15" onfocus="javascript:showCalendar('expiry_date','expiry_date');"/><a href="#" onClick="showCalendar('expiry_date','button3');" onmouseover="showCalendar('expiry_date','button3')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="button3" alt="Click Here to Pick up the date" /></a>
								</td>
							</tr></table>
							
						
						</td>
                        </tr>
                        <tr>
						<td class="txt_under_td" nowrap="true"><label>Qty to Manufacture(QM):&nbsp;</label><input <?php if ($this->_tpl_vars['batch_status_completed'] == '5'): ?>readonly="readonly"<?php endif; ?> type="text" name="item_qty" id="item_qty" size="7" maxlength="7" value="<?php if (isset ( $this->_tpl_vars['basic_info']['item_qty'] )): ?><?php echo $this->_tpl_vars['basic_info']['item_qty']; ?>
<?php else: ?>1<?php endif; ?>">&nbsp;&nbsp;<input type="button" value="Refresh" onclick="refreshQM();" /></td>
					</tr>
					<tr>
						<td class="txt_under_td" nowrap="true"><label>Item Size(IS):&nbsp;</label><input type="text" name="item_size" id="item_size" readonly="true" size="7" maxlength="7" value="<?php echo $this->_tpl_vars['item_details']['item_size']; ?>
">&nbsp;&nbsp;<input type="text" name="item_unit_id" id="item_unit_id" readonly="true" size="7" maxlength="7" value="<?php echo $this->_tpl_vars['item_details']['name']; ?>
"></td>
                        </tr>
					 <tr>
						<td class="txt_under_td" nowrap="true"><label>Final Item Size(FIS):</label><input type="text" name="final_item_size" id="final_item_size" readonly="true" size="7" maxlength="7" value="<?php echo $this->_tpl_vars['basic_info']['final_item_size']; ?>
">&nbsp;&nbsp;<input type="text" name="final_item_unit_id" id="final_item_unit_id" readonly="true" value="<?php echo $this->_tpl_vars['item_details']['name']; ?>
" size="7" maxlength="7">
						<input type="hidden" name="final_item_unit_id_hidden" id="final_item_unit_id_hidden"/>
						</td>
                        </tr>
					<tr>
						<td colspan="4">&nbsp;</td>
					</tr>
				</table>
				</fieldset>
				<br />
				<fieldset><legend>Batch Quantity Check</legend>
					<div id="all_material" align="center">
					<?php if ($_REQUEST['batch_id']): ?>
					<table width="100%" id="tab1">
						<tr>
							<td colspan="12">Item id: <span class="txtBlue"><?php echo $this->_tpl_vars['item_details']['id']; ?>
</span>
							<input type="hidden" id="item_type" name="item_type" value="<?php echo $this->_tpl_vars['item_details']['item_type']; ?>
" />
							</td>
							<!-- <td colspan="1" align="right"><input type="button" value="Update Material List" onclick="unbind_event();window.location='plan_batch.php?batch_id=<?php echo $_REQUEST['batch_id']; ?>
&mode=update_material_list';" /></td> -->
							
						</tr>
						<tr bgcolor="#999999">
					<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Select Materials on <br>FIFO basis');return false" onmouseout="hideTooltip()"><b>Select</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Mat Id</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Quantity x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>QTY Required<br/>(QR)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material <br/>Code</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is the net inventory <br> available for production');return false" onmouseout="hideTooltip()"><strong>Current Inventory <br>(CI)</strong></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material used.');return false" onmouseout="hideTooltip()"><b>Used(U)</a></b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material wasted.');return false" onmouseout="hideTooltip()"><b>Wasted(W)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total used material (Used + Wasted)');return false" onmouseout="hideTooltip()"><b>Total Used<br/>(TU=U+W)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total used material (Used + Wasted)');return false" onmouseout="hideTooltip()"><b>Remaining Inv.<br/>(CI - TU)</b></span></td>
		<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Status');return false" onmouseout="hideTooltip()"><b>Status</b></span></td>
		<td align="center"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Deplete the current material');return false" onmouseout="hideTooltip()"><b>Deplete</b></span></td>
		
						</tr>
						<?php $this->assign('raw_mat_count', 0); ?>
						<?php $this->assign('pack_mat_count', 0); ?>
						<?php $this->assign('label_mat_count', 0); ?>
						<?php $this->assign('row_count', 0); ?>
						<?php $this->assign('checkMaterialChange', 0); ?>
						
						<?php $_from = $this->_tpl_vars['batch_mat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['batch_material']):
?>
						<?php if ($this->_tpl_vars['batch_material']['material_type'] == 'P' && $this->_tpl_vars['pack_mat_count'] == 0): ?>	
						<tr bgcolor="#cc99ff">
							<td colspan="13"><b>Packaging Materials</b></td>
						</tr>
						<?php $this->assign('pack_mat_count', $this->_tpl_vars['pack_mat_count']+1); ?>
						<?php elseif (( $this->_tpl_vars['batch_material']['material_type'] == 'R' || $this->_tpl_vars['batch_material']['material_type'] == 'G' ) && $this->_tpl_vars['raw_mat_count'] == 0): ?>
						<tr bgcolor="#cc99ff">
							<td colspan="13"><b>Raw Materials</b></td>
						</tr>
						<?php $this->assign('raw_mat_count', $this->_tpl_vars['raw_mat_count']+1); ?>
						<?php elseif ($this->_tpl_vars['batch_material']['material_type'] == 'L' && $this->_tpl_vars['label_mat_count'] == 0): ?>
						<tr bgcolor="#cc99ff">
							<td colspan="13"><b>Label Materials</b></td>
						</tr>
						<?php $this->assign('label_mat_count', $this->_tpl_vars['label_mat_count']+1); ?>
						<?php endif; ?>
						<?php if ($this->_tpl_vars['batch_material']['mat_code'] == 'N/A'): ?>
						<tr bgcolor="<?php echo $this->_tpl_vars['batch_material']['bgcolor']; ?>
">
							<td><input type="checkbox" name="rad_button[]" id="rad_button<?php echo $this->_tpl_vars['row_count']; ?>
" value="" disabled="true" onclick="return false"></td>
							<td style="text-align:right;">
								<?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 
								<?php echo $this->_tpl_vars['batch_material']['mat_master_id']; ?>

								<?php endif; ?>
							    <input type="hidden" value="<?php echo $this->_tpl_vars['batch_material']['mat_master_id']; ?>
" id="mat_master_id<?php echo $this->_tpl_vars['row_count']; ?>
" name="mat_master_id<?php echo $this->_tpl_vars['row_count']; ?>
">

							    <input type="hidden" name="scf<?php echo $this->_tpl_vars['row_count']; ?>
" id="scf<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php if ($this->_tpl_vars['batch_material']['specific_gravity'] > 0): ?><?php echo $this->_tpl_vars['batch_material']['specific_gravity']; ?>
<?php else: ?><?php echo $this->_tpl_vars['batch_material']['conversion_factor']; ?>
<?php endif; ?>" />

							</td>
							<td>
							    <input type="hidden" name="material_type<?php echo $this->_tpl_vars['row_count']; ?>
" id="material_type<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['material_type']; ?>
" />
							    <?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 
							    <?php echo ((is_array($_tmp=$this->_tpl_vars['batch_material']['mat_name'])) ? $this->_run_mod_handler('wordwrap', true, $_tmp, 40, "<br/>") : smarty_modifier_wordwrap($_tmp, 40, "<br/>")); ?>

							    &nbsp;<a href="../uploads/files/back_label/<?php echo $this->_tpl_vars['batch_material']['pdf_path']; ?>
" target="_blank">
								<?php if ($this->_tpl_vars['batch_material']['pdf_path']): ?> (<?php echo $this->_tpl_vars['batch_material']['revision_no']; ?>
)<?php endif; ?></a>
							    <?php endif; ?>
							</td>
							<td nowrap="true" style="text-align:right;">
							<?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 
								<input type="text" name="bom_qty_per_item<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item']; ?>
"  readonly="" size="9" style="text-align:right;"/>
								<input type="hidden" name="bom_qty_per_item_hidden<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item_hidden<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item']; ?>
"  size="9"/>
								<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
										<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
											<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

										<?php endif; ?>
								<?php endfor; endif; ?>
							<?php endif; ?>
							<?php 
							  // $myvar = $this->get_template_vars('batch_material'); print_r($myvar);
							 ?>
							</td>
							<td style="text-align:right;">N/A</td>
							<td><?php if ($this->_tpl_vars['batch_material']['po_number'] != ''): ?><a href="../purchaseorder/po_edit.php?po_id=<?php echo $this->_tpl_vars['batch_material']['po_id']; ?>
&vendor_id=<?php echo $this->_tpl_vars['batch_material']['vendor_id']; ?>
" target="_BLANK"><?php echo $this->_tpl_vars['batch_material']['po_number']; ?>
</a><?php else: ?>N/A<?php endif; ?></td>
							<td style="text-align:right;">N/A<input type="hidden" value="" id="mat_code<?php echo $this->_tpl_vars['row_count']; ?>
" name="mat_code<?php echo $this->_tpl_vars['row_count']; ?>
"></td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;">N/A</td>
							<td style="text-align:right;"><?php echo $this->_tpl_vars['batch_material']['qc_status_lable']; ?>
</td>
							<td style="text-align:center;">N/A</td>
						</tr>
						<?php else: ?>
							<?php if ($this->_tpl_vars['batch_material']['total_available'] > 0): ?>
							<tr bgcolor="<?php echo $this->_tpl_vars['batch_material']['bgcolor']; ?>
" id="<?php echo $this->_tpl_vars['row_count']; ?>
" <?php if ($this->_tpl_vars['batch_material']['short_or_excess'] <= 0 && $this->_tpl_vars['batch_material']['record_exist'] == 'Y' && $this->_tpl_vars['error_str'] != ''): ?>style='background-color:red'<?php endif; ?>>
								<td>
								<input type="checkbox" <?php echo $this->_tpl_vars['batch_material']['material_qc_pending']; ?>
 name="rad_button<?php echo $this->_tpl_vars['row_count']; ?>
" id="rad_button<?php echo $this->_tpl_vars['row_count']; ?>
" class="<?php echo $this->_tpl_vars['batch_material']['mat_master_id']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>
" onclick="return false" <?php if ($this->_tpl_vars['batch_material']['record_exist'] == 'Y'): ?>checked='true'<?php endif; ?> />
								<?php if ($this->_tpl_vars['batch_material']['reason'] != ''): ?>
								    <a href="javascript:openReason(<?php echo $this->_tpl_vars['row_count']; ?>
)">Reason</a>
								<?php endif; ?>
								<input type="hidden" id="reasontoselect<?php echo $this->_tpl_vars['row_count']; ?>
" name="reasontoselect<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['reason']; ?>
" />
								<input type="hidden" name="label_category<?php echo $this->_tpl_vars['row_count']; ?>
" id="label_category<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['mcmid']; ?>
"></td>
								<td style="text-align:right;">
									<?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 
									<?php echo $this->_tpl_vars['batch_material']['mat_master_id']; ?>

									<?php endif; ?>
									<input type="hidden" name="mat_master_id<?php echo $this->_tpl_vars['row_count']; ?>
" id="mat_master_id<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['mat_master_id']; ?>
" />

<input type="hidden" name="scf<?php echo $this->_tpl_vars['row_count']; ?>
" id="scf<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php if ($this->_tpl_vars['batch_material']['specific_gravity'] > 0): ?><?php echo $this->_tpl_vars['batch_material']['specific_gravity']; ?>
<?php else: ?><?php echo $this->_tpl_vars['batch_material']['conversion_factor']; ?>
<?php endif; ?>" />

								</td>
								<td nowrap="true">
								<input type="hidden" name="material_type<?php echo $this->_tpl_vars['row_count']; ?>
" id="material_type<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['material_type']; ?>
" />
								<?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 
									<?php echo ((is_array($_tmp=$this->_tpl_vars['batch_material']['mat_name'])) ? $this->_run_mod_handler('wordwrap', true, $_tmp, 40, "<br/>") : smarty_modifier_wordwrap($_tmp, 40, "<br/>")); ?>
&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/<?php echo $this->_tpl_vars['batch_material']['pdf_path']; ?>
')">
									<?php if ($this->_tpl_vars['batch_material']['pdf_path']): ?> (<?php echo $this->_tpl_vars['batch_material']['revision_no']; ?>
)<?php endif; ?></a>
								<?php endif; ?>
								<input type="hidden" name="mat_name<?php echo $this->_tpl_vars['row_count']; ?>
" id="mat_name<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['mat_name']; ?>
" />
								</td>
								<td nowrap="true" style="text-align:right;">
								<?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 
									<input type="text" name="bom_qty_per_item<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item']; ?>
"  readonly="" size="9" style="text-align:right;"/>
									<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
										<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
											<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

										<?php endif; ?>
									<?php endfor; endif; ?>
								<?php else: ?>
								<input type="hidden" name="bom_qty_per_item<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item']; ?>
" />
								<?php endif; ?>
									<input type="hidden" name="bom_qty_per_item_hidden<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item_hidden<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item_hidden']; ?>
"/>
									<input type="hidden" name="bom_qty_per_item_unit<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item_unit<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']; ?>
" size="9"/>
									
									<input type="hidden" name="bom_qty_per_item_unit_name<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item_unit_name<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item_unit_name']; ?>
"  readonly="" />
									<input type="hidden" name="bom_qty_per_item_unit_type<?php echo $this->_tpl_vars['row_count']; ?>
" id="bom_qty_per_item_unit_type<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item_unit_type']; ?>
"  readonly="" />
								
								</td>
								<td nowrap="true" style="text-align:right;">
								<?php if ($this->_tpl_vars['checkMaterialChange'] != $this->_tpl_vars['batch_material']['mat_master_id']): ?> 	
									<input type="text" name="qty_to_run_batch<?php echo $this->_tpl_vars['row_count']; ?>
" id="qty_to_run_batch<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php if ($this->_tpl_vars['batch_material']['qty_to_run_batch'] == ""): ?><?php $this->assign('qty_to_run_batch', $this->_tpl_vars['batch_material']['bom_qty_per_item']*$this->_tpl_vars['basic_info']['item_qty']); ?><?php echo $this->_tpl_vars['qty_to_run_batch']; ?>
<?php else: ?><?php echo $this->_tpl_vars['batch_material']['qty_to_run_batch']; ?>
<?php endif; ?>" readonly="" size="10" style="text-align:right;" />&nbsp;
									<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
										<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
											<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

										<?php endif; ?>
									<?php endfor; endif; ?>
								<?php else: ?>
								<input type="hidden" name="qty_to_run_batch<?php echo $this->_tpl_vars['row_count']; ?>
" id="qty_to_run_batch<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php if ($this->_tpl_vars['batch_material']['qty_to_run_batch'] == ""): ?><?php $this->assign('qty_to_run_batch', $this->_tpl_vars['batch_material']['bom_qty_per_item']*$this->_tpl_vars['basic_info']['item_qty']); ?><?php echo $this->_tpl_vars['qty_to_run_batch']; ?>
<?php else: ?><?php echo $this->_tpl_vars['batch_material']['qty_to_run_batch']; ?>
<?php endif; ?>"/>	
								<?php endif; ?>
								<input type="hidden" name="qty_to_run_batch_unit<?php echo $this->_tpl_vars['row_count']; ?>
" id="qty_to_run_batch_unit<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']; ?>
"/>
								
								</td>
								<td>
								<a class="thickbox" href="../batch_production/batch_material_usage.php?material_code=<?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>
&amp;batch_id=<?php echo $this->_tpl_vars['basic_info']['pbid']; ?>
&amp;batch_code=<?php echo $this->_tpl_vars['basic_info']['batch_code']; ?>
&amp;material_receive_id=<?php echo $this->_tpl_vars['batch_material']['mrid']; ?>
&amp;material_id=<?php echo $this->_tpl_vars['batch_material']['material_master_id']; ?>
&amp;delivery_id=<?php echo $this->_tpl_vars['batch_material']['delivery_receiver_id']; ?>
&amp;height=250&amp;width=400">
								<?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>

								</a>&nbsp;
								<a title="Unit Conversion Calculator" onclick="window.open('../unit_conversion/unit_calculator.php?material_code=<?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>
&fromQty=<?php echo $this->_tpl_vars['batch_material']['total_available']; ?>
&fromMaterialUnit=<?php echo $this->_tpl_vars['batch_material']['inventory_qty_unit']; ?>
&specific_gravity=<?php echo $this->_tpl_vars['batch_material']['specific_gravity']; ?>
&toMaterialUnit=<?php echo $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']; ?>
','unitCalculator','width=500,height=250')"><img src="../uploads/images/calculator.png" /></a>
								<input type="hidden" name="mat_code<?php echo $this->_tpl_vars['row_count']; ?>
" id="mat_code<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>
" /></td>
								<td style="text-align:right;"><?php echo $this->_tpl_vars['batch_material']['total_available']; ?>
<input type="hidden" name="inventory_qty<?php echo $this->_tpl_vars['row_count']; ?>
" id="inventory_qty<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['total_available']; ?>
" size="11" />&nbsp;
								<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
								<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
								<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

								<?php endif; ?>
								<?php endfor; endif; ?>
								<input type="hidden" name="total_available<?php echo $this->_tpl_vars['row_count']; ?>
" id="total_available<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['total_available']; ?>
"  size="9"/>
								<input type="hidden" name="inv_unit_type<?php echo $this->_tpl_vars['row_count']; ?>
" id="inv_unit_type<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['inv_unit_type']; ?>
"  size="9"/>
								<input type="hidden" name="inventory_unitType<?php echo $this->_tpl_vars['row_count']; ?>
" id="inventory_unitType<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo $this->_tpl_vars['batch_material']['inventory_unitType']; ?>
"  size="9"/>
								</td>
								<td style="text-align:right;">
									<input type="text" <?php echo $this->_tpl_vars['batch_material']['material_qc_pending']; ?>
 name="used_qty<?php echo $this->_tpl_vars['row_count']; ?>
" id="used_qty<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['batch_material']['used_qty'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%.3f") : smarty_modifier_string_format($_tmp, "%.3f")); ?>
" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity(<?php echo $this->_tpl_vars['row_count']; ?>
,event);" />&nbsp;
									<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
									<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
									<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

									<?php endif; ?>
									<?php endfor; endif; ?>
								</td>
								<td style="text-align:right;">
									<input type="text" <?php echo $this->_tpl_vars['batch_material']['material_qc_pending']; ?>
 name="wasted_qty<?php echo $this->_tpl_vars['row_count']; ?>
" id="wasted_qty<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['batch_material']['wasted_qty'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%.3f") : smarty_modifier_string_format($_tmp, "%.3f")); ?>
" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity(<?php echo $this->_tpl_vars['row_count']; ?>
,event);" />&nbsp;
									<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
									<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
									<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

									<?php endif; ?>
									<?php endfor; endif; ?>
								</td>
								
								<td nowrap="true" style="text-align:right;">
									<input type="text" <?php echo $this->_tpl_vars['batch_material']['material_qc_pending']; ?>
 name="total_used_qty<?php echo $this->_tpl_vars['row_count']; ?>
" id="total_used_qty<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['batch_material']['total_used_qty'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%.3f") : smarty_modifier_string_format($_tmp, "%.3f")); ?>
" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity(<?php echo $this->_tpl_vars['row_count']; ?>
,event);" readonly />&nbsp;
									<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
									<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
									<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

									<?php endif; ?>
									<?php endfor; endif; ?>
								</td>
								<td nowrap="true" style="text-align:right;">
									<input type="text" <?php echo $this->_tpl_vars['batch_material']['material_qc_pending']; ?>
 name="total_remaining_qty<?php echo $this->_tpl_vars['row_count']; ?>
" id="total_remaining_qty<?php echo $this->_tpl_vars['row_count']; ?>
" value="<?php echo ((is_array($_tmp=$this->_tpl_vars['batch_material']['total_remaining_qty'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%.3f") : smarty_modifier_string_format($_tmp, "%.3f")); ?>
" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity(<?php echo $this->_tpl_vars['row_count']; ?>
,event);" readonly />&nbsp;
									<?php unset($this->_sections['unit']);
$this->_sections['unit']['name'] = 'unit';
$this->_sections['unit']['loop'] = is_array($_loop=$this->_tpl_vars['units']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['unit']['show'] = true;
$this->_sections['unit']['max'] = $this->_sections['unit']['loop'];
$this->_sections['unit']['step'] = 1;
$this->_sections['unit']['start'] = $this->_sections['unit']['step'] > 0 ? 0 : $this->_sections['unit']['loop']-1;
if ($this->_sections['unit']['show']) {
    $this->_sections['unit']['total'] = $this->_sections['unit']['loop'];
    if ($this->_sections['unit']['total'] == 0)
        $this->_sections['unit']['show'] = false;
} else
    $this->_sections['unit']['total'] = 0;
if ($this->_sections['unit']['show']):

            for ($this->_sections['unit']['index'] = $this->_sections['unit']['start'], $this->_sections['unit']['iteration'] = 1;
                 $this->_sections['unit']['iteration'] <= $this->_sections['unit']['total'];
                 $this->_sections['unit']['index'] += $this->_sections['unit']['step'], $this->_sections['unit']['iteration']++):
$this->_sections['unit']['rownum'] = $this->_sections['unit']['iteration'];
$this->_sections['unit']['index_prev'] = $this->_sections['unit']['index'] - $this->_sections['unit']['step'];
$this->_sections['unit']['index_next'] = $this->_sections['unit']['index'] + $this->_sections['unit']['step'];
$this->_sections['unit']['first']      = ($this->_sections['unit']['iteration'] == 1);
$this->_sections['unit']['last']       = ($this->_sections['unit']['iteration'] == $this->_sections['unit']['total']);
?>
									<?php if ($this->_tpl_vars['units'][$this->_sections['unit']['index']]['id'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit'] || $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name'] == $this->_tpl_vars['batch_material']['bom_qty_per_item_unit']): ?>
									<?php echo $this->_tpl_vars['units'][$this->_sections['unit']['index']]['name']; ?>

									<?php endif; ?>
									<?php endfor; endif; ?>
								</td>
								<td align="center">
									<?php echo $this->_tpl_vars['batch_material']['qc_status_lable']; ?>

								</td>
								<td align="center">
									<?php if ($this->_tpl_vars['batch_material']['total_available'] <= 0): ?>
									Depleted
									<?php else: ?>
										<?php if ($this->_tpl_vars['batch_material']['material_qc_pending'] == ""): ?>
										<input type="checkbox" name="consumed_material[]" value="<?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>
" title="Check this box to consume material <?php echo $this->_tpl_vars['batch_material']['mat_code']; ?>
"/>
										<?php else: ?>
										N/A
										<?php endif; ?>
									<?php endif; ?>
								</td>
							</tr>
							<?php $this->assign('checkMaterialChange', $this->_tpl_vars['batch_material']['mat_master_id']); ?>
							<?php endif; ?>
						<?php endif; ?>
						<?php $this->assign('row_count', $this->_tpl_vars['row_count']+1); ?>
						
						<?php endforeach; endif; unset($_from); ?>
						
						<input type="text" name="number_of_row" id="number_of_row" value="<?php echo $this->_tpl_vars['row_count']; ?>
" style="visibility: hidden;"/>
						<input type="text" name="back_number_of_row" id="back_number_of_row" value="" style="visibility: hidden" />
						<input type="text" name="back_room" id="back_room" value="" style="visibility: hidden;"/>
						<input type="text" name="back_from_date" id="back_from_date" value="" style="visibility: hidden;"/>
						<input type="text" name="back_to_date" id="back_to_date" value="" style="visibility: hidden;"/>
						<input type="text" name="back_processing_line_id" id="back_processing_line_id" value="" style="visibility: hidden;"/>
						<input type="text" name="back_qty_per_pallet" id="back_qty_per_pallet" value="" style="visibility: hidden;"/>
						<input type="text" name="back_generalNote" id="back_generalNote" value="" style="visibility: hidden;"/>
					</table>
					<?php endif; ?>
					</div>
				</fieldset>
				<br>
				<fieldset><legend>Final Material List</legend>
					<div><table width="100%" cellpadding="0" cellspacing="0">
						<tr>
							<td id="short_mat_list_id" align="center">&nbsp;</td>
						</tr>
					</table></div>
				</fieldset>
				<?php if ($_REQUEST['batch_id']): ?>
				<script language="JavaScript">
					waitAndShowLoadingImage('short_mat_list','short_mat_list_id');
				</script>
				<?php endif; ?>
				<fieldset>
					<legend>Process Room Scheduling Check</legend>
					<table width="100%">
					<tr>
						<td width="100%"><table width="100%">
						<tr>
							<td colspan="2" class="txt_under_td"> Process Room Location:
							<select name="room_id" id="room_id" <?php if ($this->_tpl_vars['batch_status_completed'] == '5'): ?>disabled="disabled"<?php endif; ?>>
								<option value="">Select Room</option>
	<?php $_from = $this->_tpl_vars['inventory_room']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['inventory_room'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['inventory_room']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['k']):
        $this->_foreach['inventory_room']['iteration']++;
?>
		<option value="<?php echo $this->_tpl_vars['k']['id']; ?>
" <?php if ($this->_tpl_vars['k']['id'] == $this->_tpl_vars['sql_batch_room']['room_id']): ?>selected<?php endif; ?>>&nbsp;<?php echo $this->_tpl_vars['k']['room_name']; ?>
</option>
	<?php endforeach; endif; unset($_from); ?>
							</select>
							<?php if ($this->_tpl_vars['batch_status_completed'] != '5'): ?>
							&nbsp;&nbsp;<a href="../ajax/batch_processing.php?action_type=all_room_location&TB_iframe=true&height=400&width=700&keepThis=true" class="thickbox">LookUp</a><?php endif; ?></td>
							<td class="txt_under_td">
								 Processing Line:
							<select name="processing_line_id" id="processing_line_id" <?php if ($this->_tpl_vars['batch_status_completed'] == '5'): ?>disabled="disabled"<?php endif; ?>>
								<option value="">Select Line</option>
	<?php $_from = $this->_tpl_vars['processing_line']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['processing_line'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['processing_line']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['k']):
        $this->_foreach['processing_line']['iteration']++;
?>
		<option value="<?php echo $this->_tpl_vars['k']['id']; ?>
" <?php if ($this->_tpl_vars['k']['id'] == $this->_tpl_vars['sql_batch_room']['processing_line_id']): ?>selected<?php endif; ?>>&nbsp;<?php echo $this->_tpl_vars['k']['name']; ?>
</option>
	<?php endforeach; endif; unset($_from); ?>
							</select>
								
							</td>
							<td class="txt_under_td">
								Qty per Pallet : <input type="text" name="qty_per_pallet" id="qty_per_pallet" maxlength="7" onkeyup="javascript: return calculate_pallet_tags();" value="<?php if ($this->_tpl_vars['sql_batch_room']['qty_per_pallet'] == 0): ?><?php if (isset ( $this->_tpl_vars['basic_info']['item_qty'] )): ?><?php echo $this->_tpl_vars['basic_info']['item_qty']; ?>
<?php else: ?>1<?php endif; ?><?php else: ?><?php echo $this->_tpl_vars['sql_batch_room']['qty_per_pallet']; ?>
<?php endif; ?>" />
								No. of Tags : <input type="text" name="no_of_tags" id="no_of_tags" value="<?php if ($this->_tpl_vars['sql_batch_room']['no_of_tags'] == 0): ?>1<?php else: ?><?php echo $this->_tpl_vars['sql_batch_room']['no_of_tags']; ?>
<?php endif; ?>" readonly="true"/>
								<input type="button" onclick="javascript: return print_pallet_tags();" value="Print Pallet Tag" />
							</td>
						</tr>
						<tr>
							<td width="281" class="txt_under_td">From Date:
							<input <?php if ($this->_tpl_vars['batch_status_completed'] == '5'): ?>readonly="readonly"<?php endif; ?> name="schedule_start_time" id="schedule_start_time" value="<?php if ($this->_tpl_vars['sql_batch_room']['schedule_start_time']): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['sql_batch_room']['schedule_start_time'])) ? $this->_run_mod_handler('date_format', true, $_tmp, '%m-%d-%Y') : smarty_modifier_date_format($_tmp, '%m-%d-%Y')); ?>
 <?php echo $this->_tpl_vars['am']; ?>
<?php endif; ?>" type="text" class="" size="15" <?php if ($this->_tpl_vars['batch_status_completed'] != '5'): ?>onfocus="javascript:showCalendar('schedule_start_time','schedule_start_time');"<?php endif; ?>/><?php if ($this->_tpl_vars['batch_status_completed'] != '5'): ?><a href="#" onClick="javascript:showCalendar('schedule_start_time','button1');"  onmouseover="javascript:showCalendar('schedule_start_time','button1')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button1" alt="Click Here to Pick up the date" /></a><?php endif; ?>				
							</td>
							<td width="289" class="txt_under_td">To Date:<input name="schedule_end_time" id="schedule_end_time" value="<?php if ($this->_tpl_vars['sql_batch_room']['schedule_end_time']): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['sql_batch_room']['schedule_end_time'])) ? $this->_run_mod_handler('date_format', true, $_tmp, '%m-%d-%Y') : smarty_modifier_date_format($_tmp, '%m-%d-%Y')); ?>
 <?php echo $this->_tpl_vars['pm']; ?>
<?php endif; ?>" type="text" class="textarea_text" size="15" <?php if ($this->_tpl_vars['batch_status_completed'] == '5'): ?>readonly="readonly"<?php endif; ?> <?php if ($this->_tpl_vars['batch_status_completed'] != '5'): ?>onfocus="javascript:showCalendar('schedule_end_time','schedule_end_time');"<?php endif; ?>/><?php if ($this->_tpl_vars['batch_status_completed'] != '5'): ?><a href="#" onClick="showCalendar('schedule_end_time','button2');" onmouseover="showCalendar('schedule_end_time','button2')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="button2" alt="Click Here to Pick up the date" /></a><?php endif; ?></td>
						</tr>
					</table></td>
					<td width="38%">&nbsp;</td>
				</tr>
			</table>
		</fieldset>
		<fieldset>
		<table width="100%">
			<tr>
				<td align="center"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
			</tr>
		</table>
		<br />
		<fieldset>
			<legend>Action</legend>
			<table width="100%">
				<tr>
					<td width="45%" align="right">
<input type="button" id="btnValidate" name="btnValidate" value=" Validate " onClick="javascript: return recalculate_form();">
					<?php if ($_REQUEST['batch_id']): ?>
						<input type="button" name="btnCancel" value=" Cancel Batch" onclick="javascript: unbind_event();cancel_form();" />
						<input type="button" name="btnEdit" value=" Save " onclick="javascript: unbind_event();return edit_form();" />
						<input type="button" name="btnFinish" id="btnFinish" value=" Finish " onclick="javascript: unbind_event();plan_batch_check();">
					<?php else: ?>
						<input type="button" id="btnMat" name="btnMat" value=" Save " onClick="javascript: unbind_event();return submit_form();">
						<img id="load_plan_n_save" src="../templates/images/ajax_loader_batch.gif" style="display: none;">
					<?php endif; ?>
					</td><td width="55%" align="left"></td>
				</tr>
			</table>
		</fieldset>
	</fieldset>
	</td>
</tr>
</table>
<input id="all_batch_codes" type="hidden" value="<?php echo $this->_tpl_vars['all_batch_codes']; ?>
" />
</form>
<?php $this->_smarty_vars['capture']['planeBatch'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['planeBatch'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>