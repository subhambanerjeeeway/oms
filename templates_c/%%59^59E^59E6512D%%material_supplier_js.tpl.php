<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:00
         compiled from material/material_supplier_js.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'escape', 'material/material_supplier_js.tpl', 677, false),array('modifier', 'trim', 'material/material_supplier_js.tpl', 677, false),array('modifier', 'regex_replace', 'material/material_supplier_js.tpl', 685, false),)), $this); ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_for_pricing.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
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
	extra[1][6]='size="10" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis']; ?>
" readonly';
	extra[1][8]='size="10" value="<?php echo $this->_tpl_vars['info_arr']['fix_costBasis_unit']; ?>
" readonly';
	extra[1][9]='size="10"';
	extra[1][10]='size="10"';
	
	 
function submitIngForm()
{
	document.frmIngredient.mode.value="editIng";
	document.frmIngredient.submit();
}

/********************   end of material ingrd   ************************/
/************************  for pricing information  *********************/
	
	

 function checkVar(i,c1,tableindex)
	{
	 if(tableindex==1){
		switch(i)
		{
		      case 5:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['leadtime'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 7:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['cost_basis'],'return' => 'yes','index' => $this->_tpl_vars['info_arr']['fix_costBasis_unit'],'extra' => "onchange=\"show_unit_in_td(this.value,3,'+(obj.rows.length-1)+')\" disabled")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
				break;
		}	
		}	
	if(tableindex==2){
		switch(i)
		{
		      case 0:
			  
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'item','var' => $this->_tpl_vars['indredient'],'extra' => 'onchange="check_same_val(obj.rows.length-1);"','return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 4:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_state.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'extra' => 'onchange="get_assay_info(obj.rows.length-1);"','field' => 'name','var' => $this->_tpl_vars['states'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
				
				break;
		}	
		}	
		
       if(tableindex==3){
		switch(i)
		{
		      case 0:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['test_type'],'extra' => "onChange=\"insertRow('+tableindex+');getExtension(this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
		    case 1:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'test_name','var' => $this->_tpl_vars['test_name'],'extra' => "style=\"width:270px;\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
		}	
		}
	}

	function sow_add_div()
			{
					  document.getElementById("addrow").style.display="none";
					  document.getElementById("tabbody3").style.display="block";
					  document.getElementById("add_row").value=1;
					  var from_date="";
					  var to_date="";
					  for(i=0;i<=document.getElementById("prev_row_value").value;i++)
					  {
					  if(document.getElementById("cost_from_edit"+i).value){
					  	if(document.getElementById("cost_from_edit"+i).value > from_date)
					  	{
					  		from_date=document.getElementById("cost_from_edit"+i).value;
					  	}
					  }
					   if(document.getElementById("cost_to_edit"+i).value){
					  	if(document.getElementById("cost_to_edit"+i).value > to_date)
					  	{
					  		to_date=document.getElementById("cost_to_edit"+i).value;
					  	}
					  }
					  }
					  document.getElementById("from1").value=from_date;
					  document.getElementById("to1").value=to_date;
			}
			
function get_prev_date_val(str)
{
//alert(str);
	 var from_date="";
	var to_date="";
	for(i=1;i<=(str);i++)
	  {
	  if(document.getElementById("from"+i).value){
	  	if(document.getElementById("from"+i).value > from_date)
	  	{
	  		from_date=document.getElementById("from"+i).value;
	  	}
	  }
	   if(document.getElementById("to"+i).value){
	  	if(document.getElementById("to"+i).value > to_date)
	  	{
	  		to_date=document.getElementById("to"+i).value;
	  	}
	  }
	  }
	  document.getElementById("from"+str).value=from_date;
	  document.getElementById("to"+str).value=to_date;
	}
		
