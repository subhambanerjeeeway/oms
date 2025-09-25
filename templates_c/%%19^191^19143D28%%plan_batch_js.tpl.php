<?php /* Smarty version 2.6.18, created on 2020-06-25 06:27:51
         compiled from js/plan_batch_js.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'addslashes', 'js/plan_batch_js.tpl', 34, false),)), $this); ?>
<script language="javascript">
/***************************************** All New Javascript Function ***********************************/
function calculatePercentage(original_value,percentage)
{
	var original_value_percentage =Number((original_value*percentage)/100);
	original_value=Number(original_value)+Number(original_value_percentage);
	return strToNumber(original_value);
}

function forceDownload(fileName)
{
	window.location.href=fileName;
	return false;
}

function strToNumber(str)
{
        str =(str == undefined) ? "0":str.toString();
	var str_number=Number(str.replace(/,/g,''));
	if(str_number%1 == 0)
	return str_number;
	else
	return str_number.toFixed(3);
}

function populateItem(item_type)
{
	var option='';
	option='<select name="item_id_bom" id="item_id_bom" onchange="javascript:enable_disable_dropdown(\'item_id_bom\',\'disable\'); waitAndShowLoadingImage(\'all_bom_info\',\'all_bom\');">';

	if(item_type=='item_name')
	{
		<?php $_from = $this->_tpl_vars['all_item_bom']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['all_item_bom']):
?>
		option +='<option value="<?php echo $this->_tpl_vars['all_item_bom']['id']; ?>
" <?php if ($this->_tpl_vars['basic_info']['item_id'] == $this->_tpl_vars['all_item_bom']['id']): ?>selected<?php endif; ?>><?php echo ((is_array($_tmp=$this->_tpl_vars['all_item_bom']['item'])) ? $this->_run_mod_handler('addslashes', true, $_tmp) : addslashes($_tmp)); ?>
 <?php echo $this->_tpl_vars['all_item_bom']['item_size']; ?>
 <?php echo ((is_array($_tmp=$this->_tpl_vars['all_item_bom']['name'])) ? $this->_run_mod_handler('addslashes', true, $_tmp) : addslashes($_tmp)); ?>
</option>';
		<?php endforeach; endif; unset($_from); ?>
		document.getElementById("selected_type").innerHTML='Item Name :';
	}
	else
	{
		<?php $_from = $this->_tpl_vars['all_item_code']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['all_item_code']):
?>
		option +='<option value="<?php echo $this->_tpl_vars['all_item_code']['id']; ?>
" <?php if ($this->_tpl_vars['basic_info']['item_id'] == $this->_tpl_vars['all_item_code']['id']): ?>selected<?php endif; ?>><?php echo ((is_array($_tmp=$this->_tpl_vars['all_item_code']['item_number'])) ? $this->_run_mod_handler('addslashes', true, $_tmp) : addslashes($_tmp)); ?>
</option>';
		<?php endforeach; endif; unset($_from); ?>

		document.getElementById("selected_type").innerHTML='Item Code :';
	}
	option +='</select>';
	if(item_type=='item_name')
	{
		option +='<span id="item_code_id">&nbsp;</span>&nbsp;&nbsp;';
	}
	else
	{
		option +='<span id="item_code_id" style="display:none;">&nbsp;</span>&nbsp;&nbsp;';	
	}
	option +='&nbsp;&nbsp;<a href="javascript:enable_disable_dropdown(\'item_id_bom\',\'enable\')">Change Item</a>';

	document.getElementById("selected_value").innerHTML=option;
}

function calculate_total_labels()
{
	var label_quantity=Number(document.getElementById("label_quantity").value);
	var label_tolerance=Number(document.getElementById("label_tolerance").value);
	var total_labels=calculatePercentage(label_quantity,label_tolerance);
	document.getElementById("requested_amt").value=total_labels;
}

function clearFieldHideFinalMaterialList()
{
	document.getElementById("item_qty").value='';
	document.getElementById("short_mat_list_id").innerHTML='';
	document.getElementById("all_material").innerHTML='';
}

function cancel_form()
{
    if(document.getElementById('generalNote').value!="")
    {
	if(confirm("Are you sure you want to reject/cancel this batch?")==true)
	{
		document.getElementById("mode").value="cancel";
		document.frmBatch.submit();
		return true;
	}
    }
    else
    {
         alert("Please provide a note for canceling this batch.");
         document.getElementById('generalNote').focus();
         return false;
    }
}

