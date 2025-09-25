<?php /* Smarty version 2.6.18, created on 2016-06-06 14:39:53
         compiled from material/item.tpl */ ?>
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
    document.frmItem.mode.value="search";
	document.frmItem.submit();
}
function restart_all()
{
  document.getElementById("Item").value="";
  document.getElementById("Item_number").value="";
}
function option_show(str)
{
   
   document.getElementById(str).style.display="block"; 
   if(str==2)
   {
		document.getElementById("1").style.display="none";    
   }else{
   		document.getElementById("2").style.display="none";    
   }
}
</script>
'; ?>




<form name="frmItem" action="item.php" method="post">
<input type="hidden" name="mode" value="" />
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
      <td>&nbsp;</td>
      </tr>
      <tr>
       <td align="left" valign="top">
         <table width="8%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
  <tr>
    <td align="center" valign="middle" width="33%" style="margin-left:0;"><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')" class="buttons"></td>
    <td align="center" valign="middle" width="34%"><?php if ($_SESSION['mode_search'] == 'search'): ?><input class="buttons" type="button" name="Submit2" value="List all" onClick="javascript: location.href='item.php?mode=all'"><?php endif; ?></td>
    <td align="center" valign="middle" width="33%"><?php if ($_SESSION['add_record'] == '1'): ?><input  class="buttons" type="button" name="Submit3" value="Add" onClick="javascript: location.href='item_detail.php?page_action=item&color=Z1'"><?php endif; ?></td>
  </tr>
</table>
<div style="clear:both;"></div>
       </td>
      </tr>
            <tr>
      <td valign="top"><?php ob_start(); ?></td>
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td valign="top" align="left" class="item_page_serch_bar">
          <div style="float:right"><?php echo $this->_tpl_vars['paging']; ?>
</div>
		 </td>
      </tr>
     
      <tr>
        <td valign="top">
			<table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
				<tr>
					<td style="padding-left:0px;padding-right:5px;" align="center">
						<div id="search" style="display:none; background:#fff;">
							<table width="100%" border="0" cellspacing="2" cellpadding="2">
                                				<tr>
									<td colspan="2">&nbsp;</td>
								</tr>
								<tr>
									<td colspan="9" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
								</tr>
								<tr>
                                    					<td width="7%">&nbsp;</td>
									<td class="txtBlackbold_normal" colspan="9" align="left" style="margin:0; padding:0;"><input type="button" class="buttons" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" class="buttons" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal" width="7%">Item Name :</td>
                                    					<td align="left" valign="top"><div id="Item_div" >

									<input type="text" name="Item" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item" onkeyup="specified_search_function(this.value,'item_item','item_master','item',this.value,'Item','Item_div','different_table');" value="" style="width:350px;">
									</div>
									<div id="item_item" style="display:none;" class="tile"></div></td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal">Item Code &nbsp;:</td>		
									<td align="left" valign="top"><div id="Item_code_div" >
									<input type="text" name="Item_number" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="Item_number" onkeyup="specified_search_function(this.value,'item_code','item_master','item_number',this.value,'Item_number','Item_code_div','different_table');" value=""  style="width:350px;"><input type="hidden"  id='Item_idval'  name='Item_idval' />
									</div>
									<div id="item_code" style="display:none;" class="tile" ></div></td>
								</tr>
								<tr>
                                    					<td width="7%">&nbsp;</td>
									<td class="txtBlackbold_normal" colspan="9" align="left" style="margin:0; padding:0;"><input type="button" class="buttons" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" class="buttons" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
								</tr>
							</table>
						</div>
					</td>
				</tr>
				<tr>
				  <td align="right">&nbsp;
						
				  </td>
				</tr>   
			
			</table>
		
		 <div id="ffh" align="center" style=" background:#fff;">
		     <table width="100%" border="0" cellpadding="4" cellspacing="1">
               
               <tr>
			   	<td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>


<a href="?sel_search=<?php echo $_GET['sel_search']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=item_number<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Item Code</a>


				</strong></td>
                 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong><a href="?sel_search=<?php echo $_GET['sel_search']; ?>
&row_per_page=<?php echo $_GET['row_per_page']; ?>
&order_by=item<?php if ($_GET['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_GET['page']; ?>
" style="font-weight:bold; color:#000; font-size:11px;">Item Name</a> </strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>Item Size </strong></td>
				 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>NDC Number </strong></td>
                 <td class="textarea_number_delimited" align="left" style="background:#dfdfdf;"><strong>UPC Number </strong></td>
               </tr>
			   <?php $_from = $this->_tpl_vars['items']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k']):
?>
				   <tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
					 	<td align="left" style="border:1px solid #eee;">&nbsp;<a href="item_detail.php?id=<?php echo $this->_tpl_vars['k']['id']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&page_action=item&color=Z1"><?php echo $this->_tpl_vars['k']['item_number']; ?>
</a></td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;<a href="item_detail.php?id=<?php echo $this->_tpl_vars['k']['id']; ?>
&row_per_page=<?php echo $this->_tpl_vars['row_per_page']; ?>
&page=<?php echo $this->_tpl_vars['page']; ?>
&mode=<?php echo $_REQUEST['mode']; ?>
&page_action=item&color=Z1"><?php echo $this->_tpl_vars['k']['item']; ?>
</a></td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;<?php echo $this->_tpl_vars['k']['item_size']; ?>
</td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;<?php echo $this->_tpl_vars['k']['ndc_info']; ?>
</td>
						 <td align="left" style="border:1px solid #eee;">&nbsp;<?php echo $this->_tpl_vars['k']['upc_info']; ?>
</td>
				</tr>
			   <?php endforeach; else: ?>
			       <tr>
				   		<td colspan="3">No items were found in the search</td>
				</tr>
               <?php endif; unset($_from); ?>

             </table>
		 
		 </div></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
       <tr>
	     <td align="right" class="item_page_serch_bar">
		       <?php echo $this->_tpl_vars['paging']; ?>

		 </td>
	 </tr>   
</table></td></tr></table>
</form>
<?php $this->_smarty_vars['capture']['item'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['item'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>