function submitForm()
{

for(i=0;i<=document.getElementById("prev_row_value").value;i++)
{
  
	if(document.getElementById("minQty_edit"+i).value !="" && document.getElementById("minQty_edit"+i).value)
	{
	
if(document.getElementById("maxQty_edit"+i).value.search(/\S/)!=-1)
{
		if(document.getElementById("maxQty_edit"+i).value <= 0 || isNaN(document.getElementById("maxQty_edit"+i).value))
		{
			alert("Please enter positive number. Enter only digits.");
			document.getElementById("maxQty_edit"+i).value="";
			document.getElementById("maxQty_edit"+i).focus();
			return false;
		}
		if(document.getElementById("minQty_edit"+i).value <= 0 || isNaN(document.getElementById("minQty_edit"+i).value))
		{
			alert("Please enter positive number. Enter only digits.");
			document.getElementById("minQty_edit"+i).value="";
			document.getElementById("minQty_edit"+i).focus();
			return false;
		}else{
			
			split_val=new Array();
			max_val=document.getElementById("maxQty_edit"+i).value;
			split_val=max_val.split(",");
			prev_max='';
			prev_min='';
			arr_length=split_val.length;
			
			for(num=0;num<arr_length;num++)
			{
				prev_max=prev_max+split_val[num];
			}
			max_val=prev_max;
			split_val=new Array();
			min_val=document.getElementById("minQty_edit"+i).value;
			split_val=min_val.split(",");
			arr_length=split_val.length;
			//alert(arr_length);
			for(num=0;num<arr_length;num++)
			{
				prev_min=prev_min+split_val[num];
			}
			min_val=prev_min;
			
			if(Number(max_val) < Number(min_val))
			{
				alert("Maximum quantity must be greater than minimum quantity.");
				document.getElementById("maxQty_edit"+i).value="";
				document.getElementById("maxQty_edit"+i).focus();
				return false;
			}
		}		
}else{
			alert("Please enter a maximum quantity value.");
			document.getElementById("maxQty_edit"+i).focus();
			return false;
			break;
}//  CHECK MAX QTY

if(document.getElementById("lTime_edit"+i).value.search(/\S/)!=-1)
{
	if(isNaN(document.getElementById("lTime_edit"+i).value) || document.getElementById("lTime_edit"+i).value <= 0)
	{
		alert("Please enter a positive value greater than 0(Zero).");
		document.getElementById("lTime_edit"+i).focus();
		document.getElementById("lTime_edit"+i).value="";
		return  false;
		break;
	}
	// INTEGER CHECK IF OF LEAD 
}else{
			alert("Please enter lead time value.");
			document.getElementById("lTime_edit"+i).focus();
			return  false;
			break;
}//  CHECK LEAD TIME

if(document.getElementById("lTimeBasis_edit"+i).value!=0)
{
	// INTEGER CHECK IF OF LEAD TIME BASIS
}else{
			alert("Please enter lead time basis value.");
			document.getElementById("lTimeBasis_edit"+i).focus();
			return  false;
			break;
}//  CHECK LEAD TIME BASIS

//   CHK COST BASIS VALUE
/*
if(document.getElementById("costBasis_edit"+i).value!=0)
{
}else{
			alert("Please select cost basis unit.");
			document.getElementById("costBasis_edit"+i).focus();
			return  false;
			break;
}
*/
//  END OF COST BASIS VALUE
//  CHK COST

if(document.getElementById("cost_edit"+i).value.search(/\S/)!=-1)
{
	if(isNaN(document.getElementById("cost_edit"+i).value) || document.getElementById("cost_edit"+i).value < 0)
	{
		alert("Please enter numeric value or enter positive value.");
		document.getElementById("cost_edit"+i).focus();
		document.getElementById("cost_edit"+i).value="";
		return  false;
		break;
	}// INTEGER CHECK IF
}else{
			alert("Please enter cost per unit.");
			document.getElementById("cost_edit"+i).focus();
			return  false;
			break;
}

// END CHK COST
// PRICE FROM DATE
if(document.getElementById("cost_from_edit"+i).value.search(/\S/)!=-1)
{
	
}else{
			alert("Please select a cost from date from calender.");
			document.getElementById("cost_from_edit"+i).focus();
			return  false;
			break;
}

//END OF PRICE FROM DATE
// COST TO DATE
if(document.getElementById("cost_to_edit"+i).value.search(/\S/)!=-1)
{
	
}else{
			alert("Please select a cost to date from calender.");
			document.getElementById("cost_to_edit"+i).focus();
			return  false;
			break;
}

from_date=document.getElementById("cost_from_edit"+i).value;
to_date=document.getElementById("cost_to_edit"+i).value;

test=check_date(from_date,to_date);

if(test==0)
{
	return false;
}

// END OF COST TO DATE
}else{
	/*  alert("Please enter a minimum quantity value.");
	document.getElementById("minQty_edit"+i).focus();
	return  false;
	break;*/
}// MINIMUM QUANTITY CHECK IF
}
									
if(document.getElementById("add_row").value==1)
{
	obj=document.getElementById("tab3");
	var total_new_row=obj.rows.length-1;
	for($k=1;$k<=total_new_row;$k++)
	{
	if(document.getElementById("minQty"+$k).value.search(/\S/)==-1)
	{
		/*alert("Please enter minimum quantity");
		document.getElementById("minQty"+$k).value="";
		document.getElementById("minQty"+$k).focus();
		return false;*/
	}
		else
{
		
if(document.getElementById("minQty"+$k).value <= 0)
{
	alert("Minimum quantity must be positive value.");
	document.getElementById("minQty"+$k).value="";
	document.getElementById("minQty"+$k).focus();
	return false;
}
if(isNaN(document.getElementById("minQty"+$k).value))
{
	alert("Minimum quantity must be positive number.");
	document.getElementById("minQty"+$k).value="";
	document.getElementById("minQty"+$k).focus();
	return false;
}
if(document.getElementById("maxQty"+$k).value.search(/\S/)==-1)
{
	alert("Please enter maximum quantity");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
}
if(document.getElementById("maxQty"+$k).value < 0)
{
	alert("Please enter positive value");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
}
if(isNaN(document.getElementById("maxQty"+$k).value))
{
	alert("Please enter positive number");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
}
split_val=new Array();
max_val=document.getElementById("maxQty"+$k).value;
split_val=max_val.split(",");
prev_max='';
prev_min='';
arr_length=split_val.length;

for(num=0;num<arr_length;num++)
{
	prev_max=prev_max+split_val[num];
}
//alert(prev_max);
max_val=prev_max;
split_val=new Array();

min_val=document.getElementById("minQty"+$k).value;
split_val=min_val.split(",");
arr_length=split_val.length;
//alert(arr_length);
for(num=0;num<arr_length;num++)
{
	prev_min=prev_min+split_val[num];
}
min_val=prev_min;
	
if(Number(max_val) < Number(min_val))
{
	alert("Maximum quantity must be greater than minimum quantity.");
	document.getElementById("maxQty"+$k).value="";
	document.getElementById("maxQty"+$k).focus();
	return false;
}

if(document.getElementById("lTime"+$k).value.search(/\S/)==-1)
{
	alert("Please enter lead time.");
	document.getElementById("lTime"+$k).value="";
	document.getElementById("lTime"+$k).focus();
	return false;
}else{
	if(isNaN(document.getElementById("lTime"+$k).value) || document.getElementById("lTime"+$k).value <= 0)
	{
		alert("Lead time must be numeric or positive number greater than 0(Zero).");
		document.getElementById("lTime"+$k).value="";
		document.getElementById("lTime"+$k).focus();
		return false;
	}
}
if(document.getElementById("lTimeBasis"+$k).value.search(/\S/)==-1)
{
	alert("Please select lead time basis.");
	document.getElementById("lTimeBasis"+$k).value="";
	document.getElementById("lTimeBasis"+$k).focus();
	return false;
}else{
	if(document.getElementById("lTimeBasis"+$k).value==0)
	{
		alert("Please select lead time basis");
		document.getElementById("lTimeBasis"+$k).value="";
		document.getElementById("lTimeBasis"+$k).focus();
		return false;
	}
}
if(document.getElementById("costBasis"+$k).value.search(/\S/)==-1)
{
	alert("Please select cost basis unit.");
	document.getElementById("costBasis"+$k).value="";
	document.getElementById("costBasis"+$k).focus();
	return false;
}else{
	if(document.getElementById("costBasis"+$k).value==0)
	{
		alert("Please select cost basis unit");
		document.getElementById("costBasis"+$k).value="";
		document.getElementById("costBasis"+$k).focus();
		return false;
	}
}
if(document.getElementById("cost"+$k).value.search(/\S/)==-1)
{
	alert("Please enter cost .");
	document.getElementById("cost"+$k).value="";
	document.getElementById("cost"+$k).focus();
	return false;
}else{
	if(isNaN(document.getElementById("cost"+$k).value) || document.getElementById("cost"+$k).value < 0)
	{
		alert("Enter cost value in numeric or enter positive value.");
		document.getElementById("cost"+$k).value="";
		document.getElementById("cost"+$k).focus();
		return false;
	}
}

if(document.getElementById("from"+$k).value.search(/\S/)==-1)
{
	alert("Please select pricing information starting date .");
	document.getElementById("from"+$k).value="";
	document.getElementById("from"+$k).focus();
	return false;
}
if(document.getElementById("to"+$k).value.search(/\S/)==-1)
{
	alert("Please select pricing information end date .");
	document.getElementById("to"+$k).value="";
	document.getElementById("to"+$k).focus();
	return false;
}
from_date=document.getElementById("from"+$k).value;
to_date=document.getElementById("to"+$k).value;
//test=check_date(from_date,to_date);
if(test==0)
{
	return false;
}
}
											 }//  END OF INCRIMENT ROW FOR LOOP
}

	document.frmPricing.mode.value="editPricing";
	document.frmPricing.submit();

}// END OF SUBMIT FUNCTUION

		
	//++++++++++++++++++++++++++++++++++   COMMA EXPLODE FUNCTION IN NUMBER	
	function explode_comma(explode_val)
	{
		split_val=new Array();
		max_val=explode_val;
		split_val=max_val.split(",");
		prev_max=0;
		prev_min=0;
		arr_length=split_val.length;
		
		for(num2=0;num2<arr_length;num2++)
		{
			prev_max=prev_max+split_val[num2];
		}
		return prev_max;
	}
	//++++++++++++++++++++++++++++++++++  END OF COMMA EXPLODE FUNCTION  

	/***********************************SHOE UNITS IN TD*********/
	function show_unit_in_td(str,tab_id,row_no)
	{
		if(tab_id=="10")
		{
			<?php $_from = $this->_tpl_vars['cost_basis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['unit_basis']):
?>
				if(str==<?php echo $this->_tpl_vars['unit_basis']['id']; ?>
)
				{
						document.getElementById("min_unit_edit"+row_no).value="<?php echo $this->_tpl_vars['unit_basis']['name']; ?>
";
						document.getElementById("max_unit_edit"+row_no).value="<?php echo $this->_tpl_vars['unit_basis']['name']; ?>
";
				}
			<?php endforeach; endif; unset($_from); ?>
		}
		if(tab_id=="3")
		{
			<?php $_from = $this->_tpl_vars['cost_basis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['unit_basis']):
?>
				if(str==<?php echo $this->_tpl_vars['unit_basis']['id']; ?>
)
				{
						document.getElementById("min_unit"+row_no).value="<?php echo $this->_tpl_vars['unit_basis']['name']; ?>
";
						document.getElementById("max_unit"+row_no).value="<?php echo $this->_tpl_vars['unit_basis']['name']; ?>
";
				}
			<?php endforeach; endif; unset($_from); ?>
		}
		//obj=document.getElementById("tab10");
		//alert(obj);
	}
/***************************  for pricing information  *****************/


 function onReadyState() 
	{
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{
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
			{
				if(content > 0)
				{
					alert("This vendor corresponding to this material already exists.");
					
					document.getElementById("material1").value=0;
					document.getElementById("describe_supplier").value="";
					document.getElementById("strength_unit1").value=0;
					document.getElementById("strength_unit").value=0;
					return false;
				}
			}
			
     	}
	}
function chk_same_record()
	{
		sendRequest("../ajax/material_ajax.php","vendor_id="+document.getElementById("vendor_mat").value+"&material_id="+document.getElementById("material1").value+"&topic=chk_mat_ven","POST");
	}
function get_vendore_related_material()
{
        var xmlhttp;
        if (window.XMLHttpRequest)
          {// code for IE7+, Firefox, Chrome, Opera, Safari
          xmlhttp=new XMLHttpRequest();
          }
        else
          {// code for IE6, IE5
          xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
          }
        xmlhttp.onreadystatechange=function()
          {
          if (xmlhttp.readyState==4 && xmlhttp.status==200)
            {
                data=xmlhttp.responseText;
                document.getElementById("material_copy_vendore").innerHTML=data;
              
            }
          }
        xmlhttp.open("POST","../ajax/material_ajax.php?"+"material_id="+document.getElementById("material1").value+"&topic=chk_ven_related_mat",true);
        xmlhttp.send();
}
function material_info()
	{
	
			<?php $_from = $this->_tpl_vars['material']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['material_name']):
?>
			    
				mat_id="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['material_name']['id'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')))) ? $this->_run_mod_handler('trim', true, $_tmp) : trim($_tmp)); ?>
";
				if(mat_id)
				{
				actual_val=document.getElementById("material1").value;
				
				if (mat_id == actual_val)
				{
					document.getElementById("strength1").value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['material_name']['mat_strength'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')))) ? $this->_run_mod_handler('trim', true, $_tmp) : trim($_tmp)); ?>
";
					document.getElementById("sdescription1").value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['material_name']['descr'])) ? $this->_run_mod_handler('regex_replace', true, $_tmp, "/[\r\t\n]/", ' ') : smarty_modifier_regex_replace($_tmp, "/[\r\t\n]/", ' ')))) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
