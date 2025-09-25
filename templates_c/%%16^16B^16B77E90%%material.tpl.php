<?php /* Smarty version 2.6.18, created on 2016-06-06 15:33:15
         compiled from material/material.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count_characters', 'material/material.tpl', 141, false),array('modifier', 'cat', 'material/material.tpl', 144, false),array('modifier', 'escape', 'material/material.tpl', 149, false),)), $this); ?>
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
function new_po()
{
	window.location.href="new_material.php";
}
</script>
<script language="javascript">
<?php echo '
function search_mode()
{
   document.frmPoreport.mode.value="search";
   document.frmPoreport.submit();
}
function view_all(str)
{
    //alert("kunal");
	if(str=="main"){
		location.href="material.php?mode=all";
	}else{
	    document.getElementById("search").style.display="block";
		document.frmPoreport.mode.value=" ";
		//document.frmPoreport.submit();
	}
}
function clear_box()
{
   document.getElementById(\'material\').value="";
}
</script>
<style>

/* generic style */

</style>
'; ?>

<table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%" style="margin-left:0;">
    <?php if ($_SESSION['add_record'] == '1'): ?>
    <input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_po();" class="buttons" />
    
    <?php endif; ?></td>
    <td align="center" valign="middle" width="34%"><input type="button" value="  VIEW ALL  " onClick="javascript: view_all('main');" class="buttons" /></td>
    <td align="center" valign="middle" width="33%"><input type="button" value="  SEARCH  " onClick="javascript: view_all('search');" class="buttons" /></td>
  </tr>
</table>
<div style="clear:both;"></div>
<div style="margin:20px 0 0 0; width:100%"><?php ob_start(); ?></div>
<form name="frmPoreport" action="material.php" method="post" enctype="multipart/form-data" onclick="">
<input type="hidden" name="mode" value="" />
<input type="hidden" name="mode_search" value="" />
<table border="0" cellspacing="0" cellpadding="0" width="100%" style="margin:20px 0 0 0;">

   <tr>
   <td class="material_page_search_bar" align="left">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="middle" style="padding:0 0 0 10px;">
              &nbsp;&nbsp;
            </td>
            <td>
              <div style="float:right"><?php echo $this->_tpl_vars['paging']; ?>
</div>
            </td>
          </tr>
        </table>
     </td>
  </tr>
</table>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	<td align="center" style="padding-top:15px">
		<div id="search" style="display:none;">
		<table width="100%" border="0" cellspacing="2" cellpadding="3">
			<tr>
				<td colspan="2" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="left" style="padding-top:3px"><input type="button" name="Submit" value="SEARCH" onClick="search_mode();"/>&nbsp;<input type="button" name="btnClear" value="CLEAR" onclick="javascript: clear_box();" /></td>
			</tr>
			<tr>
				<td width="113">&nbsp;</td>
				<td width="1003">&nbsp;</td>
			</tr>
			<tr>
				<td align="center">Material Name&nbsp;&nbsp;:</td>
				<td><div id=txtArea2 >
					<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtbox" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','only_material');" value="" >
					<input type="hidden"  id='material_idval'  name='material_idval' />
					</div>
				<div id="search_material" style="display:none;" class="tile" ></div></td>
			</tr>
			<tr>
				<td align="center" colspan="2">
			</td>
			<tr>
				<td align="center">Material ID&nbsp;&nbsp;:</td>
				<td>
					<div id=txtArea2 >
						<input type="text" name="search_material_id" cols="20" rows="1" class="txtbox" id="search_material_id" 
					</div>
					<div id="search_material" style="display:none;" class="tile" ></div>
				</td>
			</tr>
			<tr>
				<td align="center" colspan="2"></td>
          		</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="left" style="padding-top:3px"><input type="button" name="Submit" value="SEARCH" onClick="search_mode();"/>&nbsp;<input type="button" name="btnClear" value="CLEAR" onclick="javascript: clear_box();" /></td>
			</tr>
        	</table></div>
	</td>
      </tr>
      <tr>
        <td align="center"  width="100%">
          <table width="100%" border="0" cellspacing="1" cellpadding="4" style="background:#fff; margin:10px 0 0 0;">
		  <!--<colgroup>
            <col width="50%">
            <col width="30%">
            <col width="20%">
        </colgroup>-->
<thead>
            <tr>
			<td class="textbox_number_delimited" width="10%" style="background:#dfdfdf; border:none; padding:5px; width:10%;"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=mmid<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Material ID </a></td>
              <td class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;" width="20%"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=material_name<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Material Name </a></td>
			<td class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;" width="20%"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=category_name<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Category</a>  </td>
              <td class="textbox_number_delimited" style="background:#dfdfdf; border:none; padding:5px;" width="50%"><a href="?page_action=<?php echo $_GET['page_action']; ?>
&color=<?php echo $_GET['color']; ?>
&sel_search=<?php echo $_GET['sel_search']; ?>
&mode=<?php echo $_GET['mode']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=descr<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Material Description</a> </td>
              
            </tr>
</thead>
			<?php if ($this->_tpl_vars['material'] != 0): ?>
			<?php $_from = $this->_tpl_vars['material']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
            <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
			 <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" width="10%"><a href="detail_material.php?page_action=material&color=A4&mat_id=<?php echo $this->_tpl_vars['k']['mmid']; ?>
