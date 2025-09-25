<?php /* Smarty version 2.6.18, created on 2016-06-14 14:05:42
         compiled from material/rack_list.tpl */ ?>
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
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<?php echo '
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
		function rackAll(id,roomid,mode,path)
		{
			if(mode=="delete")
			{
				document.getElementById("loader_id_delete_"+id).innerHTML="<image src=\'../"+path+"/ajax-loader.gif\' border=\'0\'>";
		
				if(confirm("Do you really want to delete this? if then all the levels in this rack will be deleted.")==true)
				{
					setTimeout("rackAllOperation("+id+","+roomid+",\'"+mode+"\',\'none\')",2000);
				}
				else
				{
					document.getElementById("loader_id_delete_"+id).innerHTML=\'\';
				}
			}
			else if(mode=="add")
			{
				
				var racks="'; ?>
<?php echo $this->_tpl_vars['rack_names']; ?>
<?php echo '";
				
				
				var rack_name=prompt("Enter Rack Number (e.g. 101)");
				if (rack_name!=null)
				{
					
				   if(racks.indexOf(rack_name)==-1)
				   {
				   document.getElementById("loader_id_add").innerHTML="<image src=\'"+path+"/ajax-loader.gif\' border=\'0\'>";
				   setTimeout("rackAllOperation(\'"+id+"\',"+roomid+",\'"+mode+"\',\'"+rack_name+"\')",2000);
				   }
				   else
				   {
					alert("Rack No "+rack_name+" Aleready exists . Please use a diffrent number." );
				   }
				}
				else
				{
				   alert("Rack Name cannot be left blank");	
				}
			}
		}
		function rackAllOperation(id,roomid,mode,rack_name)
		{
			
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="rackAllOperation.php?id="+id+"&roomid="+roomid+"&mode="+mode+"&rack_name="+rack_name;
			xmlHttp.onreadystatechange=changeRoomAllOperation	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		
		function changeRoomAllOperation() 
		{ 
			if (xmlHttp.readyState==4)
			{
				var responseText=xmlHttp.responseText;
				document.getElementById("rackListId").innerHTML=responseText;
				document.getElementById("loader_id_add").innerHTML=\'\';
				
			} 
		}
		function viewRackMatrix(rackid,path)
		{
			if(document.getElementById("view_matrix_"+rackid).style.display==\'none\')
			{
				document.getElementById("rack_matrix_image_id_"+rackid).src=path+"/SortDirDSC.gif";
				document.getElementById("view_matrix_"+rackid).style.display=\'\';
				document.getElementById("view_matrix_"+rackid).innerHTML="<image src=\'"+path+"/ajax_loader.gif\' border=\'0\'>";
				setTimeout("rackMatrix("+rackid+")",2000);
			}
			else
			{
				document.getElementById("rack_matrix_image_id_"+rackid).src=path+"/SortDirASC.gif";
				document.getElementById("view_matrix_"+rackid).style.display=\'none\';
			}
		}
		function rackMatrix(rackid)
		{
			xmlHttp=GetXmlHttpObject();
			if (xmlHttp==null)
			{
				alert ("Browser does not support HTTP Request");
				return
			} 
			var url="getRackMatrix.php?rackid="+rackid;
			xmlHttp.onreadystatechange=changeRackMatrix	
			xmlHttp.open("POST",url,true);
			xmlHttp.send(null);
		}
		function changeRackMatrix()
		{
			if (xmlHttp.readyState==4)
			{
				var responseTextArray=xmlHttp.responseText.split("###");
				document.getElementById("view_matrix_"+responseTextArray[2]).innerHTML=responseTextArray[1];
			} 
		}
	</script>
'; ?>

<?php ob_start(); ?>
<form name="frmRackList" id="frmRackList" action="add_racks.php" method="post">
<input type="hidden" name="roomid" value="<?php echo $this->_tpl_vars['roomid']; ?>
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
				<td align="right"><a href="room_list.php">Return to Room List</a></td>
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
							<td width="16%" align="center" class="head"><strong>Room Name</strong></td>
							<td width="16%" align="center" class="head"><strong>Racks No</strong><a href="javascript: rackAll('',<?php echo $this->_tpl_vars['roomid']; ?>
,'add','<?php echo $this->_config[0]['vars']['image_path']; ?>
');">[+]</a>&nbsp;<span id="loader_id_add">&nbsp;</span></td>
							<!--td width="16%" align="center" class="head"><strong>Sections(Count)</strong></td-->
							<td width="16%" align="center" class="head"><strong>Level(Count)</strong></td>
							<!--<td width="16%" align="center" class="head"><strong>Columns(Count)</strong></td>
							 <td width="20%" align="center" class="head"><strong>Cells(Count)</strong></td> -->
						</tr>
						<tr>
							<td colspan="6" id="rackListId">
							<table width="100%" cellpadding="0" cellspacing="0" border="0">
								<?php if ($this->_tpl_vars['inventory_racks'] != ''): ?>
								<?php $_from = $this->_tpl_vars['inventory_racks']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['inventory_racks'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['inventory_racks']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['k']):
        $this->_foreach['inventory_racks']['iteration']++;
?>
								<tr>
									<td align="center" width="16%"><?php echo $this->_tpl_vars['k']['room_name']; ?>
</td>
									<td align="center" width="16%">
									<a href="row_list.php?roomid=<?php echo $this->_tpl_vars['k']['roomid']; ?>
&rackid=<?php echo $this->_tpl_vars['k']['id']; ?>
"><?php echo $this->_tpl_vars['k']['rack_number']; ?>
</a>&nbsp;
									<?php if ($this->_foreach['inventory_racks']['total'] == $this->_foreach['inventory_racks']['iteration']): ?>
									<a href="javascript:rackAll(<?php echo $this->_tpl_vars['k']['id']; ?>
,<?php echo $this->_tpl_vars['roomid']; ?>
,'delete','<?php echo $this->_config[0]['vars']['image_path']; ?>
');" title="delete this rack">[-]</a>&nbsp;<span id="loader_id_delete_<?php echo $this->_tpl_vars['k']['id']; ?>
">&nbsp;</span>
									<?php endif; ?>
									<a href="javascript:void(0);" onclick="javascript: viewRackMatrix(<?php echo $this->_tpl_vars['k']['id']; ?>
,'<?php echo $this->_config[0]['vars']['image_path']; ?>
');"><img id="rack_matrix_image_id_<?php echo $this->_tpl_vars['k']['id']; ?>
" src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/SortDirASC.gif" border="0"></a>
									</td>
									<!--td width="16%" align="center"><?php if ($this->_tpl_vars['k']['section_count'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['k']['section_count']; ?>
<?php endif; ?></td-->
									<td width="16%" align="center"><?php if ($this->_tpl_vars['k']['row_no_count'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['k']['row_no_count']; ?>
<?php endif; ?></td>
									<!--<td width="16%" align="center"><?php if ($this->_tpl_vars['k']['column_count'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['k']['column_count']; ?>
<?php endif; ?></td>
									 <td align="center" width="20%"><?php if ($this->_tpl_vars['k']['cell_count'] == ''): ?>0<?php else: ?><?php echo $this->_tpl_vars['k']['cell_count']; ?>
<?php endif; ?></td> -->
								</tr>
								<tr>
									<td align="center" colspan="6" id="view_matrix_<?php echo $this->_tpl_vars['k']['id']; ?>
" style="display:none">&nbsp;</td>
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