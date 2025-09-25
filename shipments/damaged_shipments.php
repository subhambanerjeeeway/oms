<?php
       session_start();
	    include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/shipments.php";
		
		$sp=new shipment();
		
		if($_POST['mode']=="next_page")
		{
		    $_SESSION['po_number']=$_POST['po_number'];
			$_SESSION['material_id']=$_POST['material_id'];
			$_SESSION['delivery_id']=$_POST['delivery_id'];
			header("location: ../material_receive/material_receive.php");
		}else{
			main();
		}
		function main()
		{
			global $smarty;
			global $sp;
		    //$smarty->assign("pos",$sp->ship_po_array);
			//$smarty->assign("shipments",$sp->ship_array);
			//$shipments_new=array;
			
			$shipments_new=array();
			foreach($sp->ship_array as $value)
			{
			   $shipments_new[$value['ponumber']][]=$value;
			}
			//print_r($shipments_new);
			$smarty->assign("shipments",$shipments_new);
			$smarty->assign("title","Damaged Shipments");
			
			$smarty->assign("main","dShip");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
		
?>
