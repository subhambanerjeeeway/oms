<?php
        include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/batch_production.php";
	include "../includes/class/general_test.php";
	
	main();
	function main()
	{
		global $smarty;

		$smarty->assign("title","Batch Finish Message");
		$smarty->assign("main","end_batch");
		$smarty->display("home.tpl");
	}
	echo  ob_get_clean();
?>
