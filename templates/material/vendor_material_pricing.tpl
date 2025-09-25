{capture name=vendor}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/insertRow_for_pricing.tpl"}
 <script type="text/javascript">
 
	var tableid=new Array();
	tableid[1]="tab3";
	
	var cols=new Array();
	cols[1]=new Array();
	cols[1][0]='minQty';
	cols[1][1]='min_unit';
	cols[1][2]='maxQty';
	cols[1][3]='max_unit';
	cols[1][4]='lTime';
	cols[1][5]='lTimeBasis';
	cols[1][6]='unit_amount';
	cols[1][7]='costBasis111';
	cols[1][8]='costBasis';
	cols[1][9]='cost';
	cols[1][10]='from';
	cols[1][11]='to';
	cols[1][12]='insert';
	cols[1][13]='delete_second';
	
						
 	var type=new Array();
	type[1]=new Array();
	type[1][0]='text';
	type[1][1]='hidden';
	type[1][2]='text';
	type[1][3]='hidden';
	type[1][4]='text';
	type[1][5]='dropdown';
	type[1][6]='text';
	type[1][7]='dropdown';
	type[1][8]='hidden';
	type[1][9]='text';
	type[1][10]='calendar';
	type[1][11]='calendar';
	type[1][12]='image_action_insert';
	type[1][13]='image_action_delete';
	
	var extra=new Array();
	
	extra[1]=new Array();
	extra[1][0]='size="13"';
	extra[1][1]='size="6" readonly=""  class="textbox_class_white_background" ';
	extra[1][2]='size="13"';
	extra[1][3]='size="6" readonly=""  class="textbox_class_white_background"';
	extra[1][4]='size="10"';
	extra[1][6]='size="10" value="{$info_arr.fix_costBasis}" readonly';
	extra[1][8]='size="10" value="{$info_arr.fix_costBasis_unit}" readonly';
	extra[1][9]='size="10"';
	extra[1][10]='size="10"';
	
	
	
	 function checkVar(i,c1,tableindex)
	{ldelim}
	 if(tableindex==1){ldelim}
		switch(i)
		{ldelim}
		      case 5:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$leadtime  return="yes"}
				break;
			case 7:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$cost_basis  return="yes" index=$info_arr.fix_costBasis_unit extra="onchange=\"show_unit_in_td(this.value,3,'+(obj.rows.length-1)+')\" disabled"}	
				break;
		{rdelim}	
		{rdelim}	
		
	{rdelim}
		
/***************************   FOR SECONG ROW ONLY ***********************/


	
	
/*****************************  END OF ***************************/
	function sow_add_div()
			{ldelim}
					  document.getElementById("addrow").style.display="none";
					  document.getElementById("tabbody3").style.display="block";
					  document.getElementById("add_row").value=1;
					  var from_date="";
					  var to_date="";
					  for(i=0;i<=document.getElementById("prev_row_value").value;i++)
					  {ldelim}
					  if(document.getElementById("cost_from_edit"+i).value){ldelim}
					  	if(document.getElementById("cost_from_edit"+i).value > from_date)
					  	{ldelim}
					  		from_date=document.getElementById("cost_from_edit"+i).value;
					  	{rdelim}
					  {rdelim}
					   if(document.getElementById("cost_to_edit"+i).value){ldelim}
					  	if(document.getElementById("cost_to_edit"+i).value > to_date)
					  	{ldelim}
					  		to_date=document.getElementById("cost_to_edit"+i).value;
					  	{rdelim}
					  {rdelim}
					  {rdelim}
					  document.getElementById("from1").value=from_date;
					  document.getElementById("to1").value=to_date;
			{rdelim}
			
function get_prev_date_val(str)
{ldelim}
//alert(str);
	 var from_date="";
	var to_date="";
	for(i=1;i<=(str);i++)
	  {ldelim}
	  if(document.getElementById("from"+i).value){ldelim}
	  	if(document.getElementById("from"+i).value > from_date)
	  	{ldelim}
	  		from_date=document.getElementById("from"+i).value;
	  	{rdelim}
	  {rdelim}
	   if(document.getElementById("to"+i).value){ldelim}
	  	if(document.getElementById("to"+i).value > to_date)
	  	{ldelim}
	  		to_date=document.getElementById("to"+i).value;
	  	{rdelim}
	  {rdelim}
	  {rdelim}
	  document.getElementById("from"+str).value=from_date;
	  document.getElementById("to"+str).value=to_date;
	{rdelim}
			