function check_field()
{
	if(document.getElementById("item_id").value==0)
	{
		alert("Please select any item");
		document.getElementById("item_id").focus();
		return false;
	}
	
	if(document.getElementById("item_qty").value=='')
	{
		alert("Please enter qty to manufacture");
		document.getElementById("item_qty").focus();
		return false;
	}
	if(isNaN(document.getElementById("item_qty").value)==true)
	{
		alert("manufacture should be numeric");
		document.getElementById("item_qty").value='';
		document.getElementById("item_qty").focus();
		return false;
	}
       
	if(document.getElementById("room_id").value=='')
	{
		alert("Please select a room for batch");
		document.getElementById("room_id").focus();
		return false;
	}
	if(document.getElementById("schedule_start_time").value=='')
	{
		alert("Please select start date of batch");
		document.getElementById("schedule_start_time").focus();
		return false;
	}
	if(document.getElementById("schedule_end_time").value=='')
	{
		alert("Please select end date of batch");
		document.getElementById("schedule_end_time").focus();
		return false;
	}
        var schedule_start_time=new Date( document.getElementById("schedule_start_time").value.replace( /(\d{2})-(\d{2})-(\d{4})/, "$2/$1/$3") );
	var schedule_end_time=new Date( document.getElementById("schedule_end_time").value.replace( /(\d{2})-(\d{2})-(\d{4})/, "$2/$1/$3") );
        if(schedule_start_time > schedule_end_time)
	{
		alert("To Date & time should be greater than From Date & Time");
		return false;
	}
	return true;
}

function submit_form()
{
        if (checkDuplicateBatch())
        {
            if(check_field() && ValidateForm('schedule_start_time') && ValidateForm('schedule_end_time'))
            {
		var raw_mat_count=0;
		var check_mat_count=1;
		var count_not_available_mat=1;

		for(i=0;i<document.getElementById("number_of_row").value;i++)
		{
			if(document.getElementById('rad_button'+i).checked==true)
			{
				if(document.getElementById('material_type'+i).value=='R')
				{
					raw_mat_count++;
				}
				check_mat_count++;
			}
			if(document.getElementById('rad_button'+i).value=='N/A')
			{
				count_not_available_mat++;
			}
		}
		
				recalculate_form();

		document.getElementById("mode").value="add";
		document.getElementById("btnMat").style.display = "none";
		document.getElementById("load_plan_n_save").style.display = "block";
		setTimeout("document.frmBatch.submit()",4000);
		return true;
            }
        }        
}

function edit_form()
{
	if(check_field())
	{
		recalculate_form();
                var schedule_start_time=new Date( document.getElementById("schedule_start_time").value.replace( /(\d{2})-(\d{2})-(\d{4})/, "$2/$1/$3") );
                var schedule_end_time=new Date( document.getElementById("schedule_end_time").value.replace( /(\d{2})-(\d{2})-(\d{4})/, "$2/$1/$3") );
		if(schedule_start_time > schedule_end_time)
		{
			alert("To Date & time should be greater than From Date & Time");
			return false;
		}
		document.getElementById("mode").value="update";
        document.getElementById("back_number_of_row").value=document.getElementById("number_of_row").value;
        document.getElementById("back_room").value=document.getElementById("room_id").value;
        document.getElementById("back_from_date").value=document.getElementById("schedule_start_time").value;
        document.getElementById("back_to_date").value=document.getElementById("schedule_end_time").value;
        document.getElementById("back_processing_line_id").value=document.getElementById("processing_line_id").value;
        document.getElementById("back_qty_per_pallet").value=document.getElementById("qty_per_pallet").value;
        document.getElementById("back_generalNote").value=document.getElementById("generalNote").value;
		setTimeout("document.frmBatch.submit()",3000);
	}
}
/***********************************Ajax Part**********************************/

function getMaterialIDString()
{
	var mat_master_id_str='';
	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{
                if (document.getElementById('rad_button'+i))
                {
                    if(document.getElementById('rad_button'+i).checked==true)
                    {
                            mat_master_id_str +=document.getElementById('mat_master_id'+i).value+',';
                    }
                }
	}
	mat_master_id_str=mat_master_id_str.substr(0,(mat_master_id_str.length-1));
	return mat_master_id_str;
}



function getMaterialIDCodeString()
{
	var mat_id_code_str='';
	var mat_master_id;
	var mat_code;

	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{
                 if (document.getElementById('rad_button'+i))
                {
                    if(document.getElementById('rad_button'+i).checked==true)
                    {
                            mat_master_id=document.getElementById('mat_master_id'+i).value;
                            mat_code=document.getElementById('rad_button'+i).value;
                            mat_id_code_str +=mat_master_id+'=>'+mat_code+',';
                    }
                }
	}
	mat_id_code_str=mat_id_code_str.substr(0,(mat_id_code_str.length-1));
	return mat_id_code_str;
}



function getMaterialCodeString()
{
	var mat_code_str='';
	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{
                if (document.getElementById('rad_button'+i))
                {
                    if(document.getElementById('rad_button'+i).checked==true)
                    {
                            mat_code_str +=document.getElementById('rad_button'+i).value+',';
                    }
                }
	}
	mat_code_str=mat_code_str.substr(0,(mat_code_str.length-1));
	return mat_code_str;	
}


