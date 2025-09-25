<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:00
         compiled from js/insertRow_js.tpl */ ?>
<script type="text/javascript">
function insertRow(tableindex)
	{
		obj=document.getElementById(tableid[tableindex]);
		if(document.getElementById("rowsel").value==obj.rows.length-1)
		{
			var row1=obj.rows[0];
			//alert(row1);
			var x=obj.insertRow(obj.rows.length);
			
			x.className=row1.className;
			x.onclick=checkRow;
			
			for(i=0;i<cols[tableindex].length;i++)
			{
				
				var c1=x.insertCell(i);
				
				c1.align="left";
				switch(type[tableindex][i])
				{
					case "text":
					    //alert(cols[tableindex][i]);
						//alert((obj.rows.length-1));
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="text" id="'+cols[tableindex][i]+(obj.rows.length-1)+'"  '+extra[tableindex][i]+' />';
						break;
					case "textarea":
					    	c1.innerHTML='<textarea name="'+cols[tableindex][i]+(obj.rows.length-1)+'"  id="'+cols[tableindex][i]+(obj.rows.length-1)+'"  '+extra[tableindex][i]+' /></textarea>';
						break;
					case "dropdown":
						checkVar(i,c1,tableindex);	
						break;
					case "button":
						c1.innerHTML='<input type="button" value="Remove"  id="'+cols[tableindex][i]+(obj.rows.length-1)+'" style="width:77px;" onClick="deleteRow('+(obj.rows.length-1)+','+tableindex+')">';
						break;
					case "radio":
						c1.innerHTML='<input name="'+cols[tableindex][i]+'" type="radio" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value="'+(obj.rows.length-1)+'"  onclick="javascript: second_row(this.value);" />';
						//alert(c1.innerHTML);
						break;
					case "file":
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="file" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value="'+(obj.rows.length-1)+'" '+extra[tableindex][i]+'  />';
						break;
					case "calendar":
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="text" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" size="10" onblur="ValidateForm_date(\''+cols[tableindex][i]+(obj.rows.length-1)+'\');" value=""  '+extra[tableindex][i]+' />';
						c1.innerHTML+='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/cal.gif" align="absmiddle" width="14" height="14" border="0" alt="Click Here to Pick up the date" id="img_'+cols[tableindex][i]+(obj.rows.length-1)+'" onClick="showCalendar(\''+cols[tableindex][i]+(obj.rows.length-1)+'\',\'img_'+cols[tableindex][i]+(obj.rows.length-1)+'\')" onmouseover="showCalendar(\''+cols[tableindex][i]+(obj.rows.length-1)+'\',\'img_'+cols[tableindex][i]+(obj.rows.length-1)+'\')" />';		
						break;
					case "image_action":
						x.id=(obj.rows.length-1);
						c1.innerHTML+='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/'+cols[tableindex][i]+'" align="absmiddle" onClick="move_function('+(obj.rows.length-1)+','+extra[tableindex][i]+' )" width="14" height="14" border="0" />';		
						break;
					case "image_action_delete":
						x.id=(obj.rows.length-1);
						c1.innerHTML+='<a href="javascript:deleteRow_onclick_image('+(obj.rows.length-1)+','+tableindex+')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" align="absmiddle" title="Delete This Row"  style="cursor:pointer;" width="14" height="14" border="0" /></a>';		
						break;
					case "image_action_insert":
						c1.innerHTML+='<a href="javascript:insertRow('+tableindex+')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" align="absmiddle" width="14" title="Add Another Row" height="14" border="0" style="cursor:pointer;"/></a>';		
						break;
					case "hidden":
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="hidden" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" '+extra[tableindex][i]+' />';
						break;
					case "label":
						c1.innerHTML='<label name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" '+extra[tableindex][i]+'></label>';
						break;
					case "generate_serial":
						var roe_no=cols[tableindex][i]+(obj.rows.length-2);
						var row_cu = obj.rows[roe_no];
						var html=Number(row_cu.cells[0].innerHTML)+1;
						c1.innerHTML=html;
						break;
					default:
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="text" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value=""  />';
				}
				eval();
			}
		}
	}
	
	function checkRow(index1)
	{
		if(typeof(index1)=="number")	
			document.getElementById("rowsel").value=index1;
		else if(typeof(this.rowIndex)=="undefined")	
			document.getElementById("rowsel").value=1;
		else
			document.getElementById("rowsel").value=this.rowIndex;
	}
	
		
	
	function deleteRow(index,tableindex)
	{
		obj=document.getElementById(tableid[tableindex]);
		
		//alert(tableid[tableindex]);
		if(obj.rows.length>2)
		{
			obj.deleteRow(index);
			
			for(i=index;i<obj.rows.length;i++)
			{
				var x=obj.rows[i];
				x.cells[cols[tableindex].length-1].innerHTML='<input type="button" value="Remove"  id="delete'+x.rowIndex+'" style="width:77px;" onClick="deleteRow('+x.rowIndex+','+tableindex+')">';
				
				
				/*****************************************       FOR UP AND DOWN IMAGE SECTION ONLY   **********/
				if(type[tableindex][cols[tableindex].length-5]=="image_action")
			    {
				    x.cells[cols[tableindex].length-5].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_right.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
				}
				
				if(type[tableindex][cols[tableindex].length-4]=="image_action")
			    {
				    x.cells[cols[tableindex].length-4].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_left.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
				}
				
				if(type[tableindex][cols[tableindex].length-3]=="image_action")
			    {
				    x.cells[cols[tableindex].length-3].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_up.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
				}
				
				if(type[tableindex][cols[tableindex].length-2]=="image_action")
			    {
				    x.cells[cols[tableindex].length-2].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_down.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
					var row_id=obj.rows[i];
					row_id.id=(x.rowIndex);
				}
				/*********************   END  ************************/
			}
			
			for(i=index+1;i<=obj.rows.length;i++)
			{
				for(j=0;j<cols[tableindex].length;j++)
				{
					
					if(type[tableindex][j]!="calendar" && document.getElementById(String(cols[tableindex][j])+String(i))!=null) 
					{
						obj2=document.getElementById(String(cols[tableindex][j])+String(i));
						obj2.name=String(cols[tableindex][j])+String(i-1);
						obj2.id=String(cols[tableindex][j])+String(i-1);
						//alert(obj2.id);
						 
					}
					else if(type[tableindex][j]=="calendar") 
					{
						obj2=document.getElementById(String(cols[tableindex][j])+String(i));
						obj2.name=String(cols[tableindex][j])+String(i-1);
						obj2.id=String(cols[tableindex][j])+String(i-1);
						obj3=document.getElementById("img_"+String(cols[tableindex][j])+String(i));
						obj3.removeAttribute("onClick");
						obj3.setAttribute("onClick","showCalendar('"+String(cols[tableindex][j])+String(i-1)+"','img_"+String(cols[tableindex][j])+String(i-1)+"')");
						obj3.removeAttribute("onmouseover");
						obj3.setAttribute("onmouseover","showCalendar('"+String(cols[tableindex][j])+String(i-1)+"','img_"+String(cols[tableindex][j])+String(i-1)+"')");
						obj3.id="img_"+String(cols[tableindex][j])+String(i-1);
					}
				}
			}
		}
	}
function deleteRow_onclick_image(index,tableindex)
	{
		obj=document.getElementById(tableid[tableindex]);
		
		//alert(tableid[tableindex]);
		if(obj.rows.length>2)
		{
			obj.deleteRow(index);
			
			for(i=index;i<obj.rows.length;i++)
			{
				var x=obj.rows[i];
				x.cells[cols[tableindex].length-1].innerHTML='<a href="javascript:deleteRow_onclick_image('+x.rowIndex+','+tableindex+')"><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" align="absmiddle"  width="14" height="14" border="0" /></a>';
				
				
				/*****************************************       FOR UP AND DOWN IMAGE SECTION ONLY   **********/
				if(type[tableindex][cols[tableindex].length-5]=="image_action")
			    {
				    x.cells[cols[tableindex].length-5].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_right.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
				}
				
				if(type[tableindex][cols[tableindex].length-4]=="image_action")
			    {
				    x.cells[cols[tableindex].length-4].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_left.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
				}
				
				if(type[tableindex][cols[tableindex].length-3]=="image_action")
			    {
				    x.cells[cols[tableindex].length-3].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_up.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
				}
				
				if(type[tableindex][cols[tableindex].length-2]=="image_action")
			    {
				    x.cells[cols[tableindex].length-2].innerHTML='<img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/arrow_down.gif" align="absmiddle" onClick="move_function('+(x.rowIndex)+','+extra[tableindex][i]+')" width="14" height="14" border="0" />';
					var row_id=obj.rows[i];
					row_id.id=(x.rowIndex);
				}
				/*********************   END  ************************/
			}
			
			for(i=index+1;i<=obj.rows.length;i++)
			{
				for(j=0;j<cols[tableindex].length;j++)
				{
					
					if(type[tableindex][j]!="calendar" && document.getElementById(String(cols[tableindex][j])+String(i))!=null) 
					{
						
						obj2=document.getElementById(String(cols[tableindex][j])+String(i));
						
						obj2.name=String(cols[tableindex][j])+String(i-1);
						
						obj2.id=String(cols[tableindex][j])+String(i-1);
					
						
						 
					}
					else if(type[tableindex][j]=="calendar") 
					{
						obj2=document.getElementById(String(cols[tableindex][j])+String(i));
						obj2.name=String(cols[tableindex][j])+String(i-1);
						obj2.id=String(cols[tableindex][j])+String(i-1);
						obj3=document.getElementById("img_"+String(cols[tableindex][j])+String(i));
						obj3.removeAttribute("onClick");
						obj3.setAttribute("onClick","showCalendar('"+String(cols[tableindex][j])+String(i-1)+"','img_"+String(cols[tableindex][j])+String(i-1)+"')");
						obj3.removeAttribute("onmouseover");
						obj3.setAttribute("onmouseover","showCalendar('"+String(cols[tableindex][j])+String(i-1)+"','img_"+String(cols[tableindex][j])+String(i-1)+"')");
						obj3.id="img_"+String(cols[tableindex][j])+String(i-1);
					}
				}
			}
		}
	}
</script>