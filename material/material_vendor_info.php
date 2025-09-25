<?php
        error_reporting(2039);
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		include "../includes/class/material_ingredient.php";
		include "../includes/class/material_test.php";
		include "../includes/class/general_test.php";
		$breadcrumb = new breadcrumb;
		$gn=new general_notes(basename($_SERVER['PHP_SELF']));
		
		$material_ingredient=new material_ingredient($_REQUEST['mat_v_id']);
		$material_test=new material_test($_REQUEST['mat_v_id']);
		//print_r($material_test);
		$db=new material();
		if($_REQUEST['mat_v_id']=="")
		   header("location: material_supplier.php?page_action=vendor&color=B1");
		$_SESSION['current_page']="material_vendor_info.php?mat_v_id=".$_REQUEST['mat_v_id'];

		
		if($_POST['mode']=="deleteImage")
		{
		 $db->delete_image();
		}elseif($_POST['mode']=="editsave")
		{
		  $gn->add_notes($_REQUEST['mat_v_id']);
		  $db->edit_values();
		 // header("location: material_vendor_info.php?mat_v_id=".$last_id."&mat_id=".$mat_id."&page_action=vendor&color=B1");
		}elseif($_POST['general_note_mode']=="add_general_note")
			{
				if(!empty($_REQUEST['mat_v_id']) && $_POST['generalNote']!="")
				{
					$gn->add_notes($_REQUEST['mat_v_id']);
				}
				header("location: material_vendor_info.php?mat_v_id=".$_REQUEST['mat_v_id']."&page_action=vendor&color=B1");
			}else{
		 		 main();
		}
		function main()
		{
				global $smarty;
			    global  $db;
				global $material_test;
				global $material_ingredient;
				global  $gn;
				global $breadcrumb;
				$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Vendor material detail";
			
			    $smarty->assign("bread",$breadcrumb1);
				$vendor_id=$_REQUEST['mat_v_id'];
				$mat_id=$_REQUEST['mat_id'];
				
				$current_page=basename($_SERVER['PHP_SELF']);
				$smarty->assign("general_notes",$gn->fetch_all($current_page,$vendor_id));
			    // echo $vendor_id;
				$smarty->assign("test",$material_test->get_material_test_array($vendor_id));
				
				//print_r($material_test->get_material_test_array($vendor_id));
				
				$smarty->assign("test_name",$material_test->select_result_set("$db->TEST_MASTER tm,$db->TEST_TYPE_MASTER ttm","order by test_name"," where tm.test_type_id=ttm.id","ttm.id as ttmid,tm.test_name as ttmname,tm.id as tmid,tm.test_type_id as ttmtid"));
				
				$smarty->assign("consumption_detail",$material_test->select_result_set("$db->CONSUMPTION_RATE cr",""," where cr.vendor_material_id ='".$vendor_id."'","cr.min_inv_qty,cr.consumption_rate,cr.lead_time,cr.lead_time_basis,cr.mininv_unit,cr.consumption_unit"));
				
								$smarty->assign('leadtime',$db->select_result_set("$db->LEAD_TIME_BASIS_MASTER","order by name","","*"));//  Get Lead Time Basis
				
				$smarty->assign("test_type_master",$material_test->select_result_set("$db->TEST_MASTER","order by test_name"));
				$smarty->assign("test_type",$material_test->select_result_set("$db->TEST_TYPE_MASTER","order by name"));
				$smarty->assign("active_note","1");
				
				$material_ingredients=$material_ingredient->material_ingredient;
				
				
				if(!empty($material_ingredients))
				{
					$material_ingredients_new=array();
					$material_ingredients_count=array();
					foreach($material_ingredients as $val)
					{
						$material_ingredients_count[$val['material_name']][]=$val;
					}
					foreach($material_ingredients as $key=>$val)
					{
						$val['material_count']=count($material_ingredients_count[$val['material_name']]);
						$material_ingredients_new[$key]=$val;
					}
					$material_ingredients=$material_ingredients_new;
				}
				//print_r($material_ingredients);
				$smarty->assign("material_ingredient",$material_ingredients);
				
				$smarty->assign("ingredient",$material_ingredient->get_all_ingredient());
				$arr=array(array('name'=>'ACTIVE','id'=>'ACTIVE'),array('name'=>'INACTIVE','id'=>'INACTIVE'));
				
				$smarty->assign("states",$arr);
				
				$smarty->assign("mat_v_id",$vendor_id);
				$mate_total_info=$db->select_result_set("$db->VENDOR_MATERIALS AS vm
		LEFT JOIN $db->MATERIAL_MASTER AS mm ON vm.material_master_id = mm.id
		LEFT JOIN $db->SHAPE_MASTER AS sm ON sm.id = vm.shape_id
		LEFT JOIN $db->COLOR_MASTER AS cm ON cm.id = vm.color_id
		LEFT JOIN $db->COATING_MASTER AS com ON com.id = vm.coating_id
		LEFT JOIN $db->FLAVOR_MASTER AS fm ON fm.id = vm.flavor_id
		LEFT JOIN $db->ODOR_MASTER AS om ON om.id = vm.odor_id
		LEFT JOIN $db->FORM_WHEN_RECEIVED_MASTER AS fwm ON fwm.id = vm.from_when_id
		LEFT JOIN $db->MANUFACTURER AS manf ON manf.id = vm.manufacturer_id
		LEFT JOIN $db->VENDOR_MASTER AS vmm on vmm.id=vm.vendor_id","","where vm.id=$vendor_id","vm.id as vmid,vm.image_path,vm.supplier_description1,vm.supplier_description,vm.strength_size,vm.formula_no,vm.item_no,mm.id as mmid,mm.material_name as mmname,sm.id as smid,sm.shape_name,cm.id as cmid,cm.color_name,com.id as comid,com.coating_name,fm.id as fmid,fm.flavor_name,om.id as omid,om.odor_name,fwm.id as fwmid,fwm.from_name,vmm.vendor_name, manf.id as manufacturer_id,vm.material_unit_id,vm.manufacturer_id,vm.same_as_vendor_name,vm.manufacturer_item,vm.same_as_vendor_item,vm.fix_costBasis,vm.fix_costBasis_unit");
		            $smarty->assign("material",$mate_total_info);
                    //****************************************   Vendor AGAINST MATERIAL SECTION
					foreach($mate_total_info as $total_info)
					{
					   $total=$total_info['mmid'];
					   $smarty->assign("sel_active",$db->select_result_set("$db->VENDOR_MATERIALS as vms,$db->VENDOR_MASTER as vm,$db->MATERIAL_MASTER mm",""," where vms.material_master_id='$total' and vm.id=vms.vendor_id and mm.id=vms.material_master_id order by vm.vendor_name asc","vms.id as vmsid,vms.active_deactive_date as vmsdate,vms.active_deactive_state as vmsas,vms.vendor_id,vms.material_master_id,vm.vendor_name as vmname,mm.material_name"));
					   $smarty->assign("vendor_material_id",$total_info['vmid']);
					   $smarty->assign("mat_name",$total_info['material_name']);
					}
					$smarty->assign('costbasis',$db->select_result_set("$db->COSTBASIS_MASTER","order by unitType","","*"));
					/***************************************************  END  *************/
					$smarty->assign("material_master",$db->select_result_set("$db->MATERIAL_MASTER","order by material_name","","*"));
					$smarty->assign("manufacturers",$db->select_result_set("$db->MANUFACTURER","order by id","","*"));
					$smarty->assign("shape",$db->select_result_set("$db->SHAPE_MASTER","order by shape_name","","*"));
					$smarty->assign("color",$db->select_result_set("$db->COLOR_MASTER","order by color_name","","*"));
					$smarty->assign("coating",$db->select_result_set("$db->COATING_MASTER","order by id","","*"));
					$smarty->assign("flavor",$db->select_result_set("$db->FLAVOR_MASTER","order by id","","*"));
					$smarty->assign('general_spec',$db->select_result_set("general_test_spec","order by name","","*"));
					$smarty->assign("odor",$db->select_result_set("$db->ODOR_MASTER","order by id","","*"));
					$smarty->assign("frmwhen",$db->select_result_set("$db->FORM_WHEN_RECEIVED_MASTER","order by id","","*"));
//print_r($db->select_result_set("$db->FORM_WHEN_RECEIVED_MASTER","order by id","","*"));
					$smarty->assign('material_costBasis_unit',$db->select_result_set("$db->MATERIAL_MASTER mm,$db->COSTBASIS_MASTER cm","","where mm.material_unit=cm.unitType","mm.id as mmid,cm.id as cmid,cm.name,cm.unitType,cm.idMeasurement"));
					
					$smarty->assign("mode",$_SESSION['mode_search']);
					$smarty->assign("title","Materials Supplier details");
					$smarty->assign("main","materialsupplierinfo");
					$smarty->display("home.tpl");
		}	
		echo  ob_get_clean();
		
?>				