<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/phpmailer.php";
include "../includes/class/purchase_order.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$breadcrumb = new breadcrumb;

$po=new purchase_order();

//$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);

//$chkmail=$po->mailit('arpita@ewaycorp.com','arpita','test','test@ewaycorp.com','Test Mail','testmail');

/*$mail = new PHPMailer;

		//$mail->Sender = $from_name."<".$from.">";
		//$mail->Sendmail = "/usr/sbin/sendmail";

		$mail->IsSMTP();
    		$mail->Host     = "smtp.mailgun.org";
		$mail->Port     = "587";
		$mail->SMTPAuth = true;
		$mail->Username = "oms@outgoingmailserver.net";
		$mail->Password = "7~tr{q(V,G";

		if(!empty($bcc))
		$mail->AddBCC($bcc);
		$mail->From = 'test@ewaycorp.com';
		$mail->FromName = 'test';
		$mail->Subject = "test mail";
		$mail->Body    = stripslashes('Test mail');
		//$mail->AltBody = stripslashes($tpl_message);
		$mail->IsHTML(true);
		$mail->AddAddress('arpita@ewaycorp.com' , 'arpita');
		
		if(!$mail->Send())
		{
			echo "Mailer error: " . $mail->ErrorInfo;
			
			exit;
		}
		
		$mail->ClearAllRecipients();*/
/*echo "arpita";
print_r($chkmail);*/

if(!empty($_REQUEST['status']) && $_REQUEST['status']>0)
{
	
	
	if($_POST['mode']=="search")
	{
		$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
		$_SESSION['ingr_Search']=$po->search_po($_REQUEST['status']);
		$_SESSION['mode_in_session']="search_po";
		main($_SESSION['ingr_Search']);
	}
	else
	{
		if($_REQUEST['result']=="clear")
		{
			$_SESSION['ingr_Search']="";
			$_SESSION['mode_in_session']="";
			main($po->search_po($_REQUEST['status']));
		}
		if($_SESSION['mode_in_session']=="search_po")
		{
			main($_SESSION['ingr_Search']);
		}
		
	}
	
	
	
	
		
}
elseif($_POST['mode']=="search")
{
	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	$_SESSION['ingr_Search']=$po->search_po();
	$_SESSION['mode_in_session']="search_po";
	main($po->search_po());
}elseif($_REQUEST['mode']=="all"){
	$get_row = array();
	$get_row = $_REQUEST;
	
	if($_REQUEST['result']=="clear")
	{

	   $_SESSION['ingr_Search']="";
	   $_SESSION['mode_in_session']="";
	   main($po->search_po());
	}
	if(array_key_exists('row_per_page',$get_row))
	{
	   main($po->search_po());
	}
	if($_SESSION['mode_in_session']=="search_po")
	{
	   main($_SESSION['ingr_Search']);
	}
	
	
}elseif($_REQUEST['mode']=="search" || $_SESSION['mode_in_session']=="search_po"){
	//main($_SESSION['ingr_Search']);
	main();
	//main($po->search_po());
}
elseif($_REQUEST['mode']=="new")
{
	main();
}
else{
	$_SESSION['ingr_Search']="";
	$_SESSION['mode_in_session']="";
	main($po->search_po());	
}

function main($po_array)
{

	global $smarty;
	global  $po;
	global $breadcrumb;
	
	$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."Purchase Order";
	$smarty->assign("bread",$breadcrumb1);
	
	$smarty->assign("query_string",$_SERVER['QUERY_STRING']);
	
	$porder=$po_array;
	
	//print_r($porder);
	
	
	if($_GET['mode']!="search")
	{
		
		if($_GET['mode']!="new")
		{
		
			$page = $_GET['page'];
			
			if(!empty($_REQUEST['row_per_page']))
			{
				$row_per_page=$_REQUEST['row_per_page'];
			}
			else
			{
				if(!empty($_SESSION['row_per_page']))
						$row_per_page=$_SESSION['row_per_page'];
				else
					$row_per_page=$po->row_per_page;
			}
			
			
			if(isset($_REQUEST['order_by']))
				
			$porder=$po->sort_pagination_array($porder,$_REQUEST['order_by'],$_REQUEST['order']);
			
			$pagedResults = new Paginated($porder,$row_per_page, $page);
			$vendors=$pagedResults->getResult();
			
			//echo "order=".$porder.", row per page=".$row_per_page.", page=".$page;
			//print_r($vendors);
			
			/***********************************************Po Short Details*******************************/
			for($count=0;$count<count($vendors);$count++)
			{
				$po_short_desc=new purchase_order($vendors[$count]['id']);
				$po_short_details_array=$po_short_desc->po_materials;
			
				$short_details_str="<table cellpadding=0 cellspacing=0>";
				$short_details_str .="<tr><td class='po_sort_desc'>Material Name</td><td class='po_sort_desc'>Material Id</td><td class='po_sort_desc'>Desc</td><td class='po_sort_desc'>Quantity</td><td class='po_sort_desc'>Cost basis</td><td class='po_sort_desc'>Unit</td><td class='po_sort_desc'>Price</td></tr>";
		
				for($k=0;$k<count($po_short_details_array);$k++)
				{
					$desc=$po_short_details_array[$k][mat_desc];
					if(empty($desc))
					$desc='&nbsp;';
			
					$short_details_str .="<tr><td  class='po_sort_desc'>".$po_short_details_array[$k][material_name]."</td><td  class='po_sort_desc'>".$po_short_details_array[$k][material_id]."</td><td  class='po_sort_desc'>".$desc."</td><td  class='po_sort_desc'>".$po_short_details_array[$k][qty_ordered]."</td><td  class='po_sort_desc'>".$po_short_details_array[$k][unit_amount]."</td><td  class='po_sort_desc'>".$po_short_details_array[$k][unit_name]."</td><td  class='po_sort_desc'>".$po_short_details_array[$k][price]."</td></tr>";
				}
				$short_details_str .="</table>";
				$vendors[$count]['short_desc']=addslashes(htmlentities($short_details_str));
			}
			/***********************************************Po Short Details*******************************/
		
			$smarty->assign('results',$vendors);
			//important to set the strategy to be used before a call to fetchPagedNavigation
			
			$sql_entension=$po->select_result_set("$po->PO_MATERIALS_TEMP","","","*");
			$smarty->assign("all_ext",$sql_entension);
			
			
		
			
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			
			$smarty->assign("row_per_page",$_REQUEST['row_per_page']);
			$smarty->assign("page",$_REQUEST['page']);
			
		}	

			$smarty->assign('vendor_sel',$po->select_result_set("$po->VENDOR_MASTER as vm,$po->VENDOR_MATERIALS as vms","order by vendor_name"," where vm.id=vms.vendor_id","distinct vm.id,vm.vendor_name"));	
	
	}
	$smarty->assign("title","Purchase Order");
	$smarty->assign("main","purchaseorder");
	$smarty->display("home.tpl");
	
}
echo ob_get_clean();
?>

