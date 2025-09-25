<?php	include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/batch_production.php";
		include "../includes/class/general_test.php";

		$gn=new general_notes();
		$gn->general_notes(basename($_SERVER['PHP_SELF']));
		
		$batch=new batch_production();
		if($_POST['mode']=="add_new")
		{
			$batch->production_question();
		}else{
		
				main();
			
		}
		function main()
		{
			global $smarty;
			global $batch;
			$smarty->assign("batch_code",$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO"));
			$smarty->assign("questions",$batch->select_result_set("$batch->PRE_PRODUCTION_TEST"));
			$smarty->assign("title","Pree Production Check");
			$smarty->assign("main","ppchk");
			$smarty->display("home.tpl");
		}
		
	  echo  ob_get_clean();
?>