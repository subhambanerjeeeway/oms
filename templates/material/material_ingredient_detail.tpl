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
    <td >Material Name</td>
    <td >:</td>
	<td>  {include file="dropdown.tpl" name="material_id" id="material_id" class="textarea_text" field="material_name"  var=$materials index=$material_ingredient.material_id }</td>
  </tr>
  <tr>
    <td >Ingredient Name</td>
    <td >:</td>
    <td>{include file="dropdown.tpl" name="ingredient_id" id="ingredient_id" class="textarea_text" field="item"  var=$ingredients index=$material_ingredient.ingredient_id}</td>
  </tr>
   <tr>
    <td >State</td>
    <td >:</td>
    <td>
		<select name="state" id="state">
			<option value="ACTIVE" {if $material_ingredient.state eq "ACTIVE"}selected{/if}>ACTIVE</option>
			<option value="INACTIVE" {if $material_ingredient.state eq "INACTIVE"}selected{/if}>INACTIVE</option>
		</select>
	</td>
  </tr>
   <tr>
    <td >Strength</td>
    <td >:</td>
    <td><input name="strength"  type="text"  value="{$material_ingredient.strength}" size="50" class="textarea_text" /></td>
  </tr>
</table>

<fieldset><legend>Action</legend>
<table border="0" cellspacing="0" cellpadding="5" align="center">
  <tr>
    <td><input type="button" name="btnEdit" value="  SAVE  " onclick="javascript: edit_save('save');" /></td>
    <td><input type="reset" name="btnEdit" value="REFRESH" /></td>
    {if $mode ne "add"}<td><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" /></td>{/if}
	<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='material_ingredient.php?row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}';"/></td>
  </tr>
</table>
</fieldset>
<!--javascript: location.href='material_ingredient.php?row_per_page={$row_per_page}&page={$page}';-->
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.ingredient  title=$title}