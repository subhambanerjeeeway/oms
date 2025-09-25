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
		  <table width="98%" border="0" cellspacing="0" cellpadding="3" class="bodLogin" style="margin-left:10px;">
		  
		 
		 {foreach from=$material_category item=mat}
                <tr><td colspan="2">&nbsp;</td></tr>
				<TR>
				  <TD align="left" width="113">Name&nbsp;&nbsp;:</TD>
					
				  <TD align="left"><input type="text" name="txtCategory" class="txtboxs" value="{$mat.category_name}" autocomplete=off></TD>
				
				 </TR>
				 <TR>
				  <TD align="left">Description&nbsp;&nbsp;:</TD>
					
				  <TD align="left"><textarea  name="txtDESC" class="txtboxs"  autocomplete=off>{$mat.descr}</textarea></TD>
				
				 </TR>
				 <TR>
				  <TD align="left">Parent Category&nbsp;&nbsp;:</TD>
					
				  <TD align="left">{include file=dropdown_category.tpl name="parent_id" id="parent_id" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category index=$mat.parent_id}</TD>
				
				 </TR>
				 <!-- <TR>
				  <TD align="left">Category Type&nbsp;&nbsp;:</TD>
					
				  <td align="left"><input type="radio" name="radCatType" id="radCatType" value="P" {if $mat.category_type eq "P"}checked="checked" {/if}>Packaging&nbsp;<input type="radio" name="radCatType" id="radCatType" value="R" {if $mat.category_type eq "R"}checked="checked" {/if}>Raw&nbsp;<input type="radio" name="radCatType" id="radCatType" value="G" {if $mat.category_type eq "G"}checked="checked" {/if}>General</td>
				
				 </TR>-->
		{/foreach}
		         <TR>
				  <TD align="left"></TD>
					
				  <TD align="left"><input type="button" value="  Back  " onClick="javascript: location.href='material_category.php?page_action=admin&color=T1&sub_color=T11'">&nbsp; <input type="button" name="editSave" onClick="javascript: edit_category();" value="  Save  ">&nbsp;<input type="button" name="btnDelete" value="Delete" onClick="javascript: delete_category();" >
				  </TD>
				 
				
				 </TR>
		         <TR>
		           <TD colspan="2" align="left"></TD>
            </TR>
				 
		  </table></td></tr></table>
</FORM> 
{/capture}
{include file="dialog.tpl" content=$smarty.capture.mat_category  title=$title}

