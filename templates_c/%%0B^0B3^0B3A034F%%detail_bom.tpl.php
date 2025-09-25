<?php /* Smarty version 2.6.18, created on 2016-06-14 12:08:17
         compiled from bom/detail_bom.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'escape', 'bom/detail_bom.tpl', 98, false),array('modifier', 'number_format', 'bom/detail_bom.tpl', 263, false),)), $this); ?>
<?php if ($this->_tpl_vars['total_info']): ?>
	<?php $_from = $this->_tpl_vars['total_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['total_info2']):
?>
		<?php $this->assign('bomid', $this->_tpl_vars['total_info2']['bomid']); ?>
		<?php $this->assign('itemType', $this->_tpl_vars['total_info2']['itemtype']); ?>
	<?php endforeach; endif; unset($_from); ?>
<?php endif; ?>

<?php if ($this->_tpl_vars['bomItemInfo']): ?>
	<?php $_from = $this->_tpl_vars['bomItemInfo']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['itemInfo']):
?>
		<?php $this->assign('item_size', $this->_tpl_vars['itemInfo']['item_size']); ?>
		<?php $this->assign('item_size_unit', $this->_tpl_vars['itemInfo']['name']); ?>
		<?php $this->assign('item_number2', $this->_tpl_vars['itemInfo']['item_number']); ?>
	<?php endforeach; endif; unset($_from); ?>
<?php endif; ?>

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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/common_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script type="text/javascript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/str_pad.js"></script>
<script language="javascript">

function show_div(str)
{
	if(str!=0)
	{
		document.getElementById("bom_mat").style.display="block";
		<?php $_from = $this->_tpl_vars['item']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item2']):
?>
			if(str==<?php echo $this->_tpl_vars['item2']['id']; ?>
)
			{
				<?php if ($this->_tpl_vars['item2']['itemType'] == 'R'): ?>
					document.getElementById("itemType").value="R";
					document.getElementById("itemId").value=str;
				<?php endif; ?>
			}
		<?php endforeach; endif; unset($_from); ?>
	}
	else
	document.getElementById("bom_mat").style.display="none";
}

function submit_form()
{
	if(document.getElementById("item_pr").value=='' || document.getElementById("item_pr").value==0)
	{
		alert("Pelase select an Item first");
		document.getElementById("item_pr").focus();
		return false;
	}
	else
	{
		document.getElementById("mode").value="add";
	}
}


function edit_form()
{
	if(document.getElementById("item_pr").value=='' || document.getElementById("item_pr").value==0)
	{
		alert("Pelase select an Item first");
		document.getElementById("item_pr").focus();
		return false;
	}
	else
	{
		document.getElementById("mode").value="edit";
	}
}

function second_row(str)
{
	if(document.getElementById("setActive"+str).checked==true)
	document.getElementById("set_rad").value=str;
}

function open_win(url_add)
{	
	window.open(url_add+'&popup=1','welcome','width=600,height=600,menubar=no,status=no, location=no,toolbar=no,scrollbars=yes');
}

 function confirm_before_delete(pack_id)
 {
     conf=confirm("Are you sure you want to delete?");
     if(conf == true)
        location.href="pack_bom.php?item_id=<?php echo $_REQUEST['item_id']; ?>
&pack_id="+pack_id+"&popup=1&action=delete";
     else
     	return false;
 }

 function show_material(mat_id,row_no)
{
	html_cont="";
	<?php $_from = $this->_tpl_vars['material_category_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mcd']):
?>
		if(<?php echo $this->_tpl_vars['mcd']['id']; ?>
 == mat_id)
		{
			var str1='<?php echo ((is_array($_tmp=$this->_tpl_vars['mcd']['material_name'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
';
			html_cont=html_cont+"<option value='"+<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		} 
	<?php endforeach; endif; unset($_from); ?>
	document.getElementById("material_id"+row_no).innerHTML=html_cont;
	
	/*****************************27/09/10****************************/
	html_cont="";
		<?php $_from = $this->_tpl_vars['material_category_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mcd']):
