<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material_receive.php";
		
		//$po=new material_receive();
		
		 main();
		 
		function main()
		{
			/*global $po;*/
			global $smarty;
			/*$smarty->assign("error",$GLOBALS['err_msg']);
			$smarty->assign("results",$po-> select_result_set("purchase_order","","where po_status_id='2'"));*/
			$smarty->assign("title","Material Receive");
			$smarty->assign("main","materialrecive");
			$smarty->display("home.tpl");
		}
	
  		echo ob_get_clean();
?>
