<?php
        include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/batch_production.php";
	include "../includes/class/general_test.php";

	$gn=new general_notes();
	$gn->general_notes(basename($_SERVER['PHP_SELF']));
	$_SESSION['tab_menu'] = "batch";

	$batch=new batch_production();
	if($_POST['mode']=="edit_save")
	{
		$last_id=$batch->add_finish_batch("edit");
		$gn->add_notes($_REQUEST['batch_id']);
		
	}
	elseif($_POST['mode']=="add_new")
	{	
		$last_id=$batch->add_finish_batch("add");
		$gn->add_notes($_REQUEST['batch_id']);
	
	}
	else
	{
		if($_REQUEST['batch_id'])
		{
			main();
		}
		else
		{
			header("location: plan_batch.php");
		}
	}



	function main()
	{
		global $smarty;
		global $batch;
		global $gn;
		$back_label=array();

		$batch_id=$_REQUEST['batch_id'];


		/**********************Get General Note Info******************/
		$current_page=basename($_SERVER['PHP_SELF']);
		$smarty->assign("general_notes",$gn->fetch_all($current_page,$batch_id));
		/**********************Get General Note Info******************/


		$sql_basic_info=$batch->select_result_set("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im","","where pbbi.id=$batch_id and pbbi.item_id=im.id","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.item,im.item_number,im.item_size"); //get batch basic info
	
		$sql_material_info=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO pbm","order by pbm.id","where pbm.batch_id='$batch_id'","pbm.mat_master_id,pbm.mat_name,pbm.mat_code,pbm.inventory_qty,pbm.qc_qty,pbm.pending_receive_qty,pbm.bom_qty_per_item,pbm.qty_to_run_batch,pbm.short_or_excess,pbm.qty_to_run_batch,pbm.inventory_qty_unit,pbm.bom_qty_per_item_unit,pbm.qty_to_run_batch_unit"); //get batch material info

		//anupam$label_info=$batch->select_result_set("$batch->BATCH_LABEL_INFO vm,$batch->MATERIAL_CATEGORY_MASTER mcm","","WHERE mcm.id=vm.label_category AND vm.batch_id ='".$_REQUEST['batch_id']."' AND mcm.category_type='L'","mcm.category_name,mcm.category_type,vm.label_id,vm.label_name,vm.label_category,vm.label_code,vm.label_pdf_id,vm.requested_amt,vm.label_tolerance,vm.inventory_qty"); //getting label info
		$label_info=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO pbm","order by pbm.id","where pbm.batch_id='$batch_id' and pbm.material_type ='L' ","pbm.mat_master_id as label_id,pbm.mat_name as label_name,pbm.mat_code as label_code,pbm.inventory_qty,pbm.qc_qty,pbm.pending_receive_qty,pbm.bom_qty_per_item,pbm.qty_to_run_batch as requested_amt,pbm.short_or_excess,pbm.qty_to_run_batch,pbm.inventory_qty_unit,pbm.bom_qty_per_item_unit,pbm.qty_to_run_batch_unit"); //getting label info
		

		$batch_roll_info=$batch->select_single_rs("$batch->BATCH_LABEL_ROLL_INFO","*"," where batch_id='$batch_id'"); //getting batch roll info
	
		$batch_room=$batch->select_single_rs("$batch->BATCH_PRODUCTION_ROOM","*"," where batch_id='$batch_id'"); //getting batch room info
		
		if(is_array($sql_material_info) && !empty($sql_material_info))
		{
			foreach($sql_material_info as $material_info)
			{
				$mat_master_id=$material_info['mat_master_id'];

				$back_label_temp=$batch->select_single_rs("$batch->BACK_LABEL AS bl,$batch->VENDOR_MATERIALS AS vm","bl.pdf_path"," WHERE bl.vendor_material_id=vm.id AND material_master_id='$mat_master_id'");

				$back_label[$mat_master_id]=$back_label_temp['pdf_path']; //getting back info info
			
			}
		}

		$sql_batch_material=$batch->select_result_set("$batch->PLAN_BATCH_MATERIAL_INFO AS pbmi,$batch->BOM AS bom,$batch->PLAN_BATCH_BASIC_INFO AS pbbi,$batch->MATERIAL_MASTER AS mm,$batch->MATERIAL_CATEGORY_MASTER AS mcm,$batch->MATERIAL_RECEIVE AS mr"," GROUP BY pbmi.mat_code ORDER BY bom.material_type"," WHERE pbmi.batch_id=pbbi.id AND pbmi.mat_master_id=bom.material_master_id AND bom.item_master_id=pbbi.item_id AND bom.material_master_id=mm.id AND mm.material_category_id=mcm.id AND mr.material_master_id=mm.id AND pbmi.batch_id='".$_REQUEST['batch_id']."'","pbmi.*,bom.material_type,mcm.id AS mcmid,mr.exp_date");

		$smarty->assign("batch_mat",$sql_batch_material); //fetching batch material info
		$smarty->assign("batch_room",$batch_room);
		$smarty->assign("room_id",$batch_room['room_id']);
		$smarty->assign("batch_roll_info",$batch_roll_info);
		$smarty->assign("label_info",$label_info);
		$smarty->assign("batch_material_info",$sql_material_info);
		$smarty->assign("basic_info",$sql_basic_info);
		$smarty->assign("back_label",$back_label);
		$smarty->assign("title","Batch Qty Check");
		$smarty->assign("main","batchproduction");
		$smarty->display("home.tpl");
	}
	echo  ob_get_clean();
?>