function submitForm()
{ldelim}

for(i=0;i<=document.getElementById("prev_row_value").value;i++)
{ldelim}
  
	if(document.getElementById("minQty_edit"+i).value !="" && document.getElementById("minQty_edit"+i).value)
	{ldelim}
	
if(document.getElementById("maxQty_edit"+i).value.search(/\S/)!=-1)
{ldelim}
		if(document.getElementById("maxQty_edit"+i).value <= 0 || isNaN(document.getElementById("maxQty_edit"+i).value))
		{ldelim}
			alert("Please enter positive number. Enter only digits.");
			document.getElementById("maxQty_edit"+i).value="";
			document.getElementById("maxQty_edit"+i).focus();
			return false;
		{rdelim}
		if(document.getElementById("minQty_edit"+i).value <= 0 || isNaN(document.getElementById("minQty_edit"+i).value))
		{ldelim}
			alert("Please enter positive number. Enter only digits.");
			document.getElementById("minQty_edit"+i).value="";
			document.getElementById("minQty_edit"+i).focus();
			return false;
		{rdelim}else{ldelim}
			
			split_val=new Array();
			max_val=document.getElementById("maxQty_edit"+i).value;
			split_val=max_val.split(",");
			prev_max='';
			prev_min='';
			arr_length=split_val.length;
			
			for(num=0;num<arr_length;num++)
			{ldelim}
				prev_max=prev_max+split_val[num];
			{rdelim}
			max_val=prev_max;
			split_val=new Array();
			min_val=document.getElementById("minQty_edit"+i).value;
			split_val=min_val.split(",");
			arr_length=split_val.length;
			//alert(arr_length);
			for(num=0;num<arr_length;num++)
			{ldelim}
				prev_min=prev_min+split_val[num];
			{rdelim}
			min_val=prev_min;
			
			if(Number(max_val) < Number(min_val))
			{ldelim}
				alert("Maximum quantity must be greater than minimum quantity.");
				document.getElementById("maxQty_edit"+i).value="";
				document.getElementById("maxQty_edit"+i).focus();
				return false;
			{rdelim}
		{rdelim}		
{rdelim}else{ldelim}
			alert("Please enter a maximum quantity value.");
			document.getElementById("maxQty_edit"+i).focus();
			return false;
			break;
{rdelim}//  CHECK MAX QTY

if(document.getElementById("lTime_edit"+i).value.search(/\S/)!=-1)
{ldelim}
	if(isNaN(document.getElementById("lTime_edit"+i).value) || document.getElementById("lTime_edit"+i).value <= 0)
	{ldelim}
		alert("Please enter a numeric value or enter positive value greater than 0(Zero).");
		document.getElementById("lTime_edit"+i).focus();
		document.getElementById("lTime_edit"+i).value="";
		return  false;
		break;
	{rdelim}
	// INTEGER CHECK IF OF LEAD 
{rdelim}else{ldelim}
			alert("Please enter lead time value.");
			document.getElementById("lTime_edit"+i).focus();
			return  false;
			break;
{rdelim}//  CHECK LEAD TIME

if(document.getElementById("lTimeBasis_edit"+i).value!=0)
{ldelim}
	// INTEGER CHECK IF OF LEAD TIME BASIS
{rdelim}else{ldelim}
			alert("Please enter lead time basis value.");
			document.getElementById("lTimeBasis_edit"+i).focus();
			return  false;
			break;
{rdelim}//  CHECK LEAD TIME BASIS

//   CHK COST BASIS VALUE
/*
if(document.getElementById("costBasis_edit"+i).value!=0)
{ldelim}
{rdelim}else{ldelim}
			alert("Please select cost basis unit.");
			document.getElementById("costBasis_edit"+i).focus();
			return  false;
			break;
{rdelim}
*/
//  END OF COST BASIS VALUE
//  CHK COST

