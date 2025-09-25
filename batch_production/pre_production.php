<?php	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/batch_production.php";
	include "../includes/class/general_test.php";

	$gn=new general_notes();
	$gn->general_notes(basename($_SERVER['PHP_SELF']));
	

	$batch=new batch_production();

	$sql_batch_status = $batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbb","batch_status_id"," WHERE id=".$_REQUEST["batch_id"]);
	$smarty->assign("batch_status_completed",$sql_batch_status["batch_status_id"]);

	if($_REQUEST['mode']=="saveandsubmit")
	{
	    $batch_id=$_REQUEST["batch_id"];
	    $gn->add_notes($batch_id);
	    $gn->add_node_status($batch_id,"has saved and submitted");

	    $field_name=array("batch_status_id");
	    $value=array("3");
	    $where=" where id='".$_REQUEST['batch_id']."'";
	    $batch->modRec("$batch->PLAN_BATCH_BASIC_INFO",$field_name,$value,$where);
	    header("location: induction_page.php?batch_id=$batch_id&page_action=batch");
die();
	}

	if($_REQUEST['mode']=="edit")
	{
		$batch->edit_finish_test();
		header("location: pre_production.php?page_action=batch&color=D2&batch_id=".$_REQUEST['batch_id']);
	}
	else
	{
		main();
	}
	
	function main()
	{
		global $smarty;
		global $batch;
		global $gn;


		$batch_id=$_REQUEST['batch_id'];

		/**********************Get General Note Info******************/
		$current_page=basename($_SERVER['PHP_SELF']);
		$smarty->assign("general_notes",$gn->fetch_all($current_page,$batch_id));
		/**********************Get General Note Info******************/

		$sig_id=$batch->select_num_rows("$batch->FINAL_PRODUCTION_TEST"," ","where batch_id='".$_REQUEST['batch_id']."'");

		if($sig_id > 0 && $_REQUEST['mode_sel']!="edit")
		{
			header("location: pre_production.php?page_action=batch&color=D2&batch_id=".$batch_id."&mode_sel=edit");
		}
		
		$batch_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.item,im.item_number,im.item_size","where pbbi.id='".$batch_id."' and im.id=pbbi.item_id");

		$batch_info['item_qty']=$batch->numberFormatIfDecimal($batch_info['item_qty'],5);
		$batch_info['bonus_qty']=$batch->numberFormatIfDecimal($batch_info['bonus_qty'],5);
		$batch_info['wastage_tolerance']=$batch->numberFormatIfDecimal($batch_info['wastage_tolerance'],5);
		
		$test_detail=$batch->select_result_set("$batch->PRE_PRODUCTION_TEST ppt","order by ppt.id","where ppt.item_id='".$batch_info['imid']."'","ppt.id AS pptid,ppt.item_id,ppt.question,ppt.type,ppt.parent_id,ppt.s_value");
		
		

		for($i=0;$i<count($test_detail);$i++)
		{
			$test_detail_sign=$batch->select_result_set("$batch->PRODUCTION_TEST_SIGNATURE pts","order by pts.id","WHERE pts.batch_id='".$batch_id."' AND pts.test_id='".$test_detail[$i]['pptid']."'","pts.id,pts.done_by,pts.done_date,pts.checked_by,pts.checked_date,pts.a_value");

			if($test_detail_sign)
			{
				$test_detail[$i]['id']=$test_detail_sign[0]['id'];
				$test_detail[$i]['done_by']=$test_detail_sign[0]['done_by'];
				$test_detail[$i]['done_date']=$test_detail_sign[0]['done_date'];
				$test_detail[$i]['checked_by']=$test_detail_sign[0]['checked_by'];
				$test_detail[$i]['checked_date']=$test_detail_sign[0]['checked_date'];
				$test_detail[$i]['a_value']=$test_detail_sign[0]['a_value'];
			}
		}

		$all_user_list=$batch->userInfo(); //getting all user info
		$smarty->assign("all_user_list",$all_user_list);
		$smarty->assign("third_party_login_done_by",isset($_SESSION['third_party_login_done_by'])?$_SESSION['third_party_login_done_by']:'');
		$smarty->assign("third_party_login_checked_by",isset($_SESSION['third_party_login_checked_by'])?$_SESSION['third_party_login_checked_by']:'');
		
		$smarty->assign("lowerCase_letter",$batch->get_english_letter("lowerCase"));
		$smarty->assign("test_detail_count",count($test_detail));
		$smarty->assign("test_detail",$test_detail);
		$smarty->assign("letters",$letters);
		$smarty->assign("letter_length",$letter_length);
		$smarty->assign("batch_info",$batch_info);
		$smarty->assign("title","Pre Production");
		$smarty->assign("main","prepro");
		$smarty->display("home.tpl");
	}	
	echo  ob_get_clean();
?>