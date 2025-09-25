<?php /* Smarty version 2.6.18, created on 2016-12-14 13:15:58
         compiled from js/complaint_all_js.tpl */ ?>
<script language="javaScript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/jquery.min.js" type="text/javascript"></script>
<?php echo '
<script language="javaScript" type="text/javascript">
$("#search").click(function () {
   	$("#searchId").toggle(1000);
    });
$("#closeId").click(function () {
   	$("#searchId").hide(1000);
    });
$("#complaint_new").click(function () {
   	window.location.href=\'complaint_new.php\';
    });
$("#view_all").click(function () {
   	window.location.href=\'complaint_all.php?mode=all\';
    });
$("#statusid").change(function (){
	if($("#statusid").val() == \'\'){
		window.location.href=\'complaint_all.php?mode=all\';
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
'; ?>
