<?php /* Smarty version 2.6.18, created on 2020-07-09 06:47:13
         compiled from purchaseorder/new_po_js.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'regex_replace', 'purchaseorder/new_po_js.tpl', 113, false),array('modifier', 'escape', 'purchaseorder/new_po_js.tpl', 113, false),array('modifier', 'print_r', 'purchaseorder/new_po_js.tpl', 204, false),array('modifier', 'strip', 'purchaseorder/new_po_js.tpl', 215, false),)), $this); ?>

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
	{
		switch(String(tableindex)+String(i))
		{
			case '00':
				var hasMaterial=false;
				<?php $_from = $this->_tpl_vars['vendor_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k'] => $this->_tpl_vars['f']):
?>
					if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['k']; ?>
 && document.getElementById("vendor_idval").value!="")
					{
						hasMaterial=true;
						c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_po.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'material_name','var' => $this->_tpl_vars['f'],'extra' => " onchange=\"getExtension()\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					}
				<?php endforeach; endif; unset($_from); ?>
				if(!hasMaterial)
				{
					c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_po.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'material_name','var' => $this->_tpl_vars['materials'],'extra' => "onchange=\"getExtension()\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				}
				
				break;
			case '02':
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'product_name','var' => $this->_tpl_vars['products'],'extra' => "",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case '06':
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['unittypes'],'extra' => "\" class=\"textbox_class_white_background\" disabled\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		}		
	}
		
//   GET ALL INFORMATION  FROM THIS FUNCTION  	


function getExtension()
  {
	var chk_ven=check_vendor();
	obj=document.getElementById("tab2");
	var x=obj.rows[i];
	tableindex=0;
	str="";
	
	
	var if_chk_val=0;
	if(typeof(chk_ven)=="undefined")
	{
		var conf=confirm("The material associated with this vendor has no pricing information or not available as of now.Do you want to go to vendor material page?");
		if(conf==true)
		{
			location.href="<?php echo $this->_config[0]['vars']['material']; ?>
/vendor_material_pricing.php?page_action=vendor&color=B1&mat_v_id="+document.getElementById("ven_mat_id").value+"&mat_id="+document.getElementById("material_id").value;
		}else{
			document.getElementById("vendor").value="";
		}
	}
	/*****************    GET PRICING   *******************/
	next_p=i;
	qty=document.getElementById("qty"+next_p).value;
	var break_loop=0;
	var constant_val=0;
	<?php $_from = $this->_tpl_vars['prices']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list_f']):
?>//FOREACH 1
	  if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['list_f']['vendor_id']; ?>
 && document.getElementById("material"+i).value==<?php echo $this->_tpl_vars['list_f']['material_master_id']; ?>
 )//IF 1
	   {

		if(break_loop==0)
		{
			if(qty >=<?php echo $this->_tpl_vars['list_f']['min_qty']; ?>
 && qty<=<?php echo $this->_tpl_vars['list_f']['max_qty']; ?>
)
				{
					var final_cost=<?php echo $this->_tpl_vars['list_f']['cost']; ?>
;
					var final_cost_basis_id=<?php echo $this->_tpl_vars['list_f']['cbmvalue']; ?>
;
					var factor_val="<?php echo $this->_tpl_vars['list_f']['unit_amount']; ?>
";
					var current_max_val=<?php echo $this->_tpl_vars['list_f']['max_qty']; ?>
;
					document.getElementById("mat_des"+i).value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['list_f']['mmdescr'])) ? $this->_run_mod_handler('regex_replace', true, $_tmp, "/[\r\t\n]/", ' ') : smarty_modifier_regex_replace($_tmp, "/[\r\t\n]/", ' ')))) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
";
					break_loop=1;
				}else
				{
					var final_cost=<?php echo $this->_tpl_vars['list_f']['cost']; ?>
;
					var current_max_val=<?php echo $this->_tpl_vars['list_f']['max_qty']; ?>
;
					var factor_val="<?php echo $this->_tpl_vars['list_f']['unit_amount']; ?>
";
					var final_cost_basis_id=<?php echo $this->_tpl_vars['list_f']['cbmvalue']; ?>
;
					document.getElementById("mat_des"+i).value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['list_f']['mmdescr'])) ? $this->_run_mod_handler('regex_replace', true, $_tmp, "/[\r\t\n]/", ' ') : smarty_modifier_regex_replace($_tmp, "/[\r\t\n]/", ' ')))) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
