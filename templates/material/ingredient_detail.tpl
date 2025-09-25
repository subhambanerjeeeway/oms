{literal}
<script type="text/javascript">
function edit_save(action)
{
   if(action=="save")
   {
	  document.frmIngredient.submit();
   }
   if(action=="delete")
   {
   	  if(confirm("Are you sure to delete")==true)
	  {
	  	document.frmIngredient.mode.value="delete";
	  	document.frmIngredient.submit();
	  }
   }
}
</script>
{/literal}
{capture name=ingredient}
<form name="frmIngredient" action="" method="post">
<input type="hidden" name="mode" value="{$mode}" />
<input type="hidden" name="row_per_page" value="{$row_per_page}" />
<input type="hidden" name="page" value="{$page}" />

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td >Ingredient Name</td>
    <td >:</td>
    <td><input name="item"  type="text"  value="{$ingredient.item}" size="50" class="textarea_text" /></td>
  </tr>
  <tr>
    <td style="padding-top:10px;">Ingredient Description</td>
    <td style="padding-top:10px;">:</td>
    <td style="padding-top:10px;"><textarea name="description" cols="50" rows="3" class="textarea_text">{$ingredient.descr}</textarea></td>
  </tr>
</table>

<fieldset><legend>Action</legend>
<table border="0" cellspacing="0" cellpadding="5" align="center">
  <tr>
    <td><input type="button" name="btnEdit" value="  SAVE  " onclick="javascript: edit_save('save');" /></td>
    <td><input type="reset" name="btnEdit" value="REFRESH" /></td>
    <td><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" /></td>
	<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='ingredient.php?row_per_page={$row_per_page}&page={$page}&mode={$mode_search}&page_action=admin&color=T1&sub_color=T11';"/></td>
  </tr>
</table>
</fieldset>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.ingredient  title=$title}