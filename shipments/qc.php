<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/qc.php";
		include "../includes/class/general_test.php";
		$gn=new general_notes(basename($_SERVER['PHP_SELF']));    
		
		$qc=new qc();
		if($_POST['general_note_mode']=="add_general_note")
		{
			if(!empty($_REQUEST['last_id']) && $_POST['generalNote']!="")
			{
				$gn->add_notes($_REQUEST['last_id']);
				header("location: qc.php?last_id=".$_REQUEST['last_id']."&page_action=qc&color=Y1&code=".$_REQUEST['code']."&vendor=".$_REQUEST['vendor']);
			}
			else
			{
				header("location: qc.php?last_id=".$res_array['id']."&page_action=qc&color=Y1&code=".$_REQUEST['code']."&vendor=".$_REQUEST['vendor']);
				
			}
		}
		elseif($_REQUEST['last_id'] && $_POST['mode']=="edit")
		{
		   $qc=new qc($_REQUEST['code'],"edit",$_REQUEST['vendor'],$_REQUEST['last_id']);
		   $qc->saveQC("edit");
		   $gn->add_notes($qc->last_insert_id);
		}
		elseif($_REQUEST['last_id'])
		{
			//echo("test3");
		    $qc=new qc($_REQUEST['code'],"edit",$_REQUEST['vendor'],$_REQUEST['last_id']);
			$qc->last_insert_id=$_REQUEST['last_id'];
			
		}
		else
		{
		   if($qc->select_num_rows("$qc->QC_BASIC_INFO",""," where qc_status!='7' and material_code='".$_REQUEST['code']."'") > 0 && $_REQUEST["create"]!=1 && $_REQUEST["create"]!=2)
		   {
		   	$res_array=$qc->select_single_rs("$qc->QC_BASIC_INFO","*"," where material_code='".$_REQUEST['code']."'");
			 $qc=new qc($_REQUEST['code'],"edit",$_REQUEST['vendor'],$res_array['id']);
			 header("location: qc.php?last_id=".$res_array['id']."&code=".$_REQUEST['code']."&page_action=qc&color=Y1&vendor=".$_REQUEST['vendor']);
		   }
		   else
		   {
			if($_REQUEST["create"]==2)
			{
				$rs=$qc->select_single_rs("$qc->QC_BASIC_INFO","*","where material_code='".$_REQUEST['code']."' and id='".$_REQUEST['qc_id']."'");
				$qc_id=$rs["id"];
				/*$sql1="delete from $qc->QC_DEVIATION_INFO where qc_id='".$qc_id."'";
				$qc->query($sql1);
				$sql1="delete from $qc->QC_INGREDIENT_MASTER where qc_basic_id='".$qc_id."'";
				$qc->query($sql1);
				$sql1="delete from $qc->QC_SAMPLE_MASTER where qc_basic_id='".$qc_id."'";
				$qc->query($sql1);
				$sql1="delete from $qc->QC_TEST_MASTER where qc_basic_id='".$qc_id."'";
				$qc->query($sql1);
				$sql1="delete from $qc->QC_OTHER_INFO where qc_basic_id='".$qc_id."'";
				$qc->query($sql1);*/
				$sql1="update $qc->QC_BASIC_INFO set qc_status='7' where id='".$qc_id."'";
				$qc->query($sql1);
				
				
				$str=$_SESSION["logged_in_user_name"]." canceled QC #".$_REQUEST['qc_id']." of material code #".$_REQUEST["code"];
				$str.=" on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";
				
				$fieldname="qc_id,notes";
				$value="'".$_REQUEST['qc_id']."','".$str."'";
				
				$qc->insertRec("$qc->QC_GENERAL_NOTE",$fieldname,$value);
			}
		
			$qc=new qc($_REQUEST['code'],"add",$_REQUEST['vendor']);
			if($_POST['mode']=="add")
			{
				$qc->saveQC("add");
				$gn->add_notes($qc->last_insert_id);
			}
		    }
		}
		   /**************************************ADD GENERAL NOTES For Qc ********************************/
		if($_POST["qc_status"]==1)
			$status="Pending";
		if($_POST["qc_status"]==2)
			$status="Damaged";
		if($_POST["qc_status"]==3)
			$status="submitted"; 	
		if($_POST["qc_status"]==4)
			$status="In Process";
		if($_POST["qc_status"]==5)
			$status="rejected";
		if($_POST["qc_status"]==6)
			$status="accepted";

		if(!empty($status))
		{
			$str=$_SESSION["logged_in_user_name"]." ".$status." QC #".$qc->last_insert_id." of material code #".$_POST["code"];
			$str.=" on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";
				
			$fieldname="qc_id,notes,status,user,created_at";
			$value="'".$qc->last_insert_id."','".$str."','".$status."','".$_SESSION["logged_in_user_name"]."',CURRENT_TIMESTAMP()";
				
			$qc->insertRec("$qc->QC_GENERAL_NOTE",$fieldname,$value);
		}
		/**********************************************************************************/
		   main();
		
		function main()
		{
			global $smarty;
			global $qc;
			global  $gn;
			//print_r($qc->material_item_info);
			$current_page=basename($_SERVER['PHP_SELF']);
            		$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['last_id']));
            //print_r($qc->basicInfo);

			/****** GENERATE NEXT DEVIATION CODE for Box1   */
			$maxpo = $qc->select_max_rs("$qc->QC_BASIC_INFO","deviation_log");
		/*******  AS PER CLIENT REQUIREMENT PO NUMBER WILL START FROM 10001 ON 01-05-2010***/
			//echo $date=date("d")+5;
			/****** GENERATE NEXT DEVIATION CODE for Box2   */
			$maxpoforbox1 = $qc->select_max_rs("$qc->QC_BASIC_INFO","deviation_log1");
			/****** GENERATE NEXT DEVIATION CODE for Box3   */
			$maxpoforbox2 = $qc->select_max_rs("$qc->QC_BASIC_INFO","deviation_log2");
			
			$date =date("y");
			//echo $date;
			
