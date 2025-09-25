{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{literal}

<script language="javascript">
function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
	if(str!=2)
	{
		document.getElementById(str).style.display="block";
	}
	if(str==2){
		location.href="box_label.php";
	}
}

function search_result()
{
    document.frmIngredient.mode.value="search";
	document.frmIngredient.submit();
}
function restart_all()
{
  document.getElementById("Ingredient").value="";
   document.getElementById("material").value="";
}
</script>
{/literal}
{capture name=vendor}
<form name="frmIngredient" action="" method="post">
<input type="hidden" name="mode" value="" />
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td valign="top" align="left"><table border="0" align="left" cellpadding="0" cellspacing="0">
            <tr>
              <td><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit2" value="List all" onClick="javascript: location.href='material_ingredient.php'"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit3" value="Add" onClick="javascript: location.href='material_ingredient_detail.php'"></td>
              </tr>
          </table></td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td valign="top">
		
		
		
		<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td style="padding-left:0px;padding-right:5px;">
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  
</table>
</td></tr></table>

<table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
  <tr>
    <td style="padding-left:0px;padding-right:5px;" align="center">
	<div id="search" style="display:none;"><fieldset><legend>Search By</legend>
          <table width="100%" border="0" cellspacing="2" cellpadding="2">
            <tr>
              <td colspan="9" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
            </tr>
			<tr>
			   <td class="txtBlackbold_normal">Ingredient</td>
			   <td ><div id="Ingredient_div" ><textarea name="Ingredient" cols="20" rows="1" class="txtbox" id="Ingredient" onkeyup="common_search_function(this.value,'ingredient_item','ingredient_master','item',this.value,'Ingredient','Ingredient_div');" ></textarea><input type="hidden"  id='Ingredient_idval'  name='Ingredient_idval' />
				</div>
				<div id="ingredient_item" style="display:none;" ></div></td>
				 <td   class="txtBlackbold_normal">Material</td><td><div id=txtArea2 ><textarea name="material" cols="20" rows="1" class="txtbox" id="material" onkeyup="common_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2');" ></textarea><input type="hidden"  id='material_idval'  name='material_idval' />
					</div>
					<div id="search_material" style="display:none;" ></div></td>
			</tr>
            
			<tr>
              <td class="txtBlackbold_normal" colspan="9" align="center"><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
              
                
                
            </tr>
          </table>
    </fieldset>
    </div>
	</td>
    </tr>
     <tr>
	     <td align="right" bgcolor="#99ccff">
		       {$paging}
		 </td>
	 </tr>   
		
</table>
				
		 <div id="ffh" align="center" ><fieldset><legend>{$title}</legend>
		     <table width="100%" border="1" cellpadding="o" cellspacing="0">
               <tr>
			    	<td  align="center"><strong>Material Name </strong></td>
					<td  align="center"><strong>Ingredient Name </strong></td>
                 	<td align="center"><strong> Strength </strong></td>
					<td  align="center"><strong>State</strong></td>
					<td  align="center"><strong>Action</strong></td>
               </tr>
			   
			   {assign var="material_name" value=""}
			   {foreach from=$material_ingredients item=k}
			   	<tr>
					{if $material_name ne $k.material_name}
					<td align="center" rowspan="{$k.material_count}" valign="middle" >
							{$k.material_name}{$k.material_count}
					</td>
							{assign var="material_name" value=$k.material_name}
					{/if}
					 <td align="center">{$k.item}</td>
					 <td align="center">{$k.strength}</td>
					 <td align="center">{$k.state}</td>
					 <td align="center"><a href="material_ingredient_detail.php?id={$k.id}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}">Edit</a></td>
				</tr>
			   {foreachelse}
			       <tr>
				   		<td colspan="3">No items were found in the search</td>
					</tr>
               {/foreach}

             </table>
		 </fieldset> 
		 </div></td>
  </tr>
  <tr>
	     <td align="right" bgcolor="#99ccff">
		       {$paging}
		 </td>
	 </tr>   
</table>
		
	

		
		</td>
      </tr>
      <tr>
        <td valign="top">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.vendor  title=$title}
