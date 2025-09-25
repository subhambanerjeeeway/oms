<script type="text/javascript">
function insertRow(tableindex)
	
	{ldelim}
		obj=document.getElementById(tableid[tableindex]);
		if(document.getElementById("rowsel").value==obj.rows.length-1)
		{ldelim}
			var row1=obj.rows[0];
			
			var x=obj.insertRow(obj.rows.length);
			x.className=row1.className;
			x.onclick=checkRow;
			
			for(i=0;i<cols[tableindex].length;i++)
			{ldelim}
				
				var c1=x.insertCell(i);
				c1.align="center";
				switch(type[tableindex][i])
				{ldelim}
					case "text":
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="text" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value=""  '+extra[tableindex][i]+' />';
						break;
					case "dropdown":
						checkVar(i,c1,tableindex);	
						break;
					case "button":
						c1.innerHTML='<input type="button" value="Remove"  id="'+cols[tableindex][i]+(obj.rows.length-1)+'" style="width:77px;" onClick="deleteRow('+(obj.rows.length-1)+','+tableindex+')">';
						break;
					case "radio":
						c1.innerHTML='<input name="'+cols[tableindex][i]+'" type="radio" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value="'+(obj.rows.length-1)+'"  onclick="javascript: second_row(this.value);" />';
						
						break;
					case "file":
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="file" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value="'+(obj.rows.length-1)+'" '+extra[tableindex][i]+'  />';
						
						break;
					default:
						c1.innerHTML='<input name="'+cols[tableindex][i]+(obj.rows.length-1)+'" type="text" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" value=""  />';
				{rdelim}
				eval();
			{rdelim}
		{rdelim}
	{rdelim}
	
	
	
	function checkRow()
	{ldelim}
		if(typeof(this.rowIndex)=="undefined")	
			document.getElementById("rowsel").value="1";
		else
			document.getElementById("rowsel").value=this.rowIndex;
	{rdelim}
	
		
	
	function deleteRow(index,tableindex)
	{ldelim}
		obj=document.getElementById(tableid[tableindex]);
		
		if(obj.rows.length>2)
		{ldelim}
			obj.deleteRow(index);
		
			
			for(i=index;i<obj.rows.length;i++)
			{ldelim}
				var x=obj.rows[i];
				x.cells[6].innerHTML='<input type="button" value="Remove"  id="delete'+x.rowIndex+'" style="width:77px;" onClick="deleteRow('+x.rowIndex+','+tableindex+')">';
			{rdelim}
			
			
			for(i=index+1;i<=obj.rows.length;i++)
			{ldelim}
				for(j=0;j<cols[tableindex].length;j++)
				{ldelim}
					obj2=document.getElementById(String(cols[tableindex][j])+String(i));
					obj2.name=String(cols[tableindex][j])+String(i-1);
					obj2.id=String(cols[tableindex][j])+String(i-1);
				{rdelim}

			{rdelim}
		{rdelim}
	{rdelim}
</script>
