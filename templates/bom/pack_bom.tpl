{if $total_info}
			         {foreach from=$total_info item=total_info2}
					   {assign var=bomid value=$total_info2.bomid}
					   {assign var=itemType value=$total_info2.itemtype}
					   {assign var=item_number2 value=$total_info2.item_number}
					 {/foreach}
{/if}


{include file="js/calendar_js.tpl"}
{include file="js/common_js.tpl"}


<script language="javascript">
/*function show_div(str)
{ldelim}
  if(str!=0){ldelim}
    document.getElementById("bom_mat").style.display="block";
		{foreach from=$item item=item2}
			if(str=={$item2.id})
		        {ldelim}
						{if $item2.itemType eq "R"}
							document.getElementById("itemType").value="R";
							document.getElementById("itemId").value=str;
							//document.first_form.submit();
						{else}
							//document.first_form.submit();
						{/if}
				{rdelim}
		{/foreach}
	{rdelim}
 else
	 document.getElementById("bom_mat").style.display="none";
{rdelim}*/
function submit_form()
{ldelim}
	document.getElementById("mode").value="add";
	document.detailBOM.submit();
{rdelim}
function edit_form()
{ldelim}
	document.getElementById("mode").value="edit";
	//alert("kunal");
	document.detailBOM.submit();
{rdelim}
function second_row(str)
{ldelim}
  if(document.getElementById("setActive"+str).checked==true)
	document.getElementById("set_rad").value=str;
{rdelim}
 function show_category(mat_id,row_no)
{ldelim}
  
   {foreach from=$material_category_detail item=mcd}
   	if({$mcd.mmid} == mat_id)
   	{ldelim}
   	  
       document.getElementById("material_category"+row_no).value='{$mcd.category_name}';
  	{rdelim} 
   {/foreach}
{rdelim}
function show_material(mat_id,row_no)
{ldelim}
  html_cont="";
   {foreach from=$material_category_detail item=mcd}
		
   	if({$mcd.id} == mat_id)
   	{ldelim}
   	  
	   	
	   	
			var str1='{$mcd.material_name|escape:'html'}';
			
		
			html_cont=html_cont+"<option value='"+{$mcd.mmid}+"'>";
			html_cont=html_cont+str1;
			html_cont=html_cont+"</option>";
	   	
     //document.getElementById("material_id"+row_no).value='{$mcd.category_name}';
  	{rdelim} 
   {/foreach}
   document.getElementById("material_id"+row_no).innerHTML=html_cont;
{rdelim}
</script>
{include file="bom/detail_bom_js.tpl"}
{capture name=bom}
<!--<form name="first_form" method="post" action="">
<input type="hidden" name="itemType" id="itemType" value="" />
<input type="hidden" name="itemId" id="itemId" value="" />-->
<form name="detailBOM" action="" method="post">
<input type="hidden"  name="mode" id="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden"  name="set_rad" id="set_rad" value="" />
<fieldset><legend>Item Details</legend>
<table width="100%">
				 <tr>
			    	
					<td width="30%"  align="right"><strong>Item </strong></td>
					<td width="5%"  align="right"></td>
                 	<td width="70%" align="left"><strong>
					  <input type="hidden" name="item_id" value="{$smarty.request.item_id}">
					  :{$item.item} 
					 
					 </strong></td>
					
               </tr>
			   {if $total_info}
			    <tr>
			    	
					<td width="30%"  align="right"><strong>Item Code</strong></td>
					<td width="5%"  align="right"></td>
                 	<td width="70%" align="left"><strong>{$item_number2}
					
					 
					 </strong></td>
					
               </tr>
			 {/if}
</table>

</fieldset>

