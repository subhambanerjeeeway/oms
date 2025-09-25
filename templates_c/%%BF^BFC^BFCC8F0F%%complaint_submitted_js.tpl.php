<?php /* Smarty version 2.6.18, created on 2016-06-14 13:09:41
         compiled from js/complaint_submitted_js.tpl */ ?>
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
$("#view_all").click(function () {
   	window.location.href=\'complaint_submitted.php?mode=all\';
    });
$("#statusid").change(function (){
	$("#frmAllComplaint").submit();
});
$("#search_submit").click(function (){
	$("#frmAllComplaint").submit();
})
</script>
'; ?>