?>
			if(<?php echo $this->_tpl_vars['mcd']['id']; ?>
 == mat_id)
				{
						
					var str1='<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
';
					html_cont=html_cont+"<option value='"+<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
+"'>";
					html_cont=html_cont+str1;
					html_cont=html_cont+"</option>";
				} 
		<?php endforeach; endif; unset($_from); ?>
	document.getElementById("mat_id_view"+row_no).innerHTML=html_cont;
	/*****************************27/09/10****************************/
}

function show_material_id(mat_id,row_no,mat_type)
 {
	var strpad=str_pad(mat_id,5, '0','STR_PAD_LEFT');
	document.getElementById(mat_type+"_mat_id"+row_no).innerHTML=strpad;
 }


function show_material_pack(mat_id,row_no)
{
	html_cont="";
	<?php $_from = $this->_tpl_vars['material_category_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mcd']):
?>	
		if(<?php echo $this->_tpl_vars['mcd']['id']; ?>
 == mat_id)
		{
			var str1='<?php echo ((is_array($_tmp=$this->_tpl_vars['mcd']['material_name'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
';
			html_cont=html_cont+"<option value='"+<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		} 
	<?php endforeach; endif; unset($_from); ?>
	document.getElementById("material_id_pack"+row_no).innerHTML=html_cont;
	
	/*****************************27/09/10****************************/
	html_cont="";
	<?php $_from = $this->_tpl_vars['material_category_detail_ids']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mcd']):
?>	
		if(<?php echo $this->_tpl_vars['mcd']['id']; ?>
 == mat_id)
		{
			var str1='<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
';
			html_cont=html_cont+"<option value='"+<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		} 
	<?php endforeach; endif; unset($_from); ?>
	document.getElementById("mat_id_view_pack"+row_no).innerHTML=html_cont;
   /*****************************************************************/
}

 function show_material_label(mat_id,row_no)
 {
	html_cont="";
	<?php $_from = $this->_tpl_vars['material_category_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mcd']):
?>
		
	if(<?php echo $this->_tpl_vars['mcd']['id']; ?>
 == mat_id)
	{
		var str1='<?php echo ((is_array($_tmp=$this->_tpl_vars['mcd']['material_name'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
';
		html_cont=html_cont+"<option value='"+<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
+"'>";
		html_cont=html_cont+str1;
		html_cont=html_cont+"</option>";
	} 
	<?php endforeach; endif; unset($_from); ?>
   	document.getElementById("material_id_label"+row_no).innerHTML=html_cont;

   /*****************************27/09/10****************************/
	html_cont="";
	<?php $_from = $this->_tpl_vars['material_category_detail_ids']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mcd']):
?>	
		if(<?php echo $this->_tpl_vars['mcd']['id']; ?>
 == mat_id)
		{
			var str1='<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
';
			html_cont=html_cont+"<option value='"+<?php echo $this->_tpl_vars['mcd']['mmid']; ?>
+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
		} 
	<?php endforeach; endif; unset($_from); ?>
   document.getElementById("mat_id_view_label"+row_no).innerHTML=html_cont;
   /*****************************************************************/
 }


 /*****************************27/09/10****************************/
 function select_material_id(id_str,val,row_no)
 {
 	document.getElementById(id_str+row_no).value= val;
 }
 /*****************************27/09/10****************************/

</script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "bom/detail_bom_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php ob_start(); ?>
<br />
<br />


<form name="detailBOM" action="" method="post">
<input type="hidden"  name="mode" id="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden"  name="set_rad" id="set_rad" value="" />
	<table width="100%">
		<tr>
			<td width="9%"  align="left" style="padding-left:9px;"><strong>Item Code&nbsp;:</strong></td>
			<td width="91%" align="left"><strong><?php echo $this->_tpl_vars['item_number2']; ?>
</strong></td>
		</tr>
		<tr>	
			<td width="9%"  align="left" style="padding-left:9px;"><strong>Size&nbsp;:</strong></td>
			<td width="91%" align="left"><strong><a href="<?php echo $this->_config[0]['vars']['material']; ?>
