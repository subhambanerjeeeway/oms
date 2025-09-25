{capture name=purchase}
{include file="js/calendar_js.tpl"}
{include file="js/insertRow_js.tpl"}

<script type="text/javascript">
var tableid=new Array();
	tableid[1]="tab3";
	tableid[2]="tab4";
	
	var cols=new Array();
	cols[1]=new Array();
	cols[1][0]='ingradient_id';
	cols[1][1]='ingredient_strength';
	cols[1][2]='assay_specs';
	cols[1][3]='assay_reference';
	cols[1][4]='ingredient_state';
	cols[1][5]='insert';
	cols[1][6]='delete_second';
	
	cols[2]=new Array();
	cols[2][0]='testCategory';
	cols[2][1]='test_name';
	cols[2][2]='spec';
	cols[2][3]='reference';
	cols[2][3]='reference';
	cols[2][4]='insert';
	cols[2][5]='delete_second';
	
						
 	var type=new Array();
	type[1]=new Array();
	type[1][0]='dropdown';
	type[1][1]='text';
	type[1][2]='text';
	type[1][3]='text';
	type[1][4]='dropdown';
	type[1][5]='image_action_insert';
	type[1][6]='image_action_delete';
	
	type[2]=new Array();
	type[2][0]='dropdown';
	type[2][1]='dropdown';
	type[2][2]='text';
	type[2][3]='text';
	type[2][4]='image_action_insert';
	type[2][5]='image_action_delete';
	
	var extra=new Array();
	
	extra[1]=new Array();
	extra[1][0]="onchange='insertRow(1)'";
	
	
	extra[2]=new Array();
	extra[2][0]="onchange='getExtension();'";
	
	
	
	 function checkVar(i,c1,tableindex)
	{ldelim}
	
	 if(tableindex==1){ldelim}
		switch(i)
		{ldelim}
		      case 0:
			  
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="item"  var=$ingredient extra='onchange="check_same_val(obj.rows.length-1);"'  return="yes"}
				break;
			case 4:
				c1.innerHTML={include file="dropdown_state.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" extra='onchange="get_assay_info(obj.rows.length-1);"' field="name"  var=$states  return="yes"}	
				
				break;
		{rdelim}	
		{rdelim}	
		
       if(tableindex==2){ldelim}
		switch(i)
		{ldelim}
		      case 0:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$test_type extra="onChange=\"insertRow('+tableindex+');getExtension(this.value);\""  return="yes"}
				break;
		    case 1:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="test_name"  var=$test_name return="yes"}
				break;
		{rdelim}	
		{rdelim}	
		
	{rdelim}
function SubmitTheForm()
	{ldelim}

	    var count=1;
	    if(document.getElementById("imgMaterial").value)
	    {ldelim}
	       var ext=document.getElementById("imgMaterial").value;
	       var mySplitResult = ext.split(".");
	       var length_val=Number(mySplitResult.length)-1;
	       
	       if(mySplitResult[length_val]=="jpeg" || mySplitResult[length_val]=="gif" || mySplitResult[length_val]=="png" || mySplitResult[length_val]=="jpg")
	       {ldelim}
	          count=1;
	       {rdelim}else{ldelim}
	          alert("You can upload only jpeg,gif or jpg image only.");
	          count=0;
	          return false;
	       {rdelim}
	    {rdelim}
	   
	    if(count == 1)
	    {ldelim}
			if(document.getElementById("material_edit").value==0)
			{ldelim}
				alert("Please select a material.");
				document.getElementById("material_edit").focus();
				return false;
			{rdelim}else{ldelim}
				document.editMaterial.mode.value="editsave";
				document.editMaterial.submit();
			{rdelim}
		{rdelim}
	{rdelim}
</script>
 <script type="text/javascript">
 	
	
		
/***************************   FOR SECONG ROW ONLY ***********************/
function check_same_val(val)
	{ldelim}
		checked_val=document.getElementById("ingradient_id"+val).value;
		obj=document.getElementById("tab3");
		for(ln=1;ln<=obj.rows.length-1;ln++)
		{ldelim}
			if(val!=ln)
			{ldelim}
				if(document.getElementById("ingradient_id"+ln).value==checked_val)
				{ldelim}
					alert("Please do not select same Ingredient.");
					document.getElementById("ingradient_id"+val).value=0;
					return false;
				{rdelim}
			{rdelim}
		{rdelim}
	{rdelim}

