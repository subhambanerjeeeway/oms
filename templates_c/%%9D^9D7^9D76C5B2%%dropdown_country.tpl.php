<?php /* Smarty version 2.6.18, created on 2016-06-07 15:07:24
         compiled from dropdown_country.tpl */ ?>
<?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>'<?php endif; ?><select name="<?php echo $this->_tpl_vars['name']; ?>
" id="<?php echo $this->_tpl_vars['id']; ?>
" <?php echo $this->_tpl_vars['extra']; ?>
>
<option value="">--Select--</option>
<option value="USA"  <?php if ($this->_tpl_vars['index'] == 'USA'): ?> selected="selected"<?php endif; ?>>United States</option>
<option value="FRA"  <?php if ($this->_tpl_vars['index'] == 'FRA'): ?> selected="selected"<?php endif; ?>>France</option>
</select><?php if ($this->_tpl_vars['return'] && $this->_tpl_vars['return'] == 'yes'): ?>';<?php endif; ?>