"; 
					document.getElementById("strength_unit1").value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['material_name']['strength_unit'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')))) ? $this->_run_mod_handler('trim', true, $_tmp) : trim($_tmp)); ?>
";
					document.getElementById("strength_unit").value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['material_name']['strength_unit'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')))) ? $this->_run_mod_handler('trim', true, $_tmp) : trim($_tmp)); ?>
";
				}
				}
			 
			<?php endforeach; endif; unset($_from); ?>
			actual_vendor_id=document.getElementById("vendor_mat").value;
			
			<?php $_from = $this->_tpl_vars['vendor']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['vendor_rs']):
?>
					
					ven_id=<?php echo $this->_tpl_vars['vendor_rs']['id']; ?>

					if (actual_vendor_id == ven_id)
					{
						document.getElementById("describe_supplier").value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['vendor_rs']['vendor_name'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')))) ? $this->_run_mod_handler('trim', true, $_tmp) : trim($_tmp)); ?>
";
					}
			<?php endforeach; endif; unset($_from); ?>
			mat_id=document.getElementById("material1").value;
			
			str = "<select name='fix_unit' id='fix_unit'>";
			
			<?php $_from = $this->_tpl_vars['material_costBasis_unit']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['select_costBasis_unit']):
?>
				if(<?php echo $this->_tpl_vars['select_costBasis_unit']['mmid']; ?>
 == mat_id)
				{
					str = str+"<option value='<?php echo $this->_tpl_vars['select_costBasis_unit']['cmid']; ?>
'><?php echo $this->_tpl_vars['select_costBasis_unit']['name']; ?>
</option>";
				
				}
			<?php endforeach; endif; unset($_from); ?>
			str=str+"</select>";
			
			document.getElementById("material_unit").innerHTML=str;
	}
