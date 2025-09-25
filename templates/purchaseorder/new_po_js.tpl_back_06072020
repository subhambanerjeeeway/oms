
 <script type="text/javascript">
 	
	var tableid=new Array();
	tableid[0]="tab2";
	
	var cols=new Array();
	cols[0]=new Array();
	cols[0][0]='material';
	cols[0][1]='show_material_id';
	cols[0][2]='mat_des';
	cols[0][3]='itemno';
	cols[0][4]='qty';
	cols[0][5]='unit_amount';
	cols[0][6]='unit';
	cols[0][7]='unit_edit';
	cols[0][8]='price';
	cols[0][9]='extension';
	cols[0][10]='insert';
	cols[0][11]='delete_second';
	
 	var type=new Array();
	type[0]=new Array();
	type[0][0]='dropdown';
	type[0][1]='label';
	type[0][2]='textarea';
	type[0][3]='textarea';
	type[0][4]='text';
	type[0][5]='text';
	type[0][6]='dropdown';
	type[0][7]='hidden';
	type[0][8]='text';
	type[0][9]='text';
	type[0][10]='image_action_insert';
	type[0][11]='image_action_delete';
	
	var extra=new Array();
	extra[0]=new Array();
	extra[0][2]='readonly';
	extra[0][3]='readonly size="6"';
	extra[0][4]='size="6" onkeyup="getExtension()"';
	extra[0][5]='class="textbox_class_white_background" size="5" readonly';
	extra[0][8]='readonly size="8"';
	extra[0][9]='readonly size="10"';
	
	function checkVar(i,c1,tableindex)
	{ldelim}
		switch(String(tableindex)+String(i))
		{ldelim}
			case '00':
				var hasMaterial=false;
				{foreach from=$vendor_materials item=f key="k"}
					if(document.getElementById("vendor_idval").value=={$k} && document.getElementById("vendor_idval").value!="")
					{ldelim}
						hasMaterial=true;
						c1.innerHTML={include file="dropdown_po.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="material_name"  var=$f  extra=" onchange=\"getExtension()\"" return="yes"}
					{rdelim}
				{/foreach}
				if(!hasMaterial)
				{ldelim}
					c1.innerHTML={include file="dropdown_po.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="material_name"  var=$materials  extra="onchange=\"getExtension()\"" return="yes"}
				{rdelim}
				
				break;
			case '02':
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="product_name"  var=$products  extra="" return="yes"}
				break;
			case '06':
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$unittypes  extra=" class="textbox_class_white_background" disabled"  return="yes"}
		{rdelim}		
	{rdelim}
		
//   GET ALL INFORMATION  FROM THIS FUNCTION  	


function getExtension()
  {ldelim}
	var chk_ven=check_vendor();
	obj=document.getElementById("tab2");
	var x=obj.rows[i];
	tableindex=0;
	str="";
	
	
	var if_chk_val=0;
	if(typeof(chk_ven)=="undefined")
	{ldelim}
		var conf=confirm("The material associated with this vendor has no pricing information or not available as of now.Do you want to go to vendor material page?");
		if(conf==true)
		{ldelim}
			location.href="{$smarty.config.material}/vendor_material_pricing.php?page_action=vendor&color=B1&mat_v_id="+document.getElementById("ven_mat_id").value+"&mat_id="+document.getElementById("material_id").value;
		{rdelim}else{ldelim}
			document.getElementById("vendor").value="";
		{rdelim}
	{rdelim}
	/*****************    GET PRICING   *******************/
	next_p=i;
	qty=document.getElementById("qty"+next_p).value;
	var break_loop=0;
	var constant_val=0;
	{foreach from=$prices item=list_f}//FOREACH 1
	  if(document.getElementById("vendor_idval").value=={$list_f.vendor_id} && document.getElementById("material"+i).value=={$list_f.material_master_id} )//IF 1
	   {ldelim}

		if(break_loop==0)
		{ldelim}
			if(qty >={$list_f.min_qty} && qty<={$list_f.max_qty})
				{ldelim}
					var final_cost={$list_f.cost};
					var final_cost_basis_id={$list_f.cbmvalue};
					var factor_val="{$list_f.unit_amount}";
					var current_max_val={$list_f.max_qty};
					document.getElementById("mat_des"+i).value="{$list_f.mmdescr|regex_replace:"/[\r\t\n]/":" "|escape:html}";
					break_loop=1;
				{rdelim}else
				{ldelim}
					var final_cost={$list_f.cost};
					var current_max_val={$list_f.max_qty};
					var factor_val="{$list_f.unit_amount}";
					var final_cost_basis_id={$list_f.cbmvalue};
					document.getElementById("mat_des"+i).value="{$list_f.mmdescr|regex_replace:"/[\r\t\n]/":" "|escape:html}";
				{rdelim}
				
		{rdelim}
				
	    {rdelim}//IF 1
		
	{/foreach}//FOREACH 1		 
	
	