";
				}
				
		}
				
	    }//IF 1
		
	<?php endforeach; endif; unset($_from); ?>//FOREACH 1		 
	
	
/*****************************************************/
/**************************    GET THE MAX PRICE VALUE W/R/T/ VENDOR*********/
	var constant_val=0;
		
	<?php $_from = $this->_tpl_vars['prices']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['f']):
?>//FOREACH 2
		if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['f']['vendor_id']; ?>
 && document.getElementById("material"+i).value==<?php echo $this->_tpl_vars['f']['material_master_id']; ?>
 )
		{
        		if(<?php echo $this->_tpl_vars['f']['max_qty']; ?>
 > constant_val)
			{
					
					max_count_price_val=<?php echo $this->_tpl_vars['f']['max_qty']; ?>
;
					constant_val=<?php echo $this->_tpl_vars['f']['max_qty']; ?>
;
					
			}
		}
	<?php endforeach; endif; unset($_from); ?>//FOREACH 2
/************************************  END  ****************************/
if(i >= 1){// IF 6
	num=Number(i)-1;
	next=i;
	obj_max_chk=document.getElementById("tab2");
	total_row_len=Number(obj_max_chk.rows.length);
	for(test_num=1;test_num<=total_row_len-1;test_num++)//FOREACH 3
	{
				
		if(test_num!=next)
		{
		if(document.getElementById("material"+String(next)).value > 0)
		{
		  if(document.getElementById("material"+String(test_num)).value==document.getElementById("material"+String(next)).value)
			{
				if_chk_val=1;
				break;
			}
		}
		   if_chk_val=0;
		}
	}//FOREACH 3
	if(if_chk_val == 1)// IF 3
	{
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
	}else{
		next_i=i;
		if(chk_ven==0) 
		{
		   document.getElementById("material"+i).value=0;
		   return false;
		}
		<?php $_from = $this->_tpl_vars['unittypes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }$this->_foreach['foo'] = array('total' => count($_from), 'iteration' => 0);
if ($this->_foreach['foo']['total'] > 0):
    foreach ($_from as $this->_tpl_vars['f']):
        $this->_foreach['foo']['iteration']++;
?>
			if(parseInt(document.getElementById("unit"+i).selectedIndex)-1==<?php echo ($this->_foreach['foo']['iteration']-1); ?>
)
			{
				var factor=<?php echo $this->_tpl_vars['f']['factor']; ?>
;
			}
		<?php endforeach; endif; unset($_from); ?>
		document.getElementById("itemno"+next_i).value="";
		document.getElementById("mat_des"+next_i).value="";		
		document.getElementById("unit"+next_i).value=0;
		document.getElementById("price"+next_i).value="";
		document.getElementById("extension"+next_i).value="";
		obj=document.getElementById("extension"+next_i);
		qty=document.getElementById("qty"+next_i).value;
		
		var inside=false;
		var itemExists=false;
/*INDRANIL - <?php echo ((is_array($_tmp=$this->_tpl_vars['prices'])) ? $this->_run_mod_handler('print_r', true, $_tmp) : print_r($_tmp)); ?>
*/
		<?php $_from = $this->_tpl_vars['prices']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['f']):
?>// FOR EACH 4
			if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['f']['vendor_id']; ?>
 && document.getElementById("material"+i).value==<?php echo $this->_tpl_vars['f']['material_master_id']; ?>
 )						
			{
				if(inside==false)//IF 5
				{
					itemExists=true;
					document.getElementById("mat_des"+i).value="<?php echo ((is_array($_tmp=((is_array($_tmp=$this->_tpl_vars['f']['mmdescr'])) ? $this->_run_mod_handler('regex_replace', true, $_tmp, "/[\r\t\n]/", ' ') : smarty_modifier_regex_replace($_tmp, "/[\r\t\n]/", ' ')))) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
";
					document.getElementById("show_material_id"+i).innerHTML=document.getElementById("material"+i).value;
					document.getElementById("itemno"+i).style.color="black";
					<?php if ($this->_tpl_vars['f']['item_no'] != ""): ?>
						document.getElementById("itemno"+i).value='<?php echo ((is_array($_tmp=$this->_tpl_vars['f']['item_no'])) ? $this->_run_mod_handler('strip', true, $_tmp) : smarty_modifier_strip($_tmp)); ?>
';
					<?php endif; ?>
					//++++++++++++++++++++++++   VERY INMPORTANT PORTION
					if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['f']['vendor_id']; ?>
 && document.getElementById("material"+i).value==<?php echo $this->_tpl_vars['f']['material_master_id']; ?>
 )
					{
											
											
					}
					//+++++++++++++++++++++++++++++++++++++++++++++++++++
					document.getElementById("unit"+i).value=final_cost_basis_id;
					document.getElementById("unit_amount"+i).value=<?php echo $this->_tpl_vars['f']['unit_amount']; ?>
;
					document.getElementById("unit_edit"+i).value=final_cost_basis_id;
					if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['f']['vendor_id']; ?>
 && document.getElementById("material"+i).value==<?php echo $this->_tpl_vars['f']['material_master_id']; ?>
 )// IF 4
					{
						if( qty>=<?php echo $this->_tpl_vars['f']['min_qty']; ?>
)//    CHANGE BY KUNAL
						{
					        	<?php if ($this->_tpl_vars['f']['cost']): ?>
							  if(qty > current_max_val)
								{
									conf=confirm("Your entered qty is more than the max quantity specified . Do you want to proceed?");
									if(conf==true)
									{
										document.getElementById("qty"+i).style.color="green";
										document.getElementById("price"+i).value=final_cost.toFixed(4);
										document.getElementById("extension"+i).focus();
										inside=true;
									}else{
										document.getElementById("qty"+i).value="";
										document.getElementById("extension"+i).focus();
										return false;
									}
								}else{
									document.getElementById("qty"+i).style.color="black";
									document.getElementById("price"+i).value=final_cost.toFixed(4);
									inside=true;
								}
							<?php endif; ?>
						}
					}// IF 4
				}// IF 5
			}
		<?php endforeach; endif; unset($_from); ?>// FOR EACH 4
		if(!inside) 
			{
				 document.getElementById("qty"+i).style.color="red";
				 document.getElementById("price"+i).value="Undefined";
			}
		if(!itemExists) 
			{
				document.getElementById("itemno"+i).style.color="red";
				document.getElementById("itemno"+i).value="Undefined";
			}
							
		price=document.getElementById("price"+i).value;
		var value=(Number(qty)*Number(price))/factor_val;
		document.getElementById("unit_amount"+i).value=factor_val;
		if (!isNaN(value)) 
		obj.value=value.toFixed(2); 
		else
		obj.value="0";
							//insertRow(0);
	}// IF 3	
}
}
	

