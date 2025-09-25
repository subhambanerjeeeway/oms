{literal}
<script language="javascript">
function check_view(id)
{
	document.getElementById("view"+id).checked=true;
}
</script>
{/literal}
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
<form class="cmxform" id="commentForm" name="frmPermission" method="post" action="">
<input type="hidden" name="mode" value="addRole">

<table width="100%">
<tr>
	<td colspan="3" align="center">
	
	Insert Role and set Permission</td>
</tr>
<tr>
	<td align="right">Role<em>*</em></td><td>:</td><td>
	<p>
     <label for="cname"></label>
     <input id="cname" name="txtRole" size="25" value="{$smarty.post.txtRole}" class="required" minlength="2" />
   </p>
	<!--
	<input type="text" name="txtRole" value="">--></td>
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
			{assign var=count value=1}
			{assign var=filedset value=""}
			{foreach from=$pages_set item=page_fieldset}
			<tr>
				<td align="left" colspan="5"><u><b>{$page_fieldset.fieldset}</b></u></td>
				{assign var=filedset value=$page.fieldset}
			</tr>
			{foreach from=$pages item=page}
			{if $page.fieldset eq $page_fieldset.fieldset}
			
			
			<tr>
				<td>{$page.section_title}<input type="hidden" name="id{$count}" id="id{$count}" value="{$page.id}"></td>
				<td><input type="checkbox" name="add{$page.id}" id="add{$page.id}" value="1" onclick="javascript: check_view({$page.id});"></td>
				<td><input type="checkbox" name="edit{$page.id}" id="edit{$page.id}" value="1 onclick="javascript: check_view({$page.id});""></td>
				<td><input type="checkbox" name="delete{$page.id}" id="delete{$page.id}" value="1" onclick="javascript: check_view({$page.id});"></td>
				<td><input type="checkbox" name="view{$page.id}" id="view{$page.id}" value="1"></td>
			</tr>
			
			{/if}
			{/foreach}
			{/foreach}
			<input type="hidden" name="totRow" value="{$count-1}">
		<table>
	</td>
</tr>
<tr>
	<td colspan="3" align="center"><input type="button" class="submit" name="btnBack" value="Back" onclick="javascript: location.href='roles_list.php';">&nbsp;<input type="submit" name="btnSave" value="Save"></td>
</tr>
</table>
</form>
