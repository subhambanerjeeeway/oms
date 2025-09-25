{capture name="processing_line"}
<center>
<table>
<tr>
	<td>
		
		<form class="cmxform" id="commentForm" method="post" action="processing_line.php?mode=add">
		<span>Line Name : </span> <input name="line_name"/> <input type=submit value="ADD" />
		</form>
	
	</td>
</tr>

<table border="1">
<tr>
	<th>Id</th><th>Line Name</th>
</tr>
{foreach from=$processing_line item=processing_line}
<tr>
	<td>
		{$processing_line.id}</a>
	</td>
	<td>
		<form class="cmxform" id="commentForm{$processing_line.id}" method="post" action="processing_line.php?mode=update&id={$processing_line.id}">
		<input name="line_name" value="{$processing_line.name}"/> <input type=submit value="Update" /><input type="button" value="Delete" onclick="window.location='processing_line.php?mode=delete&id={$processing_line.id}';" />
		</form>	
	</td>	
</tr>
{/foreach}
</table>
</center>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.processing_line  title=$title}