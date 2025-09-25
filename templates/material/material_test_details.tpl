{include file="js/dropdown_search_js.tpl"}
{literal}
<script type="text/javascript">
function edit_save(action)
{
   if(action=="save")
   {
	  document.frmtesttype.submit();
   }
   if(action=="delete")
   {
   	  if(confirm("Are you sure to delete")==true)
	  {
	  	document.frmtesttype.mode.value="delete";
	  	document.frmtesttype.submit();
	  }
   }
}
</script>
{/literal}
{capture name=material_test_details}
<form name="frmtesttype" action="" method="post">
<input type="hidden" name="mode" value="{$mode}" />
<input type="hidden" name="row_per_page" value="{$row_per_page}" />
<input type="hidden" name="page" value="{$page}" />

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="39%" align="right" >Material Name </td>
    <td width="2%" >:</td>
    <td width="59%"><div id="material_div" ><textarea name="material_name" cols="20" rows="1" class="txtbox" id="material_name" onkeyup="common_search_function(this.value,'test_type_name','material_master','material_name',this.value,'material_name','material_div');" >{$test.material_name}</textarea><input type="hidden"  id='material_name_idval'  name='material_name_idval' value="{$test.mmid}"  />
				</div>
				<div id="test_type_name" style="display:none;" ></div></td>
  </tr>
  <tr>
    <td align="right" >Test Name</td>
    <td >:</td>
    <td>{include file="dropdown.tpl" index=$test.tmid var=$test_name  field="test_name" name="test_name"}</td>
  </tr>
  <!-- <tr>
    <td align="right" >Test Type</td>
    <td >:</td>
    <td>{include file="dropdown.tpl" index=$test.ttmid var=$test_type  field="name" name="test_type" extra=" disabled=\"disabled\"" }</td>
  </tr>
  -->
  <tr>
    <td align="right" >Specification</td>
    <td >:</td>
    <td><input type="text" id="spec" name="spec" value="{$test.spec}"></td>
  </tr>
  
   <tr>
    <td align="right" >Reference</td>
    <td >:</td>
    <td><input type="text" id="reference" name="reference" value="{$test.reference}"></td>
  </tr>
</table>

<fieldset><legend>Action</legend>
<table border="0" cellspacing="0" cellpadding="5" align="center">
  <tr>
    <td><input type="button" name="btnEdit" value="  SAVE  " onclick="javascript: edit_save('save');" /></td>
    <td><input type="reset" name="btnEdit" value="REFRESH" /></td>
    <td><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" /></td>
	<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='material_test.php?row_per_page={$row_per_page}&page={$page}&mode={$mode_search}';"/></td>
  </tr>
</table>
</fieldset>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.material_test_details  title=$title}