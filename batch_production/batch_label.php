<?php
        
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/batch_production.php";
		include "../includes/class/general_test.php";

		$gn=new general_notes();
		$gn->general_notes(basename($_SERVER['PHP_SELF']));
		
		$batch=new batch_production();
		
		if($_POST['mode']=="edit_screen")
		{
			$gn->add_notes($_REQUEST['batch_id']);
			$batch->edit_new_label_used();
			
		}elseif($_POST['mode']=="add_new")
		{
			
			$batch->add_new_label_used();
			$gn->add_notes($_REQUEST['batch_id']);
			$_SESSION['check']="nshow";
			
			
		}else{
			if($_REQUEST['batch_id'] && $_REQUEST['mode']=="edit")
			{
				main();
			}elseif($_REQUEST['batch_id']){
				main();
			}else{
				header("location: plan_batch.php");
			}
		}
		
		
		
		function main()
		{
			global $smarty;
			global $batch;
			global $gn;
			$batch_id=$_REQUEST['batch_id'];
			
			$number_of_row=$batch->select_num_rows("$batch->BATCH_LABEL_ROLL_INFO",""," where batch_id='".$_REQUEST['batch_id']."'");
			if($number_of_row > 0){
				$smarty->assign("select_mode","edit");
				$current_page=basename($_SERVER['PHP_SELF']);
				$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['batch_id']));
				
				
				$sql_basic_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im","","where pbbi.id=$batch_id and pbbi.item_id=im.id","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number");
				
				$label_info=$batch->select_result_set("$batch->BATCH_LABEL_INFO vm,$batch->MATERIAL_CATEGORY_MASTER mcm,$batch->BATCH_LABEL_ROLL_INFO blr","","where mcm.id=vm.label_category and blr.batch_id ='".$_REQUEST['batch_id']."' and vm.primary_batch_id=blr.batch_id","mcm.category_name,vm.label_id,vm.label_name,vm.label_category,vm.Label_code,vm.label_pdf_id,vm.requested_amt,vm.label_tolerance,vm.in_stock,blr.used_roll,blr.wasted_roll,blr.samples_roll,blr.unused_roll,blr.blank_roll");
				
				
			}else{
				$sql_basic_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im","","where pbbi.id=$batch_id and pbbi.item_id=im.id","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number");
				
				
				$vendor_material=$batch->select_result_set("$batch->VENDOR_MATERIALS vm,$batch->BACK_LABEL back","","where vm.id=back.vendor_material_id","vm.material_master_id,back.pdf_path,back.id");
				
				$label_info=$batch->select_result_set("$batch->BATCH_LABEL_INFO vm,$batch->MATERIAL_CATEGORY_MASTER mcm","","where mcm.id=vm.label_category and vm.primary_batch_id ='".$_REQUEST['batch_id']."'","mcm.category_name,vm.label_id,vm.label_name,vm.label_category,vm.Label_code,vm.label_pdf_id,vm.requested_amt,vm.label_tolerance,vm.in_stock");
				
			}
			
			
			$smarty->assign("project_path",base64_encode(PROJECT_PATH));
			
			
			$smarty->assign("label_info1",$label_info);
			$smarty->assign("basic_info",$sql_basic_info);
			$smarty->assign("title","Batch Label");
			$smarty->assign("main","batchlabel");
			$smarty->assign("label_info",$label_info);
			$smarty->display("home.tpl");
		}
		
	  echo  ob_get_clean();
?>

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
	