function waitAndShowLoadingImage(mode,loading_id)
{
	document.getElementById(loading_id).innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'><br><font color='red'><b>Please Wait</b></font>";

	if(mode=='all_material')
	{
	  var item_id=document.getElementById("item_id").value;
		tb_show("","../ajax/batch_processing.php?item_id="+item_id+"&action_type=fetch_planned_batch_of_item&modal=true&TB_iframe=true&height=150&width=400",""); 
	}
	else if(mode=='all_bom_info')
	{
		var item_id=document.getElementById("item_id_bom").value;
		setTimeout('get_bom_info('+item_id+')',1000);
	}
	else if(mode=='short_mat_list')
	{
		var mat_id_string=getMaterialIDString();
		var mat_code_string=getMaterialCodeString();
		if(mat_id_string!='' && mat_code_string!='')
		var mat_code_id_string=mat_code_string+"##"+mat_id_string;
		else
		var mat_code_id_string='';
		setTimeout("short_mat_list('"+mat_code_id_string+"')",1000);
	}
}

function short_mat_list(mat_code_id_string)
{
	sendRequestNew("../ajax/batch_processing.php","mat_code_id_string="+mat_code_id_string+"&action_type=final_material_list","POST",getFinalMatListResponse);
}

function getFinalMatListResponse()
{
	var data=null;
	if (req.readyState==4)
	{
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split("^");
		document.getElementById("short_mat_list_id").innerHTML=xmlArray[0];
		calculateFinalBatchQuantityShortFalls();
	}
}

function toFixedCustomize(s,no)
{
	var s=String(s);
	var no=parseInt(no);
	var floatArray=s.split('.');

	if(floatArray[1]==undefined)
	{
		return s;
	}
	else
	{
		s=parseFloat(s);
		return s.toFixed(no);
	}
}

function calculateFinalBatchQuantityShortFalls()
{
	var materialIdArray=getMaterialIDString();
	materialIdArray=materialIdArray.split(",");
	
	for(var count=0;count<materialIdArray.length;count++)
	{
		var mat_id=materialIdArray[count];
		var mat_code_string='';
		var inventory_qty='';
		var qc_qty='';
 		var pending_receive_qty='';
		var bom_qty_per_item='';
		var qty_to_run_batch=''
		var rem_qty_to_run_batch;
		var mat_code;
		var used=0;
		var balance=0;
		var all_used=false;

		for(i=0;i<document.getElementById("number_of_row").value;i++)
		{
                        if(document.getElementById('rad_button'+i))
			{
                            if(document.getElementById('rad_button'+i).checked==true && document.getElementById('mat_master_id'+i).value==mat_id)
                            {
                                    //mat_code_string =mat_code_string+document.getElementById('mat_code'+i).value+',';
                                    mat_code=document.getElementById('mat_code'+i).value;
                                    
                                    if (document.getElementById('bom_qty_per_item'+i))
                                    {    
                                        document.getElementById('bom_qty_per_item_text'+mat_id).innerHTML=document.getElementById('bom_qty_per_item'+i).value;
                                        document.getElementById('bom_qty_per_item_final'+mat_id).value=document.getElementById('bom_qty_per_item'+i).value;
                                        document.getElementById('bom_unit_per_item_final'+mat_id).innerHTML=document.getElementById('bom_qty_per_item_unit_name'+i).value;
                                        
                                        document.getElementById("qty_to_run_batch_final"+mat_id).value=document.getElementById('qty_to_run_batch'+i).value;
                                        document.getElementById('run_batch_unit'+mat_id).innerHTML=document.getElementById('bom_qty_per_item_unit_name'+i).value;
                                    }
                                    
                                   
                                    document.getElementById('inventory_qty'+mat_code).innerHTML=document.getElementById('total_available'+i).value;
                                    document.getElementById('inventory_qty_final'+mat_code).value=document.getElementById('total_available'+i).value;
                                    document.getElementById('inventory_unit'+mat_code).innerHTML=document.getElementById('bom_qty_per_item_unit_name'+i).value;
                                    
                                    document.getElementById("used"+mat_code).innerHTML=document.getElementById('total_used_qty'+i).value;
                                    document.getElementById("used_final"+mat_code).value=document.getElementById('total_used_qty'+i).value;
                                    document.getElementById('used_unit'+mat_code).innerHTML=document.getElementById('bom_qty_per_item_unit_name'+i).value;
                                    
                                    document.getElementById("balance"+mat_code).innerHTML=document.getElementById('total_remaining_qty'+i).value;
                                    document.getElementById("balance_final"+mat_code).value=document.getElementById('total_remaining_qty'+i).value;
                                    document.getElementById('balance_unit'+mat_code).innerHTML=document.getElementById('bom_qty_per_item_unit_name'+i).value;
                                    
                                    
                            }
                        }
		}
	}
}

function get_materials(str)
{
	sendRequestNew("../ajax/batch_processing.php","item_id="+str+"&action_type=fetch_material","POST",getBatchQuantityShortFallsResponse);
}

