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
		

		if(text==3) 
		{
			  document.getElementById("search_gmail").innerHTML = content;
		}
		/*  FOR MATERIAL SECTION ***********************************/
	
		/*************************************************/
		
}
}


function search_like_gmail_material(str)
{
	if(str!=',')
	{
	 document.getElementById("search_gmail").style.display="block";
	  sendRequest("../ajax/material_ajax.php","topic=search_like_gmail&str="+str,"POST");
	}
}

function add_new(str,str2)/////////////############################################## For director
{
 var cur=document.getElementById("txtArea").innerHTML;
 cur ="<textarea name=\"txtMaterialname\" cols=\"26\" rows=\"1\" class=\"txtbox\" id=\"textarea2\" onkeyup=\"search_like_gmail_material(this.value);\">"+str2+"</textarea>";
 cur+="<input type='hidden'   id='idval'  name='idval'  value='"+str+"'>";
 document.getElementById("txtArea").innerHTML=cur;
}
</script>
{/literal}
