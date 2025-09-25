<div style="width:100%; margin:20px 0 0 0">{capture name=vendor}</div>
{include file="js/calendar_js.tpl"}
{include file="js/insertRow_js.tpl"}
{include file="js/dropdown_search_js.tpl"}

<!-----------------------------------------------------------------------------------   PLEASE DONT CHANGE THIS JAVASCRIPT  ----------------------------------------->
 <script type="text/javascript">
 	
	var tableid=new Array();
	tableid[2]="tab_ref";
	
	var cols=new Array();
	
	cols[2]=new Array();
	cols[2][0]='text_box';
	cols[2][1]='mat_ref';
	cols[2][2]='insert';
	cols[2][3]='delete_second';
	
						
 	var type=new Array();
	
	type[2]=new Array();
	type[2][0]='text';
	type[2][1]='dropdown';
	type[2][2]='image_action_insert';
	type[2][3]='image_action_delete';
	
	var extra=new Array();
	
	extra[2]=new Array();
	
	
	
	 function checkVar(i,c1,tableindex)
	{ldelim}
       if(tableindex==2){ldelim}
		switch(i)
		{ldelim}
		      case 1:
				c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$mat_ref return="yes"}
				break;
		{rdelim}	
		{rdelim}	
		
	{rdelim}
		
/***************************   FOR SECONG ROW ONLY ***********************/

/*****************************  END OF ***************************/
</script>	

{literal}
<script language="javascript">
 function submit_form()
 {
	if(document.getElementById("txtName").value.search(/\S/)==-1)
	 {
	   alert("Please enter material name.");
	   document.getElementById("txtName").focus();
	   return false;
	 }
	 if(document.getElementById("selPatcat").value==0)
	 {
	   alert("Please select material category.");
	   document.getElementById("selPatcat").focus();
	   return false;
	 }
	
	document.frmMaterial.mode.value="add";
    document.frmMaterial.submit();
 }
</script>
{/literal}
<div style="width:100%; background:#eeeeee; padding:0 0 10px 0;">
<form name="frmMaterial" action="#" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" value=" " />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<table width="100%" border="0" cellspacing="0" cellpadding="3" align="center" style="background:#eeeeee; margin:20px 0 0 0;">

    <tr>
    <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Name </span></div></td>
    <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
      <input type="text"  class="txtboxs" name="txtName" id="txtName" AUTOCOMPLETE=OFF />
    </span></td>
  </tr>
  <tr>
    <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Description </span></div></td>
    <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
      <input type="text"  class="txtboxs"name="txtDescr" AUTOCOMPLETE=OFF />
    </span></td>
  </tr>
<tr>
        <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Strength</span></div></td>
       
        <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px"><input name="matStrength" id="matStrength" type="text"  class="txtboxs" value=""  />  &nbsp; {include file="dropdown_unit.tpl" var=$units  field="name" name="strength_unit"}</span></td>
      </tr>
  <tr>
    <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Category</span></div></td>
    <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
   <select name="selPatcat" id="selPatcat">
        {foreach from=$category item=rs_category}
        <option value="{$rs_category.id}" {if $cat_id.mcmid eq $rs_category.id}selected{/if}>{if $rs_category.category_type eq "P"}Packaging->{/if}{if $rs_category.category_type eq "R"}Raw material->{/if}{$rs_category.category_name}</option>
        {/foreach}
        </select>
	  <!--{include file="dropdown.tpl" var=$category  field="category_name" name="selPatcat"}-->
    </span></td>
  </tr>
  
  <tr>
        <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Material Unit Type</span></div></td>
       
        <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
        <select name="material_unit">
        {foreach from=$units_types item=unit_type}
        	<option value="{$unit_type.unitType}">{$unit_type.unitType}</option>
        {/foreach} 
        </select>
         </span></td>
      </tr>
  
  <!--
  <tr>
        <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Is package material?</span></div></td>
        
        <td colspan="2"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px"><input type="radio" name="mat_type" value="Y" >Yes&nbsp;<input type="radio" name="mat_type" value="N" checked>No</span></td>
      </tr>-->
  <input type="hidden" name="ctfa" id="ctfa" value="" AUTOCOMPLETE=OFF />
   <!-- <tr>
    <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">CTFA Name</span></div></td>
    <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
  <input type="text"  class="txtboxs"name="ctfa" id="ctfa" value="" AUTOCOMPLETE=OFF />
    </span></td>
  </tr>-->
 <!-- <tr>
    <td><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">W&L Item Name</span></div></td>
    <td><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">
  {include file="dropdown.tpl" var=$item  field="item" name="item_name"}
    </span></td>
  </tr>-->
  
  <tr>
			<td valign="middle"><div align="right"><span style="PADDING-RIGHT: 3px; PADDING-LEFT: 3px">Reference Name</span></div></td>
		
			<td align="left">
				<table width="60%" id="tab_ref" bgcolor="#CCCCCC">
					<tr><td></td><td></td><td></td><td></td></tr>
					<tr onclick="checkRow(this.rowIndex);">
						<td align="left"><input type="text"  class="txtboxs"id="text_box1" name="text_box1" value=""></td>
						 <td align="left">{include file="dropdown.tpl" var=$mat_ref field="name" name="mat_ref1"}</td>
						 
						 <td><img src="{$smarty.config.image_path}/plus.gif" border="0" style="cursor:pointer;" id="insert1" onClick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second1" onclick="deleteRow_onclick_image(1,2)" style="cursor:pointer;" title="Delete This Row" /></td>
						
					</tr>
				</table>
			</td>
  </tr>
    
</table>


{include file="general/general_notes.tpl"}


		 
<table width="100%"  align="center">
		<tr>
				<td align="center"><input type="button" name="btnEdit" value="  SAVE  " onClick="javascript: submit_form();" class="buttons" />&nbsp;<input type="button" name="btnBack" value="  BACK  " onclick="javascript: location.href='material.php?page_action=material&color=A4'"  class="buttons" /></td>
		</tr>
</table>
</form>
</div>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}


