<?php /* Smarty version 2.6.18, created on 2016-06-06 15:12:54
         compiled from dropdown_po.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'replace', 'dropdown_po.tpl', 1, false),array('modifier', 'regex_replace', 'dropdown_po.tpl', 1, false),array('modifier', 'escape', 'dropdown_po.tpl', 1, false),)), $this); ?>
<?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>'<?php endif; ?><select name="<?php echo $this->_tpl_vars['name']; ?>
" id="<?php echo $this->_tpl_vars['name']; ?>
" <?php if ($this->_tpl_vars['id']): ?>id="<?php echo $this->_tpl_vars['id']; ?>
"<?php endif; ?> <?php if ($this->_tpl_vars['class']): ?>class="<?php echo $this->_tpl_vars['class']; ?>
"<?php endif; ?>  <?php if ($this->_tpl_vars['extra']): ?> <?php echo $this->_tpl_vars['extra']; ?>
 <?php endif; ?> ><option value="0">--Select--</option><?php $_from = $this->_tpl_vars['var']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['v']):
?><?php if ($this->_tpl_vars['v']['id'] > 0): ?><option value="<?php echo $this->_tpl_vars['v']['id']; ?>
"  <?php if ($this->_tpl_vars['index'] && $this->_tpl_vars['v']['id'] == $this->_tpl_vars['index']): ?> selected="selected"<?php endif; ?>><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?><?php echo ((is_array($_tmp=((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['v'][$this->_tpl_vars['field']])) ? $this->_run_mod_handler('replace', true, $_tmp, "\'", "") : smarty_modifier_replace($_tmp, "\'", "")))) ? $this->_run_mod_handler('regex_replace', true, $_tmp, "/[\r\t\n]/", ' ') : smarty_modifier_regex_replace($_tmp, "/[\r\t\n]/", ' ')))) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
<?php else: ?><?php echo ((is_array($_tmp=((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['v'][$this->_tpl_vars['field']])) ? $this->_run_mod_handler('replace', true, $_tmp, "\'", "") : smarty_modifier_replace($_tmp, "\'", "")))) ? $this->_run_mod_handler('regex_replace', true, $_tmp, "/[\r\t\n]/", ' ') : smarty_modifier_regex_replace($_tmp, "/[\r\t\n]/", ' ')))) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
<?php endif; ?></option><?php endif; ?><?php endforeach; endif; unset($_from); ?></select><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>';<?php endif; ?>
