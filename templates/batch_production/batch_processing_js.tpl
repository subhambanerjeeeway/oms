<script language="javascript">
	function submit_form()
	{ldelim}
		if(document.getElementById("room_status").value==1)
		{ldelim}
			document.getElementById("mode").value="add_new";
			document.frmBatch.submit();
		{rdelim}else{ldelim}
			alert("Your selected room is allocated to another batch with in your time span. Please select other. ");
			return false;
		{rdelim}
	{rdelim}
	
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
	
	function request_reprint()
	{ldelim}
		alert("called")
		if(isNaN(document.getElementById("txtReprint").value))
		{ldelim}
			alert("Plese enter correct value for order reprints");
			document.getElementById("txtReprint").focus();
		{rdelim}
		{ldelim}
			var total=Number(document.getElementById("txtAmount").value)+Number(document.getElementById("txtReprint").value);
			document.getElementById("reprint").innerHTML="Total label is "+total;
			sendRequest("../ajax/batch_processing.php","batch_id="+document.getElementById("bat_id").value+"&request="+document.getElementById("txtReprint").value+"&action_type=request_label_reprint&prev_amount="+document.getElementById("txtAmount").value,"POST");
		{rdelim}
	{rdelim}
	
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
			
			var topic1=topic.substring(pos3+1,topic.length);
			var num1=parseInt(topic1);
			if(topic==1)
			{ldelim}
					var val="{$batch_code}";
				//alert(val);
					if(val == 0){ldelim}
					document.getElementById("txtBatch").value=n2;
					{rdelim}
					document.getElementById("get_material").innerHTML = content;
			{rdelim}
			if(topic==2)
			{ldelim}
					document.getElementById("chk_room").innerHTML = content;
			{rdelim}
			if(text==3)
			{ldelim}
					document.getElementById("again_chk").innerHTML = content;
			{rdelim}
			if(text==6)
			{ldelim}
					
					document.getElementById("reprint").innerHTML = content;
					window.location.reload(true);
			{rdelim}
			
	{rdelim}
	{rdelim}
	
	
	function onReadyState2() 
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
			
			var topic1=topic.substring(pos3+1,topic.length);
			var num1=parseInt(topic1);
			
			if(topic==3)
			{ldelim}
					document.getElementById("room_status").value=n2;
					document.getElementById("again_chk").innerHTML = content;
			{rdelim}
			
	{rdelim}
	{rdelim}
	
	function call_again()
	{ldelim}
		if(document.getElementById("from_date").value > document.getElementById("to_date").value)
		{ldelim}	
			alert("End Date must be grater than Start date.");
			document.getElementById("from_date").value="0";
			document.getElementById("from_date").focus();
			return false;
		{rdelim}else{ldelim}
			sendRequest_room_check("../ajax/batch_processing.php","room_id="+document.getElementById("pro_room").value+"&start_date="+document.getElementById("from_date").value+"&end_date="+document.getElementById("to_date").value+"&batch_id="+document.getElementById("bat_id").value+"&action_type_again=check_room_again","POST");
			setTimeout('javascript: call_again();',2000);
		{rdelim}
	{rdelim}
	
	function validate_date()
	{ldelim}
		if(document.getElementById("to_date").value.search(/\s/)!=-1)
		{ldelim}
			if(document.getElementById("from_date").value > document.getElementById("to_date").value)
			{ldelim}
				alert("End Date must be grater than Start date.");
				document.getElementById("from_date").value="";
				document.getElementById("from_date").focus();
				return false;
			{rdelim}
		{rdelim}
	{rdelim}
</script>
<script language="javascript" type="text/javascript">setTimeout('javascript: call_again();',1000);</script>
