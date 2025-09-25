<script language="javascript">
function calculatePercentage(original_value,percentage)
{ldelim}
	var original_value_percentage =Number((original_value*percentage)/100);
	original_value=Number(original_value)+Number(original_value_percentage);
	return original_value;
{rdelim}

function calculate_total_labels()
{ldelim}
	var label_quantity=Number(document.getElementById("label_quantity").value);
	var label_tolerance=Number(document.getElementById("label_tolerance").value);
	var total_labels=calculatePercentage(label_quantity,label_tolerance);
	document.getElementById("requested_amt").value=total_labels;
{rdelim}


function closeToggleBox()
{ldelim}
	document.getElementById("demodiv").style.display='none';
{rdelim}
function onReadyState() 
	{ldelim}
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			var xmlDocArray=xmlDoc.split("^");
			document.getElementById("chk_room").innerHTML = xmlDocArray[0];
			
     		{rdelim}
	{rdelim}

function toggleBox(iState,str) // 1 visible, 0 hidden
{ldelim}
	
	var myWidth = 0, myHeight = 0;
	if( typeof( window.innerWidth ) == 'number' ) 
	{ldelim}
		myWidth = window.innerWidth;
		myHeight = window.innerHeight;
	{rdelim} 
	else if( document.documentElement && ( document.documentElement.clientWidth || document.documentElement.clientHeight ) ) 
	{ldelim}
		myWidth = document.documentElement.clientWidth;
		myHeight = document.documentElement.clientHeight;
	{rdelim} 
	else if( document.body && ( document.body.clientWidth || document.body.clientHeight )) 
	{ldelim}
		myWidth = document.body.clientWidth;
		myHeight = document.body.clientHeight;
	{rdelim}
	var Width = myWidth+900;
	var hight= myHeight;
	document.getElementById("headerTD").innerHTML="<u><b><font color='black'>Allocation Of This Material</font></b></u>";
	var obj = document.layers ? document.layers["demodiv"] :
	document.getElementById ?  document.getElementById("demodiv").style :
	document.all["demodiv"].style;
	obj.display = document.layers ? (iState ? "block" : "none") :(iState ? "block" : "none");
	document.getElementById("demodiv").style.left=Width/130;
	document.getElementById("demodiv").style.top=hight/10;

	sendRequest("../ajax/batch_processing.php","mat_id="+str+"&action_type=allocted_mat","POST");
{rdelim}

function download_file(pro_path,file_name,ext)
{ldelim}
	location.href="{$smarty.config.modules}/download_module/file.php?file_path="+pro_path+"&file_name="+file_name+"&app_type="+ext;
{rdelim}

function submit_form()
{ldelim}
	
	if(document.getElementById("label_quantity").value=='')
	{ldelim}
		alert("Please enter label Quantity");
		document.getElementById("label_quantity").focus();
		return false;
	{rdelim}
	if(document.getElementById("label_tolerance").value=='')
	{ldelim}
		alert("Please enter the Wastage Tolerance");
		document.getElementById("label_tolerance").focus();
		return false;
	{rdelim}
	document.getElementById("mode").value="add_new";
	document.frmRequestLabel.submit();
	
{rdelim}
function edit_form()
{ldelim}
	document.getElementById("mode").value="edit_labels";
	document.frmRequestLabel.submit();
{rdelim}
</script>