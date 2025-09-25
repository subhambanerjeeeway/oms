<?php /* Smarty version 2.6.18, created on 2016-06-07 11:40:16
         compiled from material/item_detail.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'str_pad', 'material/item_detail.tpl', 326, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "material/item_detail_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/test_insert_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<script type="text/javascript" src="../ajax/ajax.js"></script> 
<script type="text/javascript">
function onReadyState() 
{
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{
		var xmlDoc = req.responseText;
		var pos=xmlDoc.indexOf('^');
		var len=xmlDoc.length;
		var content=xmlDoc.substring(0,pos);
		var text=xmlDoc.substring(pos+1,len);
		var pos2=text.indexOf('^');
		var n2=text.substring(0,pos2);
		var topic=text.substring(pos2+1,text.length);
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);

		if(text==1)
		{
			if(content==1 && document.getElementById("txtItemnumber").value!=document.getElementById("original").value)
			{
				if(document.getElementById("txtItemnumber").value!=document.getElementById("original").value)
				{
				
					alert("Item number already exist. Please enter different item number");
					document.getElementById("txtItemnumber").focus();
					return false;
				}
			}
			else
			{
				if(document.getElementById("txtItemnumber").value=="" || document.getElementById("txtItemnumber").value==0)
				{
					alert("Please enter item number");
					document.getElementById("txtItemnumber").focus();
					return false;
				}
				if(document.getElementById("item").value=="" || document.getElementById("item").value==0)
				{
					alert("Please enter item name");
					document.getElementById("item").focus();
					return false;
				}
				document.frmItem.submit();
			}
		}
	}
}

function edit_save(action)
{
   
	if(action=="save")
	{
                 var itemNumber=document.getElementById("txtItemnumber").value;
                 var itemSize=document.getElementById("txtItemSize").value;
                 var itemUnit=document.getElementById("itemUnit").options[document.getElementById("itemUnit").selectedIndex].value;
                if(itemNumber == "" || itemSize == "" || itemUnit == "0")
                {
                   alert(" There is some porblem with the data you have entered. \n\n 1. Add Item Number. \n\n 2. Add Item Size. \n\n 3. Select Unit type.");
                }
                else
                {
                sendRequest("../ajax/item_ajax.php","action_type=exist_item&item_id="+document.getElementById("txtItemnumber").value,"POST");
                }
                
	}

	if(action=="delete")
	{
		if(confirm("Are you sure to delete")==true)
		{
			document.frmItem.mode.value="delete";
			document.frmItem.submit();
		}
	}
        
        if(action=="clone")
	{
		if(confirm("Are you sure you want to clone this item ?")==true)
		{
			document.frmItem.mode.value="clone";
			document.frmItem.submit();
		}
	}
}


function set_same_value(val,test_id)
{
	document.getElementById(test_id).value=val;
}

function open_win(url_add)
{
	window.open(url_add+'&popup=1','welcome','width=600,height=600,menubar=no,status=no, location=no,toolbar=no,scrollbars=yes');
}

function get_sub_category()
{
    	html="<select name='item_sub_category' id='item_sub_category'>";
    	<?php if ($this->_tpl_vars['item_sub_category']): ?>
		<?php $_from = $this->_tpl_vars['item_sub_category']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['sub_cat']):
?>
			if(document.getElementById("itemCategory").value==<?php echo $this->_tpl_vars['sub_cat']['parent_id']; ?>
)
			{
				html=html+"<option value='<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
'><?php echo $this->_tpl_vars['sub_cat']['category_name']; ?>
</option>";
			}
		<?php endforeach; endif; unset($_from); ?>
	<?php endif; ?>
	html=html+"</select>";
	document.getElementById("item_sub_display").innerHTML=html;
}

function get_sub_category_edit(id)
{
    	html="<select name='item_sub_category' id='item_sub_category'>";
    	<?php if ($this->_tpl_vars['item_sub_category']): ?>
		<?php $_from = $this->_tpl_vars['item_sub_category']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['sub_cat']):
?>
			if(document.getElementById("itemCategory").value==<?php echo $this->_tpl_vars['sub_cat']['parent_id']; ?>
)
			{
			if(id==<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
)
				html=html+"<option value='<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
' selected><?php echo $this->_tpl_vars['sub_cat']['category_name']; ?>
</option>";
			else
				html=html+"<option value='<?php echo $this->_tpl_vars['sub_cat']['id']; ?>
'><?php echo $this->_tpl_vars['sub_cat']['category_name']; ?>
</option>";
			}
		<?php endforeach; endif; unset($_from); ?>
	<?php endif; ?>
	html=html+"</select>";
	document.getElementById("item_sub_display").innerHTML=html;
}

function print_this_page()
{
	document.getElementById("mode").value='print';
	document.frmItem.submit();
}
</script>
<script type="text/javascript">
    <?php echo '
        function checkPDFUpload()
	{
		if(document.getElementById("pdf_path").value=="")
		{
			alert("Plese upload a PDF file.");
			document.getElementById("pdf_path").focus();
			return false;
		}
		if(document.getElementById("descr").value=="")
		{
			alert("Plese enter the description.");
			document.getElementById("descr").focus();
			return false;
		}
		if(document.getElementById("revision_no").value=="")
		{
			alert("Plese enter the revision no.");
			document.getElementById("revision_no").focus();
			return false;
		}
		document.frmItem.mode.value="upload_pdf";
		document.frmItem.submit();
		return true;
	}
	function active_pdf()
	{
		document.frmItem.mode.value="active_pdf_label";
		document.frmItem.submit();
	}
	function waitAndShowLoadingImage(mode,loading_id,delete_id)
	{
		if(mode=="deletePdf")
		{
			var conf=confirm("Are you sure you want to delete this item document?");
			if(conf==true)
			{
				document.getElementById(loading_id).innerHTML="<image src=\'../templates/images/ajax_loader_batch.gif\' border=\'0\'><br><font color=\'red\'><b>Please Wait</b></font>";
				setTimeout("deletePdf("+delete_id+")", 1000);
			}
		}
	}
	function deletePdf(delete_id)
	{
		var mat_id=document.getElementById("item-id").value;
		sendRequestNew("../ajax/item_detail.php","delete_id="+delete_id+"&mat_id="+mat_id+"&action_type=delete_backlabel","POST",getDeletePdfResponse);
	}
	function getDeletePdfResponse()
	{
		var data=null;
		if (req.readyState==4)
		{
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			document.getElementById("backLabelId").innerHTML=xmlArray[0];
		}
	}
        
    '; ?>

</script>

<div style="width:100%; margin:20px 0 0 0;"><?php ob_start(); ?></div>
<form name="frmItem" action="" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" id="mode" value="<?php echo $this->_tpl_vars['mode']; ?>
" />
<input type="hidden" name="row_per_page" value="<?php echo $this->_tpl_vars['row_per_page']; ?>
" />
<input type="hidden" name="page" value="<?php echo $this->_tpl_vars['page']; ?>
" />
<input type="hidden"  name="rowsel" id="rowsel" value="<?php if ($this->_tpl_vars['total_row']): ?><?php echo $this->_tpl_vars['total_row']; ?>
<?php endif; ?>" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="item-id" id="item-id" value="<?php echo $_REQUEST['id']; ?>
" />
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:0px 0 0 10px;" class="bodLogin">
		<tr>
			<td colspan="2">&nbsp;</td>
		</tr>
		<tr>
			<td align="left" width="50%"><table width="100%">
                        (<span style="color:red;">*</span>) Required fields.<br/><br/>
				<tr>
					<td ><span style="color:red;">*</span>Item #</td>
					<td >:</td>
					<td align="left"><input type="text" name="txtItemnumber" id="txtItemnumber" value="<?php echo $this->_tpl_vars['item']['item_number']; ?>
"  size="9" class="textarea_text" />
					<input type="hidden" name="original" id="original" value="<?php echo $this->_tpl_vars['item']['item_number']; ?>
"  /></td>
				</tr>
				<tr>
					<td>Output</td>
					<td>:</td>
					<td>
						<?php if ($this->_tpl_vars['item']['week_leo_material_id'] == '-1'): ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_weeks_leo_material.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['wlitem'],'field' => 'material_name','name' => 'week_leo_material_id','id' => 'week_leo_material_id','extra' => "<option value='-1' selected> SKU Item</option>",'index' => $this->_tpl_vars['item']['week_leo_material_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						<?php else: ?>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_weeks_leo_material.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['wlitem'],'field' => 'material_name','name' => 'week_leo_material_id','id' => 'week_leo_material_id','extra' => "<option value='-1'> SKU Item</option>",'index' => $this->_tpl_vars['item']['week_leo_material_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
						<?php endif; ?> 
					</td>
				</tr>
				<tr>
					<td ><span style="color:red;">*</span>Size</td>
					<td >:</td>
					<td align="left"><input type="text" name="txtItemSize" id="txtItemSize" value="<?php echo $this->_tpl_vars['item']['item_size']; ?>
" size="20" class="textarea_text" />
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'itemUnit','field' => 'name','id' => 'itemUnit','var' => $this->_tpl_vars['cost_basis_master'],'index' => $this->_tpl_vars['item']['item_unit_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					</td>
				</tr>
				<tr>
					<td >Item Name</td>
					<td >:</td>
					<td align="left"><input name="item" id="item"  type="text"  value="<?php echo $this->_tpl_vars['item']['item']; ?>
" size="50" class="textarea_text" /></td>
				</tr>
				<tr>
					<td >Item Category</td>
					<td >:</td>
					<td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['item_category'],'field' => 'category_name','name' => 'itemCategory','id' => 'itemCategory','extra' => "onchange='javascript: get_sub_category();'",'index' => $this->_tpl_vars['item']['item_category_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				</tr>
				<tr>
					<td >Item Sub Category</td>
					<td >:</td>
					<td align="left" id="item_sub_display"><?php if ($this->_tpl_vars['item']['item_sub_category_id']): ?><script language="javascript">get_sub_category_edit(<?php echo $this->_tpl_vars['item']['item_sub_category_id']; ?>
);</script> <?php endif; ?></td>
				</tr>
				<tr>
					<td >Package Type</td>
					<td >:</td>
					<td align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['package_type'],'field' => 'name','name' => 'txtItempack','id' => 'txtItempack','index' => $this->_tpl_vars['item']['package_type'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
				</tr>
				<tr>
					<td>National Brand Equivalent</td>
					<td >:</td>
					<td align="left"><input type="text" name="txtNationalBrand" id="txtNationalBrand" value="<?php echo $this->_tpl_vars['item']['national_brand']; ?>
" size="20" class="textarea_text" /></td>
				</tr>
				<tr>
					<td >NDC Information</td>
					<td >:</td>
					<td align="left"><input type="text" name="ndc_info" id="ndc_info" AUTOCOMPLETE="OFF" value="<?php echo $this->_tpl_vars['ndc_info']; ?>
" maxlength="20" size="20" class="textarea_text" onkeyup="" /></td></td>
				</tr>
				<tr>
					<td >UPC Information</td>
					<td >:</td>
					<td align="left"><!--732363--><input type="text" name="upc_info" id="upc_info" value="<?php echo $this->_tpl_vars['upc_info']; ?>
" maxlength="20" size="20" class="textarea_text" /></td>
				</tr>
				<tr>
					<td>Item Type</td>
					<td >:</td>
					<td align="left"><select name="itemType" id="itemType">
						<option value="M" <?php if ($this->_tpl_vars['item']['item_type'] == 'M'): ?>selected<?php endif; ?>>Manufactured</option>
						<option value="R" <?php if ($this->_tpl_vars['item']['item_type'] == 'R'): ?>selected<?php endif; ?>>Repackaged</option>
					</select></td>
				</tr>
				<tr>
					<td style="padding-top:10px;">Statement of Identity</td>
					<td style="padding-top:10px;">:</td>
					<td style="padding-top:10px;" align="left"><textarea name="description" cols="50" rows="3" class="textarea_text"><?php echo $this->_tpl_vars['item']['descr']; ?>
</textarea></td>
				</tr>
				<tr>
					<td style="padding-top:10px;">Uses</td>
					<td style="padding-top:10px;">:</td>
					<td style="padding-top:10px;" align="left"><textarea name="uses" id="uses" cols="50" rows="3" class="textarea_text"><?php echo $this->_tpl_vars['item']['uses']; ?>
</textarea></td>
				</tr>
				                                    <input type="hidden" name="batch_prefix" id="batch_prefix" value=""/>
                                    <input type="hidden" name="isBulk" value="0" />
							</table></td>
			<td align="left" valign="top"><table width="100%" cellpadding="0" cellspacing="2">
				<tr>
					<td height="27" colspan="2" align="left" class="padLeftCom"><strong>BOM information of</strong> "<?php echo $this->_tpl_vars['item']['item']; ?>
" <input type="button" name="btnEdit" value="Edit BOM" class="buttons" onclick="javascript: document.location.href='<?php echo $this->_config[0]['vars']['bom']; ?>
/detail_bom.php?item_id=<?php echo $_REQUEST['id']; ?>
';" />
					<?php if ($this->_tpl_vars['mode'] == 'edit'): ?>
					&nbsp;&nbsp;<a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&mode=print" target="_BLANK"> <font color="red"><b>Print</b></font></a>
					<?php endif; ?>
					</td>
				</tr>
				<tr bgcolor="#d2d6dc">
					<td width="60%" height="27" align="left" class="padLeftCom"><strong>Raw Material</strong></td>
					<td width="20%"><strong>Material Id</strong></td>
					<td align="left" width="30%" class="padLeftCom"><strong>Quantity</strong></td>
				</tr>
				<tr>
					<td height="3"></td>
				</tr>
				<?php if ($this->_tpl_vars['bom']): ?>
				<?php $_from = $this->_tpl_vars['bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['bom1']):
?>
				<?php if ($this->_tpl_vars['bom1']['is_package'] != 'Y'): ?>
				<tr>
					<td align="left" width="60%" class="padLeftCom"><?php echo $this->_tpl_vars['bom1']['material_name']; ?>
<?php if ($this->_tpl_vars['bom1']['backlabel']): ?>&nbsp;<a target="_blank" href="../uploads/files/back_label/<?php echo $this->_tpl_vars['bom1']['backlabel'][0]['pdf_path']; ?>
">(<?php echo $this->_tpl_vars['bom1']['backlabel'][0]['revision_no']; ?>
)</a><?php endif; ?></td>
					<td width="20%"><?php echo ((is_array($_tmp=$this->_tpl_vars['bom1']['id'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>
					<td align="left" width="30%" class="padLeftCom"><?php echo $this->_tpl_vars['bom1']['qty']; ?>
 <?php echo $this->_tpl_vars['bom1']['name']; ?>
</td>
				</tr>
				<?php endif; ?>
				<?php endforeach; endif; unset($_from); ?>
				<?php else: ?>
				<tr>
					<td height="27" colspan="3" align="center">This item has no Raw material information</td>
				</tr>
				<?php endif; ?>
				<tr>
					<td width="70%" colspan="3" align="left" class="padLeftCom"><?php $this->assign('matindex', 1); ?></td>
				</tr>
				<tr>
					<td align="left" width="70%" colspan="3">
					<table id="tab10" width="100%">
						<tr bgcolor="#d2d6dc">
							<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Packaging Material </strong></td>
							<td width="20%"><strong>Material Id</strong></td>
							<td width="30%" align="left" class="padLeftCom"><strong> Quantity </strong></td>
						</tr>
						<?php $this->assign('prev_id', 0); ?>
						<?php $this->assign('prev_id_count', 1); ?>
						<?php if ($this->_tpl_vars['packed_bom']): ?>
						<?php $_from = $this->_tpl_vars['packed_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['packed_bom1']):
?>
						<?php if ($this->_tpl_vars['prev_id'] != $this->_tpl_vars['packed_bom1']['packed_bom_id']): ?>
						<tr>
							<td colspan="3" align="left" class="padLeftCom"><u>Package BOM <?php echo $this->_tpl_vars['prev_id_count']; ?>
</u></td>
						</tr>
							<?php $this->assign('prev_id', $this->_tpl_vars['packed_bom1']['packed_bom_id']); ?>
							<?php $this->assign('prev_id_count', $this->_tpl_vars['prev_id_count']+1); ?>
						<?php endif; ?>
						<tr>
							<td align="left" width="60%" class="padLeftCom"><?php echo $this->_tpl_vars['packed_bom1']['material_name']; ?>
<?php if ($this->_tpl_vars['packed_bom1']['backlabel']): ?>&nbsp;<a target="_blank" href="../uploads/files/back_label/<?php echo $this->_tpl_vars['packed_bom1']['backlabel'][0]['pdf_path']; ?>
">(<?php echo $this->_tpl_vars['packed_bom1']['backlabel'][0]['revision_no']; ?>
)</a><?php endif; ?></td>
							<td width="20%"><?php echo ((is_array($_tmp=$this->_tpl_vars['packed_bom1']['id'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>
							<td align="left" width="30%" class="padLeftCom"><?php echo $this->_tpl_vars['packed_bom1']['qty']; ?>
  <?php echo $this->_tpl_vars['packed_bom1']['name']; ?>
</td>
						</tr>
							<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
						<?php endforeach; endif; unset($_from); ?>
						<?php else: ?>
						<tr>
							<td height="27" colspan="3" align="center">This item has no packaging material information</td>
						</tr>
						<?php endif; ?>
					</table></td>
				</tr>
				<tr>
					<td align="left" width="70%" colspan="3"><table id="tab10" width="100%">
						<tr bgcolor="#d2d6dc">
							<td width="60%" height="27"  align="left" class="padLeftCom"><strong>Label Material </strong></td>
							<td width="20%"><strong>Material Id</strong></td>
							<td width="30%" align="left" class="padLeftCom"><strong>Quantity</strong></td>	
						</tr>
						<?php $this->assign('prev_id', 0); ?>
						<?php $this->assign('prev_id_count', 1); ?>
						<?php if ($this->_tpl_vars['label_bom']): ?>
							<?php $_from = $this->_tpl_vars['label_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['label_bom']):
?>
								<tr>
									<td align="left" width="60%" class="padLeftCom"><?php echo $this->_tpl_vars['label_bom']['material_name']; ?>
<?php if ($this->_tpl_vars['label_bom']['backlabel']): ?>&nbsp;<a target="_blank" href="../uploads/files/back_label/<?php echo $this->_tpl_vars['label_bom']['backlabel'][0]['pdf_path']; ?>
">(<?php echo $this->_tpl_vars['label_bom']['backlabel'][0]['revision_no']; ?>
)</a><?php endif; ?></td>
									<td><?php echo ((is_array($_tmp=$this->_tpl_vars['label_bom']['id'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>
									<td align="left" width="20%" class="padLeftCom"><?php echo $this->_tpl_vars['label_bom']['qty']; ?>
  <?php echo $this->_tpl_vars['label_bom']['name']; ?>
</td>
								</tr>
								<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
							<?php endforeach; endif; unset($_from); ?>
						<?php else: ?>
							<tr>
								<td height="27" colspan="3" align="center">This item has no labeling material information</td>
							</tr>
						<?php endif; ?>
					</table></td>
				</tr>
			</table></td>
		</tr>
	</table>
        
        <br>
<table  width="98%" border="0" cellspacing="3" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
	<!------------------------   BACK LABEL SECTION  --------------------->
	<tr>
		<td valign="middle"><table cellspacing="3" cellpadding="3" border="0">  
			<tr>
				<td><table align="left" cellspacing="3" cellpadding="3" border="0">
					<tr>
						<td>Upload File* :</td>
						<td align="left"><input name="pdf_path" id="pdf_path" type="file"><br />(*Upload PDF,JPG,JPEG,GIF File)
					</tr>
					<tr>
						<td>Description* :</td>
						<td align="left"><input type="text" name="descr" id="descr" value=""  />
					</tr>
					<tr>
						<td>Revision Number* :</td>
						<td align="left"><input type="text" name="revision_no" id="revision_no" value="" />
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td><input name="btnBackedit" type="button" value="Save Master Batch Record" onclick="javascript: return checkPDFUpload();"></td>
					</tr>
				</table></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td id="backLabelId" align="center"><table cellpadding="3" cellspacing="3" border="0" class="bodLogin">
				<tr bgcolor="#CCCCCC">
					<td align="center"><strong>Activated</strong></td>
					<td  align="center"><strong>Uploaded Files</strong></td>
					<td  align="center"><strong>Uploaded On</strong></td>
					<td  align="center"><strong>Description</strong></td>
					<td  align="center"><strong>Revision Number</strong></td>
					<td  align="center"><strong>Uploaded By</strong></td>
					<td  align="center"><strong>Delete</strong></td>
				</tr>
				<?php if ($this->_tpl_vars['all_id_label']): ?>
				<?php $_from = $this->_tpl_vars['all_id_label']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['pricing'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['pricing']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['result_label']):
        $this->_foreach['pricing']['iteration']++;
?>
				<tr>
					<td align="center"><input type="radio" name="label_id" id="label_id" <?php if ($this->_tpl_vars['result_label']['status'] == 1): ?> checked="checked" <?php endif; ?>value="<?php echo $this->_tpl_vars['result_label']['id']; ?>
" onclick="javascript: active_pdf()" /></td>
					<td align="center"><?php if ($this->_tpl_vars['result_label']['pdf_path'] != ""): ?><a href="../uploads/files/item_document/<?php echo $this->_tpl_vars['result_label']['pdf_path']; ?>
" target="_blank" >download</a><?php endif; ?></td>
					<td align="center"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['result_label']['date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['descr']; ?>
</td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['revision_no']; ?>
</td>
					<td align="center"><?php echo $this->_tpl_vars['result_label']['modified_by']; ?>
</td>
					<td align="center">
						<?php if ($this->_tpl_vars['result_label']['status'] == 0): ?>
						<a href="javascript: waitAndShowLoadingImage('deletePdf','backLabelId','<?php echo $this->_tpl_vars['result_label']['id']; ?>
')">
							<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/delete.jpeg" border="0">
						</a>
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; endif; unset($_from); ?>
				<?php else: ?>
				<tr>
					<td colspan="7" align="center">No Record found</td>
				</tr>
				<?php endif; ?>
				</table></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table></td>
	</tr>
	<!------------------------   BACK LABEL SECTION  --------------------->
</table>

        
	<table width="98%" cellpadding="0" cellspacing="2"  id="tab1" style="margin:20px 0 0 10px;">
		<tr>
			<td align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 0;"></td>
			<td width="80%" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>Step</strong></td>
			<td width="9%"  colspan="2"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;" class="padLeftCom"><strong>S.Value</strong></td>
			<td width="7%"  align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;"></td>
			<td colspan="4" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 0 5px 6px;"></td>
			<td colspan="2" align="left" valign="middle" style="background:#dfdfdf; color:#000; padding:5px 5px 5px 6px;" class="padLeftCom"><strong>Remove</strong></td>
		</tr>
		<?php $this->assign('sub_label', 0); ?>
		<?php $this->assign('letter_count', 0); ?>
		<?php if ($this->_tpl_vars['test_result']): ?>
			<?php $this->assign('count', 1); ?>
			<?php $_from = $this->_tpl_vars['test_result']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item_test']):
?>
				<tr id="<?php echo $this->_tpl_vars['count']; ?>
" <?php if ($this->_tpl_vars['count'] == 1): ?><?php endif; ?>>
					<?php if ($this->_tpl_vars['item_test']['parent_id'] > 0): ?>
						<?php if ($this->_tpl_vars['sub_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
							<?php $this->assign('serial', 'b'); ?>
						<?php else: ?>
							<?php if ($this->_tpl_vars['pat_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
								<?php $this->assign('sub_id', $this->_tpl_vars['item_test']['id']); ?>
									<?php if ($this->_tpl_vars['prev_letter']): ?>
										<?php $this->assign('serial', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
										<?php $this->assign('space', "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"); ?>
										<?php $this->assign('prev_letter', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
									<?php else: ?>
										<?php $this->assign('serial', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
										<?php $this->assign('prev_letter', $this->_tpl_vars['lowerCase_letter'][$this->_tpl_vars['letter_count']]); ?>
										<?php $this->assign('space', "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"); ?>
									<?php endif; ?>
			
									<?php $this->assign('letter_count', $this->_tpl_vars['letter_count']+1); ?>
			
							<?php endif; ?>
						<?php endif; ?>
					<?php else: ?>
						<?php $this->assign('pat_id', $this->_tpl_vars['item_test']['id']); ?>
						<?php if ($this->_tpl_vars['past_pat_sel']): ?>
							<?php $this->assign('serial', $this->_tpl_vars['past_pat_sel']); ?>
							<?php $this->assign('past_pat_sel', $this->_tpl_vars['past_pat_sel']+1); ?>
							<?php $this->assign('letter_count', 0); ?>
							<?php $this->assign('prev_letter', ""); ?>
							<?php $this->assign('space', ""); ?>
						<?php else: ?>
							<?php $this->assign('serial', $this->_tpl_vars['count']); ?>
							<?php $this->assign('past_pat_sel', $this->_tpl_vars['count']+1); ?>
							<?php $this->assign('letter_count', 0); ?>
							<?php $this->assign('prev_letter', ""); ?>
							<?php $this->assign('space', ""); ?>
						<?php endif; ?>
			
					<?php endif; ?>
					<td style="padding:5px;" valign="top"><?php echo $this->_tpl_vars['space']; ?>
<?php echo $this->_tpl_vars['serial']; ?>
</td>
					<td style="padding:5px;" width="76%" valign="top" class="" align="left">
					<?php if ($this->_tpl_vars['item_test']['parent_id'] > 0): ?>
						<?php if ($this->_tpl_vars['sub_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<?php $this->assign('sub_label', 2); ?>
						<?php else: ?>
							<?php if ($this->_tpl_vars['pat_id'] == $this->_tpl_vars['item_test']['parent_id']): ?>
								<?php $this->assign('sub_id', $this->_tpl_vars['item_test']['id']); ?>
								<?php $this->assign('sub_label', 1); ?>
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							<?php endif; ?>
						<?php endif; ?>
					<?php else: ?>
						<?php $this->assign('pat_id', $this->_tpl_vars['item_test']['id']); ?>
						<?php $this->assign('sub_label', 0); ?>
					<?php endif; ?>
					<input type="text" name="txtQuestion<?php echo $this->_tpl_vars['count']; ?>
" id="txtQuestion<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['item_test']['question']; ?>
" size="70" /></td>
					<td style="padding:5px;"  valign="top" align="center">   <input type="text" name="txtSvalue<?php echo $this->_tpl_vars['count']; ?>
" id="txtSvalue<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['item_test']['s_value']; ?>
">  </td>
					<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue<?php echo $this->_tpl_vars['count']; ?>
" id="txtAvalue<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['item_test']['a_value']; ?>
"></td>
			
					<td style="padding:5px;" align="center">
						<input type="hidden" name="txtPat<?php echo $this->_tpl_vars['count']; ?>
" id="txtPat<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['sub_label']; ?>
" >
			
					</td>
					<td style="padding:5px;" align="absmiddle">
					<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_right.gif" id="1" onclick="javascript: move_function('<?php echo $this->_tpl_vars['count']; ?>
','1');" />
					</td>
			
					<td style="padding:5px;" align="absmiddle">
					<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_left.gif"  id="2"  onclick="javascript: move_function('<?php echo $this->_tpl_vars['count']; ?>
','2');" /></td>
					<td style="padding:5px;" align="absmiddle">
					<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_up.gif"  id="3" onclick="javascript: move_function('<?php echo $this->_tpl_vars['count']; ?>
','3');" /></td>
					<td style="padding:5px;" align="absmiddle">
					<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_down.gif"  id="4"  onclick="javascript: move_function('<?php echo $this->_tpl_vars['count']; ?>
','4');" /></td>
					
					<td style="padding:5px;"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td>
					<td style="padding:5px;"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow('<?php echo $this->_tpl_vars['count']; ?>
',1)" title="Delete This Row" /></td>
			
				</tr>
				<?php $this->assign('sub_label', $this->_tpl_vars['item_test']['parent_id']); ?>
				<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
			<?php endforeach; endif; unset($_from); ?>
		<?php else: ?>
			<tr id="1" onclick="checkRow();">
				<td style="padding:5px;" valign="top">1</td>
				<td style="padding:5px;" width="76%" valign="top" class="" align="left"><input type="text" name="txtQuestion1" id="txtQuestion1" value="" class="textarea_text" size="70"  /></td>
				<td style="padding:5px;"  valign="top" align="center">   <input type="text" name="txtSvalue1" id="txtSvalue1" class="textarea_text" value="">  </td>
				<td style="padding:5px;" align="center"><input type="hidden" name="txtAvalue1" id="txtAvalue1" value=""></td>
		
				<td style="padding:5px;" align="center"><input type="hidden" name="txtPat1" id="txtPat1" value="0" ></td>
				<td style="padding:5px;" align="absmiddle">
				<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_right.gif" id="1" onclick="javascript: move_function('1','1');" />
				</td>
		
				<td style="padding:5px;" align="absmiddle">
				<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_left.gif"  id="2"  onclick="javascript: move_function('1','2');" /></td>
				<td style="padding:5px;" align="absmiddle">
				<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_up.gif"  id="3" onclick="javascript: move_function('1','3');" /></td>
				<td style="padding:5px;" align="absmiddle">
				<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_down.gif"  id="4"  onclick="javascript: move_function('1','4');" /></td>
				
				<td style="padding:5px;"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td>
				<td style="padding:5px;"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second1" onclick="deleteRow(1,1)" title="Delete This Row" /></td>
		
			</tr>
		<?php endif; ?>
	</table>
	<table width="98%" border="0" cellspacing="0" cellpadding="0" style="margin-left:10px;">
		<tr>
			<td align="left" valign="top" style="padding-left:26px;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
		</tr>
		<tr>
			<td align="left" valign="top" style="padding:6px 0 6px 19px;"><table border="0" cellspacing="0" cellpadding="2">
				<tr>
					<td><input type="button" name="btnEdit" value="  SAVE  " class="buttons" onclick="javascript: edit_save('save');" /></td>
					<td><input type="reset" name="btnEdit" value="REFRESH" class="buttons"  /></td>
					<td><?php if ($_SESSION['delete_record'] == '1'): ?><input type="button" name="btnEdit" value="  DELETE  " onclick="javascript: edit_save('delete');" class="buttons"  /><?php endif; ?></td>
					<td><input type="button" name="btnClear" value="  BACK  " onclick="javascript: location.href='item.php?row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $this->_tpl_vars['mode_search']; ?>
&page_action=item&color=Z1';" class="buttons" /></td>
                                        <td><input type="button" name="btnEdit" value="  CLONE  " class="buttons" onclick="javascript: edit_save('clone');" /></td>
				</tr>
			</table></td>
		</tr>
	</table>
</form>
<?php $this->_smarty_vars['capture']['item'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['item'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>