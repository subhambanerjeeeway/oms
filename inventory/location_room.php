<?php
       session_start();
	    include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		
		include "../includes/class/common_class_function.php";
		include "../includes/class/inventory.php";
		
		$inv=new inventory();
	    if($_POST['mode']=="edit")
		{
		  $sql="UPDATE ".$inv->MATERIAL_RECEIVE." SET `room_id` = '".$_POST['location_room']."',`rack_id` = '".$_POST['racks']."',`shelf_id` = '".$_POST['shelf']."',`slot_id` = '".$_POST['slot']."' WHERE material_code ='".$_REQUEST['mat_id']."' ";
		   $inv->query($sql);
		   header("location: location_room.php?mat_id=".$_REQUEST['mat_id']."&popup=1");
		}else{
			main();
		}
		function main()
		{
			global $smarty;
			global $inv;	
			$material_code=$_REQUEST['mat_id'];
			$smarty->assign("mat_id",$material_code);
		    $smarty->assign("query_string",$_SERVER['QUERY_STRING']);
		    $sql=$inv->select_single_rs($inv->MATERIAL_RECEIVE,"id,room_id,rack_id,shelf_id,slot_id,slot_column"," where material_code='".$material_code."'");
		  
		
			
			$smarty->assign("all_id",$sql);
			$smarty->assign("location_room",$inv->select_result_set("$inv->LOCATION_ROOM"));
			$smarty->assign("racks",$inv->select_result_set("$inv->RACK"));
			$smarty->assign("shelf",$inv->select_result_set("$inv->SHELF"));
			$smarty->assign("slot",$inv->select_result_set("$inv->SLOT"));
			
			$smarty->assign("title","Inventory Location Room");
			$smarty->assign("main","inv_location_room");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
		
?>
