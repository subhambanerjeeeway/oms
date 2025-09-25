{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{literal}
<script language="JavaScript">
function GetXmlHttpObject()
{
	var xmlHttp=null;
	try
	{
		// Firefox, Opera 8.0+, Safari
		xmlHttp=new XMLHttpRequest();
	}
	catch (e)
	{
		// Internet Explorer
		try
		{
			xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
		}
		catch (e)
		{
			xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
		}
	}
	return xmlHttp;
}
function roomAll(id,mode)
{
	if(mode=="delete")
	{
		document.getElementById("loader_id_delete_"+id).innerHTML="<image src='../templates/images/ajax-loader.gif' border='0'>";

		if(confirm("Do you really want to delete this? if then all the racks/sections/rows/columns in this room will be deleted.")==true)
		{
			setTimeout("roomAllOperation("+id+",'"+mode+"')",2000);
		}
		else
		{
			document.getElementById("loader_id_delete_"+id).innerHTML='';
		}
	}
	else if(mode=="add")
	{
		document.getElementById("loader_id_add").innerHTML="<image src='../templates/images/ajax-loader.gif' border='0'>";
		setTimeout("roomAllOperation('"+id+"','"+mode+"')",2000);
	}
}
function roomAllOperation(id,mode)
{
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Browser does not support HTTP Request");
		return
	} 
	var url="roomAllOperation.php?id="+id+"&mode="+mode;
	xmlHttp.onreadystatechange=changeRoomAllOperation	
	xmlHttp.open("POST",url,true);
	xmlHttp.send(null);
}

function changeRoomAllOperation() 
{ 
	if (xmlHttp.readyState==4)
	{
		var responseText=xmlHttp.responseText;
		document.getElementById("roomListId").innerHTML=responseText;
		document.getElementById("loader_id_add").innerHTML='';
		
	} 
}
function checkSearchField()
{
	if(document.frmSearch.loc_id_num.value.search(/\S/)==-1)
	{
		alert("Please enter the search criteria.");
		document.frmSearch.loc_id_num.focus();
		return false;
	}
	return true;
}
</script>
{/literal}
{capture name=room_rack}
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
      <tr>
		<td valign="top"><table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
			<tr>
				<td style="padding-left:0px;padding-right:5px;" align="center">
					<div id="search" style="display:none;">
						<fieldset>
							<legend>Search By</legend>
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
									<input type="hidden"  id='material_name_idval'  name='material_name_idval' /></div>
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
				<td align="left">
				<form name="frmSearch" id="frmSearch" action="room_list.php" method="post" onsubmit="javascript: return checkSearchField();">
				<input type="hidden" name="mode" value="search" />
				<table cellpadding="0" cellspacing="0" border="0">
				 <tr>
					<td>
						<div id=material_location_area >
						<input type="text" name="loc_id_num" cols="20" rows="1" autocomplete="off" class="txtbox" id="loc_id_num" onkeyup="specified_search_function(this.value,'search_material_loc','inventory_column','loc_id_num',this.value,'loc_id_num','material_location_area','material_location');" value="" >
						<input type="hidden"  id='loc_id_num_idval'  name='loc_id_num_idval' />
						</div>
						<div id="search_material_loc" style="display:none; width:173px; background:transparent" class="tile"></div>
					</td>
					<td>&nbsp;</td>
					<td>
						<input type="submit" name="search" id="search" value=" search ">
					</td>
				</tr>
				</table>
				</form>
				</td>
			</tr>
			<tr>
				<td align="left">&nbsp;</td>
			</tr>
			<tr>
				<td align="right" bgcolor="#99ccff">{$paging}</td>
			</tr>   	
		</table></td>
	</tr>
	<tr>
		<td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td><div id="shipping">
				<table width="100%" border="0" cellpadding="2" cellspacing="2">
					<tr>
						<td>&nbsp;</td>
					</tr>
				</table>
				</div></td>
			</tr>
		</table></td>
	
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset>
					<legend>{$title}</legend>
					<table width="100%" cellpadding="2" cellspacing="2" border="0">
						<tr>
							<td width="16%" align="center" class="head"><strong>Room Name</strong></td>
							<td width="16%" align="center" class="head"><strong>Racks(Count)</strong></td>
							<!--td width="16%" align="center" class="head"><strong>Sections(Count)</strong></td-->
							<td width="16%" align="center" class="head"><strong>Level(Count)</strong></td>
							<!--<td width="16%" align="center" class="head"><strong>Columns(Count)</strong></td>
							 <td width="20%" align="center" class="head"><strong>Cells(Count)</strong></td> -->
						</tr>
						<tr>
							<td colspan="6" id="roomListId">
							<table width="100%" cellpadding="0" cellspacing="0" border="0">
								{if $material ne ''}
								{foreach from=$material item=k name=inventory_room}
								<tr>
									<td width="16%" align="center">
									<a href="rack_list.php?roomid={$k.id}">{$k.room_name}</a>
									</td>
									<td width="16%" align="center">{if $k.rack_count eq ''}0{else}{$k.rack_count}{/if}</td>
									<!--td width="16%" align="center">{if $k.section_count eq ''}0{else}{$k.section_count}{/if}</td-->
									<td width="16%" align="center">{if $k.row_count eq ''}0{else}{$k.row_count}{/if}</td>
									<!-- <td width="16%" align="center">{if $k.column_count eq ''}0{else}{$k.column_count}{/if}</td>
									 <td align="center" width="20%">{if $k.cell_count eq ''}0{else}{$k.cell_count}{/if}</td> -->
								</tr>
								{/foreach}
								{else}
								<tr>
									<td colspan="6">No Types were found in the search</td>
								</tr>
								{/if}
							</table></td>
						</tr>
					</table>
				</fieldset> 
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">{$paging}</td>
	</tr>   
	<tr>
		<td valign="top">&nbsp;</td>
	</tr>
</table>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_rack  title=$title}
