<?php /* Smarty version 2.6.18, created on 2016-06-06 14:36:40
         compiled from date.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'date.tpl', 4, false),)), $this); ?>
<?php if ($this->_tpl_vars['date'] == 0): ?>

<?php else: ?>
<?php echo ((is_array($_tmp=$this->_tpl_vars['date'])) ? $this->_run_mod_handler('date_format', true, $_tmp, '%m-%d-%Y') : smarty_modifier_date_format($_tmp, '%m-%d-%Y')); ?>

<?php endif; ?>