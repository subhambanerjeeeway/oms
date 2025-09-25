{include file="js/calendar_time_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/insertRow_js.tpl"}
 <script type="text/javascript">
 	
	var tableid=new Array();
	tableid[1]="tab3";
	
	var cols=new Array();
	cols[1]=new Array();
	cols[1][0]='txtLabel';
	cols[1][1]='delete';
	
	
						
 	var type=new Array();
	type[1]=new Array();
	type[1][0]='text';
	type[1][1]='button';
	
	
	var extra=new Array();
	
	extra[1]=new Array();
	extra[1][0]='onkeyup="insertRow(1)" size=90';
	
	
	
	
	 function checkVar(i,c1,tableindex)
	{ldelim}
	 if(tableindex==1){ldelim}
		switch(i)
		{ldelim}
		      
		{rdelim}	
		{rdelim}	
		
	{rdelim}
	function submit_form()
	{ldelim}
		if(document.getElementById("batCode").value==0)
		{ldelim}
			alert("Please select a batch code.");
			return false;
		{rdelim}else{ldelim}
			obj=document.getElementById("tab3");
			document.getElementById("maxrow").value=obj.rows.length-1;
			document.getElementById("mode").value="add_new";
			document.frmPreproductionchk.submit();
			return true;
		{rdelim}
	{rdelim}
	function set_value(value)
	{ldelim}
		var state=0;
		{foreach from=$questions item=bat_type}
		   var batch_id={$bat_type.batch_id}
			if(batch_id==value){ldelim}
				//alert({$bat_type.type});
				var val="{$bat_type.type}";
				if(val){ldelim}
				//alert(val);
					document.getElementById("txtDoc").value=val;
					document.getElementById("txtDoc").readOnly = true;
					var state=1;
				{rdelim}
			{rdelim}
		
		{/foreach}
		if(state==0){ldelim}
			document.getElementById("txtDoc").value="";
			document.getElementById("txtDoc").readOnly = false;
		{rdelim}
	{rdelim}
</script>
{capture name=preeproductionchk}
<form name="frmPreproductionchk" method="post" action="">
<input type="hidden"  name="rowsel" id="rowsel" value="0" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mode" id="mode" value="" />
<table width="100%" class="table_class">
	<tr>
		<td colspan="3" class="txtBlackbold" align="center">Weeks & Leo Co.,Inc.</td>
	</tr>
	<tr>
		<td colspan="3" class="txtBlackbold_normal" align="center">Repackaging Document:<input type="text" name="txtDoc" id="txtDoc" value="" size="60" /></td>
	</tr>
</table>
<table width="100%" class="table_class">
	<tr>
		<td colspan="3" class="txtBlackbold_small" align="left">&nbsp;</td>
		<td width="53%" class="txtBlackbold_small">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="3" class="txtBlackbold_small" align="left">&nbsp;</td>
		<td class="txtBlackbold_small">Batch Code : {include file="dropdown.tpl" name="batCode" id="batCode" class="" field="batch_code"  var=$batch_code extra="onchange='javascript: set_value(this.value);'" }</td>
	</tr>
</table>

<table width="100%" class="table_class1"  id="tab3">

	<tr>
		
		<td width="89%" align="center" class="tab_td_bg">Text Label</td>
		<td width="11%" class="tab_td_bg" align="center">Action</td>
	</tr>
	<tr onclick="checkRow();">
		
	  <td  width="89%" align="center"><input type="text" size="90" name="txtLabel1" id="txtLabel1" onkeyup="insertRow(1);" /></td>
		
	  <td align="center"  ><input type="button" value="Remove"  id="delete" style="width:77px;" onClick="deleteRow(1,1)"></td>
	</tr>
</table>
<table width="100%">
	<tr><td align="center"><input type="button" name="btnSave" value="Submit" onclick="javascript: return submit_form();" /></td></tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.preeproductionchk  title=$title}
