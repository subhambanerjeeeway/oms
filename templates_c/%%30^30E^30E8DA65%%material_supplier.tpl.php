<?php /* Smarty version 2.6.18, created on 2016-06-06 14:44:04
         compiled from material/material_supplier.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'str_pad', 'material/material_supplier.tpl', 114, false),)), $this); ?>
<?php ob_start(); ?>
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
<script language="javascript">
function search_mode()
{

		document.frmnewpo.mode.value="search";
		document.frmnewpo.submit();
}
function hide_all_div()
     {
			document.getElementById('vendor').value="";
			document.getElementById('material').value="";
			document.getElementById('from_date').value="";
			document.getElementById('to_date').value="";
	 }
function hide_div()
{
	document.getElementById("search_vendor_all").style.display="none";
}
</script>

<form action="" method="post" name="frmnewpo" id="frmnewpo" enctype="multipart/form-data">
<input type="hidden"  name="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="" />

  
<div id="all_display">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="center">
       <table cellspacing="0" cellpadding="0" width="100%" border="0">
        <tbody>
		<tr>
		<td>
		<table width="8%" border="0" cellspacing="5" cellpadding="0" class="msgBGNew posLeft">
				<tr>
				<!--<td><input type="button" name="edit" value="Edit" onClick="return activeEditForm();" /></td>-->
				<td><input type="button" name="new" value="NEW" onClick="javascript: location.href='new_material_supplier.php?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&order_by=<?php echo $_GET['order_by']; ?>
&order=<?php echo $_GET['order']; ?>
&page=<?php echo $_GET['page']; ?>
&vendor_id=<?php echo $_REQUEST['vendor_id']; ?>
';" /></td>
				<!--<td><input type="button" name="save" value="Save" onClick="SubmitTheForm();" /></td>-->
				<!--<td><input type="button" name="cancel" value="Cancel" onClick="return SubmitTheForm();" /></td>-->
				<?php if ($_SESSION['mode_in_session'] == 'search_mat_ven'): ?>
					<td><input type="button" name="btnBack" value="VIEW ALL" onclick="javascript: location.href='material_supplier.php?mode=all&page_action=vendor&color=B1';" /></td>
				<?php endif; ?>
				<!--<td><input type="button" name="btnSearch" value="SEARCH" onclick="javascript: document.getElementById('search_vendor_all').style.display='block';" />
				</td>-->
				<!--<td><input type="checkbox" name="email" value="1" />
				Email</td>-->
				</tr>
       </table>
		</td>
		</tr>
        <tr>
            <td align="left" width="100%" ><div id="search_vendor_all" style="display:none;">
				<table width="100%" border="0" align="left" cellpadding="5" cellspacing="0" style="margin-top:20px;"  class="bodLogin">
                  <tr><td colspan="2">&nbsp;</td></tr>
                  <tr>
                  <td class="dg_header" colspan="2">Find Records</td><td width="61">&nbsp;</td><td width="811" align="right"><a href="#" onclick="javascript: hide_div();"><strong>XCLOSE</strong></a></td>
                  </tr>
				   <tr>
                  <td width="59">Vendor&nbsp;&nbsp;:</td>
                  <td width="145" ><div id=txtArea >
					
					<input type="text" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_supplier');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
					</div>
					<div id="search_vendor" style="display:none;" class="tile" ></div></td>
				  <td width="61" align="center">Material&nbsp;&nbsp;:</td><td width="811"><div id=txtArea2 >
			<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
						</div>
						<div id="search_material" style="display:none;" class="tile" ></div></td>
                  </tr>
				   <tr>
                  <td>From&nbsp;&nbsp;:</td><td><input name="from_date" id="from_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.from_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
				  <td align="left">To&nbsp;&nbsp;:</td><td><input name="to_date" id="to_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.to_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
		<tr>
			<td align="right" style="padding-top:10px;">&nbsp;</td>
			<td colspan="3" align="left" style="padding-top:10px;"><input type="button" name="btnSearch" value="SEARCH" onclick="javascript: search_mode();"  />&nbsp;&nbsp;<input type="button" name="btnClear" value="CLEAR" onclick="hide_all_div();" /></td>
		</tr>
		<tr>
			<td colspan="4" align="right">&nbsp;</td>
		</tr>
                </table>
            </div></td></tr>
		 <tr>
		 <td>
		                <!-- Lising View               -->
						
			<table border="0" cellspacing="1" cellpadding="3" width="100%" style="margin: 20px 0pt 0pt;">
			<tr>
				<td colspan="5" align="right" class="material_page_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
			</tr>
                        <tr>
                         	<td colspan="5">&nbsp;</td>
                        </tr>
                          <tr>
			    <td width="10%" class="headNew1" style="font-weight:bold; color:#000; font-size:11px;"><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=mmid<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
&vendor_id=<?php echo $_REQUEST['vendor_id']; ?>
">Material ID</a></td>
                            <td width="30%" class="headNew1"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=material_name<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
&vendor_id=<?php echo $_REQUEST['vendor_id']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Material Name</a></td>			
                            <td width="20%" class="headNew1"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=vendor_name<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
&vendor_id=<?php echo $_REQUEST['vendor_id']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Vendor Name</a></td>
                            <!--td class="headNew1"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=strength_size<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Strength</a></td!-->			
                            <td class="headNew1" style="font-weight:bold; color:#000; font-size:11px;">Pricing</td>
                            <td class="headNew1" style="font-weight:bold; color:#000; font-size:11px;">Back Label</td>
                          </tr>
			  <?php if ($this->_tpl_vars['material_ven'] != 0): ?>
				<?php $_from = $this->_tpl_vars['material_ven']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['material']):
?>
				<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
				<td class="td_sub" style="padding-left:2px; border:1px solid #eee;"><?php echo ((is_array($_tmp=$this->_tpl_vars['material']['mmid'])) ? $this->_run_mod_handler('str_pad', true, $_tmp, 5, '0', @STR_PAD_LEFT) : str_pad($_tmp, 5, '0', @STR_PAD_LEFT)); ?>
</td>	
				<td valign="top" class="td_sub" style="padding-left:2px; border:1px solid #eee;"><a href="new_material_supplier.php?mat_v_id=<?php echo $this->_tpl_vars['material']['vmid']; ?>
&ven_id=<?php echo $_REQUEST['vendor_id']; ?>
&mat_id=<?php echo $this->_tpl_vars['material']['mmid']; ?>
"><?php echo $this->_tpl_vars['material']['material_name']; ?>
</a></td>
				<td valign="top" class="td_sub" style="padding-left:2px; border:1px solid #eee;"><a href="../vendor/vendor_detail.php?id=<?php echo $this->_tpl_vars['material']['vmmid']; ?>
&&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $this->_tpl_vars['mode']; ?>
&page_action=vendor&color=B2" target="_blank" title="Go to vendor list page."><?php echo $this->_tpl_vars['material']['vendor_name']; ?>
</a></td>
				<td valign="top" class="td_sub" style="padding-left:2px; border:1px solid #eee;">
				<?php if ($this->_tpl_vars['material']['vmid'] != ""): ?>			
				<!--<a href="vendor_material_pricing.php?mat_v_id=<?php echo $this->_tpl_vars['material']['vmid']; ?>
&ven_id=<?php echo $_GET['vendor_id']; ?>
&page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&order_by=<?php echo $_GET['order_by']; ?>
&order=<?php echo $_GET['order']; ?>
&page=<?php echo $_GET['page']; ?>
" style="text-decoration:none;">-->
					<a href="new_material_supplier.php?mat_v_id=<?php echo $this->_tpl_vars['material']['vmid']; ?>
&ven_id=<?php echo $_REQUEST['vendor_id']; ?>
&mat_id=<?php echo $this->_tpl_vars['material']['mmid']; ?>
&page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&order_by=<?php echo $_GET['order_by']; ?>
&order=<?php echo $_GET['order']; ?>
&page=<?php echo $_GET['page']; ?>
"><span>
						<?php if ($this->_tpl_vars['pricing'][$this->_tpl_vars['material']['vmid']]): ?>
							<table width="100%" border="0" bordercolor="#eee">
								<tr style="background:#d2d6dc;">
									<td width="20%"><strong>Min</strong></td><td width="20%"><strong>Max</strong></td><td width="20%"><strong>Cost</strong></td><td width="20%"><strong>From</strong></td><td width="20%"><strong>To</strong></td>
								</tr>		
								<?php $_from = $this->_tpl_vars['pricing'][$this->_tpl_vars['material']['vmid']]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i']):
?>
								<tr>
									<td align="left" valign="top" style="border:1px solid #eee;"><?php echo $this->_tpl_vars['i']['min_qty']; ?>
</td>
									<td align="left" valign="top" style="border:1px solid #eee;"><?php echo $this->_tpl_vars['i']['max_qty']; ?>
</td>
									<td align="left" valign="top" style="border:1px solid #eee;">$<?php echo $this->_tpl_vars['i']['cost']; ?>
</td>
									<td align="left" valign="top" style="border:1px solid #eee;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['i']['price_from'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
									<td align="left" valign="top" style="border:1px solid #eee;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['i']['price_to'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td>
								</tr>
								<?php endforeach; endif; unset($_from); ?>
							</table>
						<?php else: ?>
							No Record Founds
						<?php endif; ?>
					</span></a>
				<?php endif; ?>
			    	</td>
                            	<td class="td_sub" style="padding-left:2px; border:1px solid #eee;" align="left" valign="top">
				<?php if ($this->_tpl_vars['material']['vmid'] != ""): ?>
					<a href="new_material_supplier.php?mat_v_id=<?php echo $this->_tpl_vars['material']['vmid']; ?>
&ven_id=<?php echo $_REQUEST['vendor_id']; ?>
&mat_id=<?php echo $this->_tpl_vars['material']['mmid']; ?>
&page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&order_by=<?php echo $_GET['order_by']; ?>
&order=<?php echo $_GET['order']; ?>
&page=<?php echo $_GET['page']; ?>
">View</a>
				<?php endif; ?>
				</td>
                          </tr>
			<?php endforeach; endif; unset($_from); ?>
		<?php else: ?>
		<tr>
			<td colspan="5">no record found</td></tr>
		<?php endif; ?>
                 <tr>
			<td>&nbsp;</td>
		 </tr>
		 <tr>
			<td colspan="5" align="right" class="material_page_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
		 </tr>
                  </table></td>
	  </tr>
		 
        </tbody>
      </table>
        </td>
  </tr>
 
  <tr>
  <td align="left" style="padding-top:10px;">
    </td>
  </tr>
</table>
</div>

 </form>
  <?php $this->_smarty_vars['capture']['material_spplier'] = ob_get_contents(); ob_end_clean(); ?>
 <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['material_spplier'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>