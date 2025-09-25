{capture name=purchase}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/insertRow_js.tpl"}
{include file="material/material_supplier_js.tpl"}
{literal}
<script language="javascript">
/*function show_ingredient_test(str)
{
	if(str=="Y")
	{
		document.getElementById("table_for_ingredient").style.display="inline";
		document.getElementById("table_for_test").style.display="inline";

	}
	if(str=="N")
	{
		document.getElementById("table_for_ingredient").style.display="none";
		document.getElementById("table_for_test").style.display="none";

	}

}*/
</script>
{/literal}
<table width="100%">
{if $smarty.get.mat_v_id}
 <tr>
<td><table border="0" cellspacing="5" cellpadding="0" class="msgBGNew posLeft">
	<tr>
	   <td>
             <input type="button" name="new" value="NEW" onClick="javascript: location.href='new_material_supplier.php?vendor_id={if $smarty.get.ven_id}{$smarty.get.ven_id}{else}{$smarty.get.vendor_id}{/if}';" />
             {if $smarty.request.mat_v_id}
             <input type="button" name="delButton" value="DELETE" onclick="javascript: delete_record();">
             {/if}
             
          </td>
	</tr>
       </table></td>
</tr>
{/if}
<tr>
<td align="center" valign="top" colspan="3">
<br />
<table width="98%" border="0" cellspacing="0" cellpadding="0" class="bodLogin">
  <tr>
    <td align="left" valign="middle" height="35">
      <span class="leftheadSub" style="float:left; padding-left:2px;">Material Supplier Info</span> <span class="leftheadSub" style="float:right; padding-right:20px;"><a target="_blank" href="{$smarty.server.REQUEST_URI}&screen=print">Print</a></span>
    </td>
  </tr>
  <tr>
    <td align="left" valign="top" colspan="2">
	<form action="" method="post" name="frmVMgeneral" id="frmVMgeneral" enctype="multipart/form-data">
	<input type="hidden" name="mode" id="mode" value="" />
	<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
	<input type="hidden" name="mat_v_id" id="mat_v_id" value="{$smarty.request.mat_v_id}" />
	<input type="hidden" name="ven_id" id="ven_id" value="{$smarty.request.ven_id}" />
	<input type="hidden" name="radActive" id="radActive" value="">
	<input type="hidden" name="is_saved" id="is_saved" value="0">
	     <table align="left" cellpadding="2" cellspacing="2" border="0" width="99%" align="center">
	    
	     <tr>
			<td colspan="3" class="verderHead">
			{if $smarty.request.mat_v_id}
			   Vendor Material Information of vendor <span class="blue">"<a href="../vendor/vendor_page.php?id={$smarty.request.ven_id}" target="_blank" title="Go to vendor details page">{$vendor_name}</a>"</span> and material <span class="blue">"<a href="detail_material.php?mat_id={$smarty.request.mat_id}" target="_blank" title="Go to material details page">{$material_name}</a>"</span>		
			{/if}			
			  </td>
		</tr>
		
		{if $smarty.request.mat_v_id}
		 <input type="hidden" name="vendor_mat" id="vendor_mat" value="{$material.vmmid}">
		{else}
		<tr>
		  <td align="left" width="190">Vendor</td>
		  <td>{include file="dropdown.tpl" name="vendor_mat1" id="vendor_mat1" class="textarea_text" field="vendor_name"  var=$vendor index=$smarty.request.vendor_id extra="disabled" }
		      <input type="hidden" name="vendor_mat" id="vendor_mat" value="{if $smarty.request.ven_id}{$smarty.request.ven_id}{else}{$smarty.request.vendor_id}{/if}">
		  </td>
		</tr>
		<tr>
		  <td  align="left" width="190" class="headerbar_links" >Material</td>
		  <td  align="left" >
			{include file="dropdown.tpl" name="material1" id="material1" class="textarea_text" field="material_name"  var=$material  extra="onChange='chk_same_record();material_info();get_vendore_related_material();'"}
		  </td>
		</tr>
		<tr id="vendor_copy_from">
		  <td  align="left" width="190" class="headerbar_links" >Copy ingridents and tests from</td>
		  <td  align="left" >
			<select name="material_copy_vendore" id="material_copy_vendore">
			   <option value="none">No Vendor</value>
			</select>
		  </td>
		</tr>
		 
		{/if}
		<tr>
		  <td  align="left" width="" class="headerbar_links" ></td>
		  <td  align="left" ><input type="radio" name="qc_mat" value="Y" {if $material.qc_material_or_not eq "Y"}checked="checked"{/if} />QC material<input type="radio" name="qc_mat" value="N" {if $material.qc_material_or_not eq "N"}checked{/if} />Non QC material</td>
		</tr>
		<tr>
		  <td  align="left" class="headerbar_links"  >Strength/Size</td>
		  <td  align="left" class="">
			<input name="strength1" type="text" id="strength1" value="{$material.strength_size}" readonly="" />&nbsp;{include file="dropdown.tpl" name="strength_unit1" id="strength_unit1" class="textarea_text" field="name" index=$material.material_unit_id  var=$costbasis extra="onChange='keep_same(this.value);' disabled" }			  
			<input name="strength_unit" type="hidden" id="strength_unit" value="{$material.material_unit_id}" readonly="" />
		  </td>
		</tr>
		<tr>
		   <td  align="left" class="headerbar_links"  >Description</td>
		   <td  align="left" class="" id="sdescription_td">
			<textarea name="sdescription1" id="sdescription1" readonly="">{$material.descr}</textarea></td>
		</tr>
		<tr>
		   <td class="headerbar_links" align="left" >Material Supplied As</td>
		   <td align="left" >
			{include file="dropdown.tpl" name="formwhen1" id="formwhen1" class="textarea_text" field="from_name"  var=$formwhen index=$material.fwmid }
	  	  </td> 

		</tr>
		<tr>
		   <td  align="left" class="headerbar_links" width="190">Vendor Designation</td>
		   <td  align="left" class="" id="sdescription_td">
			<textarea name="describe_supplier" id="describe_supplier" >{$material.supplier_description1}</textarea>
					
		   </td>
		</tr>
		<!-- <tr>
		  <td  align="left" class="headerbar_links"  >Supplier Item No.</td>
		  <td  align="left" class="">
			<input name="itemNo1" type="text" id="itemNo1" value="{$material.item_no}"/></td>
		 </tr>-->
		  <tr>
			  <td  class="headerbar_links" align="left" >Supplier Formula No</td>
			  <td align="left" ><input name="fNo1" type="text" id="fNo1" value="{$material.formula_no}"/></td>
		  </tr>
		 <tr>
		  <td  align="left" class="headerbar_links"  >Manufacturer</td>
		  <td  align="left" class="" valign="baseline">
			 <input type="radio" name="is_same_vendor" id="is_same_vendor1" onclick="javascript: show_text_box();" value="1" {if $material.same_as_vendor_name eq "1"}checked="checked"{/if}>Same As Vendor&nbsp;
			 
			 <input type="radio" name="is_same_vendor" id="is_same_vendor2" {if $material.same_as_vendor_name eq "0"}checked="checked"{/if} value="0" onclick="javascript: show_text_box();">Others:
			
			   <div id="show_text_box" {if $material.same_as_vendor_name eq "1"}Style="display: none;"{/if}>
					 <input type="text" name="manufacturer" id="manufacturer" value="{$material.manufacturer_id}">
					 <img src="{$smarty.config.image_path}/browser.png" align="middle" border="0" onClick="javascript: vendor_popup();" title="Browse For Vendor"  />
					 </div>
			</td>
		 </tr>
		 <tr>
		  <td  align="left" class="headerbar_links"  >Manufacturer Item Number</td>
		  <td  align="left" class="">
			<input type="radio" name="is_same_vendor_item" id="is_same_vendor_item1" onclick="javascript: show_text_box2();" value="1" {if $material.same_as_vendor_item eq "1"}checked="checked"{/if}>Same As Vendor&nbsp;
					 
					 <input type="radio" name="is_same_vendor_item" id="is_same_vendor_item2" {if $material.same_as_vendor_item eq "0"}checked="checked"{/if} value="0" onclick="javascript: show_text_box2();">Others:<div id="show_text_box2" {if $material.same_as_vendor_item eq "1"}Style="display: none;"{/if}><input type="text" name="manufacturer_item" id="manufacturer_item" value="{$material.manufacturer_item}">
					 </div>
			 
			</td>
		 </tr>
		 {* we have chaged this to one upload*}
		{if $material.file_type eq 'I' && $material.image_or_pdf_file ne '' && $material.image_or_pdf_file ne '0'}
		<tr>
			<td align="left"></td>
			<td align="left">
				{if $material.image_or_pdf_file}
					<img src="../uploads/images/material/{$material.image_or_pdf_file}" height="100" width="100" /><a href="#" onClick="javascript: delete_image();" title="Delete this Image.">X</a>
				{/if}
			 </td>
		</tr>
		{/if}
		<tr>
		        <td  class="headerbar_links" align="left" >Upload PDF OR Image</td>
			<td align="left"><input name="image_or_pdf_file" type="file" id="image_or_pdf_file" value=""  />
				{if $material.file_type eq 'P' && $material.image_or_pdf_file ne '' && $material.image_or_pdf_file ne '0'}
					{if $material.image_or_pdf_file}
						<span style="margin-left:5px"><a href="../uploads/files/vendor_material_pdf/{$material.image_or_pdf_file}">Download</a></span>
					{/if}
				{/if}
			</td>
		</tr>
		{* we have chaged this to one upload*}
		
		<TR>
	    <TD COLSPAN="3" align="left" valign="top">
        <span class="leftheadSub" style="float:left; padding-left:0;"><br />Material Cost Basis and Units Information<br /></span>
        <div style="clear:both; width:100%;"></div>
			  	 <table width="40%" cellpadding="0" cellspacing="0" border="0" style="padding-bottom:30px;">
			  	   <tr><td align="left" valign="top">Cost Basis</td>
			  	       <td><input type="text" name="matCostBasis" id="matCostBasis" size="5" value="{$material.fix_costBasis}"></td><td></td>
			  	       <td  align="left" valign="top"> Unit</td>
			  	       <td id="material_unit">
			  	       <select name='fix_unit' id='fix_unit'>
						
						{foreach from=$material_costBasis_unit item=select_costBasis_unit}
							{if $select_costBasis_unit.mmid == $material.mmid}
							
								<option value='{$select_costBasis_unit.cmid}' {if $material.fix_costBasis_unit eq $select_costBasis_unit.cmid}selected {/if}>{$select_costBasis_unit.name}</option>
							
							{/if}
						{/foreach}
						</select>
			  	       </td>
			  	   </tr>
			  	   
			  	 
			  	 </table>
  
	      </TD></TR> 
	      
	      
	    <TR>
	    <TD COLSPAN="2" align="left" valign="top">
        <span class="leftheadSub" style="float:left; padding-left:0;"><br />Material Consumption Information<br /></span>
        <div style="clear:both; width:100%;"></div>
			  	{foreach from=$consumption_detail item=conp1}
                 {/foreach}
			  	 <table width="55%" cellpadding="0" cellspacing="0" border="0" style="padding-bottom:30px;">
			  	   <tr><td align="left" valign="top">Consumption Rate</td>
			  	       <td><input type="text" name="txtConsumption" id="txtConsumption" value="{$conp1.consumption_rate}" size="10"></td><td>{include file="dropdown_unit.tpl" name="consumption_unit" id="consumption_unit" class="textarea_text" field="name"  var=$costbasis index=$conp1.consumption_unit }</td>
			  	       <td align="left" valign="top"> Time</td>
			  	       <td align="left" valign="top"><input type="text" name="txtConsumption_time" id="txtConsumption__time" value="{$conp1.lead_time}" size="5">{include file="dropdown.tpl" name="leadConp" id="leadConp" class="textarea_text" field="name"  var=$leadtime index=$conp1.lead_time_basis}
			  	       </td>
			  	   </tr>
			  	   <tr><td align="left" valign="top">Minimum Inventory Quantity</td>
			  	       <td align="left" valign="top"><input type="text" name="txtMininv" id="txtMininv" value="{$conp1.min_inv_qty}" size="10"></td>
			  	       <td colspan="3"  align="left" valign="top">{include file="dropdown_unit.tpl" name="mininv_unit" id="mininv_unit" class="textarea_text" field="name"  var=$costbasis index=$conp1.mininv_unit}</td>
			  	   </tr>
			  	   <tr>
      		<td>{if $smarty.request.mat_v_id}
      		<input type="button" name="save" value="Save General Info" onClick="javascript: return SubmitEditForm();" />
      		{else}
      		<input type="button" name="save" value="Save General Info" onClick="javascript: return SubmitTheForm();"/>
      		{/if} 
      		</td>
    		 
	
    		</tr>
			  	 </table>
    </td>
  </tr>
