{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
{/literal}
{capture name=room_rack}
<form name="frmtesttype" action="" method="post">
<input type="hidden" name="mode" value="" />
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td valign="top" align="left"><table border="0" align="left" cellpadding="0" cellspacing="0">
            <tr>
              <td><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit2" value="List all" onClick="javascript: location.href='room_rack_shelf_slot.php?page_action=material&color=A7&sub_color=A71'"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit3" value="Add links" onClick="javascript: location.href='add_location_room_link.php?page_action=material&color=A7&sub_color=A71'"></td>
              </tr>
          </table></td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top">
		
		
		
		<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td style="padding-left:0px;padding-right:5px;">
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  
</table>
</td></tr></table>

<table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
  <tr>
    <td style="padding-left:0px;padding-right:5px;" align="center">
	<div id="search" style="display:none;"><fieldset><legend>Search By</legend>
          <table width="100%" border="0" cellspacing="2" cellpadding="2">
            <tr>
              <td colspan="9" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
            </tr>
			<tr>
			   <td class="txtBlackbold_normal">Test Name</td>
			   <td ><div id="testtype_div" ><textarea name="name" cols="20" rows="1" class="txtbox" id="name" onkeyup="common_search_function(this.value,'test_type_name','test_master','test_name',this.value,'name','testtype_div');" ></textarea><input type="hidden"  id='name_idval'  name='name_idval' />
				</div>
				<div id="test_type_name" style="display:none;" ></div></td>
			</tr>
			
			<tr>
			   <td class="txtBlackbold_normal">Material Name</td>
			   <td ><div id="material_div" ><textarea name="material_name" cols="20" rows="1" class="txtbox" id="material_name" onkeyup="common_search_function(this.value,'material_name_div','material_master','material_name',this.value,'material_name','material_div');" ></textarea>
			   <input type="hidden"  id='material_name_idval'  name='material_name_idval' />
				</div>
				<div id="material_name_div" style="display:none;" ></div></td>
			</tr>
			
			
			
            
			<tr>
              <td class="txtBlackbold_normal" colspan="9" align="center"><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
              
                
                
            </tr>
          </table>
    </fieldset>
    </div>
	</td>
    </tr>
     <tr>
	     <td align="right" bgcolor="#99ccff">
		       {$paging}
		 </td>
	 </tr>   
		
</table>
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
        
          <tr>
            <td><div id="shipping" ><table width="100%" border="0" cellpadding="2" cellspacing="2">
                <tr>
            
              </tr>
            </table>
            </div></td>
          </tr>
        </table>
		<div id="coa" > <table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              
            </tr>
          </table>
		  
		  
		  </div>
		 <div id="ffh" align="center" ><fieldset><legend>{$title}</legend>
		     <table width="100%" border="0" cellpadding="2" cellspacing="2">
               
               <tr>
						<td width="29%" align="center" class="head"><strong>Location Room <a href="detail_room_rack.php?page_action=material&color=A7&sub_color=A71">[+]</a> </strong></td>
						<td width="32%" align="center" class="head"><strong> Racks <a href="detail_room_rack.php?page_action=material&color=A7&sub_color=A71">[+]</a></strong></td>
						<td width="28%" align="center" class="head"><strong>Shelf<a href="detail_room_rack.php?page_action=material&color=A7&sub_color=A71">[+]</a></strong></td>
						<td width="11%" align="center" class="head"><strong>Slot<a href="detail_room_rack.php?page_action=material&color=A7&sub_color=A71">[+]</a></strong></td>
                 
               </tr>
			   {foreach from=$material item=k}
				<tr>
						<td align="center"><a href="add_location_room_link.php?id={$k.rrssid}">{$k.rnumber}</a></td>
						<td align="center">{$k.rack_no}</td>
						<td align="center"><!--<a href="test_type_detail.php?id={$k.ttmid}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}">-->{$k.shelf_no}</td>
						<td class="" align="center">{$k.slot_no}</td>
			   </tr>
			   {foreachelse}
			       <tr>
				   		<td colspan="3">No Types were found in the search</td>
					</tr>
               {/foreach}

             </table>
		 </fieldset> 
		 </div></td>
  </tr>
  <tr>
	     <td align="right" bgcolor="#99ccff">
		       {$paging}
		 </td>
	 </tr>   
</table>
		
	

		
		</td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_rack  title=$title}
