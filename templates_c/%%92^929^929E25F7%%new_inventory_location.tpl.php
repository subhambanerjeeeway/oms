<?php /* Smarty version 2.6.18, created on 2017-01-01 12:09:47
         compiled from shipments/new_inventory_location.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
<style>
div.tile {
	height:10em;
}
.txtboxs{
	width:150px;
}
</style>
<script>
$(document).ready(function() {
$(\'#material_code\').bind(\'keypress\', function(e) {
	if(e.keyCode==13){
		submitprocess(\'Info\');
	}
});

$(\'#search_loc\').bind(\'keypress\', function(e) {
	if(e.keyCode==13){
		submitprocess(\'Add\');
	}
});
});
show_hide(5);
</script>

<style type="text/css">
	#roomlist li {display:inline;margin:10px;cursor: pointer;}
</style>
<script type="text/javascript">
	
	function del_loc(url)
	{
		var choice=confirm("Are you sure you want to remove the location ?");
		if(choice)
		{
			window.location=url;
		}
	}
	
	function submitprocess(val)
	{
		if(val=="Info"){
			
			document.getElementById("process").value = val;
			document.frm_new_inv_loc.submit();
			
		}
		else
		{
			if(document.getElementById("search_loc").value != "")
			{
				document.getElementById("process").value = val;
				document.frm_new_inv_loc.submit();
			}
			else
			{
				alert("Location cannot be left blank");
				document.getElementById("material_code").focus();
			}
			
		}	
	}
	
</script>
'; ?>

<center>
<form method="get" name="frm_new_inv_loc" id="frm_new_inv_loc">
<div>
	<?php if ($this->_tpl_vars['message']): ?>
	<fieldset style="width:480px;"><div style="color:red"><?php echo $this->_tpl_vars['message']; ?>
</div></fieldset>
	<?php endif; ?>
	<fieldset style="width:480px;"><legend>Material Info</legend>
		<table cellspacing="10" style="width:350px;">
			<tr>
				<td width="100px"><span style="color:red;">*</span>Material Code </td>
				<td>
				<div id="txtArea3">
			<input type="text" class="txtboxs" value="<?php echo $this->_tpl_vars['mat_info']['material_code']; ?>
" name="material_code" id="material_code" />
			</div></td>
			<td><input type="button" name="process_info" id="process_info" onclick="submitprocess('Info');" value="Info"/> </td>
				
			</tr>
			<tr>
				<td valign="top">Material Name </td>
				<td colspan="2"><?php echo $this->_tpl_vars['mat_info']['material_name']; ?>
</td>
			</tr>
			<tr>
				<td>Material ID </td>
				<td colspan="2"><?php echo $this->_tpl_vars['mat_info']['id']; ?>
</td>
			</tr>
			
			<tr>
				<td>Inventory Qty </td>
				<td colspan="2"><?php echo $this->_tpl_vars['planned_qty_detail']['converted_inventory_qty']; ?>
 <?php echo $this->_tpl_vars['planned_qty_detail']['convertedUnit']; ?>
</td>
			</tr>
			
			<tr>
				<td>Planned Qty </td>
				<td colspan="2"><?php echo $this->_tpl_vars['planned_qty_detail']['converted_planned_qty']; ?>
 <?php echo $this->_tpl_vars['planned_qty_detail']['convertedUnit']; ?>
</td>
			</tr>
			<?php if ($this->_tpl_vars['planned_qty_detail']['deficit_qty']): ?>
			<tr>
				<td colspan="2" align="center"><span style="color:red"> Stock deficit : <?php echo $this->_tpl_vars['planned_qty_detail']['deficit_qty']; ?>
 <?php echo $this->_tpl_vars['planned_qty_detail']['convertedUnit']; ?>
</span></td>
			</tr>
			<?php endif; ?>
		</table>
		<input type="hidden" name="process" value="<?php echo $this->_tpl_vars['process']; ?>
" id="process" />
	</fieldset>
	<fieldset style="width:480px;" <?php if (empty ( $this->_tpl_vars['mat_info']['id'] )): ?> disabled="disabled" <?php endif; ?>><legend>Location Assignment</legend>
	<table cellspacing="10">
		
		        <tr>
				<td><span style="color:red;">*</span>Location</td>
				<td>
				<input name="search_loc" id="search_loc" title="Tips : Use location format F101-A as F101A" required />
				<input style="margin-left: 50px;" type="button" name="process_add" id="process_add" value="Add" onclick="submitprocess('Add');" title="Assign a new location to the selected material.">
				</td>
			</tr>
			<tr>
				<td colspan="2">
					
				</td>
			</tr>
			<tr>
				<td colspan="2" align="center">
					<input type="button" name="process_submit" id="process_submit" value="Submit & Finish" title="Assign and finish adding location for the selected material." onclick="submitprocess('Submit');"/>
					<input type="reset" name="reset_form" id="reset_form" value="Cancel"/> 
				</td>
			</tr>
			
		</table>
		Fields with (<span style="color:red;">*</span>) cannot be left blank.
	</fieldset>
	
	<fieldset style="width:480px;" <?php if (empty ( $this->_tpl_vars['mat_info']['id'] )): ?> disabled="disabled" <?php endif; ?>><legend>Material Locations</legend>
		(Click on material location to remove them)
		<?php if ($this->_tpl_vars['mat_info']['material_code']): ?>
		<ul id="roomlist">
		<?php $_from = $this->_tpl_vars['selected_inventory_cell']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['inventory_cell']):
?>
		   <li><a onclick="del_loc('new_inventory_location.php?material_code=<?php echo $this->_tpl_vars['mat_info']['material_code']; ?>
&cell_id=<?php echo $this->_tpl_vars['inventory_cell']['id']; ?>
&process=remove_mat');"><?php echo $this->_tpl_vars['inventory_cell']['loc_id_num']; ?>
</a></li>
		<?php endforeach; endif; unset($_from); ?>
		</ul>
		<?php endif; ?>
	</fieldset>
</div></form>
</center>