</table>
</td>
</tr>
	      
	      
	     
	       </table>  
	       
	</form>
</td></tr>

{if $smarty.request.mat_v_id}
<tr><td align="left" valign="top">




<tr><td style="padding:0 1%;" align="left">
<!--/**************   vendor pricing information  **///-->
<fieldset>
<span class="leftheadSub" style="padding-left:1px;">Vendor Material Pricing Information<br /><br /></span>
<div style="clear:both;"></div>
<form name="frmPricing" action="" method="post"	 onsubmit="javascript: get_prev_max_val();" >				
<input type="hidden"  name="mode" id="mode" value="vfsdgfsdg" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
<input type="hidden" name="mat_v_id" value="{$mat_v_id}">
<input type="hidden" name="ven_id" id="ven_id" value="{$smarty.request.ven_id}" />
<input type="hidden" name="add_row" id="add_row" value="" />
<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td>
<table align="left" width="100%" id="tab10" style="width:100%;">
			<tr>
				  <td  align="center" class="head">Min Quantity</td>
				  <td  align="center" class="head"></td>
				  <td  align="center" class="head" >Max Quantity</td>
				  <td  align="center" class="head"></td>
				  <td align="center" class="head">Lead Time</td>
				  <td align="center" class="head">Lead Time Basis</td>
				  <td  align="center" class="head">Cost Basis</td>
				  <td  align="center" class="head">Unit</td>
				  <td></td>
				   <td  align="center" class="head">Cost</td>
				  <td  align="center" class="head">From(mm-dd-yyyy)</td>
				  <td  align="center" class="head">To(mm-dd-yyyy)</td>
				
			</tr>
{assign var="i" value=0}
{foreach from=$all_id_pricing item=result_pricing name="pricing"}
{assign var=prev_row_count value=$smarty.foreach.pricing.index}
			<tr>
				  <td align="center"><input name="minQty_edit{$smarty.foreach.pricing.index}" type="text" id="minQty_edit{$smarty.foreach.pricing.index}" value="{$result_pricing.vmmq}" AUTOCOMPLETE=OFF onkeyup="javascript: chk_validation('minQty_edit{$smarty.foreach.pricing.index}',0,1);" size="13"></td>
				   <td><input type="hidden" name="min_unit_edit{$smarty.foreach.pricing.index}" id="min_unit_edit{$smarty.foreach.pricing.index}" size="6" value="{$info_arr.fix_costBasis_unit}" readonly="" class="textbox_class_white_background" /></td>
				  <td align="center"><input name="maxQty_edit{$smarty.foreach.pricing.index}" type="text" id="maxQty_edit{$smarty.foreach.pricing.index}" value="{$result_pricing.vmm}" AUTOCOMPLETE=OFF onkeyup="javascript: chk_validation('maxQty_edit{$smarty.foreach.pricing.index}','minQty_edit{$smarty.foreach.pricing.index}',2);" size="13"  /></td>
				  <td><input type="hidden" name="max_unit_edit{$smarty.foreach.pricing.index}" readonly="" id="max_unit_edit{$smarty.foreach.pricing.index}" size="6" value="{$info_arr.fix_costBasis_unit}" class="textbox_class_white_background" /></td>
				  <td align="center"><input name="lTime_edit{$smarty.foreach.pricing.index}" type="text" id="lTime_edit{$smarty.foreach.pricing.index}" value="{$result_pricing.vml}" AUTOCOMPLETE=OFF onkeyup="javascript: chk_validation('lTime_edit{$smarty.foreach.pricing.index}','minQty_edit{$smarty.foreach.pricing.index},maxQty_edit{$smarty.foreach.pricing.index}',3);" size="10"  /></td>
				  <td align="center">
				  {include file="dropdown.tpl" name="lTimeBasis_edit`$smarty.foreach.pricing.index`" id="lTimeBasis_edit`$smarty.foreach.pricing.index`" class="textarea_text" field="name"  var=$leadtime index=$result_pricing.lemid }
				  </td>
				  <td><input type="text" name="unit_amount_edit{$smarty.foreach.pricing.index}" id="unit_amount_edit{$smarty.foreach.pricing.index}" size="10" value="{$info_arr.fix_costBasis}" readonly /></td>
				   <td align="center">
				  {include file="dropdown.tpl" name="costBasis_edit111`$smarty.foreach.pricing.index`" id="costBasis_edit111`$smarty.foreach.pricing.index`" class="textarea_text" field="name"  var=$cost_basis index=$info_arr.fix_costBasis_unit extra="onchange='show_unit_in_td(this.value,10,`$smarty.foreach.pricing.index`);' disabled" }
				 
				  </td>
				  <td><input type="hidden" name="costBasis_edit{$smarty.foreach.pricing.index}" id="costBasis_edit{$smarty.foreach.pricing.index}" value="{$info_arr.fix_costBasis_unit}"></td>
				  <td align="center">
				 
					$<input name="cost_edit{$smarty.foreach.pricing.index}" type="text" size="10" id="cost_edit{$smarty.foreach.pricing.index}" value="{$result_pricing.vmcost}"  />						 
				  </td>
				  <td align="center">
				 
					
					<input name="cost_from_edit{$smarty.foreach.pricing.index}" size="15" type="text" id="cost_from_edit{$smarty.foreach.pricing.index}" value="{include file='date.tpl' date=$result_pricing.vpmf}" onblur="ValidateForm_date('cost_from_edit{$smarty.foreach.pricing.index}');" />
					<a href="#" onClick="showCalendar('cost_from_edit{$smarty.foreach.pricing.index}','button1')" onmouseover="showCalendar('cost_from_edit{$smarty.foreach.pricing.index}','button{$smarty.foreach.pricing.index}')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button{$smarty.foreach.pricing.index}" alt="Click Here to Pick up the date" /></a>				 
				  </td>
				   <td align="center">
				 
					<input name="cost_to_edit{$smarty.foreach.pricing.index}"  size="15" type="text" id="cost_to_edit{$smarty.foreach.pricing.index}" value="{include file='date.tpl' date=$result_pricing.vpmt}" onblur="ValidateForm_date('cost_to_edit{$smarty.foreach.pricing.index}');" />
					
					<a href="#" onClick="showCalendar('cost_to_edit{$smarty.foreach.pricing.index}','button0')" onmouseover="showCalendar('cost_to_edit{$smarty.foreach.pricing.index}','button{$smarty.foreach.pricing.index}1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button{$smarty.foreach.pricing.index}1" alt="Click Here to Pick up the date" /></a>			 
				  </td>
		   </tr>
{/foreach}

