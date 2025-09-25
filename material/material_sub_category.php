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

	
	if(document.getElementById("parent_category").value == 0 || document.getElementById("parent_category").value == "")
	{
		alert("Please select parent category name.");
		document.getElementById("parent_category").focus();
		return false;
		
	}
	if(document.getElementById("txtName").value == 0 || document.getElementById("txtName").value == "")
	{
		alert("Please enter category name.");
		document.getElementById("txtName").focus();
		return false;
		
	}
	document.getElementById("mode").value=mode;
	document.frmCategory.submit();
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
        <td>
            <div id="addBtn"><input type="button" name="btnAdd" value="Add" onclick="javascript: show_add();"></div>
        	<div id="allBtn" style="display:none;"><input type="button" name="allBtn" value="All" onclick="javascript: show_data();"></div>
        	</td>
        </tr>
        <TR>
          <TD colspan="19">
		  <div id="ascdesc">
		  <!--  
		  This DIV is active initally
		  
		  -->
		  <div id="not_edit_mode" style="display:block" align="center">
		  <table width="100%" border="0"  class='sortable' >
		  
		  <TR bgcolor="99ccff">
		  <TH align="center">
		  <a href="?page_action={$smarty.get.page_action}&sub_color={$smarty.get.sub_color}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=id{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}"> Id</a></TH>
          <TH align="left"><a href="?page_action={$smarty.get.page_action}&sub_color={$smarty.get.sub_color}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=category_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}">Name</a><br /></TH>
		  <TH align="left"><a href="?page_action={$smarty.get.page_action}&sub_color={$smarty.get.sub_color}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=category_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}">Parent category</a><br /></TH>
		  </TR>
		  <tr><td colspan="3" align="right">{$paging}</td></tr>
		 {foreach from=$material_category item=mat}
				<TR>
				  <TD align="center">{$mat.id}</TD>
					
				  <TD align="left"><a href="#?page_action=admin&color=T1&sub_color=T11&cat_id={$mat.id}">{$mat.category_name}</a></TD>
				  <TD align="left"><a href="#?page_action=admin&color=T1&sub_color=T11&cat_id={$mat.id}">{$mat.t2name}</a></TD>
				 </TR>
		{/foreach}
		<tr><td colspan="3" align="right">{$paging}</td></tr>
		</table></div>
		
		 <!--  
		  This DIV is active when edit button is activated
		  
		  -->
		<!-- <div id="edit_mode" style="display:none">
		  <table width="100%" border="0"   class='sortable' >
		  
      
		   <TBODY>
        <TR>
         
			
          <TD><input type="text" name="txtName" id="txtName" value="" />
		     <input type="hidden" name="txtId" id="txtId" value="" />
		  </TD>
         </TR>
		</TBODY>
		
		</table>
		<input type="hidden" name="txtTotal" value="" />
		</div>-->
		
		
		</div></TD></TR>

        <TR>
          <TD colSpan=19>
            <TABLE height=34 cellSpacing=0 cellPadding=3 width="100%">
              <TBODY>
              <TR>
                <TD vAlign=top align=center width="70%" ><!--<input type="button" name="btnSubmit" value="  Save  " onclick="return SubmitTheForm('xyz');" />-->
                </TD>
               </TR></TBODY></TABLE></TD></TR></TBODY></TABLE>
					
  </div>
<div id="add" style="display:none" >
	
	 <TABLE cellSpacing=1 cellPadding=1 width=100% bgColor=#eeeeee>
        <TBODY>
        <tr>
		<td style="COLOR: #767676"><b>Add Sub Category</b></td>
		</tr>
		<tr>
		
		<td align="center" width="100%" >
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td valign="top" bgcolor="#999999">	    
						 <table width="100%"  border="0" cellspacing="4" cellpadding="0">
		                           <tr>
		                            <td width="" align="center">Parent Category</td>
									<td width="" align="center">Category Name </td>
									<td width="" align="center">Decription</td>
		                          </tr>
									<tr>
									<td width="" align="center">{include file="dropdown.tpl" name="parent_category" id="parent_category" class="" field="category_name"  var=$parent_category}</td>
									<td width="" align="center"><input type="text" name="txtName" id="txtName" /></td>
									<td width="" align="center"><textarea name="txtDescr" id="txtDescr"></textarea></td>
								  </tr>
                      </table>
		 </td></tr>
		 
				
				
      </table>
		</td>
		</tr>
		
		</TBODY>
	</TABLE>
	<table width="100%">
		<tr align="center"> 
		<TD vAlign=top align=center width="70%" ><input type="button" name="btnSubmit" value="  Save  " onclick="return SubmitTheForm('add');" />
		</td>
		</tr>
	</table>
</div>

</FORM> 

  {/capture}
 {include file="dialog.tpl" content=$smarty.capture.mat_category title= $title}