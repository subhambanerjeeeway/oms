<table width="100%">
<tr>
	<td colspan="3" align="left"><a href="roles.php">ADD</a></td>
</tr>


<tr>
	<td align="center">Roles Details:</td>
</tr>
{foreach from=$user_type item=roles}
<tr>
	<td colspan="3" align="center">
		<a href="roles_edit.php?id={$roles.id}">{$roles.type}</a>
	</td>	
</tr>
{/foreach}
<tr>
	<td colspan="3" align="center"></td>
</tr>
</table>

