<?php /* Smarty version 2.6.18, created on 2016-06-06 13:56:58
         compiled from home.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'config_load', 'home.tpl', 1, false),array('modifier', 'upper', 'home.tpl', 56, false),)), $this); ?>
<?php echo smarty_function_config_load(array('file' => 'config1.conf.txt'), $this);?>

<html>


<head>
	
	<title>
		<?php echo $this->_tpl_vars['title']; ?>
<?php echo $this->_tpl_vars['image_path']; ?>

	</title>
	
	<link href="<?php echo $this->_config[0]['vars']['css_path']; ?>
/main.css" rel="stylesheet" type="text/css" />
	<script type="text/javascript" src="<?php echo $this->_config[0]['vars']['js_calender']; ?>
/src/calendar.js"></script>


	<script type="text/javascript" src="<?php echo $this->_config[0]['vars']['js_calender']; ?>
/lang/calendar-en.js"></script>
	
	<link href="<?php echo $this->_config[0]['vars']['js_calender']; ?>
/themes/aqua.css" rel="stylesheet" type="text/css">
	<script src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/jquery.min.js" type="text/javascript" ></script>
	<link href="<?php echo $this->_config[0]['vars']['css_path']; ?>
/tooltip.css" rel="stylesheet" type="text/css" />
	<script src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/tooltip.js" type="text/javascript" ></script>
	<script language="JavaScript">
	jQuery.noConflict();
	</script>	

	<script src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/animatedcollapse.js" type="text/javascript" ></script>
	<script type="text/javascript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/thickbox.js"></script>
	<link rel="stylesheet" href="<?php echo $this->_config[0]['vars']['css_path']; ?>
/thickbox.css" type="text/css" media="screen" />

	<style>
#displaybox-ajax {
	z-index: 10000;
	
	background-color:#000000;
	position:fixed; top:0px; left:0px; width:100%; height:7%; color:#FFFFFF; text-align:center; vertical-align:middle;
}
</style>
</head>

<body "preloadImages('<?php echo $this->_config[0]['vars']['image_path']; ?>
/item.gif', '<?php echo $this->_config[0]['vars']['image_path']; ?>
/material.gif', '<?php echo $this->_config[0]['vars']['image_path']; ?>
/po.gif', '<?php echo $this->_config[0]['vars']['image_path']; ?>
/mr.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/qc.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/admin.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/item_hover.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/material_ho.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/po_hover.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/mr_hover.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/qc_hover.gif','<?php echo $this->_config[0]['vars']['image_path']; ?>
/admin_hover.gif')">
	
<noscript><meta http-equiv="refresh" content="2; URL=<?php echo $this->_config[0]['vars']['home']; ?>
/enable_javascript.php"></noscript>
<div id="displaybox-ajax" style="display: none;"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/ajax-loader(2).gif"><br>Please wait .....</div>
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">

<tr>
	<td align="center" valign="top"><input type="hidden" name="txtDiv" id="txtDiv" value="0"><?php if ($this->_tpl_vars['window_type'] == 1 || $_REQUEST['popup'] == '1'): ?>
	
	<?php else: ?>
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "customer/header.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
	<?php endif; ?>		
	</td>
</tr>
<!-- ***************** pathcrumb goes here*******************-->
<tr>
	<td height="30" valign="middle" align="left" style="padding-left:15px;">
			<b><?php echo ((is_array($_tmp=$this->_tpl_vars['bread'])) ? $this->_run_mod_handler('upper', true, $_tmp) : smarty_modifier_upper($_tmp)); ?>
</b>
	</td>
</tr>
<!-- ***********************path  crumb ends here****************-->
<?php if ($this->_tpl_vars['err_case']): ?>
<tr>

 <td align="center" valign="top">
 <?php if ($this->_tpl_vars['err_case']): ?>
  <script type="text/javascript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/fade-in-out.js"></script>
   <div id="fadeBlock" style="background-color:#fb7f70;width:100%;height:30px;text-align:center;">

     <table width="98%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr>
        <td align="center" valign="middle" style="padding-bottom:6px;" width="98%"><strong><?php echo $this->_tpl_vars['err_case']; ?>
</strong></td><td width="2%"><a href="#" onclick="javascript: document.getElementById('fadeBlock').style.display='none';">X</td>
      </tr>
    </table>
   </div>
   
 <?php endif; ?>
 </td>
</tr>
<?php endif; ?>
<tr>
	<td width="100%" align="left" valign="top" class="leftHead">
			<?php echo $this->_tpl_vars['title']; ?>

    </td>
</tr>
<tr>
	<td width="100%" height="100%" align="center" valign="top">
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "customer/main.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
    </td>
</tr>
<tr>
	<td align="center" valign="bottom">
			<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "customer/footer.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	</td>
</tr>
</table>	
</body>
</html>
<?php if ($this->_tpl_vars['err_case']): ?>
<script type="text/javascript">fade('fadeBlock');</script>
<?php endif; ?>