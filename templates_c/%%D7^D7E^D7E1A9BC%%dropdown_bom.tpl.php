<?php /* Smarty version 2.6.18, created on 2016-06-14 12:08:17
         compiled from dropdown_bom.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'replace', 'dropdown_bom.tpl', 1, false),)), $this); ?>
<?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>'<?php endif; ?><select name="<?php echo $this->_tpl_vars['name']; ?>
" id="<?php echo $this->_tpl_vars['name']; ?>
" <?php if ($this->_tpl_vars['id']): ?>id="<?php echo $this->_tpl_vars['id']; ?>
"<?php endif; ?> <?php if ($this->_tpl_vars['class']): ?>class="<?php echo $this->_tpl_vars['class']; ?>
"<?php endif; ?>  <?php if ($this->_tpl_vars['extra']): ?> <?php echo $this->_tpl_vars['extra']; ?>
 <?php endif; ?> ><option value="0">--Select--</option><?php $_from = $this->_tpl_vars['var']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['v']):
?><?php if ($this->_tpl_vars['v']['id'] > 0): ?><?php if ($this->_tpl_vars['cat_id'] == $this->_tpl_vars['v']['material_category_id']): ?><option value="<?php echo $this->_tpl_vars['v']['id']; ?>
"  <?php if ($this->_tpl_vars['index'] && $this->_tpl_vars['v']['id'] == $this->_tpl_vars['index']): ?> selected="selected"<?php endif; ?>><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['v'][$this->_tpl_vars['field']])) ? $this->_run_mod_handler('replace', true, $_tmp, "'", "\'") : smarty_modifier_replace($_tmp, "'", "\'")); ?>
<?php else: ?><?php echo $this->_tpl_vars['v'][$this->_tpl_vars['field']]; ?>
<?php endif; ?></option><?php endif; ?><?php endif; ?><?php endforeach; endif; unset($_from); ?></select><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>';<?php endif; ?>
