<?php
session_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/phpmailer.php";
include "../includes/class/common_class_function.php";
include "../includes/class/purchase_order.php";
$po=new purchase_order();
//print_r($_SESSION);die();
$user_name=$_REQUEST["user"];
if($user_name && $_REQUEST["request"]==1)
{

				include "../includes/auth.php";
                               $sql="select * from users_master where loginname='".$_SESSION["is-login"]."'";
				$rs=$po->query($sql);
				while($row=mysql_fetch_array($rs))
				{
					$login_name=$row["loginname"];
					$email=$row["email"];
				}	
				$sql_special=$po->select_single_rs("$po->MATERIAL_RECEIVE mr,$po->MATERIAL_MASTER mm","mr.material_code,mm.material_name"," where mm.id=mr.material_master_id and mr.id='".$_REQUEST['id']."'");


                                $tomail="lintest@ewaycorp.com";
				$toname="Sanjay";
				$fromname="Weeks&Leo";
				$fromemail=$email;
				$subject=$user_name." requesting for special edit permission on material receive screen ";
				//$bcc="lintest@ewaycorp.com";
				
				$send_mail=1;
				$msg=$user_name.'  has requested permission to edit receiving information for material.<br><br>'.$sql_special['material_code'].' / '.$sql_special['material_name'].' <br><br>To permit this action <a href="http://oms.weeksandleo.com/shipments/special_edit.php?user='.$login_name.'&permission=1&id='.$_REQUEST["id"].'">Click Here</a><br>To reject <a href="http://oms.weeksandleo.com/shipments/special_edit.php?user='.$login_name.'&permission=0&id='.$_REQUEST["id"].'">Click here</a>';
				$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
				header("location: special_edit.php?mail=1");
die();
}
if($_REQUEST["mail"]==1)
{
	global $smarty;
	global $po;
	$smarty->assign("main","special_edit");
	$smarty->display("home.tpl");
die();

}
if($_REQUEST["user"]!="" && $_REQUEST["permission"]==1 && !empty($_REQUEST["id"]))
{
       $sql="update material_receive set special_edit='1', special_edit_to='".$_REQUEST["user"]."' where id='".$_REQUEST["id"]."'";
  	$rs=$po->query($sql);
  	 $sql="select * from users_master where loginname='".$_REQUEST["user"]."'";
	$rs=$po->query($sql);
	while($row=mysql_fetch_array($rs))
	{
		$login_name=$row["loginname"];
		$email=$row["email"];
	}	


   	$tomail=$email;
	$toname=$login_name;
	$fromname="Weeks&Leo";
	$fromemail="admin@weeksandleo.com";
	$subject="Hi ".$user_name." your request has been approved.Please change with in 7 days. ";
	$cc="lintest@ewaycorp.com";
	
	$send_mail=1;
	$msg=$user_name.', You request for special permission of material receive screen has been approved. Please change with in 7 days.';
	$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
	header("location: special_edit.php?mail=2");					

}
if($_REQUEST["user"]!="" && $_REQUEST["permission"]==0 && !empty($_REQUEST["id"]))
{
       $sql="update material_receive set special_edit='0', special_edit_to='' where id='".$_REQUEST["id"]."'";
  	$rs=$po->query($sql);
  	 $sql="select * from users_master where loginname='".$_REQUEST["user"]."'";
	$rs=$po->query($sql);
	while($row=mysql_fetch_array($rs))
	{
		$login_name=$row["loginname"];
		$email=$row["email"];
	}	


   	$tomail=$email;
	$toname=$login_name;
	$fromname="Weeks&Leo";
	$fromemail="admin@weeksandleo.com";
	$subject="Hi ".$user_name." your request has been not approved.Please contact with administrator. ";
	$cc="lintest@ewaycorp.com";
	
	$send_mail=1;
	$msg=$user_name.', your request has been not approved.Please contact with administrator.';
	$po->mailit($tomail,$toname,$fromname,$fromemail,$subject,$msg);
	header("location: special_edit.php?mail=3");					

}
if($_REQUEST["mail"]==2)
{
	echo "Permission has been set successfully.";
         die();
}
if($_REQUEST["mail"]==3)
{
	echo "Permission deny.";
         die();
}

?>