<div id="bom_mat" style="display:;">
<fieldset><legend>Add pack Material Details</legend>
		    {assign var=matindex value=1}
		       <table id="tab1" width="100%">
		       	<tr>
		       	    <td width="20%"  align="left"><strong>Material Category</strong></td>
					<td width="44%"  align="left"><strong>Material </strong></td>
					
                 	<td width="16%" align="left"><strong> Quantity </strong></td>
					<td width="22%"  align="left"><strong>Unit</strong></td>
					<td width="9%"  align="left"><strong>Action</strong></td>
					
               </tr>
			   
			  {if $total_info}
			   {foreach from=$total_info item=total_info2}
			    <tr >
		   	      <td align="left" width="16%">
		   	      {include file="dropdown.tpl" var=$material_category_all field="category_name" name="material_category$matindex" index=$total_info2.material_category extra="onchange='show_material(this.value,$matindex);'"}
		   	      
		   	      </td>
			      <td align="left" width="44%">{include file="dropdown_bom.tpl" var="$material" field="mmname" cat_id=$total_info2.material_category name="material_id$matindex" index=$total_info2.mid }</td>
			      
				  <td align="left" width="16%"><!--<input type="text" name="qty{$matindex}" id="qty{$matindex}" value="{$total_info2.bomqty}" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty{$matindex}');" />-->
				  <input type="text" name="qty{$matindex}" id="qty{$matindex}" value="{$total_info2.bomqty}" AUTOCOMPLETE=OFF />
				  
				  </td>
					 <td align="left" width="22%">
					 {include file="dropdown.tpl" var=$units field="name" index="mmid" name="unit_id$matindex" index=$total_info2.unit_id}					 </td>
					 <td width="9%" align="left"><input type="button" value="Remove"  id="delete{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},0)"></td>
				</tr>
				{assign var=matindex value=$matindex+1}
			   {/foreach}
			   {/if}
                <tr onclick="checkRow(this.rowIndex);" >
		   	      
		   	       <td align="left" width="16%">{include file="dropdown.tpl" var=$material_category_all field="category_name" name="material_category$matindex"  extra="onchange='insertRow(0);show_material(this.value,$matindex);'"}
		   	       </td>
					 <td align="left" width="44%">
					 
					 
					 
					 {include file="dropdown.tpl" var="" field="" name="material_id$matindex" }
                     </td>
					
				     <td align="left" width="16%">
				     <!--<input type="text" name="qty{$matindex}"  id="qty{$matindex}" value="" AUTOCOMPLETE=OFF onKeyup="javascript: check_float(event,'qty{$matindex}');" />-->
				     <input type="text" name="qty{$matindex}"  id="qty{$matindex}" value="" AUTOCOMPLETE=OFF />
				     </td>
					 <td align="left" width="22%">
					 {include file="dropdown.tpl" var=$units field="name" index="mmid" name="unit_id$matindex"}					 </td>
					 <td width="9%" align="left"><input type="button" value="Remove"  id="delete{$matindex}" style="width:77px;" onClick="deleteRow({$matindex},0)" class="buttons" /></td>
				</tr>
			 
				</table>
		 </fieldset>
	
	
	
	
	
	
	
	
	
		 
	<fieldset><legend>Action</legend>
	<table width="100%">
	 <tr>
	  <td width="40%" align="right">
	 <input type="reset" name="Back" value="Back" onclick="javascript: location.href='detail_bom.php?item_id={$smarty.request.item_id}&popup=1&page_action=item&color=Z2'" /></td>
	 <td align="left">
		{if $smarty.request.pack_id}
		  <input type="submit" name="submit1" value="Submit" onclick="javascript: edit_form();" /> {else}	
	  <input type="submit" name="submit" value="Submit" onclick="javascript: submit_form();" />{/if}
	  </td><td width="55%" align="left">{if $total_info} {else}
	  <input type="reset" name="reset" value="Reset" />{/if}</td>
	 
	  </tr></table>
	</fieldset>
	</div>
</form>
{/capture}
 {include file="dialog.tpl" content=$smarty.capture.bom title= $title}