if(document.getElementById("cost_edit"+i).value.search(/\S/)!=-1)
{ldelim}
	if(isNaN(document.getElementById("cost_edit"+i).value) || document.getElementById("cost_edit"+i).value < 0)
	{ldelim}
		alert("Please enter numeric value or enter positive value.");
		document.getElementById("cost_edit"+i).focus();
		document.getElementById("cost_edit"+i).value="";
		return  false;
		break;
	{rdelim}// INTEGER CHECK IF
{rdelim}else{ldelim}
			alert("Please enter cost per unit.");
			document.getElementById("cost_edit"+i).focus();
			return  false;
			break;
{rdelim}

// END CHK COST
// PRICE FROM DATE
if(document.getElementById("cost_from_edit"+i).value.search(/\S/)!=-1)
{ldelim}
	
{rdelim}else{ldelim}
			alert("Please select a cost from date from calender.");
			document.getElementById("cost_from_edit"+i).focus();
			return  false;
			break;
{rdelim}

//END OF PRICE FROM DATE
// COST TO DATE
if(document.getElementById("cost_to_edit"+i).value.search(/\S/)!=-1)
{ldelim}
	
{rdelim}else{ldelim}
			alert("Please select a cost to date from calender.");
			document.getElementById("cost_to_edit"+i).focus();
			return  false;
			break;
{rdelim}

from_date=document.getElementById("cost_from_edit"+i).value;
to_date=document.getElementById("cost_to_edit"+i).value;

test=check_date(from_date,to_date);

if(test==0)
{ldelim}
	return false;
{rdelim}

// END OF COST TO DATE
{rdelim}else{ldelim}
	/*  alert("Please enter a minimum quantity value.");
	document.getElementById("minQty_edit"+i).focus();
	return  false;
	break;*/
{rdelim}// MINIMUM QUANTITY CHECK IF
{rdelim}
									
if(document.getElementById("add_row").value==1)
{ldelim}
	obj=document.getElementById("tab3");
	var total_new_row=obj.rows.length-1;
	for($k=1;$k<=total_new_row;$k++)
	{ldelim}
	if(document.getElementById("minQty"+$k).value.search(/\S/)==-1)
	{ldelim}
		/*alert("Please enter minimum quantity");
		document.getElementById("minQty"+$k).value="";
		document.getElementById("minQty"+$k).focus();
		return false;*/
	{rdelim}
		else
{ldelim}
		
