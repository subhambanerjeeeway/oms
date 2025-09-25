<script language="javascript">
function save_general_note()
{ldelim}
	document.getElementById("general_note_mode").value="add_general_note";
{rdelim}
</script>


<form name="generalNote" id="generalNote" action="" method="post" >
{if $general_notes_completed eq 1}
&nbsp;
{else}
<input type="hidden" name="general_note_mode" id="general_note_mode" value="" />
	<table width="100%" cellpadding="0" cellspacing="0" align="center">
		{if $mode ne 'print'}
		<tr>
				<td width="20%" align="left" valign="top" style="padding-top:2px; padding-bottom:0px; padding-right:3px;">
				<textarea name="generalNote" cols="70" rows="6" wrap="physical" id="generalNote" class="textarea_text_small"></textarea>
				
				</td>
				<td width="80%" colspan="2" align="left" valign="middle" style="padding-top:20px; padding-bottom:20px; width: 355px">
			{if $active_note eq "1"}<input type="submit" name="btnNote" id="btnNote" value="Save Note" onclick="javascript: save_general_note();">{/if}</td>
		</tr>
		{/if}
	</table>
{/if}
	<table width="100%"  align="center">
	{if $general_notes}
		<tr>
			<td width="75%"  class="textbox_number_delimited">Posted Notes</td>
			<td width="14%"  class="textbox_number_delimited">Posted By</td>
			<td width="11%"  class="textbox_number_delimited">Posted On</td>
		</tr>
		{foreach from=$general_notes item=gen}
		<tr>
			<td width="75%">{$gen.notes}</td>
			<td width="14%">{$gen.posted_by}</td>
			<td width="11%">{include file="date.tpl" date=$gen.posted_on}</td>
		</tr>
		{/foreach}
	{/if}
	</table>
</form>