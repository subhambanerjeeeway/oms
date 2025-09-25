<?php /* Smarty version 2.6.18, created on 2016-06-14 11:58:48
         compiled from admin/user_edit.tpl */ ?>

<?php ob_start(); ?>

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


 <form class="cmxform" id="commentForm" method="post" action="">
 <fieldset>
   <legend>Please enter the following Details. (*) indicates mandetory fields</legend>
   <p>
     <label for="lname">Login Name</label>
     <em>*</em><input id="lname" name="txtUserName" size="25" class="required" minlength="2" value="<?php echo $this->_tpl_vars['user']['loginname']; ?>
" />
   </p>
   <p>
     <label for="cpass">Password</label>
     <em>*</em><input id="cpass" name="txtUserpass" size="25" class="" minlength="2" type="password"/>
   </p>
   <p>
   (To change password please enter the new password or leave it blank.)
   </p>
   <p>
     <label for="cname">Name</label>
     <em>*</em><input id="cname" name="txtName" size="25" class="required" minlength="2" value="<?php echo $this->_tpl_vars['user']['full_name']; ?>
" />
   </p>
   <p>
     <label for="cemail">E-Mail</label>
     <em>*</em><input id="cemail" name="email" size="25"  class="required email" value="<?php echo $this->_tpl_vars['user']['email']; ?>
" />
   </p>
    <p>
     <label for="cemail">Designation</label>
     <em>*</em><input id="cdesig" name="designation" size="25"  class="required" value="<?php echo $this->_tpl_vars['user']['designation']; ?>
" />
   </p>
   <p>
     <label for="phone">Phone</label>
     <em>  </em><input id="phone" name="phone" size="25"  class="" value="<?php echo $this->_tpl_vars['user']['phone']; ?>
" />
   </p>
   <p>
     <label for="role">Role</label>
     <em>*</em><select name="userType" id="role" class="required"> 
     			<option value="">-- Select --</option>
				<?php $_from = $this->_tpl_vars['user_type']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['userT']):
?>
				<option value=<?php echo $this->_tpl_vars['userT']['id']; ?>
 <?php if ($this->_tpl_vars['userT']['id'] == $this->_tpl_vars['user']['permission_id']): ?>selected<?php endif; ?>><?php echo $this->_tpl_vars['userT']['type']; ?>
</option>
				<?php endforeach; endif; unset($_from); ?>
				</select>
   </p>
   <p>
     <label for="ccomment">General Notes</label>
     <em> </em><textarea id="ccomment" name="comment" cols="22" ></textarea>
   </p>
   <p>
    <input type="button" class="submit" name="btnBack" value="Back" onclick="javascript: location.href='user_list.php';">

<input type="submit" name="btnSubmit" value="Save" />
   </p>
 </fieldset>
</form>



<?php $this->_smarty_vars['capture']['register'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['register'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>