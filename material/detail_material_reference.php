<?php
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		include "../includes/class/general_test.php";
	
		$gn=new general_notes(basename($_SERVER['PHP_SELF']));
		/*if($_REQUEST['mat_id']=="")
		{
		   header("location: material_reference.php?page_action=material&color=A10");
		}*/
		
		$mt=new material();
		if($_POST['mode']=="add")
		{
			$last_id=$mt->savematerial_reference("add");
			$gn->add_notes($last_id);
			header("location: detail_material_reference.php?page_action=admin&color=T1&sub_color=T11&mat_id=".$last_id);
		}elseif($_POST['mode']=="update")
		{
			$mt->savematerial_reference("update");
			$gn->add_notes($_REQUEST['mat_id']);
			header("location: detail_material_reference.php?page_action=admin&color=T1&sub_color=T11&mat_id=".$_REQUEST['mat_id']);
		}elseif($_POST['mode']=="delete")
		{
		    $gn->delete_record(basename($_SERVER['PHP_SELF']),$_REQUEST['mat_id']);
			$mt->savematerial_reference("delete");
			header("location: material_reference.php?page_action=admin&color=T1&sub_color=T11");
		}elseif(!empty($_REQUEST['mat_id']) && $_POST['generalNote']!="")
				{
					$gn->add_notes($_REQUEST['mat_id']);
					header("location:  detail_material_reference.php?page_action=admin&color=T1&sub_color=T11&mat_id=".$_REQUEST['mat_id']);
				
		}else{
			
			main();
		}
		
		function main()
		{	
			global $smarty;
			global  $mt;
			global  $gn;
			$mat_id=$_REQUEST['mat_id'];
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			$current_page=basename($_SERVER['PHP_SELF']);
			//print_r($gn->fetch_all($current_page,$mat_td));
			$smarty->assign("general_notes",$gn->fetch_all($current_page,$mat_td));
			$smarty->assign('mat_ref',$mt->select_single_rs("$mt->REFERANCE_MASTER","*","where id='".$mat_id."'"));
			
			if(!empty($mat_id))
				$smarty->assign("active_note","1");
			
			$smarty->assign("title","Material Reference Details");
			$smarty->assign("main","material_ref");
			$smarty->display("home.tpl");
			
		}
		echo  ob_get_clean();
?>
