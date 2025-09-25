<?php /* Smarty version 2.6.18, created on 2016-06-14 12:50:24
         compiled from material/ingredient.tpl */ ?>
<link href="../css/main.css" rel="stylesheet" type="text/css" />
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

<script language="javascript">
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
	if(str!=2)
	{
		document.getElementById(str).style.display="block";
	}
	if(str==2){
		location.href="box_label.php";
	}
}

function search_result()
{
    document.frmIngredient.mode.value="search";
	document.frmIngredient.submit();
}
function restart_all()
{
  document.getElementById("Ingredient").value="";
}
</script>
'; ?>

<?php ob_start(); ?>
<form name="frmIngredient" action="ingredient.php" method="post">
<input type="hidden" name="mode" value="" />
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top">
			<table width="100%" border="0" cellspacing="0" cellpadding="0">
			  <tr>
				<td valign="top" align="left"><table border="0" align="left" cellpadding="0" cellspacing="0">
					<tr>
					  <td><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')"></td>
					  <td style="padding-left:20px;"><input type="button" name="Submit2" value="List all" onClick="javascript: location.href='ingredient.php?mode=all&page_action=admin&color=T1&sub_color=T11'"></td>
					  <td style="padding-left:20px;"><input type="button" name="Submit3" value="Add" onClick="javascript: location.href='ingredient_detail.php?page_action=admin&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&color=T1&sub_color=T11'"></td>
					  </tr>
				  </table>
				 </td>
			  </tr>
			  <tr>
				<td valign="top"><table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
					<tr>
						<td align="center">
							<div id="search" style="display:none;"><fieldset><legend>Search By</legend>
								<table width="40%" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td colspan="2" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
									</tr>
									<tr>
										<td>&nbsp;</td>
										<td><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
									</tr>
									<tr>
										<td colspan="2">&nbsp;</td>
									</tr>
									<tr>
										<td class="txtBlackbold_normal">Ingredient</td>
										<td><div id="Ingredient_div" ><textarea name="Ingredient" cols="20" rows="1" class="txtbox" id="Ingredient" onkeyup="common_search_function(this.value,'ingredient_item','ingredient_master','item',this.value,'Ingredient','Ingredient_div');" ></textarea><input type="hidden"  id='Ingredient_idval'  name='Ingredient_idval' />
										</div>
										<div id="ingredient_item" style="display:none;" ></div></td>
									</tr>
									<tr>
										<td colspan="2">&nbsp;</td>
									</tr>
									<tr>
										<td>&nbsp;</td>
										<td><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
									</tr>
								</table>
							</fieldset>
							</div>
						</td>
					</tr>
					<tr>
						<td align="right" bgcolor="#99ccff">
							<?php echo $this->_tpl_vars['paging']; ?>

						</td>
					</tr>   
				</table>
				<div id="ffh" align="center" ><fieldset><legend><?php echo $this->_tpl_vars['title']; ?>
</legend>
						<table width="100%" border="0" cellpadding="2" cellspacing="2">
						
							<tr>
								<td class="textarea_number_delimited" align="right"><strong><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=id<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Ingredient Id</a></strong></td>
								<td class="textarea_number_delimited" align="left"><strong><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action=<?php echo $_REQUEST['page_action']; ?>
&color=<?php echo $_REQUEST['color']; ?>
&sel_search=<?php echo $_REQUEST['sel_search']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=item<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Ingredient Name</a> </strong></td>
								
							</tr>
						<?php $_from = $this->_tpl_vars['ingredients']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
							<tr>
								<td align="right" style="padding-right:10px;"><a href="ingredient_detail.php?id=<?php echo $this->_tpl_vars['k']['id']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&page_action=admin&color=T1&sub_color=T11"><?php echo $this->_tpl_vars['k']['id']; ?>
</a></td>
								<td align="left" style="padding-left:10px;"><a href="ingredient_detail.php?id=<?php echo $this->_tpl_vars['k']['id']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&page_action=admin&color=T1&sub_color=T11"><?php echo $this->_tpl_vars['k']['item']; ?>
</a></td>
							</tr>
						<?php endforeach; else: ?>
							<tr>
								<td colspan="3">No items were found in the search</td>
							</tr>
						<?php endif; unset($_from); ?>
						
				</table>
				</fieldset> 
				</div>
				</td>
			</tr>
			<tr>
				 <td align="right" bgcolor="#99ccff">
					   <?php echo $this->_tpl_vars['paging']; ?>

				 </td>
			 </tr>   
			</table>
	</td>
  </tr>
</table>
 
</form>
<?php $this->_smarty_vars['capture']['vendor'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['vendor'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>