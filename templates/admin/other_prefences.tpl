<form name="frmPreferences" method="POST" action="">
    
    <input type="hidden" name="mode" value="edit" />
    <table border="0" width="100%" cellpadding="0" cellspacing="0">

	{foreach from=$preferences item=pref}
	    <tr>
		<td align="right">
		    Number of Nozzles&nbsp;:&nbsp;
		    <input type="hidden" name="{$pref.preferences}" value="{$pref.preferences}" />
		</td>
		<td align="left">
		    <input type="text" name="{$pref.preferences}Value" id="{$pref.preferences}Value" value="{$pref.result}" size="5" maxlength="3" />
		</td>
	    </tr>
	{/foreach}

	<tr><td colspan="2">&nbsp;</td></tr>
	<tr>
	    <td align="right" width="20%"><input type="submit" name="btnSave" value="Save" /></td>
	    <td align="left" width="80%"><input type="button" name="btnCancel" value="Cancel" /></td>
	</tr>
    </table>
</form>
{include file="dialog.tpl" content=$smarty.capture.user  title=$title}