</table>
<input type="hidden" name="prev_row_value" id="prev_row_value" value="{$prev_row_count}" />
</td></tr><tr><td>
<div id="addrow" align="right">
<a href="#" onClick="sow_add_div();">Add More Pricing</a>
</div>
<div id="tabbody3" style="display:none;" align="left">
<table id="tab3" cellspacing="" width="100%">
				<tr>
					<td  align="center" class="head">Min Quantity</td>
					<td  align="center" class="head" ></td>
					<td  align="center" class="head" >Max Quantity</td>
					<td  align="center" class="head" ></td>
					<td align="center" class="head">Lead Time</td>
					<td align="center" class="head">Lead Time Basis</td>
					<td  align="center" class="head">Cost Basis</td>
					<td  align="center" class="head">Unit</td>
					<td></td>
					<td  align="center" class="head">Cost($)</td>
					<td  align="center" class="head">From(mm-dd-yyyy)</td>
					<td  align="center" class="head">To(mm-dd-yyyy)</td>
					<td  align="center" class="head" colspan="2">Action</td>
                </tr>
                <tr onclick="checkRow();">
					  <td align="center"><input name="minQty1" type="text" id="minQty1" value="" size="13"></td>
					  <td align="center"><input name="min_unit1" type="hidden" id="min_unit1" readonly="" value="{$info_arr.fix_costBasis_unit}" size="6" class="textbox_class_white_background"></td>
					  <td align="center"><input name="maxQty1" type="text" id="maxQty1" value="" onkeyup="javascript: get_prev_max_val();" size="13" /></td>
					  <td align="center"><input name="max_unit1" type="hidden" id="max_unit1" value="{$info_arr.fix_costBasis_unit}" readonly="" size="6" class="textbox_class_white_background"></td>
					  <td align="center"><input name="lTime1" type="text" id="lTime1" value="" size="10" /></td>
					  
					  <td align="left">
					  {include file="dropdown.tpl" name="lTimeBasis1" id="lTimeBasis1" class="textarea_text" field="name"  var=$leadtime }
					  </td>
					  <td><input type="text" name="unit_amount1" id="unit_amount1" size="10" value="{$info_arr.fix_costBasis}" readonly /></td>
					 <td align="center">{include file="dropdown.tpl" name="costBasis111" id="costBasis111" index=$info_arr.fix_costBasis_unit class="textarea_text" field="name"  var=$cost_basis extra="onchange='show_unit_in_td(this.value,3,1);' disabled" }
					 </td>
					 

				  <td><input type="hidden" name="costBasis1" id="costBasis1" value="{$info_arr.fix_costBasis_unit}"></td>
					 <td align="center"  ><input name="cost1" type="text" id="cost1" value="" size="10"  /></td>
					 <td align="center"  ><input name="from1" type="text" id="from1" value="" size="10" onblur="ValidateForm_date('from1');" /><a href="#" onClick="showCalendar('from1','img_from1')" onmouseover="showCalendar('from1','img_from1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_from1" alt="Click Here to Pick up the date" /></a></td>
					 <td align="center"  ><input name="to1" type="text" id="to1" value="" size="10" onblur="ValidateForm_date('to1');"  /><a href="#" onClick="showCalendar('to1','img_to1')" onmouseover="showCalendar('to1','img_to1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a></td>
					 
					  <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow_price(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_pice_image(1,1)" title="Delete This Row" /></td>
                </tr>
                
              </table>
       
       </div>
        <table width="100%">
        <tr>
<td  align="left" style="padding-top:10px"><input name="btnPriceedit" type="button" value="Save Pricing Info" onClick="javascript: return submitForm();">
</tr>
        </table>
        </td></tr>
        </table>
        
        </form></fieldset>
        <!--/***************   end of pricing section  ***********/-->
        </td></tr>
        
        
        


</td></tr>
<tr><td>
</td></tr>



<tr><td align="left" style="padding:0 1%;" id="table_for_ingredient">
{if $material.qc_material_or_not eq "Y"}
<!-- ****************** INGREDIENT SECTION   ---------------->

<fieldset>
<span class="leftheadSub" style="padding-left:1px;">Material Ingredient details<br /><br /></span>
<div style="clear:both;"></div>
<form name="frmIngredient" action="" method="post" >				
<input type="hidden"  name="mode" id="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
<input type="hidden" name="mat_v_id" value="{$mat_v_id}">
<input type="hidden" name="add_row" id="add_row" value="" />
<input type="hidden" name="ven_id" id="ven_id" value="{$smarty.request.ven_id}" />
		     <table width="100%" border="0" cellpadding="o" cellspacing="0"  id="tab4">
               <tr  class="head">
			    	
					<td  align="left"><strong>Amount  </strong>&nbsp;per <input type="text" name="txtActive1" size="4" value="{$material.ing_per_txt1}">&nbsp;<input type="text" name="txtActive2" size="6" value="{$material.ing_per_txt2}">&nbsp;</td>
                 	<td align="left"><strong> Strength </strong></td>
                 	<td ><strong> Assay Specs </strong></td>
                 	<td ><strong> Reference</strong></td>
					<td  align="left"><strong>Type</strong></td>
					<td  align="left" colspan="2"><strong>Action</strong></td>
					
               </tr>
			   {assign var="count" value=1}
			           {if $material_ingredients}
				   {foreach from=$material_ingredients item=k}
				  
					<tr>
						
						 <td align="left">{include file="dropdown.tpl" var=$indredient  field="item" name="ingradient_id$count" index=$k.ingredient_id extra=""}</td>
						 <td align="left"><input type="text" size="35" name="ingredient_strength{$count}" id="ingredient_strength{$count}" value="{$k.strength}" AUTOCOMPLETE=OFF /></td>
						 <td><input type="text" size="35" name="assay_specs{$count}" id="assay_specs{$count}" value="{$k.spec}"  ></td>
					    <td><input type="text" size="35" name="assay_reference{$count}" id="assay_reference{$count}" value="{$k.reference}"  ></td>
						 <td align="left">
						 
						 
						 <select name="ingredient_state{$count}" id="ingredient_state{$count}" onchange="javascript: get_assay_info({$count});">
							  
								<option value="INACTIVE" {if $k.state eq "INACTIVE"}selected{/if}>INACTIVE</option>
								<option value="ACTIVE" {if $k.state eq "ACTIVE"}selected{/if}>ACTIVE</option>
								<option value="DIETARY" {if $k.state eq "DIETARY"}selected{/if}>DIETARY</option>
						 </select>
						
						 </td>
						
						 <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
					</tr>
					
					{assign var="count" value=$count+1}
				 
				   {/foreach}
			        {/if}
				<input type="hidden" name="count_ingredient" id="count_ingredient" value="{$count}" />
				<tr onclick="checkRow(this.rowIndex);">
					
					 <td align="left">{include file="dropdown.tpl" var=$indredient  field="item" name="ingradient_id$count" extra="onchange='check_same_val($count);'"}</td>
					 <td align="left"><input type="text" size="35" name="ingredient_strength{$count}"   id="ingredient_strength{$count}" value="" AUTOCOMPLETE=OFF /></td>
					  <td><input type="text" size="35" name="assay_specs{$count}" id="assay_specs{$count}" value="{$ingredient.spec}" ></td>
					    <td><input type="text" size="35" name="assay_reference{$count}" id="assay_reference{$count}" value="{$ingredient.reference}" ></td>
					 <td align="left">
		
					 <select name="ingredient_state{$count}" id="ingredient_state{$count}" onchange="javascript: get_assay_info({$count});">
					        <option value="0">--Select--</option>
					 		<option value="INACTIVE">INACTIVE</option>
							<option value="ACTIVE">ACTIVE</option>
							<option value="DIETARY">DIETARY</option>
					 </select>
					
					 </td>
					  <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
					
				</tr>
			
             </table>
             <table width="100%">
             <tr>
             <td align="left"><input name="btnIngedit" type="button" value="Save Ingredient Info" onClick="javascript: return submitIngForm();"></td>
             </tr>
      </table>
             </form>
</fieldset>
{/if}
<!--  ***********  ENDS OF INDG SECTION   ------>

</td></tr>

<tr><td align="left" valign="top" style="padding:4px 1%;" id="table_for_test">
{if $material.qc_material_or_not eq "Y"}
<fieldset>
<span class="leftheadSub" style="padding-left:1px;">Material Test details<br /><br /></span>
<div style="clear:both;"></div>
<form action="" method="post" name="frmTest" id="frmTest" enctype="multipart/form-data">
<input type="hidden"  name="mode" id="mode" value="addTest" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
<input type="hidden" name="mat_v_id" value="{$mat_v_id}">
<input type="hidden" name="ven_id" id="ven_id" value="{$smarty.request.ven_id}" />
<input type="hidden" name="radActive" id="radActive" value="">
 <table width="100%" border="0" cellpadding="o" cellspacing="0"  id="tab5">
   <tr class="head">
	<td  align="left"><strong>Test Category  </strong></td>
	<td  align="left"><strong>Material's Test  </strong></td>
 	<td align="left"><strong> Specification </strong></td>
	<td  align="left"><strong>Reference</strong></td>
	<td align="left"><strong>Order</strong></td>
	<td  align="left" colspan="2"><strong>Action</strong></td>
					
					
               </tr>
			   {assign var="count" value=1}
			    {if $test}
				   {foreach from=$test item=p}
					<tr>
						<td align="left">{include file="dropdown.tpl" var=$test_type index=$p.test_category_id  field="name" name="testCategory$count"  extra="onchange='getExtension(this.value,$count);'"}</td>
						 <td align="left">
						 <select name="test_name{$count}" id="test_name{$count}" onchange="javascript:get_spec_val(this.value,'{$count}');" style="width:270px">
						 
						{foreach from=$test_name item=x}
						
						  {if $p.test_category_id eq $x.ttmid && $x.tmid gt 0}
						  <option value="{$x.tmid}" {if $p.test_id eq $x.tmid}selected{/if}>{$x.ttmname}</option>
						  {/if}
						 
						{/foreach}
						 </select> 
						 </td>
						 <td align="left"><textarea id="spec{$count}" name="spec{$count}" rows="{math equation="x/y" x=$p.spec|count_characters y=30 format="%.0f"}" cols="30">{$p.spec}</textarea></td>
						 <td align="left"><input type="text" id="reference{$count}" name="reference{$count}" value="{$p.reference}"> </td>

						 <td><input type="text" name="order_no{$count}" id="order_no{$count}" value="{$p.order_no}" maxlength="10" size="10"></td>	

						 <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(3);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},3)" title="Delete This Row" /></td>
					</tr>
					
					{assign var="count" value=$count+1}
				   
				   {/foreach}
			   {/if}
					<tr onclick="checkRow(this.rowIndex);">
						<td align="left">{include file="dropdown.tpl" var=$test_type  field="name" name="testCategory$count"  extra="onchange='getExtension(this.value,$count);'"}</td>
						 <td align="left">
						 
						 {include file="dropdown.tpl" var=$test_name  field="test_name" name="test_name$count" extra="onchange='javascript:get_spec_val(this.value,$count);' style='width:270px'"  }
						 
						 </td>
						 <td align="left"><textarea id="spec{$count}" name="spec{$count}"  rows="4" cols="30"></textarea></td>
						 <td align="left">
						 <input type="text" id="reference{$count}" name="reference{$count}" value="">
						 </td>
						 <td><input type="text" name="order_no{$count}" id="order_no{$count}" value="" maxlength="10" size="10"></td>
						  <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(3);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},3)" title="Delete This Row" /></td>
						
					</tr>
					
			
             </table>
             <input type="hidden" name="test_count" value="{$count}">
             <table width="100%">
             <tr>
             <td align="left"><input name="btnTest" type="button" value="Save Test" onClick="javascript: return submitTestForm();"></td>
             </tr>
             </table>
</form>
</fieldset>
{/if}
</td>
</tr>
{/if}
</table>
