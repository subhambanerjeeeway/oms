<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/phpmailer.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		include "../includes/class/general_test.php";

        $breadcrumb = new breadcrumb;
        
		$gn=new general_notes();
		//Ack email Address
		$acknEmail1 =  ['Nandini.nagaraj@weeksleo.com','Nandini Nagaraj'];
		//$acknEmail2 =  ['Darren.waite@weeksleo.com','Darren Waite'];

		$gn->general_notes(basename($_SERVER['PHP_SELF']));
		if(empty($_REQUEST['po_id']) || $_REQUEST['po_id']=="0")
		{
			header("location: new_po.php");
			die();
		}
		if($_POST['mode']=="addShipping")
		{
			$po=new purchase_order($_REQUEST['po_id']);
			$sql_shipping="select invoice_shipping_cost from ".$po->PURCHASE_ORDER." where id='".$_REQUEST['po_id']."'";
			$rs=mysql_query($sql_shipping);
			$rs1=mysql_fetch_object($rs);
			$total_invoice=$rs1->invoice_shipping_cost+$_POST["txtShipCost2"];
			
			$sql="update ".$po->PURCHASE_ORDER." set invoice_shipping_cost='".$total_invoice."' where id='".$_REQUEST['po_id']."'";
			mysql_query($sql);
			header("location:  po_edit.php?po_id=".$_REQUEST['po_id']."&vendor_id=".$_REQUEST["vendor_id"]);
			die();
		}elseif(isset($_REQUEST['po_id']) && $_REQUEST['mode']=="change")
		{
		    $po=new purchase_order($_REQUEST['po_id']);
			//echo $po->po_array["po_status_id"];
			if($po->po_array["po_status_id"]==9)
			{
				header("location: ../notAuthorise.php");
				die();
			}
			
			$smarty->assign("window_type",0);
			$po=new purchase_order($_GET['po_id']);
			$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
			$smarty->assign('po_materials',$po->po_materials);
			//print_r($po->po_materials);
			$smarty->assign('vendor_email',$po->po_array['vendor_email']);
			$smarty->assign('po_array',$po->po_array);
			$smarty->assign('getButton',"yes");
			$smarty->display("purchaseorder/new_vendor_po_email.tpl");
			die();
		}elseif(isset($_REQUEST['po_id']))
		{
			
			
			$po=new purchase_order($_REQUEST['po_id']);
			$smarty->assign('po_materials',$po->po_materials);
			//print_r($po->po_materials);
			$smarty->assign('vendor_email',$po->po_array['vendor_email']);
			$smarty->assign('po_array',$po->po_array);
			$current_page=basename($_SERVER['PHP_SELF']);
			$smarty->assign("general_notes",$gn->fetch_all($current_page,$_REQUEST['po_id']));
			$smarty->assign("display_notes","display_notes");
			$smarty->assign("mode_edit","edit_mode");
			 
		}
		else
		{
			
			$po=new purchase_order();
			echo "i created empty po object"; 
		}
		
		
		
		if($_SERVER['REQUEST_METHOD']=="POST")
		{
			if($_POST['mode']=="send")
			{
				$po->sendpo($_POST['mode']);
				$smarty->assign('vendors_id',$po->po_array['vendor_id']);
				$smarty->assign('prices_basis',$po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm","","where vm.vendor_id='".$po->po_array['vendor_id']."' and vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".time()."'<=vpm.price_to and cbm.id=vpm.cost_basis","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,vm.item_no,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.cost,vpm.unit_amount,vpm.vendor_material_id,vpm.id as vpmid"));
				//echo $po->po_array['vendor_email'];

				$sql_shipping="select email,alternate_contact_email,rep_contact_email,po_email_option1,po_email_option2,Alternate_contact_name,rep_contact_name,Key_contact_name from ".$po->VENDOR_MASTER." where id='".$po->po_array['vendor_id']."'";

				$rs=mysql_query($sql_shipping);
				$rs1=mysql_fetch_array($rs);

				$email=$rs1["email"];
				$alternate_contact_email=$rs1["alternate_contact_email"];
				$rep_contact_email=$rs1["rep_contact_email"];

				$email_option=explode(":",$rs1["po_email_option1"]);
				$send_mail=0;

				$email_goes_to="";

				//assign ack email to smarty template
				$email_goes_to .=$acknEmail1[0]."<br>";
				//$email_goes_to .=$acknEmail2[0]."<br>";

				if($email_option[1]=="key" && !empty($email))
				{
					$email_goes_to .=$email."<br>";
				}
				if($email_option[2]=="alt" && !empty($alternate_contact_email))
				{
					$email_goes_to .=$alternate_contact_email."<br>";
				}
				if($email_option[3]=="rep" && !empty($rep_contact_email))
				{
					$email_goes_to .=$rep_contact_email."<br>";
				}
				if($email_goes_to)
					$_SESSION["email_goes_to"]=$email_goes_to;
				else
					$_SESSION["email_goes_to"]="";
				$smarty->assign("email_goes_to",$email_goes_to);

				if($email_option[1]=="key" && !empty($email))
				{
					if($rs1["po_email_option2"]!="key")
					{
						$tomail=$email;
						$toname=$rs1["Key_contact_name"];
						$fromname="Weeks&Leo";
						$fromemail="oms@weeksandleo.com";
						$subject="Purchase Order # ".$po->po_array['po_number'];
						//$bcc="lintest@ewaycorp.com";
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$_SESSION['err']=$po->ERROR_EMAIL_SEND;
						$send_mail=1;
						$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
					}

				}
				if($email_option[2]=="alt" && !empty($alternate_contact_email))
				{
					if($rs1["po_email_option2"]!="alt")
					{
						$tomail=$alternate_contact_email;
						$toname=$rs1["alternate_contact_email"];
						$fromname="Weeks&Leo";
						$send_mail=1;
						$fromemail="oms@weeksandleo.com";
						$subject="Purchase Order # ".$po->po_array['po_number'];
						//$bcc="lintest@ewaycorp.com";
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$_SESSION['err']=$po->ERROR_EMAIL_SEND;

						$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
					}
				}
				if($email_option[3]=="rep" && !empty($rep_contact_email))
				{
					if($rs1["po_email_option2"]!="rep")
					{
						$tomail=$rep_contact_email;
						$toname=$rs1["rep_contact_name"];
						$fromname="Weeks&Leo";
						$fromemail="oms@weeksandleo.com";
						$send_mail=1;
						$subject="Purchase Order # ".$po->po_array['po_number'];
						//$bcc="lintest@ewaycorp.com";
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$_SESSION['err']=$po->ERROR_EMAIL_SEND;

						$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);

						//send acknowledgement email to following
						$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
						//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);

						//$smarty->assign('print',"y");
					}	//$smarty->display("purchaseorder/po_email_report.tpl");


				}
				$tomail="";
				$toname="";
				if($rs1["po_email_option2"]=="alt")
				{
					 $tomail=$alternate_contact_email;
					 $toname=$rs1["alternate_contact_email"];
				}
				if($rs1["po_email_option2"]=="rep")
				{
					$tomail=$rep_contact_email;
					$toname=$rs1["rep_contact_name"];
				}
				if($rs1["po_email_option2"]=="key")
				{
					$tomail=$email;
					$toname=$rs1["Key_contact_name"];
				}
				if($tomail!="")
				{
					$fromname="Weeks&Leo";
					$fromemail="oms@weeksandleo.com";
					$send_mail=1;
					$subject="Purchase Order # ".$po->po_array['po_number'];
					$bcc="sanjay@weeksandleo.com";
					//$bcc="lintest@ewaycorp.com";
					$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
					$_SESSION['err']=$po->ERROR_EMAIL_SEND;
					$send_mail=1;
					$msg=$smarty->fetch("purchaseorder/po_email_report.tpl");
					$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg,$bcc);

					$tomail2="nrchavda@weeksandleo.com";
					//$tomail2="abhishek.shaw@hotmail.com";
					$tomail3="anne.mclaughlin@weeksleo.com";
					//$tomail3="abhishek.shaw@hotmail.com";
					$po->mailit($tomail2,$toname,$fromname,$fromemail,$subject,$msg,$tomail3);

					$po->mailit("Brandon.McWherter@weeksleo.com","Brandon McWherter",$fromname,$fromemail,$subject,$msg);


					//send acknowledgement email to following
					$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
					//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);

				}

				//send acknowledgement email to following
				$fromname="Weeks&Leo";
				$fromemail="oms@weeksandleo.com";
				$subject="Purchase Order # ".$po->po_array['po_number'];
				$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
				$_SESSION['err']=$po->ERROR_EMAIL_SEND;
				$send_mail=1;
				$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
				$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
				//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);

					/*if($po->po_array['vendor_email']!="") saveandsend
					{*/
					if($send_mail==1)
					{
						$smarty->assign('print',"y");
						$smarty->display("purchaseorder/po_email_report.tpl");
					}
					elseif($send_mail==0)
					{
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$smarty->assign('print',"y");
						$smarty->display("purchaseorder/po_email_report.tpl");
					}
					else
					{
						header("location:  purchase_order.php");
					}
			}
			elseif($_POST['mode']=="saveandsend")
			{
				/*print("<pre>");
				print_r($_POST);
				print_r($po->get_current_po_materials());*/
				$last_id=$po->savepo($_POST['mode']);
				//die("po_edit");
				$po->sendpo($_POST['mode']);
				//print_r($po->get_current_po_materials());
				$smarty->assign('po_array',$po->get_current_po_details());
				$smarty->assign('po_materials',$po->get_current_po_materials());
				$smarty->assign('vendors_id',$po->po_array['vendor_id']);
				$smarty->assign('prices_basis',$po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm","","where vm.vendor_id='".$po->po_array['vendor_id']."' and vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".time()."'<=vpm.price_to and cbm.id=vpm.cost_basis","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,vm.item_no,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.cost,vpm.unit_amount,vpm.vendor_material_id,vpm.id as vpmid"));
					//echo $po->po_array['vendor_email'];
				$sql_shipping="select email,alternate_contact_email,rep_contact_email,po_email_option1,po_email_option2,Alternate_contact_name,rep_contact_name,Key_contact_name from ".$po->VENDOR_MASTER." where id='".$po->po_array['vendor_id']."'";
				$rs=mysql_query($sql_shipping);
				$rs1=mysql_fetch_array($rs);

				$email=$rs1["email"];
				$alternate_contact_email=$rs1["alternate_contact_email"];
				$rep_contact_email=$rs1["rep_contact_email"];

				$email_option=explode(":",$rs1["po_email_option1"]);
				$send_mail=0;

				$email_goes_to="";

				//Ack email Address
				$email_goes_to .=$acknEmail1[0]."<br>";
				//$email_goes_to .=$acknEmail2[0]."<br>";

				if($email_option[1]=="key" && !empty($email))
				{
					$email_goes_to .=$email."<br>";
				}
				if($email_option[2]=="alt" && !empty($alternate_contact_email))
				{
					$email_goes_to .=$alternate_contact_email."<br>";
				}
				if($email_option[3]=="rep" && !empty($rep_contact_email))
				{
					$email_goes_to .=$rep_contact_email."<br>";
				}
				if($email_goes_to)
					$_SESSION["email_goes_to"]=$email_goes_to;
				else
					$_SESSION["email_goes_to"]="";

				$smarty->assign("email_goes_to",$email_goes_to);
				if($email_option[1]=="key" && !empty($email))
				{
					if($rs1["po_email_option2"]!="key")
					{
						$tomail=$email;
						$toname=$rs1["Key_contact_name"];
						$fromname="Weeks&Leo";
						$fromemail="oms@weeksandleo.com";
						$subject="Purchase Order # ".$po->po_array['po_number'];
						//$bcc="lintest@ewaycorp.com";
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$_SESSION['err']=$po->ERROR_EMAIL_SEND;
						$send_mail=1;
						$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
					}
				}
				if($email_option[2]=="alt" && !empty($alternate_contact_email))
				{
					if($rs1["po_email_option2"]!="alt")
					{
						$tomail=$alternate_contact_email;
						$toname=$rs1["alternate_contact_email"];
						$fromname="Weeks&Leo";
						$send_mail=1;
						$fromemail="oms@weeksandleo.com";
						$subject="Purchase Order # ".$po->po_array['po_number'];
						//$bcc="lintest@ewaycorp.com";
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$_SESSION['err']=$po->ERROR_EMAIL_SEND;

						$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);


						//send acknowledgement email to following
						$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
						//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);

					}
				}
				if($email_option[3]=="rep" && !empty($rep_contact_email))
				{
					if($rs1["po_email_option2"]!="rep")
					{
						$tomail=$rep_contact_email;
						$toname=$rs1["rep_contact_name"];
						$fromname="Weeks&Leo";
						$fromemail="oms@weeksandleo.com";
						$send_mail=1;
						$subject="Purchase Order # ".$po->po_array['po_number'];
						//$bcc="lintest@ewaycorp.com";
						$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
						$_SESSION['err']=$po->ERROR_EMAIL_SEND;

						$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);


						//send acknowledgement email to following
						$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
						//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);

						//$smarty->assign('print',"y");
						//$smarty->display("purchaseorder/po_email_report.tpl");
					}
				}
				$tomail="";
				$toname="";
				if($rs1["po_email_option2"]=="alt")
				{
					 $tomail=$alternate_contact_email;
					 $toname=$rs1["alternate_contact_email"];
				}
				if($rs1["po_email_option2"]=="rep")
				{
					$tomail=$rep_contact_email;
					$toname=$rs1["rep_contact_name"];
				}
				if($rs1["po_email_option2"]=="key")
				{
					$tomail=$email;
					$toname=$rs1["Key_contact_name"];
				}
				if($tomail!="")
				{
					$fromname="Weeks&Leo";
					$fromemail="oms@weeksandleo.com";
					$send_mail=1;
					$subject="Purchase Order # ".$po->po_array['po_number'];
					$bcc="sanjay@weeksandleo.com";
					//$bcc="abhishek.shaw@hotmail.com";
					$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
					$_SESSION['err']=$po->ERROR_EMAIL_SEND;
					$send_mail=1;
					$msg=$smarty->fetch("purchaseorder/po_email_report.tpl");
					$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg,$bcc);

					$tomail2="nrchavda@weeksandleo.com";
					//$tomail2="abhishek.shaw@hotmail.com";
					$tomail3="anne.mclaughlin@weeksleo.com";
					//$tomail3="abhishek.shaw@hotmail.com";
					$po->mailit($tomail2,$toname,$fromname,$fromemail,$subject,$msg,$tomail3);

					$po->mailit("Brandon.McWherter@weeksleo.com","Brandon McWherter",$fromname,$fromemail,$subject,$msg);
				}


				//send acknowledgement email to following
				$fromname="Weeks&Leo";
				$fromemail="oms@weeksandleo.com";
				$subject="Purchase Order # ".$po->po_array['po_number'];
				$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
				$_SESSION['err']=$po->ERROR_EMAIL_SEND;
				$send_mail=1;
				$msg=$smarty->fetch("purchaseorder/preview_po.tpl");
				$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
				//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);

				/*if($po->po_array['vendor_email']!="") saveandsend
				{*/
				if($send_mail==1)  {
					$smarty->assign('print',"y");
					$smarty->display("purchaseorder/po_email_report.tpl");
				}

				elseif($send_mail==0) {
					$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
					$smarty->assign('print',"y");
					$smarty->display("purchaseorder/po_email_report.tpl");
				}
				else {
					header("location:  purchase_order.php");
				}
			}
			elseif($_POST['mode']=="preview") {
				$sql_shipping="select email,alternate_contact_email,rep_contact_email,po_email_option1,po_email_option2,Alternate_contact_name,rep_contact_name,Key_contact_name from ".$po->VENDOR_MASTER." where id='".$po->po_array['vendor_id']."'";
				$rs=mysql_query($sql_shipping);
				$rs1=mysql_fetch_array($rs);

				$email=$rs1["email"];
				$alternate_contact_email=$rs1["alternate_contact_email"];
				$rep_contact_email=$rs1["rep_contact_email"];

				$email_option=explode(":",$rs1["po_email_option1"]);
				$send_mail=0;
				$smarty->assign('prices_basis',$po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm","","where vm.vendor_id='".$po->po_array['vendor_id']."' and vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".time()."'<=vpm.price_to and cbm.id=vpm.cost_basis","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,vm.item_no,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.cost,vpm.unit_amount,vpm.vendor_material_id,vpm.id as vpmid"));
				$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
				$email_goes_to="";

				$email_goes_to .=$acknEmail1[0]."<br>";
				//$email_goes_to .=$acknEmail2[0]."<br>";

				if($email_option[1]=="key" && !empty($email))
					{
						$email_goes_to .=$email."<br>";
					}
					if($email_option[2]=="alt" && !empty($alternate_contact_email))
					{
						$email_goes_to .=$alternate_contact_email."<br>";
					}
					if($email_option[3]=="rep" && !empty($rep_contact_email))
					{
						$email_goes_to .=$rep_contact_email."<br>";
					}
					if($email_goes_to)
						$_SESSION["email_goes_to"]=$email_goes_to;
					else
						$_SESSION["email_goes_to"]="";
					$smarty->assign("email_goes_to",$email_goes_to);
					$smarty->display("purchaseorder/preview_po.tpl");

				}
			elseif($_POST['mode']=="cancel")
				{
					//print_r($po->po_materials);
					// $po=new purchase_order($_REQUEST['po_id']);
					 $smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","","","*"));
					// print_r($po->select_result_set("$po->COSTBASIS_MASTER","","","*"));
					$tomail=$po->po_array['vendor_email'];
					$toname=$po->po_array['vendor_name'];
					$fromname="Weeks&Leo";
					$fromemail="oms@weeksandleo.com";
					$subject="Purchase Order # ".$po->po_array['po_number'];
					$bcc="lintest@ewaycorp.com";
					$msg="          <p align='center'>           <font color='#FF0000' size='5'>Purchase Order # ".$po->po_array['po_number']." has been cancelled now.</font></p><br>";

					$msg .=$smarty->fetch("purchaseorder/preview_po.tpl");
					if(isset($po->po_array['vendor_email']) && $po->po_array['vendor_email']!="" && $po->po_array['po_status_id'] > 1 )
					{
						$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);

						//send acknowledgement email to following
						$po->mailit($acknEmail1[0],$acknEmail1[1],$fromname,$fromemail,$subject,$msg);
						//$po->mailit($acknEmail2[0],$acknEmail2[1],$fromname,$fromemail,$subject,$msg);
					}

					$_SESSION['err']=$po->ERROR_PO_CANCEL;
					$smarty->assign('print',"y");
					$smarty->display("purchaseorder/preview_po.tpl");
					$po->cancelpo($_POST['mode']);
					$po->generate_error('9');
					header("location:  po_edit.php?po_id=".$_REQUEST['po_id']."&vendor_id=".$_REQUEST["vendor_id"]);
				} elseif($_POST['general_note_mode']=="add_general_note") {
				if(!empty($_REQUEST['po_id']) && $_POST['generalNote']!="")
				{
					$gn->add_notes($_REQUEST['po_id']);
				}
				$_SESSION['err']=$po->ERROR_GENERAL_NOTE;
				header("location:  po_edit.php?po_id=".$_REQUEST['po_id']."&vendor_id=".$_REQUEST["vendor_id"]);
				}
			else {
				$last_id=$po->savepo($_POST['mode']);
				$gn->add_notes($last_id);

				$_SESSION['err']=$po->ERROR_SAVE;
				$po->generate_error('1');
				header("location:  po_edit.php?po_id=".$last_id."&vendor_id=".$_REQUEST["vendor_id"]);
			}
			
		}
		else
		{
		   if(!isset($_REQUEST['mode']) || $_REQUEST['mode']=="")	 
				$_SESSION['err']="";
			main();
		}
		
		function main()
		{
			global $smarty;
			global $po;
			global $breadcrumb;
			$fix_vendor_id=$_REQUEST["vendor_id"];
			$mail1=$po->po_array["vendor_email"];
			$mail2=$po->po_array["alternate_contact_email"];
			$mail3=$po->po_array["rep_contact_email"];

			$email_option=explode(":",$po->po_array["po_email_option1"]);
			$send_mail1=0;
			if($email_option[1]=="key" ) {
				 $send_mail=1;
			}
			if($email_option[2]=="alt") {
				$send_mail=1;
			}
			if($email_option[3]=="rep") {
				$send_mail=1;
			}
			$send_mail2=0;
			if($po->po_array["po_email_option2"]=="key" && !empty($mail1))
			{
				$send_mail2=1;
			}
			if($po->po_array["po_email_option2"]=="alt" && !empty($mail2))
				{
					$send_mail2=1;
				}
			if($po->po_array["po_email_option2"]=="rep" && !empty($mail3))
				{
					$send_mail2=1;
				}
			if($send_mail2==1)
			   $send_mail1=1;
			$smarty->assign("email_opt2",$send_mail2);
			$smarty->assign("email_opt1",$send_mail1);
			
			$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."New Purchase Order";
			$smarty->assign("bread",$breadcrumb1);
			
			$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
			
			//    +++++++++++++++    Add BY KUNAL++++++++++++++++++++
			$smarty->assign('vendor_sel',$po->select_result_set("$po->VENDOR_MASTER as vm,$po->VENDOR_MATERIALS as vms,$po->VENDORE_PRICING_MASTER as vpm","order by vendor_name"," where vm.id=vms.vendor_id and vm.id='".$fix_vendor_id."'","distinct vm.id,vm.vendor_name,vms.active_deactive_state"));
			//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++
			$smarty->assign('po_date',$po->po_date);
			$smarty->assign('po_number',$po->po_no);
			$smarty->assign('address',$po->select_result_set("$po->WARE_HOUSE_ADDRESS","order by contact_name"));
			$smarty->assign('ship_via',$po->select_result_set("$po->SHIPMENT_METHOD","order by method"));
			$smarty->assign('fob',$po->select_result_set("$po->FOB_MASTER","order by name"));
			$smarty->assign('materials',$po->select_result_set("$po->MATERIAL_MASTER","order by material_name"));
			$smarty->assign('vendor_materials',$po->get_vendor_materials());
			//print_r($po->get_vendor_materials());
			$smarty->assign('products',$po->select_result_set("$po->PRODUCT_MASTER","order by product_name"));
			$smarty->assign('unittypes',$po->select_result_set("$po->COSTBASIS_MASTER","order by name"));
			$smarty->assign('prices',$po->select_result_set("$po->VENDOR_MATERIALS as vm , $po->VENDORE_PRICING_MASTER as vpm , $po->COSTBASIS_MASTER as cbm,$po->MATERIAL_MASTER mm","","where vpm.vendor_material_id=vm.id and '".time()."'>=vpm.price_from and '".time()."'<=vpm.price_to and cbm.id=vpm.cost_basis and mm.id=vm.material_master_id and vm.vendor_id='".$fix_vendor_id."'","vm.vendor_id,vm.material_master_id,vpm.min_qty , vpm.max_qty,vpm.cost,vpm.price_from,vpm.price_to,cbm.name as cbmname,cbm.id as cbmvalue,vm.active_deactive_state as vmvendorstate,vm.id as vmid,cbm.factor as cbmfact,vpm.unit_amount,vpm.vendor_material_id,vpm.id as vpmid,mm.descr as mmdescr,vm.supplier_description1 as item_no"));

			//$sql_shipping="select * from po_delivery_receiver where po_id='".$_REQUEST['po_id']."'";
			
			$num_row=$po->select_num_rows("po_delivery_receiver","","where po_id='".$_REQUEST['po_id']."'","*");
			if($num_row==0)
			{
				$smarty->assign("ship_present","0");
			} else {
				$sql_shipping="select sum(shipping_charge) as total_charge from po_delivery_receiver where po_id='".$_REQUEST['po_id']."'";
				$rs=mysql_query($sql_shipping);
				$rs1=mysql_fetch_object($rs);
				$smarty->assign("total_cost",$rs1->total_charge);
				$smarty->assign("ship_present","1");
			}
			if(!empty($_REQUEST['po_id']))
				$smarty->assign("active_note","1");
			if(isset($_REQUEST['po_id']))
			{
				$smarty->assign("title","Edit Purchase Order");
			}
			else
			{
				$smarty->assign("title","New Purchase Order");
			}
			if($_REQUEST['err']==10)
			{
					$smarty->assign("err","This PO has no material information . So you can not send this PO.");
			}
			$smarty->assign("main","poedit");
			if($_REQUEST["mode_print"] == "Y")
				$smarty->display("purchaseorder/po_edit_print.tpl");
			else
				$smarty->display("home.tpl");
		}
		ob_end_flush();
?>

