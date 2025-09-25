{capture name=mat_category}

{literal}
<script type="text/javascript">
<!--


function show_add()
{
	document.getElementById("addBtn").style.display="none";
	document.getElementById("ascdesc").style.display="none";
	document.getElementById("allBtn").style.display="inline";
	document.getElementById("add").style.display="inline";
	
}
function show_data()
{
	document.getElementById("allBtn").style.display="none";
	document.getElementById("add").style.display="none";
	document.getElementById("addBtn").style.display="inline";
	document.getElementById("ascdesc").style.display="inline";
}
function SubmitTheForm(mode)
{

	if(mode=="add"){
	if(document.getElementById("txtName").value == 0 || document.getElementById("txtName").value == "")
	{
		alert("Please enter category name.");
		document.getElementById("txtName").focus();
		return false;
		
	}
	}
	if(mode=="add_sub"){
	if(document.getElementById("txtSubName").value == 0 || document.getElementById("txtSubName").value == "")
	{
		alert("Please enter sub category name.");
		document.getElementById("txtSubName").focus();
		return false;
		
	}
	}
	document.getElementById("mode").value=mode;
	document.frmCategory.submit();
}
function select_category_type(str)
{
 if(str==1)
 {
 	document.getElementById("add_sub").style.display="none";
	document.getElementById("ascdesc").style.display="none";
	document.getElementById("allBtn").style.display="inline";
	document.getElementById("add_parent").style.display="inline";
 
 }
 if(str==2)
 {
 	document.getElementById("add_sub").style.display="inline";
	document.getElementById("ascdesc").style.display="none";
	document.getElementById("allBtn").style.display="inline";
	document.getElementById("add_parent").style.display="none";
 
 }

}
//-->
</script>
{/literal}
<form name="frmCategory" action="#" method="post" >
<input type="hidden" id="request_page" name="request_page" value="">
<input name="mode" type="hidden" id="mode" value="">
<input type="hidden"  name="act" value="">
<input type="hidden"  name="add_record" id="add_record" value="">
 <input type="hidden"  name="rows" id="rows" value="">
 <input type="hidden" name="rowsel" value="">

   <div id="not_add">
      <TABLE cellSpacing=1 cellPadding=1 width=100%>
        <TBODY>
        <tr>
        <td align="left" valign="top">
        <table width="5%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
          <tr>
            <td align="center" valign="middle">
              <div id="addBtn"><input type="button" name="btnAdd" value="ADD" onclick="javascript: show_add();"></div>
        	<div id="allBtn" style="display:none;"><input type="button" name="allBtn" value="ALL" onclick="javascript: show_data();"></div>
            </td>
          </tr>
        </table>
        </td>
        </tr>
        <tr>
         <td height="35">&nbsp;</td>
        </tr>
        <TR>
          <TD colspan="19">
		  <div id="ascdesc">
		  <div id="not_edit_mode" style="display:block" align="center">
		  <table width="100%" border="0"  class='sortable' >
		  
		  <TR bgcolor="99ccff">
		  </TR>
		  <tr><td colspan="3" align="right" class="material_page_search_bar">{$paging}</td></tr>
          <tr><td height="22" colspan="3" align="right">&nbsp;</td></tr>
          <tr>
          <td align="left" valign="top" width="10%" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action={$smarty.get.page_action}&sub_color={$smarty.get.sub_color}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=id{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}"> <strong>Id</strong></a></td>
          <td align="left" valign="top" width="20%" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;"><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action={$smarty.get.page_action}&sub_color={$smarty.get.sub_color}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=category_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}"><strong>Name</strong></a></td>
          <td align="left" valign="middle" width="70%" class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px; color:#000; font-size:11px;"><strong>Category Path</strong></td>
          </tr>
		 {foreach from=$material_category item=mat}
				<TR onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
				  <TD align="left" class="td_sub" style="padding-left:2px; border:1px solid #eee;">{$mat.id}</TD>
				  <TD align="left" class="td_sub" style="padding-left:2px; border:1px solid #eee;">
						<a href="material_category_edit.php?page_action=admin&color=T1&sub_color=T11&cat_id={$mat.id}">{$mat.category_name}</a>
						{assign var=parent_id value=$mat.parent_id}&nbsp;
				  </TD>
				  {assign var=current_val value=""}
				  {assign var=count value=0}
				  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;">
				     {foreach from=$parent_category item=mat_parent}
				     	{if $parent_id eq $mat_parent.patid}
				     	  {if $count eq 0}
				     	   {assign var=current_val value=$mat_parent.sub_name|cat:$current_val}  
				     	   {assign var=count value=1}
				     	   {else}
				     	   {assign var=current_val value=$mat_parent.sub_name|cat:"->"|cat:$current_val}  
				     	   {/if}
				     	   {assign var=parent_id value=$mat_parent.root_parent}
				     	{/if}
				     {/foreach}
				     {$current_val}&nbsp;
				  </td>
			   </TR>
		{/foreach}
		<tr><td colspan="3">
        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="margin-top:10px;">
          <tr>
            <td align="right" class="material_page_search_bar">{$paging}</td>
          </tr>
        </table>
        </td></tr>
		</table></div>
		
		 <!--  
		  This DIV is active when edit button is activated
		  
		  -->
		
		
		
		</div></TD></TR>

        <TR>
          <TD colSpan=19>
            <!--<TABLE height=34 cellSpacing=0 cellPadding=3 width="100%">
              <TBODY>
              <TR>
                <TD vAlign=top align=center width="70%" ><input type="button" name="btnSubmit" value="  Save  " onclick="return SubmitTheForm('xyz');" />
                </TD>
               </TR></TBODY></TABLE>--></TD></TR></TBODY></TABLE>
					
  </div>
