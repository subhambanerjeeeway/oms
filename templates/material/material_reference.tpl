{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}


<script language="javascript">
function new_po()
{ldelim}
	window.location.href="detail_material_reference.php?page_action=admin&color=T1&sub_color=T11";
{rdelim}
</script>
<script language="javascript">
{literal}
function search_mode()
{
   document.frmPoreport.mode.value="search";
   document.frmPoreport.submit();
}
function view_all(str)
{
    //alert("kunal");
	if(str=="main"){
		location.href="material.php?page_action=material&color=A4&sub_color=A41";
	}else{
	    document.getElementById("findPO").style.display="block";
		document.frmPoreport.mode.value=" ";
		//document.frmPoreport.submit();
	}
}
function clear_box()
{
   document.getElementById('material').value="";
}
</script>
<style>

/* generic style */

</style>
{/literal}
{capture name=material}
<form name="frmPoreport" action="" method="post" enctype="multipart/form-data" onclick="">
<input type="hidden" name="mode" value="" />
<input type="hidden" name="mode_search" value="" />
<table border="0" cellspacing="0" cellpadding="0" width="100%">

  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
		   <tr>
			<td width="98%" align="left" ><input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_po();" />&nbsp;<!--<input type="button" value="  VIEW ALL  " onClick="javascript: view_all('main');" />&nbsp;<input type="button" value="  SEARCH  " onClick="javascript: view_all('search');" />--></td>
			<td width="2%">&nbsp;</td>
		  </tr>
		</table>
	</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" style="padding-top:15px">
		
		   <div id="findPO" style="display:none">
		<fieldset>
		<legend>FIND MATERIAL  </legend>
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="21%">&nbsp;</td>
            <td width="28%">&nbsp;</td>
            <td width="51%">&nbsp;</td>
          </tr>
         <!-- <tr>
            <td>&nbsp;</td>
            <td align="center">PO Number </td>
            <td><input name="txtPo" type="text" value="" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="center">Vendor</td>
            <td>
			<input name="txtVendor" type="text" value="" />
			</td>
          </tr>-->
		   <tr>
            <td>&nbsp;</td>
            <td align="center">Reference Name </td>
            <td>
			<div id=txtArea2 >
			<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtbox" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','only_material');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
						</div>
						<div id="search_material" style="display:none;" class="tile" ></div>
			</td>
          </tr>
          <tr>
            <td align="center" colspan="3">
			
			</td>
          </tr>
         
          <tr>
            <td colspan="3" align="center" style="padding-top:3px"><input type="button" name="Submit" value="SEARCH" onClick="search_mode();"/>&nbsp;<input type="button" name="btnClear" value="Clear" onclick="javascript: clear_box();" /></td>
            
          </tr>
        </table></fieldset></div>
		
		</td>
      </tr>
	  <tr>
		  <td colspan="3" align="right"  style="padding-top:15px" bgcolor="#99ccff">{$paging}</td>
		  </tr>
      <tr>
        <td align="center"  width="100%"><fieldset><legend>List View</legend>
          <table width="100%" border="0" cellspacing="0" cellpadding="0" class="paginated">
		  <colgroup>
	<col width="50%" >
	<col width="30%" >
	<col width="20%" >
</colgroup>
<thead>
            <tr>
              <td class="textbox_number_delimited"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}">Reference Name </a></td>
             <!-- <td class="textbox_number_delimited"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=descr{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}">Material Description</a> </td>
              <td class="textbox_number_delimited"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=category_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}">Category</a>  </td>-->
            </tr>
</thead>
			{if $material ne 0}
			{foreach from=$material item=k}
            <tr>
              <td class="td_sub"><a href="detail_material_reference.php?page_action=admin&color=T1&sub_color=T11&mat_id={$k.id}">{$k.name}</a></td>
             <!-- <td class="td_sub">{$k.descr}</td>
              <td class="td_sub">{$k.category_name}</td>-->
            
            </tr>
              {foreachelse}
			       <tr><td colspan="3" class="xtext">No records found</td>
			       </tr>
               {/foreach}
			   {else}
			   
			       <tr><td colspan="3" class="xtext">No records found</td>
			       </tr>
				  {/if}
        </table>
        </fieldset></td>
      </tr>
	  <tr>
		  <td colspan="3" align="right" bgcolor="#99ccff" >{$paging}</td>
		  </tr>
  </table>

</form>
 
  {/capture}
{include file="dialog.tpl" content=$smarty.capture.material  title=$title}