/*****************************************************/
/**************************    GET THE MAX PRICE VALUE W/R/T/ VENDOR*********/
	var constant_val=0;
		
	{foreach from=$prices item=f}//FOREACH 2
		if(document.getElementById("vendor_idval").value=={$f.vendor_id} && document.getElementById("material"+i).value=={$f.material_master_id} )
		{ldelim}
        		if({$f.max_qty} > constant_val)
			{ldelim}
					
					max_count_price_val={$f.max_qty};
					constant_val={$f.max_qty};
					
			{rdelim}
		{rdelim}
	{/foreach}//FOREACH 2
/************************************  END  ****************************/
if(i >= 1){ldelim}// IF 6
	num=Number(i)-1;
	next=i;
	obj_max_chk=document.getElementById("tab2");
	total_row_len=Number(obj_max_chk.rows.length);
	for(test_num=1;test_num<=total_row_len-1;test_num++)//FOREACH 3
	{ldelim}
				
		if(test_num!=next)
		{ldelim}
		if(document.getElementById("material"+String(next)).value > 0)
		{ldelim}
		  if(document.getElementById("material"+String(test_num)).value==document.getElementById("material"+String(next)).value)
			{ldelim}
				if_chk_val=1;
				break;
			{rdelim}
		{rdelim}
		   if_chk_val=0;
		{rdelim}
	{rdelim}//FOREACH 3
	if(if_chk_val == 1)// IF 3
	{ldelim}
		alert("You can not select the same material.");
		document.getElementById("material"+next).value=0;
		document.getElementById("show_material_id"+next).innerHTML='';
		document.getElementById("itemno"+next).value="";
		document.getElementById("mat_des"+next).value="";
		document.getElementById("qty"+next).value="";
		document.getElementById("unit"+next).value=0;
		document.getElementById("price"+next).value="";
		document.getElementById("extension"+next).value="";
		return false;
	{rdelim}else{ldelim}
		next_i=i;
		if(chk_ven==0) 
		{ldelim}
		   document.getElementById("material"+i).value=0;
		   return false;
		{rdelim}
		{foreach from=$unittypes item=f name=foo}
			if(parseInt(document.getElementById("unit"+i).selectedIndex)-1=={$smarty.foreach.foo.index})
			{ldelim}
				var factor={$f.factor};
			{rdelim}
		{/foreach}
		document.getElementById("itemno"+next_i).value="";
		document.getElementById("mat_des"+next_i).value="";		
		document.getElementById("unit"+next_i).value=0;
		document.getElementById("price"+next_i).value="";
		document.getElementById("extension"+next_i).value="";
		obj=document.getElementById("extension"+next_i);
		qty=document.getElementById("qty"+next_i).value;
		
		var inside=false;
		var itemExists=false;