function getExtension(cat_val)
	{ldelim}
		obj=document.getElementById("tab4");
		
		i=document.editMaterial.rowsel.value;
		str = '<select name="test_name'+i+'" onChange="javascript: get_spec_val(this.value,'+i+')">';
		{foreach from=$test_name item=f}
		{if $f.ttmtid}
			if(cat_val=={$f.ttmtid})
			{ldelim}
				app='<option value="{$f.tmid}">{$f.ttmname}</option>';
				str=str+app;
			{rdelim}
		{/if}
		{/foreach}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[1].innerHTML=str;
		
	{rdelim}
	

/*****************************  END OF ***************************/


function delete_image()
{ldelim}
   
   document.editMaterial.mode.value="deleteImage";
   document.editMaterial.submit();
{rdelim}
 function check_rad(val)
	{ldelim}
	       if(document.getElementById("radActive"+val).checked==true)
		   {ldelim}
		       document.getElementById("radActive").value=val;
		   {rdelim}
	{rdelim}
function show_text_box()
{ldelim}
	
	if(document.getElementById("is_same_vendor2").checked == true)
	{ldelim}
		document.getElementById("show_text_box").style.display="block";
	{rdelim}
	if(document.getElementById("is_same_vendor1").checked == true)
	{ldelim}
		document.getElementById("show_text_box").style.display="none";
	{rdelim}
{rdelim}
function show_text_box2()
{ldelim}
	
	if(document.getElementById("is_same_vendor_item2").checked == true)
	{ldelim}
		document.getElementById("show_text_box2").style.display="block";
	{rdelim}
	if(document.getElementById("is_same_vendor_item1").checked == true)
	{ldelim}
		document.getElementById("show_text_box2").style.display="none";
	{rdelim}
{rdelim}
function get_assay_info(str)
{ldelim}
	if(document.getElementById("ingredient_state"+str).value=="ACTIVE")
	{ldelim}
	    
		document.getElementById("assay_specs"+str).readOnly = false;
		document.getElementById("assay_reference"+str).readOnly = false;
	{rdelim}else{ldelim}
		document.getElementById("assay_specs"+str).readOnly = true;
		document.getElementById("assay_reference"+str).readOnly = true;
	{rdelim}
{rdelim}

function get_spec_val(str,row_val)
{ldelim}
	var chk_id=str;
	var check_pre=0;
	obj=document.getElementById("tab4");
	i=row_val;
		
	if(str==21)//**********************   COATING MASTER    
	{ldelim}
		str = '<select name="spec'+i+'" onchange="">';
		{foreach from=$coating item=f}
		
			
				app='<option value="{$f.coating_name}">{$f.coating_name}</option>';
				str=str+app;
			
		{/foreach}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[2].innerHTML=str;
		check_pre=1;
	{rdelim}else if(str==20)//*********************   COLOR MASTER
	{ldelim}
		str = '<select name="spec'+i+'" onchange="">';
		{foreach from=$color item=f}
		
			
				app='<option value="{$f.color_name}">{$f.color_name}</option>';
				str=str+app;
			
		{/foreach}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[2].innerHTML=str;
		check_pre=1;
	{rdelim}else if(str==18)//*********************   FORM MASTER
	{ldelim}
		str = '<select name="spec'+i+'" onchange="">';
		{foreach from=$formwhen item=f}
		
			
				app='<option value="{$f.from_name}">{$f.from_name}</option>';
				str=str+app;
			
		{/foreach}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[2].innerHTML=str;
		check_pre=1;
	{rdelim}else if(str==39)//*********************   ODOR MASTER
	{ldelim}
		str = '<select name="spec'+i+'" onchange="">';
		{foreach from=$odor item=f}
		
			
				app='<option value="{$f.odor_name}">{$f.odor_name}</option>';
				str=str+app;
			
		{/foreach}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[2].innerHTML=str;
		check_pre=1;
	{rdelim}else if(str==19)//*********************   SHAPe MASTER
	{ldelim}
		str = '<select name="spec'+i+'" onchange="">';
		{foreach from=$shape item=f}
		
			
				app='<option value="{$f.shape_name}">{$f.shape_name}</option>';
				str=str+app;
			
		{/foreach}
		str=str+'</select>';

		obj.rows[i].cells[2].innerHTML=str;
		check_pre=1;
	{rdelim}else
	{ldelim}
	
	
		str = '<select name="spec'+i+'" onchange="">';
		{if $general_spec}
		{foreach from=$general_spec item=f}
			
			if(chk_id=={$f.test_id})
			{ldelim}
				app='<option value="{$f.name}">{$f.name}</option>';
				str=str+app;
				check_pre=1;
			{rdelim}
		{/foreach}
		{/if}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[2].innerHTML=str;
		
	{rdelim}
	if(check_pre==0)
	{ldelim}
		alert("Sorry! no specification for this test.");
		obj.rows[i].cells[2].innerHTML='<input type="text" id="spec1'+i+'" name="spec'+i+'" value="">';
	{rdelim}
	
