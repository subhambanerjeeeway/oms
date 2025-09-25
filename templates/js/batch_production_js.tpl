<script language="javascript">
/***************************************** All New Javascript Function ***********************************/
function waitAndShowLoadingImage()
{ldelim}
	document.getElementById('check_avail_room').innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'></font>";
	setTimeout('checkAvailableRoom()',2000);
{rdelim}

function checkAvailableRoom()
{ldelim}
	if(document.getElementById("schedule_start_time").value=='')
	{ldelim}
		alert("Please select start time");
		document.getElementById("schedule_start_time").focus();
		return false;
	{rdelim}
	if(document.getElementById("schedule_end_time").value=='')
	{ldelim}
		alert("Please select end time");
		document.getElementById("schedule_end_time").focus();
		return false;
	{rdelim}

	if(document.getElementById("schedule_start_time").value > document.getElementById("schedule_end_time").value)
	{ldelim}	
		alert("End Date must be grater than Start date.");
		document.getElementById("schedule_start_time").focus();
		return false;
	{rdelim}
	else
	{ldelim}
		var room_id=document.getElementById("room_id").value;
		var schedule_start_time=document.getElementById("schedule_start_time").value;
		var schedule_end_time=document.getElementById("schedule_end_time").value;

		sendRequestNew("../ajax/batch_processing.php","room_id="+room_id+"&schedule_start_time="+schedule_start_time+"&schedule_end_time="+schedule_end_time+"&action_type=check_room_again","POST",responseCheckAvailableRoom);
	{rdelim}
{rdelim}

function responseCheckAvailableRoom()
{ldelim}
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{ldelim}
		var xmlDoc = req.responseText;
		var xmlDocArray =xmlDoc.split("^");
		document.getElementById("check_avail_room").innerHTML = xmlDocArray[0];
		document.getElementById("room_status").value=xmlDocArray[1];
	{rdelim}
{rdelim}


function responseRequestReprint()
{ldelim}
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{ldelim}
		var xmlDoc = req.responseText;
		var xmlDocArray =xmlDoc.split("^");
		document.getElementById("orderReprintID").innerHTML = xmlDocArray[0];
	{rdelim}
{rdelim}

function request_reprint()
{ldelim}
	if(isNaN(document.getElementById("order_reprint").value))
	{ldelim}
		alert("order reprints should be numeric value");
		document.getElementById("order_reprint").focus();
		return false;
	{rdelim}
	if(document.getElementById("order_reprint").value=='')
	{ldelim}
		alert("Please the order reprint value");
		document.getElementById("order_reprint").focus();
		return false;
	{rdelim}
	
	var total_label_order=Number(document.getElementById("requested_label").value)+Number(document.getElementById("order_reprint").value);
	document.getElementById("orderReprintID").innerHTML="Total label is "+total_label_order;

	var batch_id=document.getElementById("bat_id").value;
	var order_reprint=document.getElementById("order_reprint").value;
	var requested_label=document.getElementById("requested_label").value;

	sendRequestNew("../ajax/batch_processing.php","batch_id="+batch_id+"&request="+order_reprint+"&action_type=request_label_reprint&prev_amount="+requested_label,"POST",responseRequestReprint);
{rdelim}

function submit_form()
{ldelim}
	if(document.getElementById("wasted_roll").value=='')
	{ldelim}
		alert("Please enter wasted label");
		document.getElementById("wasted_roll").focus();
		return false;
	{rdelim}
	if(document.getElementById("blank_roll").value=='')
	{ldelim}
		alert("Please enter blank label");
		document.getElementById("blank_roll").focus();
		return false;
	{rdelim}
	if(document.getElementById("unused_roll").value=='')
	{ldelim}
		alert("Please enter Excess label");
		document.getElementById("unused_roll").focus();
		return false;
	{rdelim}
	if(document.getElementById("used_roll").value=='')
	{ldelim}
		alert("Please enter Used label");
		document.getElementById("used_roll").focus();
		return false;
	{rdelim}
	if(document.getElementById("samples_roll").value=='')
	{ldelim}
		alert("Please enter Sample label");
		document.getElementById("samples_roll").focus();
		return false;
	{rdelim}
	document.getElementById("mode").value="add_new";
	document.frmBatch.submit();
{rdelim}

