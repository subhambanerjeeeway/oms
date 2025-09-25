<?php
        
        
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/bill_ship_address.php";
		
		$bs=new bill_ship_address();
		
		if(isset($_REQUEST['mode']))
		{
		  
			if($_REQUEST['mode']=="save")
			{
				$table="ware_house_address";
				$fields="company_info_id,contact_name,contact_phone,company_name,address,city,state,zip,modified_by,modified_on";
				$values="'".$_POST['company_id']."','".$_POST['txtName']."','".$_POST['txtPhone']."','".$_POST['company_name']."','".$_POST['txtAddr']."','".$_POST['txtCity']."','".$_POST['txtState']."','".$_POST['txtZip']."',1,'".time()."'";
				$last_id=$bs->insertRec($table,$fields,$values);
				$bs->generate_error('3');
				header("location: new_billship.php?id=".$last_id);
	
			}
			if($_REQUEST['mode']=="edit")
			{
				$table="ware_house_address";
				$fields="company_info_id,contact_name,contact_phone,company_name,address,city,state,zip,modified_by,modified_on";
				$fields=explode(",",$fields);
				$values="'".$_POST['company_id']."'`'".$_POST['txtName']."'`'".$_POST['txtPhone']."'`'".$_POST['company_name']."'`'".$_POST['txtAddr']."'`'".$_POST['txtCity']."'`'".$_POST['txtState']."'`'".$_POST['txtZip']."'`1`'".time()."'";
				$values=explode("`",$values);
				$bs->updateRec($table,$fields,$values,$_REQUEST['id'],"id");
				?>
				<script language="javascript">
				
				self.close ();
				</script>
				<?php 
				$bs->generate_error('3');
				header("location: new_billship.php?id=".$_REQUEST['id']);
	
			}
			if($_REQUEST['mode']=="delete")
			{
			  $bs->deleteRec_updated("ware_house_address"," where id=".$_REQUEST['id']);
			  $bs->generate_error('4');
			  header("location: bill_ship_address.php");
			}
		}
		else
		{
			main();
		}
		
		function main()
		{
			global $smarty;
			global $bs;
			if(!empty($_REQUEST['id']))
			{
			   $id=$_REQUEST['id'];
			   $smarty->assign("all_detail",$bs->select_single_rs("ware_house_address","*","where id=$id"));
			   $smarty->assign("id",$id);
			 }
			else
		     {
			   $smarty->assign("all_detail",$bs->select_result_set("ware_house_address"));
			   $smarty->assign("id",0);
			 }
			 
			 if($_REQUEST['window_type']==1 || $_POST['window_type']==1){
				$smarty->assign("window_type",1);
			}else{
				$smarty->assign("window_type",0);
			}


			$smarty->assign("company_info",$bs->select_result_set("company_info"));
		    $smarty->assign("title","Billing And Shipping Addresses");
			$smarty->assign("main","new_billship");
			$smarty->display("home.tpl");
		}
		ob_end_flush();
		
?>

