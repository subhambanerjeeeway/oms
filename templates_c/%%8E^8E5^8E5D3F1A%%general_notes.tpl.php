<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:49
         compiled from general/general_notes.tpl */ ?>
<script language="javascript">
function save_general_note()
{
	document.getElementById("general_note_mode").value="add_general_note";
}
</script>


<form name="generalNote" id="generalNote" action="" method="post" >
<?php if ($this->_tpl_vars['general_notes_completed'] == 1): ?>
&nbsp;
<?php else: ?>
<input type="hidden" name="general_note_mode" id="general_note_mode" value="" />
	<table width="100%" cellpadding="0" cellspacing="0" align="center">
		<?php if ($this->_tpl_vars['mode'] != 'print'): ?>
		<tr>
				<td width="20%" align="left" valign="top" style="padding-top:2px; padding-bottom:0px; padding-right:3px;">
				<textarea name="generalNote" cols="70" rows="6" wrap="physical" id="generalNote" class="textarea_text_small"></textarea>
				
				</td>
				<td width="80%" colspan="2" align="left" valign="middle" style="padding-top:20px; padding-bottom:20px; width: 355px">
			<?php if ($this->_tpl_vars['active_note'] == '1'): ?><input type="submit" name="btnNote" id="btnNote" value="Save Note" onclick="javascript: save_general_note();"><?php endif; ?></td>
		</tr>
		<?php endif; ?>
	</table>
<?php endif; ?>
	<table width="100%"  align="center">
	<?php if ($this->_tpl_vars['general_notes']): ?>
		<tr>
			<td width="75%"  class="textbox_number_delimited">Posted Notes</td>
			<td width="14%"  class="textbox_number_delimited">Posted By</td>
			<td width="11%"  class="textbox_number_delimited">Posted On</td>
		</tr>
		<?php $_from = $this->_tpl_vars['general_notes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['gen']):
?>
		<tr>
			<td width="75%"><?php echo $this->_tpl_vars['gen']['notes']; ?>
</td>
			<td width="14%"><?php echo $this->_tpl_vars['gen']['posted_by']; ?>
</td>
			<td width="11%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['gen']['posted_on'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
		</tr>
		<?php endforeach; endif; unset($_from); ?>
	<?php endif; ?>
	</table>
</form>