function show_text_box()
{
	
	if(document.getElementById("is_same_vendor2").checked == true)
	{
		document.getElementById("show_text_box").style.display="block";
	}
	if(document.getElementById("is_same_vendor1").checked == true)
	{
		document.getElementById("show_text_box").style.display="none";
	}
}
function show_text_box2()
{
	
	if(document.getElementById("is_same_vendor_item2").checked == true)
	{
		document.getElementById("show_text_box2").style.display="block";
	}
	if(document.getElementById("is_same_vendor_item1").checked == true)
	{
		document.getElementById("show_text_box2").style.display="none";
	}
}
function vendor_popup()
{
	window.open("vendor_popup.php","Ratting","width=550,height=400,left=150,top=200,toolbar=0,status=0,");
}
function SubmitTheForm()
	{
	   if(document.getElementById("material1").value==0)
		 {
		 	alert("Please select a material");
			document.getElementById("material1").focus();
			return false;
		 }
                 
            cost_basis=document.getElementById("matCostBasis").value;
            
            if(cost_basis=="")
            {
                alert("Please provide cost basis information");
                document.getElementById("matCostBasis").focus();
                return false;
            }
            
            if(isNaN(cost_basis))
            {
                alert("Please provide numeric value cost basis.");
                document.getElementById("matCostBasis").value="";
                document.getElementById("matCostBasis").focus();
                return false;
            }
            
	   /******For Checking qc an non qc material*********/
		var fieldCount=document.frmVMgeneral.elements.length;
		var fieldChecked=1;
	
		for(var i=0;i<fieldCount;i++)
		{
			if(document.frmVMgeneral.elements[i].name=="qc_mat" && document.frmVMgeneral.elements[i].type=="radio")
			{
				if(document.frmVMgeneral.elements[i].checked==true)
				{
					fieldChecked++;
				}
			}
		}
	
		if(fieldChecked==1)
		{
			alert("Please select material type");
			return false;		
		}
	/******For Checking qc an non qc material*********/

		document.frmVMgeneral.mode.value="add";
		document.frmVMgeneral.submit();
	
	}