function calculateRequestLabel()
{ldelim}
	var wasted_roll=document.getElementById("wasted_roll").value;
	var blank_roll=document.getElementById("blank_roll").value;
	var unused_roll=document.getElementById("unused_roll").value;
	var used_roll=document.getElementById("used_roll").value;
	var samples_roll=document.getElementById("samples_roll").value;
	var remain_label_hidden=document.getElementById("remain_label_hidden").value;

	var remain_label=0;
	remain_label=Number(remain_label_hidden)-Number(wasted_roll)+Number(blank_roll)+Number(unused_roll)-Number(used_roll)-Number(samples_roll);
	document.getElementById("remain_label_id").innerHTML=remain_label.toFixed(2);
	document.getElementById("remain_label").value=remain_label.toFixed(2);

	if(remain_label<0)
	{ldelim}
		document.getElementById("order_print").value=Number((remain_label.toFixed(2))*(-1));
	{rdelim}
	else
	{ldelim}
		document.getElementById("order_print").value=0;
	{rdelim}
{rdelim}

function getMaterialIDString()
{ldelim}
	var mat_master_id_str='';
	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{ldelim}
		if(document.getElementById('rad_button'+i).checked==true)
		{ldelim}
			mat_master_id_str +=document.getElementById('mat_master_id'+i).value+',';
		{rdelim}
	{rdelim}
	mat_master_id_str=mat_master_id_str.substr(0,(mat_master_id_str.length-1));
	return mat_master_id_str;
{rdelim}



function getMaterialIDCodeString()
{ldelim}
	var mat_id_code_str='';
	var mat_master_id;
	var mat_code;

	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{ldelim}
		if(document.getElementById('rad_button'+i).checked==true)
		{ldelim}
			mat_master_id=document.getElementById('mat_master_id'+i).value;
			mat_code=document.getElementById('rad_button'+i).value;
			mat_id_code_str +=mat_master_id+'=>'+mat_code+',';
		{rdelim}
	{rdelim}
	mat_id_code_str=mat_id_code_str.substr(0,(mat_id_code_str.length-1));
	return mat_id_code_str;
{rdelim}



function getMaterialCodeString()
{ldelim}
	var mat_code_str='';
	for(i=0;i<document.getElementById("number_of_row").value;i++)
	{ldelim}
		if(document.getElementById('rad_button'+i).checked==true)
		{ldelim}
			mat_code_str +=document.getElementById('rad_button'+i).value+',';
		{rdelim}
	{rdelim}
	mat_code_str=mat_code_str.substr(0,(mat_code_str.length-1));
	return mat_code_str;	
{rdelim}

function waitAndShowLoadingImage(mode,loading_id)
{ldelim}
	document.getElementById(loading_id).innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'><br><font color='red'><b>Please Wait</b></font>";

	if(mode=='short_mat_list')
	{ldelim}
		var mat_id_string=getMaterialIDString();
		var mat_code_string=getMaterialCodeString();
		if(mat_id_string!='' && mat_code_string!='')
		var mat_code_id_string=mat_code_string+"##"+mat_id_string;
		else
		var mat_code_id_string='';
		setTimeout("short_mat_list('"+mat_code_id_string+"')",2500);
	{rdelim}
{rdelim}
function short_mat_list(mat_code_id_string)
{ldelim}
	sendRequestNew("../ajax/batch_processing.php","mat_code_id_string="+mat_code_id_string+"&action_type=final_material_list","POST",getFinalMatListResponse);
{rdelim}

function getFinalMatListResponse()
{ldelim}
	var data=null;
	if (req.readyState==4)
	{ldelim}
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split("^");
		document.getElementById("short_mat_list_id").innerHTML=xmlArray[0];
		calculateFinalBatchQuantityShortFalls();
	{rdelim}
{rdelim}

