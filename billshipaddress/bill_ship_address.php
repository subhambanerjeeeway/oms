<?php
        error_reporting(2039);
        
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/bill_ship_address.php";
		
		$bs=new bill_ship_address();
		
		if(isset($_REQUEST['po_id']))
		{
						
		}
		else
		{
			main();
		}
		
		function main()
		{
			global $smarty;
			global $bs;
			
			$smarty->assign("all_detail",$bs->select_result_set("ware_house_address"));
			
		    $smarty->assign("title","Billing And Shipping Addresses");
			$smarty->assign("main","billship");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
		
?>
