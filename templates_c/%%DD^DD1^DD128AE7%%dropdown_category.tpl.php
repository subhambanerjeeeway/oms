<?php /* Smarty version 2.6.18, created on 2016-06-06 14:40:04
         compiled from dropdown_category.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'cat', 'dropdown_category.tpl', 1, false),array('modifier', 'replace', 'dropdown_category.tpl', 1, false),)), $this); ?>
<?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>'<?php endif; ?><select name="<?php echo $this->_tpl_vars['name']; ?>
" id="<?php echo $this->_tpl_vars['name']; ?>
" <?php if ($this->_tpl_vars['id']): ?>id="<?php echo $this->_tpl_vars['id']; ?>
"<?php endif; ?> <?php if ($this->_tpl_vars['class']): ?>class="<?php echo $this->_tpl_vars['class']; ?>
"<?php endif; ?>  <?php if ($this->_tpl_vars['extra']): ?> <?php echo $this->_tpl_vars['extra']; ?>
 <?php endif; ?> ><option value="0">--Select--</option><?php $_from = $this->_tpl_vars['var']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['v1']):
?><?php $this->assign('cat_for', $this->_tpl_vars['v1']['category_type']); ?><?php $this->assign('current_val', $this->_tpl_vars['v1']['category_name']); ?><?php $this->assign('parent_id', $this->_tpl_vars['v1']['parent_id']); ?><?php $_from = $this->_tpl_vars['parent_cat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['v']):
?><?php if ($this->_tpl_vars['parent_id'] == $this->_tpl_vars['v']['patid']): ?><?php $this->assign('current_val', ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['v']['sub_name'])) ? $this->_run_mod_handler('cat', true, $_tmp, "->") : smarty_modifier_cat($_tmp, "->")))) ? $this->_run_mod_handler('cat', true, $_tmp, $this->_tpl_vars['current_val']) : smarty_modifier_cat($_tmp, $this->_tpl_vars['current_val']))); ?><?php $this->assign('parent_id', $this->_tpl_vars['v']['root_parent']); ?><?php $this->assign('cat_for', $this->_tpl_vars['v']['category_type']); ?><?php endif; ?><?php endforeach; endif; unset($_from); ?><option value="<?php echo $this->_tpl_vars['v1']['id']; ?>
,<?php echo $this->_tpl_vars['cat_for']; ?>
" <?php if ($this->_tpl_vars['index'] && $this->_tpl_vars['v1']['id'] == $this->_tpl_vars['index']): ?> selected="selected"<?php endif; ?>><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['current_val'])) ? $this->_run_mod_handler('replace', true, $_tmp, "'", "\'") : smarty_modifier_replace($_tmp, "'", "\'")); ?>
<?php else: ?><?php echo $this->_tpl_vars['current_val']; ?>
<?php endif; ?></option><?php endforeach; endif; unset($_from); ?></select><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>';<?php endif; ?>
