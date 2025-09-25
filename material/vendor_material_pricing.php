<?    
		session_start();
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		$breadcrumb = new breadcrumb;
		if($_REQUEST['mat_v_id']=="")
		    header("location: material_supplier.php?page_action=vendor&color=B1");
		$db=new material();
		if($_POST['mode']=="editPricing")
		{
		    global $smarty;
			global  $db;
			
		    $db->edit_pricing();
		}else{
		    main();
		}
		
		function main()
		{
				global $smarty;
			    global  $db;
			    global $breadcrumb;
				$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Vendor material pricing";
			
			    $smarty->assign("bread",$breadcrumb1);
				$vendor_id=$_REQUEST['mat_v_id'];
				
		
				$smarty->assign("mat_v_id",$vendor_id);
				$smarty->assign("leadtime",$db->select_result_set("$db->LEAD_TIME_BASIS_MASTER","order by id","","*"));
				$smarty->assign("cost_basis",$db->select_result_set("$db->COSTBASIS_MASTER","order by id","","*"));
				
				$vendor_material_ids=$db->select_single_rs("$db->VENDOR_MATERIALS","*","where id=$vendor_id");
				$smarty->assign("info_arr",$vendor_material_ids);
				$vendor_name=$db->select_single_rs("$db->VENDOR_MASTER","*","where id='".$vendor_material_ids['vendor_id']."'");
				$smarty->assign("vendor_name",$vendor_name['vendor_name']);
				
				$vendor_name=$db->select_single_rs("$db->MATERIAL_MASTER","*","where id='".$vendor_material_ids['material_master_id']."'");
				
				/*$select_basis=$db->select_result_set("$db->COSTBASIS_MASTER","order by id","where id=".$vendor_name["material_unit"],"*");
				if($select_basis[0]["idMeasurement"]>1)
				{
					$smarty->assign("cost_basis",$db->select_result_set("$db->COSTBASIS_MASTER","order by id","where idMeasurement=".$select_basis[0]["idMeasurement"]." or id=".$select_basis[0]["idMeasurement"],"*"));
					
				}
				if($select_basis[0]["idMeasurement"]==1)
				{
					$smarty->assign("cost_basis",$db->select_result_set("$db->COSTBASIS_MASTER","order by id","where idMeasurement=".$vendor_name["material_unit"]." or id=".$vendor_name["material_unit"],"*"));
					
				}*/
				
				
				$smarty->assign("material_name",$vendor_name['material_name']);
				
				$smarty->assign("all_id_pricing",$db->select_result_set("$db->VENDORE_PRICING_MASTER AS vpm left join $db->LEAD_TIME_BASIS_MASTER as lem on vpm.lead_time_basis=lem.id left join $db->COSTBASIS_MASTER as cost on cost.id=vpm.cost_basis
				","","where vpm.vendor_material_id=$vendor_id","lem.id as lemid,cost.id as costid,vpm.min_qty as vmmq,vpm.max_qty as vmm,vpm.lead_time as vml,vpm.cost as vmcost,cost.name costname,lem.name as lemname,vpm.price_from as vpmf,vpm.price_to as vpmt,vpm.unit_amount,vpm.min_unit,vpm.max_unit" ));
				$smarty->assign("current_page",$_SESSION['current_page']);
				$smarty->assign("mode",$_SESSION['mode_search']);
				$smarty->assign("title","Materials Supplier Pricing details");
				$smarty->assign("main","materialsupplierpricing");
				$smarty->display("home.tpl");
				//unset($_SESSION['current_page']);
		}	
		echo  ob_get_clean();
 
		?>
							  
	
	
