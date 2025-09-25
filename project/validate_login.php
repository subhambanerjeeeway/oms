<?
	require_once ("../includes/libs.inc.php");
	$smarty->assign("hello_world",$_REQUEST['txtName']);
	$smarty->display ("login_form.tpl");
	//$smarty->display("index.tpl");
?>