function SubmitEditForm()
{
        cost_basis=document.getElementById("matCostBasis").value;
        if(cost_basis=="")
        {
            alert("Please provide cost basis information");
            document.getElementById("matCostBasis").focus();
            return false;
        }
        else if(isNaN(cost_basis))
        {
            alert("Please provide numeric value cost basis.");
            document.getElementById("matCostBasis").value="";
            document.getElementById("matCostBasis").focus();
            return false;
        }
        else
        {
	document.frmVMgeneral.mode.value="edit";
	document.frmVMgeneral.submit();
        }
}
function check_same_val(val)
	{
		checked_val=document.getElementById("ingradient_id"+val).value;
		obj=document.getElementById("tab5");
		for(ln=1;ln<=obj.rows.length-1;ln++)
		{
			if(val!=ln)
			{
				if(document.getElementById("ingradient_id"+ln).value==checked_val)
				{
					alert("Please do not select same Ingredient.");
					document.getElementById("ingradient_id"+val).value=0;
					return false;
				}
			}
		}
	}
function delete_image()
{
   document.frmVMgeneral.mode.value="delete-material-image";
   document.frmVMgeneral.submit();

}
function active_pdf(str)
		    {
			  if(document.getElementById("radActive"+str).checked==true)
			   {
			     // alert(str);
				 document.frmbACKLABEL.active_id.value=str;
				 document.frmbACKLABEL.mode.value="activePdf";
				 document.frmbACKLABEL.submit();
			   }
			}
