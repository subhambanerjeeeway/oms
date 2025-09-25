{include file="js/calendar_js.tpl"}
{include file="js/insertRow_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
<script type="text/javascript">

 function submit_form()
 {
	if(document.getElementById("txtName").value=="" || document.getElementById("txtName").value==0)
	{
		alert("Please enter reference name.");
		document.getElementById("txtName").focus();
		return false;
	}else{
		document.frmMaterial.mode.value="add";
		document.frmMaterial.submit();
	}
	
 }
 function edit_form()
 {
	if(document.getElementById("txtName").value=="" || document.getElementById("txtName").value==0)
	{
		alert("Please enter reference name.");
		document.getElementById("txtName").focus();
		return false;
	}else{
		document.frmMaterial.mode.value="update";
		document.frmMaterial.submit();
	}
 }
 function delete_function()
 {
    var conf=confirm("Are you sure you want to delete this reference?");
	if(conf==true){
		document.frmMaterial.mode.value="delete";
		document.frmMaterial.submit();
	}else{
		return false;
	}
 }
</script>
{/literal}
{capture name=vendor}
<form name="frmMaterial" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value="" />
<fieldset><legend>Basic Details</legend>
<table width="100%" height="15" border="0" cellpadding="0" cellspacing="0">
  
	  <tr>
	  	<td>Reference Name:</td>
	     <td colspan="3">
		  	<input type="text" name="txtName" id="txtName" value="{$mat_ref.name}">
		 
		 </td>
	  </tr>
</table>
</fieldset><br />
  {include file="general/general_notes.tpl"}
		
	 <br />
	<table border="0" cellspacing="0" cellpadding="4" align="center">
			<tr>
			  <td></td>
			  <td><input type="button" name="btnBack" value="  BACK  " onClick="javascript: location.href='material_reference.php?page_action=admin&color=T1&sub_color=T11'" /></td>
			  <td>{if $smarty.request.mat_id}
			  	<input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: edit_form();" />
			  {else}	
			  	<input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: submit_form();" />
			  {/if}
			  </td>
			  
			  
			  <td><input type="button" name="btnDelete" value="  DELETE  " onClick="javascript: delete_function();" /></td>
			</tr>
	</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}