function getBatchQuantityShortFallsResponse() 
{
	var data=null;
	if (req.readyState==4)
	{
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split("^");
                console.log(xmlArray);
		var rms = xmlArray[7].split("@");
                var pline = xmlArray[8].split("@");
		document.getElementById("item_id_hidden").value=xmlArray[6];
		document.getElementById("all_material").innerHTML=xmlArray[0];
		document.getElementById("batch_code").value=xmlArray[1];
		document.getElementById("item_size").value=xmlArray[2];
		//document.getElementById("final_item_unit_id_hidden").value=xmlArray[4];
		document.getElementById("item_unit_id").value=xmlArray[3];
		//document.getElementById("bonus_item_unit_id").value=xmlArray[3];
		document.getElementById("final_item_unit_id").value=xmlArray[3];
		document.getElementById("itemIdShow").innerHTML="<label>Item Code:&nbsp;</label>"+xmlArray[5];
		/***************place default value**************/
		var final_item_size=calculatePercentage(xmlArray[2],0)
		document.getElementById("final_item_size").value=final_item_size;
		/************************************************/

		var options = "<option value\"\">Select Room</option>";
		for(i=0; i < rms.length-1; i++ ){
		    details = rms[i].split(":");
		    options += "<option value=\"" + details[0] + "\">" + details[1] + "</option>";
		}
		document.getElementById("room_id").innerHTML = options;
                
                var options = "<option value\"\">Select Line</option>";
		for(i=0; i < pline.length-1; i++ ){
		    details = pline[i].split(":");
		    options += "<option value=\"" + details[0] + "\">" + details[1] + "</option>";
		}
		document.getElementById("processing_line_id").innerHTML = options;
	}
}

function get_bom_info(item_id)
{
	sendRequestNew("../ajax/batch_processing.php","action_type=all_bom_info&item_id="+item_id,"POST",showAllBomResponse);
}


function showAllBomResponse()
{
	var data=null;
	if (req.readyState==4)
	{
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split("^");
		document.getElementById("all_bom").innerHTML=xmlArray[0];
		document.getElementById("item_code_id").innerHTML='(#'+xmlArray[1]+')';
	}
}

function getPlannedBatchOfItemResponse()
{
	var data=null;
	if (req.readyState==4)
	{
		var item_id=document.getElementById("item_id").value;
		if(req.responseText == "no data")
		{
			setTimeout('get_materials('+item_id+')',1000);
		}
		else
		{
			document.getElementById("demodiv").style.display='block';
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			document.getElementById("all_batch").innerHTML=xmlArray[0];
		}
	}
}
/***********************************Ajax Part**********************************/

function disable_bom_enable_plan_batch()
{
	var item_id_bom=document.getElementById("item_id_bom").value;
	document.getElementById("item_id").value=item_id_bom;
	document.getElementById("item_id_hidden").value=item_id_bom;
	document.getElementById("bom_info_id").style.display='none';
	document.getElementById("plan_batch_info_id").style.display='';
	enable_disable_dropdown('item_id','disable');
	waitAndShowLoadingImage('all_material','all_material');
}

function enable_disable_dropdown(controlName,mode)
{
	if(mode=='enable')
	{
		if(document.getElementById(controlName).value!=0)
		document.getElementById(controlName).disabled=false;
	}
	else if(mode=='disable')
	{
		if(document.getElementById(controlName).value!=0)
		document.getElementById(controlName).disabled=true;
	}
}
function show_hide_div(controlName,mode)
{
	if(mode=='show')
	{
		document.getElementById(controlName).style.display='';
	}
	else if(mode=='hide')
	{
		document.getElementById(controlName).style.display='none';
	}
}
function show_toggle_div(controlName)
{
	if(document.getElementById(controlName).style.display=='none')
	document.getElementById(controlName).style.display='';
	else
	document.getElementById(controlName).style.display='none';
}

function calculate_final_item_size()
{
	var item_qty=document.getElementById("item_qty").value;
        var item_size=document.getElementById("item_size").value;
	var item_id=document.getElementById("item_id").value;

	if(item_id==0)
	{
		alert("please select an item");
		document.getElementById("item_id").focus();
		return false;
	}
         else
	{
                        var item_type=document.getElementById("item_type").value;
			var final_item_size=item_size;
                        if (item_type=="M")
                        {
                            final_item_size*=item_qty;
                        }
			document.getElementById("final_item_size").value=final_item_size;
	}
	return true;
}


function change_raw_material_bom_per_qty()
{
	
}

function getBatchQuantityShortFalls()
{
  
}