function getExtension(cat_val,row_id)
	{
        
		obj=document.getElementById("tab5");
		i=row_id;
		str = '<select name="test_name'+i+'" onchange="get_spec_val(this.value);" style="width:270px">';
		<?php $_from = $this->_tpl_vars['test_name']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['f']):
?>
		
			if(cat_val==<?php echo $this->_tpl_vars['f']['ttmtid']; ?>
)
			{
			    
				app='<option value="<?php echo $this->_tpl_vars['f']['tmid']; ?>
"><?php echo $this->_tpl_vars['f']['ttmname']; ?>
</option>';
				str=str+app;
			}
		<?php endforeach; endif; unset($_from); ?>
		str=str+'</select>';
		//alert(str);
		obj.rows[i].cells[1].innerHTML=str;
		
	}
function delete_record()
{
 <?php if ($this->_tpl_vars['po_assigned'] == '1'): ?>
  alert("Can't delete this material vendor record as it is already assigned to PO(s).");
 <?php else: ?>
  conf=confirm("Are you sure to delete this vendor material record.");  
  if(conf==true)
   {
     document.getElementById("mode").value="delete_record";
     document.frmVMgeneral.submit();
   }
 
 <?php endif; ?>

}
function submitTestForm()
{
    
    document.frmTest.submit();
}	
</script>
