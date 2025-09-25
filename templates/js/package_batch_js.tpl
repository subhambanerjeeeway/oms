<script language="javascript">
/***************************************** All New Javascript Function ***********************************/
function submit_form()
{ldelim}
	document.getElementById("mode").value="add_new";
	document.frmBatch.submit();
{rdelim}

function edit_form()
{ldelim}
	document.getElementById("mode").value="edit_save";
	document.frmBatch.submit();
{rdelim}


/***********************************Ajax Part**********************************/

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
</script>