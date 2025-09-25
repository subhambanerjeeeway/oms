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
    document.frmtesttype.mode.value="search";
	document.frmtesttype.submit();
}
function restart_all()
{
  document.getElementById("name").value="";
}
</script>
{/literal}
{capture name=material_test}
<form name="frmtesttype" action="" method="post">
<input type="hidden" name="mode" value="" />
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td valign="top" align="left"><table border="0" align="left" cellpadding="0" cellspacing="0">
            <tr>
              <td><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit2" value="List all" onClick="javascript: location.href='material_test.php'"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit3" value="Add" onClick="javascript: location.href='material_test_details.php'"></td>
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
			   <td class="txtBlackbold_normal">Test Name</td>
			   <td ><div id="testtype_div" ><textarea name="name" cols="20" rows="1" class="txtbox" id="name" onkeyup="common_search_function(this.value,'test_type_name','test_master','test_name',this.value,'name','testtype_div');" ></textarea><input type="hidden"  id='name_idval'  name='name_idval' />
				</div>
				<div id="test_type_name" style="display:none;" ></div></td>
			</tr>
			
			<tr>
			   <td class="txtBlackbold_normal">Material Name</td>
			   <td ><div id="material_div" ><textarea name="material_name" cols="20" rows="1" class="txtbox" id="material_name" onkeyup="common_search_function(this.value,'material_name_div','material_master','material_name',this.value,'material_name','material_div');" ></textarea>
			   <input type="hidden"  id='material_name_idval'  name='material_name_idval' />
				</div>
				<div id="material_name_div" style="display:none;" ></div></td>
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
	     <td align="right">
		       {$paging}
		 </td>
	 </tr>   
		
</table>
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
        
          <tr>
            <td><div id="shipping" ><table width="100%" border="0" cellpadding="2" cellspacing="2">
                <tr>
            
              </tr>
            </table>
            </div></td>
          </tr>
        </table>
		<div id="coa" > <table width="100%" border="0" cellpadding="2" cellspacing="2">
            <tr>
              
            </tr>
          </table>
		  
		  
		  </div>
		 <div id="ffh" align="center" ><fieldset><legend>{$title}</legend>
		     <table width="100%" border="0" cellpadding="2" cellspacing="2">
               
               <tr>
						<td class="TableEditor_NavMenu" align="center"><strong> Material name </strong></td>
						<td class="TableEditor_NavMenu" align="center"><strong> Test name </strong></td>
						<td class="TableEditor_NavMenu" align="center"><strong>Test type</strong></td>
                 
               </tr>
			   {foreach from=$test_types item=k}
				<tr>
						<td align="center"><a href="material_test_details.php?id={$k.tmatid}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}">{$k.material_name}</a></td>
						<td align="center">{$k.test_name}</td>
						<td align="center"><!--<a href="test_type_detail.php?id={$k.ttmid}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}">-->{$k.name}</td>
			   </tr>
			   {foreachelse}
			       <tr>
				   		<td colspan="3">No Types were found in the search</td>
					</tr>
               {/foreach}

             </table>
		 </fieldset> 
		 </div></td>
  </tr>
  <tr>
	     <td align="right">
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
{include file="dialog.tpl" content=$smarty.capture.material_test  title=$title}