/*INDRANIL - {$prices|print_r}*/
		{foreach from=$prices item=f}// FOR EACH 4
			if(document.getElementById("vendor_idval").value=={$f.vendor_id} && document.getElementById("material"+i).value=={$f.material_master_id} )						
			{ldelim}
				if(inside==false)//IF 5
				{ldelim}
					itemExists=true;
					document.getElementById("mat_des"+i).value="{$f.mmdescr|regex_replace:"/[\r\t\n]/":" "|escape:html}";
					document.getElementById("show_material_id"+i).innerHTML=document.getElementById("material"+i).value;
					document.getElementById("itemno"+i).style.color="black";
					{if $f.item_no ne ""}
						document.getElementById("itemno"+i).value='{$f.item_no|strip}';
					{/if}
					//++++++++++++++++++++++++   VERY INMPORTANT PORTION
					if(document.getElementById("vendor_idval").value=={$f.vendor_id} && document.getElementById("material"+i).value=={$f.material_master_id} )
					{ldelim}
											
											
					{rdelim}
					//+++++++++++++++++++++++++++++++++++++++++++++++++++
					document.getElementById("unit"+i).value=final_cost_basis_id;
					document.getElementById("unit_amount"+i).value={$f.unit_amount};
					document.getElementById("unit_edit"+i).value=final_cost_basis_id;
					if(document.getElementById("vendor_idval").value=={$f.vendor_id} && document.getElementById("material"+i).value=={$f.material_master_id} )// IF 4
					{ldelim}
						if( qty>={$f.min_qty})//    CHANGE BY KUNAL
						{ldelim}
					        	{if $f.cost}
							  if(qty > current_max_val)
								{ldelim}
									conf=confirm("Your entered qty is more than the max quantity specified . Do you want to proceed?");
									if(conf==true)
									{ldelim}
										document.getElementById("qty"+i).style.color="green";
										document.getElementById("price"+i).value=final_cost.toFixed(4);
										document.getElementById("extension"+i).focus();
										inside=true;
									{rdelim}else{ldelim}
										document.getElementById("qty"+i).value="";
										document.getElementById("extension"+i).focus();
										return false;
									{rdelim}
								{rdelim}else{ldelim}
									document.getElementById("qty"+i).style.color="black";
									document.getElementById("price"+i).value=final_cost.toFixed(4);
									inside=true;
								{rdelim}
							{/if}
						{rdelim}
					{rdelim}// IF 4
				{rdelim}// IF 5
			{rdelim}
		{/foreach}// FOR EACH 4
		if(!inside) 
			{ldelim}
				 document.getElementById("qty"+i).style.color="red";
				 document.getElementById("price"+i).value="Undefined";
			{rdelim}
		if(!itemExists) 
			{ldelim}
				document.getElementById("itemno"+i).style.color="red";
				document.getElementById("itemno"+i).value="Undefined";
			{rdelim}
							
		price=document.getElementById("price"+i).value;
		var value=(Number(qty)*Number(price))/factor_val;
		document.getElementById("unit_amount"+i).value=factor_val;
		if (!isNaN(value)) 
		obj.value=value.toFixed(2); 
		else
		obj.value="0";
							//insertRow(0);
	{rdelim}// IF 3	
{rdelim}
{rdelim}
	

function getMaterials()
	{ldelim}
		obj=document.getElementById("tab2");
		var hasMaterial=false;
		{foreach from=$vendor_materials item="f" key="k"}
		 
		 if(document.getElementById("vendor_idval").value=={$k})
			{ldelim}
			 
				hasMaterial=true;
				
				document.getElementById("ven_mat_id").value={$f[0].ven_mat_id}
				for(i=1;i<obj.rows.length;i++)
				{ldelim}
					var matIndex=document.getElementById("material"+i).value;
					obj.rows[i].cells[0].innerHTML={include file="dropdown_po.tpl" name="material'+i+'" id="material'+i+'" class="" field="material_name"  var=$f  extra="onblur=\"\" onchange=\"getExtension()\""  return="yes"}
					document.getElementById("material"+i).value=matIndex;
					
				{rdelim}
				
				var edit_state=(document.getElementById("original_ven_id").value > 0 && document.getElementById("conf_chk").value > 0);
				if(edit_state){ldelim}
					conf=confirm("The vendor selected is not associated with the current material record. Choose 'OK' to continue with current vendor and clear the material list or Choose 'Cancel' to revert to previous Vendor & Material selection. ");
				{rdelim}
		if(conf==false){ldelim}
			{foreach from=$vendor_sel item="f"}

					if(document.getElementById("original_ven_id").value=={$f.id})
					{ldelim}
								window.location.reload();
					{rdelim}
				
