<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material_receive.php";
		include "../includes/class/general_test.php";
		
		$gn=new general_notes(basename($_SERVER['PHP_SELF']));
		if($_REQUEST['mode']=="send_mail")
		{
			$mr=new material_receive($_REQUEST['vendor_id'],$_REQUEST['material_id'],$_REQUEST['delivery_id'],$_REQUEST['material_receive_id'],"notify-vendor","free");
			$smarty->assign("vendor_id",$_REQUEST['vendor_id']);
			
			$msg="Hello ".$mr->basicInfo['vendor_name']."<br>";
			$msg=$msg."Some quantity of your supplied material(".$mr->basicInfo['material_name'].") is not good. Details are given below....<br>";
			$msg=$msg."<table width='100%' style='border:1px solid #000;'>
			           <tr bgcolor='#CCff99'>
						<td>Qty Ordered</td>
						<td>Qty Received</td>
						<td>Qty Rejected</td>
						<td>Qty Accepted</td>
						
						</tr>
						<tr>
						<td>".$mr->basicInfo['qty_ordered']."</td>
						<td>".$mr->basicInfo['qty_received']."</td>
						<td>".$mr->basicInfo['qty_rejected']."</td>
						<td>".$mr->basicInfo['qty_accepted']."</td>
						
						</tr>";
			
			$ven_details=$mr->select_single_rs("$mr->VENDOR_MASTER","contact_email,vendor_name"," where id=".$_REQUEST['vendor_id']);
			$tomail=$ven_details['contact_email'];
			$toname=$ven_details['vendor_name'];
			
			$fromname="Weeks&Leo";
			$fromemail="oms@weeksandleo.com";
			$subject="Notification about rejected quantity";
			
			$mr->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
			
			header("location: free_material_receive.php?material_receive_id=".$_REQUEST['material_receive_id']."&material_id=".$_REQUEST['material_id']."&delivery_id=".$_REQUEST['delivery_id']."&page_action=mr&color=Z2&vendor_id=".$_REQUEST['vendor_id']."&mail=send");
			
			
		}elseif($_POST['mode']=="final_receive")
		{
			$mode="edit";
			$mr=new material_receive(null,null,null,$_REQUEST['material_receive_id'],$mode);
			

			$table="$mr->MATERIAL_RECEIVE";
			$where="where id='".$_REQUEST['material_receive_id']."'";
			
			if(!empty($_POST["check_qc"]) && $_POST["check_qc"]=='N')
			{
				$extra_string=',qc_status=6';
				
			}

			$sql="UPDATE $table 
			      SET receive_status='F',
			      material_receive_status_id='3',
			      qc_material_or_not='".$_POST["check_qc"]."'
			      ".$extra_string." ".$where;

			$mr->query($sql);


			$smarty->assign("vendor_id",$mr->vendor_id);
			$smarty->assign("cask_info",$mr->select_result_set("$mr->MATERIAL_RECEIVE_CASK","order by delivery_box_cond_id","where material_receive_id='".$_REQUEST['material_receive_id']."'"));
			$smarty->assign('material_receive_id',$mr->material_receive_id);
			$gn->add_node_status($mr->material_receive_id,"has finally received this material");
			header("location: free_material_receive.php?msg=2&".$_POST['query_str']);
		}elseif($_POST['mode']=="add")
		{
			$sel_count=count($_POST['slot_column']);
			$slot=$_POST['slot_column'];
			$slot_column=0;
			for($i=0;$i<$sel_count;$i++){
			  if($slot_column==0){
			  	$slot_column=$slot[$i];
			  }else{
			    $slot_column=$slot_column.",".$slot[$i];
			  }
			  
			}
			
			
			$mode="add";
			
			$mr=new material_receive($_POST['vendor_id'],$_POST["material_id"],$_POST["delivery_id"],null,$mode,$slot_column,"free");
			$last_id=$mr->saveReceipt($mode);
			$smarty->assign("vendor_id",$mr->vendor_id);
			$gn->add_notes($last_id);
			$gn->add_node_status($last_id,"has receive this material");
			header("location: free_material_receive.php?msg=1&material_receive_id=".$mr->material_receive_id."&material_id=".$_POST["material_id"]."&delivery_id=".$_POST["delivery_id"]."&vendor_id=".$_POST[vendor_id]);
			
		}
		elseif($_POST['mode']=="edit")
		{
			
			
			$sel_count=count($_POST['slot_column']);
			$slot=$_POST['slot_column'];
			
			$slot_value=0;
			for($i=0;$i<$sel_count;$i++){
			  if($slot_value==0){
			  	$slot_value=$slot[$i];
			  }else{
				$slot_value=$slot_value.",".$slot[$i];
			  }
			}
			//echo $slot_value;
			
			$mode="edit";
			
			$mr=new material_receive($_POST['vendor_id'],$_POST['material_id'],$_POST['delivery_id'],$_REQUEST['material_receive_id'],$mode,$slot_value,"free");

			/*********************  CHECK FOR SPECIAL EDIT PERMISSION   *********************/
				$sql_special=$mr->select_single_rs("$mr->MATERIAL_RECEIVE mr,$mr->MATERIAL_MASTER mm","mr.material_code,mm.material_name,mr.material_receive_status_id"," where mr.id='".$_REQUEST['material_receive_id']."'");

	

				$smarty->assign("special_permission",1);
				$_SESSION["present_receive_status"]=$sql_special['material_receive_status_id'];

		
/*****************************  END OF SPECIAL EDIT PERMIOSSION **************/
			$mr->saveReceipt($mode);
			$gn->add_notes($mr->material_receive_id);
			$gn->add_node_status($mr->material_receive_id,"has updated this material");
			
			
			header("location: free_material_receive.php?msg=3&material_receive_id=".$mr->material_receive_id."&material_id=".$_POST["material_id"]."&delivery_id=".$_POST["delivery_id"]."&vendor_id=".$_POST['vendor_id']);
		}
		elseif($_POST['mode']=="delete")
		{
			die("test");
		}
		elseif(isset($_REQUEST['material_receive_id']))
		{
			//die("test");
			$mode="edit";
			$mr=new material_receive(null,$_REQUEST['material_id'],$_REQUEST['delivery_id'],$_REQUEST['material_receive_id'],$mode,"","free");
			$smarty->assign("box_all_info",$mr->select_result_set("$mr->MATERIAL_RECEIVE_QTY","order by id","where material_receive_id='".$_REQUEST['material_receive_id']."'"));

			//print_r($mr->select_result_set("$mr->MATERIAL_RECEIVE_QTY","order by id","where material_receive_id='".$_REQUEST['material_receive_id']."'"));
			$smarty->assign("vendor_id",$mr->vendor_id);
			$smarty->assign("material_id",$_REQUEST['material_id']);
			$smarty->assign("delivery_id",$_REQUEST['delivery_id']);
			$smarty->assign('material_receive_id',$mr->material_receive_id);
		}
		elseif(!isset($_POST['material_id']) || !isset($_POST['delivery_id'])) 
		{
			header("location: shipments.php");
		}
		else
		{
			$mode="add";
			$mr=new material_receive($_REQUEST['vendor_id'],$_REQUEST['material_id'],$_REQUEST['delivery_id'],$_REQUEST['material_receive_id'],"add","free","free");
			//$basicInfo=$mr->getBasicInfo_free($_POST['vendor_id'],$_POST['material_id'],$_POST['delivery_id'],$mode);
			
			//print_r($mr->basicInfo);
			
			
			$smarty->assign("material_id",$_POST['material_id']);
			$smarty->assign("delivery_id",$_POST['delivery_id']);
			$smarty->assign("vendor_id",$_POST['vendor_id']);
		}
		
		main();
		 
		function main()
		{
			global $smarty;
			global $mr;
			global $mode;
			global  $gn;
			//print_r($mr->basicInfo);
			if($_REQUEST['msg']=="1")
			{
				$smarty->assign("message",$mr->ERROR_SAVE);

			}elseif($_REQUEST['msg']=="2")
			{
				$smarty->assign("message",$mr->ERROR_RECEIVE);

			}elseif($_REQUEST['msg']=="3")
			{
				$smarty->assign("message",$mr->ERROR_UPDATE);

			}elseif($_REQUEST['msg']=="4")
			{
				$smarty->assign("message","PO has been completed.");

			}
			
			/***************  FETCH RECORD FORM ,$this->DELIVERY_BOX_CONDITION AS dbc*******/
			$smarty->assign("from_delivery_box",$mr->select_result_set("$mr->DELIVERY_BOX_CONDITION"));
			$smarty->assign("sample_info_lab",$mr->select_single_rs("$mr->MATERIAL_RECEIVE_SAMPLE","*","where material_receive_id='".$_REQUEST['material_receive_id']."' and lab_visual='l'"));
			$smarty->assign("sample_info_vb",$mr->select_single_rs("$mr->MATERIAL_RECEIVE_SAMPLE","*","where material_receive_id='".$_REQUEST['material_receive_id']."' and lab_visual='v'"));

			/*****************************/
			$smarty->assign("costbasis",$mr->select_result_set("$mr->COSTBASIS_MASTER","order by unitType"));


			/*************  CHECK qc IS REQUIRED OR NOT   *****/
			$qc_vendor_id= $mr->basicInfo['vendor_id'];
			$sql_qc=$mr->select_single_rs("$mr->VENDOR_MATERIALS as vm","*","where vendor_id='".$qc_vendor_id."' and material_master_id='".$_REQUEST['material_id']."'");
			$smarty->assign("check_qc_required",$sql_qc["qc_material_or_not"]);
			/**************      END OF QC CHECK  ****/



			$current_page=basename($_SERVER['PHP_SELF']);
			$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['material_receive_id']));
			$smarty->assign("location_room",$mr->select_result_set("$mr->LOCATION_ROOM","","where room_category_id='2'"));
			//$smarty->assign("location_room",$mr->select_result_set("$mr->LOCATION_ROOM","",""));
			$smarty->assign("form_of_material",$mr->select_result_set("$mr->FORM_WHEN_RECEIVED_MASTER"));
			
			if($_REQUEST['material_receive_id'])
				{
					$selected_id=$mr->select_single_rs("$mr->MATERIAL_RECEIVE as mr","*"," where mr.id='".$_REQUEST['material_receive_id']."'");
					$smarty->assign("rack",$mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->RACK ra","order by ra.rack_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id=ra.id"," distinct ra.id as raid,ra.rack_no"));
					
					$smarty->assign("shelf",$mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->SHELF ra","order by ra.shelf_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id='".$selected_id["rack_id"]."' and rrss.shelf_id=ra.id"," distinct ra.id as raid,ra.shelf_no"));
					
					$slots=$mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->SLOT ra","order by ra.slot_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id='".$selected_id["rack_id"]."' and rrss.shelf_id='".$selected_id['shelf_id']."' and rrss.slot_id=ra.id"," distinct ra.id as raid,ra.slot_no");
					
					
					
					//print_r($slots);
					
					$smarty->assign("slot",$slots);
					
					//print_r($mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->SLOT ra","order by ra.slot_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id='".$selected_id["rack_id"]."' and rrss.shelf_id='".$selected_id['shelf_id']."' and rrss.slot_id=ra.id"," distinct ra.id as raid,ra.slot_no"));
					$smarty->assign("rack_id",$selected_id['rack_id']);
					$smarty->assign("shelf_id",$selected_id['shelf_id']);
					
					/*print_r($arr);
					$smarty->assign("slot_sec",$arr);*/
					
					
				}
			$column_sec=$mr->select_result_set("$mr->SELF_SECTION_COLUMN");
			$smarty->assign("section_column",$column_sec);
			
			if(!empty($_REQUEST['material_receive_id']))
				$smarty->assign("active_note","1");
			
			if(!empty($selected_id['slot_column']))
			{
				$slots_selected=explode(",",$selected_id['slot_column']);
				$slots_new=array();
				foreach($column_sec as $key=>$value)
				{
					if(in_array($value[id],$slots_selected))
					{
						$value['sel']='y';
					}
					else
					{
						$value['sel']='n';
					}
					$slots_new[$key]=$value;
				}
				$smarty->assign("section_column",$slots_new);
			}
			
			//$smarty->assign("slot",$mr->select_result_set("$mr->SLOT"));
			/*echo "<pre>";
			print_r($mr->basicInfo);*/

			/*****************To fetch Delivery ***********/
			if(!empty($_REQUEST['delivery_id']))
			{
				
				$delivery_date=$mr->select_result_set("$mr->PO_DELIVERY_RECEIVER as pdr","","where pdr.id='".$_REQUEST['delivery_id']."'  ","*","");
				$delivery_date = array('id'=>$_REQUEST['delivery_id'],'receive_date'=>$delivery_date[0]['receive_date'],'freematerial'=>true);
				$smarty->assign("delivery_date",$delivery_date);
			}
			/*****************To fetch Delivery ***********/


			$purchase_no= $mr->basicInfo['po_id'];
			$sql=$mr->select_single_rs("$mr->MATERIAL_RECEIVE","min(remaining_qty) as qty"," where po_id='".$purchase_no."' and material_master_id='".$_REQUEST['material_id']."'");
			
			$left_over=$sql['qty'];
			//print_r($mr->basicInfo);
			$mfg_date=date("m-d-Y",$mr->basicInfo["receive_date"]);
			$smarty->assign("mfg_date",$mfg_date);
			
			$smarty->assign("left_over_qty",$left_over);
			
			$smarty->assign("basicInfo",$mr->basicInfo);
			$smarty->assign("boxInfo",$mr->boxInfo);
			$smarty->assign("material_code",$mr->material_code);
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			//$smarty->assign("material_code",$_REQUEST['po_number']);
			$smarty->assign("free_shipping","1");
			$smarty->assign("title","Material Receive");
			$smarty->assign("main","materialrecive");
			$smarty->assign("mode",$mode);
			if(!empty($mr->error)) $smarty->assign("error",$mr->error);

			if($_REQUEST['print']=='Print')
				$smarty->display("shipments/material_receive_print.tpl");
			else
				$smarty->display("home.tpl");
		}
	
  		echo ob_get_clean();
?>