if(document.getElementById("minQty"+$k).value <= 0)
{ldelim}
	alert("Minimum quantity must be positive value.");
	document.getElementById("minQty"+$k).value="";
	document.getElementById("minQty"+$k).focus();
	return false;
{rdelim}
if(isNaN(document.getElementById("minQty"+$k).value))
{ldelim}
	alert("Minimum quantity must be positive number.");
	document.getElementById("minQty"+$k).value="";
	document.getElementById("minQty"+$k).focus();
	return false;
{rdelim}
if(document.getElementById("maxQty"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please enter maximum quantity");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
{rdelim}
if(document.getElementById("maxQty"+$k).value < 0)
{ldelim}
	alert("Please enter positive value");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
{rdelim}
if(isNaN(document.getElementById("maxQty"+$k).value))
{ldelim}
	alert("Please enter positive number");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
{rdelim}
split_val=new Array();
max_val=document.getElementById("maxQty"+$k).value;
split_val=max_val.split(",");
prev_max='';
prev_min='';
arr_length=split_val.length;

for(num=0;num<arr_length;num++)
{ldelim}
	prev_max=prev_max+split_val[num];
{rdelim}
//alert(prev_max);
max_val=prev_max;
split_val=new Array();

min_val=document.getElementById("minQty"+$k).value;
split_val=min_val.split(",");
arr_length=split_val.length;
//alert(arr_length);
for(num=0;num<arr_length;num++)
{ldelim}
	prev_min=prev_min+split_val[num];
{rdelim}
min_val=prev_min;
	
if(Number(max_val) < Number(min_val))
{ldelim}
	alert("Maximum quantity must be greater than minimum quantity.");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
{rdelim}

if(document.getElementById("lTime"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please enter lead time.");
	document.getElementById("lTime"+$k).value="";
	document.getElementById("lTime"+$k).focus();
	return false;
{rdelim}else{ldelim}
	if(isNaN(document.getElementById("lTime"+$k).value) || document.getElementById("lTime"+$k).value <= 0)
	{ldelim}
		alert("Lead time must be numeric or positive number greater than 0(Zero).");
		document.getElementById("lTime"+$k).value="";
		document.getElementById("lTime"+$k).focus();
		return false;
	{rdelim}
{rdelim}
if(document.getElementById("lTimeBasis"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please select lead time basis.");
	document.getElementById("lTimeBasis"+$k).value="";
	document.getElementById("lTimeBasis"+$k).focus();
	return false;
{rdelim}else{ldelim}
	if(document.getElementById("lTimeBasis"+$k).value==0)
	{ldelim}
		alert("Please select lead time basis");
		document.getElementById("lTimeBasis"+$k).value="";
		document.getElementById("lTimeBasis"+$k).focus();
		return false;
	{rdelim}
{rdelim}
if(document.getElementById("costBasis"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please select cost basis unit.");
	document.getElementById("costBasis"+$k).value="";
	document.getElementById("costBasis"+$k).focus();
	return false;
{rdelim}else{ldelim}
	if(document.getElementById("costBasis"+$k).value==0)
	{ldelim}
		alert("Please select cost basis unit");
		document.getElementById("costBasis"+$k).value="";
		document.getElementById("costBasis"+$k).focus();
		return false;
	{rdelim}
{rdelim}
if(document.getElementById("cost"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please enter cost .");
	document.getElementById("cost"+$k).value="";
	document.getElementById("cost"+$k).focus();
	return false;
{rdelim}else{ldelim}
	if(isNaN(document.getElementById("cost"+$k).value) || document.getElementById("cost"+$k).value < 0)
	{ldelim}
		alert("Enter cost value in numeric or enter positive value.");
		document.getElementById("cost"+$k).value="";
		document.getElementById("cost"+$k).focus();
		return false;
	{rdelim}
{rdelim}

if(document.getElementById("from"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please select pricing information starting date .");
	document.getElementById("from"+$k).value="";
	document.getElementById("from"+$k).focus();
	return false;
{rdelim}
if(document.getElementById("to"+$k).value.search(/\S/)==-1)
{ldelim}
	alert("Please select pricing information end date .");
	document.getElementById("to"+$k).value="";
	document.getElementById("to"+$k).focus();
	return false;
{rdelim}
from_date=document.getElementById("from"+$k).value;
to_date=document.getElementById("to"+$k).value;
//test=check_date(from_date,to_date);
if(test==0)
{ldelim}
	return false;
{rdelim}
{rdelim}
											 {rdelim}//  END OF INCRIMENT ROW FOR LOOP
{rdelim}

	document.frmPricing.mode.value="editPricing";
	document.frmPricing.submit();

{rdelim}// END OF SUBMIT FUNCTUION

		
	//++++++++++++++++++++++++++++++++++   COMMA EXPLODE FUNCTION IN NUMBER	
	function explode_comma(explode_val)
	{ldelim}
		split_val=new Array();
		max_val=explode_val;
		split_val=max_val.split(",");
		prev_max=0;
		prev_min=0;
		arr_length=split_val.length;
		
		for(num2=0;num2<arr_length;num2++)
		{ldelim}
			prev_max=prev_max+split_val[num2];
		{rdelim}
		return prev_max;
	{rdelim}
	//++++++++++++++++++++++++++++++++++  END OF COMMA EXPLODE FUNCTION  

	/***********************************SHOE UNITS IN TD*********/
	function show_unit_in_td(str,tab_id,row_no)
	{ldelim}
		if(tab_id=="10")
		{ldelim}
			{foreach from=$cost_basis item=unit_basis}
				if(str=={$unit_basis.id})
				{ldelim}
						document.getElementById("min_unit_edit"+row_no).value="{$unit_basis.name}";
						document.getElementById("max_unit_edit"+row_no).value="{$unit_basis.name}";
				{rdelim}
			{/foreach}
		{rdelim}
		if(tab_id=="3")
		{ldelim}
			{foreach from=$cost_basis item=unit_basis}
				if(str=={$unit_basis.id})
				{ldelim}
						document.getElementById("min_unit"+row_no).value="{$unit_basis.name}";
						document.getElementById("max_unit"+row_no).value="{$unit_basis.name}";
				{rdelim}
			{/foreach}
		{rdelim}
		//obj=document.getElementById("tab10");
		//alert(obj);
	{rdelim}
	/*END */

//+++++++++++++++++++++++
</script>

<form name="frmPricing" action="" method="post"	 onsubmit="javascript: get_prev_max_val();" >				
<input type="hidden"  name="mode" id="mode" value="vfsdgfsdg" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
<input type="hidden" name="mat_v_id" value="{$mat_v_id}">
<input type="hidden" name="add_row" id="add_row" value="" />
<table>
  <tr>
		<td colspan="3" class="home_links">Vendor Material Pricing Information of vendor "{$vendor_name}" and material "{$material_name}"</td>
  </tr>
  

 <tr>
 	<td>
	<table align="left" width="100%" id="tab10">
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
				<!--  <td  align="center" class="head">Action</td>-->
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
				 
					<!--<input name="cost_from_edit{$smarty.foreach.pricing.index}" size="15" type="text" id="cost_from_edit{$smarty.foreach.pricing.index}" value="{include file='date.tpl' date=$result_pricing.vpmf}" onblur="ValidateForm_date('cost_from_edit{$smarty.foreach.pricing.index}');timeDifference('cost_from_edit{$smarty.foreach.pricing.index}');" />	-->	
					<input name="cost_from_edit{$smarty.foreach.pricing.index}" size="15" type="text" id="cost_from_edit{$smarty.foreach.pricing.index}" value="{include file='date.tpl' date=$result_pricing.vpmf}" onblur="ValidateForm_date('cost_from_edit{$smarty.foreach.pricing.index}');" />
					<a href="#" onClick="showCalendar('cost_from_edit{$smarty.foreach.pricing.index}','button1')" onmouseover="showCalendar('cost_from_edit{$smarty.foreach.pricing.index}','button{$smarty.foreach.pricing.index}')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button{$smarty.foreach.pricing.index}" alt="Click Here to Pick up the date" /></a>				 
				  </td>
				   <td align="center">
				 
					<input name="cost_to_edit{$smarty.foreach.pricing.index}"  size="15" type="text" id="cost_to_edit{$smarty.foreach.pricing.index}" value="{include file='date.tpl' date=$result_pricing.vpmt}" onblur="ValidateForm_date('cost_to_edit{$smarty.foreach.pricing.index}');" />
					
					<a href="#" onClick="showCalendar('cost_to_edit{$smarty.foreach.pricing.index}','button0')" onmouseover="showCalendar('cost_to_edit{$smarty.foreach.pricing.index}','button{$smarty.foreach.pricing.index}1')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="button{$smarty.foreach.pricing.index}1" alt="Click Here to Pick up the date" /></a>			 
				  </td>
		   </tr>
{/foreach}
<input type="hidden" name="prev_row_value" id="prev_row_value" value="{$prev_row_count}" />
</table>
</td></tr>
<tr>
<td colspan="12" align="right">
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
					 
					  <td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert1" onClick="insertRow(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,1)" title="Delete This Row" /></td>
                </tr>
                
              </table>
 </div>
</td>
</tr>
<tr>
<td colspan="3" align="center" style="padding-top:10px"><input name="btnPriceedit" type="button" value="Save" onClick="javascript: return submitForm();">&nbsp; <input type="button" name="btnBack" value="Back" onClick="javascript:document.location.href='material_vendor_info.php?mat_v_id={$smarty.request.mat_v_id}&ven_id={$smarty.request.ven_id}&mat_id={$smarty.request.mat_id}&page_action={$smarty.get.page_action}&color={$smarty.get.color}&order_by={$smarty.get.order_by}&order={$smarty.get.order}&page={$smarty.get.page}';">
</tr>
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}