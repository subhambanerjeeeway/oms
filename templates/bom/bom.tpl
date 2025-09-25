{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{include file="js/lightbox.tpl"}

<script language="javascript">

function search_by_div(str)
{ldelim}
   //alert(str);
   document.frmBOM.mode.value=str;
   document.frmBOM.submit();
{rdelim}
</script>

<div style="margin:20px 0 0 0; width:100%">{capture name=bom}</div>

<form name="frmBOM" action="#" method="post" enctype="multipart/form-data"> 

<input type="hidden" name="mode" value="" />
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<tr>
   <td class="item_page_serch_bar" align="left">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="middle" style="padding:0 0 0 10px;">
              {if $smarty.session.add_record eq "1"}<input type="button" name="add" value="New BOM" onclick="javascript: location.href='detail_bom.php?page_action=item&color=Z2'" class="buttons" />{/if}&nbsp;<input  type="button" name="btnarch" value="Search" onclick="javascript: document.getElementById('search').style.display='block';" class="buttons" />&nbsp;<input type="button" name="btnAll" value="ALL" onclick="javascript:  location.href='bom.php?page_action=item&color=Z2&view=all'" class="buttons" />
            </td>
            <td>
              <div style="float:right">{$paging}</div>
            </td>
          </tr>
        </table>
     </td>
  </tr>
 <tr>
	<td align="center" valign="top">
		<div id="search" style="display:none; background:#eeeeee; padding:0;">
		     <table width="586" >
		     	<tr>
				<td colspan="2" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
			</tr>
			<tr>
				<td colspan="3" style="padding-left:100px; padding-top:10px"><input type="button" name="btnSearch" value="Search" onclick="javascript: search_by_div('search');" class="buttons" />&nbsp;<input type="reset" name="btnReset" value="Reset" class="buttons"  /></td>
			</tr>
			<tr>
				<td width="218" style="background:#dfdfdf;" align="center">Item Name</td>
				<td width="218" style="background:#dfdfdf;" align="center">Item Code</td>
			</tr>
			<tr>
				<td valign="top">
				<div id="txtArea1" ><input type="text" AUTOCOMPLETE=OFF name="txtItem" class="txtboxs" id="txtItem" onkeyup="common_search_function(this.value,'search_item','item_master','item',this.value,'txtItem','txtArea1');" ><input type="hidden"  id='item_idval'  name='item_idval' /></div>
				<div id="search_item" style="display:none;" class="tile"></div></td>
				<td valign="top"><div id="txtArea3" ><input type="text" name="txtCode" AUTOCOMPLETE=OFF class="txtboxs" id="txtCode" onkeyup="common_search_function(this.value,'search_item_code','item_master','item_number',this.value,'txtCode','txtArea3');" ><input type="hidden"  id='item_idval'  name='item_idval' /><input type="hidden"  id='item_idval'  name='item_idval' /></div>
				<div id="search_item_code" style="display:none;" class="tile" ></div>
				</td>
			</tr>
			<tr>
				<td colspan="3" style="padding-left:100px; padding-top:10px"><input type="button" name="btnSearch" value="Search" onclick="javascript: search_by_div('search');" class="buttons" />&nbsp;<input type="reset" name="btnReset" value="Reset" class="buttons"  /></td>
			</tr>
		  </table>
		</div>
	</td>

</tr>
  <tr>
		  <td colspan="3" align="right" >&nbsp;</td>
</tr>
  <tr>
    <td width="100%" colspan="3" style="background:#fff;"><table width="100%" border="0" cellpadding="4" cellspacing="1">
      <tr>
        <td align="center" class="textbox_text_delimited" width="24%" style="background:#dfdfdf; border:none;"><strong><a href="?sel_search={$smarty.get.sel_search}&row_per_page={$row_per_page}&order_by=item{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$page}" style="font-weight:bold; color:#000; font-size:11px;">Item Name</a></strong></td>
		<td align="center" class="textbox_text_delimited" width="24%" style="background:#dfdfdf; border:none;"><strong><a href="?sel_search={$smarty.get.sel_search}&row_per_page={$row_per_page}&order_by=item_number{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$page}" style="font-weight:bold; color:#000; font-size:11px;">Item Code</a></strong></td>
		<td width="76%" align="left" class="textbox_text_delimited" style="background:#dfdfdf; border:none;"><strong>Edit</strong></td>
      </tr>
	  
	   {assign var=count value=1}
	   {foreach from=$distinct_arr item=bom_detail1} 
		 
			<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
			<td style="border:1px solid #eee;">
			  <a href="detail_bom.php?item_id={$bom_detail1.item_master_id}&page_action=item&color=Z2" onClick="" >
				{foreach from=$bom_detail item=t1}
					{if $t1.imid eq $bom_detail1.item_master_id && $count eq "1"}
						{$bom_detail1.item}
						{assign var=count value=$count+1}
					{/if}
				{/foreach}
				</a>
				
			 </td>{assign var=count value=1}
			 <td align="center" style="border:1px solid #eee;">
				{foreach from=$bom_detail item=t1}
					{if $t1.imid eq $bom_detail1.item_master_id && $count eq "1"}
						{$bom_detail1.item_number}
						{assign var=count value=$count+1}
					{/if}
				{/foreach}
			 	
			 </td>
			<td style="border:1px solid #eee;">
				<input  type="button" name="btnarch" value="Edit" onclick="javascript: document.location='detail_bom.php?item_id={$bom_detail1.item_master_id}&page_action=item&color=Z2';" class="buttons" />
			</td>
		</tr>
		{assign var=count value=1}
	{/foreach}
	 
    </table>
	</td>
   
  </tr>
  <tr><td>&nbsp;</td></tr>
	<tr>
			<td colspan="3" align="right" class="item_page_serch_bar">{$paging}</td>
	</tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.bom  title=$title}