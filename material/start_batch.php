<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../event_calendar.php";
		main();
		
		function main()
		{
			global $smarty;
			$smarty->assign("title","Batch Processing");
			$smarty->assign("main","startbatch");
			$smarty->display("home.tpl");
		}
		
	  echo  ob_get_clean();
?>