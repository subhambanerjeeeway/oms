<?php /* Smarty version 2.6.18, created on 2016-06-06 15:34:20
         compiled from shipments/stock_adjustment.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'shipments/stock_adjustment.tpl', 439, false),)), $this); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	<?php echo '
		<script language="javascript">
			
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
			function getMaterialDetails()
			{
				var mat_code = document.getElementById("mat_code").value;
				document.getElementById("material_code").value=mat_code;
					
				xmlHttp=GetXmlHttpObject();
				if (xmlHttp==null)
				{
					alert ("Browser does not support HTTP Request");
					return
				} 
				var url="getStockMaterialDetails.php?mat_code="+mat_code;
				xmlHttp.onreadystatechange=changeMaterialDetails	
				xmlHttp.open("POST",url,true);
				xmlHttp.send(null);
			}
			
			function getMaterialDetailsOnBlur()
			{
				var mat_code = document.getElementById("mat_code").value;
				if(mat_code != "" && mat_code.length >= 6)
				{
					getMaterialDetails();
				}
			}
		
		
			function changeMaterialDetails() 
			{ 
				
				if (xmlHttp.readyState==4)
				{
					var responseText=xmlHttp.responseText;
					var responseTextArray=responseText.split("^#^");
					document.getElementById("mat_name").value=responseTextArray[1];
					document.getElementById("unit_type").value=responseTextArray[2];
					document.getElementById("qty_accepted").value=responseTextArray[3];
					document.getElementById("qty_in_stk").value=responseTextArray[4];
					document.getElementById("vendor_id").value=responseTextArray[5];
					document.getElementById("vendor_name").value=responseTextArray[6];
					document.getElementById("in_production_qty").value=responseTextArray[7];
				}
			}
			function adjustQty(change)
			{
			
				if(isNaN(change) || change =="")
				{
					alert("Please enter an integer for the change value");
					document.getElementById("change").value="";
					document.getElementById("change").focus();
				}
				else
				{
					var qty_in_stk = document.getElementById("qty_in_stk").value;
					var in_production_qty = document.getElementById("in_production_qty").value;
					var status = document.getElementById("status").value;
					var new_qty_in_stk = 0;
					qty_in_stk = parseFloat(qty_in_stk);
					change = parseFloat(change);
					if(isNaN(qty_in_stk))
					{
						document.getElementById("mat_code").value="";
						document.getElementById("mat_code").focus();
						alert("enter a valid material code");
						
					}
					else
					{
						if(status==\'A\')
							new_qty_in_stk = parseFloat(qty_in_stk + change);
						else
							new_qty_in_stk = parseFloat(qty_in_stk - change);
				
						if(new_qty_in_stk < in_production_qty || new_qty_in_stk < 0 || isNaN(new_qty_in_stk))
						{
							alert("New Qty in Stock can never be less than In-process Qty "+in_production_qty);
							document.getElementById("change").value="";
							document.getElementById("new_qty_in_stk").value ="";
						}
						else
						{
							document.getElementById("new_qty_in_stk").value = new_qty_in_stk;
						}
					}
				}
			}
			
			function checkbatch()
			{
				var txt = document.getElementById("reason").options[document.getElementById("reason").selectedIndex].text
				if(txt == "Batch")
				{
					document.getElementById(\'div_batchcode\').style.display=\'inline\';	
				}
				else
				{
					document.getElementById(\'div_batchcode\').style.display=\'none\';
				}
				
			}
			
			function getMatCode()
			{
				var txt = document.getElementById("mat_code").options[document.getElementById("mat_code").selectedIndex].text
				
				document.getElementById("material_code").value = txt;
			}
			function fullAdjust(comp)
			{
				if(document.getElementById(comp.id).checked == true)
				{
					document.getElementById("change").value = document.getElementById("qty_in_stk").value;
					adjustQty(document.getElementById("change").value);
				}
				else
				{
					document.getElementById("change").value = "";
				}
			}
			
			function validateStockAdd()
			{
				if(document.getElementById("mat_name").value.search(/\\S/)==-1)
				{
					alert("Please select Material code from the list");
					document.getElementById("mat_code").focus();
					return false;
				}
				if(document.getElementById("mat_code").value.search(/\\S/)==-1)
				{
					alert("Please enter the Material code");
					document.getElementById("mat_code").focus();
					return false;
				}
				if(document.getElementById("qty_in_stk").value.search(/\\S/)==-1)
				{
					alert("Please enter a valid material code");
					document.getElementById("mat_code").value ="";
					document.getElementById("mat_code").focus();
					return false;
				}
				if(document.getElementById("change").value.search(/\\S/)==-1)
				{
					alert("Please enter the change value");
					document.getElementById("change").focus();
					return false;
				}
				if(isNaN(document.getElementById("change").value))
				{
					document.getElementById("change").value = "";
					alert("Please enter an integer for change value");
					document.getElementById("change").focus();
					return false;
				}
				if(document.getElementById("comment").value.search(/\\S/)==-1)
				{
					alert("Please enter comment");
					document.getElementById("comment").focus();
					return false;
				}
				if(document.getElementById("reason").value == 0)
				{
					alert("Please select a reason for adjustment");
					document.getElementById("reason").focus();
					return false;
				}
				if(document.getElementById("new_qty_in_stk").value.search(/\\S/)==-1)
				{
					alert("Please enter the change value again");
					document.getElementById("change").value="";
					document.getElementById("change").focus();
					return false;
				}
				if(document.getElementById("reason").options[document.getElementById("reason").selectedIndex].text=="Batch" && document.getElementById("batchcode").value.search(/\\S/)==-1)
				{
					alert("Please enter a batch code");
					document.getElementById("batchcode").focus();
					return false;
				}
				return true;
			}
		</script>
	'; ?>

<?php ob_start(); ?>


<!--TABLE FOR SEARCH ACTIVATION-->
<table width="100%">
	<tr>
		<td width="30%"><table width="10%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
	  	<tr>
	    		<td align="center" valign="middle" width="33%">
				<input class="buttons" type="button" value="  View All  " onclick="javascript: location.href='stock_adjustment_list.php?action=list';" />
			</td>
	    
	    		<td align="center" valign="middle">
	    			<input class="buttons" type="button" value="  Add  " onclick="javascript: document.getElementById('add').style.display='inline';hide_div('search');" />
	   		</td>
	    		<td align="center" valign="middle" width="33%">
	    			<input class="buttons" type="button" value="  Search  " onclick="javascript: document.getElementById('search').style.display='inline';hide_div('add');" />
	    		</td>
	    
	  	</tr>
		</table></td>
		<td width="70%"><a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&print=print&mode=search&mat_code=<?php echo $_REQUEST['mat_code']; ?>
&dev_log=<?php echo $_REQUEST['dev_log']; ?>
" target="_blank"></a></td>
	</tr>
</table>
<!--END TABLE FOR SEARCH ACTIVATION-->

<form name="frmstockAdjSearch" id="frmstockAdjSearch" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>
?action=search">
<!--  SEARCH DIV  -->
<div id="search" style="display:none;">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left" colspan="3">&nbsp;</td>
          </tr>
          <tr>
            	<td><strong>Find Adjustment Of Stock</strong></td>
            	<td colspan="2" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('search');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="4">
			<tr>
				<td>&nbsp;</td>
		    		<td colspan="2" align="left" style="padding-top:3px"><input type="submit" name="submit" value="SEARCH" />&nbsp;</td>
		   	</tr>
			<tr>
		    		<td align="left">Material Code&nbsp;:</td>
		   		<td><input name="searchmatcod" id="searchmatcod" type="text" value="" class="txtboxs" autocomplete="off" /></td>
		     	</tr>
			<tr>
		    		<td align="left">Batch Code&nbsp;:</td>
		   		<td><input name="searchbatchcod" id="searchbatchcod" type="text" value="" class="txtboxs" autocomplete="off" /></td>
		     	</tr>
		     	<tr>
		    		<td align="left">Material Name&nbsp;:</td>
		    		<td>
					<div id=txtArea1 >
					
						<input type="text" name="searchmat_name" id="searchmat_name" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" onkeyup="specified_search_function(this.value,'search_matname','stock_history_master','material_name',this.value,'searchmat_name','txtArea1','stkadjalltable');" value="" >
						
					</div>
					<div id="search_matname" style="display:none;" class="tile">
					</div>
				</td>
		  	</tr>
			<tr>
		    		<td align="left">Material ID&nbsp;:</td>
		   		<td><input name="searchmatid" id="searchmatid" type="text" value="" class="txtboxs" autocomplete="off" /></td>
		     	</tr>
		  	<tr>
		    		<td align="left">Vendor Name&nbsp;:</td>
		    		<td>
					<div id=txtArea2 >
					
						<input type="text" name="searchven_name" id="searchven_name" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" onkeyup="specified_search_function(this.value,'search_venname','stock_history_master','vendor_name',this.value,'searchven_name','txtArea2','stkadjalltable');" value="" >
						
					</div>
					<div id="search_venname" style="display:none;" class="tile">
					</div>
				</td>
		  	</tr>
	 	 	<tr>
				<td>&nbsp;</td>
		    		<td colspan="2" align="left" style="padding-top:3px"><input type="submit" name="submit" value="SEARCH" />&nbsp;</td>
		   	</tr>
                </table></td>
          </tr>
          <tr>
		<td align="left" colspan="3">&nbsp;</td>
	  </tr>
          <tr>
		<td align="left" colspan="3">&nbsp;</td>
	  </tr>
        </table> 
</div>
<!-- END OF SEARCH DIV -->
</form>
<form name="frmstockAdjAdd" id="frmstockAdjAdd" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>
?action=add" onSubmit="return validateStockAdd();">
<!--  ADD DIV  -->
<div id="add" style="display:none;">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td align="left">&nbsp;</td>
          </tr>
          <tr>
           	<td width="21%" style="padding-left:7px;" align="left"><strong>Adjustment Of Stock</strong></td>
            	<td width="28%"></td>
            	<td colspan="3" class="home_links" align="right" style="padding-right:15px;"><a href="#" onclick="hide_div('add');" style="text-decoration:none;" class="closX">X Close</a></td>
          </tr>
          <tr>
            	<td colspan="3" align="left" valign="top">
		<table width="80%" border="0" cellspacing="2" cellpadding="4">
			<tr>
		    		<td align="left" nowrap>Material Code&nbsp;:</td>
		   		<td>
		   			<div id=txtArea >
					
						<input type="text" style="width:130px" name="mat_code" id="mat_code" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" onblur="getMaterialDetailsOnBlur();" onkeyup="specified_search_function(this.value,'search_matcode','material_receive','material_code',this.value,'mat_code','txtArea','stk_adj_table');" value="" >
						
					</div>
					<div id="search_matcode" style="display:none;" class="tile">
					</div>
		   			<input type="hidden" name="material_code" id="material_code" >
		   		</td>
		     		<td align="left" nowrap>Material Name&nbsp;:</td>
		   		<td><input name="mat_name" id = "mat_name" type="text" value="" class="txtboxs" autocomplete="off" readonly /></td>
		     	
		     	</tr>
		     	<tr>
		    		<td align="left">Unit Type&nbsp;:</td>
		   		<td><input name="unit_type" id="unit_type" type="text" value="" class="txtboxs" autocomplete="off" readonly /></td>
				<td align="left">Vendor Name:</td>
		    		<td><input name="vendor_name" id="vendor_name" type="text" value="" class="txtboxs" autocomplete="off" readonly />
		    			<input type="hidden" name="vendor_id" id="vendor_id">
		    		</td> 	
		     	</tr>
		     	<tr>
		    		<td align="left">Qty in Stock&nbsp;:</td>
		   		<td><input name="qty_in_stk" id="qty_in_stk" type="text" value="" class="txtboxs" autocomplete="off" readonly /></td>
				<td align="left">Qty Accepted&nbsp;:</td>
		   		<td><input name="qty_accepted" id = "qty_accepted" type="text" value="" class="txtboxs" autocomplete="off" readonly /></td>
		     		
		     	</tr>
			<tr>
				<td align="left">In-Production Stock&nbsp;:</td>
		   		<td><input name="in_production_qty" id="in_production_qty" type="text" value="" class="txtboxs" autocomplete="off" readonly /></td>
				<td align="left">Change&nbsp;:</td>
		   		<td><select name="status" id="status" onChange="javascript:document.getElementById('change').focus()">
		   			<option value="S"> - </option>
		   			<option value="A"> + </option>
		   		    </select>
		   		    <input name="change" id="change" type="text" value=""  autocomplete="off" onkeyup="adjustQty(this.value)"/>
		   			<input type="checkbox" name="fulladjustment" id="fulladjustment" onclick="fullAdjust(this);" /> Full adjustment
		   		</td>
			</tr>
		     	<tr>
		    		<td align="left">Comment &nbsp;:</td>
		   		<td ><textarea name = "comment" id = "comment"></textarea></td>
		     		<td align="left">New Qty in Stock&nbsp;:</td>
		   		<td><input name="new_qty_in_stk" id="new_qty_in_stk" type="text" value="" class="txtboxs" autocomplete="off" readonly /></td>	     	
		     	</tr>
		     	<tr>
		    		
		     		<td>Reason for Adjustment&nbsp;:</td>
				<td colspan="3">
		   		<select name="reason" id="reason" onchange="checkbatch()">
		   			<option value="0"> Select </option>
		   			<?php $_from = $this->_tpl_vars['historyreason']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['index']):
?>
		   				<option value="<?php echo $this->_tpl_vars['index']['reason_id']; ?>
"> <?php echo $this->_tpl_vars['index']['reason']; ?>
 </option>
		   			<?php endforeach; endif; unset($_from); ?>
		   			</select>
		   			<div id="div_batchcode" style="display:none;">
		   				Batch Code :<input type="text" name="batchcode" width="150" id="batchcode">
		   			</div>
		   		</td>
		     	
		     	</tr>
	 	 	<tr>
		    		<td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="submit" value="  Add  " />&nbsp;
		    		&nbsp;
		    		</td>
		   	</tr>
                </table>
            	</td>
          </tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
        </table> 
</div>
</form>
<!-- END OF ADD DIV -->

<table width="100%" border="0" cellpadding="0" cellspacing="0">
 	<tr>
     		<td colspan="12">
     		</td>
  	</tr>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="12">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=stock_history_id<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Stock History ID</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_code<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Material Code </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_id<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Material ID </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=material_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Material Name </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=vendor_name<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Vendor Name </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=unit_type<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Unit Type </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=last_qty_in_stock<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Last Qty in Stock </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=new_qty_in_stock<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">New Qty in Stock</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=change<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Change</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=reason<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Reason</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=reason_by<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Performed By</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action=<?php if ($_REQUEST['action']): ?><?php echo $_REQUEST['action']; ?>
<?php endif; ?>&row_per_page=<?php echo $_REQUEST['row_per_page']; ?>
&order_by=reason_date<?php if ($_REQUEST['order'] == 'asc'): ?>&order=desc<?php else: ?>&order=asc<?php endif; ?>&page=<?php echo $_REQUEST['page']; ?>
">Performed On</a></td>
  	</tr>
	  <?php $_from = $this->_tpl_vars['stockAdjlist']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
  	<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
  		<td valign="top"><a href="stock_adjustment_list.php?action=detail-view&id=<?php echo $this->_tpl_vars['list']['stock_history_id']; ?>
" target="_blank"><?php echo $this->_tpl_vars['list']['stock_history_id']; ?>
</a></td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</td>
		<td valign="top"><?php echo $this->_tpl_vars['list']['material_id']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['material_name']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['vendor_name']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['unit_type']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['last_qty_in_stock']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['new_qty_in_stock']; ?>
</td>
  		<td valign="top"><?php if ($this->_tpl_vars['list']['change_status'] == 'A'): ?>+<?php else: ?>-<?php endif; ?><?php echo $this->_tpl_vars['list']['change']; ?>
</td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['reason']; ?>
<?php if ($this->_tpl_vars['list']['batch_code'] != ''): ?>(Code #<?php echo $this->_tpl_vars['list']['batch_code']; ?>
)<?php endif; ?></td>
  		<td valign="top"><?php echo $this->_tpl_vars['list']['reason_by']; ?>
</td>
  		<td valign="top"><?php echo ((is_array($_tmp=$this->_tpl_vars['list']['reason_date'])) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
</td>
  	</tr>
	  <?php endforeach; else: ?>
   	<tr>
		<td colspan="12">No Record Listed</td>
   	</tr>
  	  <?php endif; unset($_from); ?>
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="12">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;"><?php echo $this->_tpl_vars['paging']; ?>
</div>
     		</td>
  	</tr>
</table>

<?php $this->_smarty_vars['capture']['content'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['content'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>