function showAll(iState,request_type) // 1 visible, 0 hidden
{
	var item_id=document.getElementById("item_id").value;

	var myWidth = 0, myHeight = 0;
	if( typeof( window.innerWidth ) == 'number' ) 
	{
		myWidth = window.innerWidth;
		myHeight = window.innerHeight;
	} 
	else if( document.documentElement && ( document.documentElement.clientWidth || document.documentElement.clientHeight ) ) 
	{
		myWidth = document.documentElement.clientWidth;
		myHeight = document.documentElement.clientHeight;
	} 
	else if( document.body && ( document.body.clientWidth || document.body.clientHeight )) 
	{
		myWidth = document.body.clientWidth;
		myHeight = document.body.clientHeight;
	}
	var Width = myWidth+900;
	var hight= myHeight;

	if(request_type=='all_batch')
	document.getElementById("headerTD").innerHTML="<u><b><font color='black'>All Batch</font></b></u>";
	else if(request_type=='fetch_planned_batch_of_item')
	document.getElementById("headerTD").innerHTML="<u><b><font color='black'>Batch of Item Selected</font></b></u>";
	else
	document.getElementById("headerTD").innerHTML="<u><b><font color='black'>All Allocated Room</font></b></u>";

	var obj = document.layers ? document.layers["demodiv"] :
	document.getElementById ?  document.getElementById("demodiv").style :
	document.all["demodiv"].style;
	obj.display = document.layers ? (iState ? "block" : "none") :(iState ? "block" : "none");
	document.getElementById("demodiv").style.left=Width/130;
	document.getElementById("demodiv").style.top=hight/10;

	if(request_type=='all_batch')
	sendRequestNew("../ajax/batch_processing.php","action_type=all_plan_batch","POST",showAllPlanBatchResponse);
	else if(request_type=='fetch_planned_batch_of_item')
	sendRequestNew("../ajax/batch_processing.php","item_id="+document.getElementById("item_id").value+"&action_type=fetch_planned_batch_of_item","POST",getPlannedBatchOfItemResponse);
	else
	sendRequestNew("../ajax/batch_processing.php","action_type=all_room_location","POST",showAllRoomLocationResponse);
}
function showAllRoomLocationResponse()
{
	var data=null;
	if (req.readyState==4)
	{
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split("^");
		document.getElementById("all_batch").innerHTML=xmlArray[0];
	}
}

function showAllPlanBatchResponse()
{
	var data=null;
	if (req.readyState==4)
	{
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split("^");
		document.getElementById("all_batch").innerHTML=xmlArray[0];
	}
}

function closeToggleBox()
{
	document.getElementById("demodiv").style.display='none';
}

function recalculate_form()
{
	jQuery("#errorDisplayT").hide();
	change_raw_material_bom_per_qty();
	getBatchQuantityShortFalls();
	waitAndShowLoadingImage('short_mat_list','short_mat_list_id');
	
	
	setTimeout("calculateFinalBatchQuantityShortFalls();",4000);
	validateQuantity();
}


function validateQuantity()
{
	jQuery("#jqueryErrorDisplay").html("&nbsp;");
	jQuery("tr").removeClass("errorQuantity");
	var rowNumber = document.getElementById("number_of_row").value;
	var bom = "";
	jQuery.ajax({
		type: "POST",
		url: "getBomInfo.php",
		data: "itemid=" + jQuery("#item_id_hidden").val(),
		dataType: 'json',
		cache: false,
		async: false,
		success: function(msg)
		{
			bom = msg;
		}
	});

	var errorString = "";
	for(k = 0; k < bom.length; k++)
	{
		checkFlag = 0;
		for(i = 0; i < rowNumber; i++)
		{
			if(document.getElementById("rad_button" + i))
			{
				if(document.getElementById("rad_button" + i).checked)
				{
					if(document.getElementById("mat_master_id" + i).value == bom[k])
					{
						checkFlag = 1;
						break;
					}
				}
			}
		}
		if(!checkFlag)
		{
			matName = "";
			jQuery.ajax({
				type: "POST",
				url: "get_material_info.php",
				data: "matid=" + bom[k],
				cache: false,
				async: false,
				success: function(msg)
				{
					matName = msg;
				}
			});
			errorString += "<li>BOM not selected " + matName +"</li>";
		}
	}


	for(i = 0; i < rowNumber; i++)
	{
		if(document.getElementById("rad_button" + i))
		{
			if(document.getElementById("rad_button" + i).checked)
			{
                                
                                var inventory_qty = 0;
                                inventory_qty = document.getElementById("total_available" + i).value;
			}
		}
	}


	for(i = 0; i < rowNumber; i++)
	{
		if(document.getElementById("rad_button" + i))
		{
			if(document.getElementById("rad_button" + i).checked)
			{
				if(document.getElementById("total_available" + i).value == 0)
				{
					matName = "";
					jQuery.ajax({
						type: "POST",
						url: "get_material_info.php",
						data: "matid=" + document.getElementById("mat_master_id" + i).value,
						cache: false,
						async: false,
						success: function(msg)
						{
							matName = msg;
						}
					});
					errorString += "<li>Zero inventory material " + matName + " (#" +document.getElementById("mat_code" + i).value +") selected</li>";
					alert("Zero inventory material " + matName + " (#" +document.getElementById("mat_code" + i).value +") selected");
					jQuery("#mat_master_id" + i).parent().parent().addClass("errorQuantity");
				}
			}
		}
	}
        
        var current_material_id=0;
        var currentInventoryTotalArray=[];
        for(i = 0; i < rowNumber; i++)
	{
            if (document.getElementById("inventory_qty" + i) && document.getElementById('rad_button'+i).disabled==false)
            {
                if(document.getElementById("mat_master_id" + i).value != current_material_id)
                {
                    current_material_id=document.getElementById("mat_master_id" + i).value;
                    currentInventoryTotalArray[current_material_id]=Number(document.getElementById("inventory_qty" + i).value);
                }
                else
                {
                    currentInventoryTotalArray[current_material_id]+=Number(document.getElementById("inventory_qty" + i).value);
                }
            }
        }
        
        for(i = 0; i < rowNumber; i++)
	{
            if(document.getElementById("qty_to_run_batch" + i))
            {
               
               var bom_qty_per_item=parseInt(document.getElementById("qty_to_run_batch" + i).value);
               var material_id=document.getElementById("mat_master_id" + i).value;
               var inventory_qty=parseInt(currentInventoryTotalArray[material_id]);
               var total_used_qty=parseInt(document.getElementById("total_used_qty" + i).value);
               /*
               var total_used_plus3 = (bom_qty_per_item*100/97);
               var total_used_minus3 = (bom_qty_per_item*97/100);
               */
              
               if (document.getElementById('rad_button'+i).checked==true)
               {
               //console.log("+"+total_used_plus3+" -"+total_used_minus3+" Actual: "+total_used_qty);
               //console.log("Inventory QTY "+inventory_qty+"  BOM QTY : "+bom_qty_per_item);
               
                    if (inventory_qty < bom_qty_per_item)
                    {
                        matName = document.getElementById("mat_name" + i).value;
                        errorString += "<li>Current inventory for material " + matName + " (#" +document.getElementById("mat_code" + i).value +") must be greater than Qty Required.</li>";
                        jQuery("#mat_master_id" + i).parent().parent().addClass("errorQuantity");
                    }
                //console.log("Inventory QTY "+inventory_qty+"  TOTAL QTY : "+total_used_qty);
                    if (inventory_qty < total_used_qty)
                    {
                        matName = document.getElementById("mat_name" + i).value;
                        errorString += "<li>Current inventory for material " + matName + " (#" +document.getElementById("mat_code" + i).value +") must be greater than Total Used.</li>";
                        jQuery("#mat_master_id" + i).parent().parent().addClass("errorQuantity");
                    }
                    /*
                    if (total_used_qty <= total_used_minus3 || total_used_qty >= total_used_plus3)
                    {
                        matName = document.getElementById("mat_name" + i).value;
                        errorString += "<li>Total Qty used for material " + matName + " (#" +document.getElementById("mat_code" + i).value +") must be within +/-3% of Qty Required.</li>";
                        jQuery("#mat_master_id" + i).parent().parent().addClass("errorQuantity");
                    }
                    */
               }
            }
        }

//used_final11472B || used_final11472B
	if(errorString != "")
	{
		jQuery("#jqueryErrorDisplay").html("<table id=\"errorDisplayT\"><tbody><tr><td valign=\"top\"><img src=\"../templates/images/error.gif\" alt=\"error\"></td><td> Insufficient information to proceed: <br><br><div><ul>" + errorString + "</ul></div></td></tr></tbody></table>");
		jQuery("#haveQuantityError").val("1");
	}
	else
	{
		jQuery("#haveQuantityError").val("0");
	}
}

