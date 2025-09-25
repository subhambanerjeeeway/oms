<?php /* Smarty version 2.6.18, created on 2020-07-07 12:46:13
         compiled from admin/roles_edit.tpl */ ?>
<?php echo '
<script language="javascript">
function check_view(id)
{
	document.getElementById("view"+id).checked=true;
}
</script>
'; ?>

<?php echo '

  <script src="/oms/templates/js/jquery-latest.js"></script>

  <script type="text/javascript" src="/oms/templates/js/jquery.validate.js"></script>
<style type="text/css">
* { font-family: Verdana; font-size: 96%; }
label { width: 10em; float: left; }
label.error { float: none; color: red; padding-left: .5em; vertical-align: top; }
p { clear: both; }
.submit { margin-left: 12em; }
em { font-weight: bold; padding-right: 1em; vertical-align: top; }
</style>
  <script>
  $(document).ready(function(){
    $("#commentForm").validate();
  });
  </script>
  

  '; ?>

<form class="cmxform" id="commentForm" name="frmPermission" method="post" action="">
<input type="hidden" name="mode" value="addRole">
<table width="100%">
<tr>
	<td colspan="3" align="center">Insert Role and set Permission</td>
</tr>
<tr>
	<td colspan="3" align="center"><?php echo $this->_tpl_vars['error']; ?>
</td>
</tr>
<tr>
	<td align="right">Role<em>*</em></td><td>:</td><td>
	<p>
     <label for="cname"></label>
     <input id="cname" name="txtRole" size="25" class="required" minlength="2" value="<?php echo $this->_tpl_vars['user_type']['type']; ?>
" />
   </p>
	
	<!--<input type="text" name="txtRole" >--></td>
</tr>
<tr>
	<td colspan="3" align="center">Permission Details:</td>
</tr>
<tr>
	<td colspan="3" align="center">
		<table>
			<tr>
				<td>Section</td><td colspan="4">Action</td>
			</tr>
			<tr>
				<td></td><td>Add</td><td>Edit</td><td>Delete</td><td>View</td>
			</tr>
			<?php $this->assign('count', 1); ?>
			
			<?php $_from = $this->_tpl_vars['pages_set']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['page_fieldset']):
?>
			<tr>
				<td align="left" colspan="5"><u><b><?php echo $this->_tpl_vars['page_fieldset']['fieldset']; ?>
</b></u></td>
				<?php $this->assign('filedset', $this->_tpl_vars['page']['fieldset']); ?>
			</tr>
			<?php $_from = $this->_tpl_vars['pages']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['page']):
?>
			
			<?php $this->assign('add', 0); ?>
			<?php $this->assign('edit', 0); ?>
			<?php $this->assign('delete', 0); ?>
			<?php $this->assign('view', 0); ?>
			<?php $_from = $this->_tpl_vars['user_permission']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['up']):
?>
			<?php if ($this->_tpl_vars['up']['section_id'] == $this->_tpl_vars['page']['id']): ?>
			  
			  <?php $this->assign('add', $this->_tpl_vars['up']['add_op']); ?>
			  <?php $this->assign('edit', $this->_tpl_vars['up']['edit_op']); ?>
			  <?php $this->assign('delete', $this->_tpl_vars['up']['delete_op']); ?>
			  <?php $this->assign('view', $this->_tpl_vars['up']['view']); ?>
			
			<?php endif; ?>
			<?php endforeach; endif; unset($_from); ?>
			<?php $this->assign('filedset', ""); ?>
			<?php if ($this->_tpl_vars['page']['fieldset'] == $this->_tpl_vars['page_fieldset']['fieldset']): ?>
			<tr>
				<td><?php echo $this->_tpl_vars['page']['section_title']; ?>
<input type="hidden" name="id<?php echo $this->_tpl_vars['count']; ?>
" id="id<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['page']['id']; ?>
"></td>
				<td><input type="checkbox" name="add<?php echo $this->_tpl_vars['page']['id']; ?>
" id="add<?php echo $this->_tpl_vars['page']['id']; ?>
" value="1" <?php if ($this->_tpl_vars['add'] == 1): ?>checked<?php endif; ?> onclick="javascript: check_view(<?php echo $this->_tpl_vars['page']['id']; ?>
);"></td>
				<td><input type="checkbox" name="edit<?php echo $this->_tpl_vars['page']['id']; ?>
" id="edit<?php echo $this->_tpl_vars['page']['id']; ?>
" value="1" <?php if ($this->_tpl_vars['edit'] == 1): ?>checked<?php endif; ?> onclick="javascript: check_view(<?php echo $this->_tpl_vars['page']['id']; ?>
);"></td>
				<td><input type="checkbox" name="delete<?php echo $this->_tpl_vars['page']['id']; ?>
" id="delete<?php echo $this->_tpl_vars['page']['id']; ?>
" value="1" <?php if ($this->_tpl_vars['delete'] == 1): ?>checked<?php endif; ?> onclick="javascript: check_view(<?php echo $this->_tpl_vars['page']['id']; ?>
);"></td>
				<td><input type="checkbox" name="view<?php echo $this->_tpl_vars['page']['id']; ?>
" id="view<?php echo $this->_tpl_vars['page']['id']; ?>
" value="1" <?php if ($this->_tpl_vars['view'] == 1): ?>checked<?php endif; ?>></td>
			</tr>
			<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
			<?php endif; ?>
			<?php endforeach; endif; unset($_from); ?>
			<?php endforeach; endif; unset($_from); ?>
			
			<input type="hidden" name="totRow" value="<?php echo $this->_tpl_vars['count']-1; ?>
">
		<table>
	</td>
</tr>
<tr>
	<td colspan="3" align="center"><input type="button" class="submit" name="btnBack" value="Back" onclick="javascript: location.href='roles_list.php';">&nbsp;<input type="submit" name="btnSave" value="Save"></td>
</tr>
</table>
</form>