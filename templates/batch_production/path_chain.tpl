<table border="0" cellspacing="0" cellpadding="0" align="center">
	<tr>
		<td valign="middle" class="txtblue" nowrap="true">
		{if $page_present eq "1"}
			<img src="{$smarty.config.image_path}/tick.gif" align="absmiddle">New--------
		{elseif $page_present gt "1"}
			<img src="{$smarty.config.image_path}/tick_gray.gif" align="absmiddle">New--------
		{elseif $page_present le "1"}
			<img src="{$smarty.config.image_path}/tick_gray.gif" align="absmiddle">New--------
		{/if}
		</td>



		<td class="txtblue" nowrap="true">
		{if $page_present eq "2"}
			<img src="{$smarty.config.image_path}/tick.gif" align="absmiddle">Planned--------
		{elseif $page_present gt "2"}
			<img src="{$smarty.config.image_path}/tick_gray.gif" align="absmiddle"><a href="plan_batch.php?batch_id={$smarty.request.batch_id}&mode=edit&color=D2">Planned--------</a>
		{else}
			<img src="{$smarty.config.image_path}/tick_gray.gif" align="absmiddle">Planned--------
		{/if}
		</td>


		<td class="txtblue" nowrap="true">
		{if $page_present eq "3"}
			<img src="{$smarty.config.image_path}/tick.gif" align="absmiddle">Completed
		{elseif $page_present gt "3"}
			<img src="{$smarty.config.image_path}/tick_gray.gif" align="absmiddle"><a href="finish_batch.php?batch_id={$smarty.request.batch_id}&page_action=batch&color=D2">Completed
		{else}
			<img src="{$smarty.config.image_path}/tick_gray.gif" align="absmiddle">Completed
		{/if}
		</td>



	</tr>
</table>