function isExtraProductAdded()
{
	var not_needed_count=1;
	var not_needed_material_code='';
	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{
		if(document.getElementById("rad_button"+i).checked==true)
		{
			mat_code=document.getElementById('mat_code'+i).value;
			inventory_qty=document.getElementById('total_available'+i).value;
			if(inventory_qty>0)
			{
				if(document.getElementById("used_final"+mat_code).value==0)
				{
					not_needed_material_code +=mat_code+"\n";
					not_needed_count++;
				}
			}
		}
	}
	if(not_needed_count>1)
	{
		alert("please remove the following excess picked materials\n"+not_needed_material_code);
		return false;
	}
	return true;
}

function plan_batch_check()
{
        var isProceedWithBatch=confirm("Do really want to finish this batch ?");
        if (isProceedWithBatch)
        {
            recalculate_form();//isExtraProductAdded() && 

            if(jQuery("#haveQuantityError").val() == 0)
            {
                    document.getElementById("mode").value="finish";//finish the batch
                    setTimeout("document.frmBatch.submit()",3000);
            }
        }
	
}

function openReason(chkBoxId)
{
	tb_show("", "../ajax/batch_processing.php?mat_master_id=" + document.getElementById("mat_master_id" + chkBoxId).value + "&reason=" + escape(document.getElementById("reasontoselect" + chkBoxId).value) + "&action_type=showReasonToSelect&indexPos="+chkBoxId+"&TB_iframe=true&height=200&width=400",""); 
}

