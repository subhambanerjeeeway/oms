<link href="../css/main.css" rel="stylesheet" type="text/css" />
{capture name=purchase}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}


 <script type="text/javascript">
 	
	var tableid=new Array();
	tableid[0]="tab2";
	tableid[1]="tab3";
	tableid[2]="tab4";
	
	var cols=new Array();
	cols[0]=new Array();
	cols[0][0]='rdButton';
	cols[0][1]='material';
	cols[0][2]='strength';
	cols[0][3]='shape';
	cols[0][4]='color';
	cols[0][5]='coating';
	cols[0][6]='flavor';
	cols[0][7]='odor';
	cols[0][8]='formwhen';
	cols[0][9]='fNo';
	cols[0][10]='boxlabel';
	cols[0][11]='delete';
	
	cols[1]=new Array();
	cols[1][0]='minQty';
	cols[1][1]='maxQty';
	cols[1][2]='lTime';
	cols[1][3]='lTimeBasis';
	cols[1][4]='costBasis';
	cols[1][5]='cost';
	cols[1][6]='delete';
	
	cols[2]=new Array();
	cols[2][0]='pdf';
	cols[2][1]='delete';
						
 	var type=new Array();
	type[0]=new Array();
	type[0][0]='radio';
	type[0][1]='dropdown';
	type[0][2]='text';
	type[0][3]='dropdown';
	type[0][4]='dropdown';
	type[0][5]='dropdown';
	type[0][6]='dropdown';
	type[0][7]='dropdown';
	type[0][8]='dropdown';
	type[0][9]='text';
	type[0][10]='file';
	type[0][11]='button';
	
	type[1]=new Array();
	type[1][0]='text';
	type[1][1]='text';
	type[1][2]='text';
	type[1][3]='dropdown';
	type[1][4]='dropdown';
	type[1][5]='text';
	type[1][6]='button';
	
	type[2]=new Array();
	type[2][0]='file';
	type[2][1]='button';
	
	var extra=new Array();
	extra[0]=new Array();
	
	extra[1]=new Array();
	extra[1][0]='onblur="insertRow(1)"';
	
	extra[2]=new Array();
	extra[2][0]='onblur="insertRow(2)"';
	
	
	 function checkVar(i,c1,tableindex)
	{ldelim}
	    if(tableindex==0){ldelim}
		switch(i)
		{ldelim}
			case 1:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="material_name"  var=$material  extra="on change=\"getmaterial_id(this.value)\" onblur=\"insertRow('+tableindex+')\""  return="yes"}
				break;
			case 3:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="shape_name"  var=$shape    return="yes"}	
				break;
			case 4:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="color_name"  var=$color    return="yes"}	
				break;
			case 5:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="coating_name"  var=$coating    return="yes"}	
				break;
			case 6:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="flavor_name"  var=$flavor    return="yes"}	
				break;
			case 7:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="odor_name"  var=$odor    return="yes"}	
				break;
			case 8:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="from_name"  var=$formwhen    return="yes"}	
				break;
						
				
		{rdelim}		
		{rdelim}	
	 if(tableindex==1){ldelim}
		switch(i)
		{ldelim}
		      case 3:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$leadtime  return="yes"}
				break;
			case 4:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$costbasis  return="yes"}	
				break;
		{rdelim}	
		{rdelim}	
		
	{rdelim}
		
/***************************   FOR SECONG ROW ONLY ***********************/


	
	
	
/*****************************  END OF ***************************/
/*	function no_div()
	{ldelim}
		document.getElementById("search_gmail").style.display="none";
	{rdelim}*/
/*   Second Row Insertion****************************************/
		function second_row(str)
			{ldelim}
					 
					  //document.getElementById("mat_id").value=(document.getElementById("material"+str).value);//alert(document.getElementById("mat_id").value);
					  document.getElementById("tabbody3").style.display="";
					  document.getElementById("tabbody4").style.display="";
			{rdelim}
		
