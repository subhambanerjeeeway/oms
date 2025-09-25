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
			$mr=new material_receive($_REQUEST['vendor_id'],$_REQUEST['material_id'],$_REQUEST['delivery_id'],$_REQUEST['material_receive_id'],"notify-vendor","");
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

			header("location: material_receive.php?material_receive_id=".$_REQUEST['material_receive_id']."&material_id=".$_REQUEST['material_id']."&delivery_id=".$_REQUEST['delivery_id']."&vendor_id=".$_REQUEST['vendor_id']."&mail=send");


		}elseif($_POST['mode']=="confirmed_po")
		{

			$mr=new material_receive($_POST['vendor_id'],$_POST['material_id'],$_POST['delivery_id'],$_REQUEST['material_receive_id'],"edit","");
			$table="$mr->PURCHASE_ORDER";
			$where="where id='".trim($_POST['po_id'])."'";
			$sql="update $table set po_status_id=7 ".$where;
			$smarty->assign("vendor_id",$mr->vendor_id);
			$mr->query($sql);
			$smarty->assign('material_receive_id',$mr->material_receive_id);
			header("location: material_receive.php?msg=4&".$_POST['query_str']);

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

			$sql="UPDATE $table SET receive_status='F',
			      material_receive_status_id='3',
			      qc_material_or_not='".$_POST["check_qc"]."'
			      ".$extra_string." ".$where;


			$mr->query($sql);


			$smarty->assign("vendor_id",$mr->vendor_id);
			$smarty->assign("cask_info",$mr->select_result_set("$mr->MATERIAL_RECEIVE_CASK","order by delivery_box_cond_id","where material_receive_id='".$_REQUEST['material_receive_id']."'"));
			$smarty->assign('material_receive_id',$mr->material_receive_id);

			$gn->add_node_status($mr->material_receive_id,"has finally received this material");
			header("location: material_receive.php?msg=2&".$_POST['query_str']);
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


			$mr=new material_receive($_POST['vendor_id'],$_POST["material_id"],$_POST["delivery_id"],null,$mode,$slot_column);
			$last_id=$mr->saveReceipt($mode);
			$smarty->assign("vendor_id",$mr->vendor_id);



/*************************   GET TOTAL ORDERED AMOUNT FROM PO MATERIALS ****/
			/*$po_id=$mr->select_single_rs("$mr->MATERIAL_RECEIVE","po_id"," where id='".$last_id."'");
			$po_total_ordered_qty=$mr->select_single_rs("$mr->PURCHASE_ORDER po,$mr->PO_MATERIALS pm","SUM(pm.qty_ordered) as total_ordered_qty"," where po.id=pm.po_id and  po.id='".$po_id["po_id"]."'");

			$total_ordered_qty=$po_total_ordered_qty["total_ordered_qty"];

			$total_accepted_qty=$mr->select_single_rs("$mr->MATERIAL_RECEIVE mr","SUM(mr.qty_accepted) as total_accepted_qty"," where mr.po_id='".$po_id["po_id"]."'  and  mr.id='".$last_id."'");

			$lowest_quantity=$total_ordered_qty-(($total_ordered_qty*10)/100);

			$highest_quantity=$total_ordered_qty+(($total_ordered_qty*10)/100);
if(($total_accepted_qty["total_accepted_qty"]>$lowest_quantity && ($total_accepted_qty["total_accepted_qty"]<$highest_quantity) || $total_accepted_qty["total_accepted_qty"]>$highest_quantity))
			{
				$table="$mr->PURCHASE_ORDER";
				$where="where id='".trim($po_id["po_id"])."'";
				$sql="update $table set po_status_id=7 ".$where;
				$mr->query($sql);

			}else{
				$table="$mr->PURCHASE_ORDER";
				$where="where id='".trim($po_id["po_id"])."'";
				$sql="update $table set po_status_id=9 ".$where;
				$mr->query($sql);

			}*/

/************************  TOTAL PO ORDERED QUANTITY ********/






			$gn->add_notes($last_id);
			$gn->add_node_status($last_id,"has receive this material");
			header("location: material_receive.php?msg=1&material_receive_id=".$mr->material_receive_id."&material_id=".$_POST["material_id"]."&delivery_id=".$_POST["delivery_id"]."&vendor_id=".$_POST["vendor_id"]);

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

			$mode="edit";

			$_POST['inventory_unit'] = 0;

			$mr=new material_receive($_POST['vendor_id'],$_POST['material_id'],$_POST['delivery_id'],$_REQUEST['material_receive_id'],$mode,$slot_value);

/*************************   GET TOTAL ORDERED AMOUNT FROM PO MATERIALS ****/
			/*$po_id=$mr->select_single_rs("$mr->MATERIAL_RECEIVE","po_id"," where id='".$_REQUEST['material_receive_id']."'");
			$po_total_ordered_qty=$mr->select_single_rs("$mr->PURCHASE_ORDER po,$mr->PO_MATERIALS pm","SUM(pm.qty_ordered) as total_ordered_qty"," where po.id=pm.po_id and  po.id='".$po_id["po_id"]."'");

			$total_ordered_qty=$po_total_ordered_qty["total_ordered_qty"];

			$total_accepted_qty=$mr->select_single_rs("$mr->MATERIAL_RECEIVE mr","SUM(mr.qty_accepted) as total_accepted_qty"," where mr.po_id='".$po_id["po_id"]."' and  mr.id='".$_REQUEST['material_receive_id']."'");

			$lowest_quantity=$total_ordered_qty-(($total_ordered_qty*10)/100);

			$highest_quantity=$total_ordered_qty+(($total_ordered_qty*10)/100);

			if(($total_accepted_qty["total_accepted_qty"]>$lowest_quantity && ($total_accepted_qty["total_accepted_qty"]<$highest_quantity) || $total_accepted_qty["total_accepted_qty"]>$highest_quantity))
			{
				$table="$mr->PURCHASE_ORDER";
				$where="where id='".trim($po_id["po_id"])."'";
				$sql="update $table set po_status_id=7 ".$where;
				$mr->query($sql);

			}else{
				$table="$mr->PURCHASE_ORDER";
				$where="where id='".trim($po_id["po_id"])."'";
				$sql="update $table set po_status_id=9 ".$where;
				$mr->query($sql);

			}*/

/************************  TOTAL PO ORDERED QUANTITY ********/

			if($_POST["permission"]==1)
			{
				/*********************  CHECK FOR SPECIAL EDIT PERMISSION   *********************/
$sql_special=$mr->select_single_rs("$mr->MATERIAL_RECEIVE mr,$mr->MATERIAL_MASTER mm","mr.material_code,mm.material_name,mr.material_receive_status_id"," where mr.id='".$_REQUEST['material_receive_id']."' and mr.material_master_id=mm.id");



/*****************************  END OF SPECIAL EDIT PERMIOSSION **************/
				$smarty->assign("special_permission",1);
				$_SESSION["present_receive_status"]=$sql_special['material_receive_status_id'];

				$str=$_SESSION["loginname"]." has edit this material receive screen ";

				$str=$str." on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";

				$fieldname="notes,section_page,note_for_id,posted_on,posted_by";
				$value="'".$str."','material_receive.php','".$mr->material_receive_id."','".time()."','".$_SESSION["loginname"]."'";

				$mr->insertRec("$mr->GENERAL_NOTES",$fieldname,$value);

				$str=$_SESSION["loginname"]." updated receiving information for ".$sql_special['material_code']." / ".$sql_special['material_name'];

				$str=$str." at ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";

				$tomail="sanjay@weeksandleo.com";
				//$tomail="lintest@ewaycorp.com";
				$toname="Sanjay";
				$fromname="Weeks&Leo";
				$fromemail="oms@weeksandleo.com";
				$subject="Material Receive update notification";
				$bcc="lintest@ewaycorp.com";
				$msg=$str;


				$mr->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg,$bcc);


			}else{
				$smarty->assign("special_permission",0);
				$_SESSION["present_receive_status"]=0;
			}

			$mr->saveReceipt($mode);
			$gn->add_notes($mr->material_receive_id);
			$gn->add_node_status($mr->material_receive_id,"has updated this material");

			$_SESSION["errors"]=$mr->errors;
			header("location: material_receive.php?msg=3&material_receive_id=".$mr->material_receive_id."&material_id=".$_POST["material_id"]."&delivery_id=".$_POST["delivery_id"]."&vendor_id=".$_POST['vendor_id']);
		}
		elseif($_POST['mode']=="delete")
		{
			die("test");
		}
		elseif(isset($_REQUEST['material_receive_id']))
		{
			$mode="edit";
			$mr=new material_receive(null,null,null,$_REQUEST['material_receive_id'],$mode);
			$smarty->assign("box_all_info",$mr->select_result_set("$mr->MATERIAL_RECEIVE_QTY","order by id","where material_receive_id='".$_REQUEST['material_receive_id']."'"));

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

			$mr=new material_receive($_POST['vendor_id'],$_POST['material_id'],$_POST['delivery_id'],"",$mode);

			$smarty->assign("material_id",$mr->material_id);
			$smarty->assign("delivery_id",$mr->delivery_id);
			$smarty->assign("vendor_id",$mr->vendor_id);
		}

		main();

		function main()
		{
			global $smarty;
			global $mr;
			global $mode;
			global  $gn;

			/***************************Get Remaining qty******************************/
			if($mode=='add')
			{

				$prev_remaining_qty=$mr->select_single_rs("$mr->MATERIAL_RECEIVE","qty_ordered,SUM(qty_accepted) as total_accep","where po_id='".$mr->basicInfo['po_id']."'
				AND material_master_id='".$mr->basicInfo['mmid']."'
				GROUP BY po_id,material_master_id");

				$prev_remaining_qty['remaining_qty']=$prev_remaining_qty['qty_ordered']-$prev_remaining_qty['total_accep'];
			}
			else
			{
				$prev_remaining_qty=$mr->select_single_rs("$mr->MATERIAL_RECEIVE","qty_ordered,SUM(qty_accepted) as total_accep","where po_id='".$mr->basicInfo['po_id']."' AND material_master_id='".$mr->basicInfo['mmid']."' AND id <> '".$_REQUEST['material_receive_id']."' GROUP BY po_id,material_master_id");

				$prev_remaining_qty['remaining_qty']=$prev_remaining_qty['qty_ordered']-$prev_remaining_qty['total_accep'];
			}
			$smarty->assign("prev_remaining",$prev_remaining_qty);

			/***************************Get Remaining qty******************************/

			/***************************Get Previous Receiving information***************/
			//$smarty->assign("prev_receiving_array",$mr->select_result_set("$mr->MATERIAL_RECEIVE mr,$mr->PURCHASE_ORDER po","","where mr.po_id=po.id AND mr.po_id='".$mr->basicInfo['po_id']."' AND material_master_id='".$mr->basicInfo['mmid']."' ORDER BY mr.id"));
			/***** Fix by Abhishek as the previous Stock calculation need to be fixed. ******/

			$prev_receiving_arr=$mr->select_result_set("$mr->MATERIAL_RECEIVE mr,$mr->PURCHASE_ORDER po","","where mr.po_id=po.id AND mr.po_id='".$mr->basicInfo['po_id']."' AND material_master_id='".$mr->basicInfo['mmid']."' ORDER BY mr.id");

			$ordered_qty=$prev_remaining_qty['qty_ordered']; // set the ordered quantity
			foreach($prev_receiving_arr as $prev_receiving)
			{
				$ordered_qty=$ordered_qty-$prev_receiving['qty_accepted'];
				$prev_receiving['remaining_qty']=($ordered_qty < 0) ?  0 : $ordered_qty;
				$prev_receiving_array[]=$prev_receiving;	// Pushing it to the new array
			}

			$smarty->assign("prev_receiving_array",$prev_receiving_array);

			/***************************Get Previous Receiving information***************/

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
      // echo $sql_qc["qc_material_or_not"];die();
			$smarty->assign("check_qc_required",$sql_qc["qc_material_or_not"]);

			/**************      END OF QC CHECK  ****/

			$current_page=basename($_SERVER['PHP_SELF']);
			$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['material_receive_id']));
			$smarty->assign("location_room",$mr->select_result_set("$mr->LOCATION_ROOM","","where room_category_id='2'"));

			$smarty->assign("form_of_material",$mr->select_result_set("$mr->FORM_WHEN_RECEIVED_MASTER"));

			if($_REQUEST['material_receive_id'])
				{
					$selected_id=$mr->select_single_rs("$mr->MATERIAL_RECEIVE as mr","*"," where mr.id='".$_REQUEST['material_receive_id']."'");
					$smarty->assign("rack",$mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->RACK ra","order by ra.rack_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id=ra.id"," distinct ra.id as raid,ra.rack_no"));

					$smarty->assign("shelf",$mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->SHELF ra","order by ra.shelf_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id='".$selected_id["rack_id"]."' and rrss.shelf_id=ra.id"," distinct ra.id as raid,ra.shelf_no"));

					$slots=$mr->select_result_set("$mr->ROOM_RACK_SHELF_SLOT rrss,$mr->SLOT ra","order by ra.slot_no"," where rrss.room_id='".$selected_id["room_id"]."' and rrss.rack_id='".$selected_id["rack_id"]."' and rrss.shelf_id='".$selected_id['shelf_id']."' and rrss.slot_id=ra.id"," distinct ra.id as raid,ra.slot_no");


					$smarty->assign("slot",$slots);

					$smarty->assign("rack_id",$selected_id['rack_id']);
					$smarty->assign("shelf_id",$selected_id['shelf_id']);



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


			$purchase_no= $mr->basicInfo['po_id'];
			$sql=$mr->select_single_rs("$mr->MATERIAL_RECEIVE","min(remaining_qty) as qty"," where po_id='".$purchase_no."' and material_master_id='".$_REQUEST['material_id']."'");


			$left_over=$sql['qty'];

			$mfg_date=date("m-d-Y",$mr->basicInfo["receive_date"]);
			$smarty->assign("mfg_date",$mfg_date);

			/*****************To fetch Delivery On Date From po_delivery***********/
			if(!empty($_REQUEST['delivery_id']))
			{
				$delivery_date=$mr->select_result_set("$mr->PO_DELIVERY_RECEIVER as pdr","","where pdr.id='".$_REQUEST['delivery_id']."'","*","");
				$smarty->assign("delivery_date",$delivery_date[0]);
			}
			/*****************To fetch Delivery On Date From po_delivery***********/
			$smarty->assign("left_over_qty",$left_over);
			$smarty->assign("basicInfo",$mr->basicInfo);
			$smarty->assign("boxInfo",$mr->boxInfo);
			$smarty->assign("material_code",$mr->material_code);
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);

			$smarty->assign("title","Material Receive");
			$smarty->assign("main","materialrecive");
			$smarty->assign("mode",$mode);
			if(!empty($_SESSION["errors"]))
			{
			$smarty->assign("error",$_SESSION["errors"][0]);
			}
			else
			{
			unset($_SESSION["errors"]);
			}

			if($_REQUEST['print']=='Print')
				$smarty->display("shipments/material_receive_print.tpl");
			else
				$smarty->display("home.tpl");
		}

  		echo ob_get_clean();
?>
