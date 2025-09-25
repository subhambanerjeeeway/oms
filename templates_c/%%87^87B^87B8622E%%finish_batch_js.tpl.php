<?php /* Smarty version 2.6.18, created on 2016-06-06 15:08:59
         compiled from js/finish_batch_js.tpl */ ?>
<?php echo '
<script language="javascript">
function calculateTotal(id)
{
	var good=parseFloat($("#good"+id).val());
	var bad=parseFloat($("#bad"+id).val());
	
	if(isNaN(bad)==true)
	{
		alert("Please enter the numeric value");
		$("#bad"+id).val(\'\');
		$("#bad"+id).focus();
		return false;
	}
	else
	{
		var remain=parseFloat(good+bad);
		$("#total"+id).val(remain);
		$("#totalId"+id).html(remain);
	}
}
function saveandsubmit()
{
     $("#mode").val(\'saveandsubmit\');
}
function acceptreject()
{
     $("#mode").val(\'acceptreject\');	
}
</script>
'; ?>