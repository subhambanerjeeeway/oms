{capture name=material_receive}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}

{literal}
<script type="text/javascript" src="{$smarty.config.js_outer_path}/ddtabmenu.js"></script>
<link rel="stylesheet" type="text/css" href="{$smarty.config.js_outer_path}/glowtabs.css" />
<script language="javascript">
function calculate_val()
{
    document.getElementById("qtyTotal").value=document.getElementById("qtyPerbox").value*document.getElementById("noBox").value;
}
</script>
<script language="javascript">
function show_div(str)
{
//alert(str);
	if(str!=2)
	{
		 document.getElementById(str).style.display="block";
	}
	
	if(str==2){
	location.href="box_label.php";
	}
}
</script>
<script type="text/javascript">
//SYNTAX: ddtabmenu.definemenu("tab_menu_id", integer OR "auto")
ddtabmenu.definemenu("ddtabs2", 0) //initialize Tab Menu with ID "ddtabs1" and select 1st tab by default
</script>
{/literal}
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
     
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
    
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
     
      <tr>
        <td valign="top" class="txtBlackbold"><div align="center">{$title}</div></td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top">
		<div id="ddtabs2" class="glowingtabs">
			<ul>
				<li><a href="http://www.dynamicdrive.com" rel="gc1"><span>Home</span></a></li>
				<li><a href="http://www.dynamicdrive.com/new.htm" rel="gc2"><span>DHTML</span></a></li>
				<li><a href="http://www.dynamicdrive.com/style/" rel="gc3"><span>CSS</span></a></li>
				<li><a href="http://www.dynamicdrive.com/forums/"><span>Forums</span></a></li>
				<li><a href="http://tools.dynamicdrive.com/imageoptimizer/"><span>Gif Optimizer</span></a></li>
			</ul>
		</div>
		
	
		<!--<table border="0" align="center" cellpadding="0" cellspacing="0">
            <tr>
              <td><input type="submit" name="Submit" value="Basic Info" onClick="javascript: show_div('basic')"></td>
			  <td style="padding-left:20px;"><input type="submit" name="Submit5" value="Shiping Ticket" onClick="javascript: show_div('shipTicket')"></td>
              <td style="padding-left:20px;"><input type="submit" name="Submit2" value="Packing Slip" onClick="javascript: show_div('pslip')"></td>
              <td style="padding-left:20px;"><input type="submit" name="Submit3" value="Box Label" onClick="javascript: show_div('blabel')"></td>
              <td style="padding-left:20px;"><input type="submit" name="Submit5" value="Sampling Information" onClick="javascript: show_div('sinfo')"></td>
			  <td style="padding-left:20px;"><input type="submit" name="Submit4" value="COA & Assay" onClick="javascript: show_div('coa')"></td>
			  <td style="padding-left:20px;"><input type="submit" name="Submit5" value="QC" onClick="javascript: show_div('qc')"></td>
			  
			  <td style="padding-left:20px;"><input type="submit" name="Submit5" value="Change History" onClick="javascript: show_div('chistory')"></td>
             
			           </tr>
          </table> --></td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top">
		
		
		
		<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td style="padding-left:0px;padding-right:5px;">
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  
</table>
</td></tr></table>

<DIV class="tabcontainer">

<div id="gc1" class="tabcontent">
Return to the <a href="http://www.dynamicdrive.com">frontpage</a> of Dynamic Drive.
</div>

<div id="gc2" class="tabcontent">
See the new scripts recently added to Dynamic Drive. <a href="http://www.dynamicdrive.com/new.htm">Click here</a>.
</div>

<div id="gc3" class="tabcontent">
Original, practical <a href="http://www.dynamicdrive.com/style/">CSS codes and examples</a> such as CSS menus for your site.
</div>

</DIV>

