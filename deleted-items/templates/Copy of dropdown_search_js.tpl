<script type="text/javascript" src="../ajax/ajax.js"></script> 
{literal}
<script language="javascript">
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
		var topic=text.substring(pos2+1,text.length);
		var num=parseInt(topic);
		var pos3=topic.indexOf('^');
		var n3=topic.substring(0,pos3);
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		

		if(text==15) 
		{
			  document.getElementById("search_gmail").innerHTML = content;
		}
		/*  FOR MATERIAL SECTION ***********************************/
		if(text==1) 
		{
			  document.getElementById("value_edit").innerHTML = content;
		}
		
		if(text==2) 
		{
			  document.getElementById("value_edit_pricing").innerHTML = content;
		}
		/*************************************************/
		
}
}

function show_div(str)
{
   //alert(str);
   if(str==3)
    {
	   document.getElementById("fob").innerHTML='<input type="text" name="txtFob">';
	}
}
function edit_material(str)
    { 
		 //alert(str);
		 sendRequest("../ajax/material_ajax.php","topic=edit_material&vendor_id="+str,"POST");
    } 
function edit_second_row(str,vendor_id)
	{
		document.frmnewpo.mode.value="edit";
		var mat_id=document.getElementById("material_edit"+str).value;
		sendRequest("../ajax/material_ajax.php","topic=edit_material_pricing&vendor_id="+vendor_id+"&mat_id="+mat_id,"POST");
	}
function search_like_gmail(str)
{

if(str!=',')
{

 document.getElementById("search_gmail").style.display="block";
  sendRequest("../ajax/ajax.php","topic=search_like_gmail&str="+str,"POST");
 //alert("kunal");
 //document.getElementById("MakeModel").focus();
}
}

function add_new(str,str2)/////////////############################################## For director
{
 var cur=document.getElementById("txtArea").innerHTML;
 var old_val=document.getElementById("textarea2").value;
 var old_val2=document.getElementById("vendor_id").value;
 //alert(old_val);
 var mytool_array=old_val.split(",");
 var pos=old_val.indexOf('^');
 var len=mytool_array.length;
 var old_val1='';
 
 var mytool_array2=old_val2.split(",");
 var pos2=old_val2.indexOf('^');
 var len2=mytool_array2.length;
 var old_val21='';
 
 
 
 //alert(mytool_array[len-1]);
 for(var i=0;i<len-1;i++)
 {
 if(old_val1=='')
  old_val1=mytool_array[i];
 else
  old_val1=old_val1+","+mytool_array[i];
 }
 
  for(var i=0;i<len2-1;i++)
 {
 if(old_val21=='')
  old_val21=mytool_array2[i];
 else
  old_val21=old_val21+","+mytool_array2[i];
 
 }
 
 
 //alert(old_val1);
 if(!old_val1)
 	{
	str2=str2+",";
	}
 else
 	{
	str2=old_val1+","+str2+",";
	}
	
	
	if(!old_val21)
 	{
    str=str+",";
	}
 else
 	{
    str=old_val21+","+str+",";
	}
	
	
	
	
 cur ="<textarea name=\"txtDirector\" cols=\"26\" rows=\"2\" class=\"txtbox\" id=\"textarea2\" onkeyup=\"search_like_gmail(this.value);\">"+str2+"</textarea>";
 cur+="<input type='hidden'  id='vendor_id'  name='vendor_id'  value='"+str+"'>";
 //alert(cur);
 document.getElementById("txtArea").innerHTML=cur;
 
 //}

}
</script>
{/literal}
