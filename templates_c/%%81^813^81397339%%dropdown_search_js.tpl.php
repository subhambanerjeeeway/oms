<?php /* Smarty version 2.6.18, created on 2016-06-06 13:58:48
         compiled from js/dropdown_search_js.tpl */ ?>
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
		/****************************************************   FOR DELIVERY RECEIVER SECTION******************/
		if(text==5)
		{
		      document.getElementById("boxMaterial").innerHTML = content;
		}
		/****************************************************************************************************/	
		/********************************   DIFFERENT VENDOR WITH SAME MATERIAL EXIST CHECKING***************************/
		if(text==6)
		{
		      document.getElementById("material_exist").innerHTML = content;
		}
		/********************************     END DIFFERENT VENDOR WITH SAME MATERIAL  *************************/
        /********************************      COMMON SEARCH FUNCTION    ***********************************/
		if(n2==100)
		{
		      document.getElementById(topic).innerHTML = content;
		}
		/********************************     END OF COMMON SEARCH FUNCTION      ******************************/
		/*************************************   MATERIAL TEST TYPE  ************************************/
		if(topic==7)
		{
		      document.getElementById("test_name"+n2).innerHTML = content;
		}
		/**********************************    END    ******************************************/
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
//****************************  COMON SEARCH FUNCTION  ************

function common_search_function(string,div_name,tab_name,field_name,field_val,text_field_name,text_area_div)
{
	//alert(string);
	if(string!=\',\')
	{
	  document.getElementById(div_name).style.display="block";
	  sendRequest("../ajax/search.php","table_name="+tab_name+"&field_name="+field_name+"&field_val="+field_val+"&text_field_name="+text_field_name+"&div_name="+div_name+"&str="+string+"&text_area_div="+text_area_div,"POST");
	  document.getElementById("txtDiv").value=1;
	}else{
	  alert("Please enter only characters not special characters.");
	}
}

//****************************  END OF COMMON SEARCH FUNCTION  ***********

function delivery_receiver(str,action)
{
	
	if(action=="show_material")
	{
	 // document.getElementById("boxMaterial").style.display="block";alert(str);
	  sendRequest("../ajax/ajax_delivery_receiver.php","topic=show_material&po_id="+str,"POST");
	}
}
function no_div(str)
	{
		//alert(str);
		document.getElementById(str).style.display="none";
	}
//++++++++++++++++++++++++++++++++++++++    END+++++++++++++++++++++++++++++/
//++++++++++++++++++++++++++++++++++++   DIFFERENT VENDOR UNDER SAME MATERIAL   ++++++++++++++++++++++++++/
function same_material(mat_id)
{
   var ven_id=document.getElementById("vendor_mat").value;
   //alert(mat_id); 
   sendRequest("../ajax/material_ajax.php","topic=diff_vendor&mat_id="+mat_id+"&ven_id="+ven_id,"POST");
}
//+++++++++++++++++++++++++++++++++++++++++   END  ++++++++++++++++++++++++++++++++++++++++++++++++/


//**********************************************    select material test name   **************************************/
function ajax_call(cat_id,count_num)
{
   //alert(count_num);
   sendRequest("../ajax/material_ajax.php","topic=select_test_type&test_category_id="+cat_id+"&row_no="+count_num,"POST");
}

//*******************************************************    end   *********************************************/
function add_new(str,str2,txt_area_name,on_key_up,div_id)/////////////############################################## For director
{
 cur ="<input type=\\"text\\" name=\\""+txt_area_name+"\\" cols=\\"20\\" rows=\\"1\\" class=\\"txtbox\\" id=\\""+txt_area_name+"\\" onkeyup=\\""+on_key_up+"\\" value=\\""+str2+"\\">";
 cur+="<input type=\'hidden\'   id=\'"+txt_area_name+"_idval\'  name=\'"+txt_area_name+"_idval\'  value=\'"+str+"\'>";
 document.getElementById(div_id).innerHTML=cur;
// alert(cur);
}
function close_search_div()
{
		if(document.getElementById("txtDiv").value==1){
			document.getElementById(\'search_item\').style.display=\'none\';	
			document.getElementById(\'search_item_code\').style.display=\'none\';	
		}
}
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}
</script>
'; ?>
