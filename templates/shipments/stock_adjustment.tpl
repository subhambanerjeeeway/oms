{include file="js/specified_dropdownseach.js"}
	{literal}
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
						if(status=='A')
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
					document.getElementById('div_batchcode').style.display='inline';	
				}
				else
				{
					document.getElementById('div_batchcode').style.display='none';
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
				if(document.getElementById("mat_name").value.search(/\S/)==-1)
				{
					alert("Please select Material code from the list");
					document.getElementById("mat_code").focus();
					return false;
				}
				if(document.getElementById("mat_code").value.search(/\S/)==-1)
				{
					alert("Please enter the Material code");
					document.getElementById("mat_code").focus();
					return false;
				}
				if(document.getElementById("qty_in_stk").value.search(/\S/)==-1)
				{
					alert("Please enter a valid material code");
					document.getElementById("mat_code").value ="";
					document.getElementById("mat_code").focus();
					return false;
				}
				if(document.getElementById("change").value.search(/\S/)==-1)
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
				if(document.getElementById("comment").value.search(/\S/)==-1)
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
				if(document.getElementById("new_qty_in_stk").value.search(/\S/)==-1)
				{
					alert("Please enter the change value again");
					document.getElementById("change").value="";
					document.getElementById("change").focus();
					return false;
				}
				if(document.getElementById("reason").options[document.getElementById("reason").selectedIndex].text=="Batch" && document.getElementById("batchcode").value.search(/\S/)==-1)
				{
					alert("Please enter a batch code");
					document.getElementById("batchcode").focus();
					return false;
				}
				return true;
			}
		</script>
	{/literal}
{capture name=content}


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
		<td width="70%"><a href="{$smarty.server.REQUEST_URI}&print=print&mode=search&mat_code={$smarty.request.mat_code}&dev_log={$smarty.request.dev_log}" target="_blank"></a></td>
	</tr>
</table>
<!--END TABLE FOR SEARCH ACTIVATION-->

<form name="frmstockAdjSearch" id="frmstockAdjSearch" method="post" action="{$smarty.server.PHP_SELF}?action=search">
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
<form name="frmstockAdjAdd" id="frmstockAdjAdd" method="post" action="{$smarty.server.PHP_SELF}?action=add" onSubmit="return validateStockAdd();">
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
		   			{foreach from=$historyreason item=index}
		   				<option value="{$index.reason_id}"> {$index.reason} </option>
		   			{/foreach}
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
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div>
     		</td>
  	</tr>
  	<tr>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=stock_history_id{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Stock History ID</a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=material_code{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Material Code </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=material_id{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Material ID </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=material_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Material Name </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=vendor_name{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Vendor Name </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=unit_type{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Unit Type </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=last_qty_in_stock{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Last Qty in Stock </a></td>
		<td class="textbox_text_delimited" ><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=new_qty_in_stock{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">New Qty in Stock</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=change{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Change</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=reason{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Reason</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=reason_by{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Performed By</a></td>
		<td class="textbox_text_delimited" NOWRAP><a style="font-weight:bold; color:#000; font-size:11px;" href="?action={if $smarty.request.action}{$smarty.request.action}{/if}&row_per_page={$smarty.request.row_per_page}&order_by=reason_date{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}">Performed On</a></td>
  	</tr>
	  {foreach from=$stockAdjlist item=list}
  	<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
  		<td valign="top"><a href="stock_adjustment_list.php?action=detail-view&id={$list.stock_history_id}" target="_blank">{$list.stock_history_id}</a></td>
  		<td valign="top">{$list.material_code}</td>
		<td valign="top">{$list.material_id}</td>
  		<td valign="top">{$list.material_name}</td>
  		<td valign="top">{$list.vendor_name}</td>
  		<td valign="top">{$list.unit_type}</td>
  		<td valign="top">{$list.last_qty_in_stock}</td>
  		<td valign="top">{$list.new_qty_in_stock}</td>
  		<td valign="top">{if $list.change_status eq 'A'}+{else}-{/if}{$list.change}</td>
  		<td valign="top">{$list.reason}{if $list.batch_code ne ''}(Code #{$list.batch_code}){/if}</td>
  		<td valign="top">{$list.reason_by}</td>
  		<td valign="top">{$list.reason_date|date_format}</td>
  	</tr>
	  {foreachelse}
   	<tr>
		<td colspan="12">No Record Listed</td>
   	</tr>
  	  {/foreach}
  	<tr>
     		<td class="purchaseorder_page_search_bar" colspan="12">
     			<div style="float:right; margin:0 10px 0 0; color:#FFF;">{$paging}</div>
     		</td>
  	</tr>
</table>

{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
