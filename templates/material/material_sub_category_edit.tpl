{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{literal}
<script language="javascript">
function edit_category(){
  document.frmCategory.mode.value="editCat"
   document.frmCategory.submit();
}
function delete_category()
{
document.frmCategory.mode.value="delete"
   document.frmCategory.submit();
}
</script>
{/literal}
{capture name=mat_category}
<form name="frmCategory" action="#" method="post" >
<input name="mode" type="hidden" id="mode" value="">
<input type="hidden"  name="cat_id" value="{$cat_id}">

          <table align="center" width="100%"><tr><td>
		  <table border="0">
		  
		 
		 {foreach from=$material_category item=mat}
				<TR>
				  <TD align="right">Name</TD>
					
				  <TD align="left"><input type="text" name="txtCategory" value="{$mat.category_name}" autocomplete=off></TD>
				
				 </TR>
				<!-- <TR>
				  <TD align="right">Parent Category</TD>
					
				  <TD align="left">{include file="dropdown.tpl" name="parent_category" id="parent_category" class="" field="category_name"  var=$parent_category index=$mat.parent_id}</TD>
				
				 </TR>-->
				
				 <TR>
				  <TD align="right">Description</TD>
					
				  <TD align="left"><textarea  name="txtDESC"  autocomplete=off>{$mat.descr}</textarea></TD>
				
				 </TR>
				  <TR>
				  <TD align="center">Category Type</TD>
					
				  <td align="center"><input type="radio" name="radCatType" id="radCatType" value="P" {if $mat.category_type eq "P"}checked="checked" {/if}>Packaging&nbsp;<input type="radio" name="radCatType" id="radCatType" value="R" {if $mat.category_type eq "R"}checked="checked" {/if}>Raw&nbsp;<input type="radio" name="radCatType" id="radCatType" value="G" {if $mat.category_type eq "G"}checked="checked" {/if}>General</td>
				
				 </TR>
		{/foreach}
		         <TR>
				  <TD align="center"></TD>
					
				  <TD align="center"><input type="button" value="  Back  " onClick="javascript: location.href='material_category.php?page_action=admin&color=T1&sub_color=T11'">&nbsp; <input type="button" name="editSave" onClick="javascript: edit_category();" value="  Save  ">&nbsp;<input type="button" name="btnDelete" value="Delete" onClick="javascript: delete_category();" >
				  </TD>
				 
				
				 </TR>
				 
		</table></td></tr></table>
</FORM> 
{/capture}
{include file="dialog.tpl" content=$smarty.capture.mat_category  title=$title}