">
											 <?php $this->assign('count_digit', ((is_array($_tmp=$this->_tpl_vars['k']['mmid'])) ? $this->_run_mod_handler('count_characters', true, $_tmp) : smarty_modifier_count_characters($_tmp))); ?>
											<?php $this->assign('cont', 0); ?>
											<?php unset($this->_sections['foo']);
$this->_sections['foo']['name'] = 'foo';
$this->_sections['foo']['start'] = (int)$this->_tpl_vars['count_digit'];
$this->_sections['foo']['loop'] = is_array($_loop=4) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['foo']['show'] = true;
$this->_sections['foo']['max'] = $this->_sections['foo']['loop'];
$this->_sections['foo']['step'] = 1;
if ($this->_sections['foo']['start'] < 0)
    $this->_sections['foo']['start'] = max($this->_sections['foo']['step'] > 0 ? 0 : -1, $this->_sections['foo']['loop'] + $this->_sections['foo']['start']);
else
    $this->_sections['foo']['start'] = min($this->_sections['foo']['start'], $this->_sections['foo']['step'] > 0 ? $this->_sections['foo']['loop'] : $this->_sections['foo']['loop']-1);
if ($this->_sections['foo']['show']) {
    $this->_sections['foo']['total'] = min(ceil(($this->_sections['foo']['step'] > 0 ? $this->_sections['foo']['loop'] - $this->_sections['foo']['start'] : $this->_sections['foo']['start']+1)/abs($this->_sections['foo']['step'])), $this->_sections['foo']['max']);
    if ($this->_sections['foo']['total'] == 0)
        $this->_sections['foo']['show'] = false;
} else
    $this->_sections['foo']['total'] = 0;
if ($this->_sections['foo']['show']):

            for ($this->_sections['foo']['index'] = $this->_sections['foo']['start'], $this->_sections['foo']['iteration'] = 1;
                 $this->_sections['foo']['iteration'] <= $this->_sections['foo']['total'];
                 $this->_sections['foo']['index'] += $this->_sections['foo']['step'], $this->_sections['foo']['iteration']++):
$this->_sections['foo']['rownum'] = $this->_sections['foo']['iteration'];
$this->_sections['foo']['index_prev'] = $this->_sections['foo']['index'] - $this->_sections['foo']['step'];
$this->_sections['foo']['index_next'] = $this->_sections['foo']['index'] + $this->_sections['foo']['step'];
$this->_sections['foo']['first']      = ($this->_sections['foo']['iteration'] == 1);
$this->_sections['foo']['last']       = ($this->_sections['foo']['iteration'] == $this->_sections['foo']['total']);
?>
												<?php $this->assign('cont', ((is_array($_tmp=$this->_tpl_vars['cont'])) ? $this->_run_mod_handler('cat', true, $_tmp, '0') : smarty_modifier_cat($_tmp, '0'))); ?>
											<?php endfor; endif; ?>
											<?php echo $this->_tpl_vars['cont']; ?>
<?php echo $this->_tpl_vars['k']['mmid']; ?>

											</a>
			  </td>
              <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><a href="detail_material.php?page_action=material&color=A4&mat_id=<?php echo $this->_tpl_vars['k']['mmid']; ?>
"><?php echo ((is_array($_tmp=$this->_tpl_vars['k']['material_name'])) ? $this->_run_mod_handler('escape', true, $_tmp) : smarty_modifier_escape($_tmp)); ?>
&nbsp;<?php echo $this->_tpl_vars['k']['mat_strength']; ?>

			   <?php $_from = $this->_tpl_vars['units']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['unit']):
?>
				   <?php if ($this->_tpl_vars['unit']['id'] == $this->_tpl_vars['k']['strength_unit']): ?>
						<?php echo $this->_tpl_vars['unit']['name']; ?>

					
				   <?php endif; ?>
			   <?php endforeach; endif; unset($_from); ?></a></td>
			  <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" ><?php echo $this->_tpl_vars['new_cat_chain'][$this->_tpl_vars['k']['mcmid']]['new_cat_name']; ?>
</td>
              <td class="td_sub" style="padding-left:2px; border:1px solid #eee;" align="left"><?php echo $this->_tpl_vars['k']['descr']; ?>
&nbsp;</td>
           </tr>
              <?php endforeach; else: ?>
			       <tr><td colspan="4" class="xtext">No records found</td>
			       </tr>
               <?php endif; unset($_from); ?>
			   <?php else: ?>
<tr><td colspan="4" class="xtext">No records found</td>
			       </tr>
				  <?php endif; ?>
        </table>
        </td>
      </tr>
      <tr><td>&nbsp;</td></tr>
	  <tr>
		  <td colspan="3" align="right" class="material_page_search_bar"><?php echo $this->_tpl_vars['paging']; ?>
</td>
		  </tr>
  </table>

</form>
  <?php if ($_POST['mode'] == 'main'): ?>
		<script type="text/javascript">
				  document.getElementById("findPO").style.display="none";
	   </script>
	<?php endif; ?>
  <?php $this->_smarty_vars['capture']['material'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['material'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>