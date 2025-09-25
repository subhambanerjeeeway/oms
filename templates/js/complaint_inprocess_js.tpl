<script language="javaScript" src="{$smarty.config.menu_js}/jquery.min.js" type="text/javascript"></script>
{literal}
<script language="javaScript" type="text/javascript">
$("#search").click(function () {
   	$("#searchId").toggle(1000);
    });
$("#closeId").click(function () {
   	$("#searchId").hide(1000);
    });
$("#view_all").click(function () {
   	window.location.href='complaint_inprocess.php?mode=all';
    });
$("#statusid").change(function (){
	$("#frmAllComplaint").submit();
});
$("#search_submit").click(function (){
	$("#frmAllComplaint").submit();
})
</script>
{/literal}
