<?php
        
		
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		$mt=new material();
		if($_REQUEST['mode']=="add")
		{
			//print_r($_POST);
			$mt->insert_room_link("$mt->ROOM_RACK_SHELF_SLOT");
		}elseif($_REQUEST['id']!="" && $_REQUEST['mode']!="edit"){
			$material	=$mt->select_single_rs("$mt->ROOM_RACK_SHELF_SLOT as rrss left join $mt->LOCATION_ROOM as lm on rrss.room_id=lm.id left join $mt->RACK as rack on rrss.rack_id=rack.id left join $mt->SHELF as shelf on rrss.shelf_id=shelf.id left join $mt->SLOT as slot on rrss.slot_id=slot.id ","lm.id as roomid,lm.number as rnumber,rack.id as rkid,rack.rack_no,shelf.id as sid,shelf.shelf_no,slot.id as slid,slot.slot_no"," where rrss.id=".$_REQUEST['id'],"order by lm.number asc");
			main($material);
		}elseif($_REQUEST['mode']=="edit"){
			$material	=$mt->edit_room_link();
			//main($material);
		}else{
			main(1);
		}
		function main($action_val)
		{	
			global $smarty;
			global  $mt;
			
				$smarty->assign("location_room",$mt->select_result_set("$mt->LOCATION_ROOM"));
				$smarty->assign("racks",$mt->select_result_set("$mt->RACK"));
				$smarty->assign("shelf",$mt->select_result_set("$mt->SHELF"));
				$smarty->assign("slot",$mt->select_result_set("$mt->SLOT"));
			if($action_val!=1){
				$smarty->assign("total_info",$action_val);
			}
			$smarty->assign("title","Location Room Link");
			$smarty->assign("main","linkroom");
			$smarty->display("home.tpl");
		}
	echo  ob_get_clean();
?>
