{include file="js/insertRow_js.tpl"}
{literal}
<script language="javascript">
	
	function edit_form()
	{
		if(document.getElementById("location_room").value == 0)
		{
		   alert("Please select a room.");
		   document.getElementById("location_room").focus();
		   return false;
		}
		if(document.getElementById("racks").value == 0)
		{
		   alert("Please select a rack.");
		   document.getElementById("racks").focus();
		   return false;
		}
		if(document.getElementById("shelf").value == 0)
		{
		   alert("Please select a shelf.");
		   document.getElementById("shelf").focus();
		   return false;
		}
		if(document.getElementById("slot").value == 0)
		{
		   alert("Please select a slot.");
		   document.getElementById("slot").focus();
		   return false;
		}
		document.getElementById("mode").value="edit";
		document.frmRoomlink.submit();
	}
</script>
{/literal}
{capture name=room_location_link}
<form action="location_room.php?mat_id={$mat_id}&popup=1" method="post" name="frmRoomlink" id="frmRoomlink" enctype="multipart/form-data">
<input type="hidden"  name="mode" id="mode" value="" />

<fieldset><legend></legend>
<table width="34%" border="0" cellpadding="5" cellspacing="5" align="center">
 				<tr>
			      <td colspan="3" align="center"><span class="style1">{$smarty.request.err}</span></td>
			   </tr>
               <tr>
			      <td colspan="3" align="center"><span class="style1">*</span>Indicates mandatory fields</td>
			   </tr>
               <tr>
			    	<td  align="center"><strong>Room Number</strong><span class="style1">*</span></td><td>:</td><td align="center">{include file="dropdown.tpl" var=$location_room  field="number" name="location_room" index=$all_id.room_id}</td>
			  </tr>
			   <tr>	<td  align="center"><strong>Racks Number</strong><span class="style1">*</span></td><td>:</td> <td align="center">{include file="dropdown.tpl" var=$racks  field="rack_no" name="racks"  index=$all_id.rack_id}</td>
			  </tr>
               <tr>  	<td align="center"><strong> Shelf Number </strong><span class="style1">*</span></td><td>:</td> <td align="center">{include file="dropdown.tpl" var=$shelf  field="shelf_no" name="shelf"  index=$all_id.shelf_id}</td>
			  </tr>
			   <tr>	<td  align="center"><strong>Slot Number</strong><span class="style1">*</span></td><td>:</td><td align="center">
						 {include file="dropdown.tpl" var=$slot  field="slot_no" name="slot" index=$all_id.slot_id}</td>			
               </tr>
			   <tr><td align="center" colspan="9" style="padding-top:10px;">
			   <input type="button" name="btnBack" value="Close" onclick="javascript: window.close();" />
			   <input type="button" name="btnChange" value="Save" onClick="javascript: edit_form();">&nbsp;
			   
			   </td></tr>
  </table>
</fieldset>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_location_link title= $title}