{/foreach}
			{rdelim}
			
			else if(conf==true || on_load_state==0){ldelim}
					var row_length=obj.rows.length;
					for(i=row_length-1;i>1;i--)
					{ldelim}
							obj.deleteRow(i);
					{rdelim}
					
					document.getElementById('material1').value=0;
					document.getElementById('itemno1').value="";
					document.getElementById('qty1').value="";
					document.getElementById('unit1').value=0;
					document.getElementById('price1').value="";
					document.getElementById('extension1').value="";
					
			{rdelim}
							 
				
				document.getElementById("conf_chk").value=1;
				on_load_state=0;
			{rdelim}
		
		{/foreach}
		
		if(!hasMaterial)
			{ldelim}
				if(document.getElementById("vendor_idval").value){ldelim}
							hasMaterial=true;
							for(i=1;i<obj.rows.length;i++)
							{ldelim}
								
								obj.rows[i].cells[0].innerHTML={include file="dropdown_po.tpl" name="material'+i+'" id="material'+i+'" class="" field="material_name"  var=$materials  extra="disabled onblur=\"\" onchange=\"getExtension()\""  return="yes"}
							{rdelim}
							
							var conf=confirm("Material associated with this vendor either has no pricing information or not available as of now.Do you want to go to vendor material page?");
							if(conf==true)
							{ldelim}
								location.href="{$smarty.config.material}/vendor_material_pricing.php?page_action=vendor&color=B1&mat_v_id="+document.getElementById("ven_mat_id").value+"&mat_id="+document.getElementById("material_id").value;
							{rdelim}else{ldelim}
								document.getElementById("vendor").value="";
							{rdelim}
				{rdelim}
			{rdelim}
	{rdelim}
	
</script>

{include file="js/insertRow_js.tpl"}

