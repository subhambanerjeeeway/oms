{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}

<script language="javascript">
function new_po()
{ldelim}
	window.location.href="new_material.php";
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
		location.href="material.php?mode=all";
	}else{
	    document.getElementById("search").style.display="block";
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
<table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%" style="margin-left:0;">
    {if $smarty.session.add_record eq "1"}
    <input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_po();" class="buttons" />
    
    {/if}</td>
    <td align="center" valign="middle" width="34%"><input type="button" value="  VIEW ALL  " onClick="javascript: view_all('main');" class="buttons" /></td>
    <td align="center" valign="middle" width="33%"><input type="button" value="  SEARCH  " onClick="javascript: view_all('search');" class="buttons" /></td>
  </tr>
</table>
<div style="clear:both;"></div>
<div style="margin:20px 0 0 0; width:100%">{capture name=material}</div>
<form name="frmPoreport" action="material.php" method="post" enctype="multipart/form-data" onclick="">
<input type="hidden" name="mode" value="" />
<input type="hidden" name="mode_search" value="" />
<table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin:20px 0 0 0;">

   <tr>
   <td class="material_page_search_bar" align="left">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="middle" style="padding:0 0 0 10px;">
              &nbsp;&nbsp;
            </td>
            <td>
              <div style="float:right">{$paging}</div>
            </td>
          </tr>
        </table>
     </td>
  </tr>
</table>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	<td align="center" style="padding-top:15px">
		<div id="search" style="display:none;">
		<table width="100%" border="0" cellspacing="2" cellpadding="3">
			<tr>
				<td colspan="2" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="left" style="padding-top:3px"><input type="button" name="Submit" value="SEARCH" onClick="search_mode();"/>&nbsp;<input type="button" name="btnClear" value="CLEAR" onclick="javascript: clear_box();" /></td>
			</tr>
			<tr>
				<td width="113">&nbsp;</td>
				<td width="1003">&nbsp;</td>
			</tr>
			<tr>
				<td align="center">Material Name&nbsp;&nbsp;:</td>
				<td><div id=txtArea2 >
					<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtbox" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','only_material');" value="" >
					<input type="hidden"  id='material_idval'  name='material_idval' />
					</div>
				<div id="search_material" style="display:none;" class="tile" ></div></td>
			</tr>
			<tr>
				<td align="center" colspan="2">
			</td>
			<tr>
				<td align="center">Material ID&nbsp;&nbsp;:</td>
				<td>
					<div id=txtArea2 >
						<input type="text" name="search_material_id" cols="20" rows="1" class="txtbox" id="search_material_id" 
					</div>
					<div id="search_material" style="display:none;" class="tile" ></div>
				</td>
			</tr>
			<tr>
				<td align="center" colspan="2"></td>
          		</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="left" style="padding-top:3px"><input type="button" name="Submit" value="SEARCH" onClick="search_mode();"/>&nbsp;<input type="button" name="btnClear" value="CLEAR" onclick="javascript: clear_box();" /></td>
			</tr>
        	</table></div>
	</td>
      </tr>
      <tr>
        <td align="center"  width="100%">
          <table width="100%" border="0" cellspacing="1" cellpadding="4" style="background:#fff; margin:10px 0 0 0;">
		  <!--<colgroup>
            <col width="50%">
            <col width="30%">
            <col width="20%">
        </colgroup>-->
<thead>
            <tr>
			<td class="textbox_number_delimited" width="10%" style="background:#dfdfdf; border:none; padding:5px; width:10%;"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=mmid{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Material ID </a></td>
              <td class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;" width="20%"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=material_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Material Name </a></td>
			<td class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;" width="20%"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=category_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Category</a>  </td>
              <td class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;" width="50%"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=descr{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Material Description</a> </td>
              
            </tr>
</thead>
			{if $material ne 0}
			{foreach from=$material item=k}
            <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
			 <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" width="10%"><a href="detail_material.php?page_action=material&color=A4&mat_id={$k.mmid}">
											 {assign var=count_digit value=$k.mmid|count_characters}
											{assign var=cont value=0}
											{section name=foo start=$count_digit loop=4}
												{assign var=cont value=$cont|cat:'0'}
											{/section}
											{$cont}{$k.mmid}
											</a>
			  </td>
              <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><a href="detail_material.php?page_action=material&color=A4&mat_id={$k.mmid}">{$k.material_name|escape}&nbsp;{$k.mat_strength}
			   {foreach from=$units item=unit}
				   {if $unit.id eq $k.strength_unit}
						{$unit.name}
					
				   {/if}
			   {/foreach}</a></td>
			  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" >{$new_cat_chain[$k.mcmid].new_cat_name}</td>
              <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" align="left">{$k.descr}&nbsp;</td>
           </tr>
              {foreachelse}
			       <tr><td colspan="4" class="xtext">No records found</td>
			       </tr>
               {/foreach}
			   {else}
<tr><td colspan="4" class="xtext">No records found</td>
			       </tr>
				  {/if}
        </table>
        </td>
      </tr>
      <tr><td>&nbsp;</td></tr>
	  <tr>
		  <td colspan="3" align="right" class="material_page_search_bar">{$paging}</td>
		  </tr>
  </table>

</form>
  {if $smarty.post.mode eq "main"}
		<script type="text/javascript">
				  document.getElementById("findPO").style.display="none";
	   </script>
	{/if}
  {/capture}
{include file="dialog.tpl" content=$smarty.capture.material  title=$title}