function checkIsNotFirst(chkBoxId)
{

 /******** Fix by Abhishek once and for all  for validation in new way for not selecting the FIFO Material using jQuery *******/
    var materialIndexArray=Array();
     var id=0;
       jQuery('[id^="mat_master_id"]').each(function(index)
                              {
                                  material_master_id = document.getElementById("mat_master_id"+(chkBoxId)).value;
                                  current_material = jQuery(this);
                                  if (material_master_id == current_material.val())
                                  {
                                   materialIndexArray[id]=index;
                                    //alert("Index"+index+"----"+ current_material.val());
                                    id++;
                                  }
                                  
                              });
       
       
        var i=materialIndexArray[0];
        
        var inventory_qty=parseFloat(strToNumber(document.getElementById('inventory_qty'+i).value));
        var inprocess_qty=parseFloat(strToNumber(document.getElementById('production_qty'+i).value));
        var  original_inventory_qty = (inventory_qty - inprocess_qty);
        
        var  net_inventory_qty = original_inventory_qty;
    
        var unitTo = document.getElementById("inv_unit_type"+i).value;
        var toType = document.getElementById("inventory_unitType"+i).value;
        var unitFrom = document.getElementById("bom_qty_per_item_unit_name"+i).value; 
        var fromType = document.getElementById("bom_qty_per_item_unit_type"+i).value; 

        var scf = 1;
        if(document.getElementById("scf"+i))
            scf = document.getElementById("scf"+i).value;
            
        if(unitFrom != unitTo)
        {
                
                
                original_inventory_qty = convertInputValue(original_inventory_qty, unitFrom, fromType, unitTo, toType,scf);
                //alert(original_inventory_qty+"---"+unitFrom+"---"+fromType+"---"+unitTo+"---"+toType+"---"+scf);
                
        }
        
        var qty_to_run_batch = document.getElementById("qty_to_run_batch"+i).value;
        
        if(document.getElementById("rad_button"+i).checked == false && document.getElementById("rad_button"+chkBoxId).checked==true && original_inventory_qty > qty_to_run_batch)
        {
        
            var cnf = confirm("Are you sure to use this material, excluding the first material in the list?");
            if(cnf)
            {
                    tb_show("", "../ajax/batch_processing.php?mat_master_id=" + document.getElementById("mat_master_id" + chkBoxId).value + "&reason=" + escape(document.getElementById("reasontoselect" + chkBoxId).value) + "&action_type=setReasonToSelect&indexPos="+chkBoxId+"&TB_iframe=true&height=200&width=400",""); 
            }
            else
            {
                    /******* Fix by Abhishek as per client requirement the material should be automatically deselected when cancelled *******/
                    document.getElementById("rad_button"+(chkBoxId)).checked = false;
            }
             
        }
        
        if(document.getElementById("rad_button"+i).checked==true && document.getElementById("rad_button"+chkBoxId).checked==true  &&  chkBoxId != i && original_inventory_qty > qty_to_run_batch)
	{		
            var cnf = confirm("First material in the list is sufficient for production.\n Net Inventory Qty = "+original_inventory_qty.toFixed(5) +" "+unitFrom+" / "+net_inventory_qty.toFixed(5) +" "+unitTo+"\n QTY Required = "+qty_to_run_batch+" "+unitFrom+"\n Do you really want to add another material?");
           if(!cnf)
           {
               document.getElementById("rad_button"+(chkBoxId)).checked = false;
           }       
        }
        
}

function callNext(nxtid)
{
	if(document.getElementById("rad_button"+(nxtid-1)).checked == true)
	{
		if(document.getElementById("rad_button"+nxtid)!=null && document.getElementById("rad_button"+nxtid).className == document.getElementById("rad_button"+(nxtid-1)).className)
		{
			document.getElementById("rad_button"+nxtid).style.display="block";
		}
	}
	else
	{
		if(document.getElementById("rad_button"+(nxtid-1))!=null && document.getElementById("rad_button"+nxtid)!=null && document.getElementById("rad_button"+nxtid).className == document.getElementById("rad_button"+(nxtid-1)).className)
		{
			if(document.getElementById("rad_button"+(nxtid)).checked == true)
			{
				document.getElementById("rad_button"+(nxtid-1)).checked = true;
				alert("Please deselect the last material first");
			}
			else
			{
				document.getElementById("rad_button"+nxtid).style.display="none";
                                
			}
		}
	}
}
function printOption()
{
	setTimeout("window.print()", 5000);
}
function changeTotalUsedQuantity(id,event)
{
        var total_available = document.getElementById('total_available'+id).value;
        var usedQuantity= document.getElementById('used_qty'+id).value;
        var wastedQuantity= document.getElementById('wasted_qty'+id).value;
        var total_used_qty = Number(usedQuantity) + Number(wastedQuantity);
        document.getElementById('total_used_qty'+id).value=total_used_qty.toFixed(3);
        var total_remaining_qty = Number(total_available) - Number(total_used_qty);
        document.getElementById('total_remaining_qty'+id).value=total_remaining_qty.toFixed(3);
        
        if (total_used_qty>0)
        {
          document.getElementById('rad_button'+id).checked=true;
        }
        else
        {
           document.getElementById('rad_button'+id).checked=false; 
        }
        
        if(total_used_qty>total_available)
        {
            document.getElementById(id).style.backgroundColor="red";
            alert('Your Total Quantity Cannot Exceed Net Inventory.');
            event.target.value="";
            document.getElementById('rad_button'+id).checked=false;
        }
        else
        {
            document.getElementById(id).style.backgroundColor="";
        }
        
        
	//alert(id);
}