{rdelim}
function keep_same()
{ldelim}
      
	  {foreach from=$material item=material_name}
	     mat_id={$material_name.id}
		 actual_val=document.getElementById("material_edit").value;
		 if (mat_id == actual_val)
		{ldelim}
		         /* <td colspan="3">{include file="dropdown.tpl" name="mininv_unit" id="mininv_unit" class="textarea_text" field="name"  var=$costbasis }</td>*/
		           document.getElementById("strength_unit").value="{$material_name.material_unit_id}";
		{rdelim}
	  {/foreach}
{rdelim}
function vendor_popup()
{ldelim}
	window.open("vendor_popup.php","Ratting","width=550,height=400,left=150,top=200,toolbar=0,status=0,");
{rdelim}
</script>	



<form name="editMaterial" action="" method="post" enctype="multipart/form-data">
<input name="mode" value="" type="hidden" />
<input type="hidden" name="mat_v_id" id="mat_v_id" value="{$mat_v_id}" />
<input type="hidden" name="actual_mat" id="actual_mat" value="{$material.mmid}" />
<input type="hidden"  name="rowsel" id="rowsel" value="1" />
<input type="hidden" name="radActive" id="radActive" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
<table >
<tr>
<td width="519" valign="top">
<table width="93%" id="tab2">

	                {foreach from=$material item=material}
					<tr>
					<td colspan="3" class="home_links">
					   Vendor Material Information of vendor "{$material.vendor_name}" and material "{$material.mmname}"					</td>
					</tr>
					<tr>
							<td align="left">Material
					  </td>
							  <td align="left" >
							   {foreach from=$material_master item=material2}
							   	{if $material.mmid eq $material2.id}
							   		{$material2.material_name}
							   		<input type="hidden" name="material_edit" id="material_edit" value="{$material.mmid}">
							   	{/if}
							   {/foreach}
							   
				               </td>
                       </tr>
							   
							   <tr>
							<td align="left">Strength/Size
							  </td>
							  <td align="left" >
							   <input type="text" name="strength_edit" id="strength_edit" value="{$material.strength_size}" AUTOCOMPLETE=OFF readonly="">&nbsp;{include file="dropdown.tpl" name="strength_unit1" id="strength_unit1" class="textarea_text" field="name"  var=$costbasis index=$material.material_unit_id extra="disabled"}
							   <input type="hidden" name="strength_unit" value="{$material.material_unit_id}">
							   
							   </td>
							   </tr>
<tr>
			<td  align="left">Description</td>
			<td  align="left" class="">
			<textarea name="sdescription_edit" rows="3" id="sdescription_edit" type="text" readonly="readonly" />{$material.supplier_description}</textarea> 
			</td>
</tr>
<tr>
			<td  align="left">Material Supplied As</td>
			<td  align="left" class="">
			{include file="dropdown.tpl" name="formwhen_edit" id="formwhen_edit" class="textarea_text" field="from_name"  var=$frmwhen index=$material.fwmid }
			</td>
