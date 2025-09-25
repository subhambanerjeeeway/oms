<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		main();
		
		function main()
		{
			global $smarty;
		    $smarty->display("pop_up/batch_pop.tpl");
		}
		
	  echo  ob_get_clean();
?>
