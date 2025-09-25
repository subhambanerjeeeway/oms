<?php /* Smarty version 2.6.18, created on 2016-06-06 13:57:20
         compiled from js/specified_dropdownseach.js */ ?>
<script type="text/javascript" src="../ajax/ajax.js"></script> 
<?php echo '
<script language="javascript">
function onReadyState() 
{
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{
		var xmlDoc = req.responseText;
		//alert(xmlDoc);
		var pos=xmlDoc.indexOf(\'^\');
		var len=xmlDoc.length;
		var content=xmlDoc.substring(0,pos);
		//alert(content);
		
		var text=xmlDoc.substring(pos+1,len);
		//alert(text);
		var pos2=text.indexOf(\'^\');
		var n2=text.substring(0,pos2);
		//alert(n2);
		var topic=text.substring(pos2+1,text.length);
		
		//alert(topic);
		var num=parseInt(topic);
		var pos3=topic.indexOf(\'^\');
		var n3=topic.substring(0,pos3);
		
		var topic1=topic.substring(pos3+1,topic.length);
		var num1=parseInt(topic1);
		if(n2==1)
		{
		      document.getElementById(topic).innerHTML = content;
		      //document.getElementById("testtext").innerHTML = content;
		}
		if(n2==2)
		{
		      if(content==0)
			  {
				  	//alert("No record listed with your input. Please input other character.");
					document.getElementById("vendor").value="";
					document.getElementById("vendor_idval").value="";
					document.getElementById("search_vendor").style.display="none";
			  }else{
			  		document.getElementById(topic).innerHTML = content;
			  }
		}
}
}

//****************************  COMMON SEARCH FUNCTION  ************

function specified_search_function(string,div_name,tab_name,field_name,field_val,text_field_name,text_area_div,action_type)
{
	// alert(div_name);
	if(string!=\',\')
	{
	  document.getElementById(div_name).style.display="block";
	  sendRequest("../ajax/specified_search.php","table_name="+tab_name+"&field_name="+field_name+"&field_val="+field_val+"&text_field_name="+text_field_name+"&div_name="+div_name+"&str="+string+"&text_area_div="+text_area_div+"&action_type="+action_type,"POST");
	  document.getElementById("txtDiv").value=1;
	}else{
	  alert("Please enter only characters not special characters.");
	}
}


function specified_search_function_for_qc(string,div_name,tab_name,field_name,field_val,text_field_name,text_area_div,action_type)
{
	//alert(field_val);
	if(string!=\',\')
	{
	  document.getElementById(div_name).style.display="block";
	  sendRequest("../ajax/specified_search_for_qc.php","table_name="+tab_name+"&field_name="+field_name+"&field_val="+field_val+"&text_field_name="+text_field_name+"&div_name="+div_name+"&str="+string+"&text_area_div="+text_area_div+"&action_type="+action_type,"POST");
	  document.getElementById("txtDiv").value=1;
	}else{
	  alert("Please enter only characters not special characters.");
	}
}



//****************************  END OF COMMON SEARCH FUNCTION  ***********
function add_new(str,str2,txt_area_name,on_key_up,div_id)/////////////############################################## For director
{
	//alert(str2);
cur ="<input type=\\"text\\" id=\\"commonSearchField\\" name=\\""+txt_area_name+"\\" cols=\\"20\\" rows=\\"1\\" class=\\"txtboxs\\" value=\\"\\" AUTOCOMPLETE=OFF id=\\""+txt_area_name+"\\" onkeyup=\\""+on_key_up+"\\">";
 cur+="<input type=\'hidden\'   id=\'"+txt_area_name+"_idval\'  name=\'"+txt_area_name+"_idval\'  value=\'"+str+"\'>";
 document.getElementById(div_id).innerHTML=cur;
// alert(cur);
 document.getElementById(\'commonSearchField\').value=str2;
}
function add_new_cond(str,str2,txt_area_name,on_key_up,div_id)/////////////##############################################
{
	cur ="<input type=\\"text\\" name=\\""+txt_area_name+"\\" class=\\"txtbox\\" value=\\"\\" autocomplete==\\"off\\" id=\\""+txt_area_name+"\\" onkeyup=\\""+on_key_up+"\\">";

 	cur+="<input type=\'hidden\'   id=\'"+txt_area_name+"_idval\'  name=\'"+txt_area_name+"_idval\'  value=\'"+str+"\'>";

 	document.getElementById(div_id).innerHTML=cur;
 	document.getElementById(txt_area_name).value=str2;
}
function close_search_div()
{
		if(document.getElementById("txtDiv").value==1){
			if(document.getElementById(\'search_material\'))
				document.getElementById(\'search_material\').style.display=\'none\';
			if(document.getElementById(\'search_vendor\'))	
				document.getElementById(\'search_vendor\').style.display=\'none\';
			if(document.getElementById(\'item_item\'))	
				document.getElementById(\'item_item\').style.display=\'none\';	
			if(document.getElementById(\'item_code\'))	
				document.getElementById(\'item_code\').style.display=\'none\';	
		}
	}
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}
function no_div(str)
	{
		//alert(str);
		document.getElementById(str).style.display="none";
	}
</script>
'; ?>

