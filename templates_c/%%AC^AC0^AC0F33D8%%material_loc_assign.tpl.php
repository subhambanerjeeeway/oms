<?php /* Smarty version 2.6.18, created on 2016-06-06 13:58:48
         compiled from material/material_loc_assign.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'wordwrap', 'material/material_loc_assign.tpl', 94, false),)), $this); ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php ob_start(); ?>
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
	</script>
'; ?>

<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset style="padding-top:3px;">
					<legend><?php echo $this->_tpl_vars['title']; ?>
</legend>
					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr><td align="left" width="20%" valign="top"><strong>Material Code</strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top"><?php echo $this->_tpl_vars['material_code']; ?>
</td></tr>
						<tr><td align="left" width="20%" valign="top"><strong>Material Name</strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top"><?php echo ((is_array($_tmp=$this->_tpl_vars['material_name'])) ? $this->_run_mod_handler('wordwrap', true, $_tmp, 50, "<br/>") : smarty_modifier_wordwrap($_tmp, 50, "<br/>")); ?>
</td></tr>
					</table>
			
					<form name="frmMaterialAssign" id="frmMaterialAssign" action="<?php echo $_SERVER['PHP_SELF']; ?>
" method="post">
					<input type="hidden" name="mode" value="<?php echo $this->_tpl_vars['mode']; ?>
" />
					<input type="hidden" name="qcid" value="<?php echo $this->_tpl_vars['qcid']; ?>
" />
					<input type="hidden" name="cid_prev" value="<?php echo $this->_tpl_vars['cid_prev']; ?>
" />
					<?php if ($this->_tpl_vars['batch_id']): ?>
					  <input type="hidden" name="batch_id" value="<?php echo $this->_tpl_vars['batch_id']; ?>
" />
					<?php endif; ?>
					<input type="hidden" name="material_code" value="<?php echo $this->_tpl_vars['material_code']; ?>
" />
					<input type="hidden" name="return_url" id="return_url" value="<?php echo $this->_tpl_vars['return_url']; ?>
">
					<input type="hidden" name="page" id="page" value="<?php if ($this->_tpl_vars['page'] != ''): ?><?php echo $this->_tpl_vars['page']; ?>
<?php else: ?>1<?php endif; ?>">
						

					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td width="20%" align="left" class="head"><strong>Room</strong></td>
							<td width="1%" align="center" class="head"><strong>:</strong></td>
							<td width="12%" align="left" class="head">
								<select name="roomid" id="roomid" onchange="javascript:populateLocationLoading(this.value)">
									<option value="">select Room</option>
									<?php $_from = $this->_tpl_vars['inventory_room']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['inventory_room'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['inventory_room']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['k']):
        $this->_foreach['inventory_room']['iteration']++;
?>
										<option value="<?php echo $this->_tpl_vars['k']['id']; ?>
" <?php if ($this->_tpl_vars['k']['id'] == $this->_tpl_vars['roomid']): ?>selected<?php endif; ?>>&nbsp;<?php echo $this->_tpl_vars['k']['room_name']; ?>
</option>
									<?php endforeach; endif; unset($_from); ?>
								</select>
							</td>
							<td align="left" width="35%" id="roomPopulationId">
							<?php if ($this->_tpl_vars['mode'] == 'edit_location'): ?>
								<select name="cid[]" id="cid[]" multiple="multiple">
									<?php $_from = $this->_tpl_vars['inventory_cell']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['inventory_cell'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['inventory_cell']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['col']):
        $this->_foreach['inventory_cell']['iteration']++;
?>
									<option value="<?php echo $this->_tpl_vars['col']['id']; ?>
" <?php $_from = $this->_tpl_vars['selected_inventory_cell']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['sel_cell']):
?>	<?php if ($this->_tpl_vars['col']['id'] == $this->_tpl_vars['sel_cell']['id']): ?>selected<?php endif; ?> <?php endforeach; endif; unset($_from); ?>>&nbsp;<?php echo $this->_tpl_vars['col']['loc_id_num']; ?>
&nbsp;</option>
									<?php endforeach; endif; unset($_from); ?>
								</select>
							<?php endif; ?>
							</td>
							<td <?php if ($this->_tpl_vars['mode'] == 'edit_location'): ?> width="16%" <?php else: ?> width="32%" <?php endif; ?> align="left" class="head" <?php if ($this->_tpl_vars['mode'] == 'edit_location'): ?> colspan="2" <?php else: ?> colspan="3" <?php endif; ?>><input type="button" name="material_assign" id="material_assign" value=" Assign " onclick="javascript: return checkRoomField()"></td>
							<?php if ($this->_tpl_vars['mode'] == 'edit_location'): ?>
							<td width="16%" align="left" class="head" colspan="3">
							<input type="button" name="material_assign" id="material_assign" value=" Un-assign " onclick="javascript: un_assign_location('')">
							</td>
							<?php endif; ?>
						</tr>
						<tr>
							<td align="center" style="color: #0066FF; padding-top: 10px;" colspan="6">Hint : Hold [ctrl + click] to select multiple locations</td>
						</tr>
					</table>
					</form>
				</fieldset> 
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>
<?php $this->_smarty_vars['capture']['room_rack'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['room_rack'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>