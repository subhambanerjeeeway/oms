<script language="javascript">
var tableid=new Array();
	tableid[1]="tab1";
	
	var cols=new Array();
	cols[1]=new Array();
	cols[1][0]='';
	cols[1][1]='txtQuestion';
	cols[1][2]='txtSvalue';
	cols[1][3]='txtAvalue';
	cols[1][4]='txtPat';
	cols[1][5]='arrow_right.gif';
	cols[1][6]='arrow_left.gif';
	cols[1][7]='arrow_up.gif';
	cols[1][8]='arrow_down.gif';
	cols[1][9]='insert';
	cols[1][10]='delete_second';
	
	
						
 	var type=new Array();
	type[1]=new Array();
	type[1][0]='generate_serial';
	type[1][1]='text';
	type[1][2]='text';
	type[1][3]='hidden';
	type[1][4]='hidden';
	type[1][5]='image_action';
	type[1][6]='image_action';
	type[1][7]='image_action';
	type[1][8]='image_action';
	type[1][9]='image_action_insert';
	type[1][10]='image_action_delete';
	
	
	var extra=new Array();
	
	extra[1]=new Array();
	extra[1][1]='class="textarea_text" size="70"';
	extra[1][2]='class="textarea_text"';
	extra[1][5]='1';
	extra[1][6]='2';
	extra[1][7]='3';
	extra[1][8]='4';
	
	
	
	
	 function checkVar(i,c1,tableindex)
	{ldelim}
	 
		
	{rdelim}

	function move_function(row_number,type)
	{ldelim}
		/**************************  PRESENT ARRAY   ****************/
		var presentArray_sub=new Array();
		var presentArray_Sval=new Array();
		var presentArray_Aval=new Array();
		var presentArray_pat=new Array();
		var presentArray_serial=new Array();
		/***************************   END OF PRESENT ARRAY  ***********/
		/**************************  PAST ARRAY   ****************/
		var nextArray_sub=new Array();
		var nextArray_Sval=new Array();
		var nextArray_Aval=new Array();
		var nextArray_pat=new Array();
		var nextArray_serial=new Array();
		/***************************   END OF PAST ARRAY  ***********/
		obj=document.getElementById('tab1');
		var row_length=obj.rows.length;
		var row = obj.rows[row_number];
		var total_row_in_table=row_length-1;
		
		/*********************   FOR MOVE DOWN ONLY  ***************/
		if(type==4){ldelim}
				var next_row_no=Number(row_number)+1;
				if(document.getElementById("txtPat"+row_number).value==0)
				{ldelim}
						presentArray_serial[1]=row.cells[0].innerHTML;
						presentArray_sub[1]=document.getElementById("txtQuestion"+row_number).value;
						presentArray_Sval[1]=document.getElementById("txtSvalue"+row_number).value;
						presentArray_Aval[1]=document.getElementById("txtAvalue"+row_number).value;
						presentArray_pat[1]="0";
						var count=2;
						for(var t=next_row_no;t<=total_row_in_table;t++)
						{ldelim}
							if(document.getElementById("txtPat"+t).value==0)
							{ldelim}
									var next_row=t;
									break;
							{rdelim}else{ldelim}
									var next_row=row_number;
							{rdelim}
						{rdelim}
						for(var t=next_row_no;t<=total_row_in_table;t++)
						{ldelim}
							
					
									var rownm = obj.rows[t];	
									if(document.getElementById("txtPat"+t).value > 0)
									{ldelim}
										presentArray_serial[count]=rownm.cells[0].innerHTML;
										presentArray_sub[count]=document.getElementById("txtQuestion"+t).value;
										presentArray_Sval[count]=document.getElementById("txtSvalue"+t).value;
										presentArray_Aval[count]=document.getElementById("txtAvalue"+t).value;
										presentArray_pat[count]=document.getElementById("txtPat"+t).value;
										count++;
									{rdelim}	else{ldelim}
										break;
									{rdelim}
										
								
							
						{rdelim}
						var presentArr_count=count-1;
						if(document.getElementById("txtPat"+next_row).value == 0)
						{ldelim}
										var count=2;
										var next_array_row=Number(next_row)+1;
										var rownm = obj.rows[next_row];
										nextArray_serial[1]=rownm.cells[0].innerHTML;
										nextArray_sub[1]=document.getElementById("txtQuestion"+next_row).value;
										nextArray_Sval[1]=document.getElementById("txtSvalue"+next_row).value;
										nextArray_Aval[1]=document.getElementById("txtAvalue"+next_row).value;
										nextArray_pat[1]="0";
					
										for(var j=next_array_row;j<=total_row_in_table;j++)
										{ldelim}
											
											if(document.getElementById("txtPat"+j).value > 0)
													{ldelim}
														var rownm = obj.rows[j];
														nextArray_serial[count]=rownm.cells[0].innerHTML;
														nextArray_sub[count]=document.getElementById("txtQuestion"+j).value;
														nextArray_Sval[count]=document.getElementById("txtSvalue"+j).value;
														nextArray_Aval[count]=document.getElementById("txtAvalue"+j).value;
														nextArray_pat[count]=document.getElementById("txtPat"+j).value;
														count++;
													{rdelim}else{ldelim}
														break;
													{rdelim}
										{rdelim}
										var nextArr_count=count-1;
						{rdelim}
					
					{rdelim}
					if(document.getElementById("txtPat"+row_number).value > 0)
					{ldelim}
						for(var t=next_row_no;t<row_length;t++)
						{ldelim}
							if(document.getElementById("txtPat"+t).value > 0)
							{ldelim}
								var status_sub=1;
								next_row_no=t;
								break;
							{rdelim}
						{rdelim}
					{rdelim}
					
					if(status_sub==1)
					{ldelim}
						var stat_row=row_number;
						var end_row=next_row_no;
					{rdelim}
				
				
			
		{rdelim}	//******************  END OF TYPE 4
		/************************  END OF MOVE DOWN   ***************/
		/*********************   FOR MOVE UP ONLY  ***************/
		if(type==3){ldelim}
				var next_row_no=Number(row_number)+1;
				if(document.getElementById("txtPat"+row_number).value==0)
				{ldelim}
						var rownm = obj.rows[row_number];
						presentArray_serial[1]=rownm.cells[0].innerHTML;
						presentArray_sub[1]=document.getElementById("txtQuestion"+row_number).value;
						presentArray_Sval[1]=document.getElementById("txtSvalue"+row_number).value;
						presentArray_Aval[1]=document.getElementById("txtAvalue"+row_number).value;
						presentArray_pat[1]="0";
						var count=2;
						
						for(var t=next_row_no;t<=total_row_in_table;t++)
						{ldelim}
									if(document.getElementById("txtPat"+t).value > 0)
									{ldelim}
										var rownm = obj.rows[t];
										presentArray_serial[count]=rownm.cells[0].innerHTML;
										presentArray_sub[count]=document.getElementById("txtQuestion"+t).value;
										presentArray_Sval[count]=document.getElementById("txtSvalue"+t).value;
										presentArray_Aval[count]=document.getElementById("txtAvalue"+t).value;
										presentArray_pat[count]=document.getElementById("txtPat"+t).value;
										count++;
									{rdelim}	else{ldelim}
										break;
									{rdelim}
						{rdelim}
						var presentArr_count=count-1;
						var prev_row_no=row_number-1;
						for(var t=prev_row_no;t>=1;t--)
						{ldelim}
							if(document.getElementById("txtPat"+t).value==0)
							{ldelim}
									var next_row=t;
									break;
							{rdelim}else{ldelim}
									var next_row=row_number;
							{rdelim}
						{rdelim}
						if(document.getElementById("txtPat"+next_row).value == 0)
						{ldelim}
										var count=2;
										var next_array_row=Number(next_row)+1;
										var rownm = obj.rows[next_row];
										nextArray_serial[1]=presentArray_serial[1];
										presentArray_serial[1]=rownm.cells[0].innerHTML;
										nextArray_sub[1]=document.getElementById("txtQuestion"+next_row).value;
										nextArray_Sval[1]=document.getElementById("txtSvalue"+next_row).value;
										nextArray_Aval[1]=document.getElementById("txtAvalue"+next_row).value;
										nextArray_pat[1]="0";
										for(var j=next_array_row;j<row_number;j++)
										{ldelim}
											if(document.getElementById("txtPat"+j).value > 0)
													{ldelim}
														var rownm = obj.rows[j];
														nextArray_serial[count]=rownm.cells[0].innerHTML;
														nextArray_sub[count]=document.getElementById("txtQuestion"+j).value;
														nextArray_Sval[count]=document.getElementById("txtSvalue"+j).value;
														nextArray_Aval[count]=document.getElementById("txtAvalue"+j).value;
														nextArray_pat[count]=document.getElementById("txtPat"+j).value;
														count++;
													{rdelim}else{ldelim}
														break;
													{rdelim}
										{rdelim}
										var nextArr_count=count-1;
						{rdelim}
					{rdelim}
					if(document.getElementById("txtPat"+row_number).value > 0)
					{ldelim}
						var nn=Number(row_number)-1;
						for(var t=nn;t<row_length;t++)
						{ldelim}
							if(document.getElementById("txtPat"+t).value > 0)
							{ldelim}
								var status_sub=1;
								next_row_no=t;
								break;
							{rdelim}
						{rdelim}
					{rdelim}
					if(status_sub==1)
					{ldelim}
						var stat_row=row_number;
						var end_row=next_row_no;
					{rdelim}
		{rdelim}
		/************************  END OF MOVE UP   ***************/
		/*************************   FOR UP AND DOWN SECTION ONLY  */////////////////
		if(type==4 && status_sub!=1)
			{ldelim}
				var total_loop=Number(row_number)+Number(nextArr_count)-1;
				var next_count=1;
				for(i=row_number;i<=total_loop;i++)
				{ldelim}
					var row_cu = obj.rows[i];
					var html=row_cu.cells[1].innerHTML;
					var arry_sub=html.split("&nbsp;");
					leng=arry_sub.length-1;
					if(nextArray_pat[next_count] > 0)
					{ldelim}
						if(nextArray_pat[next_count] > 1)
						{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}
					{rdelim}else{ldelim}
						if(arry_sub[leng])
						{ldelim}
								var next_html=arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								row_cu.cells[1].innerHTML=html;
						{rdelim}
					{rdelim}
					if(next_count == 1)
					{ldelim}
					   row_cu.cells[0].innerHTML=presentArray_serial[1];
					 {rdelim}
					 else{ldelim}
					 	row_cu.cells[0].innerHTML=nextArray_serial[next_count];
					{rdelim}
					document.getElementById("txtQuestion"+i).value=nextArray_sub[next_count];
					document.getElementById("txtSvalue"+i).value=nextArray_Sval[next_count];
					document.getElementById("txtAvalue"+i).value=nextArray_Aval[next_count];
					document.getElementById("txtPat"+i).value=nextArray_pat[next_count];
					next_count++;
				{rdelim}
				var next_row=i;
				var next_count=1;
				var total_loop=Number(next_row)+Number(presentArr_count)-1;
				for(i=next_row;i<=total_loop;i++)
				{ldelim}
					var row_cu = obj.rows[i];
					var html=row_cu.cells[1].innerHTML;
					var arry_sub=html.split("&nbsp;");
					leng=arry_sub.length-1;
					
					if(presentArray_pat[next_count] > 0)
					{ldelim}
						if(presentArray_pat[next_count] > 1)
						{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}
					{rdelim}else{ldelim}
						if(arry_sub[leng])
						{ldelim}
								var next_html=arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								row_cu.cells[1].innerHTML=html;
						{rdelim}
					{rdelim}
					if(next_count == 1)
					   row_cu.cells[0].innerHTML=nextArray_serial[1];
					 else
					 	row_cu.cells[0].innerHTML=presentArray_serial[next_count];
					document.getElementById("txtQuestion"+i).value=presentArray_sub[next_count];
					document.getElementById("txtSvalue"+i).value=presentArray_Sval[next_count];
					document.getElementById("txtAvalue"+i).value=presentArray_Aval[next_count];
					document.getElementById("txtPat"+i).value=presentArray_pat[next_count];
					next_count++;
				{rdelim}
			{rdelim}
			
			if(type==3 && status_sub!=1)
			{ldelim}
				
				var next_count=1;
				var total_loop=Number(next_row)+Number(presentArr_count)-1;
				for(i=next_row;i<=total_loop;i++)
				{ldelim}
					var row_cu = obj.rows[i];
					var html=row_cu.cells[1].innerHTML;
					var arry_sub=html.split("&nbsp;");
					leng=arry_sub.length-1;
					row_cu.cells[0].innerHTML=presentArray_serial[next_count];
					if(presentArray_pat[next_count] > 0)
					{ldelim}
						if(presentArray_pat[next_count] > 1)
						{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}
					{rdelim}else{ldelim}
						if(arry_sub[leng])
						{ldelim}
								var next_html=arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								row_cu.cells[1].innerHTML=html;
						{rdelim}
					{rdelim}
					document.getElementById("txtQuestion"+i).value=presentArray_sub[next_count];
					document.getElementById("txtSvalue"+i).value=presentArray_Sval[next_count];
					document.getElementById("txtAvalue"+i).value=presentArray_Aval[next_count];
					document.getElementById("txtPat"+i).value=presentArray_pat[next_count];
					next_count++;
				{rdelim}
				var next_row1=i;
				
				var total_loop=Number(next_row1)+Number(nextArr_count)-1;
				var next_count=1;
				for(i=next_row1;i<=total_loop;i++)
				{ldelim}
					var row_cu = obj.rows[i];
					var html=row_cu.cells[1].innerHTML;
					var arry_sub=html.split("&nbsp;");
					leng=arry_sub.length-1;
					row_cu.cells[0].innerHTML=nextArray_serial[next_count];
					if(nextArray_pat[next_count] > 0)
					{ldelim}
						if(nextArray_pat[next_count] > 1)
						{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								var next_html="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}
					{rdelim}else{ldelim}
						if(arry_sub[leng])
						{ldelim}
								var next_html=arry_sub[leng];
								row_cu.cells[1].innerHTML=next_html;
						{rdelim}else{ldelim}
								row_cu.cells[1].innerHTML=html;
						{rdelim}
					{rdelim}
					document.getElementById("txtQuestion"+i).value=nextArray_sub[next_count];
					document.getElementById("txtSvalue"+i).value=nextArray_Sval[next_count];
					document.getElementById("txtAvalue"+i).value=nextArray_Aval[next_count];
					document.getElementById("txtPat"+i).value=nextArray_pat[next_count];
					next_count++;
				{rdelim}
			{rdelim}
			
			if(type==3 || type==4)
			{ldelim}
				if(status_sub==1)
					{ldelim}
						prev_step=document.getElementById("txtQuestion"+stat_row).value;
						prev_sval=document.getElementById("txtSvalue"+stat_row).value;
						prev_aval=document.getElementById("txtAvalue"+stat_row).value;
						
						document.getElementById("txtQuestion"+stat_row).value=document.getElementById("txtQuestion"+end_row).value;
						document.getElementById("txtSvalue"+stat_row).value=document.getElementById("txtSvalue"+end_row).value;		
						document.getElementById("txtAvalue"+stat_row).value=document.getElementById("txtAvalue"+end_row).value;
						
						document.getElementById("txtQuestion"+end_row).value=prev_step;
						document.getElementById("txtSvalue"+end_row).value=prev_sval;
						document.getElementById("txtAvalue"+end_row).value=prev_aval;
					{rdelim}
			{rdelim}
	
		/***********************************     END OF UP AND DOWN SECTION ONLY                 *******************/
		/**************************  MOVE RIGHT PORTION    ***********************/
	
		if(type==1)
		{ldelim}
			obj=document.getElementById('tab1');
			var row_length=obj.rows.length;
			
			var row = obj.rows[row_number];
			prev_row_number=Number(row_number)-1;
			next_row_number=Number(row_number)+1;
		   if(document.getElementById("txtPat"+row_number).value == 0 && document.getElementById("txtPat"+prev_row_number).value == 0)
		   {ldelim}
		   			var row = obj.rows[row_number];
					question=document.getElementById("txtQuestion"+row_number).value;
					row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+"a";
					row.cells[1].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+row.cells[1].innerHTML;
					document.getElementById("txtQuestion"+row_number).value=question;
					row.cells[4].innerHTML='<input type="hidden" name="txtPat'+row_number+'" id="txtPat'+row_number+'" value="1">';
					
					for(num=next_row_number;num<row_length;num++)
									{ldelim}
													if(document.getElementById("txtPat"+num).value == 1)
													{ldelim}
														
														var rownm = obj.rows[num];
														question=document.getElementById("txtQuestion"+num).value;
														rownm.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;=>";
														rownm.cells[1].innerHTML='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txtQuestion'+num+'" id="txtQuestion'+num+'" value="'+question+'" size="70">';
														
														rownm.cells[4].innerHTML='<input type="hidden" name="txtPat'+num+'" id="txtPat'+num+'" value="2">';
														
												{rdelim}else{ldelim}
														break;
												{rdelim}
									{rdelim}
					/**************    DECREASE SERIAL NUMBER  *************/
					for( i=next_row_number;i<Number(row_length);i++)
					{ldelim}
						if(document.getElementById("txtPat"+i).value == 0)
						{ldelim}
							var row = obj.rows[i];
							serial_val=row.cells[0].innerHTML;
							serial=Number(serial_val)-1;
							row.cells[0].innerHTML=serial;
						{rdelim}
					{rdelim}
					
					/***************************ENS OF DECREASE*************/
		   {rdelim}else{ldelim}
		   			if(document.getElementById("txtPat"+row_number).value == 0 && document.getElementById("txtPat"+prev_row_number).value == 1)
					{ldelim}
		   				var row = obj.rows[row_number];
						var row_prev=obj.rows[prev_row_number];
						serial_value=row_prev.cells[0].innerHTML;
						var serial_value=serial_value.split("&nbsp;");
						leng=serial_value.length-1;
						serial_value=serial_value[leng];
						serial_value=toAscii (serial_value) ;
						serial_value=Number(serial_value)+1;
						if(serial_value <= 122)
						{ldelim}
							serial_value=asciiTostring (serial_value);
						{rdelim}
						question=document.getElementById("txtQuestion"+row_number).value;
						row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
						row.cells[1].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+row.cells[1].innerHTML;
						document.getElementById("txtQuestion"+row_number).value=question;
						row.cells[4].innerHTML='<input type="hidden" name="txtPat'+row_number+'" id="txtPat'+row_number+'" value="1">';
						for(i=next_row_number;i< row_length;i++)
						{ldelim}
							if(document.getElementById("txtPat"+i).value == 0)
							{ldelim}
								var row = obj.rows[i];
								serial_val=row.cells[0].innerHTML;
								serial=Number(serial_val)-1;
								row.cells[0].innerHTML=serial;
							{rdelim}
						{rdelim}
					{rdelim}else{ldelim}
						/***********************  IF BOTH ARE SUB UNDER PARENT *******************/
						if(document.getElementById("txtPat"+row_number).value == 1 && document.getElementById("txtPat"+prev_row_number).value == 1)
						{ldelim}
								/*	var row = obj.rows[row_number];
		   							question=document.getElementById("txtQuestion"+row_number).value;
									row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;=>";
									row.cells[1].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+row.cells[1].innerHTML;
									document.getElementById("txtQuestion"+row_number).value=question;
									row.cells[4].innerHTML='<input type="hidden" name="txtPat'+row_number+'" id="txtPat'+row_number+'" value="2">';
									for(num=next_row_number;num<Number(row_length);num++)
									{ldelim}
										if(document.getElementById("txtPat"+num).value == 1)
										{ldelim}
											var row = obj.rows[num];
											serial_val=row.cells[0].innerHTML;
											var serial_value=serial_val.split("&nbsp;");
											leng=serial_value.length-1;
											serial_value=serial_value[leng];//alert(serial_value);
											serial_value=toAscii (serial_value) ;
											serial_value=Number(serial_value)-1;
											serial_value=asciiTostring (serial_value);
											row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
										{rdelim}else{ldelim}
											break;
										{rdelim}
									{rdelim}*/
									
						{rdelim}
					/*******************************  END OF SUB UNDER PARENT******************/
					{rdelim}
		   {rdelim}
		   if(document.getElementById("txtPat"+row_number).value == 1 && document.getElementById("txtPat"+prev_row_number).value == 2)
					{ldelim}
								var row = obj.rows[row_number];
								question=document.getElementById("txtQuestion"+row_number).value;
								row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;=>";
								row.cells[1].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+row.cells[1].innerHTML;
								document.getElementById("txtQuestion"+row_number).value=question;
								row.cells[4].innerHTML='<input type="hidden" name="txtPat'+row_number+'" id="txtPat'+row_number+'" value="2">';
								for(num=next_row_number;num<Number(row_length);num++)
								{ldelim}
									if(document.getElementById("txtPat"+num).value == 1)
									{ldelim}
										var row = obj.rows[num];
										serial_val=row.cells[0].innerHTML;
										var serial_value=serial_val.split("&nbsp;");
										leng=serial_value.length-1;
										serial_value=serial_value[leng];//alert(serial_value);
										serial_value=toAscii (serial_value) ;
										serial_value=Number(serial_value)-1;
										serial_value=asciiTostring (serial_value);
										row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
									{rdelim}else{ldelim}
										break;
									{rdelim}
								{rdelim}
					{rdelim}
			if(document.getElementById("txtPat"+row_number).value == 0 && document.getElementById("txtPat"+prev_row_number).value == 2)
					{ldelim}
								
								for(num=next_row_number;num<row_length;num++)
									{ldelim}
													if(document.getElementById("txtPat"+num).value == 1)
													{ldelim}
														
														var rownm = obj.rows[num];
														question=document.getElementById("txtQuestion"+num).value;
														rownm.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;=>";
														rownm.cells[1].innerHTML='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="txtQuestion'+num+'" id="txtQuestion'+num+'" value="'+question+'" size="70">';
														rownm.cells[4].innerHTML='<input type="hidden" name="txtPat'+num+'" id="txtPat'+num+'" value="2">';
														
												{rdelim}else{ldelim}
														break;
												{rdelim}
									{rdelim}
								
								
								if(document.getElementById("txtPat"+prev_row_number).value != 2)
								{ldelim}
										for(num=prev_row_number;num>2;num--)
											{ldelim}
												if(document.getElementById("txtPat"+num).value == 1)
												{ldelim}
													var row = obj.rows[num];
													serial_val=row.cells[0].innerHTML;
													var serial_value=serial_val.split("&nbsp;");
													leng=serial_value.length-1;
													serial_value=serial_value[leng];//alert(serial_value);
													serial_value=toAscii (serial_value) ;
													serial_value=Number(serial_value)-1;
													serial_value=asciiTostring (serial_value);
													row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
													break;
												{rdelim}else{ldelim}
													if(document.getElementById("txtPat"+num).value == 1)
													{ldelim}
														row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a";
														break
													{rdelim}
												{rdelim}
											{rdelim}
								{rdelim}
								
								for(num=prev_row_number;num > 0;num--)
								{ldelim}
									
									if(document.getElementById("txtPat"+num).value == 1)
									{ldelim}
										prev_row_number=Number(num);
										break;
									{rdelim}
								{rdelim}
								
								var row = obj.rows[row_number];
								var row_prev=obj.rows[prev_row_number];
								serial_value=row_prev.cells[0].innerHTML;
								var serial_value=serial_value.split("&nbsp;");
								leng=serial_value.length-1;
								serial_value=serial_value[leng];
								serial_value=toAscii (serial_value) ;
								serial_value=Number(serial_value)+1;
								if(serial_value <= 122)
								{ldelim}
									serial_value=asciiTostring (serial_value);
								{rdelim}
								question=document.getElementById("txtQuestion"+row_number).value;
								row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
								row.cells[1].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+row.cells[1].innerHTML;
								document.getElementById("txtQuestion"+row_number).value=question;
								row.cells[4].innerHTML='<input type="hidden" name="txtPat'+row_number+'" id="txtPat'+row_number+'" value="1">';
								for(num=next_row_number;num< row_length;num++)
								{ldelim}
									if(document.getElementById("txtPat"+num).value == 0)
									{ldelim}
										var row = obj.rows[num];
										serial_val=row.cells[0].innerHTML;
										serial=Number(serial_val)-1;
										row.cells[0].innerHTML=serial;
									{rdelim}
								{rdelim}
					{rdelim}
			if(document.getElementById("txtPat"+prev_row_number).value == 2)
						{ldelim}
									
						{rdelim}
		{rdelim}
		
		
		/**************************   END OF MOVE RIGHT  **********************/
		/**************************    START OF MOVE LEFT  **********************/
		if(type==2)
		{ldelim}
			var move_right=row_number;
			if(document.getElementById("txtPat"+row_number).value == 1)
			{ldelim}
					for(num=Number(move_right)+1;num<10000;num++)
					{ldelim}
						if(document.getElementById("txtPat"+num).value == 2 || document.getElementById("txtPat"+num).value == 1)
						{ldelim}
							move_function(move_right,4 );
							move_right=Number(move_right)+1;
						 {rdelim}
						else
							break;
					{rdelim}
					var val_inside_text=document.getElementById("txtQuestion"+move_right).value;
					var row_prev=obj.rows[Number(move_right)+1];
					serial_value1=row_prev.cells[0].innerHTML;
					var row_prev=obj.rows[move_right];
					//alert(serial_value1);
					row_prev.cells[0].innerHTML=serial_value1;
					
					actual_val=row_prev.cells[1].innerHTML;
					
					var actual_val=actual_val.split("&nbsp;");
					leng=actual_val.length-1;
					actual_val=actual_val[leng];
					/*alert(val_actual);*/
					
					row_prev.cells[1].innerHTML=actual_val;
					document.getElementById("txtQuestion"+move_right).value=val_inside_text;
					document.getElementById("txtPat"+move_right).value=0;
					
					for(num=Number(move_right)+1;num<10000;num++)
					{ldelim}
						if(document.getElementById("txtPat"+num).value == 0)
						{ldelim}
								var row_prev=obj.rows[num];
								serial_value=row_prev.cells[0].innerHTML;
								present_numbering=Number(serial_value)+1;
								row_prev.cells[0].innerHTML=present_numbering;
						{rdelim}
					{rdelim}
			{rdelim}
			if(document.getElementById("txtPat"+row_number).value == 2)
			{ldelim}
				var row = obj.rows[row_number];
				var value=document.getElementById("txtQuestion"+row_number).value;
				var present_html=row.cells[1].innerHTML;
				//alert(present_html);
				
				var present_number=row.cells[0].innerHTML;
				var actual_html=present_html.split("&nbsp;");
				actual_length=actual_html.length-1;
				var actual_number=present_number.split("&nbsp;");
				for(num=row_number-1;num>=2;num--)
					{ldelim}
						if(document.getElementById("txtPat"+num).value == 1)
						{ldelim}
										var row_prev=obj.rows[num];
										serial_value=row_prev.cells[0].innerHTML;
										var serial_value=serial_value.split("&nbsp;");
										leng=serial_value.length-1;
										serial_value=serial_value[leng];
										serial_value=toAscii (serial_value) ;
										serial_value=Number(serial_value)+1;
										if(serial_value <= 122)
										{ldelim}
											serial_value=asciiTostring (serial_value);
										{rdelim}
										//alert(serial_value);
										row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
										break;
						{rdelim}
					{rdelim}
				row.cells[1].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+actual_html[actual_length];
				var roe_id=1;
				document.getElementById("txtQuestion"+row_number).value=value;
				document.getElementById("txtPat"+row_number).value=1;
				if(document.getElementById("txtPat"+row_number).value==0)
				{ldelim}
						row.cells[5].innerHTML="<img src=\"{$smarty.config.image_path}/arrow_right.gif\"  id=\""+row_number+"\"  onclick=\"javascript: move_function('"+row_number+"','1');\" />";
				{rdelim}
				if(document.getElementById("txtPat"+row_number).value==1)
				{ldelim}
						row.cells[6].innerHTML="<img src=\"{$smarty.config.image_path}/arrow_left.gif\" id=\""+row_number+"\" onclick=\"javascript: move_function('"+row_number+"','2');\" />";
				{rdelim}
				
				for(num=Number(row_number)+1;num<=1000;num++)
				{ldelim}
					if(document.getElementById("txtPat"+num).value == 1)
					{ldelim}
								prevc=Number(num)-1;
								var row_prev=obj.rows[prevc];
								serial_value=row_prev.cells[0].innerHTML;
								row111=obj.rows[num];
								var serial_value=serial_value.split("&nbsp;");
								leng=serial_value.length-1;
								serial_value=serial_value[leng];
								serial_value=toAscii (serial_value) ;
								serial_value=Number(serial_value)+1;
								if(serial_value <= 122)
								{ldelim}
									serial_value=asciiTostring (serial_value);
								{rdelim}
								row111.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+serial_value;
					{rdelim}else{ldelim}
						break;
					{rdelim}
				{rdelim}
			{rdelim}
		{rdelim}check_serial();
	{rdelim}
	
	
	
function toAscii (str)  
{ldelim}
		symbols ="abcdefghijklmnopqrstuvwxyz";
		loc = symbols.indexOf(str);
		if (loc >-1) 
		{ldelim}
			Ascii_Decimal = 97 + loc;
			return (Ascii_Decimal);
		{rdelim}
{rdelim}
function asciiTostring (str)  
{ldelim}
		
		symbols1 = new Array("a","b","c","d","e","f","g","h","i","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z");
		for(i=0;i<26;i++){ldelim}
				if (toAscii (symbols1[i]) == str) 
				{ldelim}
					return (symbols1[i]);
				{rdelim}
		{rdelim}
{rdelim}
function check_serial()
{ldelim}
		obj=document.getElementById('tab1');
		var row_length=obj.rows.length;
		//alert(row_length);
		count=1;
		
		for(num=1;num<=row_length-1;num++)
		{ldelim}
			//alert("num="+num+"value="+document.getElementById("txtPat"+num).value);
			var row = obj.rows[num];
			if(document.getElementById("txtPat"+num).value == 0)
			{ldelim}
				row.cells[0].innerHTML=count;
				count=Number(count)+1;
				letter_count="a";
			{rdelim}else{ldelim}
				row.cells[0].innerHTML="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+letter_count;
				next_letter=toAscii(letter_count);
				count_let=Number(next_letter)+1;
				letter_count=asciiTostring(count_let);
			{rdelim}
		{rdelim}
		
{rdelim}
//setTimeout('javascript: check_serial();',2000);
</script>