function refreshQM()
{
        calculate_final_item_size();
        
        var rowNumber = document.getElementById("number_of_row").value;
        var item_qty=document.getElementById("item_qty").value;
        for(i = 0; i < rowNumber; i++)
	{
            if(document.getElementById("qty_to_run_batch" + i))
            {
               
               var bom_qty_per_item=document.getElementById("bom_qty_per_item" + i).value;
               bom_qty_per_item=bom_qty_per_item*item_qty;
               document.getElementById("qty_to_run_batch" + i).value = bom_qty_per_item.toFixed(3);
               
               if (document.getElementById('rad_button'+i).checked==true)
               {
                    var used_qty=document.getElementById("inventory_qty" + i).value;
                    used_qty=Number(used_qty);
                    var wasted_qty=Number(document.getElementById("wasted_qty" + i).value);
                    
                    if(bom_qty_per_item<=used_qty)
                    {
                    used_qty=bom_qty_per_item;
                        document.getElementById("used_qty" + i).value = used_qty.toFixed(3);
                    }
                    else
                    {
                        document.getElementById("used_qty" + i).value = used_qty.toFixed(3);
                    }
                    var total_used_qty=used_qty+wasted_qty;
                    document.getElementById("total_used_qty" + i).value = total_used_qty.toFixed(3);
                    
                    var inventory_qty=Number(document.getElementById("inventory_qty" + i).value);
                    var total_remaining_qty=inventory_qty-total_used_qty;
                    document.getElementById("total_remaining_qty" + i).value = total_remaining_qty.toFixed(3);
                    
                    
                    
               }
            }
        }
        
        recalculate_form();
}

function consumeMaterial(material_code,batch_id,batch_code,material_name)
{

	var choice=confirm("Material Name: "+material_name+"\n Material Code : "+material_code+"\n\n You are about to deplete the material quantity ?");
	if(choice)
	{
	    window.location="completed_batch.php?batch_id="+batch_id+"&batch_code="+batch_code+"&material_code="+material_code+"&mode=consumeMaterial";
	}
}

function checkDuplicateBatch()
{
     $batchcodes=document.getElementById('all_batch_codes').value.split("^");
     $batchcode=document.getElementById('batch_code').value;

     if (inArray($batchcodes,$batchcode))
     {
        alert("Batch code already exists.\nPlease make sure your batch code is unique.");
        return false;
     }
    return true;
}

function inArray(arr, obj)
{
    for(var i=0; i<arr.length; i++)
    {
        if (arr[i] == obj) return true;
    }
}

function calculate_pallet_tags()
{
        var qty_per_pallet = document.getElementById("qty_per_pallet").value;
        var item_qty=document.getElementById("item_qty").value;
        var no_of_tags=Number(item_qty)/Number(qty_per_pallet);
        no_of_tags=(qty_per_pallet=="") ? 0:Math.ceil(no_of_tags);
        document.getElementById("no_of_tags").value=no_of_tags;
}

function print_pallet_tags()
{
     var no_of_tags=document.getElementById("no_of_tags").value;
     var batch_code=document.getElementById("batch_code").value;
     var lot_no=document.getElementById("lot_no").value;
     var expiry_date=document.getElementById("expiry_date").value;
     var item_code=document.getElementById("item_code").value;
     var item_name=document.getElementById('item_id').options[document.getElementById('item_id').selectedIndex].innerHTML;
     var item_size=document.getElementById("item_size").value+" "+document.getElementById("item_unit_id").value;
     var qty_per_pallet=document.getElementById("qty_per_pallet").value;
     var current_date=new Date();
     var printed_date=(current_date.getMonth()+1)+"-"+current_date.getDate()+"-"+current_date.getFullYear();
     
     if (no_of_tags>=1)
     {
        var ppWindow = window.open("", "ppWindow", "toolbar=yes, scrollbars=yes, resizable=yes, top=50, left=500, width=600, height=800");
        for(var i=0;i<no_of_tags;i++)
        {
           ppWindow.document.write("<div style='padding-top:10px;font-size:20px;'>");
           ppWindow.document.write("<h1>Batch code : "+batch_code+"</h1>");
           ppWindow.document.write("<h1>Lot No. : "+lot_no+"</h1>");
           ppWindow.document.write("<h1>Expiry Date : "+expiry_date+"</h1>");
           ppWindow.document.write("<h1>Item Code : "+item_code+"</h1>");
           ppWindow.document.write("<h1>Item Name : "+item_name+"</h1>");
           ppWindow.document.write("<h1>Item Size : "+item_size+"</h1>");
           ppWindow.document.write("<h1>Qty per Pallet : "+qty_per_pallet+"</h1>");
           ppWindow.document.write("<h1>Printed on : "+printed_date+"</h1>");
           ppWindow.document.write("</div><br/>");
           ppWindow.document.write("<div style='margin:0 auto;text-align:center;font-size:22px;'><h1>IN-PROCESS</h1></div>");
           ppWindow.document.write("<div style='page-break-before: always;'></div>");
        }
        ppWindow.window.print();
     }
     else
     {
        alert("Cannot print tags.. please check your numbers!!!")
     }
     
}
/***************************************** All New Javascript Function ***********************************/
</script>