function getMaterials()
	{
		obj=document.getElementById("tab2");
		var hasMaterial=false;
		<?php $_from = $this->_tpl_vars['vendor_materials']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['k'] => $this->_tpl_vars['f']):
?>
		 
		 if(document.getElementById("vendor_idval").value==<?php echo $this->_tpl_vars['k']; ?>
)
			{
			 
				hasMaterial=true;
				
				document.getElementById("ven_mat_id").value=<?php echo $this->_tpl_vars['f'][0]['ven_mat_id']; ?>

				for(i=1;i<obj.rows.length;i++)
				{
					var matIndex=document.getElementById("material"+i).value;
					obj.rows[i].cells[0].innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_po.tpl", 'smarty_include_vars' => array('name' => "material'+i+'",'id' => "material'+i+'",'class' => "",'field' => 'material_name','var' => $this->_tpl_vars['f'],'extra' => "onblur=\"\" onchange=\"getExtension()\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					document.getElementById("material"+i).value=matIndex;
					
				}
				
				var edit_state=(document.getElementById("original_ven_id").value > 0 && document.getElementById("conf_chk").value > 0);
				if(edit_state){
					conf=confirm("The vendor selected is not associated with the current material record. Choose 'OK' to continue with current vendor and clear the material list or Choose 'Cancel' to revert to previous Vendor & Material selection. ");
				}
		if(conf==false){
			<?php $_from = $this->_tpl_vars['vendor_sel']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['f']):
?>

					if(document.getElementById("original_ven_id").value==<?php echo $this->_tpl_vars['f']['id']; ?>
)
					{
								window.location.reload();
					}
				
<?php endforeach; endif; unset($_from); ?>
			}
			
			else if(conf==true || on_load_state==0){
					var row_length=obj.rows.length;
					for(i=row_length-1;i>1;i--)
					{
							obj.deleteRow(i);
					}
					
					document.getElementById('material1').value=0;
					document.getElementById('itemno1').value="";
					document.getElementById('qty1').value="";
					document.getElementById('unit1').value=0;
					document.getElementById('price1').value="";
					document.getElementById('extension1').value="";
					
			}
							 
				
				document.getElementById("conf_chk").value=1;
				on_load_state=0;
			}
		
		<?php endforeach; endif; unset($_from); ?>
		
		if(!hasMaterial)
			{
				if(document.getElementById("vendor_idval").value){
							hasMaterial=true;
							for(i=1;i<obj.rows.length;i++)
							{
								
								obj.rows[i].cells[0].innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_po.tpl", 'smarty_include_vars' => array('name' => "material'+i+'",'id' => "material'+i+'",'class' => "",'field' => 'material_name','var' => $this->_tpl_vars['materials'],'extra' => "disabled onblur=\"\" onchange=\"getExtension()\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							}
							
							var conf=confirm("Material associated with this vendor either has no pricing information or not available as of now.Do you want to go to vendor material page?");
							if(conf==true)
							{
								location.href="<?php echo $this->_config[0]['vars']['material']; ?>
/vendor_material_pricing.php?page_action=vendor&color=B1&mat_v_id="+document.getElementById("ven_mat_id").value+"&mat_id="+document.getElementById("material_id").value;
							}else{
								document.getElementById("vendor").value="";
							}
				}
			}
	}
	
