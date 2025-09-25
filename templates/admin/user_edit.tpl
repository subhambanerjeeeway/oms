
{capture name=register}

{literal}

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
  

  {/literal}

 <form class="cmxform" id="commentForm" method="post" action="">
 <fieldset>
   <legend>Please enter the following Details. (*) indicates mandetory fields</legend>
   <p>
     <label for="lname">Login Name</label>
     <em>*</em><input id="lname" name="txtUserName" size="25" class="required" minlength="2" value="{$user.loginname}" />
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
     <em>*</em><input id="cname" name="txtName" size="25" class="required" minlength="2" value="{$user.full_name}" />
   </p>
   <p>
     <label for="cemail">E-Mail</label>
     <em>*</em><input id="cemail" name="email" size="25"  class="required email" value="{$user.email}" />
   </p>
    <p>
     <label for="cemail">Designation</label>
     <em>*</em><input id="cdesig" name="designation" size="25"  class="required" value="{$user.designation}" />
   </p>
   <p>
     <label for="phone">Phone</label>
     <em>  </em><input id="phone" name="phone" size="25"  class="" value="{$user.phone}" />
   </p>
   <p>
     <label for="role">Role</label>
     <em>*</em><select name="userType" id="role" class="required"> 
     			<option value="">-- Select --</option>
				{foreach from=$user_type item=userT}
				<option value={$userT.id} {if $userT.id eq $user.permission_id}selected{/if}>{$userT.type}</option>
				{/foreach}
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



{/capture}
{include file="dialog.tpl" content=$smarty.capture.register  title=$title}
