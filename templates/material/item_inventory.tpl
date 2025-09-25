{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{literal}

<script language="javascript">
show_hide(1);
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
	if(str!=2)
	{
		document.getElementById(str).style.display="block";
	}
	if(str==2){
		location.href="box_label.php";
	}
}

function search_result()
{
    document.frmItem.mode.value="search";
	document.frmItem.submit();
}
function restart_all()
{
  document.getElementById("Item").value="";
  document.getElementById("Item_number").value="";
  document.getElementById("batch_code").value="";
}
function option_show(str)
{
   
   document.getElementById(str).style.display="block"; 
   if(str==2)
   {
		document.getElementById("1").style.display="none";    
   }else{
   		document.getElementById("2").style.display="none";    
   }
}
</script>
{/literal}



<form name="frmItem" action="item_inventory.php" method="post">
<input type="hidden" name="mode" value="" />
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
      <td>&nbsp;</td>
      </tr>
      <tr>
       <td align="left" valign="top">
         <table width="8%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%" style="margin-left:0;"><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')" class="buttons"></td>
    <td align="center" valign="middle" width="34%">{if $smarty.session.mode_search eq "search"}<input class="buttons" type="button" name="Submit2" value="List all" onClick="javascript: location.href='item_inventory.php?mode=all'">{/if}</td>
    <td align="center" valign="middle" width="33%"></td>
  </tr>
</table>
<div style="clear:both;"></div>
       </td>
      </tr>
            <tr>
      <td valign="top">{capture name=item}</td>
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td valign="top" align="left" class="item_page_serch_bar">
          <div style="float:right">{$paging}</div>
		 </td>
      </tr>
     
      <tr>
        <td valign="top">
			<table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
				<tr>
					<td style="padding-left:0px;padding-right:5px;" align="center">
						<div id="search" style="display:none; background:#fff;">
							<table width="100%" border="0" cellspacing="2" cellpadding="2">
                                				<tr>
									<td colspan="2">&nbsp;</td>
								</tr>
								<tr>
									<td colspan="9" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
								</tr>
								<tr>
                                    					<td width="7%">&nbsp;</td>
									<td class="txtBlackbold_normal" colspan="9" align="left" style="margin:0; padding:0;"><input type="button" class="buttons" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" class="buttons" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal" width="7%">Item Name :</td>
                                    					<td align="left" valign="top"><div id="Item_div" >

									<input type="text" name="Item" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item" onkeyup="specified_search_function(this.value,'item_item','item_master','item',this.value,'Item','Item_div','different_table');" value="">
									</div>
									<div id="item_item" style="display:none;" class="tile"></div></td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal">Item Code &nbsp;:</td>		
									<td align="left" valign="top"><div id="Item_code_div" >
									<input type="text" name="Item_number" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item_number" onkeyup="specified_search_function(this.value,'item_code','item_master','item_number',this.value,'Item_number','Item_code_div','different_table');" value=""><input type="hidden"  id='Item_idval'  name='Item_idval' />
									</div>
									<div id="item_code" style="display:none;" class="tile" ></div></td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal">Batch Code &nbsp;:</td>
									<td align="left" valign="top"><div id="txtAreabatchcode" >
									<input type="text" name="batch_code" id="batch_code" value="" class="txtboxs" AUTOCOMPLETE=OFF onkeyup="specified_search_function(this.value,'search_batch_code','vendor_master','pbbi.batch_code',this.value,'batch_code','txtAreabatchcode','common_batch_search');">
									<input type="hidden"  id='batch_code_idval'  name='batch_code_idval' value="" />
									</div>
									<div id="search_batch_code" style="display:none;" class="tile"></div>
									</td>
								</tr>
								<tr>
                                    					<td width="7%">&nbsp;</td>
									<td class="txtBlackbold_normal" colspan="9" align="left" style="margin:0; padding:0;"><input type="button" class="buttons" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" class="buttons" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
								</tr>
							</table>
						</div>
					</td>
				</tr>
				<tr>
				  <td align="right">&nbsp;
						
				  </td>
				</tr>   
			
			</table>
		
		 <div id="ffh" align="center" style=" background:#fff;">
		     <table width="100%" border="0" cellpadding="4" cellspacing="1">
               
               <tr>
			   	<td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>


<a href="?sel_search={$smarty.get.sel_search}&row_per_page={$smarty.get.row_per_page}&order_by=item_number{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Item Code</a>


				</strong></td>
                 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong><a href="?sel_search={$smarty.get.sel_search}&row_per_page={$smarty.get.row_per_page}&order_by=item{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Item Name</a> </strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>Batch Code</strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>Final Item Size </strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>Manufactured Qty</strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>Created By</strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>Created On</strong></td>
				 
                 
               </tr>
			   {foreach from=$items item=k}
				   <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
					 	<td align="left" style="border:1px solid #eee;">&nbsp;<a target="_blank" href="item_detail.php?id={$k.item_id}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}&page_action=item&color=Z1">{$k.item_number}</a></td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;<a target="_blank" href="item_detail.php?id={$k.item_id}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}&page_action=item&color=Z1">{$k.item_name}</a></td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;<a target="_blank" href="../batch_production/completed_batch.php?batch_id={$k.batch_id}&page_action=batch">{$k.batch_code}</a></td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;{$k.final_item_size}</td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;{$k.batch_qty} {$k.unit_name}</td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;{$k.created_by}</td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;{include file=date.tpl date=$k.modified_on}</td>
						 
						 
						 
				</tr>
			   {foreachelse}
			       <tr>
				   		<td colspan="3">No items were found in the search</td>
				</tr>
               {/foreach}

             </table>
		 
		 </div></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
       <tr>
	     <td align="right" class="item_page_serch_bar">
		       {$paging}
		 </td>
	 </tr>   
</table></td></tr></table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.item  title=$title}