</script>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<script>
	function onReadyState2() 
	{
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{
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
			{
				 if(content==0)
				 {
			   				alert("This PO has no material . So you can not send this PO.");
							return false;
				  }else{
				  			document.frmnewpo.mode.value='send';
							document.frmnewpo.target="_blank";
							//document.frmnewpo.submit();
				  }
			}
			if(text==7)
			{
				 if(content==0)
				 {
			   				alert("This PO has no material . So you can not send this PO.");
							return false;
				  }else{
				  			obj=document.getElementById(tableid);
							document.frmnewpo.maxrow.value=obj.rows.length;
				  			document.frmnewpo.mode.value='saveandsend';
							document.frmnewpo.target="_blank";
							//document.frmnewpo.submit();
				  }
			}
			if(n2==1)
			{
				 alert("Purchase Order Number already exist.Your current purchase order number is "+n3+". Now please press SAVE button");
				 document.getElementById("po_number").value=n3;
			   	return false;
			}else{
				document.frmnewpo.submit();
			}
			
     	}
	}
	function SubmitTheForm()
	{
	     if(document.getElementById("po_number").value==0 || document.getElementById("po_number").value=="")
			{
			   alert("Please enter purchase order number.");
			   document.getElementById("po_number").focus();
			   return false;
			}
		
		if(document.getElementById("vendor_idval").value=="" || document.getElementById("vendor_idval").value==0)
			{
			   alert("Please select a vendor.");
			   document.frmnewpo.vendor.focus();
			   return false;
			}
		
		if(document.getElementById("bill_to_id").value==0)
			{
			   alert("Please Select Bill To Address.");
			   document.getElementById("bill_to_id").focus;
			   return false;
			}
		if(document.getElementById("ship_to_id").value==0)
			{
			   alert("Please Select Ship To Address.");
			   document.getElementById("ship_to_id").focus;
			   return false;
			}
		if(document.getElementById("shipvia_id").value==0)
			{
			   alert("Please Select Ship Via.");
			   document.getElementById("shipvia_id").focus;
			   return false;
			}
		if(document.getElementById("fob_id").value==0)
			{
			   alert("Please Select FOB.");
			   document.getElementById("fob_id").focus;
			   return false;
			}
		if(document.getElementById("shipASAP").checked==false && document.getElementById("ship_by_date").value=="")
			{
			   alert("Please Select Ship Date.");
			   return false;
			}else{
				if(timeDifference('ship_by_date')==false)
				{
					return false;
				}
				
			}
		obj1=document.getElementById("tab2");
		var total_row123=obj1.rows.length-1;
		for(num=1;num<=total_row123;num++)
		{
		  if(document.getElementById("material"+num).value== 0)
		  {
		  	alert("Please select a material.");
			document.getElementById("material"+num).focus();
			return false;
			break;
		  }
		  if(document.getElementById("qty"+num).value== 0 || document.getElementById("qty"+num).value == "")
		  {
		  	alert("Please enter quantity.");
			document.getElementById("qty"+num).focus();
			return false;
			break;
		  }
		  if(document.getElementById("unit"+num).value== 0 || document.getElementById("unit"+num).value == "")
		  {
		  	alert("Please select a vendor whose has right material information .");
			
			return false;
			break;
		  }
		  if(document.getElementById("price"+num).value== 0 || document.getElementById("price"+num).value == "" || document.getElementById("price"+num).value == "Undefined")
		  {
		  	alert("Please select a vendor with right material information and enter integer qty.");
			document.getElementById("qty"+num).focus();
			return false;
			break;
		  }
		}
		obj=document.getElementById(tableid);
		document.frmnewpo.maxrow.value=obj.rows.length;
		
		if(document.getElementById("mode").value == "add")
		{
			document.getElementById("err_no").value=1;
		}else{
			document.getElementById("err_no").value=2;
		}
		if(document.getElementById("mode").value=="add"){
			sendRequest_room_check("../ajax/purchase_order.php","po_number="+document.getElementById("po_number").value+"&action_type=chk_po_number","POST");
		}else{
			
			document.frmnewpo.submit();
		}
	}
	function submitsend()
	{
	    
			sendRequest_room_check("../ajax/purchase_order.php","po_id="+document.getElementById("po_id").value+"&action_type=chk_material_in_po","POST");
		
	}
	
	function SaveAndSend()
	{
			
			sendRequest_room_check("../ajax/purchase_order.php","po_id="+document.getElementById("po_id").value+"&action_type=chk_material_in_po_resend","POST");
			
	}
	
	function see_preview()
	{
			document.frmnewpo.mode.value='preview';
			document.frmnewpo.target="_blank";
			SubmitTheForm();
	}
	function submitcancel()
	{
		
		document.frmnewpo.mode.value='cancel';
		document.frmnewpo.submit();
	}
	function check_vendor()
	{
			 i=document.frmnewpo.rowsel.value;
			//alert(document.getElementById("ven_mat_id").value);
			<?php $_from = $this->_tpl_vars['prices']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['f']):
