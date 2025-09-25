{literal}
<script languagee="javascript">
function go_to(mat_code,action_val)
{
if(action_val=="all")
	location.href='qc_status.php?code='+mat_code+'&create=1';
if(action_val=="CN")
{
	 var qcid =document.getElementById("qcId").value;
	conf=confirm("Are you sure to Cancel Old QC and start new?");
	if(conf==true)
		location.href='qc.php?code='+mat_code+'&qc_id='+qcid+'&create=2';
}
if(action_val=="KN")
{
	conf=confirm("Are you sure to Keep Old QC and start new?");
	if(conf==true)
		location.href='qc.php?code='+mat_code+'&create=1';

}
/*if(action_val=="all")
	location.href='qc_status.php?code='+mat_code+'&create=1';*/



}
</script>
{/literal}
{capture name=content}
<form name="QC_check" action="#" method="post"  enctype="multipart/form-data" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="qcId" id="qcId" value="{$Qc_id}" />
{assign var="qc_ids" value=""}
{foreach from=$qc_details item=qc1}
 {assign var="qc_ids" value=$qc_ids|cat:" #"|cat:$qc1.id}
{/foreach}
<input type="hidden" name="last_id" value="{$last_id}" />
	<table width="100%">
		<tr><td align="center">QC {$qc_ids} exists for material code {$material_code}.<br>Would you like to ...</td></tr>
                <tr><td align="center"><table>
		<tr><td><input type="radio" name="radioCanceel_old_new" value="all" onclick="javascript: go_to('{$material_code}','all');"></td><td>Go to existing QC.</td></tr>
		<tr><td><input type="radio" name="radioCanceel_old_new" value="CN" onclick="javascript: go_to('{$material_code}','CN');"></td><td>Cancel Old QC and start new.</td></tr>
		<!--tr><td><input type="radio" name="radioCanceel_old_new" value="KN" onclick="javascript: go_to('{$material_code}','KN');"></td><td>Keep Old QC and start new.</td></tr-->
		<tr><td><input type="radio" name="radioCanceel_old_new" value="back" onclick="javascript: history.go(-1);"></td><td>Go Back</td></tr>
		</table>
		</td></tr>

	</table>
</form>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.content  title=$title}