</tr>
		                         <tr>
                  <td  align="left" class="headerbar_links"  >Supplier Description</td>
				   <td  align="left" class="" id="sdescription_td">
				     <textarea name="describe_supplier" id="describe_supplier" >{$material.supplier_description1}</textarea>
					
				   </td>
				 </tr>
							    <tr>
							<td align="left">Supplier Item No. 
							  </td>
							  <td align="left" >
							   <input type="text" name="item_edit" id="item_edit" value="{$material.item_no}" AUTOCOMPLETE=OFF>
							   </td>
							   </tr>
							    <tr>
									   <td align="left">Supplier Formula No
									  </td>
									  <td align="left" >
									   
									   <input type="text" name="fNo_edit" id="fNo_edit" value="{$material.formula_no}" />
									   
									   </td>
							   </tr>
							   <!--<tr>
							<td align="left">Manufacturer 
							  </td>
							  <td align="left" >
							   {include file="dropdown.tpl" name="manufacturer" id="manufacturer" class="textarea_text" field="vendor_name"  var=$manufacturers index=$material.manufacturer_id }
							   </td>
							   </tr>-->
							    <tr>
				  <td  align="left" class="headerbar_links"  >Manufacturer</td>
				  <td  align="left" class="">
					 <input type="radio" name="is_same_vendor" id="is_same_vendor1" onclick="javascript: show_text_box();" value="1" {if $material.same_as_vendor_name eq "1"}checked="checked"{/if}>Same As Vendor&nbsp;
					 
					 <input type="radio" name="is_same_vendor" id="is_same_vendor2" {if $material.same_as_vendor_name eq "0"}checked="checked"{/if} value="0" onclick="javascript: show_text_box();">Others:
					 <div id="show_text_box" {if $material.same_as_vendor_name eq "1"}Style="display: none;"{/if}>
					 <input type="text" name="manufacturer" id="manufacturer" value="{$material.manufacturer_id}">
					 <img src="{$smarty.config.image_path}/browser.png" align="middle" border="0" onClick="javascript: vendor_popup();" title="Browse For Vendor"  />
					 </div>
					 
					 {* {include file="dropdown.tpl" name="manufacturer" id="manufacturer" class="textarea_text" field="vendor_name"  var=$manufacturers}*}</td>
				 </tr>
				 <tr>
				  <td  align="left" class="headerbar_links"  >Manufacturer Item Number</td>
				  <td  align="left" class="">
					 <input type="radio" name="is_same_vendor_item" id="is_same_vendor_item1" onclick="javascript: show_text_box2();" value="1" {if $material.same_as_vendor_item eq "1"}checked="checked"{/if}>Same As Vendor&nbsp;
					 
					 <input type="radio" name="is_same_vendor_item" id="is_same_vendor_item2" {if $material.same_as_vendor_item eq "0"}checked="checked"{/if} value="0" onclick="javascript: show_text_box2();">Others:<div id="show_text_box2" {if $material.same_as_vendor_item eq "1"}Style="display: none;"{/if}><input type="text" name="manufacturer_item" id="manufacturer_item" value="{$material.manufacturer_item}">
					 </div>
					 
					 {* {include file="dropdown.tpl" name="manufacturer" id="manufacturer" class="textarea_text" field="vendor_name"  var=$manufacturers}*}</td>
				 </tr>
							  
							   <tr>
								<td align="left">Material Image</td>
								<td><input type="file" name="imgMaterial" id="imgMaterial" onFocus="javascript: chk_extension();"  /><br>
				  (Only JPEG,JPG or GIF)</td>
		  </tr>
								<tr>
								<td colspan="3" align="left">
								{if $material.image_path ne ' '}
								<img src="../uploads/images/material/{$material.image_path}" height="100" width="100" />
								{else}
								<img src="../uploads/images/no_image.jpg" />
								 {/if}
								 </td>
								</tr>
								
							   {/foreach}
							    
  </table>
  
  </td>
  <td width="308" valign="top">
  <table width="100%">
  <tr>
	  <td>
		  <a href="vendor_material_pricing.php?mat_v_id={$mat_v_id}&ven_id={$smarty.request.ven_id}&mat_id={$smarty.request.mat_id}&mode={$mode}&row_per_page={$smarty.request.row_per_page}&page={$smarty.request.page}&page_action=vendor&color=B2">Go To Pricing Information</a><br />
		  <a href="material_back_label.php?mat_v_id={$mat_v_id}&ven_id={$smarty.request.ven_id}&mat_id={$smarty.request.mat_id}&mode={$mode}&row_per_page={$smarty.request.row_per_page}&page={$smarty.request.page}&page_action=vendor&color=B2">Go To Back Label Information</a>
	  </td>
  </tr>
  
  </table>
  </td>
  </tr>
  
  <tr>
 <td colspan="3" style="padding-top:10px;">
  <fieldset>
                 <legend>Material Cost Basis and Units Information</legend>
			  	 <table >
			  	   <tr><td>Cost Basis</td>
			  	       <td>:</td>
			  	       <td><input type="text" name="matCostBasis" id="matCostBasis" size="5" value="{$material.fix_costBasis}"></td><td></td>
			  	       <td> Unit</td>
			  	       <td>:</td>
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
			  
			  </fieldset>
  <fieldset>
                 <legend>Material Consumption Information</legend>
                 {foreach from=$consumption_detail item=conp1}
                 {/foreach}
			  	 <table >
			  	   <tr><td>Consumption Rate</td>
			  	       <td>:</td>
			  	       <td><input type="text" name="txtConsumption" id="txtConsumption" value="{$conp1.consumption_rate}" size="10"></td><td>{include file="dropdown_unit.tpl" name="consumption_unit" id="consumption_unit" class="textarea_text" field="name"  var=$costbasis index=$conp1.consumption_unit }</td>
			  	       <td> Time</td>
			  	       <td>:</td>
			  	       <td><input type="text" name="txtConsumption_time" id="txtConsumption__time" value="{$conp1.lead_time}" size="5">{include file="dropdown.tpl" name="leadConp" id="leadConp" class="textarea_text" field="name"  var=$leadtime index=$conp1.lead_time_basis}
			  	       </td>
			  	   </tr>
			  	   <tr><td>Minimum Inventory Quantity</td>
			  	       <td>:</td>
			  	       <td><input type="text" name="txtMininv" id="txtMininv" value="{$conp1.min_inv_qty}" size="10"></td>
			  	       <td colspan="3">{include file="dropdown_unit.tpl" name="mininv_unit" id="mininv_unit" class="textarea_text" field="name"  var=$costbasis index=$conp1.mininv_unit}</td>
			  	   </tr>
			  	 
			  	 </table>
			  
			  
			  
			  
			  </fieldset>
  
  </td></tr>
  
  
  
  
 <tr>
 <td colspan="3" style="padding-top:10px;">
        <fieldset><legend>Material  Ingredients Details</legend>
		     <table width="100%" border="0" cellpadding="o" cellspacing="0"  id="tab3">
               <tr  class="head">
			    	
					<td  align="left"><strong>Material's Ingredient  </strong></td>
                 	<td align="left"><strong> Strength </strong></td>
                 	<td ><strong> Assay Specs </strong></td>
                 	<td ><strong> Reference</strong></td>
					<td  align="left"><strong>State</strong></td>
					<td  align="left" colspan="2"><strong>Action</strong></td>
					
               </tr>
			   {assign var="count" value=1}
			    {if $ingredient}
				   {foreach from=$material_ingredient item=k}
				   {if $k.imid}
					<tr>
						
						 <td align="left">{include file="dropdown.tpl" var=$ingredient  field="item" name="ingradient_id$count" index=$k.imid extra="onchange='check_same_val($count);'"}</td>
						 <td align="left"><input type="text" name="ingredient_strength{$count}" id="ingredient_strength{$count}" value="{$k.strength}" AUTOCOMPLETE=OFF /></td>
						 <td><input type="text" name="assay_specs{$count}" id="assay_specs{$count}" value="{$k.spec}"  ></td>
					    <td><input type="text" name="assay_reference{$count}" id="assay_reference{$count}" value="{$k.reference}"  ></td>
						 <td align="left">
						 
						 
						 <select name="ingredient_state{$count}" id="ingredient_state{$count}" onchange="javascript: get_assay_info({$count});">
							  
								<option value="INACTIVE" {if $k.state eq "INACTIVE"}selected{/if}>INACTIVE</option>
								<option value="ACTIVE" {if $k.state eq "ACTIVE"}selected{/if}>ACTIVE</option>
						 </select>
						
						 </td>
						
						 <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},1)" title="Delete This Row" /></td>
					</tr>
					
					{assign var="count" value=$count+1}
				   {/if}
				   {/foreach}
			   {/if}
				<input type="hidden" name="count_ingredient" id="count_ingredient" value="{$count}" />
				<tr onclick="checkRow(this.rowIndex);">
					
					 <td align="left">{include file="dropdown.tpl" var=$ingredient  field="item" name="ingradient_id$count" extra="onchange='check_same_val($count);'"}</td>
					 <td align="left"><input type="text" name="ingredient_strength{$count}"   id="ingredient_strength{$count}" value="" AUTOCOMPLETE=OFF /></td>
					  <td><input type="text" name="assay_specs{$count}" id="assay_specs{$count}" value="{$ingredient.spec}" ></td>
					    <td><input type="text" name="assay_reference{$count}" id="assay_reference{$count}" value="{$ingredient.reference}" ></td>
					 <td align="left">
		
					 <select name="ingredient_state{$count}" id="ingredient_state{$count}" onchange="javascript: get_assay_info({$count});">
					        <option value="0">--Select--</option>
					 		<option value="INACTIVE">INACTIVE</option>
							<option value="ACTIVE">ACTIVE</option>
					 </select>
					
					 </td>
					  <td><!--<input type="button" value="Remove"  id="delete_second1"  name="delete_second1" style="width:77px;" onClick="deleteRow(1,4)">--><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},1)" title="Delete This Row" /></td>
					 <!--<td align="left"><input type="button" value="Remove"  id="delete{$count}" style="width:77px;" onClick="deleteRow({$count},1)"  name="delete{$count}" ></td>-->
				</tr>
			
             </table>
		 </fieldset> <br /><br />
		  <fieldset><legend>Material  Test Details</legend>
		 
		 
		  <table width="100%" border="0" cellpadding="o" cellspacing="0"  id="tab4">
               <tr class="head">
			    	<td  align="left"><strong>Test Category  </strong></td>
					<td  align="left"><strong>Material's Test  </strong></td>
                 	<td align="left"><strong> Specification </strong></td>
					<td  align="left"><strong>Reference</strong></td>
					<td  align="left" colspan="2"><strong>Action</strong></td>
					
					
               </tr>
			   {assign var="count" value=1}
			    {if $test}
				   {foreach from=$test item=p}
					<tr>
						<td align="left">{include file="dropdown.tpl" var=$test_type index=$p.ttmid  field="name" name="testCategory$count"  extra="onchange='getExtension(this.value);'"}</td>
						 <td align="left">{*{include file="dropdown.tpl" index=$p.ttmid var=$test_type_master  field="test_name" name="test_name$count"}*}
						 <select name="test_name{$count}" id="test_name{$count}" onchange="javascript:get_spec_val(this.value,'{$count}');" >
						 <option value="{$p.tmid}">{$p.test_name}</option>
						{foreach from=$test_name item=x}
						{$x.ttmid}
						  {if $p.ttmtid eq $x.ttmid && $p.test_name ne $x.ttmname}
						  <option value="{$x.tmid}">{$x.ttmname}</option>
						  {/if}
						 
						{/foreach}
						 </select> 
						 </td>
						 <td align="left"><input type="text" id="spec{$count}" name="spec{$count}" value="{$p.spec}"></td>
						 <td align="left"><input type="text" id="reference{$count}" name="reference{$count}" value="{$p.reference}"> </td>
						 
						 <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
					</tr>
					
					{assign var="count" value=$count+1}
				   
				   {/foreach}
			   {/if}
					<tr onclick="checkRow(this.rowIndex);">
						<td align="left">{include file="dropdown.tpl" var=$test_type  field="name" name="testCategory$count"  extra="onchange='getExtension(this.value);'"}</td>
						 <td align="left">
						 
						 {include file="dropdown.tpl" var=$test_name  field="test_name" name="test_name$count" extra="onchange='javascript:get_spec_val(this.value,$count);'"  }
						 
						 </td>
						 <td align="left"><input type="text" id="spec{$count}" name="spec{$count}" value=""></td>
						 <td align="left">
						 <input type="text" id="reference{$count}" name="reference{$count}" value="">
						
						 </td>
						  <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
						
					</tr>
					
			
             </table>
		 
		</fieldset>	 
 </td>
 </tr>
 <tr>
 <td colspan="3" style="padding-bottom:10px; padding-top:10px;">
{include file="general/general_notes.tpl"}
 </td>
 </tr>
 <tr>
			<td colspan="3"  align="center" style="padding-top:10px;"><input type="button" name="save" value="Save" onClick="SubmitTheForm();" /> &nbsp;<input type="button" name="btnBack" value="Back" onclick="javascript: document.location.href='material_supplier.php?mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&page={$smarty.request.page}&page_action=vendor&color=B1&vendor_id={$smarty.request.ven_id}'">&nbsp;{if $material.image_path ne ' '}<input type="button" name="btnDelete" value="Delete Image" onclick="javascript: delete_image();" />{/if}</td>
</tr>
  </table>

</form>
 {/capture}
 {include file="dialog.tpl" content=$smarty.capture.purchase title= $title}