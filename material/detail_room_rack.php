<?php
        
		
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		$mt=new material();
		//print_r($_POST);
		if($_POST['mode']=="new_add")
		{
			if($_POST['selCategory']=="room")
			{
				$table="$mt->LOCATION_ROOM";
				$fieldname="number";
			}elseif($_POST['selCategory']=="racks")
			{
				$table="$mt->RACK";
				$fieldname="rack_no";
			}elseif($_POST['selCategory']=="shelf")
			{
				$table="$mt->SHELF";
				$fieldname="shelf_no";
			}elseif($_POST['selCategory']=="slot")
			{
				$table="$mt->SLOT";
				$fieldname="slot_no";
			}
			$mt->insert_room_data($table,$fieldname);
		}elseif($_REQUEST['id']!="" && $_REQUEST['table_name']!="" && $_POST['mode']!="edit")
		{
			$single_result_set=$mt->select_single_rs($_REQUEST['table_name'],$field_name="*"," where id=".$_REQUEST['id']);
			$multi_result_set=$mt->select_result_set($_REQUEST['table_name']);
			main($single_result_set,$_REQUEST['category'],$_REQUEST['fieldname'],$multi_result_set);
		}elseif($_POST['mode']=="edit")
		{
			if($_POST['selCategory']=="room")
			{
				$table="$mt->LOCATION_ROOM";
				$fieldname="number";
			}elseif($_POST['selCategory']=="racks")
			{
				$table="$mt->RACK";
				$fieldname="rack_no";
			}elseif($_POST['selCategory']=="shelf")
			{
				$table="$mt->SHELF";
				$fieldname="shelf_no";
			}elseif($_POST['selCategory']=="slot")
			{
				$table="$mt->SLOT";
				$fieldname="slot_no";
			}
			$values=$_POST['selCategory'];
			$mt->mod_Rec($table,$fieldname);
		}else{
			main(1,2,3,4);
		}
		
		function main($result_set,$category,$fieldname,$multi_result_set)
		{	
			global $smarty;
			global  $mt;
			
			if($result_set!=1){
				$smarty->assign("result_set",$result_set);
				$smarty->assign("category",$category);
				$smarty->assign("fieldname",$fieldname);
				$smarty->assign("multiResult",$multi_result_set);
			
			}
			
			
			$smarty->assign("title","Location Room");
			$smarty->assign("main","Detail Room");
			$smarty->display("home.tpl");
		}
	echo  ob_get_clean();
?>

