<?php /* Smarty version 2.6.18, created on 2016-06-06 14:39:59
         compiled from bom/bom.tpl */ ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/tooltip_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/lightbox.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<script language="javascript">

function search_by_div(str)
{
   //alert(str);
   document.frmBOM.mode.value=str;
   document.frmBOM.submit();
}
</script>

<div style="margin:20px 0 0 0; width:100%"><?php ob_start(); ?></div>

<form name="frmBOM" action="#" method="post" enctype="multipart/form-data"> 

<input type="hidden" name="mode" value="" />
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<tr>
   <td class="item_page_serch_bar" align="left">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="middle" style="padding:0 0 0 10px;">
              <?php if ($_SESSION['add_record'] == '1'): ?><input type="button" name="add" value="New BOM" onclick="javascript: location.href='detail_bom.php?page_action=item&color=Z2'" class="buttons" /><?php endif; ?>&nbsp;<input  type="button" name="btnarch" value="Search" onclick="javascript: document.getElementById('search').style.display='block';" class="buttons" />&nbsp;<input type="button" name="btnAll" value="ALL" onclick="javascript:  location.href='bom.php?page_action=item&color=Z2&view=all'" class="buttons" />
            </td>
            <td>
              <div style="float:right"><?php echo $this->_tpl_vars['paging']; ?>
</div>
            </td>
          </tr>
        </table>
     </td>
  </tr>
 <tr>
	<td align="center" valign="top">
		<div id="search" style="display:none; background:#eeeeee; padding:0;">
		     <table width="586" >
		     	<tr>
				<td colspan="2" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
			</tr>
			<tr>
				<td colspan="3" style="padding-left:100px; padding-top:10px"><input type="button" name="btnSearch" value="Search" onclick="javascript: search_by_div('search');" class="buttons" />&nbsp;<input type="reset" name="btnReset" value="Reset" class="buttons"  /></td>
			</tr>
			<tr>
				<td width="218" style="background:#dfdfdf;" align="center">Item Name</td>
				<td width="218" style="background:#dfdfdf;" align="center">Item Code</td>
			</tr>
			<tr>
				<td valign="top">
				<div id="txtArea1" ><input type="text" AUTOCOMPLETE=OFF name="txtItem" class="txtboxs" id="txtItem" onkeyup="common_search_function(this.value,'search_item','item_master','item',this.value,'txtItem','txtArea1');" ><input type="hidden"  id='item_idval'  name='item_idval' /></div>
				<div id="search_item" style="display:none;" class="tile"></div></td>
				<td valign="top"><div id="txtArea3" ><input type="text" name="txtCode" AUTOCOMPLETE=OFF class="txtboxs" id="txtCode" onkeyup="common_search_function(this.value,'search_item_code','item_master','item_number',this.value,'txtCode','txtArea3');" ><input type="hidden"  id='item_idval'  name='item_idval' /><input type="hidden"  id='item_idval'  name='item_idval' /></div>
				<div id="search_item_code" style="display:none;" class="tile" ></div>
				</td>
			</tr>
			<tr>
				<td colspan="3" style="padding-left:100px; padding-top:10px"><input type="button" name="btnSearch" value="Search" onclick="javascript: search_by_div('search');" class="buttons" />&nbsp;<input type="reset" name="btnReset" value="Reset" class="buttons"  /></td>
			</tr>
		  </table>
		</div>
	</td>

</tr>
  <tr>
		  <td colspan="3" align="right" >&nbsp;</td>
</tr>
  <tr>
    <td width="100%" colspan="3" style="background:#fff;"><table width="100%" border="0" cellpadding="4" cellspacing="1">
      <tr>
        <td align="center" class="textbox_text_delimited" width="24%" style="background:#dfdfdf; border:none;"><strong><a href="?sel_search=<?php echo $_GET['sel_search']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&order_by=item<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $this->_tpl_vars['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Item Name</a></strong></td>
		<td align="center" class="textbox_text_delimited" width="24%" style="background:#dfdfdf; border:none;"><strong><a href="?sel_search=<?php echo $_GET['sel_search']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&order_by=item_number<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $this->_tpl_vars['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Item Code</a></strong></td>
		<td width="76%" align="left" class="textbox_text_delimited" style="background:#dfdfdf; border:none;"><strong>Edit</strong></td>
      </tr>
	  
	   <?php $this->assign('count', 1); ?>
	   <?php $_from = $this->_tpl_vars['distinct_arr']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['bom_detail1']):
?> 
		 
			<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
			<td style="border:1px solid #eee;">
			  <a href="detail_bom.php?item_id=<?php echo $this->_tpl_vars['bom_detail1']['item_master_id']; ?>
&page_action=item&color=Z2" onClick="" >
				<?php $_from = $this->_tpl_vars['bom_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['t1']):
?>
					<?php if ($this->_tpl_vars['t1']['imid'] == $this->_tpl_vars['bom_detail1']['item_master_id'] && $this->_tpl_vars['count'] == '1'): ?>
						<?php echo $this->_tpl_vars['bom_detail1']['item']; ?>

						<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
					<?php endif; ?>
				<?php endforeach; endif; unset($_from); ?>
				</a>
				
			 </td><?php $this->assign('count', 1); ?>
			 <td align="center" style="border:1px solid #eee;">
				<?php $_from = $this->_tpl_vars['bom_detail']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['t1']):
?>
					<?php if ($this->_tpl_vars['t1']['imid'] == $this->_tpl_vars['bom_detail1']['item_master_id'] && $this->_tpl_vars['count'] == '1'): ?>
						<?php echo $this->_tpl_vars['bom_detail1']['item_number']; ?>

						<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
					<?php endif; ?>
				<?php endforeach; endif; unset($_from); ?>
			 	
			 </td>
			<td style="border:1px solid #eee;">
				<input  type="button" name="btnarch" value="Edit" onclick="javascript: document.location='detail_bom.php?item_id=<?php echo $this->_tpl_vars['bom_detail1']['item_master_id']; ?>
&page_action=item&color=Z2';" class="buttons" />
			</td>
		</tr>
		<?php $this->assign('count', 1); ?>
	<?php endforeach; endif; unset($_from); ?>
	 
    </table>
	</td>
   
  </tr>
  <tr><td>&nbsp;</td></tr>
	<tr>
			<td colspan="3" align="right" class="item_page_serch_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
	</tr>
</table>
</form>
<?php $this->_smarty_vars['capture']['bom'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['bom'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>