<!--<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td style="padding-left:0px;padding-right:5px;"><div id="basic"><table border="0" cellspacing="2" cellpadding="2">
		 <tr>
              <td colspan="3" class="text-special"><span class="textbox_number_delimited"><strong>Basic Information</strong></span></td>
            </tr>
		<tr>
    <td width="15%" align="center" class="txtBlackbold_normal"><div align="left">Code #:</div></td>
    <td width="54%">07149A</td>
  </tr>
          <tr>
            <td width="15%" class="txtBlackbold_normal">Item Name :  </td> 
            <td colspan="3">Ferrous Sulfate 5 grain Tablets</td>    
          </tr>
		  <tr>
            <td width="15%" class="txtBlackbold_normal">Date Received :  </td> 
            <td width="54%"><input name="textfield" type="text" class="textarea_text" size="12" value="01/23/07" />  </td>    
            <td width="31%" class="txtBlackbold_normal">W&L Item Nos : 
            681</td>
          </tr>
          <!--<tr>
            <td  colspan="1" class="txtBlackbold_normal">Supplier Description : </td>
			 <td><input name="textfield" type="text" class="textarea_text" size="100" value="ABC plus Lutein and tablets" />  </td> 
          </tr>-->
          <tr>
            <td class="txtBlackbold_normal">Item Type : </td>
			<td colspan="3" align="left"><select name="Typesel">
			<option >Bulk</option>
			<option >casks</option>
			<option >Partially Labeled</option>
			<option >Prepackaged</option>
			<option >Needs</option>
			<option >Finished</option>
			</select>
		   <!-- Bulk : <input type="checkbox" name="checkbox" value="checkbox" />
		    casks  &nbsp;&nbsp;Prepackaged<input type="checkbox" name="checkbox" value="checkbox" /> &nbsp;&nbsp;Partially Labeled<input type="checkbox" name="checkbox" value="checkbox" />&nbsp;&nbsp;Needs:<input name="txtneed" type="text" class="textarea_text" size="15"  />
		    &nbsp;&nbsp;Finished<input type="checkbox" name="checkbox" value="checkbox" />--></td>
          </tr>
		   <tr>
            <td class="txtBlackbold_normal">Rec'd By : </td>
			<td colspan="3" align="left">
			<select name="Typeby">
			<option >Vishvesh</option>
			<option >Pat Neibergall</option>
			<option >Others</option>
			</select>
			
			<!--Vishvesh
		      <input type="checkbox" name="checkbox" value="checkbox" />		      
		      &nbsp;Pat Neibergall
		      <input type="checkbox" name="checkbox" value="checkbox" /> &nbsp;&nbsp;Other<input type="checkbox" name="checkbox" value="checkbox" />&nbsp;(name):<input name="txtneed" type="text" class="textarea_text" size="50"  />--></td>
		   </tr>
		     <tr>
            <td class="txtBlackbold_normal">Description(Bulk) : </td>
			<td colspan="3" align="left"><input name="textfield" type="text" class="textarea_text" size="80" value="Dark green film coated blconvex tablet" /> </td>
		   </tr>
		   <tr>
            <td colspan="3" >
			<table  cellpadding="0" cellspacing="0" border="0">
			<tr>
			<td class="txtBlackbold_normal">Product conforms to description(Bulk):</td>
			<td align="left">&nbsp;&nbsp;Yes
		    <input type="checkbox" name="checkbox" value="checkbox" />
		     &nbsp;&nbsp;No<input type="checkbox" name="checkbox" value="checkbox" />  </td>
			   </tr>
		  </table></td></tr>
          <tr>
            <td  colspan="3"><table width="100%" cellpadding="0" cellspacing="0">
			<tr>
			<td width="10%" class="txtBlackbold_normal">Manufacturer: </td>
			<td width="36%" align="left">Vita Pure </td>
			 <td width="18%" class="txtBlackbold_normal" align="right">Formula No: </td>
			  <td width="11%" align="center"> <input name="txtMdate" type="text" class="textarea_text" value="SF-389" size="12" /></td>
			   <td width="21%" align="center">Date Mfg: 
			   <input name="txtMdate" type="text" class="textarea_text" value="01/08" size="12" /></td>         
			  </tr>
			  
		  </table></td>
          </tr>
		  <tr>
		  <td  colspan="3"><table cellpadding="0" cellspacing="0">
			<tr>
			<td class="txtBlackbold_normal">Supplier(if different than Mfr): </td>
			<td align="left">&nbsp;&nbsp;Ohm Laboratories, Inc. </td>
			  </tr>
			  
		  </table></td>
		  </tr>
          <tr>
            <td  colspan="3"><table cellpadding="0" cellspacing="0">
			<tr>
			<td class="txtBlackbold_normal">Quantity Ordered : </td>
			<td align="left">&nbsp;&nbsp;50000 </td>
			 </tr>
		  </table></td>
          </tr>
          
          <tr>
            <td colspan="3">
            
			<table border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td colspan=""><span class="txtBlackbold_normal">Quantity Per Box:</span></td>
				  <td width="19%">&nbsp;
				    <input name="qtyPerbox" id="qtyPerbox" type="text" class="textarea_text" size="20" value="" onKeyUp="javascript: calculate_val();" /></td><td colspan=""><span class="txtBlackbold_normal">&nbsp;&nbsp;No Of Box:</span></td>
				<td><input name="noBox" id="noBox" type="text" class="textarea_text" size="20" value="" onKeyUp="javascript: calculate_val();" /></td>
				<td><span class="txtBlackbold_normal">&nbsp;&nbsp;Quantity Received:</span></td>
				<td><input name="qtyTotal" id="qtyTotal" type="text" class="textarea_text" size="20" value="" /></td>
              </tr>
                  </table></td>
                </tr>
              </table></div></td>
          </tr>
        </table>
		<table border="0" cellspacing="0" cellpadding="0">
        
          <tr>
            <td><div id="shipTicket" style="display:none" ><table width="100%" border="0" cellpadding="2" cellspacing="2">
                <tr>
            <td height="30" colspan="3"><span class="textbox_number_delimited"><strong>Shipping Ticket</strong></span> </td>
          </tr>
              <tr>
                <td  class="text">Carrier:</td>
                <td><input name="txtMdate2" type="text" class="textarea_text" value="Old Dominion" size="60" /></td>
              </tr>
              <tr>
                <td class="text">No. of Containers Received : </td>
                <td><input name="txtMdate3" type="text" class="textarea_text" value="03" size="20" /></td>
              </tr>
              <tr>
                <td class="text">Condition of Containers: </td>
                <td>Good
                    <input type="checkbox" name="checkbox4" value="checkbox" />
                  &nbsp;&nbsp;Bad
                  <input type="checkbox" name="checkbox4" value="checkbox" />
                  &nbsp;&nbsp;Comments
                  <input name="txtMdate22" type="text" class="textarea_text" size="60" /></td>
              </tr>
              <tr>
                <td class="text">Gross Weight(If multiple products on<br /> same bill of loading): </td>
                <td><input name="txtMdate4" type="text" class="textarea_text" value="145#8oz" size="15" /></td>
              </tr>
              <tr>
                <td class="text">Remarks:</td>
                <td><input name="txtMdate53" type="text" class="textarea_text" size="90" /></td>
              </tr>
            </table></div></td>
          </tr>
        </table>
		<div id="pslip" style="display:none"><table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              <td colspan="3" class="text-special"><span class="textbox_number_delimited"><strong>Samling Information</strong></span> : <span class="text">N/A
                </span>
                <input type="checkbox" name="checkbox2" value="checkbox" /></td>
            </tr>
            <tr>
              <td width="30%" class="text">Date Sampled :</td>
              <td width="70%">Same as data received 
                <input type="checkbox" name="checkbox3" value="checkbox" />&nbsp;&nbsp;Other <input type="checkbox" name="checkbox3" value="checkbox" />(Specify date):<input name="txtMdate5" type="text" class="textarea_text" size="15" /></td>
            </tr>
            <tr>
              <td class="text">Sampled By  : </td>
              <td><select name="Typeby">
			<option >Vishvesh</option>
			<option >Pat Neibergall</option>
			<option >Others</option>
			</select></td>
            </tr>
            <tr>
              <td class="text" colspan="3"><table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td width="30%">Sample Quantity: </td>
                  <td width="70%"><table width="100%" border="0" cellpadding="2" cellspacing="2">
                    <tr>
                      <td width="31%" valign="top"><input name="txtMdate6" type="text" class="textarea_text" value="Bulk Pill" size="40" /></td>
                      <td width="69%" valign="top"><textarea name="textarea" cols="50" rows="1" class="textarea_text">30pills@3casks = Total 90 pills</textarea></td>
                    </tr>
                    <tr>
                      <td><input name="txtMdate7" type="text" class="textarea_text" value="Prepackaged" size="40" /></td>
                      <td>&nbsp;</td>
                    </tr>
                  </table></td>
                </tr>
              </table></td>
             
            </tr>
            
            <tr>
              <td class="text">Remarks:</td>
              <td><input name="txtMdate5" type="text" class="textarea_text" size="90" /></td>
            </tr>
          </table></div>
		 <div id="blabel" style="display:none" > <table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              <td colspan="3" class="text-special"><span class="textbox_number_delimited"><strong>Certificate Of Analysis</strong></span></td>
            </tr>
            <tr>
              <td colspan="3" class="text-special"><table width="100%">
                <tr>
                  <td width="17%" class="txtBlackbold_normal">Labeled Lot No :</td>
                  <td width="30%" align="left"><input name="txtMdate8" type="text" class="textarea_text" value="010859" size="20" />                  </td>
                  <td width="30%" class="txtBlackbold_normal" align="right">Certificate Of Analysis Conforms:</td>
                  <td width="23%" align="left">Yes
                    <input type="checkbox" name="checkbox5" value="checkbox" />
                    &nbsp;&nbsp;No
                    <input type="checkbox" name="checkbox5" value="checkbox" />
                    &nbsp;&nbsp;N/A
                    <input type="checkbox" name="checkbox5" value="checkbox" /></td>
                </tr>
              </table></td>
            </tr>
            <tr>
              <td colspan="3" class="text-special">Assay Information : <span class="text">N/A
                </span>
                <input type="checkbox" name="checkbox2" value="checkbox" /></td>
            </tr>
            <tr>
              <td width="30%" class="text">Date Sampled :</td>
              <td width="70%">Same as data received 
                <input type="checkbox" name="checkbox3" value="checkbox" />&nbsp;&nbsp;Other <input type="checkbox" name="checkbox3" value="checkbox" />(Specify date):<input name="txtMdate5" type="text" class="textarea_text" size="15" /></td>
            </tr>
            <tr>
              <td class="text">Sampled By  : </td>
              <td><select name="Typeby">
			<option >Vishvesh</option>
			<option >Pat Neibergall</option>
			<option >Others</option>
			</select></td>
            </tr>
            
            <tr>
              <td class="text">Remaeks:</td>
              <td><input name="txtMdate5" type="text" class="textarea_text" size="90" /></td>
            </tr>
          </table>
		  
		  <table width="100%" border="0" cellpadding="2" cellspacing="0">
            <tr>
              <td width="22%" class="text-special">Expiration Date </td>
              <td width="78%"><table border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td>Bulk Expiration/Repackage By Date:</td>
                  <td><input name="txtMdate522" type="text" class="textarea_text" size="15" /></td>
                </tr>
                <tr>
                  <td>Product Expiration Date</td>
                  <td><input name="txtMdate52" type="text" class="textarea_text" value="01/01/2011" size="15" /></td>
                </tr>
              </table>
               </td>
            </tr>
            <tr>
              <td class="text-special">Inventoried By: </td>
              <td><input name="txtMdate72" type="text" class="textarea_text" value="Vishvesh on 08.23.07" size="60" /></td>
            </tr>
          </table>
		  
		  </div>
		 <div id="sinfo" style="display:none"> <table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              <td colspan="3" class="text-special"><span class="textbox_number_delimited"><strong>Form Filling History </strong></span></td>
            </tr>
		   
            <tr>
              <td width="12%">Date</td>
              <td width="23%">Modified By </td>
              <td width="65%">Description</td>
            </tr>
            <tr>
              <td><input name="txtMdate5222" type="text" class="textarea_text" value="01.28.08" size="15" /></td>

              <td><select name="select">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate23" type="text" class="textarea_text" value="Created receiving report. Added receiving,sampling" size="80" /></td>
            </tr>
            <tr>
              <td><input name="txtMdate5223" type="text" class="textarea_text" size="15" /></td>
              <td><select name="select2">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate252" type="text" class="textarea_text" size="80" /></td>
            </tr>
            <tr>
              <td><input name="txtMdate5224" type="text" class="textarea_text" size="15" /></td>
              <td><select name="select3">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate25" type="text" class="textarea_text" size="80" /></td>
            </tr>
          </table></div>
		  <div id="coa" style="display:none"> <table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              <td colspan="3" class="text-special"><span class="textbox_number_delimited"><strong>Form Filling History </strong></span></td>
            </tr>
		   
            <tr>
              <td width="12%">Date</td>
              <td width="23%">Modified By </td>
              <td width="65%">Description</td>
            </tr>
            <tr>
              <td><input name="txtMdate5222" type="text" class="textarea_text" value="01.28.08" size="15" /></td>

              <td><select name="select">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate23" type="text" class="textarea_text" value="Created receiving report. Added receiving,sampling" size="80" /></td>
            </tr>
            <tr>
              <td><input name="txtMdate5223" type="text" class="textarea_text" size="15" /></td>
              <td><select name="select2">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate252" type="text" class="textarea_text" size="80" /></td>
            </tr>
            <tr>
              <td><input name="txtMdate5224" type="text" class="textarea_text" size="15" /></td>
              <td><select name="select3">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate25" type="text" class="textarea_text" size="80" /></td>
            </tr>
          </table></div>
		  <div id="qc" style="display:none"> <table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              <td colspan="3" class="text-special"><span class="textbox_number_delimited"><strong>Form Filling History </strong></span></td>
            </tr>
		   
            <tr>
              <td width="12%">Date</td>
              <td width="23%">Modified By </td>
              <td width="65%">Description</td>
            </tr>
            <tr>
              <td><input name="txtMdate5222" type="text" class="textarea_text" value="01.28.08" size="15" /></td>

              <td><select name="select">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate23" type="text" class="textarea_text" value="Created receiving report. Added receiving,sampling" size="80" /></td>
            </tr>
            <tr>
              <td><input name="txtMdate5223" type="text" class="textarea_text" size="15" /></td>
              <td><select name="select2">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate252" type="text" class="textarea_text" size="80" /></td>
            </tr>
            <tr>
              <td><input name="txtMdate5224" type="text" class="textarea_text" size="15" /></td>
              <td><select name="select3">
                <option >Vishvesh</option>
                <option >Pat Neibergall</option>
                <option >Others</option>
              </select></td>
              <td><input name="txtMdate25" type="text" class="textarea_text" size="80" /></td>
            </tr>
          </table></div>
		  </td>
  </tr>
</table>
		
		
		
		</td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table> -->
