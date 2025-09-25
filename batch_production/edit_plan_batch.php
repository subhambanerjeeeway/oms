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
		
		if($_POST['mode']=="add_new")
		{
			/*$last_id=$batch->add_new_label_info();
			$gn->add_notes($last_id);
			header("location: batch_label.php?page_action=batch&color=D2&batch_id=".$_REQUEST['batch_id']."&last_label=".$last_id);*/
		}else{
			if($_REQUEST['batch_id'])
			{
				main();
			}else{
				header("location: plan_batch.php");
			}
		}
		
		
		
		function main()
		{
			global $smarty;
			global $batch;
			
			$batch_id=$_REQUEST['batch_id'];
			
			$sql_basic_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im","","where pbbi.id=$batch_id and pbbi.item_id=im.id","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number");
			
			/*$sql_material_info=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO pbm","","where pbm.batch_id='$batch_id'","pbm.mat_master_id,pbm.mat_name,pbm.mat_code,pbm.inventory_qty,pbm.qc_qty,pbm.pending_receive_qty,pbm.bom_qty_per_item,pbm.qty_to_run_batch,pbm.short_or_excess");*/
			foreach($sql_basic_info as $item_info){
			   $item_id=$item_info['imid'];
			}
			/*$sql_item_info=$batch->select_result_set("$batch->BOM bom,$batch->MATERIAL_MASTER mm,$batch->MATERIAL_CATEGORY_MASTER mcm,$batch->MATERIAL_RECEIVE mr","","where bom.item_master_id='$item_id' and mm.id=bom.material_master_id and (mm.material_category_id='8' or mm.material_category_id='9') and mcm.id=mm.material_category_id and mr.material_master_id=mm.id","mm.id as mmid,mm.material_name,mcm.category_name,mr.material_code,bom.qty,mcm.id as mcmid");
			//print_r($sql_item_info);
			$vendor_material=$batch->select_result_set("$batch->VENDOR_MATERIALS vm,$batch->BACK_LABEL back","","where vm.id=back.vendor_material_id","vm.material_master_id,back.pdf_path,back.id");
			//print_r($vendor_material);*/
			$batch_material=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO","order by id"," where batch_id=".$_REQUEST['batch_id']);
			
			$batch_room=$batch->select_result_set("$batch->BATCH_PRODUCTION_ROOM bpm,$batch->LOCATION_ROOM lr","order by bpm.id"," where bpm.batch_id='".$_REQUEST['batch_id']."' and bpm.room_id=lr.id");
			$smarty->assign("batch_material",$batch_material);
			$smarty->assign("production_room",$batch_room);
			$smarty->assign("project_path",base64_encode(PROJECT_PATH));
			
			//$smarty->assign("vendor_material",$vendor_material);
			//$smarty->assign("bom_info",$sql_item_info);
			//$smarty->assign("material_info",$sql_material_info);
			$smarty->assign("basic_info",$sql_basic_info);
			$smarty->assign("title","Batch Information");
			$smarty->assign("main","ebatch");
			$smarty->display("home.tpl");
		}
		
	  echo  ob_get_clean();
?>
