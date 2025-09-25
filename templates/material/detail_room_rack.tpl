{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
<script language="javascript">
function onReadyState() 
{
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{
		var xmlDoc = req.responseText;
		//alert(xmlDoc);
		var pos=xmlDoc.indexOf('^');
		var len=xmlDoc.length;
		var content=xmlDoc.substring(0,pos);
		//alert(content);
		
		var text=xmlDoc.substring(pos+1,len);
		//alert(text);
		var pos2=text.indexOf('^');
		var n2=text.substring(0,pos2);
		//alert(n2);
		var topic=text.substring(pos2+1,text.length);
		
		//alert(topic);
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		
		if(n2==1) 
		{
			  document.getElementById("check").innerHTML = content;
		}
		
	}
}
 function submit_form()
 {
 	if(document.getElementById("selCategory").value==0)
	{
		alert("Please select a category.");
		document.getElementById("selCategory").focus();
		return false
	}
	if(document.getElementById("txtNo").value.search(/\S/)==-1)
	{
		alert("Please enter the number.");
		document.getElementById("txtNo").focus();
		return false;
	}
	document.getElementById("mode").value="new_add";
	document.frmRoom.submit();
 }
 function room_ajax(str)
    { 
		 sendRequest("../ajax/ajax_room.php","topic=get_result&category="+str,"POST");
    } 
function edit_form()
{
	document.getElementById("mode").value="edit";
	document.frmRoom.submit();
}
</script>
{/literal}
{capture name=room_rack}
<form name="frmRoom" action="" method="post">
	<input type="hidden" name="mode" id="mode" value="" />
	<table width="100%"><tr><td width="41%" valign="top">
		<table width="100%" border="1" cellpadding="0" cellspacing="0">
			<tr>
				<td align="right">Select a category</td><td>:</td><td>
					<select name="selCategory" id="selCategory" onchange="javascript: room_ajax(this.value);">
					<option value="0">--select--</option>
					<option value="room" {if $category eq "room"} selected="selected"{/if}>Location Room</option>
					<option value="racks" {if $category eq "racks"} selected="selected"{/if}>Racks</option>
					<option value="shelf" {if $category eq "shelf"} selected="selected"{/if}>Shelf</option>
					<option value="slot" {if $category eq "slot"} selected="selected"{/if}>Slot</option></select>
				</td>	
			</tr>
			<tr>
					<td align="right">Number</td><td>:</td><td><input type="text" name="txtNo" id="txtNo" value="{$result_set.$fieldname}" /></td>
			</tr>
	  </table>
		<table width="100%" border="0" cellpadding="o" cellspacing="0">
			<tr>
				<td align="center" style="padding-top:15px">
					{if $smarty.request.id}
					<input type="button" name="btnEdit" value="Change" onclick="javascript: edit_form();"  />&nbsp;<input type="button" name="btnAddnew" value="New" onclick="javascript: location.href='detail_room_rack.php'" /> 
					{else}
					<input type="button" name="btnSave" value="Save" onclick="javascript: submit_form();"  />&nbsp;&nbsp;<input type="reset" name="btnClear" value="Clear" />{/if}&nbsp;<input type="button" name="btnBack" value="Back" onclick="javascript: location.href='room_rack_shelf_slot.php'" />
				</td>
			</tr>
	  </table></td>
	  <td width="59%" valign="top">	 
	  <div id="check"> {if $multiResult}
			<table width="100%">
				<tr>
					<td class="head"><u>Allocated {$category} numbers</u></td>
				</tr>
				{foreach from=$multiResult item=arr}
				<tr><td align="center"><a href="detail_room_rack.php?id={$arr.id}&table_name={$smarty.request.table_name}&category={$smarty.request.category}&fieldname={$smarty.request.fieldname}" >{$arr.$fieldname}</a></td></tr>
				{/foreach}
			</table>
			{/if}
	   </div>
	  </td>
  </table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_rack  title=$title}