?>
					if(document.getElementById("ven_mat_id").value==<?php echo $this->_tpl_vars['f']['vmid']; ?>
)
					{
					   <?php if ($this->_tpl_vars['f']['vmvendorstate'] == '0'): ?>
						 				 var where_to= confirm("This vendor corresponding to this material is not in active state.Do you really want to activate this vendor??");
										  if (where_to== true)
											{
											   location.href="<?php echo $this->_config[0]['vars']['material']; ?>
/material_vendor_info.php?mat_v_id=<?php echo $this->_tpl_vars['f']['vmid']; ?>
&mat_id=<?php echo $this->_tpl_vars['f']['material_master_id']; ?>
&page_action=vendor&color=B1";
											}
										else
											{
												 var check_cond=0;
												 document.getElementById("vendor").value="";
											}
						<?php else: ?>
										   document.getElementById("material_id").value=<?php echo $this->_tpl_vars['f']['material_master_id']; ?>

										   var check_cond=1;
					   <?php endif; ?>
					}	else{
					//alert(<?php echo $this->_tpl_vars['f']['vmid']; ?>
);
										 document.getElementById("material_id").value=<?php echo $this->_tpl_vars['f']['material_master_id']; ?>

										   var check_cond=1;
					}
			<?php endforeach; endif; unset($_from); ?>
	  return check_cond;
	}	
function chek_radio_button()
	{
		document.getElementById("shipDATE").checked=true;
	}	
function beginrefresh(){
		obj_refresh=document.getElementById("tab2");
		total_row=obj_refresh.rows.length;
		//alert(total_row);
		tot_re_val=0;
		for(re=1;re<total_row;re++)
		{
			tot_re_val=tot_re_val+Number(document.getElementById("extension"+re).value);
		}
		document.getElementById("txtTotalExt").value=tot_re_val.toFixed(2); 
		setTimeout("beginrefresh()",200);
}
</script>