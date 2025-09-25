{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{include file="js/lightbox.tpl"}


{capture name=bom}

{literal}
<script language="javascript">
function submit_form()
{
	document.getElementById("mode").value="new";
    document.frmBOM.submit();
	
}

</script>

{/literal}



<form name="frmBOM" action="#" method="post" enctype="multipart/form-data"> 

<input type="hidden" name="mode" id="mode" value="" />
<table width="100%" border="0" cellpadding="0" cellspacing="0">
<tr>
   <td style="padding-bottom:10px;">
       <input type="button" name="add" value="New Package Type" onclick="javascript: document.getElementById('pack_div').style.display='inline';" />
   </td>
</tr></table>
<div style="display:none;" id="pack_div">
	<table width="100%" >
			  <tr>
			     <td  align="center"> <u>Item Package Name</u></td>
				 
			  </tr>
			
			 <tr>
			 	<td align="center">
					<input type="text" name="txtPack" id="txtPack" value="">
				</td>
			 </tr>
			<tr>
			 	<td align="center">
					<input type="button" name="btnPack" value="Save" onClick="javascript: submit_form();">
				</td>
			 </tr>
			
		  
 
</table>

</div>
<table width="100%" >
			  <tr>
			     <td  align="center"> <u>Item Package Name</u></td>
				 
			  </tr>
			{foreach from=$arr item=arr1}
			 <tr>
			 	<td align="center">
					{$arr1.name}
				</td>
			 </tr>
			{/foreach} 
		  
 
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.bom  title=$title}