<div id="add" style="display:none" >

    <TABLE cellSpacing="1" cellPadding="1" width="100%">
        <TBODY>
        <tr>
		<td class="material_page_search_bar" align="left" valign="middle" style="padding-left:5px;"><b>Add Category</b></td>
		</tr>
        <tr><td height="22" colspan="3" align="right">&nbsp;</td></tr>
		<tr>		
		<td align="left" width="100%">
		<table width="98%" border="0" cellspacing="0" cellpadding="3" class="bodLogin" style="margin-left:10px;">
				<tr>
				  <td valign="top" align="left">	
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td align="left" valign="middle">&nbsp;</td>
                        <td align="left" valign="middle">&nbsp;</td>
                      </tr>
                      <tr>
                        <td width="113" align="left" valign="middle" height="27">Category Name&nbsp;&nbsp;:</td>
                        <td align="left" valign="middle"><input type="text" name="txtName" class="txtboxs" id="txtName" /></td>
                      </tr>
                      <tr>
                        <td align="left" valign="middle" height="27">Description&nbsp;&nbsp;:</td>
                        <td align="left" valign="middle"><textarea name="txtDescr" class="txtboxs" id="txtDescr"></textarea></td>
                      </tr>
                      <tr>
                        <td align="left" valign="middle"  height="27">Parent Category&nbsp;&nbsp;:</td>
                        <td align="left" valign="middle">{include file=dropdown_category.tpl name="parent_id" id="parent_id" class="textarea_text" field="category_name"  var=$category parent_cat=$parent_category}</td>
                      </tr>
                      <!--<tr>
                        <td align="left" valign="middle" height="27">Category Type&nbsp;&nbsp;:</td>
                        <td align="left" valign="middle"><input type="radio" name="radCatType" id="radCatType" value="P">Packaging&nbsp;<input type="radio" name="radCatType" id="radCatType" value="R">Raw Material&nbsp;<input type="radio" name="radCatType" id="radCatType" value="G">General</td>
                      </tr>-->
                      <tr>
                        <td align="left" valign="middle">&nbsp;</td>
                        <td align="left" valign="middle" height="27"><input type="button" name="btnSubmit" value="SAVE" onclick="return SubmitTheForm('add');" /></td>
                      </tr>
                      <tr>
                        <td align="left" valign="middle">&nbsp;</td>
                        <td align="left" valign="middle">&nbsp;</td>
                      </tr>
                  </table></td></tr>
		 
				
				
      </table>
		</td>
		</tr>
		
		</TBODY>
	</TABLE>
</div>

</FORM> 

  {/capture}
 {include file="dialog.tpl" content=$smarty.capture.mat_category title= $title}