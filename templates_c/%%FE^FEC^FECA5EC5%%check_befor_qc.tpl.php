<?php /* Smarty version 2.6.18, created on 2016-06-28 09:06:13
         compiled from shipments/check_befor_qc.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'shipments/check_befor_qc.tpl', 35, false),)), $this); ?>
<?php echo '
<script languagee="javascript">
function go_to(mat_code,action_val)
{
if(action_val=="all")
	location.href=\'qc_status.php?code=\'+mat_code+\'&create=1\';
if(action_val=="CN")
{
	 var qcid =document.getElementById("qcId").value;
	conf=confirm("Are you sure to Cancel Old QC and start new?");
	if(conf==true)
		location.href=\'qc.php?code=\'+mat_code+\'&qc_id=\'+qcid+\'&create=2\';
}
if(action_val=="KN")
{
	conf=confirm("Are you sure to Keep Old QC and start new?");
	if(conf==true)
		location.href=\'qc.php?code=\'+mat_code+\'&create=1\';

}
/*if(action_val=="all")
	location.href=\'qc_status.php?code=\'+mat_code+\'&create=1\';*/



}
</script>
'; ?>

<?php ob_start(); ?>
<form name="QC_check" action="#" method="post"  enctype="multipart/form-data" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="qcId" id="qcId" value="<?php echo $this->_tpl_vars['Qc_id']; ?>
" />
<?php $this->assign('qc_ids', ""); ?>
<?php $_from = $this->_tpl_vars['qc_details']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['qc1']):
?>
 <?php $this->assign('qc_ids', ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['qc_ids'])) ? $this->_run_mod_handler('cat', true, $_tmp, " #") : smarty_modifier_cat($_tmp, " #")))) ? $this->_run_mod_handler('cat', true, $_tmp, $this->_tpl_vars['qc1']['id']) : smarty_modifier_cat($_tmp, $this->_tpl_vars['qc1']['id']))); ?>
<?php endforeach; endif; unset($_from); ?>
<input type="hidden" name="last_id" value="<?php echo $this->_tpl_vars['last_id']; ?>
" />
	<table width="100%">
		<tr><td align="center">QC <?php echo $this->_tpl_vars['qc_ids']; ?>
 exists for material code <?php echo $this->_tpl_vars['material_code']; ?>
.<br>Would you like to ...</td></tr>
                <tr><td align="center"><table>
		<tr><td><input type="radio" name="radioCanceel_old_new" value="all" onclick="javascript: go_to('<?php echo $this->_tpl_vars['material_code']; ?>
','all');"></td><td>Go to existing QC.</td></tr>
		<tr><td><input type="radio" name="radioCanceel_old_new" value="CN" onclick="javascript: go_to('<?php echo $this->_tpl_vars['material_code']; ?>
','CN');"></td><td>Cancel Old QC and start new.</td></tr>
		<!--tr><td><input type="radio" name="radioCanceel_old_new" value="KN" onclick="javascript: go_to('<?php echo $this->_tpl_vars['material_code']; ?>
','KN');"></td><td>Keep Old QC and start new.</td></tr-->
		<tr><td><input type="radio" name="radioCanceel_old_new" value="back" onclick="javascript: history.go(-1);"></td><td>Go Back</td></tr>
		</table>
		</td></tr>

	</table>
</form>
<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>