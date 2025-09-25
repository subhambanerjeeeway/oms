{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
<script language="javascript">	
		function submitForm()
		    {ldelim}
			     document.frmPricing.mode.value="uploadpdf";
				 document.frmPricing.submit();
			{rdelim}
		function active_pdf(str)
		    {ldelim}
			  if(document.getElementById("radActive"+str).checked==true)
			   {ldelim}
			     // alert(str);
				 document.frmPricing.active_id.value=str;
				 document.frmPricing.mode.value="activePdf";
				 document.frmPricing.submit();
			   {rdelim}
			{rdelim}
		
		
</script>

{capture name=material_back_label}
<form name="frmPricing" action="" method="post" enctype="multipart/form-data" >				
<input type="hidden"  name="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="{$smarty.request.mat_id}" />
<input type="hidden" name="mat_v_id" value="{$mat_v_id}">
<input type="hidden" name="active_id" value="" />
   <table>
   <tr>
					<td colspan="3" class="home_links">
					   Vendor Material Back Label Information of vendor "{$vendor_name}" and material "{$material_name}"					</td>
  </tr>
   <tr>

 <tr>
 <td>
<table align="left">
<tr>
<td>Upload PDF</td><td align="center" style="padding-top:10px"><input name="pdf" type="file"><br />Upload Only PDF File
</tr>
<tr>
<td>Description</td><td align="left" style="padding-top:10px"><input type="text" name="description" id="description" value=""  />
</tr>
<tr>
<td>Revision Number</td><td align="left" style="padding-top:10px"><input type="text" name="Rno" id="Rno" value="" />
</tr>

</table>
</td></tr><tr><td>
<table >
<tr>
  <td align="center" class="head">Activated</td>
  <td  align="center" class="head">Uploaded PDF's</td>
  <td  align="center" class="head">Uploaded On</td>
  <td  align="center" class="head">Description</td>
  <td  align="center" class="head">Revision Number</td>
  <td  align="center" class="head">Uploaded By</td>
</tr>
{assign var="i" value=0}
{foreach from=$all_id_label item=result_label name="pricing"}
<!--{$smarty.foreach.pricing.index}-->

<tr>
  <td><input type="radio" name="radActive" id="radActive{$result_label.id}" {if $result_label.status eq 1} checked="checked" {/if}value="{$result_label.id}" onclick="active_pdf(this.value)" /></td>
  <td align="center">{if $result_label.pdf_path ne ""}<a href="../uploads/files/back_label/{$result_label.pdf_path}" >download</a>{/if}</td>
  <td align="center">{include file="date.tpl" date=$result_label.date}</td>
  <td align="center">{$result_label.descr}</td>
  <td align="center">{$result_label.revision_no}</td>
  <td align="center">{$result_label.modified_by}</td>
  
   </tr>
{/foreach}
</table>
</td></tr>

<tr>
<td colspan="3" align="center" style="padding-top:10px"><input name="btnPriceedit" type="button" value="Save" onClick="submitForm();">&nbsp; <input type="button" name="btnBack" value="Back" onClick="javascript:document.location.href='{$current_page}&mat_id={$smarty.request.mat_id}&mode={$mode}&row_per_page={$smarty.request.row_per_page}&page={$smarty.request.page}';">
</tr>
</table>

</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.material_back_label  title=$title}