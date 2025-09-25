<?php /* Smarty version 2.6.18, created on 2016-06-14 14:05:51
         compiled from material/row_list.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php echo '
	<script language="JavaScript">
		function add_row()
		{
			document.frmRowList.submit();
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
		function rowAll(id,roomid,rackid,mode)
		{
			if(mode=="delete")
			{
				document.getElementById("loader_id_delete_"+id).innerHTML="<image src=\'../templates/images/ajax-loader.gif\' border=\'0\'>";
		
				if(confirm("Do you really want to delete this? if then this level will be deleted.")==true)
				{
					setTimeout("rowAllOperation("+id+","+roomid+","+rackid+",\'"+mode+"\')",2000);
				}
				else
				{
					document.getElementById("loader_id_delete_"+id).innerHTML=\'\';
				}
			}
			else if(mode=="add")
			{
				document.getElementById("loader_id_add").innerHTML="<image src=\'../templates/images/ajax-loader.gif\' border=\'0\'>";
				setTimeout("rowAllOperation(\'"+id+"\',"+roomid+",\'"+rackid+"\',\'"+mode+"\')",2000);
			}
		}
		function rowAllOperation(id,roomid,rackid,mode)
		{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="rowAllOperation.php?id="+id+"&roomid="+roomid+"&rackid="+rackid+"&mode="+mode;
			xmlHttp.onreadystatechange=changeRowAllOperation	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		
		function changeRowAllOperation() 
		{ 
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				document.getElementById("rowListId").innerHTML=responseText;
				document.getElementById("loader_id_add").innerHTML=\'\';
				
			} 
		}
	</script>
'; ?>

<?php ob_start(); ?>
<form name="frmRowList" id="frmRowList" action="add_rows.php" method="post">
<input type="hidden" name="roomid" value="<?php echo $this->_tpl_vars['roomid']; ?>
" />
<input type="hidden" name="rackid" value="<?php echo $this->_tpl_vars['rackid']; ?>
" />
<input type="hidden" name="sectionid" value="<?php echo $this->_tpl_vars['sectionid']; ?>
" />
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
				<td align="right">Return to <a href="rack_list.php?roomid=<?php echo $this->_tpl_vars['roomid']; ?>
">Rack List</a> | <a href="room_list.php">Room List</a></td>
			</tr>
			<tr>
				<td align="right">&nbsp;</td>
			</tr>
			<tr>
				<td align="right" bgcolor="#99ccff"><?php echo $this->_tpl_vars['paging']; ?>
</td>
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
					<legend><?php echo $this->_tpl_vars['title']; ?>
</legend>
					<table width="100%" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td width="16%" align="center" class="head"><strong>Room Name </strong></td>
							<td width="16%" align="center" class="head"><strong>Rack No</strong></td>
							<!--td width="16%" align="center" class="head"><strong>Section Name</strong></td-->
							<td width="16%" align="center" class="head"><strong>Level No 
							<a href="javascript: rowAll('',<?php echo $this->_tpl_vars['roomid']; ?>
,<?php echo $this->_tpl_vars['rackid']; ?>
,'add');">[+]</a></strong>&nbsp;<span id="loader_id_add">&nbsp;</span></td>
							<!-- <td width="16%" align="center" class="head"><strong>Columns(Count)</strong></td>
							<td width="20%" align="center" class="head"><strong>Cells(Count)</strong></td> -->
						</tr>
						<tr>
							<td colspan="6" id="rowListId">
							<table width="100%" cellpadding="0" cellspacing="0" border="0">
								<?php if ($this->_tpl_vars['inventory_rows'] != ''): ?>
								<?php $_from = $this->_tpl_vars['inventory_rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['inventory_rows'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['inventory_rows']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['k']):
        $this->_foreach['inventory_rows']['iteration']++;
?>
								<tr>
									<td align="center" width="16%"><?php echo $this->_tpl_vars['k']['room_name']; ?>
</td>
									<td align="center" width="16%"><?php echo $this->_tpl_vars['k']['rack_number']; ?>
</td>
									<!--td align="center" width="16%"><?php echo $this->_tpl_vars['k']['section_name']; ?>
</td-->
									<td align="center" width="16%"><?php echo $this->_tpl_vars['k']['row_number']; ?>

										<!-- <a href="col_list.php?roomid=<?php echo $this->_tpl_vars['roomid']; ?>
&rackid=<?php echo $this->_tpl_vars['rackid']; ?>
&rowid=<?php echo $this->_tpl_vars['k']['id']; ?>
"><?php echo $this->_tpl_vars['k']['row_number']; ?>
</a> -->
									<?php if ($this->_foreach['inventory_rows']['total'] == $this->_foreach['inventory_rows']['iteration']): ?>
									<a href="javascript:rowAll(<?php echo $this->_tpl_vars['k']['id']; ?>
,<?php echo $this->_tpl_vars['roomid']; ?>
,<?php echo $this->_tpl_vars['rackid']; ?>
,'delete');" title="delete this section">[-]</a>&nbsp;<span id="loader_id_delete_<?php echo $this->_tpl_vars['k']['id']; ?>
">&nbsp;</span>
									<?php endif; ?>
									</td>
									<!-- <td width="16%" align="center"><?php if ($this->_tpl_vars['k']['column_count'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['k']['column_count']; ?>
<?php endif; ?></td>
									<td align="center" width="20%"><?php if ($this->_tpl_vars['k']['cell_count'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['k']['cell_count']; ?>
<?php endif; ?></td> -->
								</tr>
								<?php endforeach; endif; unset($_from); ?>
								<?php else: ?>
								<tr>
									<td colspan="6" align="center">No Types were found in the search</td>
								</tr>
								<?php endif; ?>	
							</table></td>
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
		<td align="right" bgcolor="#99ccff"><?php echo $this->_tpl_vars['paging']; ?>
</td>
	</tr>   
	<tr>
		<td valign="top">&nbsp;</td>
	</tr>
</table>
<?php $this->_smarty_vars['capture']['room_rack'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['room_rack'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>