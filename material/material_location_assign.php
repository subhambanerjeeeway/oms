<?php
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material_inventory_location.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$mt=new material_inventory_location();

if($_REQUEST['mode']=="assign_location" || $_REQUEST['mode']=="edit_location")
{
	$mode=$_REQUEST['mode'];
	if($mt->material_assign($mode)==true)
	{
		$mt->generate_error(11);
		if($_REQUEST['return_url']=="qc")
		header("location:../shipments/qc_status.php?qc_status=released");

		elseif($_REQUEST['return_url']=="pd")
		header("location:../shipments/production_stock.php?page=$_REQUEST[page]");

		elseif($_REQUEST['return_url']=="fb")
		header("location:../batch_production/finish_batch.php?batch_id=$_REQUEST[batch_id]");


	}
}
elseif($_REQUEST['mode']=="un_assign_location")
{
	if($mt->material_un_assign_assign($mode)==true)
	{
		$mt->generate_error(13);
		if($_REQUEST['return_url']=="qc")
		header("location:../shipments/qc_status.php?qc_status=released");

		elseif($_REQUEST['return_url']=="pd")
		header("location:../shipments/production_stock.php?page=$_REQUEST[page]");

	      elseif($_REQUEST['return_url']=="fb")
		header("location:../batch_production/finish_batch.php?batch_id=$_REQUEST[batch_id]");
	}
}

main();

function main()
{	
	global $smarty;
	global  $mt;

	if($_REQUEST['mode']=="edit")
	{
		/*********************Getting all cell info**********************************/
		$inventory_cell_info = $mt->select_result_set("$mt->INVENTORY_CELL","","WHERE id='".$_REQUEST['cid']."' ORDER BY id DESC","*");
		$roomid=$inventory_cell_info[0]['roomid'];
		$cellid=$inventory_cell_info[0]['id'];
		/*********************Getting all cell info**********************************/


		$inventory_cell = $mt->select_result_set("$mt->INVENTORY_CELL","","WHERE is_active=1 AND roomid='".$roomid."' ORDER BY loc_id_num","*");
		
		$selected_inventory_cell = $mt->select_result_set("$mt->INVENTORY_CELL","","WHERE is_active=1 AND material_code LIKE '%".$_REQUEST['mate_code']."%' ORDER BY loc_id_num","id");

		$inventory_room = $mt->select_result_set("$mt->INVENTORY_ROOM","","WHERE is_active=1","*");
		
		
	}
	else
	{
		$inventory_room = $mt->select_result_set("$mt->INVENTORY_ROOM","","WHERE is_active=1","*");
	}

	/******************** Assigning Material info **********/
	
	$mat_info=$mt->select_result_set("$mt->MATERIAL_MASTER AS mm, $mt->MATERIAL_RECEIVE as mr","","WHERE mm.id=mr.material_master_id  AND mr.material_code LIKE '%".$_REQUEST['mate_code']."%'","mm.*"); 

	$smarty->assign('material_name',$mat_info[0]['material_name']);
	/******************* For Assign Location*******************/
	$smarty->assign('material_code',$_REQUEST['mate_code']);
	$smarty->assign('return_url',$_REQUEST['return_url']);
	if($_REQUEST['mode']=="assign")
	$smarty->assign("mode",'assign_location');
	elseif($_REQUEST['mode']=="edit")
	$smarty->assign("mode",'edit_location');
	/******************* For Assign Location*******************/

	/******************* For Re Assign Location*******************/
	$smarty->assign('page',$_REQUEST['page']);
	$smarty->assign('qcid',$_REQUEST['qcid']);
	if(isset($_REQUEST['batch_id'])){
	    $smarty->assign('batch_id',$_REQUEST['batch_id']);
	}
	$smarty->assign('inventory_room',$inventory_room);
	$smarty->assign('inventory_cell',$inventory_cell);
	$smarty->assign('selected_inventory_cell',$selected_inventory_cell);
	$smarty->assign("title","Material Location Assign");
	$smarty->assign("cid_prev",$_REQUEST['cid']);
	$smarty->assign("cellid",$cellid);
	$smarty->assign("roomid",$roomid);
	/******************* For Re Assign Location*******************/


	$smarty->display("material/material_loc_assign.tpl");
}
echo  ob_get_clean();
?>

