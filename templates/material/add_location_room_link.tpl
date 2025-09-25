{include file="js/insertRow_js.tpl"}
{literal}
<script language="javascript">
	function prev_value(str,str1)
	{
	     if(document.getElementById(str).value==0)
		{
			alert("Please select the previous value.");
			document.getElementById(str).focus();
			document.getElementById(str1).value=0;
			return false
		}
		
	}
	function submit_form()
	{
		//alert("kunal");
		document.getElementById("mode").value="add";
		document.frmRoomlink.submit();
	}
	function edit_form()
	{
		document.getElementById("mode").value="edit";
		document.frmRoomlink.submit();
	}
</script>
{/literal}
{capture name=room_location_link}
<form action="" method="post" name="frmRoomlink" id="frmRoomlink" enctype="multipart/form-data">
<input type="hidden"  name="mode" id="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="" />
<input type="hidden" name="radActive" id="radActive" value="">

<fieldset><legend>Link The room number with others</legend>
<table width="34%" border="0" cellpadding="5" cellspacing="5" align="center">
 				<tr>
			      <td colspan="3" align="center"><span class="style1">{$smarty.request.err}</span></td>
			   </tr>
               <tr>
			      <td colspan="3" align="center"><span class="style1">*</span>Indicates mandatory fields</td>
			   </tr>
               <tr>
			    	<td  align="center"><strong>Room Number</strong><span class="style1">*</span></td><td>:</td><td align="center">{include file="dropdown.tpl" var=$location_room  field="number" name="location_room" index=$total_info.roomid}</td>
			  </tr>
			   <tr>	<td  align="center"><strong>Racks Number</strong><span class="style1">*</span></td><td>:</td> <td align="center">{include file="dropdown.tpl" var=$racks  field="rack_no" name="racks" extra="onchange='prev_value("location_room","racks");'" index=$total_info.rkid}</td>
			  </tr>
               <tr>  	<td align="center"><strong> Shelf Number </strong><span class="style1">*</span></td><td>:</td> <td align="center">{include file="dropdown.tpl" var=$shelf  field="shelf_no" name="shelf" extra="onchange='prev_value("racks","shelf");'" index=$total_info.sid}</td>
			  </tr>
			   <tr>	<td  align="center"><strong>Slot Number</strong><span class="style1">*</span></td><td>:</td><td align="center">
						 {include file="dropdown.tpl" var=$slot  field="slot_no" name="slot" extra="onchange='prev_value("shelf","slot");'" index=$total_info.slid}</td>			
               </tr>
			   <tr><td align="center" colspan="9" style="padding-top:10px;">
			   {if $total_info.roomid}
			   <input type="button" name="btnChange" value="Save" onClick="javascript: edit_form();">&nbsp;<input type="button" name="btnReset" value="Clear" onclick="javascript: location.href='add_location_room_link.php?page_action=material&color=A7&sub_color=A71';">
			   {else}
			   <input type="button" name="btnSave" value="Save" onClick="javascript: submit_form();">&nbsp;<input type="reset" name="btnReset" value="Clear" >
			   {/if}&nbsp;<input type="button" name="btnBack" value="Back" onclick="javascript: location.href='room_rack_shelf_slot.php?page_action=material&color=A7&sub_color=A71';" />
			   </td></tr>
  </table>
</fieldset>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_location_link title= $title}