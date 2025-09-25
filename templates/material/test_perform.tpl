<link href="../css/main.css" rel="stylesheet" type="text/css" />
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
{capture name=test_perform}
<form name="frmtesttype" action="test_perform.php" method="post">
<input type="hidden" name="mode" value="" />
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td valign="top" align="left"><table border="0" align="left" cellpadding="0" cellspacing="0">
            <tr>
              <td><input type="button" name="Submit" value="Search" onClick="javascript: show_div('search')"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit2" value="List all" onClick="javascript: location.href='test_perform.php?mode=all&qc_status=test&page_action=admin&color=T1&sub_color=T11'"></td>
              <td style="padding-left:20px;"><input type="button" name="Submit3" value="Add" onClick="javascript: location.href='test_perform_details.php?qc_status=test&page_action=admin&color=T1&sub_color=T11'"></td>
              </tr>
          </table></td>
      </tr>
      
      <tr>
        <td valign="top">
		
		
		
		

<table border="0" cellspacing="0" cellpadding="0" width="100%" align="center">
  <tr>
    <td style="padding-left:0px;padding-right:5px;" align="center">
	<div id="search" style="display:none;"><fieldset><legend>Search By</legend>
          <table width="100%" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td colspan="9" class="home_links" align="right"><a href="#" onclick="hide_div('search');" style="text-decoration:none;">X Close</a></td>
		</tr>
		<tr>
			<td class="txtBlackbold_normal" colspan="9" align="center"><input type="button" name="btnSearch" value="  SEARCH  " onclick="javascript: search_result();" >&nbsp;<input type="button" name="btnclear" value="  CLEAR  " onClick="javascript: restart_all();" /></td>
		</tr>
		<tr>
			<td class="txtBlackbold_normal">Test Name</td>
			<td class="txtBlackbold_normal">Test Type</td>
		</tr>
		<tr>
			<td ><div id="testtype_div" ><textarea name="name" cols="20" rows="1" class="txtbox" id="name" onkeyup="common_search_function(this.value,'test_type_name','test_master','test_name',this.value,'name','testtype_div');" ></textarea><input type="hidden"  id='testtype_idval'  name='testtype_idval' />
			</div>
			<div id="test_type_name" style="display:none;" ></div></td>
				<td ><div id="test_div" ><textarea name="test_name" cols="20" rows="1" class="txtbox" id="test_name" onkeyup="common_search_function(this.value,'test_type','test_type_master','name',this.value,'test_name','test_div');" ></textarea><input type="hidden"  id='testtype_idval'  name='testtype_idval' />
			</div>
			<div id="test_type" style="display:none;" ></div></td>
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
		     <table width="100%" border="0" cellpadding="2" cellspacing="2">
               
               <tr>
			   	<td class="textarea_number_delimited" align="left"><strong> Test name </strong></td>
                 <td class="textarea_number_delimited" align="center"><strong>Test type</strong></td>
                 
               </tr>
			   {foreach from=$test_types item=k}
				   <tr>
					 	<td align="left"><a href="test_perform_details.php?id={$k.tmid}&row_per_page={$row_per_page}&page={$page}&mode={$smarty.request.mode}&qc_status=test&page_action=admin&color=T1&sub_color=T11">{$k.test_name}</a></td>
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
	     <td align="right" bgcolor="#99ccff">
		       {$paging}
		 </td>
	 </tr>   
</table>
		
	

		
		</td>
      </tr>
      
    </table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.test_perform  title=$title}
