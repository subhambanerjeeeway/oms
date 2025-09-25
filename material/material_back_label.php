<?    
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		if($_REQUEST['mat_v_id']=="")
		    header("location: material_supplier.php");
		$db=new material();
		
		if($_REQUEST['mode']=="activePdf")
		{
		    global $smarty;
			global  $db;
		    $db->active_pdf_label();
		}elseif($_REQUEST['mode']=="uploadpdf")
		{
		    global $smarty;
			global  $db;
		    $db->add_back_label();
		}else{
		    main();
		}
		
		function main()
		{
				global $smarty;
			    global  $db;
				
				$vendor_id=$_REQUEST['mat_v_id'];
				$smarty->assign("mat_v_id",$vendor_id);
				
				$smarty->assign("all_id_label",$db->select_result_set("back_label","order by date desc","where vendor_material_id=$vendor_id"));
				/*$all_id_back_label=$db->select_result_set("vendor_materials AS vm
				LEFT JOIN material_master AS mm ON mm.id = vm.material_master_id","","where vm.id=$vendor_id");*/
				
				    $material_name=$db->select_single_rs("vendor_materials","*","where id=$vendor_id");
					$mat_name=$db->select_single_rs("material_master","*","where id=".$material_name['material_master_id']);
					$vend_name=$db->select_single_rs("vendor_master","*","where id=".$material_name['vendor_id']);
					$smarty->assign("material_name",$mat_name['material_name']);
					$smarty->assign("vendor_name",$vend_name['vendor_name']);
					$smarty->assign("current_page",$_SESSION['current_page']);
				    $smarty->assign("mode",$_SESSION['mode_search']);
		            $smarty->assign("title","Materials Supplier Back Labels");
					$smarty->assign("main","materialsupplierback");
					$smarty->display("home.tpl");
		}	
		echo  ob_get_clean();
 
		?>
							  
	
	
