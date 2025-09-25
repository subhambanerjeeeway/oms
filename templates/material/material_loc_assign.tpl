{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}
{capture name=room_rack}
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
		function populateLocationLoading(roomid)
		{
			document.getElementById("roomPopulationId").innerHTML="<image src='../templates/images/ajax-loader.gif' border='0'>";
			setTimeout("populateLocation('"+roomid+"')",2000);
			
		}
		function populateLocation(roomid)
		{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="../material/roomPopulation.php?roomid="+roomid;
			xmlHttp.onreadystatechange=changePopulateLocation	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		function changePopulateLocation() 
		{ 
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				document.getElementById("roomPopulationId").innerHTML=responseText;
				
			} 
		}
		function checkRoomField()
		{	
			if(document.frmMaterialAssign.roomid.value.search(/\S/)==-1)
			{
				alert("Please select the room.");
				document.frmMaterialAssign.roomid.focus();
				return false;
				
			}
			if(document.getElementById("cid[]").value.search(/\S/)==-1)
			{
				alert("Please select the location.");
				document.getElementById("cid[]").focus();
				return false;
				
			}
			document.frmMaterialAssign.submit();
			return true;
		}
		function un_assign_location()
		{
			document.frmMaterialAssign.mode.value='un_assign_location';
			document.frmMaterialAssign.submit();
		}	
	</script>
{/literal}
<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset style="padding-top:3px;">
					<legend>{$title}</legend>
					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr><td align="left" width="20%" valign="top"><strong>Material Code</strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top">{$material_code}</td></tr>
						<tr><td align="left" width="20%" valign="top"><strong>Material Name</strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top">{$material_name|wordwrap:50:"<br/>"}</td></tr>
					</table>
			
					<form name="frmMaterialAssign" id="frmMaterialAssign" action="{$smarty.server.PHP_SELF}" method="post">
					<input type="hidden" name="mode" value="{$mode}" />
					<input type="hidden" name="qcid" value="{$qcid}" />
					<input type="hidden" name="cid_prev" value="{$cid_prev}" />
					{if $batch_id}
					  <input type="hidden" name="batch_id" value="{$batch_id}" />
					{/if}
					<input type="hidden" name="material_code" value="{$material_code}" />
					<input type="hidden" name="return_url" id="return_url" value="{$return_url}">
					<input type="hidden" name="page" id="page" value="{if $page ne ''}{$page}{else}1{/if}">
						

					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td width="20%" align="left" class="head"><strong>Room</strong></td>
							<td width="1%" align="center" class="head"><strong>:</strong></td>
							<td width="12%" align="left" class="head">
								<select name="roomid" id="roomid" onchange="javascript:populateLocationLoading(this.value)">
									<option value="">select Room</option>
									{foreach from=$inventory_room item=k name=inventory_room}
										<option value="{$k.id}" {if $k.id==$roomid}selected{/if}>&nbsp;{$k.room_name}</option>
									{/foreach}
								</select>
							</td>
							<td align="left" width="35%" id="roomPopulationId">
							{if $mode=='edit_location'}
								<select name="cid[]" id="cid[]" multiple="multiple">
									{foreach from=$inventory_cell item=col name=inventory_cell}
									<option value="{$col.id}" {foreach from=$selected_inventory_cell item=sel_cell}	{if $col.id eq $sel_cell.id }selected{/if} {/foreach}>&nbsp;{$col.loc_id_num}&nbsp;</option>
									{/foreach}
								</select>
							{/if}
							</td>
							<td {if $mode=='edit_location'} width="16%" {else} width="32%" {/if} align="left" class="head" {if $mode=='edit_location'} colspan="2" {else} colspan="3" {/if}><input type="button" name="material_assign" id="material_assign" value=" Assign " onclick="javascript: return checkRoomField()"></td>
							{if $mode=='edit_location'}
							<td width="16%" align="left" class="head" colspan="3">
							<input type="button" name="material_assign" id="material_assign" value=" Un-assign " onclick="javascript: un_assign_location('')">
							</td>
							{/if}
						</tr>
						<tr>
							<td align="center" style="color: #0066FF; padding-top: 10px;" colspan="6">Hint : Hold [ctrl + click] to select multiple locations</td>
						</tr>
					</table>
					</form>
				</fieldset> 
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_rack  title=$title}
