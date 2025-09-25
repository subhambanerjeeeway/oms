<script type="text/javascript">
function insertRow()
	
	{ldelim}
		obj=document.getElementById(tableid);
		if(document.frmnewpo.rowsel.value==obj.rows.length-1)
		{ldelim}
			var row1=obj.rows[0];
			
			var x=obj.insertRow(obj.rows.length);
			x.className=row1.className;
			x.onclick=checkRow;
			
			for(i=0;i<cols.length;i++)
			{ldelim}
				
				var c1=x.insertCell(i);
				c1.align="center";
				switch(type[i])
				{ldelim}
					case "text":
						c1.innerHTML='<input name="'+cols[i]+(obj.rows.length-1)+'" type="text" id="'+cols[i]+(obj.rows.length-1)+'" value=""  onkeyup="getExtension()" />';
						
						break;
					case "dropdown":
						checkVar(i,c1);	
						break;
					case "button":
						c1.innerHTML='<input type="button" value="Remove"  id="'+cols[i]+(obj.rows.length-1)+'" style="width:77px;" onClick="deleteRow('+(obj.rows.length-1)+')">';
						break;
					default:
						c1.innerHTML='<input name="'+cols[i]+(obj.rows.length-1)+'" type="text" id="'+cols[i]+(obj.rows.length-1)+'" value=""  />';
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
	
		
	
	function deleteRow(index)
	{ldelim}
		obj=document.getElementById(tableid);
		
		if(obj.rows.length>2)
		{ldelim}
			obj.deleteRow(index);
		
			
			for(i=index;i<obj.rows.length;i++)
			{ldelim}
				var x=obj.rows[i];
				x.cells[6].innerHTML='<input type="button" value="Remove"  id="delete'+x.rowIndex+'" style="width:77px;" onClick="deleteRow('+x.rowIndex+')">';
			{rdelim}
			
			
			for(i=index+1;i<=obj.rows.length;i++)
			{ldelim}
				for(j=0;j<cols.length;j++)
				{ldelim}
					obj2=document.getElementById(String(cols[j])+String(i));
					obj2.name=String(cols[j])+String(i-1);
					obj2.id=String(cols[j])+String(i-1);
				{rdelim}

			{rdelim}
		{rdelim}
	{rdelim}
</script>
