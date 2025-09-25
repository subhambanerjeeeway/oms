{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/insertRow_for_pricing.tpl"}
<script type="text/javascript">
/*****************   for material ingradient  ***************************/
	var tableid=new Array();
	tableid[2]="tab4";
	tableid[3]="tab5";
	tableid[1]="tab3";
	
	var cols=new Array();
	var type=new Array();
	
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
	
	
	
	
	cols[2]=new Array();
	cols[2][0]='ingradient_id';
	cols[2][1]='ingredient_strength';
	cols[2][2]='assay_specs';
	cols[2][3]='assay_reference';
	cols[2][4]='ingredient_state';
	cols[2][5]='insert';
	cols[2][6]='delete_second';
	
	cols[3]=new Array();
	cols[3][0]='testCategory';
	cols[3][1]='test_name';
	cols[3][2]='spec';
	cols[3][3]='reference';
	cols[3][3]='reference';
	cols[3][4]='order_no';
	cols[3][5]='insert';
	cols[3][6]='delete_second';
	
 	
	type[2]=new Array();
	type[2][0]='dropdown';
	type[2][1]='text';
	type[2][2]='text';
	type[2][3]='text';
	type[2][4]='dropdown';
	type[2][5]='image_action_insert';
	type[2][6]='image_action_delete';
	
	type[3]=new Array();
	type[3][0]='dropdown';
	type[3][1]='dropdown';
	type[3][2]='textarea';
	type[3][3]='text';
	type[3][4]='text';
	type[3][5]='image_action_insert';
	type[3][6]='image_action_delete';
	
	var extra=new Array();	
	
	extra[2]=new Array();
	extra[2][0]="onchange='insertRow(1)'";
	
	
	extra[3]=new Array();
	extra[3][0]="onchange='getExtension();'";
	extra[3][2]="rows='4' cols='30'";
	extra[3][4]="size='10' maxlength='10'";
	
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
	
	 
function submitIngForm()
{ldelim}
	document.frmIngredient.mode.value="editIng";
	document.frmIngredient.submit();
{rdelim}

/********************   end of material ingrd   ************************/
/************************  for pricing information  *********************/
	
	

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
	if(tableindex==2){ldelim}
		switch(i)
		{ldelim}
		      case 0:
			  
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="item"  var=$indredient extra='onchange="check_same_val(obj.rows.length-1);"'  return="yes"}
				break;
			case 4:
				c1.innerHTML={include file="dropdown_state.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" extra='onchange="get_assay_info(obj.rows.length-1);"' field="name"  var=$states  return="yes"}	
				
				break;
		{rdelim}	
		{rdelim}	
		
       if(tableindex==3){ldelim}
		switch(i)
		{ldelim}
		      case 0:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$test_type extra="onChange=\"insertRow('+tableindex+');getExtension(this.value,obj.rows.length-2);\""  return="yes"}
				break;
		    case 1:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="test_name"  var=$test_name extra="style=\"width:270px;\"" return="yes"}
				break;
		{rdelim}	
		{rdelim}
	{rdelim}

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
		alert("Please enter a positive value greater than 0(Zero).");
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
/***************************  for pricing information  *****************/


 function onReadyState() 
	{ldelim}
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			//alert(xmlDoc);
			var pos=xmlDoc.indexOf('^');
			var len=xmlDoc.length;
			var content=xmlDoc.substring(0,pos);
			//alert(content);
			
			var text=xmlDoc.substring(pos+1,len);
			//alert(text);
			var pos2=text.indexOf('^');
			var n2=text.substring(0,pos2);
			//alert(n2);
			var topic=text.substring(pos2+1,text.length);
			
			//alert(topic);
			var num=parseInt(topic);
			var pos3=topic.indexOf('^');
			var n3=topic.substring(0,pos3);
			//alert(n3)
			var topic1=topic.substring(pos3+1,topic.length);
			var num1=parseInt(topic1);
			//alert(num1)
			if(text==3)
			{ldelim}
				if(content > 0)
				{ldelim}
					alert("This vendor corresponding to this material already exists.");
					
					document.getElementById("material1").value=0;
					document.getElementById("describe_supplier").value="";
					document.getElementById("strength_unit1").value=0;
					document.getElementById("strength_unit").value=0;
					return false;
				{rdelim}
			{rdelim}
			
     	{rdelim}
	{rdelim}
function chk_same_record()
	{ldelim}
		sendRequest("../ajax/material_ajax.php","vendor_id="+document.getElementById("vendor_mat").value+"&material_id="+document.getElementById("material1").value+"&topic=chk_mat_ven","POST");
	{rdelim}