/item_detail.php?id=<?php echo $_REQUEST['item_id']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $this->_tpl_vars['mode']; ?>
&page_action=item&color=Z1"><?php echo $this->_tpl_vars['item_size']; ?>
</a>&nbsp;<?php if ($this->_tpl_vars['item_size_unit'] == ''): ?>unit<?php else: ?><?php echo $this->_tpl_vars['item_size_unit']; ?>
<?php endif; ?></strong></td>			
		</tr>
		<tr>	
			<td width="9%"  align="left" style="padding-left:9px;"><strong>Item&nbsp;: </strong></td>
			<td width="91%" align="left"><strong>
			<?php if ($this->_tpl_vars['total_info']): ?>
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['item'],'field' => 'imitem','name' => 'item_pr','extra' => "disabled onchange=show_div(this.value)",'index' => $this->_tpl_vars['bomid'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?> 
			<?php else: ?>
				<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['item'],'field' => 'imitem','name' => 'item_pr','extra' => "onchange=show_div(this.value)",'index' => $_REQUEST['item_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?> 
			<?php endif; ?>
			</strong></td>		
		</tr>
	</table>
	
	<?php $this->assign('matindex', 1); ?>
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td align="left" valign="top" class="leftheadSub" style="padding-left:5px;">Add Raw Material Details</td>
		</tr>
		<tr>
			<td align="left" valign="top"><table id="tab1" width="100%">
				<tr>
					<td width="20%" height="20"  align="left" style="background:#dfdfdf;"><strong>Material Category</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Material </strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;" nowrap=""><strong>Material Id </strong></td>
					<td width="20%" align="left" style="background:#dfdfdf;"><strong> Quantity </strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Unit</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Unit Type</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Cost</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Action</strong></td>	
				</tr>
				<?php if ($this->_tpl_vars['total_info']): ?>
				<?php $_from = $this->_tpl_vars['total_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['total_info2']):
?>
				<tr >
					<td width="20%" height="27" align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "material_category".($this->_tpl_vars['matindex']),'id' => "material_category".($this->_tpl_vars['matindex']),'class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'index' => $this->_tpl_vars['total_info2']['mcmId'],'extra' => "onchange='show_material(this.value,".($this->_tpl_vars['matindex']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => ($this->_tpl_vars['material']),'field' => 'mmname','cat_id' => $this->_tpl_vars['total_info2']['material_category'],'name' => "material_id".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['total_info2']['mid'],'extra' => "onchange=\"select_material_id('mat_id_view',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td><span id="raw_mat_id<?php echo $this->_tpl_vars['matindex']; ?>
">					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => ($this->_tpl_vars['material']),'field' => 'id','cat_id' => $this->_tpl_vars['total_info2']['material_category'],'name' => "mat_id_view".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['total_info2']['mid'],'extra' => "onchange=\"select_material_id('material_id',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					</span></td>
					<td align="left" width="20%"><input type="text" name="qty<?php echo $this->_tpl_vars['matindex']; ?>
" id="qty<?php echo $this->_tpl_vars['matindex']; ?>
" value="<?php echo $this->_tpl_vars['total_info2']['bomqty']; ?>
" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty<?php echo $this->_tpl_vars['matindex']; ?>
');" /></td>
					<td align="left" width="20%">
					<?php if ($this->_tpl_vars['total_info2']['unit_id'] == 0): ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => 21,'name' => "unit_id".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php else: ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => $this->_tpl_vars['total_info2']['unit_id'],'name' => "unit_id".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php endif; ?>
					</td>
					<td align="center"><?php echo $this->_tpl_vars['total_info2']['name']; ?>
</td>
					<td><a href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/po_edit.php?po_id=<?php echo $this->_tpl_vars['total_info2']['po_id']; ?>
&vendor_id=<?php echo $this->_tpl_vars['total_info2']['vendor_id']; ?>
"><?php if ($this->_tpl_vars['total_info2']['price'] != ''): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['total_info2']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
<?php endif; ?></a></td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete<?php echo $this->_tpl_vars['matindex']; ?>
" style="width:77px;" onClick="deleteRow(<?php echo $this->_tpl_vars['matindex']; ?>
,0)"></td>
				</tr>
				<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
				<?php endforeach; endif; unset($_from); ?>
				<?php endif; ?>
				<tr onclick="checkRow(this.rowIndex);" >
					<td width="20%" height="27" align="left">
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "material_category".($this->_tpl_vars['matindex']),'id' => "material_category".($this->_tpl_vars['matindex']),'class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'extra' => "onchange='insertRow(0);show_material(this.value,".($this->_tpl_vars['matindex']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => "",'field' => "",'name' => "material_id".($this->_tpl_vars['matindex']),'extra' => "onchange=\"select_material_id('mat_id_view',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td><span id="raw_mat_id<?php echo $this->_tpl_vars['matindex']; ?>
">&nbsp;
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => "",'field' => 'mmname','cat_id' => $this->_tpl_vars['total_info2']['material_category'],'name' => "mat_id_view".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['total_info2']['mid'],'extra' => "onchange=\"select_material_id('material_id',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					</span></td>
					<td align="left" width="20%"><input type="text" name="qty<?php echo $this->_tpl_vars['matindex']; ?>
"  id="qty<?php echo $this->_tpl_vars['matindex']; ?>
" value="" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty<?php echo $this->_tpl_vars['matindex']; ?>
');" /></td>
					<td align="left" width="20%">
					<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => 21,'name' => "unit_id".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete<?php echo $this->_tpl_vars['matindex']; ?>
" style="width:77px;" onClick="deleteRow(<?php echo $this->_tpl_vars['matindex']; ?>
,0)" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	
	<?php $this->assign('matindex', 1); ?>
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td align="left" valign="top" class="leftheadSub" style="padding-left:5px;">Package Material Details</td>
		</tr>
		<tr>
			<td align="left" valign="top"><table id="tab2" width="100%">
				<tr>
					<td width="20%" height="20"  align="left" style="background:#dfdfdf;"><strong>Material Category</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Material </strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;" nowrap=""><strong>Material Id </strong></td>
					<td width="20%" align="left" style="background:#dfdfdf;"><strong> Quantity </strong></td>
					<td width="20%" align="left" style="background:#dfdfdf;"><strong>Unit</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Unit Type</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Cost</strong></td>
					<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Action</strong></td>
				</tr>
				<?php if ($this->_tpl_vars['packed_bom']): ?>
				<?php $_from = $this->_tpl_vars['packed_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['total_info2']):
?>
				<tr>
					<td width="20%" height="27" align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "material_category_pack".($this->_tpl_vars['matindex']),'id' => "material_category".($this->_tpl_vars['matindex']),'class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category_pack'],'parent_cat' => $this->_tpl_vars['parent_category'],'index' => $this->_tpl_vars['total_info2']['material_category'],'extra' => "onchange='show_material_pack(this.value,".($this->_tpl_vars['matindex']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => ($this->_tpl_vars['material']),'field' => 'mmname','cat_id' => $this->_tpl_vars['total_info2']['material_category1'],'name' => "material_id_pack".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['total_info2']['mid'],'extra' => "onchange=\"select_material_id('mat_id_view_pack',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td><span id="pack_mat_id<?php echo $this->_tpl_vars['matindex']; ?>
"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => ($this->_tpl_vars['material']),'field' => 'id','cat_id' => $this->_tpl_vars['total_info2']['material_category1'],'name' => "mat_id_view_pack".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['total_info2']['mid'],'extra' => "onchange=\"select_material_id('material_id_pack',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
					<td align="left" width="20%"><input type="text" name="qty_pack<?php echo $this->_tpl_vars['matindex']; ?>
" id="qty<?php echo $this->_tpl_vars['matindex']; ?>
" value="<?php echo $this->_tpl_vars['total_info2']['bomqty']; ?>
" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty<?php echo $this->_tpl_vars['matindex']; ?>
');" /></td>
					<td align="left" width="20%">
					<?php if ($this->_tpl_vars['total_info2']['unit_id'] == 0): ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => 21,'name' => "unit_id_pack".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php else: ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => $this->_tpl_vars['total_info2']['unit_id'],'name' => "unit_id_pack".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php endif; ?>
					</td>
					<td align="center"><?php echo $this->_tpl_vars['total_info2']['name']; ?>
</td>
					<td><a href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/po_edit.php?po_id=<?php echo $this->_tpl_vars['total_info2']['po_id']; ?>
&vendor_id=<?php echo $this->_tpl_vars['total_info2']['vendor_id']; ?>
"><?php if ($this->_tpl_vars['total_info2']['price'] != ''): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['total_info2']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
<?php endif; ?></a></td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_pack<?php echo $this->_tpl_vars['matindex']; ?>
" style="width:77px;" onClick="deleteRow(<?php echo $this->_tpl_vars['matindex']; ?>
,1)" /></td>
				</tr>
				<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
				<?php endforeach; endif; unset($_from); ?>
				<?php endif; ?>
				<tr onclick="checkRow(this.rowIndex);" >
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "material_category_pack".($this->_tpl_vars['matindex']),'id' => "material_category".($this->_tpl_vars['matindex']),'class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category_pack'],'parent_cat' => $this->_tpl_vars['parent_category'],'extra' => "onchange='insertRow(1);show_material_pack(this.value,".($this->_tpl_vars['matindex']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => "",'field' => "",'name' => "material_id_pack".($this->_tpl_vars['matindex']),'extra' => "onchange=\"select_material_id('mat_id_view_pack',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td><span id="pack_mat_id<?php echo $this->_tpl_vars['matindex']; ?>
">&nbsp;<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => "",'field' => "",'name' => "mat_id_view_pack".($this->_tpl_vars['matindex']),'extra' => "onchange=\"select_material_id('material_id_pack',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
					<td align="left" width="20%"><input type="text" name="qty_pack<?php echo $this->_tpl_vars['matindex']; ?>
"  id="qty_pack<?php echo $this->_tpl_vars['matindex']; ?>
" value="" AUTOCOMPLETE=OFF />
					</td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => 21,'name' => "unit_id_pack".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_pack<?php echo $this->_tpl_vars['matindex']; ?>
" style="width:77px;" onClick="deleteRow(<?php echo $this->_tpl_vars['matindex']; ?>
,1)" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<?php $this->assign('matindex', 1); ?>
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td align="left" valign="top" class="leftheadSub" style="padding-left:5px;">Label Material Details</td>
		</tr>
		<tr>
			<td align="left" valign="top"><table id="tab3" width="100%">
				<tr>
					<td width="20%" height="20"  align="left" style="background:#dfdfdf;"><strong>Material Category</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Material </strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;" nowrap=""><strong>Material Id </strong></td>
						<td width="20%" align="left" style="background:#dfdfdf;"><strong> Quantity </strong></td>
						<td width="20%" align="left" style="background:#dfdfdf;"><strong>Unit</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Unit Type</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Last Purchase Cost</strong></td>
						<td width="20%"  align="left" style="background:#dfdfdf;"><strong>Action</strong></td>
						
				</tr>
				<?php if ($this->_tpl_vars['label_bom']): ?>
				<?php $_from = $this->_tpl_vars['label_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['label_bom']):
?>
				<tr>
					<td width="20%" height="27" align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "material_category_label".($this->_tpl_vars['matindex']),'id' => "material_category_label".($this->_tpl_vars['matindex']),'class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'index' => $this->_tpl_vars['label_bom']['material_category'],'extra' => "onchange='show_material_label(this.value,".($this->_tpl_vars['matindex']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => ($this->_tpl_vars['material']),'field' => 'mmname','cat_id' => $this->_tpl_vars['label_bom']['material_category1'],'name' => "material_id_label".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['label_bom']['mid'],'extra' => "onchange=\"select_material_id('mat_id_view_label',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td><span id="label_mat_id<?php echo $this->_tpl_vars['matindex']; ?>
"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => ($this->_tpl_vars['material']),'field' => 'id','cat_id' => $this->_tpl_vars['label_bom']['material_category1'],'name' => "mat_id_view_label".($this->_tpl_vars['matindex']),'index' => $this->_tpl_vars['label_bom']['mid'],'extra' => "onchange=\"select_material_id('material_id_label',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
					<td align="left" width="20%"><input type="text" name="qty_label<?php echo $this->_tpl_vars['matindex']; ?>
" id="qty<?php echo $this->_tpl_vars['matindex']; ?>
" value="<?php echo $this->_tpl_vars['label_bom']['bomqty']; ?>
" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty<?php echo $this->_tpl_vars['matindex']; ?>
');" /></td>
					<td align="left" width="20%">
					<?php if ($this->_tpl_vars['label_bom']['unit_id'] == 0): ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => 21,'name' => "unit_id_label".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php else: ?>
						<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => $this->_tpl_vars['label_bom']['unit_id'],'name' => "unit_id_label".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					<?php endif; ?>
					</td>
					<td align="center"><?php echo $this->_tpl_vars['label_bom']['name']; ?>
</td>
					<td><a href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/po_edit.php?po_id=<?php echo $this->_tpl_vars['label_bom']['po_id']; ?>
&vendor_id=<?php echo $this->_tpl_vars['label_bom']['vendor_id']; ?>
"><?php if ($this->_tpl_vars['label_bom']['price'] != ''): ?><?php echo ((is_array($_tmp=$this->_tpl_vars['label_bom']['price'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2, ".", ",") : number_format($_tmp, 2, ".", ",")); ?>
<?php endif; ?></a></td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_label<?php echo $this->_tpl_vars['matindex']; ?>
" style="width:77px;" onClick="deleteRow(<?php echo $this->_tpl_vars['matindex']; ?>
,2)" /></td>
				</tr>
				<?php $this->assign('matindex', $this->_tpl_vars['matindex']+1); ?>
				<?php endforeach; endif; unset($_from); ?>
				<?php endif; ?>
				<tr onclick="checkRow(this.rowIndex);" >
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "material_category_label".($this->_tpl_vars['matindex']),'id' => "material_category".($this->_tpl_vars['matindex']),'class' => 'textarea_text','field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'extra' => "onchange='insertRow(2);show_material_label(this.value,".($this->_tpl_vars['matindex']).");'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('var' => "",'field' => "",'name' => "material_id_label".($this->_tpl_vars['matindex']),'extra' => "onchange=\"select_material_id('mat_id_view_label',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td><span id="pack_mat_id<?php echo $this->_tpl_vars['matindex']; ?>
">&nbsp;<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_bom.tpl", 'smarty_include_vars' => array('var' => "",'field' => "",'name' => "mat_id_view_label".($this->_tpl_vars['matindex']),'extra' => "onchange=\"select_material_id('material_id_label',this.value,".($this->_tpl_vars['matindex']).");\"")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span></td>
					<td align="left" width="20%"><input type="text" name="qty_label<?php echo $this->_tpl_vars['matindex']; ?>
"  id="qty_label<?php echo $this->_tpl_vars['matindex']; ?>
" value="" AUTOCOMPLETE=OFF /></td>
					<td align="left" width="20%"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('var' => $this->_tpl_vars['units'],'field' => 'name','index' => 21,'name' => "unit_id_label".($this->_tpl_vars['matindex']))));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td width="20%" align="left"><input type="button" value="Remove"  id="delete_label<?php echo $this->_tpl_vars['matindex']; ?>
" style="width:77px;" onClick="deleteRow(<?php echo $this->_tpl_vars['matindex']; ?>
,2)" /></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
		<tr>
			<td> <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
		</tr>
	</table>
	<table width="10%" align="left" cellpadding="0" cellspacing="0" border="0" style="padding-left:5px; padding-top:20px;">
		<tr>
			<td width="40%" align="right">
			<?php if (! $_REQUEST['popup']): ?> 
			<input type="reset" name="Back" value="BACK" onclick="javascript: location.href='bom.php?page_action=item&color=Z2'" class="buttons" />
			<?php endif; ?></td>
			<td align="left">
			<?php if ($_REQUEST['item_id']): ?>
			<input type="submit" name="submit" value="SUBMIT" onclick="javascript: return edit_form();" class="buttons" /> 
			<?php else: ?>	
			<input type="submit" name="submit" value="SUBMIT" onclick="javascript: return submit_form();" class="buttons" />
			<?php endif; ?>
			</td><td width="55%" align="left"><?php if ($this->_tpl_vars['total_info']): ?> <?php else: ?>
			<input type="reset" name="reset" value="RESET" class="buttons" /><?php endif; ?></td>
		</tr>
	</table>
</form>
<?php $this->_smarty_vars['capture']['bom'] = ob_get_contents(); ob_end_clean(); ?>
 <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['bom'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>