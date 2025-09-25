{literal}
<script type="text/javascript">
function edit_save(action)
{
   if(action=="save")
   {
	  if(document.frmtesttype.test_type.value=="0")
	  {
	  		alert("Please select test type");
	  		document.frmtesttype.test_type.focus();
	  		return false;
	  }
	  else
	  {
	  	document.frmtesttype.submit();
	  }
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
<script language="javascript">
function Show_specification(table_name,id)
{ldelim}
   window.open('{$smarty.config.pop_up}/test_specification.php?id='+id+'&table_name='+table_name,'welcome','width=900,height=500,menubar=no,status=yes,location=no,toolbar=no,scrollbars=yes');
{rdelim}
</script>
{capture name=testtype}
<form name="frmtesttype" action="" method="post">
<input type="hidden" name="mode" value="{$mode}" />
<input type="hidden" name="row_per_page" value="{$row_per_page}" />
<input type="hidden" name="page" value="{$page}" />

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="39%" align="right" >Test Name </td>
    <td width="2%" >:</td>
    <td width="59%"><input name="name"  type="text"  value="{$test.test_name}" size="50" class="textarea_text" /></td>
  </tr>
   <tr>
    <td align="right" >Test Type</td>
    <td >:</td>
    <td>{include file="dropdown.tpl" index=$test.ttmid var=$test_type  field="name" name="test_type" }</td>
  </tr>
  {if $smarty.request.id}
  <tr>
    <td align="right" >Specification</td>
    <td >:</td>
    <td><a href="#" onclick="javascript: Show_specification('{$test.spec_table_name}','{$smarty.request.id}');">Click Here</a></td>
  </tr>
  {/if}
  <tr>
    <td style="padding-top:10px;" align="right">Test Description</td>
    <td style="padding-top:10px;">:</td>
    <td style="padding-top:10px;"><textarea name="description" cols="50" rows="3" class="textarea_text">{$test.descr}</textarea></td>
  </tr>
</table>

<fieldset><legend>Action</legend>
<table border="0" cellspacing="0" cellpadding="5" align="center">
  <tr>
    <td><input type="button" name="btnnew" value="  New  " onclick="javascript: location.href='test_perform_details.php';"/></td>
    <td><input type="button" name="btnEdit" value="  SAVE  " onclick="javascript: edit_save('save');" /></td>
    <td><input type="reset" name="btnEdit" value="REFRESH" /></td>
    <td><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" /></td>
	<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='test_perform.php?row_per_page={$row_per_page}&page={$page}&mode={$mode_search}';"/></td>
	
  </tr>
</table>
</fieldset>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.testtype  title=$title}