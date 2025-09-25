{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}
	<script language="JavaScript">
		function checkAddColsField()
		{
			if(document.frmAddCols.column_number.value.search(/\S/)==-1)
			{
				alert("Please enter the column no.");
				document.frmAddCols.column_number.focus();
				return false;
			}
			return true;
		}
	</script>
{/literal}
{capture name=room_rack}
<table align="left" width="78%" border="0" cellpadding="0" cellspacing="0">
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
		</table></td>
	</tr>
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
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
					<form name="frmAddCols" id="frmAddCols" action="add_cols.php" method="post" onsubmit="javascript: return checkAddColsField()">
					<input type="hidden" name="mode" value="add" />
					<input type="hidden" name="roomid" id="roomid" value="{$roomid}" />
					<input type="hidden" name="rackid" id="rackid" value="{$rackid}" />
					<input type="hidden" name="sectionid" id="sectionid" value="{$sectionid}" />
					<input type="hidden" name="rowid" id="rowid" value="{$rowid}" />
					<table align="left" width="60%" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td width="30%" align="center" class="head"><strong> Column No</strong></td>
							<td width="10%" align="center" class="head"><strong>:</strong></td>
							<td width="30%" align="center" class="head"><input type="text" name="column_number" id="column_number" value=""></td>
							<td width="30%" align="center" class="head" colspan="3"><input type="submit" name="col_add" id="col_add" value=" Add ">&nbsp;<input type="button" name="col_cancel" id="col_cancel" value=" cancel " onclick="javascript:history.back(-1);"></td>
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
	<tr>
		<td valign="top">&nbsp;</td>
	</tr>
</table>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.room_rack  title=$title}