</script>
		{include file="js/insertRow_js.tpl"}

<script>
	function SubmitTheForm()
	{ldelim}
		
		document.frmnewpo.submit();
	{rdelim}
	function activeNewForm()
	{ldelim}
	    document.frmnewpo.mode.value="add";
	    document.getElementById("new_div").style.display="block";
		document.getElementById("edit_div").style.display="none";
		document.getElementById("edit_vendor_det").style.display="none";
	{rdelim}
	function activeEditForm()
	{ldelim}
	    document.frmnewpo.mode.value="edit";
	    document.getElementById("new_div").style.display="none";
		document.getElementById("edit_div").style.display="block";
		document.getElementById("edit_vendor_det").style.display="block";
	{rdelim}
	function hide_all_div()
	{ldelim}
	   document.getElementById("search_vendor").style.display="none";
		document.getElementById("search_material").style.display="none";
	{rdelim}
	function search_mode()
      {ldelim}
	    
        document.frmnewpo.mode.value="search";
		document.frmnewpo.submit();
		//alert("kunal");
       {rdelim}
</script>

<form action="" method="post" name="frmnewpo" id="frmnewpo" enctype="multipart/form-data">
<input type="hidden"  name="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="" />
<fieldset>
        <legend>Material Supplier Info</legend>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
      <span class="txtBlackbold_normal">{$title}</span>
      <table cellspacing="1" cellpadding="1" width="100%">
        <tbody>
		<tr>
		<td>
		<table border="0" cellspacing="0" cellpadding="5">
				<tr>
				<!--<td><input type="button" name="edit" value="Edit" onClick="return activeEditForm();" /></td>-->
				<td><input type="button" name="new" value="New" onClick="return activeNewForm();" /></td>
				<!--<td><input type="button" name="save" value="Save" onClick="SubmitTheForm();" /></td>-->
				<!--<td><input type="button" name="cancel" value="Cancel" onClick="return SubmitTheForm();" /></td>-->
				
				<td><input type="button" name="btnBack" value="View All" onclick="javascript: location.href='material_supplier.php';" /></td>
				<!--<td><input type="checkbox" name="print" value="1" />
				Print</td>
				<td><input type="checkbox" name="email" value="1" />
				Email</td>-->
				</tr>
       </table>
		</td>
		</tr>
        <tr>
            <td align="left" width="100%" ><div id="search_vendor_all">
				<table border="0" cellspacing="0" cellpadding="5" align="left">
                  <tr>
                  <td class="dg_header" colspan="3">Find Records</td>
                  </tr>
				   <tr>
                  <td>Vendor</td><td ><div id=txtArea ><textarea name="vendor" cols="20" rows="1" class="txtbox" id="vendor" onkeyup="search_like_vendor(this.value);" ></textarea><input type="hidden"  id='vendor_idval'  name='vendor_idval' />
					</div>
					<div id="search_vendor" style="display:none;" ></div></td>
				  <td style="padding-left:10px;">Material</td><td><div id=txtArea2 ><textarea name="material" cols="20" rows="1" class="txtbox" id="material" onkeyup="search_like_material(this.value);" ></textarea><input type="hidden"  id='material_idval'  name='material_idval' />
					</div>
					<div id="search_material" style="display:none;" ></div></td>
                  </tr>
				   <tr>
                  <td>From</td><td><input name="from_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.from_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
				  <td style="padding-left:10px;">To</td><td><input name="to_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.to_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
				  <tr>
				  <td align="right" style="padding-top:10px;" colspan="2"><input type="button" name="btnSearch" value="SEARCH" onclick="javascript: search_mode();"  /></td><td></td><td align="left" style="padding-top:10px;"><input type="reset" name="btnClear" value="CLEAR" onclick="hide_all_div();" /></td>
				  </tr>
                </table></div></td></tr>
		 <tr>
		 <td>
		                <!----------------------------------------------------------     Lisint View               ----------------------------------------------->
						
						<table border="0" cellspacing="0" cellpadding="0" width="100%">
                          <tr>
                            <td class="textarea_tab_header">Material Name</td>
                            <td class="textarea_tab_header">Vendor Name</td>
                            <td class="textarea_tab_header">Strength</td>
                            <td class="textarea_tab_header">Pricing</td>
                            <td class="textarea_tab_header">Back Label</td>
                          </tr>
						  {foreach from=$material_ven item=material}
                          <tr>
                            <td valign="top"><a href="material_vendor_info.php?mat_v_id={$material.vmid}">{$material.material_name}</a></td>
                            <td valign="top">{$material.vendor_name}</td>
                            <td valign="top">{$material.strength_size}</td>
                            <td valign="top" ><a href="vendor_material_pricing.php?mat_v_id={$material.vmid}" style="text-decoration:none;"><span>
							<table>
							<tr>
							<td>Min</td><td>Max</td><td>Cost</td><td>From</td><td>To</td>
							</tr>
							{if $pricing[$material.vmid]}
								{foreach from=$pricing[$material.vmid] item=pricing}
								<tr>
								<td>{$pricing.min_qty}</td><td>{$pricing.max_qty}</td><td>${$pricing.cost}</td><td>{include file="date.tpl" date=$pricing.price_from}</td><td>{include file="date.tpl" date=$pricing.price_to}</td>
								</tr>
								{/foreach}
							{else}
							  No Record Founds
							{/if}
							</table></span></a>
							</td>
                            <td><a href="material_back_label.php?mat_v_id={$material.vmid}">View</a>
							</td>
                          </tr>
						  {/foreach}
                        </table>
						
			  <!--------------------------------------------------------------------------------------------------------------------------------------------->		 </td>
		 </tr>
		 <tr>
            <td align="left" width="100%" >
				  
			<div id="new_div" style="display:none;">
			<table>
			
			   <tr>
				<td>                                    
				<table border="0" cellspacing="0" cellpadding="0" align="left">
                  <tr>
                    <td>Vendor</td>
                    <td>:</td>
                    <td>{include file="dropdown.tpl" name="vendor" id="vendor" class="textarea_text" field="vendor_name"  var=$vendor }</td>
                  </tr>
                </table>
			    </td>
			   </tr>
			   <tr><td>
				<div id="tabbody2" >
				<table width="70%" id="tab2">
				<tr>
				<!--<td  class="head">Add Pricing </td>-->
                  <td  align="center" class="head" >Material</td>
                  <td  align="center" class="head"  >Strength/Size</td>
				  <td class="head" >Shape</td>
				  <td class="head" >Color</td>
				  <td class="head" >Coating</td>
				  <td class="head" >Flavor</td>
				  <td class="head" >Odor</td>
				  <td class="head" >From when received</td>
                  <td  class="head" >Formula No</td>
                  <td  class="head" ><div align="center">Material  Image </div></td>
				  <td  class="head" >Action</td>
                </tr>
                <tr onclick="checkRow();" >
				<!--<td align="center"><input type="radio" name="rdButton" id="rdButton1" value="1" onclick="javascript: second_row(this.value);" />
					  </td>-->
                  <td align="center" >
				  
					{include file="dropdown.tpl" name="material1" id="material1" class="textarea_text" field="material_name"  var=$material  extra="onChange='second_row(this.value);'"}</td>
                  <td  align="center" class="">
					<input name="strength1" type="text" id="strength1" value=""/>			  </td>
				  
				  <td >
				  {include file="dropdown.tpl" name="shape1" id="shape1" class="textarea_text" field="shape_name"  var=$shape }
				  </td>
				   <td >
				  {include file="dropdown.tpl" name="color1" id="color1" class="textarea_text" field="color_name"  var=$color }
				  </td>
				   <td >
				  {include file="dropdown.tpl" name="coating1" id="coating1" class="textarea_text" field="coating_name"  var=$coating }
				  </td>
				   <td >
				  {include file="dropdown.tpl" name="flavor1" id="flavor1" class="textarea_text" field="flavor_name"  var=$flavor }
				  </td>
				   <td >
				  {include file="dropdown.tpl" name="odor1" id="odor1" class="textarea_text" field="odor_name"  var=$odor }
				  </td>
				   <td >
				  {include file="dropdown.tpl" name="formwhen1" id="formwhen1" class="textarea_text" field="from_name"  var=$formwhen }
				  </td> 
				   
                  <td ><input name="fNo1" type="text" id="fNo1" value=""/></td>
                 <td  ><input name="boxlabel1" type="file" id="boxlabel1" value=""  /></td>
				  <td  ><input type="button" value="Remove"  id="delete1" style="width:77px;" onClick="deleteRow(1,0)"></td>
                </tr>
                
              </table>
			  </div>
			    </td></tr> 
			
				<tr><td>
				  <div id="tabbody3" style="display:none;">
				   <table>
				  <tr>
				  <td align="left" class="home_links">
				      Vendor Material Pricing Information				  </td>
				  </tr>
				  </table>
				<table id="tab3" align="left">
				<tr>
			      <td  align="center" class="head">Min Quatity</td>
                  <td  align="center" class="head" >Max Quatity</td>
                  <td align="center" class="head">Lead Time</td>
				  <td align="center" class="head">Lead Time Basis</td>
                  <td  align="center" class="head">Cost Basis</td>
				   <td  align="center" class="head">Cost</td>
				  <td  align="center" class="head">Action</td>
                </tr>
                <tr onclick="checkRow();" >
                  <td align="center"><input name="minQty1" type="text" id="minQty1" value=""  onkeyup="insertRow(1)"></td>
                  <td align="center"><input name="maxQty1" type="text" id="maxQty1" value=""   /></td>
                  <td align="center"  ><input name="lTime1" type="text" id="lTime1" value=""  /></td>
				  
				  <td align="center" >
				  {include file="dropdown.tpl" name="lTimeBasis1" id="lTimeBasis1" class="textarea_text" field="name"  var=$leadtime }
				  </td>
                 
                 <td align="center"  >{include file="dropdown.tpl" name="costBasis" id="costBasis" class="textarea_text" field="name"  var=$costbasis }
				 </td>
				 
				 <td align="center"  ><input name="cost1" type="text" id="cost1" value=""  /></td>
				  <td align="center"  ><input type="button" value="Remove"  id="delete1" style="width:77px;" onClick="deleteRow(1,1)"></td>
                </tr>
                
              </table>
			  </div>
			     </td></tr><tr><td>
			       <div id="tabbody4" style="display:none;">
				   <table>
				  <tr>
				  <td align="left" class="home_links">
				      Back Label PDF				  </td>
				  </tr>
				  </table>
				<table id="tab4" align="left">
				<tr>
			      <td  align="center" class="head">Back Label</td>
				   <td  align="center" class="head">Action</td>
                 </tr>
                <tr onclick="checkRow();" >
				 <td align="center"  ><input name="pdf1" type="file" id="pdf1" onblur="insertRow(2);">(Upload Only PDF)					</td>
				  <td align="center"  ><input type="button" value="Remove"  id="delete1" style="width:77px;" onClick="deleteRow(1,2)"></td>
                </tr>
                
              </table>
			  </div>
			      </td></tr></table></div>	
			
			 <div id="edit_div" style="display:none;">
                <table>
			  
			   <tr>
			    <td>
				<div id="value_edit">
				
				</div>
				<div id="value_edit_pricing">
				
				</div>
				
				</td>
				</tr>
			  
			
			</table>			 
			 
			 
			 
			 </div>
			  
              </td>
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
</fieldset>
 </form>
