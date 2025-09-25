<?php /* Smarty version 2.6.18, created on 2016-06-06 16:02:10
         compiled from shipments/material_receive.tpl */ ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => "js/tooltip_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/common_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script type="text/javascript" src="<?php echo $this->_config[0]['vars']['js_tabmenu_path']; ?>
/tabcontent.js"></script>
<script type="text/javascript">

function calculate_total_good_qty(val)
{
  document.getElementById("totGoodQty").value=Number(document.getElementById("txtGoodPkgs").value)*Number(document.getElementById("txtqtyPkgs").value);
calculate_qty_val();
}
function get_weight(val)
{
	val=document.getElementById("good_full_weight").value;
	if(val > 0){
		<?php $_from = $this->_tpl_vars['costbasis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['js1']):
?>
			if(val==<?php echo $this->_tpl_vars['js1']['id']; ?>
)
			 var unit_name="<?php echo $this->_tpl_vars['js1']['name']; ?>
";
		<?php endforeach; endif; unset($_from); ?>
		inn_val=(Number(document.getElementById("txtGoodPkgs").value)*Number(document.getElementById("totGoodQtyweight").value))+" "+unit_name;
		if(inn_val=="NaN")
			document.getElementById("txtGoodWeight").value=0;
		else
			document.getElementById("txtGoodWeight").value=inn_val;
		calculate_qty_val();
	}
}
function calculate_total_good_qty1(val)
{
  document.getElementById("totGoodQty1").value=Number(document.getElementById("txtGoodPkgs1").value)*Number(document.getElementById("txtqtyPkgs1").value);
calculate_qty_val();
}
function get_weight1(val)
{
	val=document.getElementById("good_full_weight1").value;
	if(val){
		<?php $_from = $this->_tpl_vars['costbasis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['js1']):
?>
			if(val==<?php echo $this->_tpl_vars['js1']['id']; ?>
)
			 var unit_name="<?php echo $this->_tpl_vars['js1']['name']; ?>
";
		<?php endforeach; endif; unset($_from); ?>
		inn_val=(document.getElementById("txtGoodPkgs1").value*Number(document.getElementById("totGoodQtyweight1").value))+" "+unit_name;
		if(inn_val=="NaN")
			document.getElementById("txtGoodWeight1").value=0;
		else
			document.getElementById("txtGoodWeight1").value=inn_val;
		calculate_qty_val();
	}
}
function calculate_total_damaged_qty(val)
{
  document.getElementById("totDamagedQty").value=Number(document.getElementById("txtDMPkgs").value)*Number(document.getElementById("txtqtyPkgs_damaged").value);
calculate_qty_val();
}
function get_weight_damaged(val)
{
	val=document.getElementById("damaged_full_weight").value;
	if(val){
		<?php $_from = $this->_tpl_vars['costbasis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['js1']):
?>
			if(val==<?php echo $this->_tpl_vars['js1']['id']; ?>
)
			 var unit_name="<?php echo $this->_tpl_vars['js1']['name']; ?>
";
		<?php endforeach; endif; unset($_from); ?>
		inn_val=(document.getElementById("txtDMPkgs").value*Number(document.getElementById("totDamagedQtyweight").value))+" "+unit_name;
		if(inn_val=="NaN")
			document.getElementById("txtDamagedWeight").value=0;
		else
			document.getElementById("txtDamagedWeight").value=inn_val;
		calculate_qty_val();
	}
}
function calculate_total_damaged_qty1(val)
{
  document.getElementById("totDamagedQty1").value=Number(document.getElementById("txtDMPkgs1").value)*Number(document.getElementById("txtqtyPkgs_damaged1").value);
calculate_qty_val();
}
function get_weight_damaged1(val)
{
	val=document.getElementById("damaged_full_weight1").value;
	if(val){
		<?php $_from = $this->_tpl_vars['costbasis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['js1']):
?>
			if(val==<?php echo $this->_tpl_vars['js1']['id']; ?>
)
			 var unit_name="<?php echo $this->_tpl_vars['js1']['name']; ?>
";
		<?php endforeach; endif; unset($_from); ?>
		inn_val=(document.getElementById("txtDMPkgs1").value*Number(document.getElementById("totDamagedQtyweight1").value))+" "+unit_name;
		if(inn_val=="NaN")
			document.getElementById("txtDamagedWeight1").value=0;
		else
			document.getElementById("txtDamagedWeight1").value=inn_val;
		calculate_qty_val();
	}
}
function calculate_qty_val()
{
	val_rec=Number(document.getElementById("totGoodQty").value)+Number(document.getElementById("totGoodQty1").value)+Number(document.getElementById("totDamagedQty").value)+Number(document.getElementById("totDamagedQty1").value);
	document.getElementById("txtTotalRecQty").value=val_rec;
	document.getElementById("txtQtyAcc").value=Number(document.getElementById("txtTotalRecQty").value)-Number(document.getElementById("txtTotalRegQty").value);
	
	var prev_remaining_qty=document.getElementById("prev_remaining_qty").value;


	if(prev_remaining_qty>0)
	{
		remain_val=Number(prev_remaining_qty)-Number(document.getElementById("txtQtyAcc").value);
	}
	else
	{
		remain_val=Number(document.getElementById("txtTotal_po_qty").value)-Number(document.getElementById("txtQtyAcc").value);
	}


	if(remain_val <= 0)
	{
		document.getElementById("remain_qty").value="0";
	}
	else
	{
		document.getElementById("remain_qty").value=parseInt(remain_val);
	}
}



function calculate_rejected_val(val,obj,destination,qty,row_name)
{
	if(document.getElementById(qty).value=="" || document.getElementById(qty).value==0)
	{
		 alert("Please enter qty per package.");
		 document.getElementById(destination).value=0;
		 document.getElementById(qty).focus();
		 return false;
	}else{
	
	if(val>document.getElementById(obj).value)
	{
		alert("Your maximum number of packages for this row is "+document.getElementById(obj).value+". Please enter no of package rejected lessthan or equals to "+document.getElementById(obj).value);
	    document.getElementById(destination).value=0;
	
	}
	val_reg1=Number(document.getElementById("txtqtyPkgs").value)*Number(document.getElementById("good_rejected").value)+Number(document.getElementById("txtqtyPkgs1").value)*Number(document.getElementById("good_rejected1").value)+Number(document.getElementById("txtqtyPkgs_damaged").value)*Number(document.getElementById("damaged_rejected").value)+Number(document.getElementById("txtqtyPkgs_damaged1").value)*Number(document.getElementById("damaged_rejected1").value);
	
	//val_reg2=Number(document.getElementById("good_rejected").value)+++;
	document.getElementById("txtTotalRegQty").value=val_reg1;
	document.getElementById("txtQtyAcc").value=Number(document.getElementById("txtTotalRecQty").value)-Number(document.getElementById("txtTotalRegQty").value);

	var prev_remaining_qty=document.getElementById("prev_remaining_qty").value;
	
		if(prev_remaining_qty>0)
		{
			remain_val=Number(prev_remaining_qty)-Number(document.getElementById("txtQtyAcc").value);
		}
		else
		{
			remain_val=Number(document.getElementById("txtTotal_po_qty").value)-Number(document.getElementById("txtQtyAcc").value);
		}
	
	
		if(remain_val <= 0)
		{
			document.getElementById("remain_qty").value="0";
		}
		else
		{
			document.getElementById("remain_qty").value=parseInt(remain_val);
		}
	}
}




function calculate_no_of_pkges(val,txt_id2,txt_id1,row_name)
{
	document.getElementById(txt_id2).value=Number(document.getElementById(txt_id1).value)*Number(val);
	calculate_total_good_qty(document.getElementById("txtqtyPkgs").value);
	calculate_total_good_qty1(document.getElementById("txtqtyPkgs1").value);
	get_weight(document.getElementById("good_full_weight").value);
	get_weight1(document.getElementById("good_full_weight1").value);
	calculate_total_damaged_qty(document.getElementById("txtqtyPkgs_damaged").value);
	calculate_total_damaged_qty1(document.getElementById("txtqtyPkgs_damaged1").value);
	get_weight_damaged(document.getElementById("damaged_full_weight").value);
	get_weight_damaged1(document.getElementById("damaged_full_weight1").value);
	calculate_qty_val();

	/******************************new added on 14/03/2011***************/
	var row_name_array=row_name.split("_");
	if(row_name_array[0]=='good' && row_name_array[1]=='full')
	{
		var good_rejected=document.getElementById("good_rejected").value;
		calculate_rejected_val(good_rejected,'txtGoodPkgs','good_rejected','txtqtyPkgs');
	}
	else if(row_name_array[0]=='good' && row_name_array[1]=='partial')
	{
		var good_rejected1=document.getElementById("good_rejected1").value;
		calculate_rejected_val(good_rejected1,'txtGoodPkgs1','good_rejected1','txtqtyPkgs1');
	}
	else if(row_name_array[0]=='damage' && row_name_array[1]=='full')
	{
		var damaged_rejected=document.getElementById("damaged_rejected").value;
		calculate_rejected_val(damaged_rejected,'txtDamagedPkgs','damaged_rejected','txtqtyPkgs_damaged');
	}
	else if(row_name_array[0]=='damage' && row_name_array[1]=='partial')
	{
		var damaged_rejected1=document.getElementById("damaged_rejected1").value;
		calculate_rejected_val(damaged_rejected1,'txtDamagedPkgs1','damaged_rejected1','txtqtyPkgs_damaged1');
	}
	/*******************************************************************/
	
}
function calculate_sample_exam(val,prev_id,next_id,unit)
{
	if(document.getElementById(prev_id).value=='0' || document.getElementById(prev_id).value=="" || isNaN(document.getElementById(prev_id).value))
	{
		alert("Please enter packages to sample or must be a number");
		document.getElementById(prev_id).focus();
	}else{
		document.getElementById(next_id).value=Number(document.getElementById(prev_id).value)*Number(val);
	}
	/*
	if(document.getElementById(unit).value > 0)
	{
	    <?php $_from = $this->_tpl_vars['costbasis']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['cost']):
?>
		if(<?php echo $this->_tpl_vars['cost']['id']; ?>
==document.getElementById(unit).value)
		document.getElementById(next_id).value=document.getElementById(next_id).value+" "+"<?php echo $this->_tpl_vars['cost']['name']; ?>
";
	    <?php endforeach; endif; unset($_from); ?>
	}*/
}
function set_po_complete12(po_id)
{
     document.getElementById("displaybox-ajax").style.display="block";
     sendRequest("../ajax/material_receive.php","topic=complete_po&po_id="+po_id,"POST");
}
function partial_receive(val,aBox,bBox,cBox)
{
	
	if(isNaN(val)){
		alert("Please enter an Integer number");
	    return false;
	}else{
	
	if(Number(document.getElementById(aBox).value) > 0 && val < document.getElementById(aBox).value)
	{
		document.getElementById(aBox).value=Number(document.getElementById(aBox+"12").value)-Number(val);
		document.getElementById(cBox).value=Number(document.getElementById(aBox).value)*Number(document.getElementById(bBox).value);
		document.getElementById(cBox+"1").value=Number(document.getElementById(aBox+"1").value)*Number(document.getElementById(bBox+"1").value);
		calculate_qty_val();
		
		calculate_total_good_qty(document.getElementById("txtqtyPkgs").value);
		calculate_total_good_qty1(document.getElementById("txtqtyPkgs1").value);
		get_weight(document.getElementById("good_full_weight").value);
		get_weight1(document.getElementById("good_full_weight1").value);
		calculate_total_damaged_qty(document.getElementById("txtqtyPkgs_damaged").value);
		calculate_total_damaged_qty1(document.getElementById("txtqtyPkgs_damaged1").value);
		
		/******************************new added on 14/03/2011***************/
			var row_name_array=row_name.split("_");
			if(row_name_array[0]=='good' && row_name_array[1]=='partial')
			{
				var good_rejected1=document.getElementById("good_rejected1").value;
				calculate_rejected_val(good_rejected1,'txtGoodPkgs1','good_rejected1','txtqtyPkgs1');
			}
			else if(row_name_array[0]=='damage' && row_name_array[1]=='partial')
			{
				var damaged_rejected1=document.getElementById("damaged_rejected1").value;
				calculate_rejected_val(damaged_rejected1,'txtDamagedPkgs1','damaged_rejected1','txtqtyPkgs_damaged1');
			}
		/*******************************************************************/
	}
	if(val == 0 && val == "")
	{
		document.getElementById(aBox).value=Number(document.getElementById(aBox+"12").value);
		document.getElementById(cBox).value=Number(document.getElementById(aBox).value)*Number(document.getElementById(bBox).value);
		calculate_qty_val();
		
		calculate_total_good_qty(document.getElementById("txtqtyPkgs").value);
		calculate_total_good_qty1(document.getElementById("txtqtyPkgs1").value);
		get_weight(document.getElementById("good_full_weight").value);
		get_weight1(document.getElementById("good_full_weight1").value);
		calculate_total_damaged_qty(document.getElementById("txtqtyPkgs_damaged").value);
		calculate_total_damaged_qty1(document.getElementById("txtqtyPkgs_damaged1").value);
		
		/******************************new added on 14/03/2011***************/
		var row_name_array=row_name.split("_");
		if(row_name_array[0]=='good' && row_name_array[1]=='partial')
		{
			var good_rejected1=document.getElementById("good_rejected1").value;
			calculate_rejected_val(good_rejected1,'txtGoodPkgs1','good_rejected1','txtqtyPkgs1');
		}
		else if(row_name_array[0]=='damage' && row_name_array[1]=='partial')
		{
			var damaged_rejected1=document.getElementById("damaged_rejected1").value;
			calculate_rejected_val(damaged_rejected1,'txtDamagedPkgs1','damaged_rejected1','txtqtyPkgs_damaged1');
		}
		/*******************************************************************/
		
	}
	}
}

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
		
		var text=xmlDoc.substring(pos+1,len);
		var pos2=text.indexOf('^');
		var n2=text.substring(0,pos2);
		var topic=text.substring(pos2+1,text.length);
		
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		
		if(text==2) 
		{
			  document.getElementById("room1").innerHTML = content;
		}
		if(text==3) 
		{
			  document.getElementById("room2").innerHTML = content;
		}
		if(text==4) 
		{
			  document.getElementById("room3").innerHTML = content;
		}
		if(text==5) 
		{
		      document.getElementById("displaybox-ajax").style.display="none";
			  if(content==0)
			  {
			    alert("One or more material for this purchase order has not been received or partially received. So you can not complete this purchase order now. ");
			  }
			  if(content>0)
			  {
			    
			    document.getElementById("po_id").value=content;
				document.getElementById("mode").value="confirmed_po";
				document.frmbasicinfo.submit();
			  }
		}
		
	}
}
function calculate_val()
{
	var qty=0;
	var i=0;
	<?php unset($this->_sections['foo']);
$this->_sections['foo']['name'] = 'foo';
$this->_sections['foo']['loop'] = is_array($_loop=$this->_tpl_vars['boxInfo']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['foo']['show'] = true;
$this->_sections['foo']['max'] = $this->_sections['foo']['loop'];
$this->_sections['foo']['step'] = 1;
$this->_sections['foo']['start'] = $this->_sections['foo']['step'] > 0 ? 0 : $this->_sections['foo']['loop']-1;
if ($this->_sections['foo']['show']) {
    $this->_sections['foo']['total'] = $this->_sections['foo']['loop'];
    if ($this->_sections['foo']['total'] == 0)
        $this->_sections['foo']['show'] = false;
} else
    $this->_sections['foo']['total'] = 0;
if ($this->_sections['foo']['show']):

            for ($this->_sections['foo']['index'] = $this->_sections['foo']['start'], $this->_sections['foo']['iteration'] = 1;
                 $this->_sections['foo']['iteration'] <= $this->_sections['foo']['total'];
                 $this->_sections['foo']['index'] += $this->_sections['foo']['step'], $this->_sections['foo']['iteration']++):
$this->_sections['foo']['rownum'] = $this->_sections['foo']['iteration'];
$this->_sections['foo']['index_prev'] = $this->_sections['foo']['index'] - $this->_sections['foo']['step'];
$this->_sections['foo']['index_next'] = $this->_sections['foo']['index'] + $this->_sections['foo']['step'];
$this->_sections['foo']['first']      = ($this->_sections['foo']['iteration'] == 1);
$this->_sections['foo']['last']       = ($this->_sections['foo']['iteration'] == $this->_sections['foo']['total']);
?> 
				//alert("<?php echo $this->_sections['foo']['index']; ?>
");
				qty+=Number(document.getElementById("qty<?php echo $this->_sections['foo']['index']; ?>
").value);
				i+=1;
	<?php endfor; endif; ?>
	var j=i;
	if(qty > document.getElementById("qty_ordered").value)
	{
	   //alert("Total Quantity is grater than ordered quentity. ");
	}
	var val=Math.sqrt(qty);
	//document.getElementById("total_qty_received").innerHTML=qty;
	document.getElementById("txtTotalQtyRec").value=qty;
	remain_val=Number(document.getElementById("qty_ordered").value)-Number(qty);
	if(remain_val > 0)
		document.getElementById("txtRemainQty").value=Number(document.getElementById("qty_ordered").value)-Number(qty);
	else
		document.getElementById("txtRemainQty").value=0;
	/*}*/
	for(i=0;i<=j;i++)
	{
	   if(Math.sqrt(document.getElementById("qty"+i).value) < 90 && document.getElementById("qty"+i).value!=0)
	   {
	     document.getElementById("qtysampled"+i).value=Math.round(Math.sqrt(document.getElementById("qty"+i).value));
		}else {
		   document.getElementById("qtysampled"+i).value=90;
		}
	}
}
function get_ajax_result(str,str1,str2)
 {
	sendRequest("../ajax/ajax_room.php","topic=get_selected_result&room="+str+"&racks="+str1+"&shelf="+str2,"POST");
}
function chk_validation()
{

 if(document.getElementById("conforms_y").checked==false && document.getElementById("conforms_n").checked==false)
 {
 	alert("Please select yes or no of product conforms to description");
 	document.getElementById("conforms_y").focus();
 	return false;
 }


if((document.getElementById("specific_gravity").value == 0 && document.getElementById("conversion_factor").value == 0) 
|| 
(document.getElementById("specific_gravity").value != 0 && document.getElementById("conversion_factor").value != 0)){
    alert("Both of the Specific Gravity and Conversion Factor should not be zero or non-zero. Please put value of either Specific Gravity or Conversion Factor");
    document.getElementById("specific_gravity").focus();
    return false;
}


if(document.getElementById("mode").value == "add" && document.getElementById("txtTotalRecQty").value <= Number(Number(document.getElementById("txtTotal_po_qty").value) / 2 ) ){
      var res = confirm("Quantity received is less than or equals to 50% of the quantity ordered. Click Ok to save, or Cancel to edit the quantity");
      if(!res){
	  return false;
      }
}


if(document.getElementById("mode").value == "add" && document.getElementById("txtTotalRecQty").value >= Number(Number(document.getElementById("txtTotal_po_qty").value) +Number(Number(document.getElementById("txtTotal_po_qty").value) / 2 )) ){
      var res = confirm("Quantity received is greater than or equals to 150% of the quantity ordered. Click Ok to save, or Cancel to edit the quantity");
      if(!res){
	  return false;
      }
}



 /*if(document.getElementById("mfgDate").value=="" || document.getElementById("mfgDate").value==0)
 {
 	alert("Please enter date of mfg.");
 	document.getElementById("mfgDate").focus();
 	return false;
 }
 if(document.getElementById("exp_date").value=="" || document.getElementById("exp_date").value==0)
 {
 	alert("Please enter date of exp.");
 	document.getElementById("exp_date").focus();
 	return false;
 }
 test1=timeDifference_1("mfgDate","exp_date");
	//alert(test1)
	
	if(test1 > 0)
	{
	    alert("Exp date must be greater than mfg date");
	    document.getElementById("exp_date").value="";
	    document.getElementById("exp_date").focus();
		return false;
	}*/
 /*if(document.getElementById("exp_date").value < document.getElementById("mfgDate").value)
 {
 	alert("Date of mfg. must be less than date of exp.");
 	document.getElementById("exp_date").focus();
 	return false;
 }*/
 /*if(document.getElementById("lotno").value=="" || document.getElementById("lotno").value==0)
 {
 	alert("Please enter lot number.");
 	document.getElementById("lotno").focus();
 	return false;
 }*/
 if(document.getElementById("totGoodBox").value > 0)
 {
 	if(document.getElementById("txtPkgs").value == 0 || document.getElementById("txtPkgs").value=="")
	{
		alert("Please enter number of packages per box of GOOD boxes");
		document.getElementById("txtPkgs").focus();
		return false;
	}else{
		if(document.getElementById("txtqtyPkgs").value == 0 || document.getElementById("txtqtyPkgs").value=="")
		{
			alert("Please enter qty per package of GOOD boxes");
			document.getElementById("txtqtyPkgs").focus();
			return false;
		}else{
			if(document.getElementById("totGoodQtyweight").value == 0 || document.getElementById("totGoodQtyweight").value=="")
			{
				alert("Please enter weight per package of GOOD boxes");
				document.getElementById("totGoodQtyweight").focus();
				return false;
			}
			if(document.getElementById("good_full_weight").value == 0)
			{
				alert("Please enter unit of GOOD boxes");
				document.getElementById("good_full_weight").focus();
				return false;
			}
			
			if(document.getElementById("totGoodBox1").value==0 || document.getElementById("totGoodBox1").value=="" || document.getElementById("totGoodBox1").value=="NaN" || document.getElementById("totGoodBox1").value=="undefined")
			 {
			 
			 }else{
			 if(validatePosInt("totGoodBox1")==0)
			    {
			    	alert("Please enter integer positive number. ");
			    	document.getElementById("totGoodBox1").focus();
			    	return false;
			    }
			 
			 }
			 
			
			
			if(document.getElementById("totGoodQty1").value==0 || document.getElementById("totGoodQty1").value=="" || document.getElementById("totGoodQty1").value=="NaN" || document.getElementById("totGoodQty1").value=="undefined")
			{
			
			}else{
				if(document.getElementById("totGoodQtyweight1").value == 0 || document.getElementById("totGoodQtyweight").value=="")
				{
					alert("Please enter weight per package of GOOD partial boxes");
					document.getElementById("totGoodQtyweight1").focus();
					return false;
				}
				if(document.getElementById("good_full_weight1").value == 0)
				{
					alert("Please enter unit of GOOD partial boxes");
					document.getElementById("good_full_weight1").focus();
					return false;
				}
			}
			
			
		}
	}
 }
/* if(document.getElementById("location_room").value==0)
   {
		alert("Please select room number.");
		
		document.getElementById("location_room").focus();
		return false;
   }
  
 if(document.getElementById("rack").value==0)
   {
		alert("Please select rack number.");
		
		document.getElementById("rack").focus();
		return false;
   }
 if(document.getElementById("shelf").value==0)
   {
		alert("Please select shelf number.");
		
		document.getElementById("shelf").focus();
		return false;
   }*/
   		
                document.frmbasicinfo.submit();
		//return true;
}
function show_cask_div(str)
{
	document.getElementById("cask"+str).style.display="block";
	document.getElementById("plus"+str).style.display="none";
	document.getElementById("minus"+str).style.display="block";
}
function hide_div(str)
{
	document.getElementById("cask"+str).style.display="none";
	document.getElementById("plus"+str).style.display="block";
	document.getElementById("minus"+str).style.display="none";
}
function get_cask_info(no_of_cask,str)
{
	if(document.getElementById("txtCask"+str).value>20)
	{
		alert("Number of casks must not be grater than 20.");
		document.getElementById("txtCask"+str).value="";
		 document.getElementById("InfoCask"+str).style.display="none";
		document.getElementById("txtCask"+str).focus();
		return false;
	}else{
			inn='<fieldset><legend>Cask Condition</legend><table align="center">';
			for(j=1;j<=Number(no_of_cask);j++){
					num=String(str)+j;
					str1=Number(str);
					inn=inn+'<tr><td valign="top">Cask'+j+'<input type="hidden" id="cask_name'+num+'" name="cask_name'+num+'" value="Cask'+j+'"></td>';
					inn=inn+'<td valign="top"><select name="Cask_cond'+num+'" id="Cask_cond'+num+'" onchange="javascript: calculate_cask_val('+str1+','+num+');active_box(this.value,'+j+');"><option value="Good" >  Good  </option><option value="Damaged">  Damaged  </option> </select></td>';
					inn=inn+'<td valign="top">Qty</td><td valign="top"><input type="text" name="txtQty'+num+'" id="txtQty'+num+'" size="10" onkeyup="calculate_cask_val('+str1+','+num+');"></td>';
			 }
			  inn=inn+'</table>';
			  document.getElementById("InfoCask"+str).innerHTML=inn;
	 }
}
function calculate_cask_val(txt_no,cask_qty_no)
{
  	
	
	if(document.getElementById("Cask_cond"+cask_qty_no).value=="Good"){
		val=document.getElementById("txtOriginal_row_nocask"+txt_no).value;
		var total_val=0;
		
		loop_val=Number(document.getElementById("txtCask"+txt_no).value);
		for(num=1;num<=loop_val;num++)
		{
			vari=txt_no+String(num);
			total_val=total_val+Number(document.getElementById("txtQty"+vari).value);
		}
		
		document.getElementById("qty"+val).value=total_val;
		calculate_val();
	}else{
		document.getElementById("txtQty"+cask_qty_no).value=0;
		val=document.getElementById("txtOriginal_row_nocask"+txt_no).value;
		var total_val=0;
		
		loop_val=Number(document.getElementById("txtCask"+txt_no).value);
		for(num=1;num<=loop_val;num++)
		{
			vari=txt_no+String(num);
			total_val=total_val+Number(document.getElementById("txtQty"+vari).value);
		}
		
		document.getElementById("qty"+val).value=total_val;
		calculate_val();
	}
}
function final_receive()
{
	if(document.getElementById("check_qc").value=="N")
	{
		conf=confirm("Quality Check is not applicable for this material. This action will release accepted material quantity into production inventory. Would you like to do that now?");
		if(conf==true)
		{
				document.getElementById("mode").value="final_receive";
				document.frmbasicinfo.submit();
		}else{
				
				return false;
		}
	}else{
		document.getElementById("mode").value="final_receive";
		document.frmbasicinfo.submit();
	}
}
function set_po_complete(po_id)
{
	
		document.getElementById("po_id").value=po_id;
		document.getElementById("mode").value="confirmed_po";
		
	
}
function calculate_devided_value(val)
{
    calculated_val=Number(val)/Number(document.getElementById("txtBox_row_count").value);
    //alert(calculated_val);
    
    for(num=0;num<Number(document.getElementById("txtBox_row_count").value);num++)
    {
       document.getElementById("qty"+num).value=calculated_val;
       box_cond_id=document.getElementById("box_cond_id"+num).value;
       number_of_cask=document.getElementById("txtCask"+box_cond_id).value;
       for(num1=1;num1<=Number(number_of_cask);num1++)
       	{
       	  id_val=box_cond_id+num1;
       	  document.getElementById("txtQty"+id_val).value=calculated_val;
       	  
       	}
       	
    }
    remain_val=Number(document.getElementById("qty_ordered").value)-Number(val);
    if(remain_val > 0)
         document.getElementById("txtRemainQty").value=remain_val;
    else
    	 document.getElementById("txtRemainQty").value=0;
    calculate_sample_val();
}
function calculate_sample_val()
{
    var i=0;
	<?php unset($this->_sections['foo']);
$this->_sections['foo']['name'] = 'foo';
$this->_sections['foo']['loop'] = is_array($_loop=$this->_tpl_vars['boxInfo']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['foo']['show'] = true;
$this->_sections['foo']['max'] = $this->_sections['foo']['loop'];
$this->_sections['foo']['step'] = 1;
$this->_sections['foo']['start'] = $this->_sections['foo']['step'] > 0 ? 0 : $this->_sections['foo']['loop']-1;
if ($this->_sections['foo']['show']) {
    $this->_sections['foo']['total'] = $this->_sections['foo']['loop'];
    if ($this->_sections['foo']['total'] == 0)
        $this->_sections['foo']['show'] = false;
} else
    $this->_sections['foo']['total'] = 0;
if ($this->_sections['foo']['show']):

            for ($this->_sections['foo']['index'] = $this->_sections['foo']['start'], $this->_sections['foo']['iteration'] = 1;
                 $this->_sections['foo']['iteration'] <= $this->_sections['foo']['total'];
                 $this->_sections['foo']['index'] += $this->_sections['foo']['step'], $this->_sections['foo']['iteration']++):
$this->_sections['foo']['rownum'] = $this->_sections['foo']['iteration'];
$this->_sections['foo']['index_prev'] = $this->_sections['foo']['index'] - $this->_sections['foo']['step'];
$this->_sections['foo']['index_next'] = $this->_sections['foo']['index'] + $this->_sections['foo']['step'];
$this->_sections['foo']['first']      = ($this->_sections['foo']['iteration'] == 1);
$this->_sections['foo']['last']       = ($this->_sections['foo']['iteration'] == $this->_sections['foo']['total']);
?> 
				//alert("<?php echo $this->_sections['foo']['index']; ?>
");
				//qty+=Number(document.getElementById("qty<?php echo $this->_sections['foo']['index']; ?>
").value);
				i+=1;
	<?php endfor; endif; ?>
	
	var j=i;
  for(i=0;i<=j;i++)
	{
	   if(Math.sqrt(document.getElementById("qty"+i).value) < 90 && document.getElementById("qty"+i).value!=0)
	   {
	     document.getElementById("qtysampled"+i).value=Math.round(Math.sqrt(document.getElementById("qty"+i).value));
		}else {
		   document.getElementById("qtysampled"+i).value=90;
		}
	}
}
</script>
<?php ob_start(); ?>
<table width="100%" height="120" cellpadding="0" cellspacing="0" border="0" >
<tr>
	<td valign="top" align="left">
		<!--<div id="pettabs" class="indentmenu">
		<ul>
			<li><a href="#" rel="dog1" class="selected">Basic</a></li>
			<li><a href="qc.php" target="_blank" >QC</a></li>
			<li><a href="#" rel="dog4">Change History</a></li>
		</ul>
		
		</div>-->
	</td>
</tr>
<tr>
<td valign="top" align="left"  style="border:1px solid gray;padding: 5px; margin-bottom:1em">
	<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "shipments/basic_info.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "shipments/chng_history.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
</td></tr>
</table>
<?php $this->_smarty_vars['capture']['material_receive'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['material_receive'],'title' => $this->_tpl_vars['title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script type="text/javascript">
window.onload = show_hide(5);
</script>