<script>
	function onReadyState2() 
	{ldelim}
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			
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
			{ldelim}
				 if(content==0)
				 {ldelim}
			   				alert("This PO has no material . So you can not send this PO.");
							return false;
				  {rdelim}else{ldelim}
				  			document.frmnewpo.mode.value='send';
							document.frmnewpo.target="_blank";
							//document.frmnewpo.submit();
				  {rdelim}
			{rdelim}
			if(text==7)
			{ldelim}
				 if(content==0)
				 {ldelim}
			   				alert("This PO has no material . So you can not send this PO.");
							return false;
				  {rdelim}else{ldelim}
				  			obj=document.getElementById(tableid);
							document.frmnewpo.maxrow.value=obj.rows.length;
				  			document.frmnewpo.mode.value='saveandsend';
							document.frmnewpo.target="_blank";
							//document.frmnewpo.submit();
				  {rdelim}
			{rdelim}
			if(n2==1)
			{ldelim}
				 alert("Purchase Order Number already exist.Your current purchase order number is "+n3+". Now please press SAVE button");
				 document.getElementById("po_number").value=n3;
			   	return false;
			{rdelim}else{ldelim}
				document.frmnewpo.submit();
			{rdelim}
			
     	{rdelim}
	{rdelim}
	function SubmitTheForm()
	{ldelim}
	     if(document.getElementById("po_number").value==0 || document.getElementById("po_number").value=="")
			{ldelim}
			   alert("Please enter purchase order number.");
			   document.getElementById("po_number").focus();
			   return false;
			{rdelim}
		
		if(document.getElementById("vendor_idval").value=="" || document.getElementById("vendor_idval").value==0)
			{ldelim}
			   alert("Please select a vendor.");
			   document.frmnewpo.vendor.focus();
			   return false;
			{rdelim}
		
		if(document.getElementById("bill_to_id").value==0)
			{ldelim}
			   alert("Please Select Bill To Address.");
			   document.getElementById("bill_to_id").focus;
			   return false;
			{rdelim}
		if(document.getElementById("ship_to_id").value==0)
			{ldelim}
			   alert("Please Select Ship To Address.");
			   document.getElementById("ship_to_id").focus;
			   return false;
			{rdelim}
		if(document.getElementById("shipvia_id").value==0)
			{ldelim}
			   alert("Please Select Ship Via.");
			   document.getElementById("shipvia_id").focus;
			   return false;
			{rdelim}
		if(document.getElementById("fob_id").value==0)
			{ldelim}
			   alert("Please Select FOB.");
			   document.getElementById("fob_id").focus;
			   return false;
			{rdelim}
		if(document.getElementById("shipASAP").checked==false && document.getElementById("ship_by_date").value=="")
			{ldelim}
			   alert("Please Select Ship Date.");
			   return false;
			{rdelim}else{ldelim}
				if(timeDifference('ship_by_date')==false)
				{ldelim}
					return false;
				{rdelim}
				
			{rdelim}
		obj1=document.getElementById("tab2");
		var total_row123=obj1.rows.length-1;
		for(num=1;num<=total_row123;num++)
		{ldelim}
		  if(document.getElementById("material"+num).value== 0)
		  {ldelim}
		  	alert("Please select a material.");
			document.getElementById("material"+num).focus();
			return false;
			break;
		  {rdelim}
		  if(document.getElementById("qty"+num).value== 0 || document.getElementById("qty"+num).value == "")
		  {ldelim}
		  	alert("Please enter quantity.");
			document.getElementById("qty"+num).focus();
			return false;
			break;
		  {rdelim}
		  if(document.getElementById("unit"+num).value== 0 || document.getElementById("unit"+num).value == "")
		  {ldelim}
		  	alert("Please select a vendor whose has right material information .");
			
			return false;
			break;
		  {rdelim}
		  if(document.getElementById("price"+num).value== 0 || document.getElementById("price"+num).value == "" || document.getElementById("price"+num).value == "Undefined")
		  {ldelim}
		  	alert("Please select a vendor with right material information and enter integer qty.");
			document.getElementById("qty"+num).focus();
			return false;
			break;
		  {rdelim}
		{rdelim}
		obj=document.getElementById(tableid);
		document.frmnewpo.maxrow.value=obj.rows.length;
		
		if(document.getElementById("mode").value == "add")
		{ldelim}
			document.getElementById("err_no").value=1;
		{rdelim}else{ldelim}
			document.getElementById("err_no").value=2;
		{rdelim}
		if(document.getElementById("mode").value=="add"){ldelim}
			sendRequest_room_check("../ajax/purchase_order.php","po_number="+document.getElementById("po_number").value+"&action_type=chk_po_number","POST");
		{rdelim}else{ldelim}
			
			document.frmnewpo.submit();
		{rdelim}
	{rdelim}
	function submitsend()
	{ldelim}
	    
			sendRequest_room_check("../ajax/purchase_order.php","po_id="+document.getElementById("po_id").value+"&action_type=chk_material_in_po","POST");
		
	{rdelim}
	
	function SaveAndSend()
	{ldelim}
			
			sendRequest_room_check("../ajax/purchase_order.php","po_id="+document.getElementById("po_id").value+"&action_type=chk_material_in_po_resend","POST");
			
	{rdelim}
	
	function see_preview()
	{ldelim}
			document.frmnewpo.mode.value='preview';
			document.frmnewpo.target="_blank";
			SubmitTheForm();
	{rdelim}
	function submitcancel()
	{ldelim}
		
		document.frmnewpo.mode.value='cancel';
		document.frmnewpo.submit();
	{rdelim}
	function check_vendor()
	{ldelim}
			 i=document.frmnewpo.rowsel.value;
			//alert(document.getElementById("ven_mat_id").value);
			{foreach from=$prices item=f}
					if(document.getElementById("ven_mat_id").value=={$f.vmid})
					{ldelim}
					   {if $f.vmvendorstate eq "0"}
						 				 var where_to= confirm("This vendor corresponding to this material is not in active state.Do you really want to activate this vendor??");
										  if (where_to== true)
											{ldelim}
											   location.href="{$smarty.config.material}/material_vendor_info.php?mat_v_id={$f.vmid}&mat_id={$f.material_master_id}&page_action=vendor&color=B1";
											{rdelim}
										else
											{ldelim}
												 var check_cond=0;
												 document.getElementById("vendor").value="";
											{rdelim}
						{else}
										   document.getElementById("material_id").value={$f.material_master_id}
										   var check_cond=1;
					   {/if}
					{rdelim}	else{ldelim}
					//alert({$f.vmid});
										 document.getElementById("material_id").value={$f.material_master_id}
										   var check_cond=1;
					{rdelim}
			{/foreach}
	  return check_cond;
	{rdelim}	
function chek_radio_button()
	{ldelim}
		document.getElementById("shipDATE").checked=true;
	{rdelim}	
function beginrefresh(){ldelim}
		obj_refresh=document.getElementById("tab2");
		total_row=obj_refresh.rows.length;
		//alert(total_row);
		tot_re_val=0;
		for(re=1;re<total_row;re++)
		{ldelim}
			tot_re_val=tot_re_val+Number(document.getElementById("extension"+re).value);
		{rdelim}
		document.getElementById("txtTotalExt").value=tot_re_val.toFixed(2); 
		setTimeout("beginrefresh()",200);
{rdelim}
</script>
