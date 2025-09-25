<script language="javaScript" src="{$smarty.config.menu_js}/jquery.min.js" type="text/javascript"></script>
{literal}
<script language="javaScript" type="text/javascript">
$("#search").click(function () {
   	$("#searchId").toggle(1000);
    });
$("#closeId").click(function () {
   	$("#searchId").hide(1000);
    });
$("#complaint_new").click(function () {
   	window.location.href='complaint_new.php';
    });
$("#view_all").click(function () {
   	window.location.href='complaint_all.php?mode=all';
    });
$("#statusid").change(function (){
	if($("#statusid").val() == ''){
		window.location.href='complaint_all.php?mode=all';
	}
	else{
		$("#status_id").val($("#statusid").val());
		$("#frmAllComplaint").submit();
	}
});
$("#status_id").change(function (){
	$("#statusid").val($("#status_id").val());							
});
$("#search_submit").click(function (){
	$("#frmAllComplaint").submit();
})
</script>
{/literal}
