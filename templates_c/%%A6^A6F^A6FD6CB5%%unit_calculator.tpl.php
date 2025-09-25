<?php /* Smarty version 2.6.18, created on 2016-06-07 09:08:42
         compiled from unit/unit_calculator.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'wordwrap', 'unit/unit_calculator.tpl', 30, false),)), $this); ?>
<html>
	
<head>
	<title><?php echo $this->_tpl_vars['title']; ?>
</title>
<?php echo '
<style type="text/css">
	body, table{
	font-size: 12px;
	font-family: Verdana, Geneva, sans-serif;
	}
</style>
	<script language="JavaScript">
		
	</script>
'; ?>

	</head>
	<body>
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
					<?php if ($this->_tpl_vars['material_code']): ?>
					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr><td align="left" width="20%" valign="top"><strong>Material Code </strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top"><?php echo $this->_tpl_vars['material_code']; ?>
</td></tr>
						<tr><td align="left" width="20%" valign="top"><strong>Material Name </strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top"><?php echo ((is_array($_tmp=$this->_tpl_vars['material_name'])) ? $this->_run_mod_handler('wordwrap', true, $_tmp, 50, "<br/>") : smarty_modifier_wordwrap($_tmp, 50, "<br/>")); ?>
</td></tr>
					</table>
					<?php endif; ?>
					<?php if ($this->_tpl_vars['error_msg']): ?>
					<center><span style="color:red"><?php echo $this->_tpl_vars['error_msg']; ?>
</span></center>
					<?php endif; ?>
					<form name="frmUnitCalculator" id="frmUnitCalculator" action="<?php echo $_SERVER['PHP_SELF']; ?>
" method="post">
					<table align="center" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td align="left"><strong>From Quantity :</strong></td>
							<td align="left"><input name="fromQty" id="fromQty" type="text" value="<?php echo $this->_tpl_vars['fromQty']; ?>
"/></td>
							<td align="left">
								<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','name' => 'fromMaterialUnit','index' => $this->_tpl_vars['fromMaterialUnit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
						</tr>
						<tr>
							<td align="left"><strong>Specific Gravity :</strong></td>
							<td align="left"><input name="specific_gravity" id="specific_gravity" type="text" size="3" value="<?php if ($this->_tpl_vars['specific_gravity']): ?><?php echo $this->_tpl_vars['specific_gravity']; ?>
<?php else: ?>1<?php endif; ?>"/></td>
							<td align="left">Conversion Factor :<input name="conversion_factor" id="conversion_factor" type="text" size="3" value="<?php if ($this->_tpl_vars['conversion_factor']): ?><?php echo $this->_tpl_vars['conversion_factor']; ?>
<?php else: ?>0<?php endif; ?>"/></td>
						</tr>
						<tr>
							<td align="left"><strong>To Quantity :</strong></td>
							<td align="left"><strong><input name="toQty" id="toQty" type="text" value="<?php echo $this->_tpl_vars['toQty']; ?>
" /></strong></td>
							<td align="left">
								<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','name' => 'toMaterialUnit','index' => $this->_tpl_vars['toMaterialUnit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right"><input name="btnCalculate" id="toQty" type="submit" value="Calculate" /></td>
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
</body>
</html>