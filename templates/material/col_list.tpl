{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
	<script language="JavaScript">
		function add_col()
		{
			document.frmColList.submit();
		}
	</script>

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
		function colAll(id,roomid,rackid,rowid,mode)
		{
			if(mode=="delete")
			{
				document.getElementById("loader_id_delete_"+id).innerHTML="<image src='../templates/images/ajax-loader.gif' border='0'>";
		
				if(confirm("Do you really want to delete column?")==true)
				{
					setTimeout("colAllOperation("+id+","+roomid+","+rackid+",'"+rowid+"','"+mode+"')",2000);
				}
				else
				{
					document.getElementById("loader_id_delete_"+id).innerHTML='';
				}
			}
			else if(mode=="add")
			{
				document.getElementById("loader_id_add").innerHTML="<image src='../templates/images/ajax-loader.gif' border='0'>";
				setTimeout("colAllOperation('"+id+"',"+roomid+",'"+rackid+"','"+rowid+"','"+mode+"')",2000);
			}
		}
		function colAllOperation(id,roomid,rackid,rowid,mode)
		{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="colAllOperation.php?id="+id+"&roomid="+roomid+"&rackid="+rackid+"&rowid="+rowid+"&mode="+mode;
			xmlHttp.onreadystatechange=changeColAllOperation	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		
		function changeColAllOperation() 
		{ 
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				document.getElementById("colListId").innerHTML=responseText;
				document.getElementById("loader_id_add").innerHTML='';
				
			} 
		}
	</script>
{/literal}
{capture name=room_rack}
<form name="frmColList" id="frmColList" action="add_cols.php" method="post">
<input type="hidden" name="roomid" value="{$roomid}" />
<input type="hidden" name="rackid" value="{$rackid}" />
<input type="hidden" name="sectionid" value="{$sectionid}" />
<input type="hidden" name="rowid" value="{$rowid}" />
</form>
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
				<td align="right">Return to <a href="row_list.php?roomid={$roomid}&rackid={$rackid}&sectionid={$sectionid}">Row List</a> | <a href="room_list.php">Room List</a></td>
			</tr>
			<tr>
				<td align="right">&nbsp;</td>
			</tr>
			<tr>
				<td align="right" bgcolor="#99ccff">{$paging}</td>
			</tr>   	
		</table></td>
	</tr>
	<tr>
		<td valign="top">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset>
					<legend>{$title}</legend>
					<table width="100%" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td width="16%" align="center" class="head"><strong>Room Name </strong></td>
							<td width="16%" align="center" class="head"><strong>Rack No</strong></td>
							<!--td width="16%" align="center" class="head"><strong>Section Name</strong></td-->
							<td width="16%" align="center" class="head"><strong>Row No 
							</strong></td>
							<td width="16%" align="center" class="head"><strong>Column No<a href="javascript: colAll('',{$roomid},{$rackid},{$rowid},'add');">[+]</a></strong>&nbsp;<span id="loader_id_add">&nbsp;</span></td>
							<!-- <td width="20%" align="center" class="head"><strong>Cells(Count)</strong></td> -->
						</tr>
						<tr>
							<td colspan="6" id="colListId">
							<table width="100%" cellpadding="0" cellspacing="0" border="0">
								{if $inventory_cols ne ''}
								{foreach from=$inventory_cols item=k name=inventory_cols}
								<tr>
									<td align="center" width="16%">{$k.room_name}</td>
									<td align="center" width="16%">{$k.rack_number}</td>
									<!--td align="center" width="16%">{$k.section_name}</td-->
									<td align="center" width="16%">{$k.row_number}</td>
									<td align="center" width="16%">
									<!-- <a href="cell_list.php?roomid={$roomid}&rackid={$rackid}&sectionid={$sectionid}&rowid={$rowid}&colid={$k.id}">{$k.column_number}</a> -->
									{$k.column_number}
									{if $smarty.foreach.inventory_cols.total eq $smarty.foreach.inventory_cols.iteration}
									<a href="javascript:colAll({$k.id},{$roomid},{$rackid},{$rowid},'delete');" title="delete this column">[-]</a>&nbsp;<span id="loader_id_delete_{$k.id}">&nbsp;</span>
									{/if}
									</td>
									<!-- <td width="20%" align="center">{if $k.cell_count eq ''}0{else}{$k.cell_count}{/if}</td> -->
								</tr>
								{/foreach}
								{else}
								<tr>
									<td colspan="6" align="center">No Types were found in the search</td>
								</tr>
								{/if}
							</table>
							</td>
						</tr>
					</table>
				</fieldset> 
			</div>
		</td>
	</tr>
	<tr>
		<td valign="top">&nbsp;</td>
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