// start code for deviation box 1			
			if($maxpo!='0')
			{
				  $po_suffix=(string)((int)(substr((string)$maxpo,5,4))+1);

				  $po_suffix_new=(string)((int)(substr((string)$maxpo,1,2)));

				if($po_suffix_new < $date)
					$po_suffix="0001";
				else
					$po_suffix=(strlen($po_suffix)==1?"000".$po_suffix:(strlen($po_suffix)==2?"00".$po_suffix:$po_suffix));
			}
			else{
				$po_suffix="0001";
			} 
			$smarty->assign("deviation_log","D".$date.$po_suffix);
			
			
// end code for deviation box 1
	       
// start code for deviation box 2			
			if($maxpoforbox1!='0')
			{
				  $po_suffix1=(string)((int)(substr((string)$maxpoforbox1,5,4))+1);

				  $po_suffix_new1=(string)((int)(substr((string)$maxpoforbox1,1,2)));

				if($po_suffix_new1 < $date)
					$po_suffix1="0001";
				else
					$po_suffix1=(strlen($po_suffix1)==1?"000".$po_suffix1:(strlen($po_suffix1)==2?"00".$po_suffix1:$po_suffix1));
			}
			else{
				$po_suffix1="0001";
			} 
			$smarty->assign("deviation_log1","E".$date.$po_suffix1);
// end code for deviation box 2	
			
// start code for deviation box 3			
			if($maxpoforbox2!='0')
			{
				  $po_suffix2=(string)((int)(substr((string)$maxpoforbox2,5,4))+1);

				  $po_suffix_new2=(string)((int)(substr((string)$maxpoforbox2,1,2)));

				if($po_suffix_new2 < $date)
					$po_suffix2="0001";
				else
					$po_suffix2=(strlen($po_suffix2)==1?"000".$po_suffix2:(strlen($po_suffix2)==2?"00".$po_suffix2:$po_suffix2));
			}
			else{
				$po_suffix2="0001";
			} 
			$smarty->assign("deviation_log2","F".$date.$po_suffix2);
// end code for deviation box 3			
		
			


			/********* END OF DEVIATION CODE  ******/

			$smarty->assign("material_code",$mr->material_id);
			$smarty->assign("delivery_id",$mr->delivery_id);
			
			/***********************Added On 03/08/10 for Restest Date **************/
			$basicInfoArray=$qc->basicInfo;
			$tempArray=$qc->basicInfo;
			$tempArray['retest_date']=strtotime(str_replace("-","/",$basicInfoArray['retest_date']));
			$qc->basicInfo=$tempArray;
			/***********************Added On 03/08/10 for Restest Date **************/
			$smarty->assign("basic_info",$qc->basicInfo);

			$mat_cat_id=explode(",",$qc->basicInfo["material_category_id"]);
			$smarty->assign("material_category_id",$mat_cat_id[0]);
			$smarty->assign("material_item",$qc->material_item_info);
			
			$smarty->assign("mat_category",$qc->select_result_set("$qc->MATERIAL_CATEGORY_MASTER"));
			
			$smarty->assign("ingredient_info_in_qc",$qc->ingredient_info_in_qc);
			$smarty->assign("vendor_info",$qc->vendor_info);
			$smarty->assign("ingredient_info",$qc->ingredient_info);
			$smarty->assign("qc_status_info",$qc->qc_status_info);
			$smarty->assign("qc_others_info",$qc->qc_others_info);
			$smarty->assign("qc_deviation_info",$qc->qc_deviation_info);
			$smarty->assign("qc_deviation_info2",$qc->qc_deviation_info_box2);
			$smarty->assign("qc_deviation_info3",$qc->qc_deviation_info_box3);
			$smarty->assign("qc_materialImage",$qc->materialImage);
			//print_r($qc->qc_deviation_info);
			if(!empty($_REQUEST['last_id']))
				$smarty->assign("active_note","1");
				$smarty->assign("material_reference_info",$qc->material_reference_info);
			
			if($qc->mode=="display")
			{
			  $smarty->assign("present_sample","show");
			}
			$smarty->assign("costbasis",$qc->select_result_set("$qc->COSTBASIS_MASTER","order by unitType"));
			
			$smarty->assign("qc_notes",$qc->select_result_set("$qc->QC_GENERAL_NOTE","","where qc_id='".$_REQUEST['last_id']."'"));		
	
			$smarty->assign("last_id",$_REQUEST['last_id']);
			$smarty->assign("code",$_REQUEST['code']);
			$smarty->assign("vendor",$_REQUEST['vendor']);
			$approve_state=array();
			
			$approve_state[0]["name"]="Accepted";
			$approve_state[0]["id"]="1";
			$approve_state[1]["name"]="Rejected";
			$approve_state[1]["id"]="2";
			
			$smarty->assign("approve_state",$approve_state);
			//echo "<pre>";
			//print_r($qc->test_info);die();
			$smarty->assign("sample_info",$qc->sample_info);
			$smarty->assign("test_info",$qc->test_info);
			$smarty->assign("main","qc");
			
			if($_REQUEST['mode_print']=='Y')
				$smarty->display("shipments/qc_print.tpl");
			else
				$smarty->display("home.tpl");
		}
		echo ob_get_clean();
?>