function get_vendore_related_material()
{ldelim}
        var xmlhttp;
        if (window.XMLHttpRequest)
          {ldelim}// code for IE7+, Firefox, Chrome, Opera, Safari
          xmlhttp=new XMLHttpRequest();
          {rdelim}
        else
          {ldelim}// code for IE6, IE5
          xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
          {rdelim}
        xmlhttp.onreadystatechange=function()
          {ldelim}
          if (xmlhttp.readyState==4 && xmlhttp.status==200)
            {ldelim}
                data=xmlhttp.responseText;
                document.getElementById("material_copy_vendore").innerHTML=data;
              
            {rdelim}
          {rdelim}
        xmlhttp.open("POST","../ajax/material_ajax.php?"+"material_id="+document.getElementById("material1").value+"&topic=chk_ven_related_mat",true);
        xmlhttp.send();
{rdelim}
function material_info()
	{ldelim}
	
			{foreach from=$material item=material_name}
			    
				mat_id="{$material_name.id|escape:'html'|trim}";
				if(mat_id)
				{ldelim}
				actual_val=document.getElementById("material1").value;
				
				if (mat_id == actual_val)
				{ldelim}
					document.getElementById("strength1").value="{$material_name.mat_strength|escape:'html'|trim}";
					document.getElementById("sdescription1").value="{$material_name.descr|regex_replace:"/[\r\t\n]/":" "|escape:html}"; 
					document.getElementById("strength_unit1").value="{$material_name.strength_unit|escape:'html'|trim}";
					document.getElementById("strength_unit").value="{$material_name.strength_unit|escape:'html'|trim}";
				{rdelim}
				{rdelim}
			 
			{/foreach}
			actual_vendor_id=document.getElementById("vendor_mat").value;
			
			{foreach from=$vendor item=vendor_rs}
					
					ven_id={$vendor_rs.id}
					if (actual_vendor_id == ven_id)
					{ldelim}
						document.getElementById("describe_supplier").value="{$vendor_rs.vendor_name|escape:'html'|trim}";
					{rdelim}
			{/foreach}
			mat_id=document.getElementById("material1").value;
			
			str = "<select name='fix_unit' id='fix_unit'>";
			
			{foreach from=$material_costBasis_unit item=select_costBasis_unit}
				if({$select_costBasis_unit.mmid} == mat_id)
				{ldelim}
					str = str+"<option value='{$select_costBasis_unit.cmid}'>{$select_costBasis_unit.name}</option>";
				
				{rdelim}
			{/foreach}
			str=str+"</select>";
			
			document.getElementById("material_unit").innerHTML=str;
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
function vendor_popup()
{ldelim}
	window.open("vendor_popup.php","Ratting","width=550,height=400,left=150,top=200,toolbar=0,status=0,");
{rdelim}
function SubmitTheForm()
	{ldelim}
	   if(document.getElementById("material1").value==0)
		 {ldelim}
		 	alert("Please select a material");
			document.getElementById("material1").focus();
			return false;
		 {rdelim}
                 
            cost_basis=document.getElementById("matCostBasis").value;
            
            if(cost_basis=="")
            {ldelim}
                alert("Please provide cost basis information");
                document.getElementById("matCostBasis").focus();
                return false;
            {rdelim}
            
            if(isNaN(cost_basis))
            {ldelim}
                alert("Please provide numeric value cost basis.");
                document.getElementById("matCostBasis").value="";
                document.getElementById("matCostBasis").focus();
                return false;
            {rdelim}
            
	   /******For Checking qc an non qc material*********/
		var fieldCount=document.frmVMgeneral.elements.length;
		var fieldChecked=1;
	
		for(var i=0;i<fieldCount;i++)
		{ldelim}
			if(document.frmVMgeneral.elements[i].name=="qc_mat" && document.frmVMgeneral.elements[i].type=="radio")
			{ldelim}
				if(document.frmVMgeneral.elements[i].checked==true)
				{ldelim}
					fieldChecked++;
				{rdelim}
			{rdelim}
		{rdelim}
	
		if(fieldChecked==1)
		{ldelim}
			alert("Please select material type");
			return false;		
		{rdelim}
	/******For Checking qc an non qc material*********/

		document.frmVMgeneral.mode.value="add";
		document.frmVMgeneral.submit();
	
	{rdelim}
function SubmitEditForm()
{ldelim}
        cost_basis=document.getElementById("matCostBasis").value;
        if(cost_basis=="")
        {ldelim}
            alert("Please provide cost basis information");
            document.getElementById("matCostBasis").focus();
            return false;
        {rdelim}
        else if(isNaN(cost_basis))
        {ldelim}
            alert("Please provide numeric value cost basis.");
            document.getElementById("matCostBasis").value="";
            document.getElementById("matCostBasis").focus();
            return false;
        {rdelim}
        else
        {ldelim}
	document.frmVMgeneral.mode.value="edit";
	document.frmVMgeneral.submit();
        {rdelim}
{rdelim}
function check_same_val(val)
	{ldelim}
		checked_val=document.getElementById("ingradient_id"+val).value;
		obj=document.getElementById("tab5");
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
function delete_image()
{ldelim}
   document.frmVMgeneral.mode.value="delete-material-image";
   document.frmVMgeneral.submit();

{rdelim}
function active_pdf(str)
		    {ldelim}
			  if(document.getElementById("radActive"+str).checked==true)
			   {ldelim}
			     // alert(str);
				 document.frmbACKLABEL.active_id.value=str;
				 document.frmbACKLABEL.mode.value="activePdf";
				 document.frmbACKLABEL.submit();
			   {rdelim}
			{rdelim}
function getExtension(cat_val,row_id)
	{ldelim}
        
		obj=document.getElementById("tab5");
		i=row_id;
		str = '<select name="test_name'+i+'" onchange="get_spec_val(this.value);" style="width:270px">';
		{foreach from=$test_name item=f}
		
			if(cat_val=={$f.ttmtid})
			{ldelim}
			    
				app='<option value="{$f.tmid}">{$f.ttmname}</option>';
				str=str+app;
			{rdelim}
		{/foreach}
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[1].innerHTML=str;
		
	{rdelim}
function delete_record()
{ldelim}
 {if $po_assigned eq "1"}
  alert("Can't delete this material vendor record as it is already assigned to PO(s).");
 {else}
  conf=confirm("Are you sure to delete this vendor material record.");  
  if(conf==true)
   {ldelim}
     document.getElementById("mode").value="delete_record";
     document.frmVMgeneral.submit();
   {rdelim}
 
 {/if}

{rdelim}
function submitTestForm()
{ldelim}
    
    document.frmTest.submit();
{rdelim}	
</script>

