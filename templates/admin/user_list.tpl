{capture name="user"}

<table width="100%">
<tr>
	<td colspan="4" align="left"><a href="register.php">ADD</a></td>
</tr>


<tr>
	<td>Login Name</td><td>Name</td><td>Login Email</td><td>Role</td>
</tr>
{foreach from=$users item=roles}
<tr>
	<td>
		<a href="user_edit.php?id={$roles.id}">{$roles.loginname}</a>
	</td>
	<td>
		{$roles.full_name}
	</td>
	<td>
		{$roles.email}
	</td>
	<td>
		{$roles.type}
	</td>	
</tr>
{/foreach}

</table>

{/capture}
{include file="dialog.tpl" content=$smarty.capture.user  title=$title}