function calculateFinalBatchQuantityShortFalls()
{ldelim}
	var materialIdArray=getMaterialIDString();
	materialIdArray=materialIdArray.split(",");
	

	for(var count=0;count<materialIdArray.length;count++)
	{ldelim}
		var mat_id=materialIdArray[count];
		var mat_code_string='';
		var inventory_qty='';
		var inventory_qty_total='';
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
		{ldelim}
			if(document.getElementById('rad_button'+i).checked==true && document.getElementById('mat_master_id'+i).value==mat_id)
			{ldelim}
				mat_code_string =mat_code_string+document.getElementById('mat_code'+i).value+',';
				mat_code=document.getElementById('mat_code'+i).value;
				inventory_qty=document.getElementById('inventory_qty'+i).value;

				inventory_qty_total =Number(inventory_qty_total)+Number(document.getElementById('inventory_qty'+i).value);
				
				qc_qty =Number(qc_qty)+Number(document.getElementById('qc_qty'+i).value);
				pending_receive_qty =Number(pending_receive_qty)+Number(document.getElementById('pending_receive_qty'+i).value);
				bom_qty_per_item =Number(bom_qty_per_item)+Number(document.getElementById('bom_qty_per_item'+i).value);
				
				qty_to_run_batch =Number(document.getElementById('qty_to_run_batch'+i).value);

				document.getElementById('bom_qty_per_item'+mat_code).innerHTML=document.getElementById('bom_qty_per_item'+i).value;
				
				document.getElementById('bom_qty_per_item_final'+mat_code).value=document.getElementById('bom_qty_per_item'+i).value;

				document.getElementById('inventory_qty'+mat_code).innerHTML=document.getElementById('inventory_qty'+i).value;
				
				document.getElementById('inventory_qty_final'+mat_code).value=document.getElementById('inventory_qty'+i).value;

				if(used==0 && all_used==false)
				{ldelim}
					if(inventory_qty>qty_to_run_batch)
					{ldelim}
						used=qty_to_run_batch;
					{rdelim}
					else if(inventory_qty<qty_to_run_batch)
					{ldelim}
						used=inventory_qty;
					{rdelim}
					rem_qty_to_run_batch=Number(qty_to_run_batch)-Number(inventory_qty);
				{rdelim}
				else
				{ldelim}
					if(rem_qty_to_run_batch<0)
					{ldelim}
						all_used=true;
						used=0;
					{rdelim}
					else
					{ldelim}
						if(rem_qty_to_run_batch>inventory_qty)
						{ldelim}
							used=inventory_qty;
						{rdelim}
						else
						{ldelim}
							used=rem_qty_to_run_batch
						{rdelim}
						rem_qty_to_run_batch=Number(rem_qty_to_run_batch)-Number(inventory_qty);
					{rdelim}
				{rdelim}

				document.getElementById("qty_to_run_batch_final"+mat_code).value=qty_to_run_batch;
				document.getElementById("used"+mat_code).innerHTML=used;
				document.getElementById("used_final"+mat_code).value=used;
				balance=Number(inventory_qty)-Number(used);
				document.getElementById("balance"+mat_code).innerHTML=balance;
				document.getElementById("balance_final"+mat_code).value=balance;
			{rdelim}
		{rdelim}

		if(mat_code_string!='')
		{ldelim}
			document.getElementById("qty_to_run_batch_final"+materialIdArray[count]).value=qty_to_run_batch;
		{rdelim}
	{rdelim}
{rdelim}
/***************************************** All New Javascript Function ***********************************/
function edit_submit()
{ldelim}
	document.getElementById("mode").value="edit_save";
	document.frmBatch.submit();
{rdelim}

function download_file(pro_path,file_name,ext)
{ldelim}
	location.href="{$smarty.config.modules}/download_module/file.php?file_path="+pro_path+"&file_name="+file_name+"&app_type="+ext;
{rdelim}

function set_action()
{ldelim}
	document.getElementById("demo").value=1;
{rdelim}
</script>
